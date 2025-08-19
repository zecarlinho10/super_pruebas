<?php
ini_set('display_errors', 'Off');
ini_set('display_startup_errors', 'Off');
error_reporting(7);

/**
* @author Jairo Losada   <jlosada@gmail.com>
* @author Cesar Gonzalez <aurigadl@gmail.com>
* @author Correlibre.org
* @license  GNU AFFERO GENERAL PUBLIC LICENSE
* @copyright

OrfeoGpl Models are the data definition of OrfeoGpl Information System
Copyright (C) 2013 Infometrika Ltda.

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

// Esto le dice a PHP que usaremos cadenas UTF-8 hasta el final
//mb_internal_encoding('UTF-8');
 
// Esto le dice a PHP que generaremos cadenas UTF-8
//mb_http_output('UTF-8');


  session_start();
  define('MEMORANDO', 3);
  define('SIIM2_RECEPCION', 10);

//VARIABLE INCREMENTAL PARA CONTROLAR LOS CAMPOS DE LOS USUARIOS
unset($_SESSION['INCREMENTAL1']);
$_SESSION['INCREMENTAL1']=0;

$ruta_raiz = "..";
if (!$_SESSION['dependencia'])
      header ("Location: $ruta_raiz/cerrar_session.php");

  foreach ($_GET  as $key => $valor) ${$key} = $valor;
  foreach ($_POST as $key => $valor) ${$key} = $valor;

  /**  Fin variables de session de Radicacion de Mail. **/
  include_once("$ruta_raiz/include/db/ConnectionHandler.php");
  include_once("$ruta_raiz/include/tx/usuario.php");
  include_once("$ruta_raiz/config.php");

  $db              = new ConnectionHandler("$ruta_raiz");

  //$db->conn->debug = true;
  $usuario         = new Usuario($db);

  $showtable       = 'hide';
  $hidetable       = '';
  $modificar       = 'hide';
  if ($Submit3=="ModificarDocumentos"){
	// Verificar que el radicado que viene exista
	$rsv = $db->conn->query("select radi_nume_radi from radicado where radi_nume_radi=".$nurad);
	if(!$rsv->fields){
		header('Location: '.$ruta_raiz.'/radicacion/edtradicado.php?error=No existe el radicado');
	}
  	$hidetable       = 'hide';
	$modificar       = '';
  }
  $radMail	   = $_GET["radMail"];
  $ddate           = date('d');
  $mdate           = date('m');
  $adate           = date('Y');
  $nurad           = trim($nurad);
  $hora            = date('H:i:s');
  $fechaf          = $date.$mdate.$adate.$hora;
  $dependencia     = $_SESSION["dependencia"];
  $ADODB_COUNTRECS = true;
  $fecha_gen_doc   = date("d-m-Y");
  $coddepe         = $dependencia;
  $codTipoProc     = '';
  $codusua = $_SESSION["codusuario"];
  //valor necesario para crear enlaces de los distintos elementos
  //como el sticker
  $idsession       = session_id(); //valor necesario para crear enlaces

  $_TIPO_INFORMADO = 1;
  $_enable_1       = false;
  $_enable_2       = true;
  $_name_2         = "Entidades";
  $_name_6         = "Usuario";
  $_show_type_doc  = true;
  if(!$ent && $nurad)  $ent = substr($nurad, -1);
//Mostrar el tipo de radicacion que se esta realizando
  $selTipoRad = "select
                  sgd_trad_codigo,
                  sgd_trad_descr,
                  sgd_trad_icono,
                  sgd_trad_genradsal
                from
                  sgd_trad_tiporad
                where sgd_trad_codigo = $ent";

  $rs = $db->conn->query($selTipoRad);

  if(!$rs->EOF){
      $nomEntidad = $rs->fields["SGD_TRAD_DESCR"];
  }

  $med = null;

  if ($ent == MEMORANDO) {
    $usuario_selected = 'selected';
    $med = SIIM2_RECEPCION;
  } else {
    $ciudadano_selected = 'selected';
  }

  if($rad0){
    $javascriptCapDatos = 'datorad=0';
  }else if($rad1){
    $javascriptCapDatos = 'datorad=1';
  }else if($rad2){
    $javascriptCapDatos = 'datorad=2';
  }

  //CARGAR INFORMACION SI SE TRAE DE UN ANEXO O COPIA DE DATOS
  if($radicadopadre){

      $query = "select
                a.*
              from
                radicado a
              where
                a.radi_nume_radi = $radicadopadre";

      $rs    = $db->conn->query($query);

      if(!$rs->EOF){
          $asu             = $rs->fields["RA_ASUN"];
          $ane             = $rs->fields["RADI_DESC_ANEX"];
          $cuentai         = $rs->fields["RADI_CUENTAI"];
          $tdoc            = $rs->fields["TDOC_CODI"];
          $med             = $rs->fields["MREC_CODI"];
          $coddepe         = $rs->fields["RADI_DEPE_ACTU"];
          $codusuarioActu  = $rs->fields["RADI_USUA_RADI"];
          $radi_fecha      = $rs->fields["RADI_FECH_RADI"];
          $guia            = $rs->fields["RADI_NUME_GUIA"];
          $radi_dato_001   = $rs->fields["RADI_DATO_001"]; //Campo de uso general
          $radi_dato_002   = $rs->fields["RADI_DATO_002"]; //Campo de uso general
          // $metaDatos       = $rs->fields["META_DATOS"];  // Campo para meta datos,  tipo Json para variables no propias del Sistema.
          $confidencial    = $rs->fields["SGD_SPUB_CODIGO"]; 
      }

      //Filtro por el tipo de usuario
      $result = $usuario->usuarioPorRadicado($radicadopadre);

      if($result){
          $showUsers = $usuario->resRadicadoHtml(true);
         /* $hidetable = 'hide';
          $modificar = '';*/
          $modificar = 'hide';
          $showtable = '';
      }
  }

  //CARGAR INFORMACION SI SE ENVIA NUMERO DE RADICADO PARA MODIFICAR
  if($nurad){
     $query = "select
                a.*
              from
                radicado a
              where
                a.radi_nume_radi = $nurad";

    $rs    = $db->conn->query($query);

      if(!$rs->EOF){
          $asu             = $rs->fields["RA_ASUN"];

          $radicadopadre   = $rs->fields["RADI_NUME_DERI"];
          $ane             = $rs->fields["RADI_DESC_ANEX"];
          $cuentai         = $rs->fields["RADI_CUENTAI"];
          $tdoc            = $rs->fields["TDOC_CODI"];
          $med             = $rs->fields["MREC_CODI"];
          $coddepe         = $rs->fields["RADI_DEPE_ACTU"];
          $codusuarioActu  = $rs->fields["RADI_USUA_RADI"];
          $radi_fecha      = $rs->fields["RADI_FECH_RADI"];
          $fecha_gen_doc   = $rs->fields["RADI_FECH_OFIC"];
          $guia            = $rs->fields["RADI_NUME_GUIA"];
          $numFolio        = $rs->fields["RADI_NUME_FOLIO"];
          $numAnexo        = $rs->fields["RADI_NUME_ANEXO"];
          $esta_fisico     = $rs->fields["ESTA_FISICO"];
          $radi_dato_001   = $rs->fields["RADI_DATO_001"]; //Campo de uso general
          $radi_dato_002   = $rs->fields["RADI_DATO_002"]; //Campo de uso general
          $metaDatos       = $rs->fields["META_DATOS"];  // Campo para meta datos,  tipo Json para variables no propias del Sistema.
          $confidencial       = $rs->fields["SGD_SPUB_CODIGO"];
	if($coddepe=='999'){
		header('Location: '.$ruta_raiz.'/radicacion/edtradicado.php?error=Radicado archivado');
	}
      }

      if($metaDatos){
        $camposFormulario = array(
            "numContrato",
            "numDocumento",
            "numPedido",
            "numImporte",
            "tipoMoneda",
            "numOrdenCompra",
            "numAcepServicio",
            "tipoProceso",

        );
        $metaDatosjson=json_decode($metaDatos);

        foreach($camposFormulario as $campo){
           ${$campo} = $metaDatosjson->{$campo};

        }

      }

      $date1 = date_create($radi_fecha);

      list($adate, $mdate, $ddate)    = explode( '-', date_format($date1, 'Y-m-d') );
	  if ($fecha_gen_doc){
      	list($adate1, $mdate1, $ddate1) = explode( '-', substr($fecha_gen_doc,0,10));
	    $fecha_gen_doc = "$ddate1-$mdate1-$adate1";
	  }

      $ent = substr($nurad,-1);

      //Filtro por el tipo de usuario
      $result = $usuario->usuarioPorRadicado($nurad);

      if($result){
          $showUsers = $usuario->resRadicadoHtml();
          $hidetable = 'hide';
          $modificar = '';
          $showtable = '';
      }

      $varEnvio  = "nurad=$nurad&ent=$ent";
      $senddata  = "<input id='nurad' name='nurad' value='$nurad' type=hidden>";
      $senddata .= "<input name='idCodigo' value='$nurad' type=hidden>";
  }

  if($ent == 2 || $ent == 9){

	if($nurad){$condicion_depe = " and d.depe_codi ='$coddepe'"; }

      $query    = "select ".
          $db->conn->Concat( "d.depe_codi", "'-'", "d.depe_nomb" ).", d.depe_codi
              from dependencia d 
              where d.depe_estado = 1
              $condicion_depe
              ORDER BY d.DEPE_CODI, d.DEPE_NOMB";
  }else{
      $query    = "select ".
          $db->conn->Concat( "d.depe_codi", "'-'", "d.depe_nomb" ).", d.depe_codi
          from
            dependencia d
            inner join usuario u on u.depe_codi = d.depe_codi
            and u.usua_codi   = 1
            and u.usua_esta   ='1'
            and d.depe_estado = 1
          where 
            u.depe_codi   = $dependencia
          order by
            d.depe_codi, d.depe_nomb";
  }

  $rs = $db->conn->query($query);
