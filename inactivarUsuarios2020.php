<?php
error_reporting(E_ERROR);
ini_set("display_errors",1);
$ruta_raiz="./";
include ("$ruta_raiz/config.php");
include_once $ruta_raiz."include/db/ConnectionHandler.php";
$db = new ConnectionHandler("$ruta_raiz");
$contentSql = "";
$contentRm = "";
?>
<html>
	<body>
		<form id="formArchivo" name="formArchivo" action="inactivarUsuarios2020.php" method="post" enctype="multipart/form-data">
			<label for="file">Cargue archivo CSV:</label>
			<input type="file" id="file" name="file" accept=".csv">
			<input type="submit">
			<input type="hidden" id="submit" name="submit" value="ok">
		</form>
	</body>
</html>
<?
if($_FILES["file"]["tmp_name"]){
	$bien = move_uploaded_file($_FILES["file"]["tmp_name"],"$CONTENT_PATH/tmp/radicadosEliminar.csv");
}
$registros = array();
$archivo = fopen("$CONTENT_PATH/tmp/radicadosEliminar.csv","r");
if($archivo){
	$nombre_campos = fgetcsv($archivo, 0, ",", "\"", "\"");
	$num_campos = count($nombre_campos);
	// Se leen los registros
	while (($datos = fgetcsv($archivo, 0 , ",", "\"", "\"")) !== FALSE){
		for($icampo = 0; $icampo < $num_campos; $icampo++){
			$registro[$nombre_campos[$icampo]] = $datos[$icampo];
		}
		array_push($registros,$registro);
	}
	fclose($archivo);
}else{
	echo "<h1>NO SE PUDO ABRIR EL ARCHIVO</h1>";
	die();
}
$contenSqlSol = "";
$contenSqlMar = "";
foreach ($registros as $k => $v){
	$caribesol = false;
	$caribemar = false;
	$usuaCodi = $v["codigo"];
	$usuaDoc = $v["documento"];
	if ($v["caribesol"] == "x"){
		$caribesol = true;
	}
	if ($v["caribemar"] == "x"){
		$caribemar = true;
	}
	if($v["ambos"] == "x"){
		$caribesol = true;
		$caribemar = true;
	}
	$usql = "update usaurio set usua_esta = 0 where usua_doc ='$usuaDoc';\nDelete from autm_membresias where autu_id = $usuaCodi;\n";
	if($caribesol){
		$contenSqlSol .= $usql;
	}	
	if($caribemar){
		$contenSqlMar .= $usql;
	}
}
//=============CREACION DE LOS ARCHIVOS PARA CARIBESOL==============================================
if(file_exists("$CONTENT_PATH/tmp/inactivarUsuariosSqlSol.txt")){
	unlink("$CONTENT_PATH/tmp/inactivarUsuariosSqlSol.txt");
}
$sqls = fopen("$CONTENT_PATH/tmp/inactivarUsuariosSqlSol.txt",'a+');
fwrite($sqls,$contenSqlSol);
fclose($sqls);
//=====================================================================================================
//===============CREACION DE LOS ARCHIVOS PARA CARIBEMAR================================================
if(file_exists("$CONTENT_PATH/tmp/inactivarUsuariosSqlMar.txt")){
	unlink("$CONTENT_PATH/tmp/inactivarUsuariosSqlMar.txt");
}
$sqls = fopen("$CONTENT_PATH/tmp/inactivarUsuariosSqlMar.txt",'a+');
fwrite($sqls,$contenSqlMar);
fclose($sqls);
//=====================================================================================================
?>

