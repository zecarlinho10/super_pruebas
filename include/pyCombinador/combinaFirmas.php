<?php
/* Este programa llama un programa en python que permite estampar una imagen de firma .png en un documento word */
/* Desarrollado por Lucia Ojeda A. 1 de Agosto de 2019 */
include "$ruta_raiz/config.php";
$usua_cargo="";
$isql = "select * from usuf_firma where usua_login='$krd'";
$db = new ConnectionHandler($ruta_raiz);
$rsu=$db->query($isql);
if (!$rsu->EOF) {
    $usua_cargo=$rsu->fields["USUA_CARGO"];
}
    
$coddepe            = ltrim(substr(trim($radicadoP),4,$digitosDependencia),"0");
$rutaArchivoAFirmar = "$ruta_raiz/bodega/".substr(trim($radicadoP),0,4)."/".$coddepe."/docs/$anex_nomb_archivo";
$imgFirma           = "$ruta_raiz/bodega/datos/firmas/$encryptado";

$nombrefirmante = ucwords(strtolower($nombrefirmante));
$firmante = base64_encode(str_replace(' ','_',$nombrefirmante));
$usua_cargo = ucwords(strtolower($usua_cargo));
$cargo = base64_encode(str_replace(' ','_',$usua_cargo));
$fichero = "$ruta_raiz/include/pyCombinador/test.log";  //log 
$comandoConsola = "$binPython $ruta_raiz/include/pyCombinador/combinaImg.py $rutaArchivoAFirmar $imgFirma FIRMA$nroFirma Tabla_Firmantes $firmante, '$cargo'";
// echo $comandoConsola;
shell_exec($comandoConsola);


if($desdeRadica == 1) $rutaArchivoAFirmar = str_replace("../../../","../",$rutaArchivoAFirmar);
// echo "<center><A href='$rutaArchivoAFirmar'>Click Aqu&iacute; Abrir Word Radicado $radicadoP Firmado Mecánicamente </A></center>";

?>
