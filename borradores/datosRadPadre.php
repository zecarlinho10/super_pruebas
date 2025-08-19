<?php
/*************************************************************************************/
/* Sistema de Gestion Documental		                    	    	                  	 */
/*  Nombre Desarrollador   Correo     Fecha Creaci�n  	                             */
/*	Lucia Ojeda	Acosta				  13 Junio 2018									                       */
/*  Nombre pagina: datosRadPadre.php                                                 */
/* Colocar desde esta l�nea las Modificaciones Realizadas 							             */
/*  Nombre Desarrollador   Correo     Fecha   Modificacion                           */
/*																			                                             */
/*************************************************************************************/
session_start();
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$ruta_raiz = "..";
require_once("$ruta_raiz/include/db/ConnectionHandler.php");
$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
$dependencia   = $_SESSION["dependencia"];

error_reporting(0);
//$db->conn->debug=true;
?>
<html>
<head>
 <title>Copia datos remitente del radicado padre</title>
</head>

<script>
/*
function cargaDatos(nombre) {
	opener.document.formulario.nombre_us1.value = nombre;
}  */
</script>
<body>

<?php
	echo "Copiando remitente del radicado padre... Espere. <br>";
  echo "<br>codigo: $codigo";
  echo "<br>rad: $radPadre<br>";
	$isql = "SELECT *
			FROM SGD_DIR_DRECCIONES
			WHERE RADI_NUME_RADI = $radPadre
      order by SGD_DIR_TIPO";
      // --LIMIT 1";
	$rs=$db->query($isql);
	while(!$rs->EOF) {
		$sgd_ciu_codigo=0;
		$sgd_oem_codigo=0;
		$sgd_doc_fun=0;
		$sgdTrd           = $rs->fields['SGD_TRD_CODIGO'];
		$grbNombresUs1    = $rs->fields['SGD_DIR_NOMREMDES'];
		$cc_documento_us1 = $rs->fields['SGD_DIR_DOC'];
		$muni_tmp1        = $rs->fields['MUNI_CODI'];
		$dpto_tmp1        = $rs->fields['DPTO_CODI'];
		$idpais1          = $rs->fields['ID_PAIS'];
		$idcont1          = $rs->fields['ID_CONT'];
		$sgd_doc_fun      = $rs->fields['SGD_DOC_FUN'];
		$sgd_oem_codigo   = $rs->fields['SGD_OEM_CODIGO'];
		$sgd_ciu_codigo   = $rs->fields['SGD_CIU_CODIGO'];
		$nurad            = $rs->fields['RADI_NUME_RADI'];
		$direccion_us1    = $rs->fields['SGD_DIR_DIRECCION'];
		$telefono_us1     = $rs->fields['SGD_DIR_TELEFONO'];
		$mail_us1         = $rs->fields['SGD_DIR_MAIL'];
		$otro_us1         = $rs->fields['SGD_DIR_NOMBRE'];
    $nombres       = $rs->fields['SGD_DIR_NOMBRE'];
    $apellidos         = $rs->fields['SGD_DIR_APELLIDO'];
	   $tablOrig = "";
		if($sgd_ciu_codigo > 0) {

			$tablOrig = "CIU";
	     	$isql = "select SGD_CIU_NOMBRE NOMBRE,SGD_CIU_APELL1 APELL1,SGD_CIU_APELL2 APELL2,SGD_CIU_CEDULA IDENTIFICADOR, muni_nomb,
		 	SGD_CIU_EMAIL MAIL,SGD_CIU_DIRECCION  DIRECCION
		 	from sgd_ciu_ciudadano, municipio m
		 	where sgd_ciu_codigo=$sgd_ciu_codigo and sgd_ciu_ciudadano.dpto_codi = m.dpto_codi and sgd_ciu_ciudadano.muni_codi = m.muni_codi";
			$tipo_emp_us1=0;
			$documento_us1=$sgd_ciu_codigo;
			$sgdTrd = "1";
		}
		if($sgd_oem_codigo > 0) {

			$tablOrig = "EMP";
	     	$isql = "select sgd_oem_oempresa NOMBRE, SGD_OEM_DIRECCION DIRECCION, sgd_oem_codigo IDENTIFICADOR, muni_nomb
			 from sgd_oem_oempresas, municipio m
		 	where sgd_oem_codigo=$sgd_oem_codigo and sgd_oem_oempresas.dpto_codi = m.dpto_codi and sgd_oem_oempresas.muni_codi = m.muni_codi";
			$tipo_emp_us1=2;
			$documento_us1=$sgd_oem_codigo;
			$sgdTrd = "2";
		}
		if(intval(	$cc_documento_us1 ) > 0) {

			$tablOrig = "FUN";
		    $isql = "select usua_nomb NOMBRE, d.depe_nomb DIRECCION, usua_doc IDENTIFICADOR, usua_email MAIL
			 from usuario u ,dependencia d
			 where usua_doc='$cc_documento_us1' and  u.DEPE_CODI = d.DEPE_CODI ";
			$tipo_emp_us1=6;
			$documento_us1=intval(	$cc_documento_us1 );
      echo "el dato: 	$cc_documento_us1 <br>";
			$sgdTrd = "4";
		}
    // echo "<br><br>superhecho: $isql";
		$rsDES=$db->query($isql);
		$muni_nomb1 = "";
    $nom = $rs->fields["NOMBRE"];
    // echo "<br>nom: $nombres<br>";
		if($rsDES && !$rsDES->EOF) $muni_nomb1 = $rs->fields["MUNI_NOMB"];
		// echo $isql;
		$nombre_us1=$grbNombresUs1;


/*	grabar el destino en la tabla de direcciones  */
    include("$ruta_raiz/borradores/insertaDireccion.php");
              ?>  <script> window.opener.document.formulario.submit();  </script>
              <?php


    /*		fin grabar el destino en la tabla de direcciones  */

		?> <script>


			  // window.close();
		opener.focus(); window.close();
		</script>
		<?php
      $rs->MoveNext();
	}

?>
</body>
</html>