if($_TIPO_INFORMADO==1){
 $depselect = $rs->GetMenu2("coddepe", $coddepe, "0:-- Seleccione una Dependencia --",false,false,"class='select' id='coddepe'");
}else if ($_TIPO_INFORMADO==2){
 $depselect = $rs->GetMenu2("coddepe", $coddepe, false,false, "class='select'  id='coddepe'");
}

    $queryData  = "select ".
                    $db->conn->Concat( "d.depe_codi", "'-'", "d.depe_nomb" ).", d.depe_codi
                from
                dependencia d
		where depe_estado = 1 order by 1 asc";

    $rs = $db->conn->query($queryData);

if($_TIPO_INFORMADO==1){
 $depselectInf = $rs->GetMenu2 ("coddepe",$coddepe,"0:-- Seleccione una Dependencia --",false, false, "class='form-control custom-scroll' id='informar'");
}else if ($_TIPO_INFORMADO==2){
 $depselectInf = $rs->GetMenu2 ("coddepe",$coddepe,"",false,false,"class='form-control custom-scroll' multiple='multiple' id='informar' style='height: 15%;' ");
}


  $query    = "select
                mrec_desc, mrec_codi
               from medio_recepcion
               where mrec_codi <> 0
               order by mrec_codi";

  $rs       = $db->conn->query($query);
  if($tipoMedio=="eMail"){
      $med=4;
      if(isset($uid)){
	      include_once($ruta_raiz."/include/class/parserXmlFactura.php");
	      $isqlRem = "select * from radimail_adjunto where type='TEXT/XML' and radimail_id='$uid'";
	      $ans = $db->conn->query($isqlRem);
	      $is_facturacion = false;
          if(!$ans->EOF){
              $nombre=$ans->fields['NAME'];
              $nombre = $ruta_raiz.'/bodega/tmp/radimail/'.$nombre.".xml";
              $parser = new ParserXmlFactura();
              $parser->getInfo($nombre);
              $arbol = $parser->extractTercero();
              //$db->conn->debug=true;
              $resultRem = $usuario->usuarioPorDocumento($arbol['id']);
              // var_dump($arbol);
              if($resultRem){
                  $showUsers = $usuario->resRadicadoHtml(true);
                  # $hidetable = 'hide';	
                  $showtable = '';
              }
              $is_facturacion = true;		  
	      }else{
              $remI = 0;
              $radicadoRem = array();
              do{
                  $sqlRem = "select radi_nume_radi from sgd_dir_drecciones where sgd_dir_mail='";
                  $existe = isset($_GET['emailRem_'.$remI]);
                  if($existe){
                      $emailRemTmp=$_GET['emailRem_'.$remI];
                      $sqlRem .=$emailRemTmp."'"; 
                      $rsRem = $db->conn->query($sqlRem);
                      if(!$rsRem->EOF){
                          $numradRem = $rsRem->fields['RADI_NUME_RADI'];
                          $existe=false;
                      }
                      $remI = $remI +1;
                  }
              }while($existe);        
              if(isset($numradRem)){
                  $resultRem = $usuario->usuarioPorRadicado($numradRem);
                  if($resultRem){
                      echo $numradRem;
                      $showUsers = $usuario->resRadicadoHtml(true);
                      # $hidetable = 'hide';
                      $showtable = '';
                  }


              }
          }
      }
  }

$medioRec = $rs->GetMenu2("med",
                               $med,
                            '',
                            false,
                            "",
                            "class='select'" );

  $query    = "select
                  sgd_tpr_name
                  ,sgd_tpr_codigo
                from
                  sgd_tpr_tpdcumento
                where
                  sgd_tpr_tp$ent     ='1'
                  and sgd_tpr_radica ='1'
                  order by sgd_tpr_name";

  $opcMenu  = "0:-- Seleccione un tipo --";
  $fechaHoy = date("Y-m-d");
  $fechaHoy = $fechaHoy . "";
  $rs       = $db->conn->query($query);
  $tipoDoc  = $rs->GetMenu2("tdoc",
                            $tdoc,
                            "$opcMenu",
                            false,
                            "",
                            "id='tdoc' title='Seleccione el tipo documental' class='ecajasfecha'");
  $tipoForm =  array("Facturación");
$nuradFormato = substr($nurad, 0,4)."-".substr($nurad, 4,$digitosDependencia)."-".substr($nurad,4+$digitosDependencia,7)."-".substr($nurad, -1);
  
?>

<html>
<!--<meta charset="UTF-8">-->
<head>
  <?php include_once("$ruta_raiz/htmlheader.inc.php") ?>
<link rel="stylesheet" href="../tooltips/jquery-ui.css">
<script src="../include/bootbox.min.js"></script>
<script src="../include/bootbox.locales.min.js"></script>
<script src="../js/jquery.maskMoney.js"></script>
<script src="../js/gethtmlform.js">  </script>
<script src="../js/asignacionEtapaRadicacion.js">  </script>
 <!-- Al colocar esto hace confilcto <script src="../tooltips/jquery-1.10.2.js"></script>-->
<link href="../estilos/font-awesome.css" rel="stylesheet">
<script src="../tooltips/jquery-ui.js"></script>
<link rel="stylesheet" href="../tooltips/tool.css">
<script src="../tooltips/tool.js"></script>
<style type="text/css">
	#tableshow > tr >td>label>input{
	 font-size: 10px;
	}
	#tableshow > tr >td>label>select{
	  font-size: 10px;
	}
	th.tdsmall{
		width: 8%
	}
	.inbox-download-list li > *:first-child {
		width: 250px;
	}
</style>
</head>

<body>

