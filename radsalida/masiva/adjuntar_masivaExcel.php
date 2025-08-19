<?php
//ini_set("display_errors",7);
//error_reporting('E_ALL');
session_start();
if (!isset($_SESSION['dependencia'])) {
    header("Location: $ruta_raiz/cerrar_session.php");
}


set_time_limit(0);


foreach ($_GET as $key => $val) {
    ${$key} = $val;
}
foreach ($_POST as $key => $val) {
    ${$key} = $val;
}

$usua_doc    = $_SESSION["usua_doc"];
$codusuario  = $_SESSION["codusuario"];

$ruta_raiz = "../..";

include_once "$ruta_raiz/include/db/ConnectionHandler.php";
require_once("$ruta_raiz/class_control/CombinaError.php");
include_once "$ruta_raiz/config.php";
include_once "$ruta_raiz/include/tx/Envio.php";
include_once "$ruta_raiz/class_control/TareasSegundoPlano.php";

$db = new ConnectionHandler($ruta_raiz);
//$db->conn->debug = TRUE;

$hora  = date("H") . "_" . date("i") . "_" . date("s");
// var que almacena el dia de la fecha
$ddate = date('d');
// var que almacena el mes de la fecha
$mdate = date('m');
// var que almacena el ano de la fecha
$adate = date('Y');
// var que almacena  la fecha formateada
$fecha  = $adate . "_" . $mdate . "_" . $ddate;
$identificadorMasiva = $usua_doc . "_" . $fecha . "_" . $hora;
$arcCsv = $identificadorMasiva . ".csv";
$arcLog = $identificadorMasiva . ".log";
$idsession = $identificadorMasiva;
//var que almacena el path hacia el PDF final
$arcPDF = "$ruta_raiz/bodega/masiva/" . "tmp_" . $identificadorMasiva . ".pdf";

$phpsession  = session_name() . "=" . session_id();

$dependencia = $_SESSION['dependencia'];

//var que almacena los parametros de sesion
$params = $phpsession . "&dependencia=$dependencia&
    codiTRD=$codiTRD&depe_codi_territorial=$depe_codi_territorial&
    usua_nomb=$usua_nomb&tipo=$tipo&depe_nomb=$depe_nomb&
    usua_doc=$usua_doc&codusuario=$codusuario";

//Función que calcula el tiempo transcurrido
function microtime_float()
{
    list($usec, $sec) = explode(" ", microtime());
    return ((float)$usec + (float)$sec);
}

?>

<html>
    <head>
    <!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>

    <script>
        function abrirArchivoaux(url){
            nombreventana='Documento';
            window.open(url, nombreventana,  'status, width=900,height=500,screenX=100,screenY=75,left=50,top=75');
            return;
        }
var i =0;
function move(progress) {
  if (i == 0) {
    i = 1;
    var elem = document.getElementById("myBar");
    var width = parseInt(elem.innerHTML);
    var id = setInterval(frame, 100);
    function frame() {
      if (width >= progress) {
        clearInterval(id);
        i = 0;
      } else {
        width++;
        elem.style.width = width + "%";
        elem.innerHTML = width + "%";
      }
    }
  }
} 
    </script>
    <style>
      #myProgress {
      width: 50%;
      background-color: #ddd;
      }

      #myBar {
        width: 5%;
        height: 30px;
        background-color: #4CAF50;
        float: left;
      }
    </style>
    </head>

