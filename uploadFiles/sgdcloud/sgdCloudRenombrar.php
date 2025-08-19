<?php
session_start();
ini_set("display_errors", 0);
date_default_timezone_set('America/Bogota');
if (!$_SESSION['dependencia']) {
    header("Location: $ruta_raiz/cerrar_session.php");
}
$ruta_raiz = "../..";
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
//colocar permiso
$_SESSION['usua_scan'] = 1;
if (!$_SESSION['usua_scan'] == 1) {
    die('Notiene permiso de acceder');
}
      $mensajeInfor = "Procesando ... ";
?>
<div  class="alert alert-primary" id='indProcesando'><center><img  alt="Procesando" src="<?= $ruta_raiz; ?>/imagenes/loading.gif"><?php echo $mensajeInfor; ?></center></div>
<!DOCTYPE html >
<html lang="es">
    <head>
        <title>Scan OwnCloud SGD</title>
        <script language="JavaScript" src="common.js"></script>
        <?php  include_once "$ruta_raiz/htmlheader.inc.php";  ?>
        <link href="<?=$ruta_raiz?>/estilos/correlibre.bootstrap.min.css" rel="stylesheet">
      <script type="text/javascript">
      </script>
    </head>
  <body>
    <div id="content" style="height: 244px; width: 80%;">
        <table class="table table-bordered">
        <?php
        //Se determina la lista de los usuarios
        exec("ls  " . $ruta_owonclod, $dataUsuarios);
        $carpS = 'ENTRADA';

        for ($i = 0; $i < count($dataUsuarios); $i++) {
          //Se determina la lista de archivos
            exec("ls -lh --full-time " . $ruta_owonclod . "/" . $dataUsuarios[$i] . "/files/$carpS/ | awk '{ print $9,$5,$6,$7,$10,$11 }'", $data);
            if (count($data) > 0) {
                for ($j = 1; $j < count($data); $j++) {
                    $g = explode(' ', $data[$j]);
                    //var_dump($g);
                    $name = trim($g[0] . " " . $g[4] . " " . $g[5]);
                    $path = $name;
                    $file = basename($path);
                    $file = explode('.', $file);
                    $filename = $file[0];
                    $ext = $file[1];
                    $pathCO = $ruta_owonclod . $dataUsuarios[$i] . "/files/$carpS/" . $name;

                    //Solamente se ejecuta la funcion de renombrar para los archivos pdf
                    //Cuyo nombre cumpla con ciertos criterios
                    $lonRadicado = 14;
                    if ($ext == 'pdf' || $ext == 'PDF') {
                        if (substr($filename, 0, 2) == '20' && strlen($filename) == $lonRadicado) {
                          //Ya fue renombrado
                        } else {
                            $destino = "  /tmp/archCodigoB_" . $krd . ".jpg";
                            $destino = $ruta_owonclod  . $dataUsuarios[$i] . "/files/$carpS/archCodigoB_" . $krd . ".jpg";
                           //Solo convierte la primera pagina
                            $comando = "convert -density 400 -quality 100%  " . $pathCO . '[0]' . "  " . $destino;
                            exec($comando);
                            $comando = "zbarimg --raw " . $destino;
                            $nvoArchivo = exec($comando);
                           //echo "<hr> detecto:".$nvoArchivo;
                            $contadorArchivos = $contadorArchivos + 1;
                            if (strlen($nvoArchivo) == $lonRadicado) {
                                $contadorDetectados = $contadorDetectados + 1;
                                $pathCd = $ruta_owonclod  . $dataUsuarios[$i] . "/files/$carpS/" . $nvoArchivo . ".pdf";
                                rename("$pathCO", "$pathCd");
                            } else {
                                $comando = "convert -density 400 -quality 100% -rotate 90 " . $pathCO . '[0]' . "  " . $destino;
                                exec($comando);
                                $comando = "zbarimg --raw " . $destino;
                                $nvoArchivo = exec($comando);
                              //echo "<hr> detecto:".$nvoArchivo;
                                if (strlen($nvoArchivo) == $lonRadicado) {
                                    $pathCd = $ruta_owonclod  . $dataUsuarios[$i] . "/files/$carpS/" . $nvoArchivo . ".pdf";
                                    rename("$pathCO", "$pathCd");
                                }
                            }
                        }
                    }
                }
            }
        }
        ?>
<br>

<tr>
<td>
  <?php
    $resProc = "TOTAL ARCHIVOS PROCESADOS : " . $contadorArchivos;
    $resRen = "TOTAL ARCHIVOS RENOMBRADOS : " . $contadorDetectados;
    $resF = "--- FIN DEL PROCESO --- ";
    ?>
  <div class="alert alert-success"><?php echo $resProc; ?></div>
  <div class="alert alert-success"><?php echo $resRen; ?></div>
  <div class="alert alert-primary"><?php echo $resF; ?></div>
</td>
</tr>
</table>
</div>
</div>
<script>
  $('#indProcesando').hide();
</script>
</body>
</html>
