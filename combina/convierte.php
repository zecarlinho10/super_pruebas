<?php
session_start();
$comandolin = "libreoffice --headless --convert-to pdf ../bodega/$nombreArchivo --outdir ../bodega/tmp " ; // -env:UserInstallation=file:///tmp/LibreOffice_Conversion_${USER}  ";

shell_exec($comandolin);
?>
