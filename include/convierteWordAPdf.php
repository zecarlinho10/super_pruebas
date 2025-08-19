<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<body>
<?php

                    // echo "convierte $nombrearchivo";
                    
                    $pathDocumentConvertedPDF = $dirBod ."/bodega/". $dano . "/" . $depCrea . "/docs/";
                    $pathFileDOCX = $pathDocumentConvertedPDF . $nombrearchivo;   
                    $execommand = "libreoffice --headless --convert-to pdf $pathFileDOCX --outdir  $pathDocumentConvertedPDF "; // -env:UserInstallation=file:///tmp/LibreOffice_Conversion_${USER} ";
		                

                    $retorno = shell_exec($execommand);
		    
                    $pathFilePDF = $pathDocumentConvertedPDF . str_replace(".docx", ".pdf", $nombrearchivo);
                    $archivopdfRad = $dirBod ."/bodega/". $dano . "/" . $depCrea . "/" . $rad_salida . ".pdf";
                    if (fopen($pathFilePDF, "r")) {
                      //  echo "Apertura Ok de pathFilePDF: $pathFilePDF<br>";
                    } else {
                      echo "<br>Apertura fallo de pathFilePDF: $pathFilePDF<br>";
                    }
                    $depcodigo = ltrim(substr($rad_salida, 4, $digitosDependencia),"0");
                    $pathFinal = "/" . substr($rad_salida, 0, 4) . "/" . $depcodigo . "/" . $rad_salida . ".pdf";			
                    $dirBod=rtrim($dirBod, "/");
                    $pathPDFFinalMoved = "$dirBod/bodega" . $pathFinal;
                    
                    
                      //   echo "Convierte<br>";
                      //   var_dump( getcwd());
                      //    echo "Convierte<br>";
                    if (rename($pathFilePDF, $pathPDFFinalMoved)) {

                      $error = false;
                      // echo "Movimiento OK a directorio $pathPDFFinalMoved<br>";
                    } else {
                      $error = true;
                      echo "<br>Fallo movimiento a directorio $pathPDFFinalMoved<br>";
                    }
                    /*
					$archOrigen = $archivopdfRad;
                    $gestor = fopen($archOrigen, "r") or die("no se pudo abrir el documento");
                    $pathFilePDF =  $archOrigen;
                    if (fopen($pathFilePDF, "r")) {
                        //echo "<br>Apertura Ok de pathFilePDF: $pathFilePDF";
                    } else {
                          echo "<br>Apertura fallo de pathFilePDF: $pathFilePDF";
                    }*/
                    $urlLocation_exploded = explode("/", "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]");
                    $hostTarget = "http://".$urlLocation_exploded[2]."/".$urlLocation_exploded[3];
                    $enlaceRad = "/bodega" . $pathFinal;
                    // echo "<p></p><tr><center><a href='$enlaceRad'>Click Aqu&iacute; Abrir Pdf Radicado $numradalfresco </a></center></tr>";
?>
</body>
</html>