<div style="padding-top:5px;padding-left:25px"><h4>* Campos Obligatorios</h4></div>
<form  method="post" name="formulario" id="formulario">

  <input type=hidden name='ent' id='ent' value='<?=$ent?>'>
  <INPUT TYPE=HIDDEN NAME=radicadopadre value='<?=$radicadopadre ?>'>

  <div id="content" style="opacity: 1;">
    <div class="row">
      <div class="col-lg-3">
          <h1 class="page-title txt-color-blueDark">
              Radicaci&oacute;n <?=$nomEntidad?>
              <?=$tRadicacionDesc?>
              (Dep <?=$dependencia?>)
	      <p><small id="idradi"><?=$nuradFormato?> </small></p>
              <p><small id="idrad" style="display:none;"> <?=$numrad?> <?=$encabezado?></small></p>
          </h1>
      </div>

      <div class="col-lg-6 smart-form">

          <section class="col col-3">
            <label class="label">
              DD / MM / AAAA
            </label>
            <h6> <?=$ddate?> / <?=$mdate?> / <?=$adate?> </h6>
          </section>

          <section class="col col-3">
            <label class="label">
              Referencia

            <?php
            if($_SESSION["PERM_LISTA_ELEGIBLES"]>=1){

               echo '<a id="idOpec" title="Trae Listado de Aspirantes de la convocatoria, según la Opec Escrita."  href="javascript:void(0);" class="btn btn-sm btn-primary"><i class="fa fa-plus-circle"></i>OPEC</a>';
            }

	/*
	 * Actualizacion de permisos para modificacion
	 * @neiderlar abr-2021
	 * SuperTransporte
	 * De acuerdo al permiso de modificacion muestra o no el icono para anexos
	 */
	 
	// Permisos de modificacion para el usuario
  if (!$_SESSION['usua_per_modifica']){
     $perm_modifica = true;
   }else{
    $perm_modifica = false;
    $visible = "readonly";
   }
   
   if($perm_modifica == true){
   }else{
    $visible = "";
   }
            ?>
            </label>
            <label class="input">
              <input id="cuentai" title="Coloque aquí un número de referencia de su comunicación" name="cuentai" type="text"  maxlength="20" value="<?= $cuentai; ?>">
            </label>
          </section>

          <section class="col col-3">
              <label class="label">
                Gu&iacute;a
              </label>
              <label class="input">
		            <input type=text name='guia'title="Si tiene un número de guía digítelo."  id='guia' onkeyup="numberLetter()" value="<?=$guia?>" size="35">
              </label>
          </section>

          <section class="col col-3">
            <label class="label">
              Fecha Doc. dd/mm/aaaa
            </label>
            <label class="input"> <i class="icon-append fa fa-calendar"></i>
              <input type="text" id="fecha_gen_doc"  name="fecha_gen_doc" placeholder="Fecah de radicacion" value="<?=$fecha_gen_doc ?>">
            </label>
          </section>
        </div>

<? // Final validacion permiso modificacion ?>

        <div id="showRadicar" class="col-lg-3 <?=$hidetable?> showRadicar">
            <a data-toggle="modal" name='Submit3' value='Radicar' class="btn btn-primary btn-lg btn-block pull-right header-btn radicarNuevo">
              <i class="fa fa-circle-arrow-up fa-lg"></i>
              Radicar documento
            </a>
        </div>

        <div id="showModificar" class="col-lg-3 <?=$modificar?>">
          <a data-toggle="modal" id="modificaRad" name="Submit44" class="btn bg-color-greenDark txt-color-white btn-lg btn-block">
            Modificar <?=$nurad?>
            <?=$senddata?>
          </a>

          <label id="sticker">
            <a href="javascript:void(0);" onClick="window.open ('./stickerWeb/index.php?<?=$varEnvio?>&alineacion=Center','sticker<?=$nurad?>','menubar=0,resizable=0,scrollbars=0,width=450,height=180,toolbar=0,location=0');" class="btn btn-link">Sticker</a>
            <a href="../verradicado.php?&recargartab=true&<?=$idsession?>&verrad=<?=$nurad?>#tabs-c" class="btn btn-link">Ver radicado</a>
          </label>

          <label id="asociar">
            <a  href="javascript:void(0);" onClick="window.open ('../uploadFiles/uploadFileRadicado.php?busqRadicados=<?=$nurad?>&Buscar=Buscar&<?=$varEnvio?>&alineacion=Center','busqRadicados=<?=$nurad?>','menubar=0,resizable=0,scrollbars=0,width=550,height=280,toolbar=0,location=0');" class="btn btn-link">Asociar Imagen</a>
          </label>

          <label id="tipificar">
            <a  href="javascript:void(0);" onClick="window.open ('../radicacion/tipificar_documento.php?nurad=<?=$nurad?>&ind_ProcAnex=N&codusua=<?=$codusua?>&coddepe=<?=$coddepe?>&codusuario=<?=$codusua?>&dependencia=<?=$coddepe?>&tsub=0&codserie=0','busqRadicados=<?=$nurad?>','menubar=0,resizable=0,scrollbars=0,width=650,height=480,toolbar=0,location=0');" class="btn btn-link">Tipificar</a>
          </label>
          <label id="asociarRad">
            <a  href="javascript:void(0);" onClick="window.open ('../vinculacion/mod_vinculacion.php?verrad=<?=$nurad?>&codusuario=<?=$codusua?>&dependencia=<?=$coddepe?>','Vinculacion_Documento <?=$nurad?>','menubar=0,resizable=0,width=750,height=500,scrollbars=yes');" class="btn btn-link">Asociar Radicado</a>
          </label>
          <label id="GEnerarImagen">
            <a  href="javascript:void(0);" onClick="generarImagenResumen();" class="btn btn-link">Generar Im&aacute;gen</a>
          </label>
 
        </div>

     </div>

     <div id="alertmessage"></div>

        <section id="widget-grid">

          <!-- row -->
          <div class="row">

            <!-- NEW WIDGET START -->
            <article class="col-lg-12">

              <div data-widget-editbutton="false" id="wid-id-0" role="widget">

                  <!-- widget content -->
                  <div class="col col-12">

                      <label class"label"> * Tipo de Remitente Destinatario <br> &nbsp; Buscar usuario radicador </label>
                      <section id="formsearch" class="form-inline smart-form">
                        <section class="col col-1">
                            <?php if($_SESSION['USUA_PERM_MOD_REMITENTE']>=1){?>
			    <a id="idnuevo" title="Sólo si su destinatario no se encuentra en la búsqueda ingrese uno nuevo."  href="javascript:void(0);" class="btn btn-sm btn-primary"><i class="fa fa-plus-circle"></i> Nuevo </a>
                            <?php }?>
			          </section>

		<section  class="col col-2">
			<label class="select">
				<select id="tipo_usuario" class="form-control input-sm">
					<option value='0' <?php echo $ciudadano_select?> >Ciudadano / Empresas </option>
				<?php if ($_enable_1 == true){ ?> <option value='1' <?php echo $esp_select?> >ESP </option> <?php } ?>
				<?php if ($_enable_2 == true){ ?> <option value='2' <?php echo $entidad_selected?> > <?=$_name_2?> </option><?php } ?>
					<option value='6' <?php echo $usuario_selected?> ><?=$_name_6?></option>
				</select>
			</label>
		</section>

		<section class="col col-2">
			<label class="input">
				<i class="icon-prepend fa fa-search"></i>
				<input type=text id='documento_us' class="required alphanumeric" placeholder="* Documento">
			</label>
		</section>

		<section class="col col-2">
			<label class="input">
				<i class="icon-prepend fa fa-search"></i>
				<INPUT type=text id='nombre_us' value="" placeholder="Nombre">
			</label>
		</section>

		<section class="col col-2">
			<label class="input">
				<i class="icon-prepend fa fa-search"></i>
				<input type=text id='telefono_us' value="" placeholder="Tel&eacute;fono">
			</label>
		</section>

		<section class="col col-2">
			<label class="input">
				<i class="icon-prepend fa fa-search"></i>
				<INPUT type=text id='mail_us' value="" placeholder="Correo Electronico">
			</label>
		</section>

	</section>
