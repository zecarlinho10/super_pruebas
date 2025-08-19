<?


$ruta_raiz = "../";
session_start();
error_reporting(0);
require_once($ruta_raiz."include/db/ConnectionHandler.php");

if (!$db)	$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

//En caso de no llegar la dependencia recupera la sesi�n
if (!$_SESSION['dependencia'] || $_GET['close']) {
    header("Location: $ruta_raiz/login.php");
    echo "<script>parent.frames.location.reload();top.location.reload();</script>";
}

include ("common.php");
$fechah = date("ymd") . "_" . time("hms");
$user_actu=$_SESSION["krd"];

?>
<!DOCTYPE html>
<html>
<head>
<?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
<title>Préstamo de documentación física masiva</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
<style>
.titulos2{
  text-align: center;
  font-weight: bold;
}
</style>
<script language="JavaScript" src="<?=$ruta_raiz?>/js/formchek.js"></script>
	<script language="JavaScript" type="text/JavaScript">
	function Consultar() {
	window.open("<?=$ruta_raiz?>/expediente/conExp.php?krd=<?=$krd?>&numRad=<?=$verrad?>&dependencia=<?=$dependencia?>","Consulta Expedientes Existentes","height=800,width=1500,scrollbars=yes");
}


  	function noPermiso(){
		alert ("No tiene permiso para acceder");
	}

	function verHistExpediente(numeroExpediente,codserie,tsub,tdoc,opcionExp) {
  <?php
		$isqlDepR = "SELECT RADI_DEPE_ACTU,RADI_USUA_ACTU from radicado
		            WHERE RADI_NUME_RADI = '$numrad'";
		$rsDepR = $db->conn->Execute($isqlDepR);
		$coddepe = $rsDepR->fields['RADI_DEPE_ACTU'];
		$codusua = $rsDepR->fields['RADI_USUA_ACTU'];
		$ind_ProcAnex = "N";

  ?>
  window.open("<?=$ruta_raiz?>/expediente/verHistoricoExp.php?sessid=<?=session_id()?>&opcionExp="+opcionExp+"&numeroExpediente="+numeroExpediente+"&nurad=<?=$verrad?>&krd=<?=$krd?>&ind_ProcAnex=<?=$ind_ProcAnex?>","HistExp<?=$fechaH?>","height=800,width=1060,scrollbars=yes");
}


</script>


   <tr>

      </td>
    </tr>
</table>
</head>
<body>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>


<body >
<?
$params = session_name()."=".session_id()."&krd=$krd";
?>
<script>
 function limpiar()
		{
	   document.formSeleccion.elements['nume_expe'].value = "";
	   document.formSeleccion.elements['dep'].value = "0";
	   document.formSeleccion.elements['nume_radi'].value = "";
	   document.formSeleccion.elements['nomexpe'].value = "";
     document.formSeleccion.elements['usuaDoc'].value = "0";
  }
</script>

<form action="solicitud.php" method="post" enctype="multipart/form-data" name="formSeleccion" id="formSeleccion" " >
	<div class="col-sm-12">
			<div class="row">
				<article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
				<div class="widget-body">
				 <table class="table table-bordered table-striped">
				  	<tr bordercolor="#FFFFFF">
				    <td colspan="2" class="titulos4">
								<center>
									<h4><B><span class=etexto>Préstamo de documentación masiva</span></B> </h4></td>
     				</td>
          	</tr>
				    <tr>
					    <td class="titulos5">Radicado </td>
					    <td class="listado5">   <textarea placeholder="2020090000000322,2018555500045322,2019022000045322" cols="80" rows="5" class="tex_area" type="text" name="nume_radi" maxlength="" size="25" ><?=$nume_radi?></textarea>
					      </td>
          </tr>
           <!--<tr>
             <td class="titulos5">Dependencia Responsable</td>
            <td class="listado5">
  <?PHP
	$sql = "SELECT 'Todas las dependencias' as DEPE_NOMB, 0 AS DEPE_CODI FROM DEPENDENCIA
	          UNION  SELECT DEPE_NOMB, DEPE_CODI AS DEPE_CODI FROM DEPENDENCIA
            WHERE DEPE_CODI NOT IN (900,905,999,997)
				 order by 2";
    //$db->conn->debug = true;
    $rsDep = $db->conn->Execute($sql);
    if(!$s_DEPE_CODI) $s_DEPE_CODI= 0;
    print $rsDep->GetMenu2("dep","$dep",false, false, 0," class='select' onChange='submit();'");

    if(!$dep) $dep="0";
    if($dep!=0) $whereDep = " and depe_codi = $dep";

	?>
  </td>
