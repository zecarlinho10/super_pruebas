<?php

date_default_timezone_set('America/Bogota');
$ruta_raiz = "../..";
if (!$_SESSION['dependencia']) {
    header("Location: $ruta_raiz/cerrar_session.php");
}
foreach ($_GET as $key => $valor) {
    $$key = $valor;
}
foreach ($_POST as $key => $valor) {
    $$key = $valor;
}
$krd = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc = $_SESSION["usua_doc"];
$codusuario = $_SESSION["codusuario"];
$ruta_raiz = "../..";
include('validadte.php');
include($ruta_raiz . '/config.php');
$optionTp = "";
$contadorArchivos = 0;
$contadorDetectados = 0;


$mensajeInfor = '<center><img src="<?= $ruta_raiz; ?>/imagenes/loading.gif">pPPPPPPPPPPPPPPP</center>';

$carpS = $tipoDoc;
$filename = $archivo;
$pathCO = $ruta_owonclod . $usuarioLogin . "/files/$carpS/" . $archivo;
//Solamente se ejecuta la funcion de renombrar para los archivos pdf
//Cuyo nombre cumpla con ciertos criterios
$lonRadicado = $lonRadicados;
if (substr($filename, 0, 2) == '20' && strlen($filename) == $lonRadicado) {
      $res["success"] =  "ERROR1";
      $res["nuevo_archivo"] =  "";
      $res["objId"] =  $objId;
} else {
           $destino = "  /tmp/archCodigoB_" . $usuarioLogin . ".jpg";
           $destino = $ruta_owonclod  . $usuarioLogin . "/files/$carpS/archCodigoB_" . $krd . ".jpg";
           //Solo convierte la primera pagina
           $comando = "convert -density 400 -quality 100%  " . $pathCO . '[0]' . "  " . $destino;
           exec($comando);
           $comando = "zbarimg --raw " . $destino;
           $nvoArchivo = exec($comando);
           //echo "<hr> detecto:".$nvoArchivo;
           $res = [];
    if (strlen($nvoArchivo) == $lonRadicado) {
        $pathCd = $ruta_owonclod  . $usuarioLogin . "/files/$carpS/" . $nvoArchivo . ".pdf";
        if (rename("$pathCO", "$pathCd")) {
            $res["success"] =  "OK";
            $res["nuevo_archivo"] =  $nvoArchivo . ".pdf";
            $res["objId"] =  $objId;
        } else {
                $res["success"] =  "ERROR2";
                $res["nuevo_archivo"] =  "";
                $res["objId"] =  $objId;
        }
    } else {
        $comando = "convert -density 400 -quality 00% -rotate 90 " . $pathCO . '[0]' . "  " . $destino;
        exec($comando);
        $comando = "zbarimg --raw " . $destino;
        $nvoArchivo = exec($comando);
        if (strlen($nvoArchivo) == $lonRadicado) {
            $pathCd = $ruta_owonclod  . $usuarioLogin . "/files/$carpS/" . $nvoArchivo . ".pdf";
            if (rename("$pathCO", "$pathCd")) {
                $res["success"] =  "OK";
                $res["nuevo_archivo"] =  $nvoArchivo . ".pdf";
                $res["objId"] =  $objId;
            } else {
                      $res["success"] =  "ERROR2";
                      $res["nuevo_archivo"] =  "";
                      $res["objId"] =  $objId;
            }
        }
    }
    header('Content-type: application/json');
    echo json_encode($res);
}
