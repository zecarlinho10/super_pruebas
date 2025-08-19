<?php
/**
* @author Cesar Gonzalez <aurigadl@gmail.com>
* @license  GNU AFFERO GENERAL PUBLIC LICENSE
* @copyright

ORPYCA Models are the data definition of ORPYCA Information System
Copyright (C) 2020 ORPYCA.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU Affero General Public License as published by
the Free Software Foundation, either version 3 of the License, or
any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU Affero General Public License for more details.

You should have received a copy of the GNU Affero General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
*/

session_start();

$ruta_raiz = "..";

if (!$_SESSION['dependencia']){
    header ("Location: $ruta_raiz/cerrar_session.php");
}

include_once("$ruta_raiz/include/db/ConnectionHandler.php");
include_once("$ruta_raiz/busqueda/common.php");
include_once("$ruta_raiz/tx/diasHabiles.php");

$db  = new ConnectionHandler($ruta_raiz);
$Dha = new FechaHabil($db);

/****************************************
 ******* Variables del formulario *******
/****************************************/
$norad        = pg_escape_string($_POST['norad']);
$fecha_fin    = pg_escape_string($_POST['fecha_fin']);
$fecha_inicio = pg_escape_string($_POST['fecha_inicio']);
$tipodepe     = pg_escape_string($_POST['tipodepe']);
$tiusua       = pg_escape_string($_POST['tiusua']);
$iesta        = pg_escape_string($_POST['iesta']);
$expnu        = pg_escape_string($_POST["expnu"]);

if(empty($fecha_inicio)){
    $fecha_inicio = date('Y-m-d');
}

if(empty($fecha_fin)){
    $fecha_fin = date('Y-m-d');
}

/****************************************
**********Filtros de Busqueda************
/****************************************/

/**** Tipo de dependencia **************/
$descTipo = $db->conn->Concat( "DEPE_CODI", "' - '", "DEPE_NOMB" );

$isql = "SELECT
            $descTipo,
            DEPE_CODI
        FROM
            DEPENDENCIA
        WHERE
            DEPE_ESTADO=1
        ORDER BY 2";

$rs = $db->conn->query($isql);

$tidepe = $rs->GetMenu2("tipodepe",
    $tipodepe,
    "0:-- Seleccione un tipo de Dependencia --",
    false,
    false,
    " id='tipoDepe' onChange='formulario.submit();' ");

/**** Usuario  **************/
if($tipodepe){
    $descTipo = $db->conn->Concat( "u.USUA_CODI", "' - '", "u.USUA_NOMB" );

    $isqlus = "SELECT
                $descTipo,
                u.USUA_CODI
              FROM
                USUARIO u
              WHERE
                u.DEPE_CODI = $tipodepe
                order by u.USUA_NOMB";

    $rs = $db->conn->query($isqlus);

    $selecttiusua = $rs->GetMenu2("tiusua",
        $tiusua,
        "0:-- Seleccione un Usuario --",
        false,
        false,
        " id='tiusua'");
}


$isqlEsta =  " SELECT
                CASE
                    WHEN
                        PARAM_CODI = 2 THEN  '2 - Entregado'
                ELSE
                    PARAM_CODI||' - '||PARAM_VALOR
                END,
                    PARAM_CODI
                FROM
                    SGD_PARAMETRO
                WHERE
                    PARAM_NOMB = 'PRESTAMO_ESTADO' AND
                    PARAM_CODI IN (1,2,3)
                UNION
                    SELECT '0 - No tramitados', 1000";

$rs = $db->conn->query($isqlEsta);

$selectiesta = $rs->GetMenu2("iesta",
    $iesta,
    "0:-- Seleccione un Estado --",
    false,
    false,
    " id='iesta'");

/****************************************
********** Creacion de SQL **************
/****************************************/
if($norad){

    $filter = " r.radi_nume_radi = $norad
                and cast(r.radi_nume_radi as varchar) like '%2' ";

}else{

    if($norad){
        $filter = " cast(r.radi_nume_radi as varchar) like '%$norad%' AND ";
    }

    if($tipodepe){

        $filter .= "
            r.radi_depe_actu = $tipodepe AND ";

        if($tiusua){
            $filter .= "
                r.radi_usua_actu = $tiusua AND ";
        }
    }

    if($iesta and $iesta != 1000){
        $filter .= "
           p.pres_sol_estado = '$iesta' AND ";

    }elseif($iesta and $iesta == 1000){
        $filter .= "
           p.pres_sol_estado is null AND ";
    }

    if($expnu){

        $filter .= "
           ex.sgd_exp_numero = '$expnu' AND ";
    }

    $filter .=
        " cast(r.radi_nume_radi as varchar) like '%2'
        AND TO_CHAR(r.radi_fech_radi,'yyyy/mm/dd HH24:MI:SS') BETWEEN '$fecha_inicio 00:00:00' AND '$fecha_fin 23:59:59' ";

}


