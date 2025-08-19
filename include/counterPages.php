<?php

// Funcion que cuenta el numero de folios(paginas) que tiene un documento de tipo .pdf o .docx
// Como entrada la funcion recibe el path donde se encuentra el documento a ser contado
// Como salida la funcion retorna el numero de folios, 
// Si el archivo no es un .pdf o .docx la funcion retorna un 1 


//funcion que cuenta el numero de folios en un .docx
function get_num_pages_docx($filename)
{
    $zip = new ZipArchive();

    if($zip->open($filename) === true)
    {  
        if(($index = $zip->locateName('docProps/app.xml')) !== false)
        {
            $data = $zip->getFromIndex($index);
            $zip->close();

            $xml = new SimpleXMLElement($data);
            return $xml->Pages;
        }
        else{
            $pathFileDOCX = $filename;
            $name = pathinfo($filename, PATHINFO_FILENAME);
            $pathDocumentConvertedPDF = pathinfo($filename, PATHINFO_DIRNAME);
            $execommand = "libreoffice --headless --convert-to pdf $pathFileDOCX --outdir  $pathDocumentConvertedPDF -env:UserInstallation=file:///tmp/LibreOffice_Conversion_${USER} ";
            $retorno = shell_exec($execommand);
            $num =  get_num_pages_pdf($pathDocumentConvertedPDF."/".$name.".pdf");
            shell_exec("rm $pathDocumentConvertedPDF"."/".$name.".pdf");
            return $num;
        }
        $zip->close();
    }

    return false;
}

//funcion que cuenta el numero de folios en un .pdf
function get_num_pages_pdf($filename) 
{

    exec("pdfinfo $filename | grep -oP '(?<=Pages:)[ A-Za-z0-9]*'", $arreglo);
    $num=(int)$arreglo[0];
    if ($num == 0){
        $data = file_get_contents($filename);
        preg_match_all("/\/Page\W/", $data, $dummy);
        $num=count($dummy[0]);
    }
    return $num;
    
}

//funcion principal que cuenta el numero de folios de un archivo
//para esto internamente llama a las funciones get_num_pages_pdf y get_num_pages_docx
function get_num_folios($filename)
{
    if(file_exists($filename)){
        $file_extension = pathinfo($filename, PATHINFO_EXTENSION);
        if($file_extension == "pdf" or $file_extension == "pdf/a"){
            return get_num_pages_pdf($filename);
        }
        elseif($file_extension == "docx" or $file_extension == "doc") {
            return get_num_pages_docx($filename);
        }
        else{
            return "1";
        }
    }
    else{
        return "0";
    }
}


?>
