<?php
session_start();

    $ruta_raiz = "..";
    if (!$_SESSION['dependencia'])
        header ("Location: $ruta_raiz/cerrar_session.php");

$krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc    = $_SESSION["usua_doc"];
$codusuario  = $_SESSION["codusuario"];
$tip3Nombre  = $_SESSION["tip3Nombre"];
$tip3desc    = $_SESSION["tip3desc"];
$tip3img     = $_SESSION["tip3img"];
$digitosDependencia  = $_SESSION["digitosDependencia"];

if(isset($_GET['dep_sel']))
	$dep_sel=$_GET['dep_sel'];
elseif(isset($_POST['dep_sel']))
	$dep_sel=$_POST['dep_sel'];

if(isset($_POST['busqRadicados']))
	$busqRadicados=$_POST['busqRadicados'];
elseif(isset($_GET['busqRadicados']))
	$busqRadicados=$_GET['busqRadicados'];

if(isset($_POST['accion_sal']))
	$accion_sal=$_POST['accion_sal'];
elseif(isset($_GET['accion_sal']))
	$accion_sal=$_GET['accion_sal'];
else{
	$accion_sal='Envio de documentos';
	$actual=true;
}
if(isset($_GET['estado_sal_max']) )
	$estado_sal_max=$_GET['estado_sal_max'];
else
	$estado_sal_max=3;

?>
<html>
<head>
  <title>Sistema de informaci&oacute;n <?=$entidad_largo?></title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap core CSS -->
  <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
</head>
<body >

<?php
 include_once "$ruta_raiz/js/funtionImage.php";
 include_once "$ruta_raiz/include/db/ConnectionHandler.php";
 $db = new ConnectionHandler("$ruta_raiz");
 //$db->conn->debug=true;
 $swBusqDep  = "si";
 $order = 1;
 $swListar   = false;
 if(!$dep_sel) $dep_sel = $dependencia;
 $pagina_actual = "$ruta_raiz/envios/cuerpoEnvioManual.php";
if($actual){
 include "$ruta_raiz/envios/paEncabeza.php";
 include "$ruta_raiz/envios/paBuscar.php";
}else{
	if($_POST['checkValue']){
		foreach($_POST['checkValue'] as $key =>  $val){
			$num.="'".explode('_',$key)[0]."',";
		}
	}
	$busqRadicados=substr(substr($num,1),0,-2);
}
 include "$ruta_raiz/envios/paOpciones.php";
 $urlAction = $actual ? '../envios/cuerpoEnvioManual.php' : '../envios/enviarManual.php';
?>
 <form name=formEnviar action='<?=$urlAction?>?<?=$encabezado?>' method=POST class="smart_form">
	<input type='hidden' name='estado_sal' value='<?= $estado_sal ?>'>
	<input type='hidden' name='estado_sal_max' value='<?= $estado_sal_max ?>'>
	<input type='hidden' name='accion_sal' value='<?= $accion_sal ?>'>
<?php
 if(!$actual){
	echo "<table style='width: 70%;margin-left: 15%;'><tr><td>";
	echo "<p>Observación: </p>";
	echo "<input type='text' name='observa' style='width: 80%;' /> ";
	echo "</td></tr></table>";
 }
 if( is_null($busqRadicados) || $busqRadicados==''  )   {
    $accion_sal = "Envio de Documentos";
	$pagina_sig = "cuerpoEnvioManual.php";
	$nomcarpeta = "Radicados Para Envio";
	$dependencia_busq1 = " and c.radi_depe_radi = $dep_sel ";
	$dependencia_busq2 = " and c.radi_depe_radi = $dep_sel";
 }
 	include "$ruta_raiz/include/query/envios/queryCuerpoEnvioManual.php";

	$pager = new ADODB_Pager($db,$isql,'adodb', true,$orderNo,$orderTipo);
	$pager->toRefLinks = $linkPagina;
	$pager->toRefVars = $encabezado;
	$pager->Render($rows_per_page=5000,$linkPagina,$checkbox=chkEnviar);

?>