$sSQL = "

    select

       r.radi_nume_radi       as RADICADO,
       p.pres_sol_id as SOLICITUD_PRESTAMO,
       r.radi_fech_radi::date as FECHA_RADICACION,
       ex.sgd_exp_numero       as EXPEDIENTE,
       u1.usua_nomb           as USUARIO_SOLICITA,
       p.pres_sol_fech_pedi::date as FECHA_SOLICITA,
       p.pres_sol_fech_pres::date as FECHA_ENTREGA,
       p.pres_sol_fech_devo::date as FECHA_DEVOLUCION,
       u2.usua_nomb           as USUARIO_ENTREGA,
       CASE
           WHEN
               sp.param_valor = 'Prestado' THEN  'Entregado'
           WHEN 
               sp.param_valor IS NULL THEN 'No tramitado' 
       ELSE
               sp.param_valor
       END as ESTADO,
       u3.usua_nomb           as USUARIO_ACTUAL

    from
        radicado r

        left join prestamo_solicitud p
        on r.radi_nume_radi = p.radi_nume_radi

        left outer join sgd_exp_expediente ex
        on r.radi_nume_radi = ex.radi_nume_radi

        left join usuario u1
        on u1.usua_login = p.usua_login_actu

        left outer join usuario u2
        on u2.usua_login = p.usua_login_rx

        left join SGD_PARAMETRO sp
        on sp.param_nomb = 'PRESTAMO_ESTADO'
        and p.pres_sol_estado = sp.param_codi

        left join usuario u3
        on u3.usua_codi = r.radi_usua_actu
        and u3.depe_codi = r.radi_depe_actu

    WHERE
        $filter
        order by estado

    limit 1000";

$rs = $db->conn->query($sSQL);

/***************************************************
 ********* Genera html con Busqueda SQL ************
/***************************************************/

while($rs && !$rs->EOF){

  $RADICADO         = $rs->fields['RADICADO'];
  $SOLICITUD_PRESTAMO = $rs->fields['SOLICITUD_PRESTAMO'];
  $FECHA_RADICACION = $rs->fields['FECHA_RADICACION'];
  $EXPEDIENTE       = $rs->fields['EXPEDIENTE'];
  $USUARIO_SOLICITA = $rs->fields['USUARIO_SOLICITA'];
  $FECHA_SOLICITA   = $rs->fields['FECHA_SOLICITA'];
  $FECHA_ENTREGA    = $rs->fields['FECHA_ENTREGA'];
  $FECHA_DEVOLUCION = $rs->fields['FECHA_DEVOLUCION'];
  $USUARIO_ENTREGA  = $rs->fields['USUARIO_ENTREGA'];
  $ESTADO           = $rs->fields['ESTADO'];
  $USUARIO_ACTUAL   = $rs->fields['USUARIO_ACTUAL'];

  $tabla .= "
        <tr>
            <td class='first-column'>
				<label>
					<input id=\"$SOLICITUD_PRESTAMO\" name=\"checkValue[]\" value=\"$SOLICITUD_PRESTAMO\" type=\"checkbox\">
					<i></i>
				</label>
            </td>
            <td colspan=\"2\">$RADICADO</td>
            <td>$FECHA_RADICACION</td>
            <td colspan=\"2\">$EXPEDIENTE</td>
            <td colspan=\"2\">$USUARIO_SOLICITA</td>
            <td>$FECHA_SOLICITA</td>
            <td>$FECHA_ENTREGA</td>
            <td>$FECHA_DEVOLUCION</td>
            <td>$USUARIO_ENTREGA</td>
            <td>$ESTADO</td>
            <td>$USUARIO_ACTUAL</td>
        </tr>";

    $rs->MoveNext();
}

if($tabla){
    $export = "

               <form name='form1' id='form1'
                    action='../solicitar/solicitar_devolver_entregar.php'
                    method='post'>

                   <table id='mainTable' class='tablesorter table table-striped dataTable'>
                     <thead>
                         <tr>
                             <th></th>
                             <th colspan='2'>Radicado</th>
                             <th>Fecha Radicación</th>
                             <th colspan='2'>Expediente</th>
                             <th colspan='2'>Usuario Solicita</th>
                             <th>Fecha Solicita</th>
                             <th>Fecha Entrega</th>
                             <th>Fecha Devolución</th>
                             <th>Usuario Entrega</th>
                             <th>Estado</th>
                             <th>Usuario Actual</th>
                         </tr>
                     </thead>
                     <tbody>
                         $tabla
                     </tbody>
                   </table>

                   <center>

                       <input
                           class='btn btn-primary btn-sm'
                           name='solicitud'
                           type='submit'
                           value='Devolver'/>

                       <input
                           class='btn btn-primary btn-sm'
                           name='solicitud'
                           type='submit'
                           value='Entregar'/>

                   </center>

              </form>";

}


