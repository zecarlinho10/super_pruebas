<?php
ini_set("display_errors",7);

session_start();

foreach ($_GET as $key => $valor) ${$key} = $valor;
foreach ($_POST as $key => $valor) ${$key} = $valor;

define('ADODB_ASSOC_CASE', 1);

$krd                = $_SESSION["krd"];
$dependencia        = $_SESSION["dependencia"];
$dependencia_nombre = $_SESSION["depe_nomb"];
$usua_doc           = $_SESSION["usua_doc"];
$usua_nomb          = $_SESSION["usua_nomb"];
$codusuario         = $_SESSION["codusuario"];
$nivelus            = $_SESSION["nivelus"];
$nuRad              = $_REQUEST["nuRad"];

if (!$ruta_raiz) $ruta_raiz = ".";
include("$ruta_raiz/config.php");
if (isset($db)) unset($db);
include_once("$ruta_raiz/include/db/ConnectionHandler.php");
$db = new ConnectionHandler("$ruta_raiz");
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

require_once("$ruta_raiz/include/tx/usuario.php");
require_once("$ruta_raiz/include/tx/Radicacion.php");

$usuario = new usuario($db);
$radicado = new Radicacion($db);


$answer = $radicado->getDatosRad($nuRad);

$answer["datosCombina"]["ARCHIVO_ORIGINAL"]= $linkarchivo;
$answer["datosCombina"]["ARCHIVO_FINAL"]   = $linkarchivo;
$answer["datosCombina"]["RADICADO"]        = $nuRad;
$answer["datosCombina"]["ANEXO"]           = $anexo;
$answer["datosCombina"]["PATH_ARCHIVO"]    = $linkarchivo;

$archivoOriginal = $linkarchivo;
$pathRadicado = "./bodega/".substr($nuRad,0,4) . "/". substr($nuRad,4,3)."/";
// Servidor ubuntu
$comandoPdf = "soffice --headless   --convert-to pdf $archivoOriginal --outdir $pathRadicado";
// Para servidor Centos
$comandoPdf = "libreoffice6.2 --safe-mode --headless   --convert-to pdf $archivoOriginal --outdir $pathRadicado ";  
//$answer["datosCombina"]["comandoConvertPdf"]    = $comandoPdf;


$fecha = date("YMD_h_i_s");
$strMd5 = md5(date("dmyhis").$nurad);
$archivoJson = "bodega/tmp/_combina_".$fecha."$nurad_strMd5.json";

$fp = fopen($archivoJson, "w");
  fputs($fp, json_encode($answer));
fclose($fp);

//echo "Archivo Json: <a href='$archivoJson' target='$archivoJson'>$archivoJson</a>";

$archivoPython =  "./include/pyCombinador/combina.py";
$comandoConsola = "python $archivoPython $archivoJson";
$comandoConsola = "python3.4 $archivoPython $archivoJson";

//echo $comandoConsola;

shell_exec($comandoConsola);

shell_exec($comandoPdf);

$return["success"][0] = "Ok";
$return["success"][1] = "Actualizado $nuRad.";
$return["success"][2] = "<script> function abrirArchivo(url){nombreventana='Documento'; window.open(url, nombreventana,  'status, width=900,height=500,screenX=100,screenY=75,left=50,top=75');return; } $('#codRadi2019900000200500002').text('** 20199000002015'); $('#iconoBorrar2019900000200500002').hide('slow');</script> Lista de Terceros combinada Ok. <a class='vinculos' href=javascript:void(0) onclick=funlinkArchivo('2019900000200500002','.')> Ver Archivo </a>";
$return["success"][3] = " *";
echo json_encode($return);
?>
