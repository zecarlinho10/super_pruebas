<?php
/*************************************************************************************/
/* Sistema de Gestion Documental		                                                 */
/*	                                                                                 */
/* Nombre pagina: buscar_destinos.php                                                */
/*                                                                                   */
/*  Nombre Desarrollador   Correo     Fecha   Modificacion                           */
/*	Lucia Ojeda	Acosta					  14 Agosto 2019								                     */
/*************************************************************************************/

session_start();
$ruta_raiz = "..";
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

require_once("$ruta_raiz/include/db/ConnectionHandler.php");

$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

//$db->conn->debug=true;

$nombusuario = $_SESSION['usua_nomb'];
$usua_nomb = $_SESSION['usua_nomb'];
$depe_nomb = $_SESSION['depe_nomb'];
$dependencia   = $_SESSION["dependencia"];

?>
<html>
<head>
	<style type="text/css">	</style>
  <title>Buscar Destinos</title>
  <?php include_once "../htmlheader.inc.php"; ?>
</head>

<body>
<?php

    $nextval=$db->nextId("sec_dir_direccionesborr");
    if ($nextval==-1)  {
      echo "<span class='etextomenu'>No se encontro la secuencia sec_dir_direccionesborr";
    }else{
      $isql = "select sgd_dir_tipo NUM
               from SGD_DIRB_DRECCIBORR
               where sgd_anex_codigo='$codigo'
               order by sgd_dir_tipo DESC";
      $rsD=$db->query($isql);

		  if (!$rsD->EOF) $num_anexos = $rsD->fields["NUM"];

      $num_anexos++;
      $str_num_anexos = substr("00$num_anexos",-2);
      //$sgd_dir_tipo = "7$str_num_anexos" ;
			$sgd_dir_tipo = intval($str_num_anexos);

      $nurad = $codigo;
      $sgd_esp_codigo = 0;
      $isql = "insert into SGD_DIRB_DRECCIBORR (SGD_TRD_CODIGO, SGD_DIR_NOMREMDES, sgd_dir_nombre,sgd_dir_apellido, SGD_DIR_DOC, MUNI_CODI, DPTO_CODI,
                    id_pais, id_cont, SGD_DOC_FUN, SGD_OEM_CODIGO, SGD_CIU_CODIGO, SGD_ESP_CODI, RADI_NUME_RADI, SGD_SEC_CODIGO,
                    SGD_DIR_DIRECCION, SGD_DIR_TELEFONO, SGD_DIR_MAIL, SGD_DIR_TIPO, SGD_DIR_CODIGO, SGD_ANEX_CODIGO) ";
      $isql .= "values ($sgdTrd, '$grbNombresUs1','$nombres','$apellidos','$cc_documento_us1', $muni_tmp1, $dpto_tmp1,
										$idpais1, $idcont1,'$cc_documento_us1', $sgd_oem_codigo, $sgd_ciu_codigo, $sgd_esp_codigo, $nurad, 0,
										'$direccion_us1','".trim($telefono_us1)."', '$mail_us1', $sgd_dir_tipo, $nextval, '$nurad')";
			$rsg=$db->query($isql);
			//echo "<br>hecho inserta: $isql<br>";
     
      if (!$rsg)  {
        echo "<span class='etextomenu'>No se pudo actualizar la informacion de SGD_DIRB_DRECCIBORR </span><!-- $isql -->";
      }else {
        echo "<span class='etextomenu'>Ha sido agregado el destinatario</span>";
      }
      $isql = "UPDATE SGD_BORR_BORRADOR SET BORR_NUM_DESTINOS = $num_anexos
               WHERE BORR_NUME_BORR = $codigo ";
      $rsB=$db->query($isql);
  }
?>
</body>
</html>
