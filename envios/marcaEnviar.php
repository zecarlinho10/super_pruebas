<?php
session_start();
/**
 * Se añadio compatibilidad con variables globales en Off
 * Modificados Request graCIAS a Recomendacion de Hollman Ladino
 * @autor Jairo Losada 2009-05
 * @licencia GNU/GPL V 3
 */

foreach ($_GET as $key => $valor)
    ${$key} = $valor;
foreach ($_POST as $key => $valor)
    ${$key} = $valor;

$krd = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc = $_SESSION["usua_doc"];
$codusuario = $_SESSION["codusuario"];
$tip3Nombre = $_SESSION["tip3Nombre"];
$tip3desc = $_SESSION["tip3desc"];
$tip3img = $_SESSION["tip3img"];
$digDepe    = $_SESSION["digitosDependencia"];

$ruta_raiz = "..";

?>
<html>

<head>
    <title>Orfeo. Envio de Documentos</title>
    <?php include_once("$ruta_raiz/htmlheader.inc.php") ?>
</head>

<body>
<?
include "../config.php";
include_once "$ruta_raiz/class_control/firmaRadicado.php";
include_once "$ruta_raiz/include/db/ConnectionHandler.php";
require_once("$ruta_raiz/class_control/Radicado.php");
require_once("$ruta_raiz/class_control/CombinaError.php");
include_once($ruta_raiz."/include/tx/Historico.php");
$db = new ConnectionHandler("$ruta_raiz");
//$db->conn->debug=true;
$objFirma = new  FirmaRadicado($db);
$radObjeto = new Radicado($db);
$hist      = new Historico($db);
$servBodega = $servWebOrfeo . "/bodega";

$servBodega = str_replace("/", "|", $servBodega);

?>

<div class="col-sm-12">
<!-- widget grid -->
<h2></h2>
<section id="widget-grid">
<!-- row -->
<div class="row">
<!-- NEW WIDGET START -->
<article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
<!-- Widget ID (each widget will need unique ID)-->
<div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">

<header>
    <h2>
        Envio de documentos
    </h2>
</header>
<!-- widget div-->
<div>
<!-- widget content -->
<div class="widget-body no-padding">

<form name='forma' id="forma"
      action='marcaEnviar.php?<?= session_name() . "=" . session_id() . "&fecha_h=$fechah&dep_sel=$dep_sel&estado_sal=$estado_sal&estado_sal_max=$estado_sal_max&no_planilla=$no_planilla" ?>'
      method=post>

<table class="table table-bordered table-striped">
<tr class="titulos2">
    <td valign="center" align="center">Estado</td>
    <td valign="center" align="center">Radicado</td>
    <td valign="center" align="center">Radicado Padre</td>
    <td valign="center" align="center">Destinatario</td>
    <td valign="center" align="center">Direcci&oacute;n</td>
    <td valign="center" align="center">Pa&iacute;s</td>
    <td valign="center" align="center">Depto</td>
    <td valign="center" align="center">Municipio</td>
    <td valign="center" align="center">&nbsp;</td>
    <td valign="center" align="center">Asunto</td>
</tr>
<?
    if ($checkValue) {
    $num = count($checkValue);
    $i = 0;
    while ($i < $num) {
        $record_id = key($checkValue);
        $record_dir = explode("_",$record_id)[1];
        $record_id = explode("_",$record_id)[0];
        // echo $record_id. ">>>";
        $radicadosSel[$i] = $record_id;

        //$setFiltroSelect .= "'" . $record_id . "'";
        //if ($i <= ($num - 2)) {
        //    $setFiltroSelect .= ",";
	//}
	$setFiltroSelect .= "(b.radi_nume_radi = $record_id and dir.sgd_dir_tipo = $record_dir)";
	$setFiltroUpdate .= "(radi_nume_radi = $record_id and sgd_dir_tipo = $record_dir)";
	if ($i <= ($num - 2)) {
            $setFiltroSelect .= "or";
            $setFiltroUpdate .= "or";
	}
	next($checkValue);
        $i++;
    }
   // if ($radicadosSel)
   //     $whereFiltro = " and cast(b.radi_nume_radi as varchar(20) ) in($setFiltroSelect)";
} // FIN  if ($checkValue)

