<?php

SESSION_START();

$ruta_raiz='../..';
include_once("$ruta_raiz/include/db/ConnectionHandler.php");
require "$ruta_raiz/PhpOffice/vendor/autoload.php";
require "$ruta_raiz/dompdf/autoload.inc.php";
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
// reference the Dompdf namespace
use Dompdf\Dompdf;
use Dompdf\Options;

$type_file = $_GET['typefile'];

$db = new ConnectionHandler("$ruta_raiz");

define('ADODB_ASSOC_CASE', 1);

$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

$nombreFondo = $_SESSION['NOMBRE_FONDO'];

$rid = $db->query($_SESSION['CONSULTA']);

if($type_file == 'Xlsx' or $type_file == 'Csv'){

    $filename='/tmp/EXPEDIENTE-FUID'.date('d-M-y').'.xlsx';

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $rid = $db->query($_SESSION['CONSULTA']);
    $rc = $db->query($_SESSION['CONSULTA_COUNT']);

    $conteoTotal = $rc->fields["CONTEO"];

    function incrementarColumna($strColumna){
        $i = strlen($strColumna);
        do{
            $llevo=0;
            if ($i>0){
                $letra=$strColumna[$i - 1];
                $letra=ord($letra)+1;
                if ($letra>ord('Z')){
                    $letra=ord('A');
                    $llevo=1;
                }
                $strColumna[$i - 1]=chr($letra);
            }else{
                $strColumna='A'.$strColumna;
            }
            $i--;
        }while($llevo==1);
        return $strColumna;
    }




    $encabezados = [
        'font' => [
            'bold' => true,
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        ],
        'fill' => [
            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'color' => array('argb' => 'FFD3D3D3')
        ],
        'borders' => [
            'outline' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => ['argb' => 'FF000000'],
            ],
        ],
    ];

    $etiquetas=array('NO. ORDEN',
        'VERSION TRD/TVD',
        'COD. OFICINA',
        'COD. SERIE',
        'COD. SUBSERIE',
        'NO. EXPEDIENTE',
        'NOMBRE DEL EXPEDIENTE',
        'ASUNTO',
        'ESTADO DEL EXPEDIENTE',
        'INICIAL',
        'FINAL',
        'FECHA DE CIERRE ADMINISTRATIVO',
        'DESDE',
        'HASTA',
        'TOMO',
        'TOTAL TOMOS EXPEDIENTE',
        'CARPETA',
        'CAJA',
        'OTRO',
        'CONSECUTIVO',
        'PAPEL',
        'GRAN FORMATO',
        'CD',
        'USB',
        'DISKETE',
        'DD',
        'CASSETTE',
        'OTRO',
        'RUTA ELECTRONICA O ENLACE',
        'FRECUENCIA DE CONSULTA',
        'OBSERVACIONES',
        'EDIFICIO',
        'TOPONIMIA',
        'CAJA CONSECUTIVO',
        'TAMAÑO CAJA',
        'CORRELATIVO CAJA PERIODO',
        'CAJAS POR PERIODO',
        'FECHA DE ELIMINACION',
        'NO. ACTA ELIMINACION',
        'CONSERVACION TOTAL',
        'CAJA',
        'CARPETA',
        'OTRO',
        'ESTADO FISICO DETERIORO',
        'ESTADO DEL PRESTAMO',
        'RESPONSABLE',
        'DEPENDENCIA RESPONSABLE',
        'PRESTADO A',
        'FECHA DEL PRESTAMO',
        'TRASNFERIDO A ARCHIVO HISTORICO',
        'APLICACIÓN DE TABLA');

    $c='A';

    foreach ($etiquetas as $e){
    // $sheet->getColumnDimension($c)->setAutoSize(true);
        $sheet->setCellValue($c.'1', $e);
        $spreadsheet->getActiveSheet()->getStyle($c.'1')->applyFromArray($encabezados);
        $sheet->getColumnDimension($c)->setAutoSize(true);
        $c=incrementarColumna($c);
    }

    $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();

    $i='A';
    $j = 2;

    while(!$rid->EOF){

        $sheet->setCellValue($i.$j, $rid->fields["NO_ORDEN"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["VERSION_TRD_TVD"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["COD_OFICINA"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["COD_SERIE"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["COD_SUBSERIE"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["NO_EXPEDIENTE"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["NOMBRE_DEL_EXPEDIENTE"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["ASUNTO"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, (intval($rid->fields["ESTADO_DEL_EXPEDIENTE"]) == 0) ? "CERRADO" : "ABIERTO");
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["INICIAL"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["FINAL"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["FECHA_DE_CIERRE_ADMINISTRATIVO"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["DESDE"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["HASTA"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["TOMO"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["TOTAL_TOMOS_EXPEDIENTE"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["CARPETA"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["CAJA"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["OTRO"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["CONSECUTIVO"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, (bindec($rid->fields["PAPEL"]) != 0) ? "X" : "");
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, (bindec($rid->fields["GRAN_FORMATO"]) != 0) ? "X" : "");
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, (bindec($rid->fields["CD"]) != 0) ? "X" : "");
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, (bindec($rid->fields["USB"]) != 0) ? "X" : "");
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, (bindec($rid->fields["DISKETE"]) != 0) ? "X" : "");
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, (bindec($rid->fields["DD"]) != 0) ? "X" : "");
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, (bindec($rid->fields["CASSETTE"]) != 0) ? "X" : "");
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, (bindec($rid->fields["OTRO2"]) != 0) ? "X" : "");
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["RUTA_ELECTRONICA_O_ENLACE"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $mensaje = "";
        if (intval($rid->fields["FRECUENCIA_DE_CONSULTA"]) == 1)
            $mensaje = "ALTA";
        elseif(intval($rid->fields["FRECUENCIA_DE_CONSULTA"]) == 2)
            $mensaje = "MEDIA";
        else
            $mensaje = "BAJA";
        $sheet->setCellValue($i.$j, $mensaje);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["OBSERVACIONES"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["EDIFICIO"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["TOPONIMIA"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["CAJA_CONSECUTIVO"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["TAMANIO_CAJA"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["CORRELATIVO_CAJA_PERIODO"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["CAJAS_POR_PERIODO"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["FECHA_DE_ELIMINACION"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["NO_ACTA_ELIMINACION"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["CONSERVACION_TOTAL"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["CAJA2"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["CARPETA2"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["OTRO3"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["ESTADO_FISICO_DETERIORO"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["ESTADO_PRESTAMO"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["RESPONSABLE"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["DEPENDENCIA_RESPONSABLE"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["PRESTADO_A"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["FECHA_DEL_PRESTAMO"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["TRANSFERIDO_ARCHIVO_HISTORICO"]);
        $i=incrementarColumna($i);
        $spreadsheet->getActiveSheet()->getStyle($i.$j)->applyFromArray($encabezados);
        $sheet->getColumnDimension($i)->setAutoSize(true);
        $sheet->setCellValue($i.$j, $rid->fields["APLICACION_TABLA"]);        
        $j = $j + 1;
        $i= "A";
        
        $rid->MoveNext();
    }

    $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, $type_file);


    try {

        $writer = new Xlsx($spreadsheet);
        $writer->save($filename);
        $content = file_get_contents($filename);

    } catch(Exception $e) {

        exit($e->getMessage());

    }
    header('Content-Type: application/x-www-form-urlencoded');

    header('Content-Transfer-Encoding: Binary');

    header("Content-Disposition: attachment; filename=\"EXPEDIENTE-FUID".date('d-M-y').".".$type_file."\"");

    readfile($file_name);
    unlink($filename);
    exit($content);

}

else if($type_file == 'pdf'){


    $imgLogo = 'https://argopruebas.minenergia.gov.co/orfeo/img/logo_MINENERGIA.png';

    $htmlTable = "";
    // def("DOMPDF_ENABLE_REMOTE", false);

    $htmlTable.='
    <style>
    a.comment-indicator:hover + div.comment { background:#ffd; position:absolute; display:block; border:1px solid black; padding:0.5em }
    a.comment-indicator { background:red; display:inline-block; border:1px solid black; width:0.5em; height:0.5em }
    div.comment { display:none }
    table { border-collapse:collapse; page-break-after:always }
    .gridlines td { border:1px dotted black }
    .gridlines th { border:1px dotted black }
    .b { text-align:center }
    .e { text-align:center }
    .f { text-align:right }
    .inlineStr { text-align:left }
    .n { text-align:right }
    .s { text-align:left }
    td.style0 { vertical-align:bottom; border-bottom:none #000000; border-top:none #000000; border-left:none #000000; border-right:none #000000; color:#000000; font-family:"Calibri"; font-size:11pt; background-color:white }
    th.style0 { vertical-align:bottom; border-bottom:none #000000; border-top:none #000000; border-left:none #000000; border-right:none #000000; color:#000000; font-family:"Calibri"; font-size:11pt; background-color:white }
    td.style1 { vertical-align:middle; text-align:center; border-bottom:1px solid #000000 !important; border-top:1px solid #000000 !important; border-left:1px solid #000000 !important; border-right:1px solid #000000 !important; font-weight:bold; color:#000000; font-family:"Arial"; font-size:10pt; background-color:white }
    th.style1 { vertical-align:middle; text-align:center; border-bottom:1px solid #000000 !important; border-top:1px solid #000000 !important; border-left:1px solid #000000 !important; border-right:1px solid #000000 !important; font-weight:bold; color:#000000; font-family:"Arial"; font-size:10pt; background-color:white }
    td.style2 { vertical-align:middle; text-align:center; border-bottom:1px solid #000000 !important; border-top:1px solid #000000 !important; border-left:1px solid #000000 !important; border-right:1px solid #000000 !important; font-weight:bold; color:#000000; font-family:"Arial"; font-size:9pt; background-color:white }
    th.style2 { vertical-align:middle; text-align:center; border-bottom:1px solid #000000 !important; border-top:1px solid #000000 !important; border-left:1px solid #000000 !important; border-right:1px solid #000000 !important; font-weight:bold; color:#000000; font-family:"Arial"; font-size:9pt; background-color:white }
    td.style3 { vertical-align:middle; text-align:center; border-bottom:1px solid #000000 !important; border-top:1px solid #000000 !important; border-left:1px solid #000000 !important; border-right:1px solid #000000 !important; font-weight:bold; color:#000000; font-family:"Arial"; font-size:10pt; background-color:white }
    th.style3 { vertical-align:middle; text-align:center; border-bottom:1px solid #000000 !important; border-top:1px solid #000000 !important; border-left:1px solid #000000 !important; border-right:1px solid #000000 !important; font-weight:bold; color:#000000; font-family:"Arial"; font-size:10pt; background-color:white }
    td.style4 { vertical-align:middle; text-align:center; border-bottom:1px solid #000000 !important; border-top:1px solid #000000 !important; border-left:1px solid #000000 !important; border-right:1px solid #000000 !important; font-weight:bold; color:#000000; font-family:"Arial"; font-size:8pt; background-color:white }
    th.style4 { vertical-align:middle; text-align:center; border-bottom:1px solid #000000 !important; border-top:1px solid #000000 !important; border-left:1px solid #000000 !important; border-right:1px solid #000000 !important; font-weight:bold; color:#000000; font-family:"Arial"; font-size:8pt; background-color:white }
    td.style5 { vertical-align:middle; text-align:center; border-bottom:1px solid #000000 !important; border-top:1px solid #000000 !important; border-left:1px solid #000000 !important; border-right:1px solid #000000 !important; color:#000000; font-family:"Arial"; font-size:8pt; background-color:white }
    th.style5 { vertical-align:middle; text-align:center; border-bottom:1px solid #000000 !important; border-top:1px solid #000000 !important; border-left:1px solid #000000 !important; border-right:1px solid #000000 !important; color:#000000; font-family:"Arial"; font-size:8pt; background-color:white }
    table.sheet0 col.col0 { width:42pt }
    table.sheet0 col.col1 { width:42pt }
    table.sheet0 col.col2 { width:42pt }
    table.sheet0 col.col3 { width:42pt }
    table.sheet0 col.col4 { width:42pt }
    table.sheet0 col.col5 { width:42pt }
    table.sheet0 col.col6 { width:42pt }
    table.sheet0 col.col7 { width:42pt }
    table.sheet0 col.col8 { width:42pt }
    table.sheet0 col.col9 { width:42pt }
    table.sheet0 col.col10 { width:42pt }
    table.sheet0 col.col11 { width:42pt }
    table.sheet0 col.col12 { width:42pt }
    table.sheet0 col.col13 { width:42pt }
    table.sheet0 col.col14 { width:42pt }
    table.sheet0 col.col15 { width:42pt }
    table.sheet0 col.col16 { width:42pt }
    table.sheet0 col.col17 { width:42pt }
    table.sheet0 col.col18 { width:42pt }
    table.sheet0 col.col19 { width:42pt }
    table.sheet0 col.col20 { width:42pt }
    table.sheet0 col.col21 { width:42pt }
    table.sheet0 col.col22 { width:42pt }
    table.sheet0 col.col23 { width:42pt }
    table.sheet0 col.col24 { width:42pt }
    table.sheet0 col.col25 { width:42pt }
    table.sheet0 col.col26 { width:42pt }
    table.sheet0 col.col27 { width:42pt }
    table.sheet0 col.col28 { width:42pt }
    table.sheet0 col.col29 { width:42pt }
    table.sheet0 col.col30 { width:42pt }
    table.sheet0 col.col31 { width:42pt }
    table.sheet0 col.col32 { width:42pt }
    table.sheet0 col.col33 { width:42pt }
    table.sheet0 col.col34 { width:42pt }
    table.sheet0 col.col35 { width:42pt }
    table.sheet0 col.col36 { width:42pt }
    table.sheet0 col.col37 { width:42pt }
    table.sheet0 col.col38 { width:42pt }
    table.sheet0 col.col39 { width:42pt }
    table.sheet0 col.col40 { width:42pt }
    table.sheet0 col.col41 { width:42pt }
    table.sheet0 col.col42 { width:42pt }
    table.sheet0 col.col43 { width:42pt }
    table.sheet0 tr { height:15pt }
    table.sheet0 tr.row0 { height:15pt }
    table.sheet0 tr.row1 { height:15pt }
    table.sheet0 tr.row2 { height:33.75pt }

    div.dataTables_filter{
        left: -560px;
    }
    div.dataTables_length{
        right: 157px;
    }
    </style>
    <table  id="dt_basic" border="0" cellpadding="0" cellspacing="0" class="sheet0 gridlines table table-bordered table-hover dataTable no-footer smart-form  dataTable js-exportable">
    <col class="col0">
    <col class="col1">
    <col class="col2">
    <col class="col3">
    <col class="col4">
    <col class="col5">
    <col class="col6">
    <col class="col7">
    <col class="col8">
    <col class="col9">
    <col class="col10">
    <col class="col11">
    <col class="col12">
    <col class="col13">
    <col class="col14">
    <col class="col15">
    <col class="col16">
    <col class="col17">
    <col class="col18">
    <col class="col19">
    <col class="col20">
    <col class="col21">
    <col class="col22">
    <col class="col23">
    <col class="col24">
    <col class="col25">
    <col class="col26">
    <col class="col27">
    <col class="col28">
    <col class="col29">
    <col class="col30">
    <col class="col31">
    <col class="col32">
    <col class="col33">
    <col class="col34">
    <col class="col35">
    <col class="col36">
    <col class="col37">
    <col class="col38">
    <col class="col39">
    <col class="col40">
    <col class="col41">
    <col class="col42">
    <col class="col43">
    <thead>
    <tr class="row0">
    <td class="column0 style1 s style1" colspan="4"><img src="'.$imgLogo.'" /></td>
    <td class="column0 style1 s style1" colspan="47">FUID '.$nombreFondo.'</td>
    </tr>
    <tr class="row0">
    <td class="column0 style1 s style1" colspan="29">DATOS GENERALES DE GESTION / PRODUCCION</td>
    <td class="column29 style2 s style2" rowspan="3">FRECUENCIA DE CONSULTA (ALTA, MEDIA, BAJA)</td>
    <td class="column30 style2 s style2" rowspan="3">OBSERVACIONES </td>
    <td class="column31 style2 s style2" colspan="2" rowspan="2">UBICACIÓN FÍSICA</td>
    <td class="column33 style3 s style3" colspan="4" rowspan="2">DATOS GENERALES ARCHIVO CENTRAL</td>
    <td class="column37 style2 s style2" colspan="3">DISPOSICION FINAL</td>
    <td class="column40 style3 s style3" colspan="3">ARCHIVO HISTORICO</td>
    <td class="column43 style2 s style2" rowspan="3">ESTADO FISICO DETERIORO</td>
    <td class="column43 style2 s style2" rowspan="3">ESTADO DEL PRESTAMO</td>
    <td class="column43 style2 s style2" rowspan="3">RESPONSABLE</td>
    <td class="column43 style2 s style2" rowspan="3">DEPENDENCIA RESPONSABLE</td>
    <td class="column43 style2 s style2" rowspan="3">PRESTADO A</td>
    <td class="column43 style2 s style2" rowspan="3">FECHA DEL PRESTAMO</td>
    <td class="column43 style2 s style2" rowspan="3">TRANSFERIDO A ARCHIVO HIST&Oacute;RICO</td>
    <td class="column43 style2 s style2" rowspan="3">APLICACI&Oacute;N DE TABLA</td>
    </tr>
    <tr class="row1">
    <td class="column0 style2 s style2" rowspan="2">NO. ORDEN</td>
    <td class="column1 style2 s style2" colspan="4">INFORMACION TRD</td>
    <td class="column5 style2 s style2" colspan="4">DESCRIPCION DE LA DOCUMENTACION</td>
    <td class="column9 style2 s style2" colspan="2">FECHAS DE LA UNIDAD DOCUMENTAL (DD/MM/AAAA)</td>
    <td class="column11 style4 s style4" rowspan="2">FECHA DE CIERRE ADMINISTRATIVO DEL EXPEDIENTE (DD/MM/AAAA)</td>
    <td class="column12 style2 s style2" colspan="2">NO. FOLIOS</td>
    <td class="column14 style2 s style2" colspan="2">UNIDAD DE CONSERVACION POR EXPEDIENTE</td>
    <td class="column16 style2 s style2" colspan="4">UNIDAD DE ALMACENAMIENTO</td>
    <td class="column20 style2 s style2" colspan="2">SOPORTE FISICO</td>
    <td class="column22 style2 s style2" colspan="7">
    SOPORTE ELECTRONICO</td>
    <td class="column37 style2 s style2" colspan="2">ELIMINACION</td>
    <td class="column39 style2 s style2" rowspan="2">CONSERVACION TOTAL</td>
    <td class="column40 style2 s style2" rowspan="2">CAJA</td>
    <td class="column41 style2 s style2" rowspan="2">CARPETA</td>
    <td class="column42 style2 s style2" rowspan="2">OTRO</td>
    </tr>
    <tr class="row2">
    <td class="column1 style5 s">
            *VERSION TRD/TVD</td>
    <td class="column2 style5 s">*COD. OFICINA</td>
    <td class="column3 style5 s">*COD. SERIE</td>
    <td class="column4 style5 s">*COD. SUBSERIE</td>
    <td class="column5 style5 s">
            *NO. EXPEDIENTE</td>
    <td class="column6 style5 s">*NOMBRE DEL EXPEDIENTE</td>
    <td class="column7 style5 s">
    ASUNTO</td>
    <td class="column8 style5 s">
    ESTADO DEL EXPEDIENTE</td>
    <td class="column9 style5 s">*INICIAL</td>
    <td class="column10 style5 s">FINAL</td>
    <td class="column12 style5 s">DESDE</td>
    <td class="column13 style5 s">HASTA</td>
    <td class="column14 style5 s">
    TOMO</td>
    <td class="column15 style5 s">
    TOTAL TOMOS EXPEDIENTE</td>
    <td class="column16 style5 s">CARPETA</td>
    <td class="column17 style5 s">CAJA</td>
    <td class="column18 style5 s">OTRO</td>
    <td class="column19 style5 s">
    CONSECUTIVO</td>
    <td class="column20 style5 s">PAPEL</td>
    <td class="column21 style5 s">GRAN FORMATO</td>
    <td class="column22 style5 s">CD</td>
    <td class="column23 style5 s">USB</td>
    <td class="column24 style5 s">DISKETE</td>
    <td class="column25 style5 s">DD</td>
    <td class="column26 style5 s">CASSETTE</td>
    <td class="column27 style5 s">OTRO</td>
    <td class="column28 style5 s">RUTA ELECTRONICA O ENLACE</td>
    <td class="column31 style5 s">EDIFICIO</td>
    <td class="column32 style5 s">TOPONIMIA</td>
    <td class="column33 style5 s">
    CAJA CONSECUTIVO</td>
    <td class="column34 style5 s">TAMAÑO CAJA</td>
    <td class="column35 style5 s">
    CORRELATIVO CAJA PERIODO</td>
    <td class="column36 style5 s">CAJAS POR PERIODO</td>
    <td class="column37 style5 s">FECHA DE ELIMINACION</td>
    <td class="column38 style5 s">NO. ACTA ELIMINACION</td>
    </tr>
    </thead>
    <tbody>';
    while(!$rid->EOF and $rid)
    { 

      $no_orden = $rid->fields['NO_ORDEN'];
      $version_trd_tvd = $rid->fields['VERSION_TRD_TVD'];
      $cod_oficina = $rid->fields['COD_OFICINA'];
      $cod_serie = $rid->fields['COD_SERIE'];
      $cod_subserie = $rid->fields['COD_SUBSERIE'];
      $no_expediente = $rid->fields['NO_EXPEDIENTE'];
      $nombre_del_expediente = $rid->fields['NOMBRE_DEL_EXPEDIENTE'];
      $asunto = $rid->fields['ASUNTO'];
      $estado_del_expediente = (intval($rid->fields["ESTADO_DEL_EXPEDIENTE"]) == 0) ? "CERRADO" : "ABIERTO";
      $inicial = $rid->fields['INICIAL'];
      $final = $rid->fields['FINAL'];
      $fecha_de_cierre_administrativo = $rid->fields['FECHA_DE_CIERRE_ADMINISTRATIVO'];
      $desde = $rid->fields['DESDE'];
      $hasta = $rid->fields['HASTA'];
      $tomo = $rid->fields['TOMO'];
      $total_tomos_expediente = $rid->fields['TOTAL_TOMOS_EXPEDIENTE'];
      $carpeta = $rid->fields['CARPETA'];
      $caja = $rid->fields['CAJA'];
      $otro = $rid->fields['OTRO'];
      $consecutivo = $rid->fields['CONSECUTIVO'];
      $papel = (bindec($rid->fields['PAPEL']) != 0) ? "X" : "";
      $gran_formato = (bindec($rid->fields['GRAN_FORMATO']) != 0) ? "X" : "";
      $cd = (bindec($rid->fields['CD']) != 0) ? "X" : "";
      $usb = (bindec($rid->fields['USB']) != 0) ? "X" : "";
      $diskete = (bindec($rid->fields['DISKETE']) != 0) ? "X" : "";
      $dd = (bindec($rid->fields['DD']) != 0) ? "X" : "";
      $cassette = (bindec($rid->fields['CASSETTE']) != 0) ? "X" : "";
      $otro2 = (bindec($rid->fields['OTRO2']) != 0) ? "X" : "";
      $ruta_electronica_o_enlace = $rid->fields['RUTA_ELECTRONICA_O_ENLACE'];
      $mensaje = "";
        if (intval($rid->fields["FRECUENCIA_DE_CONSULTA"]) == 1){
            $mensaje = "ALTA";
        }
        elseif(intval($rid->fields["FRECUENCIA_DE_CONSULTA"]) == 2){
            $mensaje = "MEDIA";
        }
        else{
            $mensaje = "BAJA";
        }
      $observaciones = $rid->fields['OBSERVACIONES'];
      $edificio = $rid->fields['EDIFICIO'];
      $toponimia = $rid->fields['TOPONIMIA'];
      $caja_consecutivo = $rid->fields['CAJA_CONSECUTIVO'];
      $tamanio_caja = $rid->fields['TAMANIO_CAJA'];
      $correlativo_caja_periodo = $rid->fields['CORRELATIVO_CAJA_PERIODO'];
      $cajas_por_periodo = $rid->fields['CAJAS_POR_PERIODO'];
      $fecha_de_eliminacion = $rid->fields['FECHA_DE_ELIMINACION'];
      $no_acta_eliminacion = $rid->fields['NO_ACTA_ELIMINACION'];
      $conservacion_total = $rid->fields['CONSERVACION_TOTAL'];
      $caja2 = $rid->fields['CAJA2'];
      $carpeta2 = $rid->fields['CARPETA2'];
      $otro3 = $rid->fields['OTRO3'];
      $estado_fisico_deterioro = $rid->fields['ESTADO_FISICO_DETERIORO'];
  // -- nuevos campos -- //
      $estado_prestamo = $rid->fields['ESTADO_PRESTAMO'];
      $responsable = $rid->fields['RESPONSABLE'];
      $dependencia_responsable = $rid->fields['DEPENDENCIA_RESPONSABLE'];
      $prestado_a = $rid->fields['PRESTADO_A'];
      $fecha_del_prestamo = $rid->fields['FECHA_PRESTAMO'];
      $transferido_archivo_historico = $rid->fields['TRANSFERIDO_ARCHIVO_HISTORICO'];
      $aplicacion_tabla = $rid->fields['APLICACION_TABLA'];
  // -- fin campos -- //
      $identificador="-M";
      $barcode=$no_expediente;

      $dirImgBarras= "https://barcode.tec-it.com/barcode.ashx?data=$barcode&code=Code39&multiplebarcodes=false&translate-esc=false&unit=Fit&dpi=96&imagetype=Gif&rotation=0&color=%23000000&bgcolor=%23ffffff&codepage=Default&qunit=Mm&quiet=0";

      $base_64 = base64_encode($dirImgBarras);
      
      $htmlTable.='<tr>
      <td style="text-align:center;">'.$no_orden.'</td>
      <td style="text-align:center;">'.$version_trd_tvd.'</td>
      <td style="text-align:center;">'.$cod_oficina.'</td>
      <td style="text-align:center;">'.$cod_serie.'</td>
      <td style="text-align:center;">'.$cod_subserie.'</td>
      <td style="text-align:center;"><img src="'.$dirImgBarras.'" /></td>
      <td style="text-align:center;">'.$nombre_del_expediente.'</td>
      <td style="text-align:center;">'.$asunto.'</td>
      <td style="text-align:center;">'.$estado_del_expediente.'</td>
      <td style="text-align:center;">'.$inicial.'</td>
      <td style="text-align:center;">'.$final.'</td>
      <td style="text-align:center;">'.$fecha_de_cierre_administrativo.'</td>
      <td style="text-align:center;">'.$desde.'</td>
      <td style="text-align:center;">'.$hasta.'</td>
      <td style="text-align:center;">'.$tomo.'</td>
      <td style="text-align:center;">'.$total_tomos_expediente.'</td>
      <td style="text-align:center;">'.$carpeta.'</td>
      <td style="text-align:center;">'.$caja.'</td>
      <td style="text-align:center;">'.$otro.'</td>
      <td style="text-align:center;">'.$consecutivo.'</td>
      <td style="text-align:center;">'.$papel.'</td>
      <td style="text-align:center;">'.$gran_formato.'</td>
      <td style="text-align:center;">'.$cd.'</td>
      <td style="text-align:center;">'.$usb.'</td>
      <td style="text-align:center;">'.$diskete.'</td>
      <td style="text-align:center;">'.$dd.'</td>
      <td style="text-align:center;">'.$cassette.'</td>
      <td style="text-align:center;">'.$otro2.'</td>
      <td style="text-align:center;">'.$ruta_electronica_o_enlace.'</td>
      <td style="text-align:center;">'.$mensaje.'</td>
      <td style="text-align:center;">'.$observaciones.'</td>
      <td style="text-align:center;">'.$edificio.'</td>
      <td style="text-align:center;">'.$toponimia.'</td>
      <td style="text-align:center;">'.$caja_consecutivo.'</td>
      <td style="text-align:center;">'.$tamanio_caja.'</td>
      <td style="text-align:center;">'.$correlativo_caja_periodo.'</td>
      <td style="text-align:center;">'.$cajas_por_periodo.'</td>
      <td style="text-align:center;">'.$fecha_de_eliminacion.'</td>
      <td style="text-align:center;">'.$no_acta_eliminacion.'</td>
      <td style="text-align:center;">'.$conservacion_total.'</td>
      <td style="text-align:center;">'.$caja2.'</td>
      <td style="text-align:center;">'.$carpeta2.'</td>
      <td style="text-align:center;">'.$otro3.'</td>
      <td style="text-align:center;">'.$estado_fisico_deterioro.'</td>
      <td style="text-align:center;">'.$estado_prestamo.'</td>
      <td style="text-align:center;">'.$dependencia_responsable.'</td>
      <td style="text-align:center;">'.$responsable.'</td>
      <td style="text-align:center;">'.$prestado_a.'</td>
      <td style="text-align:center;">'.$fecha_del_prestamo.'</td>
      <td style="text-align:center;">'.$transferido_archivo_historico.'</td>
      <td style="text-align:center;">'.$aplicacion_tabla.'</td>
      </tr>';

      
      $rid->MoveNext();
  }



  $htmlTable.= '</tbody></table>';

  

  define("DOMPDF_UNICODE_ENABLED", true);

  // echo $htmlTable;
  // 
  $options = new Options();
  $options->set('isRemoteEnabled', true);

//instantiate and use the dompdf class
  $dompdf = new Dompdf($options);
  $dompdf->loadHtml($htmlTable);
  $dompdf->set_option('isRemoteEnabled', true);
  $customPaper = array(0,0,2400,800);
// (Optional) Setup the paper size and orientation
  $dompdf->setPaper($customPaper);

// Render the HTML as PDF
  $dompdf->render();

// Output the generated PDF to Browser
  $dompdf->stream();


}

else if($type_file == 'xml'){

    $dom   = new DOMDocument( '1.0', 'utf-8' );
    $dom   ->formatOutput = True;
    $nombreFondoReplace = str_replace(' ', '', $nombreFondo);
    $root  = $dom->createElement( $nombreFondoReplace );
    $dom   ->appendChild( $root );
    $node = $dom->createElement( 'FUID' );

    while(!$rid->EOF and $rid)
    { 




        $no_orden = $rid->fields['NO_ORDEN']; 
        $child1 = $dom->createElement("NO_ORDEN");
        $child1 ->appendChild( $dom->createCDATASection($no_orden) );
        $node  ->appendChild( $child1 );
        $version_trd_tvd = $rid->fields['VERSION_TRD_TVD']; 
        $child2 = $dom->createElement("VERSION_TRD_TVD");
        $child2 ->appendChild( $dom->createCDATASection( $version_trd_tvd) );
        $node  ->appendChild( $child2 );
        $cod_oficina = $rid->fields['COD_OFICINA']; 
        $child3 = $dom->createElement('COD_OFICINA');
        $child3 ->appendChild( $dom->createCDATASection( $cod_oficina) );
        $node  ->appendChild( $child3 );
        $cod_serie = $rid->fields['COD_SERIE']; 
        $child4 = $dom->createElement('COD_SERIE');
        $child4 ->appendChild( $dom->createCDATASection( $cod_serie) );
        $node  ->appendChild( $child4 );
        $cod_subserie = $rid->fields['COD_SUBSERIE']; 
        $child5 = $dom->createElement('COD_SUBSERIE');
        $child5 ->appendChild( $dom->createCDATASection( $cod_subserie) );
        $node  ->appendChild( $child5 );
        $no_expediente = $rid->fields['NO_EXPEDIENTE']; 
        $child = $dom->createElement('NO_EXPEDIENTE');
        $child ->appendChild( $dom->createCDATASection( $no_expediente) );
        $node  ->appendChild( $child );
        $nombre_del_expediente = $rid->fields['NOMBRE_DEL_EXPEDIENTE']; 
        $child = $dom->createElement( 'NOMBRE_DEL_EXPEDIENTE' );
        $child ->appendChild( $dom->createCDATASection( $nombre_del_expediente) );
        $node  ->appendChild( $child );
        $asunto = $rid->fields['ASUNTO']; 
        $child = $dom->createElement( 'ASUNTO' );
        $child ->appendChild( $dom->createCDATASection( $asunto) );
        $node  ->appendChild( $child );
        $estado_del_expediente = (intval($rid->fields["ESTADO_DEL_EXPEDIENTE"]) == 0) ? "CERRADO" : "ABIERTO"; 
        $child = $dom->createElement( 'ESTADO_DEL_EXPEDIENTE' );
        $child ->appendChild( $dom->createCDATASection( $estado_del_expediente) );
        $node  ->appendChild( $child );
        $inicial = $rid->fields['INICIAL']; 
        $child = $dom->createElement( 'INICIAL' );
        $child ->appendChild( $dom->createCDATASection( $inicial) );
        $node  ->appendChild( $child );
        $final = $rid->fields['FINAL']; 
        $child = $dom->createElement( 'FINAL' );
        $child ->appendChild( $dom->createCDATASection( $final) );
        $node  ->appendChild( $child );
        $fecha_de_cierre_administrativo = $rid->fields['FECHA_DE_CIERRE_ADMINISTRATIVO']; 
        $child = $dom->createElement( 'FECHA_DE_CIERRE_ADMINISTRATIVO' );
        $child ->appendChild( $dom->createCDATASection( $fecha_de_cierre_administrativo) );
        $node  ->appendChild( $child );
        $desde = $rid->fields['DESDE']; 
        $child = $dom->createElement( 'DESDE' );
        $child ->appendChild( $dom->createCDATASection( $desde) );
        $node  ->appendChild( $child );
        $hasta = $rid->fields['HASTA']; 
        $child = $dom->createElement( 'HASTA' );
        $child ->appendChild( $dom->createCDATASection( $hasta) );
        $node  ->appendChild( $child );
        $tomo = $rid->fields['TOMO']; 
        $child = $dom->createElement( 'TOMO' );
        $child ->appendChild( $dom->createCDATASection( $tomo) );
        $node  ->appendChild( $child );
        $total_tomos_expediente = $rid->fields['TOTAL_TOMOS_EXPEDIENTE']; 
        $child = $dom->createElement( 'TOTAL_TOMOS_EXPEDIENTE' );
        $child ->appendChild( $dom->createCDATASection( $total_tomos_expediente) );
        $node  ->appendChild( $child );
        $carpeta = $rid->fields['CARPETA']; 
        $child = $dom->createElement( 'CARPETA' );
        $child ->appendChild( $dom->createCDATASection( $carpeta) );
        $node  ->appendChild( $child );
        $caja = $rid->fields['CAJA']; 
        $child = $dom->createElement( 'CAJA' );
        $child ->appendChild( $dom->createCDATASection( $caja) );
        $node  ->appendChild( $child );
        $otro = $rid->fields['OTRO']; 
        $child = $dom->createElement( 'OTRO' );
        $child ->appendChild( $dom->createCDATASection( $otro) );
        $node  ->appendChild( $child );
        $consecutivo = $rid->fields['CONSECUTIVO']; 
        $child = $dom->createElement( 'CONSECUTIVO' );
        $child ->appendChild( $dom->createCDATASection( $consecutivo) );
        $node  ->appendChild( $child );
        $papel = (bindec($rid->fields['PAPEL']) != 0) ? "X" : "";
        $child = $dom->createElement( 'PAPEL' );
        $child ->appendChild( $dom->createCDATASection( $papel) );
        $node  ->appendChild( $child );
        $gran_formato = (bindec($rid->fields['GRAN_FORMATO']) != 0) ? "X" : ""; 
        $child = $dom->createElement( 'GRAN_FORMATO' );
        $child ->appendChild( $dom->createCDATASection( $gran_formato) );
        $node  ->appendChild( $child );
        $cd = (bindec($rid->fields['CD']) != 0) ? "X" : "";
        $child = $dom->createElement( 'CD' );
        $child ->appendChild( $dom->createCDATASection( $cd) );
        $node  ->appendChild( $child );
        $usb = (bindec($rid->fields['USB']) != 0) ? "X" : "";        
        $child = $dom->createElement( 'USB' );
        $child ->appendChild( $dom->createCDATASection( $usb) );
        $node  ->appendChild( $child );
        $diskete = (bindec($rid->fields['DISKETE']) != 0) ? "X" : "";  
        $child = $dom->createElement( 'DISKETE' );
        $child ->appendChild( $dom->createCDATASection( $diskete) );
        $node  ->appendChild( $child );        
        $dd = (bindec($rid->fields['DD']) != 0) ? "X" : "";
        $child = $dom->createElement( 'DD' );
        $child ->appendChild( $dom->createCDATASection( $dd) );
        $node  ->appendChild( $child );        
        $cassette = (bindec($rid->fields['CASSETTE']) != 0) ? "X" : "";        
        $child = $dom->createElement( 'CASSETTE' );
        $child ->appendChild( $dom->createCDATASection( $cassette) );
        $node  ->appendChild( $child );
        $otro2 = (bindec($rid->fields['OTRO2']) != 0) ? "X" : "";  
        $child = $dom->createElement( 'OTRO' );
        $child ->appendChild( $dom->createCDATASection( $otro2) );
        $node  ->appendChild( $child );
        $ruta_electronica_o_enlace = $rid->fields['RUTA_ELECTRONICA_O_ENLACE']; 
        $child = $dom->createElement( 'RUTA_ELECTRONICA_O_ENLACE' );
        $child ->appendChild( $dom->createCDATASection( $ruta_electronica_o_enlace) );
        $node  ->appendChild( $child );
        $mensaje = "";
        if (intval($rid->fields["FRECUENCIA_DE_CONSULTA"]) == 1){
            $mensaje = "ALTA";
        }
        elseif(intval($rid->fields["FRECUENCIA_DE_CONSULTA"]) == 2){
            $mensaje = "MEDIA";
        }
        else{
            $mensaje = "BAJA";
        }
        $child = $dom->createElement( 'FRECUENCIA_DE_CONSULTA' );
        $child ->appendChild( $dom->createCDATASection( $mensaje) );
        $node  ->appendChild( $child );
        $observaciones = $rid->fields['OBSERVACIONES']; 
        $child = $dom->createElement( 'OBSERVACIONES' );
        $child ->appendChild( $dom->createCDATASection( $observaciones) );
        $node  ->appendChild( $child );
        $edificio = $rid->fields['EDIFICIO']; 
        $child = $dom->createElement( 'EDIFICIO' );
        $child ->appendChild( $dom->createCDATASection( $edificio) );
        $node  ->appendChild( $child );
        $toponimia = $rid->fields['TOPONIMIA']; 
        $child = $dom->createElement( 'TOPONIMIA' );
        $child ->appendChild( $dom->createCDATASection( $TOPONIMIA) );
        $node  ->appendChild( $child );
        $caja_consecutivo = $rid->fields['CAJA_CONSECUTIVO']; 
        $child = $dom->createElement( 'CAJA_CONSECUTIVO' );
        $child ->appendChild( $dom->createCDATASection( $caja_consecutivo) );
        $node  ->appendChild( $child );
        $tamanio_caja = $rid->fields['TAMANIO_CAJA']; 
        $child = $dom->createElement( 'TAMANIO_CAJA' );
        $child ->appendChild( $dom->createCDATASection( $tamanio_caja) );
        $node  ->appendChild( $child );
        $correlativo_caja_periodo = $rid->fields['CORRELATIVO_CAJA_PERIODO']; 
        $child = $dom->createElement( 'CORRELATIVO_CAJA_PERIODO' );
        $child ->appendChild( $dom->createCDATASection( $correlativo_caja_periodo) );
        $node  ->appendChild( $child );
        $cajas_por_periodo = $rid->fields['CAJAS_POR_PERIODO']; 
        $child = $dom->createElement( 'CAJAS_POR_PERIODO' );
        $child ->appendChild( $dom->createCDATASection( $cajas_por_periodo) );
        $node  ->appendChild( $child );
        $fecha_de_eliminacion = $rid->fields['FECHA_DE_ELIMINACION']; 
        $child = $dom->createElement( 'FECHA_DE_ELIMINACION' );
        $child ->appendChild( $dom->createCDATASection( $fecha_de_eliminacion) );
        $node  ->appendChild( $child );
        $no_acta_eliminacion = $rid->fields['NO_ACTA_ELIMINACION']; 
        $child = $dom->createElement( 'NO_ACTA_ELIMINACION' );
        $child ->appendChild( $dom->createCDATASection( $no_acta_eliminacion) );
        $node  ->appendChild( $child );
        $conservacion_total = $rid->fields['CONSERVACION_TOTAL']; 
        $child = $dom->createElement( 'CONSERVACION_TOTAL' );
        $child ->appendChild( $dom->createCDATASection( $conservacion_total) );
        $node  ->appendChild( $child );
        $caja2 = $rid->fields['CAJA2']; 
        $child = $dom->createElement( 'CAJA' );
        $child ->appendChild( $dom->createCDATASection( $caja2) );
        $node  ->appendChild( $child );
        $carpeta2 = $rid->fields['CARPETA2']; 
        $child = $dom->createElement( 'CARPETA' );
        $child ->appendChild( $dom->createCDATASection( $carpeta2) );
        $node  ->appendChild( $child );
        $otro3 = $rid->fields['OTRO3']; 
        $child = $dom->createElement( 'OTRO' );
        $child ->appendChild( $dom->createCDATASection( $otro3) );
        $node  ->appendChild( $child );
        $estado_fisico_deterioro = $rid->fields['ESTADO_FISICO_DETERIORO']; 
        $child = $dom->createElement( 'ESTADO_FISICO_DETERIORO' );
        $child ->appendChild( $dom->createCDATASection( $estado_fisico_deterioro) );
        $node  ->appendChild( $child );
  // -- nuevos campos -- // 
        $estado_prestamo = $rid->fields['ESTADO_PRESTAMO']; 
        $child = $dom->createElement( 'ESTADO_PRESTAMO' );
        $child ->appendChild( $dom->createCDATASection( $estado_prestamo) );
        $node  ->appendChild( $child );
        $responsable = $rid->fields['RESPONSABLE']; 
        $child = $dom->createElement( 'RESPONSABLE' );
        $child ->appendChild( $dom->createCDATASection( $responsable) );
        $node  ->appendChild( $child );
        $dependencia_responsable = $rid->fields['DEPENDENCIA_RESPONSABLE']; 
        $child = $dom->createElement( 'DEPENDENCIA_RESPONSABLE' );
        $child ->appendChild( $dom->createCDATASection( $dependencia_responsable) );
        $node  ->appendChild( $child );
        $prestado_a = $rid->fields['PRESTADO_A']; 
        $child = $dom->createElement( 'PRESTADO_A' );
        $child ->appendChild( $dom->createCDATASection( $prestado_a) );
        $node  ->appendChild( $child );
        $fecha_del_prestamo = $rid->fields['FECHA_PRESTAMO']; 
        $child = $dom->createElement( 'FECHA_PRESTAMO' );
        $child ->appendChild( $dom->createCDATASection( $fecha_del_prestamo) );
        $node  ->appendChild( $child );
        $transferido_archivo_historico = $rid->fields['TRANSFERIDO_ARCHIVO_HISTORICO']; 
        $child = $dom->createElement( 'TRANSFERIDO_ARCHIVO_HISTORICO' );
        $child ->appendChild( $dom->createCDATASection( $transferido_archivo_historico) );
        $node  ->appendChild( $child );
        $aplicacion_tabla = $rid->fields['APLICACION_TABLA']; 
        $child = $dom->createElement( 'APLICACION_TABLA' );
        $child ->appendChild( $dom->createCDATASection( $aplicacion_tabla) );
        $node  ->appendChild( $child );
  // -- fin campos -- //



        $root->appendChild( $node );
        $rid->MoveNext();
  }

    // $dom->save( '/Your/File/Path.xml' );

    $name = strftime('fuid_%m_%d_%Y.xml');
    header('Content-Disposition: attachment;filename=' . $name);
    header('Content-Type: text/xml');

    echo $dom->saveXML();
}
