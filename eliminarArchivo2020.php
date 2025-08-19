<?php
error_reporting(E_ERROR);
ini_set("display_errors",1);
$ruta_raiz="./";
include ("$ruta_raiz/config.php");
include_once $ruta_raiz."include/db/ConnectionHandler.php";
$db = new ConnectionHandler("$ruta_raiz");
$contentSql = "";
$contentRm = "";
$sql="	select 	radi_nume_radi radicado,
		radi_path ubicacion
	from 	radicado 
	where 	radi_depe_actu=999
	order by radi_nume_radi desc 
	limit 10";	
$rs = $db->conn->GetArray($sql);
foreach ($rs as $k => $v){
	$numrad = $v["RADICADO"];
	$path = $v["UBICACION"];
	echo "<h1>Numero de radicado: $numrad</h1>";
	//------BUSQUEDA Y ELIMINACION DEL ARCHIVO PRINCIPAL-------
	if ($path){
		echo "<h2>Ubicacion $CONTENT_PATH$path</h2>";
		if (file_exists("$CONTENT_PATH$path")){
			echo "<h3>Archivo encontrado</h3>";
			$contentRm .= "rm $CONTENT_PATH$path;\n";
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
		$contentSql .= "delete from hist_eventos where id = {$rshist[0]["ID"]};\n";
		echo $dsqlhist;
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
			$contentSql .= $dsqlanexos;
			echo "<h4>Ubicacion $CONTENT_PATH$realPath/{$v1["UBICACION_ANEXO"]}";
			if(file_exists("$CONTENT_PATH$realPath/{$v1["UBICACION_ANEXO"]}")){
				echo "<h5>Archivo encontrado</h5>";
				$contentRm .= "rm $CONTENT_PATH$realPath/{$v1["UBICACION_ANEXO"]};\n";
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
		$contentSql .= $dsqldir;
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
		$contentSql .= $dsqlmet;
	}else{
		echo "<h2>No tiene Metadatos</h2>";
	}
	//----------------------------------------------------------------	
	//--------------------ELIMINACION DEL REGISTRO DEL RADICADO--------------------
	$dsql = "delete from radicado where radi_nume_radi = $numrad;\n";
	$contentSql .= $dsql; 
	echo "<h1>//======================================================================</h1>";
}
if(file_exists("$CONTENT_PATH/tmp/eliminarArchivoSql.txt")){
	unlink("$CONTENT_PATH/tmp/eliminarArchivoSql.txt");
}
$sqls = fopen("$CONTENT_PATH/tmp/eliminarArchivoSql.txt",'a+');
fwrite($sqls,$contentSql);
fclose($sqls);
if(file_exists("$CONTENT_PATH/tmp/eliminarArchivoRm.txt")){
	unlink("$CONTENT_PATH/tmp/eliminarArchivoRm.txt");
}
$rms = fopen("$CONTENT_PATH/tmp/eliminarArchivoRm.txt",'a+');
fwrite($rms,$contentRm);
fclose($rms);
?>