<body>
    <div id="content" style="opacity: 1;">
        <div class="row" >
            <!-- NEW WIDGET START -->
            <article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <!-- Widget ID (each widget will need unique ID)-->
                <div class="jarviswidget jarviswidget-color-darken" id="wid-id-0" data-widget-editbutton="false">
                    <header> </header>
                    <div>
                        <form action="adjuntar_defintExcel.php?<?=$params?>" method="post" enctype="multipart/form-data" name="formDefinitivo">
                            <input type=hidden name=pNodo value='<?=$pNodo?>'>
                            <input type=hidden name=codProceso value='<?=$codProceso?>'>
                            <input type=hidden name=tipoRad value='<?=$tipoRad?>'>
                            <?php

                            $time_start = microtime_float();

                            $archivoPlantilla = $_FILES['archivoPlantilla']["tmp_name"];

                            if ($_FILES['archivoPlantilla']['size'] > 3073741824) {
                                echo "El tama&ntilde;o de los archivos no es correcto.
                                    <br><br>
                                     <table>
                                       <tr>
                                       <td>
                                         se permiten archivos de 100 Kb m&aacute;ximo.
                                       </td>
                                       </tr>
                                     </table>";
                            } else {
                                if (!copy($archivoPlantilla, "../../bodega/masiva/" . $arcCsv)) {
                                        echo "error al copiar los archivos";
                                } else {
                                    echo "<center><span class=etextomenu align=left>";
                                    echo "<div class=\"widget-body no-padding\">
                                          <table id=\"dt_basic\" class=\"table table-striped table-bordered table-hover dataTable no-footer smart-form\" width=\"100%\">
                                          <TR ALIGN=LEFT><TD width=20% class='titulos2' >DEPENDENCIA :</td><td class='listado2'> " . $_SESSION['depe_nomb'] . "</TD>	<TR ALIGN=LEFT><TD class='titulos2' >USUARIO RESPONSABLE :</td><td class='listado2'>" . $_SESSION['usua_nomb'] . "</TD> <TR ALIGN=LEFT><TD class='titulos2' >FECHA :</td><td class='listado2'>" . date("d-m-Y - h:mi:s") . "</TD></TR></TABLE>
                                          </div>
                                          </div>
                                          </article>";
                                    echo "<article class=\"col-xs-12 col-sm-12 col-md-12 col-lg-12\">
                                          <!-- Widget ID (each widget will need unique ID)-->
                                          <div class=\"jarviswidget jarviswidget-color-darken\" id=\"wid-id-0\" data-widget-editbutton=\"false\">
                                          <header> </header>
                                          <div>
                                          <div class=\"widget-body no-padding\">";
                                    require "$ruta_raiz/jhrtf/jhrtfExcel.php";
                                    $ano = date("Y") ;
                                    $ruta_raiz = "../..";
                                    $definitivo = "si";
                                    // Se crea el objeto de masiva
                                    //$db->conn->debug = TRUE;
                                    $Envio = new Envio($db);
                                    $masiva = new jhrtf($arcCsv, $ruta_raiz, $arcPDF, $db);
                                    if ($Envio->getRestriccionEnvioTRad($tipoRad)) {
                                        $masiva->validarExpediente = true;
                                    }
                                    $masiva->cargar_csv();
                                    $masiva->validarArchs();
                                    if ($masiva->hayError()) {
                                            $masiva->mostrarError();
                                    } else {
                                        $seconPlano = new TareasSegundoPlano($db);
                                        $masiva->setTipoDocto($tipo);
                                        $usua_nomb = $_SESSION['usua_nomb'];
                                        $depe_codi_territorial = $_SESSION["depe_codi_territorial"];
                                        $metadatos = json_encode(array("csv" => $arcCsv,
                                                                    "pdf" => $arcPDF,
                                                                    "tipo" => $tipo,
                                                                    "usua" => $usua_nomb,
                                                                    "depe_t" => $depe_codi_territorial,
                                                                    "depe_u" => $dependencia,
                                                                    "codusuario" => $codusuario,
                                                                    "usua_doc" => $usua_doc,
                                                                    "usua_nomb" => $usua_nomb,
                                                                    "codiTRD" => $codiTRD,
                                                                    "tpDepeRadU" => $_SESSION["tpDepeRad"],
                                                                    "tipoRad" => $tipoRad));
                                        $seconPlano->run("php ./masivaBackground.php $idsession", $idsession, $metadatos, "$ruta_raiz/bodega/masiva/$arcLog");
                                        $seconPlano->updateProcess();
//  $masiva->combinar_csv($dependencia,$codusuario,$usua_doc,$usua_nomb,$depe_codi_territorial,$codiTRD,$tipoRad);
					echo " <center>
						<div id='myProgress' class='progress'>
                                                  <div id='myBar' class='progress-bar progress-bar-striped active'  >5%</div>
                                               </div>
                                               <br>
                                               <span  class=info>
					       <br>Se completo la validacion, el proceso se esta realizando en segundo plano con el identificador $idsession.<br>
                                               </span>
                                               <span class='info'>
                                               <br>
                                               <a class='vinculos' href='./cuerpo_masiva_recuperar_listado.php'> Listado de Masivas</a>
                                               </span>
                                               <center>";
                                    }
                                }
                            }



                            ?>
			    <script>
                            function updateProgress(){
                               var session='<?=$idsession?>';
                               $.ajax({
                                  url: "ajax_progress_masiva.php",
                                  type: "get", //send it through get method
                                  data: { 
                                    session: session, 
                                  },
                                 success: function(response) {
                                     move(response.progress);    //Do Something
                                 },
	                         error: function(xhr) {
                                     console.log(xhr); //Do Something to handle error
                                 }
                               });
			    }
                            setInterval(updateProgress,3000);
                            </script>
                                            <input name='archivo'      type='hidden' value='<?=$archivoFinal?>'>
                                            <input name='arcPDF'       type='hidden' value='<?=$arcPDF ?>'>
                                            <input name='tipoRad'      type='hidden' value='<?=$tipoRad?>'>
                                            <input name='pNodo'        type='hidden' value='<?=$pNodo?>'>
                                            <input name='params'       type='hidden' value="<?=$params?>">
                                            <input name='archInsumo'   type='hidden' value="<?=$archInsumo?>">
                                            <input name='extension'    type='hidden' value="<?=$extension?>">
                                            <input name='arcPlantilla' type='hidden' value='<?=$arcPlantilla?>'>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </artible>

                </form>
      </div>
    </body>
</html>
