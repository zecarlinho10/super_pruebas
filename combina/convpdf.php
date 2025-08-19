<?php

if (!$_SESSION['dependencia']) {
    header("Location: $ruta_raiz/cerrar_session.php");
}
$pathFileDOCX = "" . $linkarchivo_grabar;
$pathDocumentConvertedPDF = "";
$execommand = "soffice --headless --convert-to pdf $pathFileDOCX --outdir $pathDocumentConvertedPDF";

 $commandToPDF = 'libreoffice --headless --convert-to pdf ' . $pathFileDOCX; // .' --outdir '. $pathDocumentConvertedPDF  ;
 echo $commandToPDF;
    exec($commandToPDF, $outToPDF, $stateToPDF);
if ($stateToPDF != 0) {
        unset($answer);
        $answer = array();
                echo "Error al convertir el anexo a PDF";
                die(json_encode($answer));
}
