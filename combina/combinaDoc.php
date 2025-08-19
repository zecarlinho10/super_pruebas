<?php
//ini_set("display_errors",7);
session_start();
/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);*/
foreach ($_GET as $key => $valor) ${$key} = $valor;
foreach ($_POST as $key => $valor) ${$key} = $valor;
$ruta_raiz = "..";
echo "espere...";
$linkarchivo = strtolower($linkArchivo);
$numBorrador = str_replace(".docx", "", $linkarchivo);
$linkarchivo_grabar = "vp_".$linkArchivo;
$fechah = date("Ymd") . "_" . time("hms");
$nombreArchivo = "../bodegaCombina/tmp/".$linkarchivo;
  //Se incluye la clase que maneja la combinacion masiva
  include("./ooxml.class.php");
  define ('WORKDIR', '../bodegaCombina/tmp/workDir/');
   // define ('CACHE', WORKDIR . 'cacheODT/');
    define ('CACHE', '../bodegaCombina/tmp/workDir/'); 
    //Se abre archivo de insumo para lectura de los datos
	//$dirarchivo="$ruta_raiz/bodegaCombina/$archInsumo";
	//echo "<br> $dirarchivo";
    $fp = fopen("$ruta_raiz/bodegaCombina/tmp/$archInsumo", 'r');

    if ($fp) {
        $contenidoCSV = file("../bodegaCombina/tmp/$archInsumo");
        fclose($fp);
    } else {
        die("Error ,No hay acceso para leer el archivo $archInsumo ");
    }

    $accion = false;
    $docx = new OoXml();
//   $docx->debug = true;
    //Se carga el archivo odt Original
    $docx->cargarOdt("$nombreArchivo", $linkarchivo);
    $docx->setWorkDir(WORKDIR);
    $accion = $docx->abrirOdt();
    if (!$accion) {
        saveMessage('error',"Problemas en el servidor abriendo archivo DOCX para combinaci&oacute;n.");
    }
    $docx->cargarContenido();

    //Se recorre el archivo de insumo
    foreach ($contenidoCSV as $line_num => $line) {
        if ($line_num > 1) { //Desde la linea 2 hasta el final del archivo de insumo estan los datos de reemplazo
            $cadaLinea = explode("=", $line);
            $cadaVariable[$line_num - 2] = $cadaLinea[0];
            $cadaValor[$line_num - 2] = $cadaLinea[1];
        }
    }
   $tipoUnitario = '1';
   $docx->setVariable($cadaVariable, $cadaValor);
   $linkarchivo_grabar = str_replace("..", "", $linkarchivo_grabar);
   $linkarchivo_grabar = "tmp/" . $linkarchivo_grabar;
   $docx->salvarCambios(null, $linkarchivo_grabar, '1');
//    echo "<br><a href='$ruta_raiz/radicar/verPdfPrevio.php?numBorrador=$numBorrador&nombreArchivo=$linkarchivo&archInsumo=$archInsumo&ent=$ent'>Click aquí para generar Pdf</a></br>";

    $pagina= "$ruta_raiz/radicar/verPdfPrevio.php?numBorrador=$numBorrador&nombreArchivo=$linkarchivo&archInsumo=$archInsumo&ent=$ent";
    echo "<script>window.location.replace('$pagina');</script>";
?>
