<?php
  session_start();
  $ruta_raiz = "..";
  include "$ruta_raiz/include/tx/sanitize.php";
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
//error_reporting(-1);

  if (!$_SESSION['dependencia'])
      header ("Location: $ruta_raiz/cerrar_session.php");

  header('Content-Type: application/json');
  include_once("$ruta_raiz/include/db/ConnectionHandler.php");
  $db     = new ConnectionHandler("$ruta_raiz");
//$db->conn->debug  = true;

  include "$ruta_raiz/radicacion/functionsAsignationData.php";
	if(empty($_POST['numProceso'])){
		echo "no llego proceso";
	}

  include("$ruta_raiz/include/tx/procesos/Etapa.php");
  include("$ruta_raiz/include/tx/procesos/Proceso.php");
	$etapa = new Etapa($db,$ruta_raiz);
	$proceso = new Proceso($db);
	$prCode=$proceso->getProcessIdByProject($_POST['numProceso']);
	$options=$etapa->getUserStage($prCode,1); // Funcion que trae las opciones de asignación de etapa
	for($i=0; $i<count($options['roles']);$i++){
		$rol=$options['roles'][$i];
		 $options['roles'][$i]= getRolById($db,$rol);
	}	
	for($i=0; $i<count($options['dependencias']);$i++){
		$dep=$options['dependencias'][$i];
		 $options['dependencias'][$i]= getDepeById($db,$dep);
	}	
	for($i=0; $i<count($options['usuarios']);$i++){
		$us=$options['usuarios'][$i];
		 $options['usuarios'][$i]= getUserById($db,$us['id']);
	}	
	for($i=0; $i<count($options['tds']);$i++){
		$td=$options['tds'][$i];
		 $options['tds'][$i]= getTdById($db,$td);
	}	
	//var_dump($options);
	echo json_encode($options);