?>

<html>

<head>
    <title>Consulta</title>
    <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>

    <style>
        /* wrapper of table 2 */
        .wrapper {
          position: relative;
          padding: 0 5px;
          height: 250px;
          overflow-y: auto;
        }

        /* Magnific popup */
        #popup {
          position: relative;
          background: #FFF;
          padding: 20px;
          width: auto;
          max-width: 500px;
          margin: 20px auto;
        }
        /* Since the popup has a 20px margin, we need to adjust the wrapper position
        Note:
         this is only required because we aren't actually attaching the sticky header
         to the #popup, instead we're attaching it to the .mfp-wrap because that
         element scrolls instead of the window
        */
        #popup .tablesorter-sticky-wrapper {
          margin-left: 20px;
          margin-top: -20px;
        }

        #form1 {
          padding: 20px;
        }

        .tablesorter tr td {
          padding: 15px 0px;
        }

        .tablesorter thead tr th {
          padding: 15px;
        } 

        .first-column {
          padding-left: 15px !important;
        }

    </style>
</head>

<body>
    <form action='#' name="formulario" id="formulario" method="post">
        <div class="col-sm-12"> <!-- widget grid -->
          <h2></h2>
          <section id="widget-grid">
            <!-- row -->
            <div class="row">
              <!-- NEW WIDGET START -->
              <article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <!-- Widget ID (each widget will need unique ID)-->
                <div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">

                  <header>
                    <h2> Busqueda</h2>
                  </header>

                  <!-- widget div-->
                  <div>
                    <!-- widget content -->
                    <div class="widget-body">
                      <div class="table-responsive smart-form">
                        <table class="table table-bordered table-striped ">

                          <tr>
                              <td class=listado2 colspan=2>
                                <p>Esta busqueda solo arroja 1000 resultados, por favor
                                filtre la consulta para tener los datos especificos.</p>
                              </td>
                          </tr>

                          <tr>
                              <td class=listado2><center>Radicado</td>
                              <td class=listado2>
                                <label class="input">
                                <input type="number" name="norad" value='<?=$norad?>'>
                                </label></td>
                          </tr>

                          <tr>
                              <td class=listado2><center>Expediente</td>
                              <td class=listado2>
                                <label class="input">
                                <input type="text" name="expnu" value='<?=$expnu?>'>
                                </label></td>
                          </tr>

                          <tr>
                              <td class=listado2><center>Dependencia Actual</td>
                              <td class=listado2>
                                <label class="select">
                                    <?=$tidepe?>
                                </label>
                              </td>
                          </tr>

                          <tr>
                              <td class=listado2><center>Usuario Solicitante</td>
                              <td class=listado2>
                                <label class="select">
                                    <?=$selecttiusua?>
                                </label>
                              </td>
                          </tr>

                          <tr>
                              <td class=listado2><center>Fecha Inicial aaaa/mm/dd</td>
                              <td class=listado2>
                                <label class="input">
                                    <input type="text" id="fecha_inicio"
                                        name="fecha_inicio"
                                        placeholder="Fecha de radicacion"
                                        value="<?=$fecha_inicio?>">
                                </label>
                              </td>
                          </tr>

                          <tr>
                              <td class=listado2><center>Fecha Final aaaa/mm/dd</td>
                              <td class=listado2>
                                <label class="input">
                                    <input type="text" id="fecha_fin"
                                        name="fecha_fin"
                                        placeholder="Fecha de radicacion"
                                        value="<?=$fecha_fin?>">
                                </label>
                              </td>
                          </tr>

                          <tr>
                              <td class=listado2><center>Estado</td>
                              <td class=listado2>
                                <label class="select">
                                    <?=$selectiesta?>
                                </label>
                              </td>
                          </tr>

                          <tr>
                              <td class=listado2 colspan="2">
                                <center>
                                    <input
                                        class="btn btn-primary btn-sm"
                                        type="submit"
                                        value="Buscar"/>
                                </center>
                              </td>
                          </tr>

                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </article>
            </div>
          </section>
        </div>
    </form>

    <!-- Table generada de la consulta -->
    <?=$export?>

    <div class="pager">
            <img src="https://mottie.github.io/tablesorter/addons/pager/icons/first.png" class="first"/>
            <img src="https://mottie.github.io/tablesorter/addons/pager/icons/prev.png" class="prev"/>
            <span class="pagedisplay"></span> <!-- this can be any element, including an input -->
            <img src="https://mottie.github.io/tablesorter/addons/pager/icons/next.png" class="next"/>
            <img src="https://mottie.github.io/tablesorter/addons/pager/icons/last.png" class="last"/>
            <select class="pagesize" title="Select page size">
                <option selected="selected" value="10" class="form-control">10</option>
                <option value="20">20</option>
                <option value="40">40</option>
                <option value="100">100</option>
            </select>
            <select class="gotoPage" title="Select page number"></select>
    </div>


    <center>
      <?php
      $xsql=serialize($sSQL);
      $_SESSION['xsql']=$xsql;
      echo "<a style='border:0px' href='../adodb/adodb-doc.inc.php?".session_name()."=".session_id()."' target='_blank'><img src='../adodb/compfile.png' width='40' heigth='    40' border='0' ></a>";
      echo "<a href='../adodb/adodb-xls.inc.php?".session_name()."=".session_id()."' target='_blank'><img src='../adodb/spreadsheet.png' width='40' heigth='40' border='0'></a>";
      ?>
    </center>


  <script type="text/javascript">

    function markAll(){
        if(document.form1.elements.checkAll.checked) {
          for(i=2;i<document.form1.elements.length;i++)
            document.form1.elements[i].checked=1;
        } else {
          for(i=2;i<document.form1.elements.length;i++)
            document.form1.elements[i].checked=0;
        }
        clickTx();
    }

    $(document).ready(function() {


      //Datepicker muestra fecha
      $('#fecha_fin').datepicker({
        dateFormat : 'yy-mm-dd',
        onSelect : function(selectedDate) {
          $('#date').datepicker('option', 'maxDate', selectedDate);
        }
      });
      $('#fecha_inicio').datepicker({
        dateFormat : 'yy-mm-dd',
        onSelect : function(selectedDate) {
          $('#date').datepicker('option', 'maxDate', selectedDate);
        }
      });

      $(function() {
        $("#mainTable").tablesorter(
          {
              widthFixed : true,
              headerTemplate : '{content} {icon}', // Add icon for various themes

              widgets: ['stickyHeaders'],

              widgetOptions: {
                // jQuery selector or object to attach sticky header to
                stickyHeaders_attachTo : '.wrapper' // or $('.wrapper')
              }
                      }
          ).tablesorterPager({

              // target the pager markup - see the HTML block below
              container: $(".pager"),

              // use this url format "http:/mydatabase.com?page={page}&size={size}"
              ajaxUrl: null,

              // process ajax so that the data object is returned along with the
              // total number of rows; example:
              // {
              //   "data" : [{ "ID": 1, "Name": "Foo", "Last": "Bar" }],
              //   "total_rows" : 100
              // }
              ajaxProcessing: function(ajax) {
                  if (ajax && ajax.hasOwnProperty('data')) {
                      // return [ "data", "total_rows" ];
                      return [ajax.data, ajax.total_rows];
                  }
              },

              // output string - default is '{page}/{totalPages}';
              // possible variables:
              // {page}, {totalPages}, {startRow}, {endRow} and {totalRows}
              output: '{startRow} to {endRow} ({totalRows})',

              // apply disabled classname to the pager arrows when the rows at
              // either extreme is visible - default is true
              updateArrows: true,

              // starting page of the pager (zero based index)
              page: 0,

              // Number of visible rows - default is 10
              size: 10,

              // if true, the table will remain the same height no matter how many
              // records are displayed. The space is made up by an empty
              // table row set to a height to compensate; default is false
              fixedHeight: true,

              // remove rows from the table to speed up the sort of large tables.
              // setting this to false, only hides the non-visible rows; needed
              // if you plan to add/remove rows with the pager enabled.
              removeRows: false,

              // css class names of pager arrows
              // next page arrow
              cssNext: '.next',
              // previous page arrow
              cssPrev: '.prev',
              // go to first page arrow
              cssFirst: '.first',
              // go to last page arrow
              cssLast: '.last',
              // select dropdown to allow choosing a page
              cssGoto: '.gotoPage',
              // location of where the "output" is displayed
              cssPageDisplay: '.pagedisplay',
              // dropdown that sets the "size" option
              cssPageSize: '.pagesize',
              // class added to arrows when at the extremes
              // (i.e. prev/first arrows are "disabled" when on the first page)
              // Note there is no period "." in front of this class name
              cssDisabled: 'disabled'

          });

          $('#mainTable').find('th:first').replaceWith( "<th><input type='checkbox' onclick='markAll();' value='checkAll' name='checkAll' id='checkAll'></th>" );

      });



    });
  </script>

</body>

</html>
