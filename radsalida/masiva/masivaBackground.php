<?php

//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
$ruta_raiz = "../..";
include "$ruta_raiz/config.php";
include "$ruta_raiz/include/db/ConnectionHandler.php";
require "$ruta_raiz/jhrtf/jhrtfExcel.php";
if (isset($argc) && $argc > 1) {
    $session_id = $argv[1];
    $db = new ConnectionHandler($ruta_raiz);
    $query = $db->conn->prepare('select metadatos from background_processes where idsession=?');
    $result = $db->conn->Execute($query, array($session_id));
    session_start();
    $_SESSION["digitosConsecutivo"]    = $digitosConsecutivo;
    $_SESSION["digitosDependencia"]     = $digitosDependencia;
    $_SESSION["digitosSerie"]           = $digitosSerie;
    $_SESSION["digitosSubSerie"]        = $digitosSubSerie;
    $_SESSION["digitosConsExpe"]        = $digitosConsExpe;
    $_SESSION["lonRadicado"]            = $lonRadicado;
    $_SESSION["lonExpediente"]          = $lonExpediente;

    if (!$result->EOF) {
        $datos = json_decode($result->fields['METADATOS'], true);
        $arcCsv = $datos["csv"];
        $arcPDF = str_replace('\\', '', $datos["pdf"]);
        var_dump($arcCsv);
        var_dump($arcPDF);
        $tipo = $datos["tipo"];
        $usua_nomb = $datos["usua"];
        $depe_codi_territorial = $datos["depe_t"];
        $dependencia = $datos["depe_u"];
        $codusuario = $datos["codusuario"];
        $usua_doc = $datos["usua_doc"];
        $usua_nomb = $datos["usua_nomb"];
        $codiTRD = $datos["codiTRD"];
        var_dump($codiTRD);
        $tipoRad = $datos["tipoRad"];
        $tpDepeRadU = $datos["tpDepeRadU"];
        $usuacodiU = $datoa["usuacodiU"];
        //        $db->conn->debug=true;
        $masiva = new jhrtf($arcCsv, $ruta_raiz, $arcPDF, $db);
        $masiva->cargar_csv();
        $masiva->setTipoDocto($tipo);
        $masiva->combinarCsvBackground($dependencia, $codusuario, $usua_doc, $usua_nomb, $depe_codi_territorial, $codiTRD, $tipoRad, $tpDepeRadU, $usuacodiU, $session_id);
        $arcCSVfinal = $masiva->final_csv();
        echo  $arcCSVfinal;
        /*        for ($i = 0; $i < 100; $i++) {
            echo "\n$i";
            sleep(10);
            }*/
    }
} else {
    echo "argc and argv disabled\n";
}
