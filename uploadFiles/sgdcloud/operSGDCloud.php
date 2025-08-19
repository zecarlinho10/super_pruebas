<?php

session_start();
ini_set("display_errors", 0);
date_default_timezone_set('America/Bogota');
if (!$_SESSION['dependencia']) {
    header("Location: $ruta_raiz/cerrar_session.php");
}
foreach ($_GET as $key => $valor) {
    $$key = $valor;
}
foreach ($_POST as $key => $valor) {
    $$key = $valor;
}
$krd = $_SESSION ["krd"];
$dependencia = $_SESSION ["dependencia"];
$usua_doc = $_SESSION ["usua_doc"];
$codusuario = $_SESSION ["codusuario"];
$ruta_raiz = "../../";
include('sgdCloud-class.php');
include_once 'file-class.php';
include_once "$ruta_raiz/config.php";
$cloud = new sgdCloud($ruta_owonclod, $ruta_raiz);
$cloud->setUserLogin($_SESSION['krd']);
$cloud->dataUser();
$userOwncloud = $cloud->getUserCloud();
$ukrd = strtolower($krd);

$dependencia = $_SESSION['dependencia'];
$codusuario = $_SESSION['codusuario'];
$rol_id = $_SESSION['id_rol'];
$peso = $_POST['pesoA'];
$tprCodigo = $_POST['tprCodigo'];  // Variable con el tipo de documento a Guardar en el anexo.
//

//Cargando variables de log
if (isset($_SERVER['HTTP_X_FORWARD_FOR'])) {
    $proxy = $_SERVER['HTTP_X_FORWARD_FOR'];
} else {
    $proxy = $_SERVER['REMOTE_ADDR'];
}
include_once "log.php";
$log = new log($ruta_raiz);
$log->setAddrC($REMOTE_ADDR);
$log->setProxyAd($proxy);
$log->setUsuaCodi($codusuario);
$log->setDepeCodi($dependencia);
$log->setRolId($id_rol);
$log->setDenomDoc('Radicado');

define("RUTA_BODEGA", "../../bodega/");
switch ($action) {
    case 'Rsubir':
        $carpS = 'RADICADOS';
        $rutaArch = $ruta_owonclod . "$ukrd/files/$carpS/";
        $observacion = str_replace("'", '', $_POST['r']);
            $observacion = str_replace('"', '', $observacion);
        $x = $cloud->subirR($rutaArch, $name, $dependencia, $codusuario, $_SESSION['id_rol'], $pages, $peso, $observacion);
        $encrypt = new file();
        $radi = current(explode('.', $name));
        $fileGrb = substr($radi, 0, 4) . "/" . substr($radi, 5, 3) . "/" . strtolower($name);
        $url = $ruta_raiz . "/core/vista/image.php?nombArchivo=" . $encrypt->encriptar(RUTA_BODEGA . $fileGrb);
        $log->setNumDocu($radi);
        $log->setOpera("Digitalizacion de documento por OwnCloud $name");
        $log->registroEvento();
        echo " $x <a href='$url' target='_blank'>" . $radi . " </a>";
        break;
    case 'Fsubir':
        $carpS = 'ENTRADA';
        $rutaArch = $ruta_owonclod . "$ukrd/files/$carpS/";
        $x = $cloud->subir($rutaArch, $name, $dependencia, $codusuario, $_SESSION['id_rol'], $pages, $peso);
        $encrypt = new file();
        $radi = current(explode('.', $name));
        $digitosDependencia = $_SESSION["digitosDependencia"];
        $fileGrb = substr($radi, 0, 4) . "/" . intval(substr($radi, 4, $digitosDependencia)) . "/" . strtolower($name);
        $url = $ruta_raiz . "/core/vista/image.php?nombArchivo=" . $encrypt->encriptar(RUTA_BODEGA . $fileGrb);
        $log->setNumDocu($radi);
          $log->setOpera("Digitalizacion de documento de entrada por NextCloud $name");
          $log->registroEvento();
        echo "$x <a  href=javascript:void(0) onclick=funlinkArchivo('$radi','../');>$radi</a>";
        break;
    case 'Asubir':
        $comentario = str_replace("'", '', $_REQUEST["r"]);
        $comentario = str_replace('"', '', $comentario);
        $carpS = 'ANEXOS';
        $arch = $_POST['name'];
        $rutaArch = $ruta_owonclod . "$ukrd/files/$carpS/";
        if ($tprCodigo) {
            $tpdoc = $tprCodigo;
        }
        echo $cloud->subirA($rutaArch, $name, $dependencia, $codusuario, $rol_id, $pesoA, $tpdoc, $pages, $comentario);
        $log->setNumDocu(current(explode('.', $name)));
        $log->setOpera("Digitalizacion de Anexo por OwnCloud $name");
        $log->registroEvento();
        break;
    case 'Listar':
        exec("ls -lh " . $ruta_owonclod . "/$ukrd/files/clientsync/$carpS/ | awk '{ print $9,$5 }'", $data);
        for ($i = 1; $i < count($data); $i++) {
            $g = explode(' ', $data[$i]);
            $resp .= $g[0] . " peso " . $g[1] . "<br>";
        }
        echo $i;
        echo $resp;

        break;
    case 'modNombreA':
        $carpS = 'ENTRADA';
        $rutaArch = $ruta_owonclod . "$ukrd/files/$carpS/" . $nameDestino . ".pdf";
        if (rename("$nameOrigen", "$rutaArch")) {
            echo "CAMBIO REALIZADO CON EXITO";
        }
        break;
    default:
        echo 'No se realizo nada';
        break;
}
