<?php

session_start();
$ruta_raiz = "..";
if (!$_SESSION['dependencia']) {
    header("Location: $ruta_raiz/cerrar_session.php");
}


require_once("$ruta_raiz/include/db/ConnectionHandler.php");
require_once("$ruta_raiz/include/tx/Metadatos.php");
require_once("$ruta_raiz/include/tx/conexionServicioExterno.php");
require_once("$ruta_raiz/config.php");

$db = new ConnectionHandler("$ruta_raiz");

$metadatos = new Metadatos($db);
$servicio = new ServicioExterno($db);
$id_encuesta = $_POST["id_encuesta"];
$radi_nume_radi = $_SESSION["RADI_NUME_RADI_FORM"];
$dependencia   = $_SESSION["dependencia"];
$codusuario    = $_SESSION["codusuario"];
if (isset($id_encuesta)) {
    $functionFinal = 'opener.regresar();';
    $etapaProceso = $metadatos->getEtapaProcesoByForm($id_encuesta);
    $servicioProceso = $metadatos->getServicioByForm($id_encuesta);
    $fields = $metadatos->getFields($etapaProceso["PROCESO"], $etapaProceso["ETAPA"]);
    if ($fields != false) {
        $jsonInsert = $metadatos->postToJson($_POST, $fields);
        if (!is_null($jsonInsert) && !is_null($radi_nume_radi)) {
	    if($servicioProceso['SERVICIO'] >0){
               $resultado = $servicio->getFacturacion($radi_nume_radi, $jsonInsert);
               $functionFinal = 'opener.anexoRapido(' . $radi_nume_radi . ');';
               if (isset($resultado['Resultado']) && $resultado['Resultado']) {
                   echo "Se realizo satisfactoriamente la comunicación con tributo<br>";
                   $respuesta = $metadatos->agregarMetadatos($etapaProceso["PROCESO"], $jsonInsert, $etapaProceso["ETAPA"], $radi_nume_radi, null, $dependencia, $codusuario);
                   if ($respuesta['return']) {
		      echo $respuesta['msg'];
                   }else{
                      echo $metadatos->modificarMetadatos($etapaProceso["PROCESO"], $jsonInsert, $etapaProceso["ETAPA"], $radi_nume_radi, null, $dependencia, $codusuario)['msg'];
		}
               } else {
              //   echo "La comunicación con tributo falló, por favor valide la información.<br/>";
                   echo $resultado['Mensaje'] . ' Codigo de respuesta:' . $resultado['CodigoRespuesta'];
		    if(!empty($resultado['Mensajes'])){
			foreach($resultado['Mensajes'] as $msn){
			   echo "<br> $msn";
			}
		    }
                   echo "<br/>comuníquese con el administrador.<br/>";
               }
	    }else{
              $respuesta = $metadatos->agregarMetadatos($etapaProceso["PROCESO"], $jsonInsert, $etapaProceso["ETAPA"], $radi_nume_radi, null, $dependencia, $codusuario);
              if ($respuesta['return']) {
		      echo $respuesta['msg'];
                }else{
                     echo $metadatos->modificarMetadatos($etapaProceso["PROCESO"], $jsonInsert, $etapaProceso["ETAPA"], $radi_nume_radi, null, $dependencia, $codusuario)['msg'];
		}
	      


	    }
            echo '<br/><input name="Cerrar" type="button" class="btn btn-default btn-xs" onClick="' . $functionFinal . ' window.close(); " value="Cerrar">';
        }
    }
}
