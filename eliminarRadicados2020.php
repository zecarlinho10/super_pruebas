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
		<form id="formArchivo" name="formArchivo" action="eliminarRadicados2020.php" method="post" enctype="multipart/form-data">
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
$contenRmSol = "";
$contenSqlMar = "";
$contenRmMar = "";
$contentUpdate = "";
foreach ($registros as $k => $v){
	$caribesol = false;
	$caribemar = false;
	$numrad = $v["radi_nume_radi"];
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
	$sql="	select 	radi_path ubicacion
		from 	radicado 
		where 	radi_nume_radi = $numrad";	
	$rs = $db->conn->GetArray($sql);
	$path = $rs[0]["UBICACION"];
	echo "<h1>Numero de radicado: $numrad</h1>";
	//------BUSQUEDA Y ELIMINACION DEL ARCHIVO PRINCIPAL-------
	if ($path){
		echo "<h2>Ubicacion $CONTENT_PATH$path</h2>";
		if (file_exists("$CONTENT_PATH$path")){
			echo "<h3>Archivo encontrado</h3>";
			if($caribesol){
				$contentRmSol .= "rm $CONTENT_PATH$path;\n";
			}
			if($caribemar){
				$contentRmMar .= "rm $CONTENT_PATH$path;\n";
			}
		}else{
			echo "<h3>No se encontro archivo</h3>";
		}
	}else{
		echo "<h2>No tiene Path asociado</h2>";
	}
	//---------------------------------------------------------
	//-----BUSQUEDA Y ELIMINACION DE HISTORICO----------------
	$sqlhist = "	select	id,
				radi_nume_radi
			from	hist_eventos
			where	radi_nume_radi = $numrad";
	$rshist = $db->conn->GetArray($sqlhist);
	if (count($rshist) >= 1){
		echo "<h2>Tiene historico</h2>";
		if($caribesol){
			$contentSqlSol .= "delete from hist_eventos where id = {$rshist[0]["ID"]};\n";
		}
		if($caribemar){
			$contentSqlMar .= "delete from hist_eventos where id = {$rshist[0]["ID"]};\n";
		}	
	}else{
		echo "<h2>No tiene historico</h2>";
	}	
	//--------------------------------------------------------
	//-------BUSQUEDA Y ELIMINACION DE ANEXOS----------------
	$sqlanex = "	select 	anex_codigo anex_codigo,
				anex_nomb_archivo ubicacion_anexo
			from	anexos
			where anex_radi_nume = $numrad";	
	$rsanex = $db->conn->GetArray($sqlanex);
	if (count($rsanex)>=1){
		$arraypath = explode('/',$path);
		array_pop($arraypath);
		array_shift($arraypath);
		$realPath = implode($arraypath,'/');
		echo "<h2>Tiene anexos</h2>";
		foreach ($rsanex as $k1 => $v1){
			echo "<h3>Anexo {$v1["ANEX_CODIGO"]}</h3>";
			$dsqlanexos = "delete from anexos where anex_codigo = '{$v1["ANEX_CODIGO"]}';\n";
			if($caribesol){
				$contentSqlSol .= $dsqlanexos;
			}
			if($caribemar){
				$contentSqlMar .= $dsqlanexos;
			}
			echo "<h4>Ubicacion $CONTENT_PATH$realPath/{$v1["UBICACION_ANEXO"]}";
			if(file_exists("$CONTENT_PATH$realPath/{$v1["UBICACION_ANEXO"]}")){
				echo "<h5>Archivo encontrado</h5>";
				if($caribesol){
					$contentRmSol .= "rm $CONTENT_PATH$realPath/{$v1["UBICACION_ANEXO"]};\n";
				}
				if($caribemar){
					$contentRmMar .= "rm $CONTENT_PATH$realPath/{$v1["UBICACION_ANEXO"]};\n";
				}
			}else{
				echo "<h5>Archivo no encontrado</h5>";
			}
		}	
	}else{
		echo "<h2>No tiene anexos</h2>";
	}
	//---------------------------------------------------------------
	//-------------BUSQUEDA Y ELIMINACION DE DIRECCIONES----------------
	$sqldir = "	select 	id,
				radi_nume_radi
			from	sgd_dir_drecciones
			where	radi_nume_radi = $numrad";
	$rsdir = $db->conn->GetArray($sqldir);
	if(count($rsdir)>=1){
		echo "<h2>Tiene direccion</h2>";
		$dsqldir = "delete from sgd_dir_drecciones where radi_nume_radi = $numrad;\n";
		if($caribesol){
			$contentSqlSol .= $dsqldir;
		}
		if($caribemar){
			$contentSqlMar .= $dsqldir;
		}
	}else{
		echo "<h2>No tiene direccion</h2>";
	}
	//-------------------------------------------------------------------
	//----------------BUSQUEDA Y ELIMINACION DE METADATOS---------------
	$sqlmet = " 	select 	rad_meta_id id,
				radi_nume_radi
			from	sgd_rad_metadatos
			where	radi_nume_radi = $numrad";
	$rsmet = $db->conn->GetArray($sqlmet);
	if(count($rsmet)>=1){	
		echo "<h2>Tiene Metadatos</h2>";
		$dsqlmet = "delete from sgd_rad_metadatos where radi_nume_radi = $numrad;\n";
		if($caribesol){
			$contentSqlSol .= $dsqlmet;
		}
		if($caribemar){
		$contentSqlMar .= $dsqlmet;
		}
	}else{
		echo "<h2>No tiene Metadatos</h2>";
	}
	//----------------------------------------------------------------	
	//--------------------ELIMINACION DEL REGISTRO DEL RADICADO--------------------
	$dsql = "delete from radicado where radi_nume_radi = $numrad;\n";
	if($caribesol){
		$contentSqlSol .= $dsql; 
	}
	if($caribemar){
		$contentSqlMar .= $dsql; 
	}
	$contentUpdate .= "update radicado set radi_usua_actu = 1,radi_depe_actu = 5001 where radi_nume_radi = $numrad;\n";
	$contentUpdate .= "insert into hist_eventos(depe_codi, hist_fech, usua_codi, radi_nume_radi, hist_obse, usua_codi_dest, usua_doc, sgd_ttr_codigo, hist_doc_dest,depe_codi_dest) values (5001,CURRENT_TIMESTAMP,1,$numrad,'Reasignacion por por migracion',1,'1046814241',56,'1046814241',5001);\n";
//	echo $contentUpdate. "<br><h1>//======================================================================</h1>";
}
//=============CREACION DE LOS ARCHIVOS PARA CARIBESOL==============================================
if(file_exists("$CONTENT_PATH/tmp/eliminarRadicadosSqlSol.txt")){
	unlink("$CONTENT_PATH/tmp/eliminarRadicadosSqlSol.txt");
}
$sqls = fopen("$CONTENT_PATH/tmp/eliminarRadicadosSqlSol.txt",'a+');
fwrite($sqls,$contentSqlSol);
fclose($sqls);
if(file_exists("$CONTENT_PATH/tmp/eliminarRadicadosRmSol.txt")){
	unlink("$CONTENT_PATH/tmp/eliminarRadicadosRmSol.txt");
}
$rms = fopen("$CONTENT_PATH/tmp/eliminarRadicadosRmSol.txt",'a+');
fwrite($rms,$contentRmSol);
fclose($rms);
//=====================================================================================================
//===============CREACION DE LOS ARCHIVOS PARA CARIBEMAR================================================
if(file_exists("$CONTENT_PATH/tmp/eliminarRadicadosSqlMar.txt")){
	unlink("$CONTENT_PATH/tmp/eliminarRadicadosSqlMar.txt");
}
$sqls = fopen("$CONTENT_PATH/tmp/eliminarRadicadosSqlMar.txt",'a+');
fwrite($sqls,$contentSqlMar);
fclose($sqls);
if(file_exists("$CONTENT_PATH/tmp/eliminarRadicadosRmMar.txt")){
	unlink("$CONTENT_PATH/tmp/eliminarRadicadosRmMar.txt");
}
$rms = fopen("$CONTENT_PATH/tmp/eliminarRadicadosRmMar.txt",'a+');
fwrite($rms,$contentRmMar);
fclose($rms);
//=====================================================================================================
//===============CREACION DE LOS ARCHIVOS PARA ARCHIVAR================================================
if(file_exists("$CONTENT_PATH/tmp/reasignarRadicados.txt")){
	unlink("$CONTENT_PATH/tmp/reasignarRadicados.txt");
}
$usqls = fopen("$CONTENT_PATH/tmp/reasignarRadicados.txt",'a+');
fwrite($usqls,$contentUpdate);
fclose($usqls);
//=====================================================================================================
?>

