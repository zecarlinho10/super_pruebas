<?php
session_start();
if (!$ruta_raiz)	$ruta_raiz= ".";

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

$krd = $_SESSION["krd"]; 
$dependencia = $_SESSION["dependencia"];
$usua_nomb   = trim($_SESSION["usua_nomb"]);

include_once "$ruta_raiz/include/db/ConnectionHandler.php";

if (!$db)	$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_NUM);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

//$db->conn->debug = true;

?>
<html>
<head>
<title>Historial Firmas Usuario</title>
<?php include_once "htmlheader.inc.php"; ?>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="estilos/orfeo.css">
</head>

<body bgcolor="#FFFFFF" topmargin="0">


	<table cellspacing="3"  WIDTH=100% class="table table-bordered table-hover dataTable smart-form" >			
	<thead>
	<tr>
		<tH width="30%"  >Usuario</tH>
		<tH  width="45%">Evento</tH>
		<tH  width="25%">Fecha Evento</tH>		
	</tr>
	</thead>
  <tbody>
	<?php
    $sqlFecha = $db->conn->SQLDate("Y-m-d H:i A","H.sgd_ush_fechevento");
		$isql = "SELECT m.sgd_usm_moddescr AS SGD_USH_MODDESCR, " . $sqlFecha . " AS SGD_USH_FECHEVENTO from SGD_USH_USUHISTORICO H, sgd_usm_usumodifica m
			WHERE H.sgd_ush_usulogin = '$krd' and H.SGD_USH_MODCOD IN(101,102) and H.SGD_USH_MODCOD = m.sgd_usm_modcod";
    $rsf =$db->query($isql); 
	 if($rsf && !$rsf->EOF) 
	 while($rsf && !$rsf->EOF){
          $sgd_ush_modcod = $rsf->fields["SGD_USH_MODDESCR"];
          $sgd_ush_fechevento = $rsf->fields["SGD_USH_FECHEVENTO"];
		  ?>
		  	<tr>
			<TD align="left" >
				<?=$usua_nomb;?> 
			</TD>
			<TD align="left" >
				<?=$sgd_ush_modcod;?> 
			</TD>
			<TD align="left" >
				<?=$sgd_ush_fechevento;?> 
			</TD>
		</tr>
		<?PHP
		$rsf->MoveNext();
	} 
?>
   	<tr> <td colspan=3 align=center>
   <input type='button' class='btn btn-primary' value='Cerrar' onclick='window.close();'>
   	</td> </tr>
    </tbody>
    </table>
</body>
</html>