</tr>
  <td class="titulos5">Usuario Responsable</td>
  <td class="listado5">
    <?PHP

  $sql = "(SELECT 'Todos los Usuarios' as USUA_NOMB, 0 AS USUA_CODI, USUA_DOC, DEPE_CODI FROM USUARIO where depe_codi=900 limit 1)
                 UNION  SELECT USUA_NOMB, USUA_CODI, USUA_DOC, DEPE_CODI  FROM USUARIO
                 WHERE DEPE_CODI NOT IN (900,905,999, 997) and depe_codi = $dep
         order by usua_nomb DESC";
  //$db->conn->debug = true;
  $rsDep = $db->conn->Execute($sql);
  if(!$s_DEPE_CODI) $s_DEPE_CODI= 0;
  print $rsDep->GetMenu2("usuaDoc","$usuaDoc",false, false, 0," class='select'");
  ?>
            </td>
          </tr>-->
     <tr>
            <!--<td class="titulos5">Etiqueta o Nombre de Expediente</td>
            <td class="listado5">  <input class="tex_area" type="text" name="nomexpe" maxlength="4000" value="<?=$nomexpe?>" size="80" ></td>-->
            <tr> <td class="titulos5" align="right" colspan=2>
            <!--<input  class="btn btn-primary" value="Limpiar" onClick="limpiar();" type="button">-->
           	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input name="Busqueda" type="submit"  class="btn btn-primary" id="envia22"   value="Busqueda">&nbsp;&nbsp;
            </td>

          </tr>

           </td>
          </tr>
          </tbody>
        </table>
			</div>
		</div>
</form>

<?php


