<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


$comandolin = "libreoffice --headless --convert-to pdf ./plantilla.docx --outdir ./" ; // -env:UserInstallation=file:///tmp/LibreOffice_Conversion_${USER}  ";

echo "Ejecutando: " . $comandolin;
shell_exec($comandolin);
echo "Ejecución finalziada";
?>