if ($setFiltroSelect)
    $filtroSelect = $setFiltroSelect;
if ($filtroSelect) { // En este proceso se utilizan las variabels $item, $textElements, $newText que son temporales para esta operacion.
    $filtroSelect = trim($filtroSelect);
    $textElements = explode(",", $filtroSelect);
    $newText = "";
    foreach ($textElements as $item) {
        $item = trim($item);
        if (strlen($item) != 0) {
            if (strlen($item) <= 6)
                $sec = str_pad($item, 6, "0", STR_PAD_left);
        }
    }
} // FIN if ($filtroSelect)

$carp_codi = substr($dep_radicado, 0, 2);
error_reporting(7);

$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;

include "$ruta_raiz/include/query/envios/queryMarcaEnviar.php";
//$db->conn->debug = true;
$rsMarcar = $db->query($isql);
//$no_registros = $rsMarcar->recordcount();
$verRegistros = "";
$verRegistros = $rsMarcar->fields["RADI_NUME_RADI"];
if (!$verRegistros) {
    $estado = "Error";
    $mensaje = "Verifique si ya esta marcado como impreso";
    foreach ($radicadosSel as $item) {
        $verrad_sal = trim($item);
        include "../envios/listaMarca.php";
    }
    echo "<script>alert('No se puede Marcar el Documento $verrad_sal Como Impreso. $mensaje  ')</script>";
} else {
    while (!$rsMarcar->EOF) {
        $mensaje = "";
        $dirEmail = $rsMarcar->fields["SGD_DIR_MAIL"];
        $verrad_sal = $rsMarcar->fields["RADI_NUME_SALIDA"];
        $verradicado = $rsMarcar->fields["RADI_NUME_RADI"];
        $ref_pdf = $rsMarcar->fields["ANEX_NOMB_ARCHIVO"];
        $asunto = $rsMarcar->fields["ANEX_DESC"];
        $sgd_dir_tipo = $rsMarcar->fields["SGD_DIR_TIPO"];
        $rem_destino = $rsMarcar->fields["SGD_DIR_TIPO"];
        $anex_radi_nume = $rsMarcar->fields["ANEX_RADI_NUME"];
        $dirRemDestino = $rsMarcar->fields["SGD_DIR_NOMREMDES"];
        $dirDireccion = $rsMarcar->fields["SGD_DIR_DIRECCION"];
        $dirDptoCodi = $rsMarcar->fields["DPTO_CODI"];
        $dirMuniCodi = $rsMarcar->fields["MUNI_CODI"];
        $dirMail = $rsMarcar->fields["SGD_DIR_MAIL"];
        $dirTelefono = $rsMarcar->fields["SGD_DIR_TELEFONO"];
        $dirIdPais = $rsMarcar->fields["ID_PAIS"];
        $dirIdCont = $rsMarcar->fields["ID_CONT"];

        $dep_radicado = substr($verrad_sal, 4, $digDepe);
        $ano_radicado = substr($verrad_sal, 0, 4);
        $carp_codi = substr($dep_radicado, 0, 2);
        $radi_path_sal = "/$ano_radicado/$dep_radicado/docs/$ref_pdf";

        if (substr($rem_destino, 0, 1) == "7")
            $anex_radi_nume = $verrad_sal;
        $nurad = $anex_radi_nume;
        $verrad = $anex_radi_nume;
        $verradicado = $anex_radi_nume;

        $ruta_raiz = "..";
        //include "../ver_datosrad.php";

        if ($radicadopadre)
            $radicado = $radicadopadre;
        if ($nurad)
            $radicado = $nurad;

        $pCodDep = $dirDptoCodi;
        $pCodMun = $dirMuniCodi;
        $nombre_us = $otro . "-" . substr($nombre . " " . $papel . " " . $sapel, 0, 29);
        $nombre_us = substr($dirRemDestino, 0 , 35);
        if (!$rem_destino) {$rem_destino = 1; $sgd_dir_tipo = 1;}
        echo "<input type=hidden name=$espcodi value='$espcodi'>";

        $ruta_raiz = "..";
        include "../jh_class/funciones_sgd.php";

        $a = new LOCALIZACION($pCodDep, $pCodMun, $db);
        $dpto_nombre_us = $a->departamento;
        $muni_nombre_us = $a->municipio;
        $direccion_us = $dirDireccion;
        $destino = $muni_nombre_us;
        $departamento = $dpto_nombre_us;
        $pais = $a->GET_NOMBRE_PAIS($dirIdPais, $db);
        $dir_codigo = $documento;
        /*
        * Modificado 27072005
        * Se modifica para que asuma el destinatario
        */



        if ($rem_destino == 1) {
            $email_us = $email_us1;
            $telefono_us = $telefono_us1;
            $nombre_us = trim($nombre_us1);
            if ($otro_us1)
                $nombre_us = $otro_us1 . " - " . $nombre_us;
            if ($tipo_emp_us1 == 0)
                $nombre_us .= " " . trim($prim_apel_us1) . " " . trim($seg_apel_us1);
            $destino = $muni_nombre_us1;
            $departamento = $dpto_nombre_us1;
            $direccion_us = $direccion_us1;
            $dir_codigo = $dir_codigo_us1;
            $dir_tipo = 1;
        }
        if ($rem_destino == 2) {
            $email_us = $email_us2;
            $telefono_us = $telefono_us2;
            $nombre_us = trim($nombre_us2);
            if ($otro_us2)
                $nombre_us = $otro_us2 . " - " . $nombre_us;
            if ($tipo_emp_us2 == 0)
                $nombre_us .= " " . trim($prim_apel_us2) . " " . trim($seg_apel_us2);
            $destino = $muni_nombre_us2;
            $departamento = $dpto_nombre_us2;
            $direccion_us = $direccion_us2;
            $dir_codigo = $dir_codigo_us2;
            $dir_tipo = 2;
        }
        if ($rem_destino == 3) {
            $email_us = $email_us3;
            $telefono_us = $telefono_us3;
            $destino = $muni_nomlistaMabre_us3;
            $departamento = $dpto_nombre_us3;
            $nombre_us = trim($nombre_us3);
            if ($tipo_emp_us3 == 0)
                $nombre_us .= " " . trim($prim_apel_us3) . " " . trim($seg_apel_us3);
            $dir_codigo = $dir_codigo_us3;
            $direccion_us = $direccion_us3;
            $dir_tipo = 3;
        }
        if (substr($rem_destino, 0, 1) == 7) {
            $email_us = $email_us7;
            $telefono_us = $telefono_us7;
            $destino = $muni_nombre_us7;
            $departamento = $dpto_nombre_us7;
            $nombre_us = trim($nombre_us7);
            if ($otro_us7)
                $nombre_us = $otro_us7 . " - " . $nombre_us;
            if ($tipo_emp_us7 == 0)
                $nombre_us .= " " . trim($prim_apel_us7) . " " . trim($seg_apel_us7);
            $dir_codigo = $dir_codigo_us7;
            $direccion_us = $direccion_us7;
            $dir_tipo = $rem_destino;
        }

        //$nombre_us = substr(trim($nombre_us), 0, 29);

        $email_us = $dirEmail;
        $telefono_us = $dirTelefono;
        $nombre_us = $dirRemDestino;
        $destino = $muni_nombre_us;
        $departamento = $dpto_nombre_us;
        $direccion_us = $dirDireccion;
        $dir_codigo = $dirCodigo;
        $dir_tipo = $sgd_dir_tipo;
        /*
        * Fin modificacion
        */
        if (!$mensaje) {
            $mensaje = "";
            $error = "no";
            if (!$nombre_us) {
                $mensaje = "Nombre,";
                $error = "si";
            }
            if (!$email_us and in_array($medio[$verrad_sal.'_'.$dir_tipo],array("4","17"))) {
                $mensaje .= "Email,";
                $error = "si";
            }
            if (!$direccion_us and $medio[$verrad_sal.'_'.$dir_tipo]!='4') {
                $mensaje .= "Direccion,";
                $error = "si";
            }
            if (!$destino and $medio[$verrad_sal.'_'.$dir_tipo]!='4') {
                $mensaje .= "Municipio,";
                $error = "si";
            }
            if (!$departamento and $medio[$verrad_sal.'_'.$dir_tipo]!='4') {
                $mensaje .= "Departamento,";
                $error = "si";
            }
	}
        if ($error == "no") {
		$isql = "update sgd_dir_drecciones set 	sgd_fech_marca = ". $db->conn->OffsetDate(0,$db->conn->sysTimeStamp) . ",
							enviado = 1
							where	$setFiltroUpdate";
            	$rsUpdate = $db->query($isql);
		$sql = "select count(*) numero from sgd_dir_drecciones where sgd_fech_marca is null and ($setFiltroUpdate)";
		$rsFiltro = $db->query($sql);
		if($rsFiltro->fields["NUMERO"] == 0){
			$isql = "update ANEXOS	set ANEX_ESTADO=3,SGD_FECH_IMPRES= " . $db->conn->OffsetDate(0, $db->conn->sysTimeStamp) . ",ANEX_FECH_ENVIO=" . $db->conn->OffsetDate(0, $db->conn->sysTimeStamp) . ",SGD_DEVE_FECH = NULL, SGD_DEVE_CODIGO=NULL where RADI_NUME_SALIDA =$verrad_sal and anex_estado=2";
            		$rsUpdate = $db->query($isql);
		}
	
            if ($rsUpdate){
                $estado = "Ok"; 
		foreach($medio as $k => $v){
			$numero = explode("_",$k);
			if($v != '0' && $numero[0]==$verrad_sal){
				$usqlMed = "update sgd_dir_drecciones set medio_envio = $v where radi_nume_radi = {$numero[0]} and sgd_dir_tipo = {$numero[1]}";
				$rsMedio = $db->query($usqlMed);
				$tipo_envio=$v;
			}
		}
		//Registro 
		$selectME='select * from medio_recepcion where mrec_codi='.$tipo_envio;
		$rsME=$db->query($selectME);
		$obser="Documento marcado por enviar por medio de envío: ".$rsME->fields['MREC_DESC'];
		  $radicadosSel[0] = $verradicado;
		  $_tipo_tx=92;
		  $hist->insertarHistorico( $radicadosSel,
					    $dependencia ,
					    $codusuario,
					    $dependencia,
					    $codusuario,
					    $obser,
					    $_tipo_tx);
	    }else
		 $estado = "Mal";
        } else {
            $estado = "<span class=titulosError> Error </span>";
            $mensaje = "Faltan Datos $mensaje";
            echo "<script>alert('No se puede Marcar el Documento $verrad_sal Como Impreso. $mensaje  ')</script>";
        }

        include "../envios/listaMarca.php";
        $rsMarcar->MoveNext();
    } // FIN del WHILE (!$rsMarcar->EOF)
    $rsMarcar->Close();
} //FIN else if ($no_registros <=0)
?>
</table>
<?php	echo("<center><a href='$ruta_raiz/envios/cuerpoMarcaEnviar.php?usua_perm_impresion=$usua_perm_impresion&carpeta=8&nomcarpeta=Documentos Para Impresion&orderTipo=desc&orderNo=3&porEnviar=$porEnviar' target='mainFrame' class='vinculos'>Volver a listado.</a></center>");?>
</form>
</div>
</div>
</div>
</article>
</div>
</section>
</div>
</body>
</html>