<br><br><br>
			<!--Muestra Resultados de la busqueda-->
			<section id="showAnswer" class="col-lg-12 hide well">
				<ul id="resBusqueda" class="inbox-download-list"> </ul>
			</section>
		</div>

			<section id="tableSection" class="well col-lg-12 smart-form <?=$showtable?>">
				<table class="table table-bordered">
						<thead>
							<tr>
								<th style="width: 3%"></th>
								<th>Tipo Documento</th>
								<th class="tdsmall">Documento</th>
								<th>Nombres</th>
								<th>Apellidos</th>
								<th class="tdsmall">Telefono</th>
								<th>Direcci&oacute;n</th>
								<th>Correo Electronico</th>
								<th class="tdsmall">Dignatario</th>
								<th class="tdsmall">Pais</th>
								<th class="tdsmall">Departamento</th>
								<th class="tdsmall">Municipio</th>
							</tr>
						</thead>
						<tbody id="tableshow">
							<?=$showUsers?>
						</tbody>
				</table>
			</section>
			</div>
		</article>
		<!-- WIDGET END -->
	</div>
	</section>

		<div class="col-lg-12"> </div>
		<br />

    <div class="well <?=$modificar?>  col col-12" id="inforshow">

      <section class="smart-form col col-4">
           Informar a:
          <i class="fa fa-arrow-circle-down fa-2x" id="btnInformarDown"></i>
          <i class="fa fa-arrow-circle-up divInformar fa-2x" id="btnInformarUp"></i>
          <div id="divInformar" class=" divInformar ">
            <section>
              <label class="label">
                  Dependencia
              </label>
              <label class="select">
                  <?=$depselectInf?>
              </label>
            </section>
            <?php if($_TIPO_INFORMADO == 1){ ?>
            <section>
              <label class="label">
                  Usuario
              </label>
              <label class="textarea">
                  <label class="textarea">
                      <select name="coddepe" multiple="multiple" id="informarUsuario">
                          <option value="0">-- Seleccione un Usuario --</option>
                      </select>
                  </label>
              </label>
            </section>
            <?php } ?>
            <section class="smart-form">

                <label class="label">
                    Usuarios Seleccionados para notificar
                </label>

                <div class="inline-group" id="showusers"></div>

                <div class="alert alert-block alert-success hide">
                    <a class="close" data-dismiss="alert" href="#">×</a>
                    <div class="inline-group" id="showresult"></div>
                </div>

            </section>
            <section>
                <label>
                    <!-- Button trigger modal -->
                    <a data-toggle="modal" id="accioninfousua" class="btn btn-success btn-sm header-btn hidden-mobile" ><i class="fa fa-circle-arrow-up fa-lg"> </i> Informar </a>
                </label>
            </section>
          </div>
       </section>
    </div>

          <section class="well smart-form col col-12">
            <div class="row">
              <section class="col col-6">
                <label class="label">
                  * Asunto
                </label>
                <label class="textarea">
                  <textarea id="asu" name="asu" cols="70"  rows="4" ><?=$asu?></textarea>
                </label>
              </section>
              <section class="col col-6">
                <label class="label">
                <?php
                 if($ent==2){
                  echo "Medio de recepci&oacute;n ";
                 }else{
                   echo "Medio de env&iacute;o ";
                 } 
                 ?> 
                </label>
                <label class="select">
                  <?=$medioRec?>
                </label>
              </section>
              <section class="col col-6">
                <label class="label">
                  No. Folios
                </label>
                <label class="input">
                  <input name="nofolios" id="nofolios" type="text" size="10" onkeypress="return justNumbers(event);" maxlength="5" value="<?=$numFolio?>">
                </label>
              </section>
              <section class="col col-6">
                <label class="label">
                  No. Anexos
                </label>
                <label class="input">
                  <input name="noanexos" id="noanexos" type="text" size="10" onkeypress="return justNumbers(event);" maxlength="5"  value="<?=$numAnexo?>">
                </label>
              </section>
              <section class="col col-6" hidden>
                <label class="label">
                  Apoderado
                </label>
                <label class="input">
                  <input name="radi_dato_001" id="radi_dato_001" type="text" maxlength="200"  value="<?=$radi_dato_001?>">
                </label>
              </section>
              <section class="col col-6">
                <label class="label">
                  Descripci&oacute;n Anexos
                </label>
                <label class="input">
                  <input name="ane" id="ane" type="text" maxlength="1000" value="<?=$ane?>">
                </label>
              </section>
              <section class="col col-6" hidden>
                <label class="label">
                  Demandante
                </label>
                <label class="input">
                  <input name="radi_dato_002" id="radi_dato_002" type="text" maxlength="200"   value="<?=$radi_dato_002?>">
                </label>
              </section>
              <?php if ($_SESSION["varEstaenfisico"] == 1){ ?>
              <section class="col col-6">
                <label class="label">
                  Fisico en archivo
                </label>
                <label class="input">
                  <input name="esta_fisico" id="esta_fisico" type="checkbox" <?php if ($esta_fisico==1){echo " checked";} ?> >
                </label>
              </section>
              <?php } ?>
              <?php
                // --------------------------------- //
                // La sentencia sql lista los        //
                // procesos que tengan un formulario //
                // en la etapa 1 (radicacion)  y    //
                // en activo = 1 (activo)           //
                // --------------------------------- //
                $sqlProcesoForm= "SELECT pr.sgd_prc_descrip, p.id   FROM projects p
                                  left join sgd_prc_proceso pr
                                  ON p.proceso=pr.sgd_prc_codigo
                                  where p.etapa<=1 and p.activo=1";

                $rs = $db->conn->query($sqlProcesoForm);
                $procesoselect = $rs->GetMenu2 ("numProceso",$codProc,"0:-- Seleccione un proceso --",false,false,"class='select' id='numProceso' ");
        	if($ent == 2){
	      ?>
	
              <section class="col col-3">
                <label class="label">
                  Proceso:
                </label>
                <label class="select" >
                    <?=$procesoselect?>
                </label>
              </section>
		<?}?>
              <section class="col col-6">
                <?
                $conf0="";
                $conf1="";
                $conf2="";
                  if($confidencial==0) $conf0="checked";
                  if($confidencial==1) $conf1="checked";
                  if($confidencial==2) $conf2="checked";
                ?>
                <label class="label">
                  Nivel de Seguridad:
                </label>
                <input type="radio" name="nivelSeguridad" id="publico" value="0" <?=$conf0?>> Público.
                <input type="radio" name="nivelSeguridad" id="confidencial" value="1" <?=$conf1?>> Confidencial.
                <input type="radio" name="nivelSeguridad" id="reservado" value="2" <?=$conf2?>> Reservado.
              </section>
              <section class="col col-4">
                <?
                echo("confidencial:" . $confidencial);
                ?>
              </section>
              <section class="col col-4">
			   </section>

			<div id="asignacion" class="row">
              <?php if ($_show_type_doc == true) { ?>
              <section class="col col-6">
                <label class="label">
                  Tipo Documental
                </label>
                <label class="select">
                  <?=$tipoDoc?>
                </label>
              <?php }else{ ?>
              <input type="hidden" value="null" name="tdoc">
              <?php }  ?>
              </section>
              <section class="col col-6">
                <label class="label">
                  *Dependencia
                </label>
                <label class="select">
                  <?=$depselect?>
                </label>
              </section>
			</div>
              <?php
                //    En la variable pila se guardan     //
                //    las respuestas de los formularios  //
                //    que tenga el radicado previamente  //
                try {
                  //check if
                  if($nurad) {
                    //throw exception if email is not valid
                    $radTemp=$nurad;
                  }else {
                    $radTemp=$radicadopadre;
                  }

                }

                catch (customException $e) {
                  echo $e->errorMessage();
                }

                if($radTemp){

                    $sqlFormsSaved= "SELECT rad_meta_datos FROM sgd_rad_metadatos where radi_nume_radi = $radTemp";
                    $rs = $db->conn->query($sqlFormsSaved);
                    $pila = array();
                    foreach ($rs as $key ) {
                      // echo "<br> hey <br>";
                      // echo ($key);
                      foreach($key as $posicion)
                        {
                            $posicion= json_decode($posicion,true);
                        //    var_dump($posicion);
                          //  echo "<br> posicion: ".($posicion);
                              $pila = array_merge($pila, $posicion);
                      }
                      //echo "<br> termina value";
                    }
                    //var_dump($pila);
                }
              ?>

              <script>
              //llama a construir el formulario que sea seleccionado.

              var pila =  <?php echo json_encode($pila);?>;
              $(function() {
                $("#numProceso").on('change', function(){
                  var selectValue = $(this).val();
				          getDataAsignation(selectValue);
                  construirFormulario(selectValue, pila);
                }).change();
              });

                $("#btnInformarDown").click(function(){

                    $("#divInformar").show();
                    $("#btnInformarDown").hide();
                    $("#btnInformarUp").show();
                });
                $("#btnInformarUp").click(function(){
                    $("#divInformar").hide();
                    $("#btnInformarDown").show();
                    $("#btnInformarUp").hide();
                });
                function regresar(){
                  //No borrar
                }

              </script>

              <style>
                .divOculto {
                  display: none;
                  }

                .divInformar{
                  display: none;
                }
              </style>

            </div>



            <div class="row divOculto "  id="divFact">
            </div>
            </div>
          </section>
        <br/>
        <div class="row">
            <div class="col-lg-9"></div>
            <div id="copyradicar"></div>
        </div>

      </div>


  </form>



  <a id="skeleton" href="javascript:void(0);"
     onclick="window.open ('./stickerWeb/index.php?<?=$idsession?>&nurad=xxxxxx&ent=<?=$ent?>','stickerxxxxxx','menubar=0,resizable=0,scrollbars=0,width=450,height=180,toolbar=0,location=0');"
  class="btn btn-link hide">Sticker</a>

  <a id="skeleton8" href="../verradicado.php?&recargartab=true&<?=$idsession?>&verrad=xxxxxx#tabs-c" class="btn btn-link hide">Ver radicado</a>

  <a id="skeleton9" href="javascript:void(0);"
     onClick="window.open ('../uploadFiles/uploadFileRadicado.php?<?=$idsession?>&busqRadicados=xxxxxx&Buscar=Buscar&alineacion=Center','busqRadicados=xxxxxx','menubar=0,resizable=0,scrollbars=0,width=550,height=280,toolbar=0,location=0');"
  class="btn btn-link hide">Asociar Imagen</a>

