<?php
// Nombre del archivo que deseas descargar
$file = 'reporte.xlsx';

// Encabezados para indicar que es un archivo descargable
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file) . '"');

// Lee el archivo y envíalo al navegador
readfile($file);
?>