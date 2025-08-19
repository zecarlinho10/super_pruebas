<?php
session_start();

$ruta_raiz = "..";
if (!$_SESSION['dependencia'])
	header ("Location: $ruta_raiz/cerrar_session.php");

include_once "$ruta_raiz/js/funtionImage.php";
include_once "$ruta_raiz/include/db/ConnectionHandler.php";

$krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc    = $_SESSION["usua_doc"];
$codusuario  = $_SESSION["codusuario"];
$tip3Nombre  = $_SESSION["tip3Nombre"];
$tip3desc    = $_SESSION["tip3desc"];
$tip3img     = $_SESSION["tip3img"];

if (!$dep_sel) $dep_sel = $dependencia;
if($_POST["busqRadicados"])
	$busqRadicados=$_POST["busqRadicados"];

$db = new ConnectionHandler("$ruta_raiz");	 
?>

<html>
<head>
<title>Sistema de informaci&oacute;n <?=$entidad_largo?></title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Bootstrap core CSS -->
<?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
</head>
<body >
<?php
$accion_sal = "Devolver";

if ($orden_cambio==1)  {
	if (!$orderTipo)  {
		$orderTipo="desc";
	}else  {
		$orderTipo="";
	}
}

include "$ruta_raiz/envios/paEncabeza.php";
include "$ruta_raiz/envios/paBuscar.php";   
//include "$ruta_raiz/envios/paOpciones.php";   
$pagina_actual = "$ruta_raiz/envios/cuerpoEnvioNormal.php";
$varBuscada    = "radi_nume_salida";
if ($orderNo==98 or $orderNo==99) {
	$order=1; 
	if ($orderNo==98)   $orderTipo="desc";
	if ($orderNo==99)   $orderTipo="";
}else  {
	if (!$orderNo)  {
		$orderNo=3;
		$orderTipo="desc";
	}
	$order = $orderNo + 1;
}
include "$ruta_raiz/include/query/envios/queryCuerpoMasivaE-mail.php";
//$db->conn->debug=true;
$rs=$db->conn->query($isql);
if ($rs->EOF){
	echo "<table class='table table-bordered' ><tr><td class=titulosError><center>NO se encontro nada con el criterio de busqueda</center></td></tr></table>";
}
else  {
	$sql=$isql;
	$rs = $db->conn->Execute($sql);

	$pager = new ADODB_Pager($db,$sql,'',true,1);
	$pager->first='<span class="glyphicon glyphicon-backward"></span>';
	$pager->prev='<span class="glyphicon glyphicon-chevron-left"></span>';
	$pager->next='<span class="glyphicon glyphicon-chevron-right"></span>';
	$pager->last='<span class="glyphicon glyphicon-forward"></span>';
	$pager->globalGridAttributes='class="table"';
	$pager->gridAttributes='class="table table-condensed table-hover"';

	$_eval = '
		$email=$rsTmp->fields["E-MAIL"];
		$path=$rsTmp->fields["HID_RADI_PATH"];
	$radicado=$rsTmp->fields["HID_RADICADO"];
	$dirid=$rsTmp->fields["HID_DIR_ID"];
	$dirtipo=$rsTmp->fields["HID_SGD_DIR_TIPO"];
	$onSuccess =  \'
		<button type="button" id="btn-\'.$dirid.\'" class="btn btn-info center-block" onclick=digitalSending("\'.$radicado.\'","\'.$dirid.\'","\'.$dirtipo.\'")>
		<span id="span-\'.$dirid.\'" class="glyphicon glyphicon-send">
		</span>
		</button>
		\';
	$onError = \'
		<button type="button" class="btn btn-danger center-block" disabled>
		<span class="glyphicon glyphicon-send">
		</span>
		</button>
		\';
	if (strpos($email, "@") && strpos($path, ".pdf")){
		$mail=explode("@",$email);
		$host=end($mail);
		if (strpos($host, "@")===false and strpos($host, ".")){
			$validator=true;
	}else
		$validator=false;
	}else
		$validator=false;
	if (!empty($email) and $validator)
	$s .= " <td>$onSuccess</td>\n";
	else
	$s .= " <td>$onError</td>\n";
';
	$moreColumns = array(
		"Acciones" => array(
			"eval"=>$_eval
		)
	);

	$pager->moreColumns=$moreColumns;
	$pager->Render($rows_per_page=5000,1);
}
?>
<script type="text/javascript">
document.getElementById('Enviar').style.display = 'none';
function digitalSending(radicado,dirid,dirtipo){
	$.ajax({
	url:   'responseMasivaE-mail.php',
		type:  'post',
		data: {
		"radicado":radicado,
		"dirid":dirid,
		"dirtipo":dirtipo
},
dataType: 'json',
beforeSend: function () {
				$("#btn-"+dirid).prop("disabled","disabled");
	$("#btn-"+dirid).removeClass("btn-info");
	$("#btn-"+dirid).addClass("btn-warning");
	$("#span-"+dirid).removeClass("glyphicon-send");
	$("#span-"+dirid).addClass("glyphicon-repeat");
},
	success:  function (response) {
		$("#btn-"+dirid).prop("disabled","disabled");
		$("#btn-"+dirid).removeClass("btn-warning");
		$("#span-"+dirid).removeClass("glyphicon-repeat");
		if (response["success"]==true){
			$("#btn-"+dirid).addClass("btn-success");
			$("#span-"+dirid).addClass("glyphicon-ok");
		}else{
			$("#btn-"+dirid).addClass("btn-danger");
			$("#span-"+dirid).addClass("glyphicon-remove");
		}
	}
});
}
</script>
</body>
</html>