<a id="skeleton10" href="javascript:void(0);" onClick="window.open ('../radicacion/tipificar_documento.php?nurad=xxxxxx&ind_ProcAnex=N&codusua=<?=$codusua?>&coddepe=<?=$coddepe?>&codusuario=<?=$codusua?>&dependencia=<?=$coddepe?>&tsub=0&codserie=0','busqRadicados=<?=$nurad?>','menubar=0,resizable=0,scrollbars=0,width=650,height=480,toolbar=0,location=0');" class="btn btn-link hide">Tipificar</a>

                                                                                                                                                            <a id="skeleton11"  href="javascript:void(0);" onClick="window.open ('../vinculacion/mod_vinculacion.php?verrad=xxxxxx&codusuario=<?=$codusua?>&dependencia=<?=$coddepe?>','Vinculacion_Documento <?=$nurad?>','menubar=0,resizable=0,width=750,height=500,scrollbars=yes');" class="btn btn-link hide">Asociar Radicado</a>

  <label class='radio userinfo hide'>
      <input type="checkbox"  checked name='radio[]' value=''><i></i>
  </label>

  <script type="text/javascript">
function justNumbers(e)
{
 var keynum = window.event ? window.event.keyCode : e.which;
 if ((keynum == 8) || (keynum == 46))
 return true;
 return /\d/.test(String.fromCharCode(keynum));
}

      function numberLetter(){

             var letters = /^[0-9a-zA-Z]+$/i;
             var e=document.getElementById('guia');
            if(!e.value.match(letters))
            {
                 var data=e.value;
               //  document.form1.text1.focus();
                 e.value=data.slice(0,-1);
            }
            return;

        }  

	/*FUNCION PARA MOSTRAR VENTANA EMERGENTE
	 */
	function mostrarVentana(url,nom){
		//definimos la altura y la anchura de la ventana
		var altura = 380;
		var anchura = 550;

		//Calculamos la posicion x e y para centrar la ventana
		var x = parseInt((window.screen.width/2)-(anchura/2));	
		var y = parseInt((window.screen.height/2)-(altura/2));

		window.open(url,nom,'width='+anchura+',height='+altura+',top='+y+',left='+x+',scrollbars=yes');
	}

    $(document).ready(function() {

      var ALLDATA;
      var INCREMENTAL1 = 0;
      var EJECUCION = false;

      // DO NOT REMOVE : GLOBAL FUNCTIONS!
      pageSetUp();

      $('#copyradicar').html($('#showRadicar').clone());

      //Datepicker muestra fecha
      $('#fecha_gen_doc').datepicker({
        dateFormat : 'dd-mm-yy',
        onSelect : function(selectedDate) {
          $('#date').datepicker('option', 'maxDate', selectedDate);
        }
      });

    /**
     * Generacion de eventos para los usuarios seleccionados
     * permitiendo cambiar la informacion antes de ser enviada al
     * servidor. Guardando de esta manera los datos del usuario con
     * las modificiaciones necesarias
    */
    $("body").on("click", '.fa-check',function(){
        $('label[name^="inp_"]').addClass('hide');
        $('div[name^="div_"]').removeClass('hide');
        var iddiv = $(this).parent().attr('name').substring(4);
        var tex_nuevo = $('label[name=inp_' + iddiv + ']').find('input').val();
        var div_nuevo = $('div[name=div_' + iddiv + ']').clone();
        $('div[name=div_' + iddiv + ']').text(tex_nuevo);
        $('div[name=div_' + iddiv + ']').append(div_nuevo.children());
    });

    /**
      * Si el formulario es llamado desde anexos para modificar la información
      * o si se acaba de radicar y debemos modificar datos mostrarmos el boton
      * de modificacion duplicado en la parte superior y en la inferior.
     */
    <?php if($modificar != 'hide'){ ?>
      $('#copyradicar').html($('#showModificar').clone());
    <?php } ?>

    /**
     * Generacion de eventos para los usuarios seleccionados
     * permitiendo cambiar la informacion antes de ser enviada al
     * servidor. Guardando de esta manera los datos del usuario con
     * las modificiaciones necesarias
     */
    $("body").on("click", '#informar', function(){

        var values = $(this).val();
<?php if($_TIPO_INFORMADO==1){ ?>
        $.post( "./ajax_buscarUsuario.php", {searchUserInDep : values }).done(
            function( data ) {
                $('#informarUsuario').html(data[0]);
            }
        );
<?php }else if ($_TIPO_INFORMADO==2){?>
        $.post( "./ajax_buscarUsuario.php", {MsearchUserInDep : values }).done(
            function( data ) {
		  $('#showusers').html(data[0]);
            }
        );
<?php } ?>
    });

    /**
     * Generacion de eventos para los usuarios seleccionados
     * Selecciona los usuarios y los muestra para informar con
     * el radicado seleccionado.
     */
<?php if($_TIPO_INFORMADO==1){ ?>
    $("body").on("change", '#informarUsuario', function(){
        $('#informarUsuario :selected').each(function(i, selected){
            var newUser = $('.userinfo').last().clone();
            var text    = $(selected).text();
            var value   = $(selected).val();

            newUser.removeClass('hide');
            newUser.append(text);
            newUser.find('input').val( $('#informar').val() + '_' + value);
          if(value != 0)
            $('#showusers').append(newUser);
        });
    });
<?php } ?>
    $("body").on("click", '#accioninfousua', function(){
        var text = [];
        var cont_usi = 0;
<?php if($_TIPO_INFORMADO==1){ ?>
        $('#showusers').find('input').each(function(index, value){
            text.push($(value).val());
            cont_usi = cont_usi + 1;
        });
        if (cont_usi > 0)
        {
            bootbox.alert("Radicado Informado a " + cont_usi + " usuario(s)");
        }

<?php }else if ($_TIPO_INFORMADO==2){ ?>
        $('#showusers').find('input:checked').each(function(index, value){
            text.push($(value).val());
        });
<?php } ?>
        var nurad = $('input[name="nurad"]').val();

        $.post("./ajax_informarUsuario.php", {addUser : text, radicado: nurad}).done(
            function( data ) {
                $('#showresult').text(data['true']);
                $('#showresult').parent().removeClass('hide')
            }
        );
    });

    $("body").on("click", '.fa-pencil',function(){
        var texto = $(this).parent().attr('name');
        $.each($('[name^="inp_' + texto + '"]'), function( index, value ) {
            $(value).removeClass('hide');
        });

        $.each($('[name^="div_' + texto + '"]'), function( index, value ) {
            $(value).addClass('hide');
        });
    });
<?php if($_TIPO_INFORMADO==1){ ?>
    $("body").on("change", '.informarusuarios',function(){
        var content = $(this).val();
        $('#showusers').append("<label class='radio'><input type='radio' name='radio-inline' checked=''><i></i>" +
                        content + "</label>" );
    });
<?php } ?>

    /**
     * Permite crear un nuevo usurio mostrando los campos vacios y
     * dejando que el usuario registre los datos de la persona que necesita.
     * las modificiaciones necesarias
     * Se envia en el codigo dos xx para identificar que es un usuario nuevo.
     * Cuando se carga el usuario de un radicado ya existente en cambio de las dos xx
     * se muestra el codigo con el cual se guardo.
    */

    $("#idnuevo").on("click",function(){
        var iddata = [{ "CODIGO": 'XX' + INCREMENTAL1,
                        "NOMBRE":"",
                        "TELEF":"",
                        "EMAIL":"",
                        "CEDULA":"",
                        "PAIS":"COLOMBIA",
                        "PAIS_CODIGO":"170",
                        "DEP":"D.C.",
                        "DEP_CODIGO":"11",
                        "MUNI":"BOGOTA",
                        "MUNI_CODIGO":"1",
                        "TIPO":$('#tipo_usuario').val(),
                        "APELLIDO":""}];

        $.post( "./ajax_buscarUsuario.php", {addUser : JSON.stringify(iddata)}).done(
            function( data ) {
                $('table').append(data[0]);
                $('#tableSection').removeClass('hide');
            }
        );

        INCREMENTAL1++;

    });

    /**
      * Permite traer datos de una convocatoria desde SIMO / OPEC.
      */

    $("#idOpec").on("click",function(){

        var idOpec = $("#cuentai").val();

        $.post( "../include/ajax/cnsc/datosConvocatorias.php", {idOpec : idOpec}).done(
            function( data ) {

                $("#metaDatos").val( JSON.stringify(data));
                var nombreEntidad = data.nombreEntidad;
                var idEmpleo      = data.idEmpleo;
                var idVersionOpec = data.idPublicacionBnle;
                var message = 'Entidad: ' + nombreEntidad + ', Opec: ' + idEmpleo + ',<br> Numero Convocatoria: ' + data.idConvocatoria + ',  '+ data.nombreConvocatoria;
                mostrarAlert({type : 'info', message : message});

                $.post( "../include/ajax/cnsc/datosConvocatorias.php", {versionLista : idVersionOpec}).done(
                    function( data ) {
                        //var INCREMENTAL1=0;
                        var datosUsuarios =  JSON.stringify(data);
                        var message = 'jsonUsuarios: ' + datosUsuarios;
                        for (i = 0; i < data.length; i++) {
                            metaDatos= JSON.stringify(data[i]);
                            // mostrarAlert({type : 'info', message : message});
                            objUs = data[i];
                            codigoDaneMunicipio = objUs.codigoDaneMunicipio.toString();
                            codigoDaneMunicipio = codigoDaneMunicipio.substring(codigoDaneMunicipio.length - 3, codigoDaneMunicipio.length);

                            var iddata = [{ "CODIGO": 'XX' + INCREMENTAL1,
                                "NOMBRE":objUs.nombresAspirante,
                                "TELEF":objUs.telefono,
                                "DIRECCION":objUs.direccion,
                                "EMAIL":objUs.correo,
                                "CEDULA":objUs.documentoIdentificacion,
                                "PAIS":objUs.pais,
                                "PAIS_CODIGO":"170",
                                "DEP":objUs.departamento,
                                "DEP_CODIGO":objUs.codigoDaneDepartamento,
                                "MUNI":objUs.municipio,
                                "MUNI_CODIGO":codigoDaneMunicipio,
                                "TIPO":$('#tipo_usuario').val(),
                                "APELLIDO":objUs.apellidos,
                                "META_DATOS":metaDatos}];
		         $.ajax({
			  method: "POST",
			  url: "./ajax_buscarUsuario.php",
			  async:false,
			  data: { addUser : JSON.stringify(iddata) }
			  }).done(function( data ) {
				$('table').append(data[0]);
				$('#tableSection').removeClass('hide');
			  });
                           INCREMENTAL1++;
                        }

                    }
                );
            }
        );





    });



    $("body").on("keyup", 'input[name$="muni"], input[name$="dep"], input[name$="pais"]', function(){
        if($(this).attr('autocomplete') === undefined){
            addAutocomple(this);
        };
    });

    $("#asu").keypress(function() {
      if($("#asu").val().length<=15){
          $('#asu').parent().removeClass('state-success').addClass('state-error');
        }else{

          $('#asu').parent().removeClass('state-error').addClass('state-success');
      }
    });

    function addAutocomple(element){
        var accion = $(element).attr('name').split("_")[4];
        var group  = $(element).attr('name').split("_")[3];
        $(element).autocomplete({
            source: function (request, response) {
              if(accion=="muni"  && $('input[name$="'+group+'_dep_codigo"]').val()==0 ){
                  alert("Debe seleccionar primero un Departamento de manera correcta."+accion);
                  $('input[name$="'+group+'_dep"]').focus();
              }
                $.ajax({
                    url      : "./ajax_buscarDivipola.php",
                    dataType : "json",
                    type     : 'POST',
                    maxRows  : 12,
                    data: {
                        'action': accion,
                        'search': request.term,
                        'muni'  : $('input[name$="'+ group +'_muni"]').val(),
                        'dep'   : $('input[name$="'+ group +'_dep"]').val(),
                        'pais'  : $('input[name$="'+ group +'_pais"]').val()
                    },
                    success: function (data) {

                        response($.map( data, function( item ) {
                            return {
                                label: item.NOMBRE,
                                id   : item.CODIGO
                            }

                        }));
                        if(accion=="dep"){
                         $('input[name$="'+group+'_dep_codigo"]').val('0');
                         $('input[name$="'+group+'_dep"]').parent().removeClass('state-success').addClass('state-error');
                        }
                        if(accion=="muni"){
                         $('input[name$="'+group+'_muni_codigo"]').val('0');
                         $('input[name$="'+group+'_muni"]').parent().removeClass('state-success').addClass('state-error');
                        }


                        $('.ui-autocomplete-input').removeClass('ui-autocomplete-loading');
                    }

                });
            },
            minLength: 1,
            select   : function(event, ui) {
                var setempty    = $(this).attr('name').split("_")[4];
                var namehiddent = $(this).attr('name') + "_codigo";
                var nameinput = $(this).attr('name');
                $("input[name=" + namehiddent + "]").val(ui.item.id);
                switch(setempty) {
                    case 'muni':
                        $('input[name$="'+group+'_muni"]').parent().removeClass('state-error').addClass('state-success');
                        $('#asu').focus();
                        break;
                    case 'dep':
                        $('input[name$="'+group+'_muni"]').val('');
                        $('input[name$="'+group+'_muni_codigo"]').val('');
                        $('input[name$="'+group+'_dep"]').parent().removeClass('state-error').addClass('state-success');
                        $('input[name$="'+group+'_muni"]').focus();
                        break;

                    case 'pais':
                        $('input[name$="'+ group +'_muni"]').val('');
                        $('input[name$="'+group+'_muni_codigo"]').val('');
                        $('input[name$="'+ group +'_dep"]').val('');
                        $('input[name$="'+group+'_dep_codigo"]').val('');
                        $('input[name$="'+group+'_pais"]').parent().removeClass('state-error').addClass('state-success');
                        $('input[name$="'+group+'_dep"]').focus();
                        break;

                }
            }
        });
    }


    //Deja en blanco los campos de busqueda al seleccionar
    //un nuevo usuario.
    $("#tipo_usuario").on('change',function(){
        $('#documento_us, #nombre_us, #telefono_us, #mail_us').val("").parent().removeClass('state-success state-error');
        $('#resBusqueda').empty();
        $('#showAnswer').addClass('hide');
    });

    //Eliminar usuarios y borrar el campo de seleccionados
    //si no existe ningun usuario
    $("body").on("click", ".search-table-icon", function(){
        var codUser = $(this).parent().remove();
        var tds     = $('table').children('tbody').children('tr').length;
        if(tds === 0){
            $('#tableSection').addClass('hide');
        };
    });

      function uppFirs(txt){
        return  txt.charAt(0).
          toUpperCase() + txt.substr(1).
          toLowerCase();
      }

      //Valida los campos antes de ser enviados al servidor
      function validate(objData){
        var pass     = false;
        var min      = 3;
        var allempty =
            alldata  = 0;
        if(!$.isEmptyObject(objData)){

          $.each(objData, function(key, val) {
            var valdata = val.value;
            alldata++;
            if((valdata.length < min && valdata.length != 0) || /^a-zA-Z0-9áéíóúÁÉÍÓÚÑñ ]+$/.test(valdata)){
              $('#' + objData[key].id).parent().removeClass('state-success').addClass('state-error');
              delete objData[key];
            }else if (valdata.length == 0){
              $('#' + objData[key].id).parent().removeClass('state-success state-error');
              delete objData[key];
              allempty++;
            }else{
              $('#' + objData[key].id).parent().removeClass('state-error').addClass('state-success');
              pass = true;
            }
          });

        }

        if(alldata === allempty){
          $('#resBusqueda').empty();
          $('#showAnswer').addClass('hide');
        }
        return pass;
      };


    /**
     * Funcion para retornar los usuarios seleccionados y mostrarlos
     * en la tabla seleccionado con las opciones de modificaciones individuales
     * @iddata array de los datos ya seleccionados
     * @returns inserta html procesado a la tabla de usuarios seleccionados
    */
    function passDataToTable(iddata){
        var trTable = [ALLDATA[iddata]];
        $.post( "./ajax_buscarUsuario.php", {addUser : JSON.stringify(trTable)}).done(
            function( data ) {
                $('table').append(data[0]);
                $('#tableSection').removeClass('hide');
            }
        );
    }

      //Modifica respuesta del servidor para presentarla
      //con formato.
      function formatAnswer(data){
     	var tipoRadicado = <?=$ent;?>;  
	var nFilas = $("#tableSection tr").length;
	if((tipoRadicado == 2) && nFilas > 1){ 
		alert('No puede Agregar mas Remitentes');
	}else{
		var dataformat;
        	var indiv   = $('#resBusqueda');
        	indiv.empty();
        	$.each(data, function(i){
          		var li     = $('<li/>').appendTo(indiv);
		        var nombre = (data[i].NOMBRE === null)? '' : data[i].NOMBRE.replace(/\w\S*/g, uppFirs);
          		var apell  = (data[i].APELLIDO === null)? '' :  data[i].APELLIDO.replace(/\w\S*/g, uppFirs);
          		var telef  = data[i].TELEF;
          		var email  = (data[i].EMAIL)? data[i].EMAIL.toLowerCase() : '';
          		var cedula = data[i].CEDULA;
	  		var direccion = data[i].DIRECCION;
          		var div    = $('<div/>')
                		.addClass('well well-sm')
                		.html('<div  class="col col-12">'
                      		+ '<h6 class=" text-success semi-bold">'
                     		 + cedula
                      		+ ' <i class="fa fa-plus-square"></i>'
                      		+ '</h6>'
                    		+ '</div>'
                    		+ '<div class="showdot176" ><b>'   + nombre +' '+ apell + '</b></div>'
                    		+ '<div class="showdot176">'       + telef      + '</div>'
                    		+ '<div class="showdot176">'       + email      + '</div>'
                    		+ '<div class="showdot176">'       + direccion      + '</div>' )
                		.attr('name', 'cod_' + i)
                		.on("click", function(){
                  			var codUser = $(this).attr('name').substring(4);
                  			var count   = 0;
                  			var datali  = $('#showAnswer').children('ul').children('li');
                  			passDataToTable(codUser);
                  			$(this).addClass('hide');
                  			datali.each(function() {
                    				var ishide = $( this ).children('div').hasClass("hide");
                    				if(ishide){
                      					count++;
                    				}
                  			});
                  			$('#showAnswer').addClass('hide');
                		})
                		.appendTo(li);
        	});
        	$('#showAnswer').removeClass('hide');
	}
      };

      //Autocomplete busqueda de usuarios
      $("#documento_us, #nombre_us, #telefono_us, #mail_us").on('keydown', function () {
        var data  = {};
        var keyCode = event.which || event.keyCode;
        if(keyCode==13){
          //alert (keyCode);
          data.docu = { value : $("#documento_us").val(), id : "documento_us"};
          data.name = { value : $("#nombre_us").val(),    id : "nombre_us"};
          data.tele = { value : $("#telefono_us").val(),  id : "telefono_us"};
          data.mail = { value : $("#mail_us").val(),      id : "mail_us"};

          if(validate(data)){
            data.tdoc = $("#tipo_usuario").val()
            $.post( "./ajax_buscarUsuario.php", {search : JSON.stringify(data)}).done(
              function( data ) {
                ALLDATA = data;
                if(data !== null){
                  formatAnswer( data );
                }
              }
            );
          }
        }
      });

   //Mostrar validacion del formulario
   function mostrarAlert(objAlert) {
     var type    = objAlert.type;
     var message = objAlert.message;

     var div    = $('<div/>')
       .addClass('alert alert-block alert-' + type)
       .html(
            '<a class="close" data-dismiss="alert" href="#">×</a>'
          + '<h4 class="alert-heading">' + message + '</h4>'
       ).appendTo('#alertmessage');
   };

   function borrarAlert(){
     $('#alertmessage').empty();
   }

  

   //RadVicar documento nuevo
   $('body').on("click", '.radicarNuevo, #modificaRad', EJECUCION ,function(){
        $('.showRadicar').hide();
        var acction   = $(this).attr("id");
        var pass      = true;
        var idsession = '<?=$idsession?>';

        /* Realizar validaciones antes de enviar el radicado*/

        $('#alertmessage').empty();

        //Folios y Anexos
        if(/[A-Za-z]+$/.test($("#nofolios").val()) ||
           /[A-Za-z]+$/.test($("#noanexos").val())){
             mostrarAlert({ type : 'danger'
                          , message : 'Escriba un número válido en No de folios o anexos.'});
            pass = false;
        }

        //Fecha del radicado
        var fechaActual = new Date();
        var fecha_doc   = $('#fecha_gen_doc').val();
        var dias_doc    = fecha_doc.substring(0,2);
        var mes_doc     = fecha_doc.substring(3,5);
        var ano_doc     = fecha_doc.substring(6,10);

        var fecha       = new Date(ano_doc,mes_doc-1, dias_doc);
        var tiempoRestante = fechaActual.getTime() - fecha.getTime();
        var dias = Math.floor(tiempoRestante / (1000 * 60 * 60 * 24));


        if (dias >960 && dias < 1500){
          mostrarAlert({type : 'danger', message : 'El documento tiene fecha anterior a 60 dias!!.'});
          pass = false;
        }else if (dias > 1500){
          mostrarAlert({type : 'danger', message : 'Verifique la fecha del documento!!'});
          pass = false;
        }else if (dias < 0) {
          mostrarAlert({type : 'danger', message : 'Verifique la fecha del documento !!, es Una fecha Superior a la Del dia de Hoy'});
          pass = false;
        };

        //Usuarios
        if($('input[name^="usuario"]').length === 0){
          mostrarAlert({type : 'danger', message : 'Seleccione un usuario'});
          pass = false;
        };

        //Asunto
        var asu = $('#asu').val();
        //Tamanao del asunto Constante
        var min = 15;
        if(asu.length < min){
          mostrarAlert({type : 'danger', message : 'Asunto no es mayor de ' + min + ' Caracteres. '});

          pass = false;
        };

        //DIRECCION Ò EMAIL EN UN USUARIO NUEVO
        var inc = 0;
        $("tr[name='item_usuario']").each(function(){
            for (var inc = 0; inc < 50; inc++) {
              if(($("#id_dir_"+inc).val()=='') && ($("#id_ema_"+inc).val()=='')) {
                mostrarAlert({type : 'danger', message : 'El destinatario No. ' + (inc+1) + ' Le falta Direccion o Correo electronico '});
                pass = false;
              }
              if(($("#id_muni_"+inc).val()=='') || ($("#id_muni_"+inc).val()==0) || ($("#id_muni_cod_"+inc).val()==0)) {
                mostrarAlert({type : 'danger', message : 'El destinatario No. ' + (inc+1) + ' Le Falta el Municipio'});
                pass = false;
              }
              if(($("#id_dep_"+inc).val()=='') || ($("#id_dep_"+inc).val()==0) || ($("#id_dep_cod_"+inc).val()==0)) {
                mostrarAlert({type : 'danger', message : 'El destinatario No. ' + (inc+1) + ' Le Falta el Departamento'});
                pass = false;
              }

              inc++;
            }
        });


        //GUIA
        if($('#guia').val().length > 20){
          mostrarAlert({type : 'danger', message : 'Gu&iacute;a con mas de 20 caracteres'});
          pass = false;
        }

        //REFERENCIA CUENTA_I
        if($('#cuentai').val().length  > 20){
          mostrarAlert({type : 'danger', message : 'Referencia con mas de 20 caracteres'});
          pass = false;
        }
        var camposObligatoriosFormulario = document.getElementsByClassName("required_form" );
        if(camposObligatoriosFormulario.length>0){
            for (let item of camposObligatoriosFormulario) {
                if(item.value===''){
                    mostrarAlert({type : 'danger', message : 'Por favor complete el campo '+item.name});
                    pass = false;
                }
            }
        }
        //Dependencia
        if(parseInt($('select[name="coddepe"]').val()) === 0){
            mostrarAlert({type : 'danger', message : 'Selecciona una dependencia'});
            pass = false;
        }

        if(pass && !EJECUCION){
            //Dejar alertas en blanco
            borrarAlert();
            EJECUCION = true;
            var datos    = $("form").serialize();
            var radicado = '';

<?php if(datos){
                echo "datos = datos + '&$javascriptCapDatos;'";
            } ?>

if(acction === "modificaRad"){
    datos = datos + "&modificar=true";
}

var jqxhr = $.post( "./ajax_radicarNuevo.php", datos ,function(data) {
	for(var k in data) {
        	if(data[k].error !== undefined){
            		mostrarAlert({type : 'danger', message : data[k].error});
        	}else{
            		if(acction !== "modificaRad"){
				if(data[k].answer !== undefined){
					radicado = data[k].answer;
				}
				if(data[k].metadatos !== undefined){
					var proceso = document.getElementById("numProceso").value;
					metadatos = data[k].metadatos;
				}else{
					metadatos = false;
				}	
				$('#modificaRad').append(data[k].answer);
				$('#modificaRad').append("<input type=\"hidden\" name=\"nurad\" id=\"nurad\" value=\"" + data[k].answer + "\" />");
				var part1 = data[k].answer.substr(0,4);
				var part2 = data[k].answer.substr(4,4);
				var part3 = data[k].answer.substr(8,7);
				var part4 = data[k].answer.substr(-1,1);
				var numeroRadicado =data[k].answer;// part1 + "-" + part2 + "-" + part3 + "-" + part4;
                		$('#idrad').append(data[k].answer);
                		$('#idradi').append(numeroRadicado);
            		}else{
                		mostrarAlert({type : 'success', message : data[k].answer});
            		}
            	$('#showModificar').removeClass('hide');
        	}
	};
	if(metadatos && radicado){
		mostrarVentana('asignarExpediente.php?numrad='+radicado+'&proceso='+proceso+'&metadatos='+metadatos,'Asignar Expediente');
	}
    	if(acction !== "modificaRad"){
        	var contentstiker = $('#skeleton') .clone().removeClass('hide')[0].outerHTML.replace(/xxxxxx/g, radicado);
        	var contentverrad = $('#skeleton8').clone().removeClass('hide')[0].outerHTML.replace(/xxxxxx/g, radicado);
        	var contentasocia = $('#skeleton9').clone().removeClass('hide')[0].outerHTML.replace(/xxxxxx/g, radicado);
        	var contenttipifica = $('#skeleton10').clone().removeClass('hide')[0].outerHTML.replace(/xxxxxx/g, radicado);
        	var contentasociarad = $('#skeleton11').clone().removeClass('hide')[0].outerHTML.replace(/xxxxxx/g,radicado);
        	$('#sticker').html(contentstiker + contentverrad);
        	$('#asociar').html(contentasocia);
        	$('#tipificar').html(contenttipifica);
        	$('#asociarRad').html(contentasociarad);
    	}

<?if (isset($uid)){//El uid representa una radicadion de email, la siguiente linea permite automatizar la radicacion de emails?>
        window.parent.filed(radicado,<?=$uid?>);
        <?}?>

$("#inforshow").removeClass('hide');
$('#showModificar').removeClass('hide');
$('#copyradicar').html($('#showModificar').clone());

}).fail(function() {
    mostrarAlert({type : 'danger', message : 'Error de conexion al servidor'});
    $('.showRadicar').show();
})

          EJECUCION = false;
        }else{
            $('.showRadicar').show();
        }

  });
<?php if(isset($uid) && $is_facturacion){
echo "$('".$facturacionConf['idSelect']." option[value=".$facturacionConf['idProceso']."]').attr('selected','selected');";
echo "\n$('".$facturacionConf['idSelect']."').val(".$facturacionConf['idProceso'].");";
echo "\n$('".$facturacionConf['idSelect']."').trigger('change');";
$facturaID = $parser->getFacturaId();
$facturaImporte = $parser->getValor();
$facturaMoneda = $parser->getMoneda();
echo "\nfunction cargarDatosFormularioFacturacion(){\n
	$('".$facturacionConf['idFactura']."').val('".$facturaID."');\n
	$('".$facturacionConf['idMoneda']." option[value=".$facturaMoneda."]').attr('selected','selected');\n
	$('".$facturacionConf['idMoneda']."').val('".$facturaMoneda."');\n
	$('".$facturacionConf['idImporte']."').val('".$facturaImporte."');\n
	$('".$facturacionConf['idImporte']."').trigger('focus');\n
	

	};\n
	setTimeout(function(){cargarDatosFormularioFacturacion();}, 2000);";
   }?>
    });

opcionesIniDepe=$('.select[name=coddepe] option').clone();
opcionesIniTdoc=$('select[name=tdoc] option').clone();

function generarImagenResumen(){
    nurad = $("#nurad").val();
    window.open ('../radicacion/plantillaRadicado.php?nurad='+nurad,'Generacion Plantilla '+nurad,'menubar=0,resizable=0,width=750,height=500,scrollbars=yes');
   }
  </script>
</body>
</html>