if(!empty($_POST['Busqueda'])&& ($_POST['Busqueda']=="Busqueda")){



$where=null;

			$where=(!empty($_POST['dep']) && ($_POST['dep'])!="")?(
							($where!="")? $where." AND S.DEPE_CODI=".$_POST['dep']."":" WHERE S.DEPE_CODI= ".$_POST['dep']."")
							:$where;

			$where=(!empty($_POST['usuaDoc']) && ($_POST['usuaDoc'])!="")?(
							($where!="")? $where." AND E.USUA_CODI=".$_POST['usuaDoc']."":" WHERE E.USUA_CODI= ".$_POST['usuaDoc']."")
							:$where;

			if(!empty($_POST['nume_radi']) && trim($_POST['nume_radi'])!=""){    
        $ps_RADI_NUME_RADI = preg_replace('/\s/', '',$_POST['nume_radi']);
        $lista = explode( ',', trim($ps_RADI_NUME_RADI)); //creamos una lista de numeros de radicado 
          if($where!=""){
            $where .= " AND ";
            foreach ($lista as $radi) { 
              $where .= " cast(R.RADI_NUME_RADI as varchar) LIKE '%".strtoupper(trim($radi))."%'";
              $where .= " or ";
            }
          }else{
                $where = " WHERE ";
                foreach ($lista as $radi) { 
                  $where .= " cast(R.RADI_NUME_RADI as varchar) LIKE '%".strtoupper($radi)."%' ";
                  $where .= " or ";
                }
              }
          $where = substr($where, 0, -4); //borramos el ultimo 'or' agregado
      }else{
        $where=$where;
      };
    
    
			if(!empty($_POST['nume_expe']) && trim($_POST['nume_expe'])!=""){    
        $ps_NUME_EXPE = preg_replace('/\s/', '',$_POST['nume_expe']);
        $lista = explode( ',', trim($ps_NUME_EXPE)); //creamos una lista de numeros de radicado 
          if($where!=""){
            $where .= " OR ";
            foreach ($lista as $radi) { 
              $where .= "S.SGD_EXP_NUMERO LIKE '%".strtoupper(trim($radi))."%'";
              $where .= " or ";
            }
          }else{
                $where = " WHERE ";
                foreach ($lista as $radi) { 
                  $where .= " S.SGD_EXP_NUMERO LIKE '%".strtoupper(trim($radi))."%' ";
                  $where .= " or ";
                }
              }
          $where = substr($where, 0, -4); //borramos el ultimo 'or' agregado
      }else{
        $where=$where;
      };

		/*	$where=(!empty($_POST['nume_expe']) && trim($_POST['nume_expe'])!="")?(
							($where!="")? $where." AND S.SGD_EXP_NUMERO LIKE '%".strtoupper(trim($_POST['nume_expe']))."%'":" WHERE S.SGD_EXP_NUMERO LIKE '%".strtoupper(trim($_POST['nume_expe'])."%' "))
							:$where;*/

			$where=(!empty($_POST['nomexpe']) && trim($_POST['nomexpe'])!="")?(
							($where!="")? $where." AND (concat(s.sgd_sexp_parexp1,s.sgd_sexp_parexp2,s.sgd_sexp_parexp3,s.sgd_sexp_parexp4,s.sgd_sexp_parexp5)) LIKE '%".strtoupper(trim($_POST['nomexpe']))."%'":" WHERE (concat(s.sgd_sexp_parexp1,s.sgd_sexp_parexp2,s.sgd_sexp_parexp3,s.sgd_sexp_parexp4,s.sgd_sexp_parexp5)) LIKE '%".strtoupper(trim($_POST['nomexpe'])."%'"))
							:$where;
//Se asigna valor por defecto para el tratamiento de la opcion donde el usuario no ingresa parametros
if(!$where) {
	$where = " WHERE ";
} else{
			$where = $where;//." and ";
}

  $isql= "
						select e.radi_nume_radi radi_nume_radi
            ,(select radi_path from radicado r where r.radi_nume_radi=e.radi_nume_radi) as radi_path
            ,(select count(*) from prestamo p where p.radi_nume_radi=e.radi_nume_radi AND (p.pres_estado=2 OR p.pres_estado=5)) as PRE_ESTADO
            ,(select count(*) from prestamo p where p.radi_nume_radi=e.radi_nume_radi AND p.usua_login_actu='$user_actu' AND p.pres_estado=1) as PRE_SOLICI
            ,s.sgd_exp_numero
            ,s.depe_codi depe_codi
            ,d.depe_nomb depe_nomb
          from SGD_SEXP_SECEXPEDIENTES S
            LEFT OUTER JOIN sgd_exp_expediente E  ON (E.sgd_exp_numero = S.sgd_exp_numero and e.sgd_exp_estado <> 2),
            dependencia d,
            usuario u,
            sgd_srd_seriesrd se,
            sgd_sbrd_subserierd su
            {$where}
            s.sgd_srd_codigo = se.sgd_srd_codigo and
            s.sgd_sbrd_codigo = su.sgd_sbrd_codigo and
            s.sgd_srd_codigo  = su.sgd_srd_codigo and
            s.depe_codi = d.depe_codi and s.usua_doc_responsable = u.usua_doc
            order by SGD_EXP_NUMERO ASC";

  $isql= "SELECT r.radi_nume_radi, r.radi_path,
		E.sgd_exp_numero,
		(select count(*) from prestamo p where p.radi_nume_radi=r.radi_nume_radi AND (p.pres_estado=2 OR p.pres_estado=5)) as PRE_ESTADO,
		r.radi_depe_actu depe_codi, d.depe_nomb
	FROM	
		radicado r inner join dependencia d on d.depe_codi=r.radi_depe_actu
            LEFT OUTER JOIN sgd_exp_expediente E  ON (E.radi_nume_radi = r.radi_nume_radi and e.sgd_exp_estado <> 2)
	$where";
		//--left join SGD_SEXP_SECEXPEDIENTES S
 //$db->conn->debug = true;
 $rssql = $db->conn->Execute($isql);
//$db->conn->debug = true;
?>

<div class="panel panel-default">
  <div class="panel-heading" > <h5 style="color:#739e73;font-weight: bold;";>RADICADOS ASOCIADOS Y EXPEDIENTES</h5>
  <div class="titulos5" align="right" colspan=2>
    <input  class="btn btn-success" value="Solicitar Prestamo" id="prestar" type="button" disabled>
  </div>
</div>
<table class="table table-bordered table-striped" >
	<thead>
  <tr>
    <th class="titulos2" align="center">EXPEDIENTE</th>
    <!--<th class="titulos2" align="center">FECHA ASOC.</th>-->
    <th class="titulos2" align="center">RADICADO</th>
    <th class="titulos2" align="center">DEPENDENCIA</th>
    <td class="titulos2" align="center">REQUIERE</td>
    <td class="titulos2" align="center">OBSERVACIONES</td>
    <td class="titulos2" align="center">SOLICITAR</td>
    <!--
    <th class="titulos2" align="center"></th>
    <th class="titulos2" align="center">NUMERO RADICADOS</th>
    <th class="titulos2" align="center"></th>
    <th class="titulos2" align="center"></th>
    <th class="titulos2"  align="center">NOMBRE</th>
    <th class="titulos2" align="center">SERIE/SUBSERIE</th>
    
    <th class="titulos2" align="center">USUARIO</th>
    <th class="titulos2" align="center">ESTADO</th>-->
<?php
	while(!$rssql->EOF && !is_null($rssql->EOF)){
		$radi        	= $rssql->fields['RADI_NUME_RADI'];
		$fechradi     = $rssql->fields['RADI_FECH_RADI'];
		/*$dir			    = $rssql->fields['SGD_DIR_NOMREMDES'];
		$asun			    = $rssql->fields['RA_ASUN'];
		$tipo_doc			= $rssql->fields['SGD_TPR_DESCRIP'];*/
		$num_expediente = $rssql->fields['SGD_EXP_NUMERO'];
	/*	$fechexp     	= $rssql->fields['SGD_EXP_FECH'];
		$par		     	= $rssql->fields['PARAMETRO'];
		$sesub		   	= $rssql->fields['SESUB'];*/
    $depen	      = $rssql->fields['DEPE_NOMB'];
		/*$usua	       	= $rssql->fields['USUA_NOMB'];
		$cerrado	       	= $rssql->fields['SGD_CERRADO'];*/

	$linkInfGeneral = "<a class='vinculos' href='../verradicado.php?verrad=$radi&carpeta=8&nomcarpeta=Busquedas&tipo_carp=0'>";
  if($radi){
   $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
   $sql2="select radi_nume_radi, 
    (select count(*) from prestamo p where p.radi_nume_radi='$radi' AND p.usua_login_actu='$user_actu' AND p.pres_estado=1) as SOLICITADO,
    sgd_spub_codigo,
    (select count(*) from prestamo p where p.radi_nume_radi='$radi' AND (p.pres_estado=2 OR p.pres_estado=5)) as PRESTADO
    from radicado r where radi_nume_radi='$radi'";
   $rssql2 = $db->conn->Execute($sql2);
   $priv = $rssql2->fields["SGD_SPUB_CODIGO"];
   $radiPrestado = $rssql2->fields["PRESTADO"];
   $solitado = $rssql2->fields["SOLICITADO"];
   $expePrestado = $rssql->fields["PRE_ESTADO"];
   $lookup_s = db_fill_array("select PARAM_CODI,PARAM_VALOR from SGD_PARAMETRO where PARAM_NOMB='PRESTAMO_REQUERIMIENTO' order by PARAM_VALOR desc");
;
  }
	?>
	<tbody>
   <tr>
    <td class="info" width="21%"><?=$num_expediente?>
    <input value="<?=$num_expediente?>" class="<?=$radi?>" hidden>
    <span class="leidos2"> </span>&nbsp;
<?php if($num_expediente){
?>
	<input type="button" value=".H." class=botones_2 onClick="verHistExpediente('<?=$num_expediente?>');">
<?php
}
?>
    </td>
   <!-- <td class="info" align="center"><?=$fechexp?></td>-->
   <?PHP if ($priv==1){ ?>
    <td class="info" align="center"><?=$radi?></td>
   <!-- <td class="info" align="center"><?= tohtml($fechradi)?></td>
    <td class="info" align="center">{Doc Privado}</td>-->
   <?PHP }else{ ?>
		<?if($rssql->fields['RADI_PATH']){?>
    <td class="info""><?=$rads= "<a href=\"{$ruta_raiz}bodega/".$rssql->fields['RADI_PATH']."\">".$rssql->fields['RADI_NUME_RADI']."";?></td>
			<?}else{?>
				<td class="info" "><?=$rads=$rssql->fields['RADI_NUME_RADI']?></td>
				<?}?>
   <!-- <td class="info" align="center"><?=$linkInfGeneral?><?= tohtml($fechradi)?></a></td>
    <td class="info" align="center"><?=$asun?></td>-->

    <?PHP } ?>
   <!-- <td class="info" align="center"><?=$tipo_doc?></td>
    <td class="info" align="center"><?=$dir?></td>
    <td class="info" align="center"><?=$par?></td>
    <td class="info" align="center"><?=$sesub?></td>-->
    <td class="info" align="center"><?=$depen?></td>
    <td class="leidos">
   <select id="selectRequiere" class="<?=$radi?>" >
					<option value="">- TODOS LOS TIPOS -</option>
					<?   
					if (is_array($lookup_s)) {
							reset($lookup_s);
							while (list($key, $value) = each($lookup_s)) {
									if ($key == $flds_PRES_REQUERIMIENTO)
											$option = "<option SELECTED value=\"$key\">" . strtoupper($value) . "</option>";
									else
											$option = "<option value=\"$key\">" . strtoupper($value) . "</option>";
									echo $option;
							}
					}    ?>
			</select></td>
    <td class="info" align="center"><textarea  class="<?=$radi?>" id="observa"  placeholder="Tomo 1,3,5"></textarea></td>
    <td class="info" align="center">
    <? //var_dump($expePrestado, $radiPrestado, $solitado);
    if($expePrestado>0 || $radiPrestado>0) {?>
      Prestado
    <?}else if ($solitado>0){?>
      Solicitado
    <?}else{?>
    <input type="checkbox" title="Debe seleccionar el tipo de documento que requiere." id="prestarCheck" class="<?=$radi?>"  value="<?=$radi?>" >
      <?}?>
    </td>
   <!--  <td class="info" align="center"><?=$usua?></td>
    <td class="info" align="center"><?=$cerrado?></td>-->
   </tr>
  <?PHP
$rssql->MoveNext();
	}
?>
</tbody>
</table>

</div>
<?PHP
}
?>
<script>

$(document).ready(function () {

  var radicados = [];
  $("input[id='prestarCheck']").change(function() {
    var radi = $(this).val();
  if ($(this).is(':checked')) {
    var elements = document.getElementsByClassName(radi);
    if (elements[1].value == "") {
      alert("Debe seleccionar el tipo de documento que requiere e ingresar la observación si se requiere.");
      elements[3].checked = false;
    }else{
      var array = [];
      for (var i=0;i<elements.length;i++){
          array.push(elements[i].value);
      }
      radicados.push(array)
     
    }
     } else {
      for (var i=0;i<radicados.length;i++){
        if(radicados[i].includes(radi)){
          radicados.splice(i,1);
        }
      }
    }  
    var btn = document.getElementById("prestar");
    if(radicados.length > 0){
      btn.disabled = false;
    }else{
      btn.disabled = true;
    }

   // console.log(JSON.stringify(Object.assign({},radicados)));
  });


  $('#prestar').on('click', function () {
    datos = JSON.stringify(Object.assign({},radicados));
    $.post("./ajax_prestamosMasivos.php",{datos : datos},
      function( data ) {
        //console.log(data);
        alert( data );
        //location.reload();
	$('#envia22').click();
      });      
		}); 

});
</script>

</BODY>
</HTML>
