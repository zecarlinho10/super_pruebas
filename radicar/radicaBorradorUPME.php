<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Radicaci&oacute;n de Borradores</title>
<link rel="stylesheet" href="../estilos/orfeo.css" type="text/css">
<script type="text/javascript">
//funcion para mostrar y ocultar form para firmar digitalmente
function muestra_oculta(id){
	if (document.getElementById){ //se obtiene el id
	var el = document.getElementById(id); //se define la variable "el" igual a nuestro div
	el.style.display = (el.style.display == 'none') ? 'block' : 'none'; //damos un atributo display:none que oculta el div
	}
}


window.onload = function(){/*hace que se cargue la función lo que predetermina que div estará oculto hasta llamar a la función nuevamente*/
muestra_oculta('divFirmaDigital');/* "contenido_a_mostrar" es el nombre que le dimos al DIV */
muestra_oculta('divBusquedaDestinatario');
}




function val(cc,pin,rutaRaiz){
console.log("ahahsah");
	document.formulario.pagSigte.value = "../firma/firmarDigitalAux.php?";
	document.formulario.action="../firma/firmarDigitalAux.php?cc="+cc+"&pin="+pin;
	document.formulario.submit();
  // var paFirDig=2;
	// var nombreventana = "FirmaDigital";
	// var url           = "../firma/firmarDigitalAux.php?"+"cc="+cc+"&pin="+pin;
	// var ventana       = window.open(url,nombreventana,'scrollbars=1,height=50,width=250');
	//setTimeout(nombreventana.close, 70);
	return;

}

</script>



</head>
<body>


<?php
session_start();
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

$krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc    = $_SESSION["usua_doc"];
$codusuario  = $_SESSION["codusuario"];
$usua_identif        = $_SESSION["usua_identif"];
$usua_nomb      = $_SESSION["usua_nomb"];
$digitosDependencia  = $_SESSION["digitosDependencia"];
$ruta_raiz = "..";


// imprimir el lugar de donde se esta situado
// echo getcwd();


include	 $ruta_raiz."/config.php";

if (!$usua)	$usua=$krd;
include_once "$ruta_raiz/include/db/ConnectionHandler.php";
if (!$ent)	$ent= substr(trim($numrad),strlen($numrad)-1,1);
$nombreTp3 = $tip3Nombre[3][$ent];
if (!$db)	$db = new ConnectionHandler($ruta_raiz);
define('ADODB_ASSOC_CASE', 1);

$sqlFechaHoy=getdate() ;
$dbAux = new ConnectionHandler($ruta_raiz);
$dbAux->conn->SetFetchMode(ADODB_FETCH_NUM);
$dbAux->conn->SetFetchMode(ADODB_FETCH_ASSOC);
$db->conn->SetFetchMode(ADODB_FETCH_NUM);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

// $db->conn->debug = true;
$conexion = & $db;
$rowar=array();
$mensaje="";
error_reporting(7);
	$isql ="select count(*) as NROFIRMAS from SGD_FIRM_FIRMANTES a
			where a.anex_codigo='$numBorrador' AND TIPO_SOLICITUD IN(2,3)";
	//echo "isql: $isql";
	$rsFir=$db->query($isql);
	$i_firmas = 0;
	$i_firmas = $rsFir->fields["NROFIRMAS"];
	if($i_firmas==0) {
		die ("<span class='titulosError'><center>No puede radicar el borrador porque no ha grabado firmante(s)");
		return;
	}





	 if ($paFirDig == 1 or $paFirDig == 2) {
		$mensajefirma = "";
		$isql = "SELECT usua_doc
			FROM SGD_FIRM_FIRMANTES
			WHERE anex_codigo='$numBorrador' AND TIPO_SOLICITUD IN(2,3)";
		$rsf=$db->query($isql);
		while(!$rsf->EOF) {
			$doctoFirma = trim($rsf->fields["USUA_DOC"]) ;
      if($usua_doc == $doctoFirma) $firmaRadicador = true;
			$rsf->MoveNext();
		}
		if (strlen($mensajefirma) > 0) {
			?> <script>
				var mensa = "<?= $mensajefirma?>";
				alert(mensa);
			   </script>
			<?php
			echo "<span class='titulosError'><center>No puede radicar el borrador porque todos los firmantes no tienen firma digital";
			echo "<br><span class='titulosError'>$mensajefirma</br>";
			return;
		}
	}

	$isql = "select BORR_PATH_BORR, BORR_NUM_DESTINOS from SGD_BORR_BORRADOR where BORR_NUME_BORR = $numBorrador ";
	$rs=$db->conn->query($isql);
	if (!$rs->EOF) {
			if ($rs->fields["BORR_NUM_DESTINOS"] == 0) {
				echo "<center><b><span class='titulosError'> No puede radicar porque no ha grabado destinos </span></b></center>";
				return;
			}else {
					$BORR_PATH_BORR = $rs->fields["BORR_PATH_BORR"];
					//echo "<br>BORR_PATH_BORR: $BORR_PATH_BORR <br>";
					$ArchiBorrador = strtolower(end(explode("/", $BORR_PATH_BORR)));
					// echo "<br>archiborrador: $ArchiBorrador <br>";
					$Extension = end(explode(".", $ArchiBorrador));
					if ($Extension!="docx") {
						echo "<center><b><span class='titulosError'> No puede radicar porque el archivo no est� en formato docx </span></b></center>";
						return;
					}

			}
	}

	include ("$ruta_raiz/include/tx/Tx.php");
	include ("$ruta_raiz/include/tx/Radicacion.php");
	include ("$ruta_raiz/class_control/Municipio.php");
	require_once("$ruta_raiz/include/tx/Expediente.php");
	require_once("$ruta_raiz/config.php");

	$hist = new Historico($db);
	$Tx = new Tx($db);
	$objExpediente = new Expediente($db);		// Objeto expediente
	$expRadi = $objExpediente->consulta_exp($radPadre);

	$ent = $tpradic;   //OJO Este valor debe pasar de la pagina anterior segun sea radicacion de salida = 1 o memorando = 3
	$carp_codi =$ent;
	$carp_per = "0";

//$db->conn->debug = true;
	if($radPadre) {
		$radicadopadre = $radPadre;
		$tpRadicado = 0;
	}else $tpRadicado = 1;

	$med = 1;
 	$radi_usua_actu = $usuCrea;
	$coddepe = ltrim(substr($numBorrador,4,$digitosDependencia),"0");
	$dano = substr($numBorrador,0,4);
 	$usuActual = $radi_usua_actu;
	$depActual = $coddepe;


	if($radPadre and $ent==1) {
		if($entidad_depsal==0){
			//echo "depsal: $entidad_depsal";
			$usuActual = $_SESSION["codusuario"];
			$depActual = $_SESSION["depecodi"];
		}

	}
	$asu = $asunto;
	$tdoc = 0;
	$tip_rem = 'null';
	$isqlC  = "SELECT usua_login FROM usuario WHERE depe_codi = $depCrea and usua_codi = $usuCrea";
	$rs=$db->conn->query($isqlC);
	if (!$rs->EOF) $anex_creador = $rs->fields["USUA_LOGIN"] ;
	$tmp_mun = new Municipio($db);
	$tmp_mun->municipio_codigo($codep_us1,$muni_us1);

	$rad = new Radicacion($db);
	$rad->radiTipoDeri = $tpRadicado;
	$rad->radiCuentai = "'".trim($cuentai)."'";
	$rad->eespCodi =  $documento_us3;
	$rad->mrecCodi =  $med;
	$rad->radiFechOfic =  date("Y/m/d H:i:s");
	if(!$radicadopadre)  $radicadopadre = null;
	$rad->radiNumeDeri = trim($radicadopadre);
	$rad->radiPais =  $tmp_mun->get_pais_codi();
	$rad->descAnex = $ane;
	$rad->raAsun = $asu;

	$rad->radiDepeActu = $depActual ;
	$rad->radiDepeRadi = $coddepe ;
	$rad->radiUsuaActu = $usuActual ;

	$rad->trteCodi =  $tip_rem;
	$rad->tdocCodi=$tdoc;
	$rad->tdidCodi= 0;
	$rad->carpCodi = $carp_codi;
	$rad->carPer = $carp_per;
	$rad->trteCodi=$tip_rem;
	$rad->ra_asun = htmlspecialchars(stripcslashes($asu)); // HLP Este si sirve? Para radicar se utiliza la variable $rad->raAsun (linea 1342)
	$rad->radiPath = 'null';
	if (strlen(trim($aplintegra)) == 0)  $aplintegra = "0";
	$rad->sgd_apli_codi = $aplintegra;
	$rad->origen = "BORRADOR";
	$codTx = 2;
	$flag = 1;
	$noRad = $rad->newRadicado($ent, $tpDepeRad[$ent]);
	if ($noRad=="-1")  {
				die("<hr><b><font color=red><center>Error no genero un Numero de Secuencia o Inserto el radicado<br>SQL </center></font></b><hr>");
	}else  {
   // $db->conn->debug = true;
    $formatfecha = "'". date('d-m-Y H:i:s')."' ,'dd-mm-yyyy hh24:mi:ss'";
		$isql = "UPDATE SGD_FIRM_FIRMANTES
				 set RADI_NUME_RADI=$noRad
  				 where ANEX_CODIGO = '$numBorrador'
					  ";
		$rs2=$db->query($isql);
		if(!$radPadre) {
			$rad_salida = $noRad;
			$radicadosSel[0] = $noRad;
			$hist->insertarHistorico($radicadosSel,  $dependencia , $codusuario, $coddepe, $radi_usua_actu, " ", $codTx);
			if (isset($expRadi) && $expRadi!=0)
					$resultadoExp = $objExpediente->insertar_expediente($expRadi,$noRad,$dependencia,$codusuario,$usua_doc);
			$nurad = $noRad;
			$isql = "UPDATE SGD_BORR_BORRADOR SET BORR_RADICADO =  $nurad, BORR_BORRADO=1  WHERE BORR_NUME_BORR = $numBorrador";
			$rs=$conexion->query($isql);
			$isql = "select * from SGD_DIRB_DRECCIBORR where RADI_NUME_RADI = $numBorrador order by sgd_dir_tipo";
			$cTipos = 0;
			$isqlB = "";
			$rs=$db->conn->query($isql);
			while (!$rs->EOF) {
					$cTipos++;
					$radi_nume_radi= $rs->fields["RADI_NUME_RADI"] ;
					$sgd_oem_codigo = $rs->fields["SGD_OEM_CODIGO"] ;
					$SGD_CIU_CODIGO = $rs->fields["SGD_CIU_CODIGO"] ;
					$SGD_ESP_CODI  = $rs->fields["SGD_ESP_CODI"] ;
					$MUNI_CODI = $rs->fields["MUNI_CODI"] ;
					$DPTO_CODI = $rs->fields["DPTO_CODI"] ;
					$SGD_DIR_DIRECCION = $rs->fields["SGD_DIR_DIRECCION"] ;
					$SGD_DIR_TELEFONO = $rs->fields["SGD_DIR_TELEFONO"] ;
					$SGD_DIR_MAIL = $rs->fields["SGD_DIR_MAIL"] ;
					$SGD_ANEX_CODIGO = $nurad . "00001" ;
					$SGD_DIR_NOMBRE = $rs->fields["SGD_DIR_NOMBRE"] ;
					$SGD_DOC_FUN = trim($rs->fields["SGD_DOC_FUN"]) ;
					$SGD_TRD_CODIGO = $rs->fields["SGD_TRD_CODIGO"] ;
					$SGD_DIR_TDOC = $rs->fields["SGD_DIR_TDOC"] ;
					$SGD_DIR_DOC = $rs->fields["SGD_DIR_DOC"] ;
					$ID_PAIS = $rs->fields["ID_PAIS"] ;
					$ID_CONT = $rs->fields["ID_CONT"] ;
					$SGD_DIR_TIPO = $rs->fields["SGD_DIR_TIPO"] ;

					if ($SGD_CIU_CODIGO > 0)
            $isqlB = "select SGD_CIU_CODIGO, CONCAT(SGD_CIU_NOMBRE,' ',SGD_CIU_APELL1,' ',SGD_CIU_APELL2) as    DESTINATARIO, SGD_CIU_NOMBRE AS NOMBRE from SGD_CIU_CIUDADANO where SGD_CIU_CODIGO = $SGD_CIU_CODIGO ";
					if ($sgd_oem_codigo > 0)
            $isqlB = "select SGD_OEM_CODIGO, SGD_OEM_OEMPRESA as DESTINATARIO from SGD_OEM_OEMPRESAS where SGD_OEM_CODIGO = $sgd_oem_codigo ";
					if (strlen(trim($SGD_DOC_FUN)) > 0 and $SGD_DOC_FUN <> '0' and $SGD_CIU_CODIGO == 0 )
            $isqlB = "select USUA_DOC,USUA_NOMB as DESTINATARIO, USUA_NOMB AS NOMBRE from usuario where USUA_DOC = '$SGD_DOC_FUN' ";

					if ($isqlB) $rsB=$db->conn->query($isqlB);

					if (!$rsB->EOF) {
            $SGD_DIR_NOMREMDES = $rsB->fields["DESTINATARIO"] ;
            $SGD_DIR_NOMBRE = $rsB->fields["NOMBRE"] ;
          }
					if ($cTipos == 1)  {
							$SGD_DIR_TIPO = 1;
					} else  {
							$SGD_DIR_TIPO = 700 + $cTipos - 1;
					}
					//$db->conn->debug = true;
					//$nextval=$conexion->nextId("sec_dir_direcciones");
					//$nextval=$conexion->nextId("sgd_dir_drecciones_id_seq");   echo "nextval " . $nextval;
					$nextval = $db->nextId("sec_dir_drecciones");
					if ($nextval==-1)
					{
						echo "<span class='etextomenu'>No se encontro la secuencia sec_dir_direccionesborr ";
					} else {
							$isql = "insert into SGD_DIR_DRECCIONES(SGD_DIR_CODIGO, SGD_DIR_NOMREMDES, SGD_DIR_DOC, DPTO_CODI, MUNI_CODI,
							id_pais, id_cont, SGD_DOC_FUN, SGD_OEM_CODIGO, SGD_CIU_CODIGO, SGD_ESP_CODI, RADI_NUME_RADI, SGD_SEC_CODIGO,
							SGD_DIR_DIRECCION, SGD_DIR_TELEFONO, SGD_DIR_MAIL, SGD_DIR_TIPO, SGD_ANEX_CODIGO, SGD_DIR_NOMBRE, SGD_TRD_CODIGO)
							values($nextval, '$SGD_DIR_NOMREMDES', '$SGD_DIR_DOC', $DPTO_CODI, $MUNI_CODI, $ID_PAIS, $ID_CONT,
							'$SGD_DOC_FUN', $sgd_oem_codigo, $SGD_CIU_CODIGO, $SGD_ESP_CODI, $nurad, 0,'$SGD_DIR_DIRECCION', '$SGD_DIR_TELEFONO',
							'$SGD_DIR_MAIL',$SGD_DIR_TIPO, $SGD_ANEX_CODIGO, '$SGD_DIR_NOMBRE', $SGD_TRD_CODIGO)";
							$rsg=$conexion->query($isql);
							if (!$rsg){
									//echo "sql:$isql ";

									die ("<span class='etextomenu'>250 No se ha podido actualizar la informacion de SGD_DIR_DRECCIONES </span><!-- $isql -->");
							}
							$isql = "select usua_codi, depe_codi from usuario where usua_doc = '$SGD_DOC_FUN'";
							$rsg=$conexion->query($isql);
							if (!$rsg->EOF) {
								if ($SGD_DIR_TIPO > 1) {
									if ($SGD_DIR_TIPO <> 701 or ($SGD_DIR_TIPO == 701 and $encontroPpal)) {
										$usua_codi = $rsg->fields["USUA_CODI"] ;
										$depe_codi = $rsg->fields["DEPE_CODI"] ;
										$info_desc =  "Informado automaticamente al radicar. " . $asu;
										$isql = "insert into informados (radi_nume_radi, usua_codi, depe_codi, info_desc, info_fech, info_leido)
										values($nurad, $usua_codi, $depe_codi, '$info_desc', to_date($formatfecha), 0)";
										$rsg=$conexion->query($isql);
									}
								}else {
									$encontroPpal = true;
								}
							}
					}
					//$db->conn->debug = false;
					$rs->MoveNext();
			}
			$ArchiBorrador = strtolower(end(explode("/", $BORR_PATH_BORR)));
			//echo "<br>archi2: $ArchiBorrador<br>";
			$Extension = end(explode(".", $ArchiBorrador));
			if ($cTipos > 0) {  //grabar en la tabla ANEXOS
				$formatfecha = "'". date('d-m-Y H:i:s')."' ,'dd-mm-yyyy hh24:mi:ss'";
				// $isql = "select * from SGD_DIR_DRECCIONES where RADI_NUME_RADI = $nurad order by sgd_dir_tipo";
				$cAnex = 0;
				// $rs=$db->conn->query($isql);
				// while (!$rs->EOF) {
						$cAnex++;
						$anexo = str_pad($cAnex, 5, "0", STR_PAD_LEFT);
						$anex_codigo = $nurad . $anexo;
						$anex_radi_nume = $nurad ;
						if ($cAnex == 1)  {
								if($Extension=="doc") $anex_tipo = 1; elseif($Extension=="docx") $anex_tipo = 18;
								$anex_nomb_archivo = "1" . $nurad . "_00001." . $Extension ;
								$anex_salida = 1;
								$sgd_rem_destino = 1;
								$sgd_dir_tipo = 1;
								$anex_depe_creador = $depCrea;
								$sgd_trad_codigo = 1;
								$anex_desc = $asu;
								$anex_fech_anex = "TO_TIMESTAMP($formatfecha)";
								$nombrearchivo = $anex_nomb_archivo ;
						}
						else {
								$anex_tipo = 20;
								$anex_nomb_archivo = " ";
								$anex_salida = 0;
								$sgd_rem_destino = 0;
								$sgd_dir_tipo = $rs->fields["SGD_DIR_TIPO"] ;
								$anex_depe_creador = "null";
								$sgd_trad_codigo = "null";
								$anex_desc = " ";
								$anex_fech_anex =  "TO_TIMESTAMP($formatfecha)";
						}
						$anex_solo_lect = "S";
						$anex_numero = $cAnex;
						$anex_borrado = "N";
						$anex_origen = 0;
						$radi_nume_salida =  $nurad;
						$anex_estado = 2;
						$isql = "insert into ANEXOS(ANEX_CODIGO,ANEX_RADI_NUME,ANEX_TIPO,ANEX_SOLO_LECT,ANEX_NUMERO,ANEX_NOMB_ARCHIVO,ANEX_BORRADO,
							ANEX_ORIGEN, ANEX_SALIDA, RADI_NUME_SALIDA, ANEX_RADI_FECH, ANEX_ESTADO, SGD_REM_DESTINO, SGD_DIR_TIPO, ANEX_DEPE_CREADOR,
							ANEX_FECH_ANEX, SGD_TRAD_CODIGO, ANEX_CREADOR, ANEX_DESC)
							values( $anex_codigo, $anex_radi_nume,  $anex_tipo, '$anex_solo_lect', $anex_numero, '$anex_nomb_archivo', '$anex_borrado', $anex_origen,
							$anex_salida, $radi_nume_salida, TO_TIMESTAMP ($formatfecha), $anex_estado, $sgd_rem_destino, $sgd_dir_tipo, $anex_depe_creador,
							$anex_fech_anex, $sgd_trad_codigo, '$anex_creador', '$anex_desc')";
						$rsg=$conexion->query($isql);
						//echo "hecho304: $isql";
/*
						if($paFirDig != 1) {
              $pathFinal = $anex_nomb_archivo;
							$isql = "UPDATE ANEXOS
									set ANEX_ESTADO = 3
									where RADI_NUME_SALIDA = $noRad ";
							$rsAnex=$db->query($isql);
						}  */
				// 		$rs->MoveNext();
				// }
				$dano2 = substr($nurad,0,4);

				$archOrigen1 = "../bodega/" . $dano . "/" . $depCrea . "/docs/"  . $ArchiBorrador ;
				//echo "<br>archOrigen1:$archOrigen1 <br>";
				$archDestino1 = "../bodega/" . $dano2 . "/" . $depCrea . "/docs/1".$nurad ."_00001." . $Extension;
				//echo "<br>archDestino1:$archDestino1 <br>";
				if(!copy($archOrigen1, $archDestino1)){echo "error copiando archivo $archOrigen1 a $archDestino1";}
				if(file_exists($archOrigen1))
				{
					if(unlink($archOrigen1)) { }
				}
				$isql = "SELECT * FROM ANEXOS_BORRADOR WHERE BORR_NUME_BORR = $numBorrador";
				$rs=$conexion->query($isql);
				if($rs->fields["ANEX_NOMB_ARCHIVO"]!="") {
						while (!$rs->EOF) {
								$cAnex++;
								$anexo = str_pad($cAnex, 5, "0", STR_PAD_LEFT);
								$anex_codigo = $nurad . $anexo;
								$anex_radi_nume = $nurad ;
								$anex_tipo = $rs->fields["ANEX_TIPO"];
								$nomb_archivoanexo = trim($rs->fields["ANEX_NOMB_ARCHIVO"]);
								$ext_anexo = end(explode(".", $nomb_archivoanexo));
								$anex_nomb_archivo = "1" . $nurad . "_" . $anexo . "." . $ext_anexo ;
								$anex_salida = 0;
								$sgd_rem_destino = 1;
								$sgd_dir_tipo = 1;
								$anex_depe_creador = "null";
								$sgd_trad_codigo = "null";
								$anex_desc = $rs->fields["ANEX_DESC"];
								$anex_fech_anex = "TO_TIMESTAMP($formatfecha)";
								$anex_numero = $cAnex;
								$isql = "insert into ANEXOS(ANEX_CODIGO,ANEX_RADI_NUME,ANEX_TIPO,ANEX_SOLO_LECT,ANEX_NUMERO,ANEX_NOMB_ARCHIVO,ANEX_BORRADO,
								ANEX_ORIGEN, ANEX_SALIDA, RADI_NUME_SALIDA, ANEX_RADI_FECH, ANEX_ESTADO, SGD_REM_DESTINO, SGD_DIR_TIPO, ANEX_DEPE_CREADOR,
								ANEX_FECH_ANEX, SGD_TRAD_CODIGO, ANEX_CREADOR, ANEX_DESC)
								values( $anex_codigo, $anex_radi_nume,  $anex_tipo, '$anex_solo_lect', $anex_numero, '$anex_nomb_archivo', '$anex_borrado', $anex_origen,
								$anex_salida, NULL, NULL, 0, $sgd_rem_destino, $sgd_dir_tipo, $anex_depe_creador,
								$anex_fech_anex, $sgd_trad_codigo, '$anex_creador', '$anex_desc')";
								$rsg=$conexion->query($isql);
								//echo "echo350: $isql";
								$archOrigen = "../bodega/" . $dano . "/" . $depCrea . "/docs/"  . $nomb_archivoanexo;
								$archDestino = "../bodega/" . $dano2 . "/" . $depCrea . "/docs/" .$anex_nomb_archivo;
								if(!copy($archOrigen, $archDestino) ) echo "NO COPIO el archivo anexo $anex_numero orig $archOrigen dest $archDestino ";
								if(file_exists($archOrigen))
								{
									if(unlink($archOrigen)) {   }
								}
								$rs->MoveNext();
						}
				}
			}
		}  // Fin if(!$radPadre)
		else
		{  // Radicacion de borrador con radicado padre
			$radicadopadre = $radPadre;
			$tpRadicado = 0;
			$rad_salida = $noRad;
			$radicadosSel[0] = $noRad;
			$hist->insertarHistorico($radicadosSel,  $dependencia , $codusuario, $coddepe, $radi_usua_actu, " ", $codTx);
			if (isset($expRadi) && $expRadi!=0)
					$resultadoExp = $objExpediente->insertar_expediente($expRadi,$noRad,$dependencia,$codusuario,$usua_doc);
			$nurad = $noRad;
			$isql = "UPDATE SGD_BORR_BORRADOR SET BORR_RADICADO =  $nurad, BORR_BORRADO=1  WHERE BORR_NUME_BORR = $numBorrador";
			$rs=$conexion->query($isql);
			$isql = "select * from SGD_DIRB_DRECCIBORR where RADI_NUME_RADI = $numBorrador order by sgd_dir_tipo";
			$cTipos = 0;
			$isqlB = "";
			$rs=$db->conn->query($isql);
			while (!$rs->EOF) {
					$cTipos++;
					$radi_nume_radi= $rs->fields["RADI_NUME_RADI"] ;
					$sgd_oem_codigo = $rs->fields["SGD_OEM_CODIGO"] ;
					$SGD_CIU_CODIGO = $rs->fields["SGD_CIU_CODIGO"] ;
					$SGD_ESP_CODI  = $rs->fields["SGD_ESP_CODI"] ;
					$MUNI_CODI = $rs->fields["MUNI_CODI"] ;
					$DPTO_CODI = $rs->fields["DPTO_CODI"] ;
					$SGD_DIR_DIRECCION = $rs->fields["SGD_DIR_DIRECCION"] ;
					$SGD_DIR_TELEFONO = $rs->fields["SGD_DIR_TELEFONO"] ;
					$SGD_DIR_MAIL = $rs->fields["SGD_DIR_MAIL"] ;
					$SGD_ANEX_CODIGO = $nurad . "00001" ;
					$SGD_DIR_NOMBRE = $rs->fields["SGD_DIR_NOMBRE"] ;
					$SGD_DOC_FUN = $rs->fields["SGD_DOC_FUN"] ;
					$SGD_TRD_CODIGO = $rs->fields["SGD_TRD_CODIGO"] ;
					$SGD_DIR_TDOC = $rs->fields["SGD_DIR_TDOC"] ;
					$SGD_DIR_DOC = $rs->fields["SGD_DIR_DOC"] ;
					$ID_PAIS = $rs->fields["ID_PAIS"] ;
					$ID_CONT = $rs->fields["ID_CONT"] ;
					$SGD_DIR_TIPO = $rs->fields["SGD_DIR_TIPO"] ;
					if ($SGD_CIU_CODIGO > 0) $isqlB = "select SGD_CIU_CODIGO, CONCAT(SGD_CIU_NOMBRE,' ',SGD_CIU_APELL1,' ',SGD_CIU_APELL2) as DESTINATARIO, SGD_CIU_NOMBRE AS NOMBRE from SGD_CIU_CIUDADANO where SGD_CIU_CODIGO = $SGD_CIU_CODIGO ";
					if ($sgd_oem_codigo > 0) $isqlB = "select SGD_OEM_CODIGO, SGD_OEM_OEMPRESA as DESTINATARIO from SGD_OEM_OEMPRESAS where SGD_OEM_CODIGO = $sgd_oem_codigo ";
					if (strlen(trim($SGD_DOC_FUN)) > 0 and $SGD_DOC_FUN <> '0' )  $isqlB = "select USUA_DOC,USUA_NOMB as DESTINATARIO from usuario where USUA_DOC = '$SGD_DOC_FUN' ";
					if ($isqlB) $rsB=$db->conn->query($isqlB);
					if (!$rsB->EOF) {
            $SGD_DIR_NOMREMDES = $rsB->fields["DESTINATARIO"] ;
            $SGD_DIR_NOMBRE = $rsB->fields["NOMBRE"] ;
          }
					if ($cTipos == 1)  {
							$SGD_DIR_TIPO = 1;
					} else  {
							$SGD_DIR_TIPO = 700 + $cTipos - 1;
					}
					//$nextval=$conexion->nextId("sec_dir_direcciones");
					//$nextval=$conexion->nextId("sgd_dir_drecciones_id_seq");
					$nextval = $db->nextId("sec_dir_drecciones");
					if ($nextval==-1)
					{
						echo "<span class='etextomenu'>No se encontro la secuencia sec_dir_direccionesborr ";
					} else {
							$isql = "insert into SGD_DIR_DRECCIONES(SGD_DIR_CODIGO, SGD_DIR_NOMREMDES, SGD_DIR_DOC, DPTO_CODI, MUNI_CODI,
							id_pais, id_cont, SGD_DOC_FUN, SGD_OEM_CODIGO, SGD_CIU_CODIGO, SGD_ESP_CODI, RADI_NUME_RADI, SGD_SEC_CODIGO,
							SGD_DIR_DIRECCION, SGD_DIR_TELEFONO, SGD_DIR_MAIL, SGD_DIR_TIPO, SGD_ANEX_CODIGO, SGD_DIR_NOMBRE, SGD_TRD_CODIGO)
							values($nextval, '$SGD_DIR_NOMREMDES', '$SGD_DIR_DOC', $DPTO_CODI, $MUNI_CODI, $ID_PAIS, $ID_CONT,
							'$SGD_DOC_FUN', $sgd_oem_codigo, $SGD_CIU_CODIGO, $SGD_ESP_CODI, $nurad, 0,'$SGD_DIR_DIRECCION', '$SGD_DIR_TELEFONO',
							'$SGD_DIR_MAIL',$SGD_DIR_TIPO, $SGD_ANEX_CODIGO, '$SGD_DIR_NOMBRE', $SGD_TRD_CODIGO)";
							$rsg=$conexion->query($isql);
							if (!$rsg){
									die ("<span class='etextomenu'>No se ha podido actualizar la informacion de SGD_DIR_DRECCIONES </span><!-- $isql -->");
							}
							$isql = "select usua_codi, depe_codi from usuario where usua_doc = '$SGD_DOC_FUN'";
							$rsg=$conexion->query($isql);
							if (!$rsg->EOF) {
								if ($SGD_DIR_TIPO > 1) {
									if ($SGD_DIR_TIPO <> 701 or ($SGD_DIR_TIPO == 701 and $encontroPpal)) {
										$usua_codi = $rsg->fields["USUA_CODI"] ;
										$depe_codi = $rsg->fields["DEPE_CODI"] ;
										$info_desc =  "Informado automaticamente al radicar. " . $asu;
										$isql = "insert into informados (radi_nume_radi, usua_codi, depe_codi, info_desc, info_fech, info_leido)
										values($nurad, $usua_codi, $depe_codi, '$info_desc', to_date($formatfecha), 0)";
										$rsg=$conexion->query($isql);
									}
								}else {
									$encontroPpal = true;
								}
							}
					}
					$rs->MoveNext();
			}
			$ArchiBorrador = strtolower(end(explode("/", $BORR_PATH_BORR)));
			$Extension = end(explode(".", $ArchiBorrador));
			if ($cTipos > 0) {  //grabar en la tabla ANEXOS
				$formatfecha = "'". date('d-m-Y H:i:s')."' ,'dd-mm-yyyy hh24:mi:ss'";

				$cAnexPadre = 1;
				// $isql = "select * from SGD_DIR_DRECCIONES where RADI_NUME_RADI = $nurad order by sgd_dir_tipo";
				$cAnex = 0;
				// $rs=$db->conn->query($isql);
				// while (!$rs->EOF) {
						$cAnex++;
						$anex_radi_nume = $radPadre ;
						if ($cAnex == 1)  {
								if($Extension=="doc") $anex_tipo = 1;
								elseif($Extension=="docx") $anex_tipo = 18;

								do {
									$anexo = str_pad($cAnexPadre, 5, "0", STR_PAD_LEFT);
									$anex_codigo = $radPadre . $anexo;
									$isql = "select ANEX_CODIGO from anexos where ANEX_CODIGO = '$anex_codigo' order by 1 desc";
									$rsA=$db->conn->query($isql);
									$encontro = false;
									$valorA = "";
									if (!$rsA->EOF) {
										$valorA = $rsA->fields["ANEX_CODIGO"];
										if($valorA <> "") {
											$encontro = true;
											$cAnexPadre++;
										}
									}
								}while ($encontro);

								$anex_numero = $cAnexPadre;
								$anex_nomb_archivo = "1" . $radPadre . "_" . $anexo . "." . $Extension ;
								$nombrearchivoR = "1" . $nurad . "_00001." . $Extension ;
								$anex_salida = 1;
								$sgd_rem_destino = 1;
								$sgd_dir_tipo = 1;
								$anex_depe_creador = $depCrea;
								$sgd_trad_codigo = 1;
								$anex_desc = $asu;
								$anex_fech_anex = "TO_TIMESTAMP($formatfecha)";
								$nombrearchivo = $anex_nomb_archivo ;
						}
						else {
								$anexRad = $cAnex - 1;
								$anexo = str_pad($anexRad, 5, "0", STR_PAD_LEFT);
								$anex_codigo = $nurad . $anexo;
								$anex_numero = $anexRad;
								$anex_tipo = 20;
								$anex_nomb_archivo = " ";
								$anex_salida = 0;
								$sgd_rem_destino = 0;
								$sgd_dir_tipo = 700 + $anexRad;
								$anex_tamano = "null";
								$anex_depe_creador = "null";
								$sgd_trad_codigo = "null";
								$anex_desc = " ";
								$anex_fech_anex = "TO_TIMESTAMP($formatfecha)";
								$anex_final = 0;
						}
						$anex_solo_lect = "S";
						$anex_borrado = "N";
						$anex_origen = 0;
						$radi_nume_salida =  $nurad;
						$anex_estado = 2;
						$isql = "insert into ANEXOS(ANEX_CODIGO,ANEX_RADI_NUME,ANEX_TIPO,ANEX_SOLO_LECT,ANEX_NUMERO,ANEX_NOMB_ARCHIVO,ANEX_BORRADO,
							ANEX_ORIGEN, ANEX_SALIDA, RADI_NUME_SALIDA, ANEX_RADI_FECH, ANEX_ESTADO, SGD_REM_DESTINO, SGD_DIR_TIPO, ANEX_DEPE_CREADOR,
							ANEX_FECH_ANEX, SGD_TRAD_CODIGO, ANEX_CREADOR, ANEX_DESC)
							values( $anex_codigo, $anex_radi_nume,  $anex_tipo, '$anex_solo_lect', $anex_numero, '$anex_nomb_archivo', '$anex_borrado', $anex_origen,
							$anex_salida, $radi_nume_salida, TO_TIMESTAMP ($formatfecha), $anex_estado, $sgd_rem_destino, $sgd_dir_tipo, $anex_depe_creador,
              $anex_fech_anex, $sgd_trad_codigo, '$anex_creador', '$anex_desc')";
						$rsg=$conexion->query($isql);
						//echo "echo521: $isql";
						$nombrearchivoR = $anex_nomb_archivo;
/*
						if($paFirDig != 1) {
							$isql = "UPDATE ANEXOS
									set ANEX_ESTADO = 3
									where RADI_NUME_SALIDA = $noRad ";
							$rsAnex=$db->query($isql);
						}  */
				// 		$rs->MoveNext();
				// }
				$dano2 = substr($nurad,0,4);
				$depPadre = ltrim(substr($radPadre,4,$digitosDependencia),"0");
				$archOrigen1 = "../bodega/" . $dano . "/" . $depCrea . "/docs/"  . $ArchiBorrador ;
				$archDestino1 = "../bodega/" . $dano2 . "/" . $depCrea . "/docs/1".$nurad ."_00001." . $Extension;
				if(!copy($archOrigen1, $archDestino1) ) echo "<br>linea 531 NO COPIO el archivo </br>";
				$archDestino1 = "../bodega/" . $dano2 . "/" . $depPadre . "/docs/".$nombrearchivo;
				if(!copy($archOrigen1, $archDestino1) ) echo "<br>linea 533 NO COPIO el archivo origen: $archOrigen1 destino; $archDestino1</br>";
				if(file_exists($archOrigen1))
				{
					if(unlink($archOrigen1)) {   }
				}
				$isql = "SELECT * FROM ANEXOS_BORRADOR WHERE BORR_NUME_BORR = $numBorrador";
				$rs=$conexion->query($isql);
				if($rs->fields["ANEX_NOMB_ARCHIVO"]!="") {
						while (!$rs->EOF) {
								$cAnexPadre++;
								$anexo = str_pad($cAnexPadre, 5, "0", STR_PAD_LEFT);
								$anex_codigo = $radPadre . $anexo;
								$anex_radi_nume = $radPadre;
								$anex_tipo = $rs->fields["ANEX_TIPO"];
								$nomb_archivoanexo = trim($rs->fields["ANEX_NOMB_ARCHIVO"]);
								$ext_anexo = end(explode(".", $nomb_archivoanexo));
								$anex_nomb_archivo = "1" . $radPadre . "_" . $anexo . "." . $ext_anexo ;
								$anex_salida = 0;
								$sgd_rem_destino = 1;
								$sgd_dir_tipo = 1;
								$anex_depe_creador = "null";
								$sgd_trad_codigo = "null";
								$anex_desc = $rs->fields["ANEX_DESC"];
								$anex_fech_anex = "TO_TIMESTAMP($formatfecha)";
								$anex_numero = $cAnexPadre;
								$isql = "insert into ANEXOS(ANEX_CODIGO,ANEX_RADI_NUME,ANEX_TIPO,ANEX_SOLO_LECT,ANEX_NUMERO,ANEX_NOMB_ARCHIVO,ANEX_BORRADO,
								ANEX_ORIGEN, ANEX_SALIDA, RADI_NUME_SALIDA, ANEX_RADI_FECH, ANEX_ESTADO, SGD_REM_DESTINO, SGD_DIR_TIPO, ANEX_DEPE_CREADOR,
								ANEX_FECH_ANEX, SGD_TRAD_CODIGO, ANEX_CREADOR, ANEX_DESC)
								values( $anex_codigo, $anex_radi_nume,  $anex_tipo, '$anex_solo_lect', $anex_numero, '$anex_nomb_archivo', '$anex_borrado', $anex_origen,
								$anex_salida, NULL, TO_TIMESTAMP ($formatfecha), 0, $sgd_rem_destino, $sgd_dir_tipo, $anex_depe_creador,
								$anex_fech_anex, $sgd_trad_codigo, '$anex_creador', '$anex_desc')";
								$rsg=$conexion->query($isql);
								//echo "echo570: $isql";
								$archOrigen = "../bodega/" . $dano . "/" . $depCrea . "/docs/"  . $nomb_archivoanexo;
								$archDestino = "../bodega/" . $dano2 . "/" . $depPadre . "/docs/" .$anex_nomb_archivo;
								if(!copy($archOrigen, $archDestino) ) echo "NO COPIO el archivo anexo $anex_numero orig $archOrigen dest $archDestino ";
								if(file_exists($archOrigen))
								{
									if(unlink($archOrigen)) {   }
								}
								$rs->MoveNext();
						}
				}
			}
		}   // fin del else de if($radPadre)

		?>
		<script>
		window.opener.document.form2.submit();
		</script>
		<tr></tr>
		<center><img src='../iconos/img_alerta_2.gif'><font face='Arial' size='3'><b>
		Se ha generado el radicado No.<b></font>
		<font face='Arial' size='4' color='red'><b><u>
		<?=$noRad?>
		</u></b></font>
		</center>

		<?php
				//$db->conn->debug = true;
				if ($paFirDig == 1 or $paFirDig == 2) {
          $isql = "UPDATE SGD_FIRRAD_FIRMARADS SET RADI_NUME_RADI = $rad_salida
                  WHERE borr_nume_borr = $numBorrador";
          $rsU=$db->query($isql);
				}
/*			 if ($paFirDig == 1) {
				$isql = "SELECT usua_doc
			 			FROM SGD_FIRM_FIRMANTES
						WHERE radi_nume_radi = $rad_salida AND TIPO_SOLICITUD IN(2,3)";
				$rsf=$db->query($isql);
				while(!$rsf->EOF) {
					$doctoFirma = trim($rsf->fields["USUA_DOC"]) ;
					$isql = "SELECT USUA_IDENTIF, USUA_NOMB, USUA_PERM_FIRMA, depe_codi, usua_email
							FROM USUARIO
							WHERE usua_doc = '$doctoFirma'";
					$rsu=$db->query($isql);
					$depe_codi_sol = $rsu->fields["DEPE_CODI"] ;
					$radicado = "$rad_salida";
					$sql = "select max(SGD_FIRRAD_ID) as MAX  from SGD_FIRRAD_FIRMARADS ";
					$rs=$db->query($sql);
					if  ($rs && !$rs->EOF){
							$maxValue = $rs->fields['MAX'];
					}else 	$maxValue = 1;
					$maxValue++;
					$db->conn->StartTrans();
					$values["RADI_NUME_RADI"] = $radicado;
					$values["USUA_DOC"] = "'$doctoFirma'";
					$values["SGD_FIRRAD_DOCSOLIC"] = "'$usua_doc'";
					$values["SGD_FIRRAD_FECHSOLIC"] = "now()";
					$values["DEPE_CODI"] = $depe_codi_sol;
					$values["SGD_FIRRAD_ID"] = $maxValue;
					if (!$db->insert("SGD_FIRRAD_FIRMARADS",$values)) {
							$db->conn->RollbackTrans();
							echo "No pudo insertar en tabla firmas SGD_FIRRAD_FIRMARADS";
					}else	{
            if(trim($usua_doc) == trim($doctoFirma)) {
              //echo "el radicador es el firmante";
            } else {
              $coddepeR = ltrim(substr($rad_salida,4,$digitosDependencia),"0");
              $pathFinal = "/" . substr($rad_salida, 0, 4) . "/" . $coddepeR . "/" . $rad_salida . ".pdf";
              $urlLocation_exploded = explode("/", "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]");
              $hostTarget = "http://".$urlLocation_exploded[2]."/".$urlLocation_exploded[3];
              $enlaceRad = $hostTarget . "/bodega" . $pathFinal;
						}
						$db->conn->CompleteTrans();
					}
					$rsf->MoveNext();
				}
					$isql = "UPDATE ANEXOS set ANEX_ESTADO = 2
  				 	where RADI_NUME_SALIDA = $radicado ";
					$rsAnex=$db->query($isql);
			 }  */

					/***** Aqu� inicia la combinaci�n del documento  word *****/
					$directoriobase = "$ruta_raiz/bodega/";
					$linkarchivo = "$ruta_raiz/bodega" . strtolower($BORR_PATH_BORR);
					$ext = strtolower(end(explode(".", $linkarchivo)));
					$nombreArchivo = end(explode("/", $linkarchivo));

					//$linkarchivotmp=$directoriobase.substr(trim($nombreArchivo),0,4)."/".$cadena."/docs/tmp".$nombreArchivo;
					$linkArchSimple=strtolower($linkarchivo);
					if ($radPadre) {
						$cadena = substr(trim($nombrearchivoR),5,$digitosDependencia);
						$cadena=intval($cadena);
						$linkarchivo_grabar = "../bodega/" . substr(trim($rad_salida),0,4)."/".$cadena."/docs/" .$nombrearchivoR ;
					}else{
						$cadena = substr(trim($nombreArchivo),4,$digitosDependencia); //echo "nombreArchivo " . $nombreArchivo . " cadena " . $cadena;
						$cadena=intval($cadena);
						$linkarchivo_grabar = "../bodega/" . substr(trim($rad_salida),0,4)."/".$cadena."/docs/" .$nombrearchivo ;
					}
					$depCrea = $cadena;
					// echo "<br> linea Link archivo grabar-----".$linkarchivo_grabar."<br>";
					$isql = "select to_char(radi_fech_radi, 'DD-MM-YYYY') as RADI_FECH_RADI from radicado where radi_nume_radi = $noRad ";
					$rs=$db->conn->query($isql);
					if (!$rs->EOF) {
						$fecha_hoy_corto =  $rs->fields["RADI_FECH_RADI"];
					}
					if ($ext == "DOCX" || $ext == "docx") {
						//Se incluye la clase que maneja la combinaci?n masiva
						include ( "$ruta_raiz/radsalida/masiva/ooxml.class.php" );
						define('WORKDIR', $ruta_raiz . '/bodega/tmp/workDir/');
						define('CACHE', WORKDIR . 'cacheODT/');
						//Se abre archivo de insumo para lectura de los datos
						$hora = date("H")."_".date("i")."_".date("s");
						$ddate = date('d');	// var que almacena el dia de la fecha
						$mdate = date('m');	// var que almacena el mes de la fecha
						$adate = date('Y');	// var que almacena el ano de la fecha
						$fechaArchivo = $adate."_".$mdate."_".$ddate; // var que almacena  la fecha formateada
						$archInsumo = "tmp_" . $usua_doc . "_" . $fechaArchivo . "_" . $hora . ".txt"; //var que almacena el nombre que tendra la pantilla
						$campos["P_RAD_E"] = $noRad;
						$campos["P_USUA_CODI"] = $codusuario;
						$campos["P_DEPENDENCIA"] = $dependencia;
						$campos["P_USUA_DOC"] = $usua_doc;
						$campos["P_COD_REF"] = $anexo;
						$fp=fopen("$ruta_raiz/bodega/masiva/$archInsumo",'w+');
						if (!$fp){
							echo "<br><font size='3' ><span class='etextomenu'>ERROR..No se pudo abrir el archivo $ruta_raiz/bodega/masiva/$archInsumo</br>";
			//				$db->conn->RollbackTrans();
							die;
						}
						$isql = "select d.SGD_OEM_CODIGO, d.SGD_CIU_CODIGO, d.SGD_DOC_FUN,
						 	 d.MUNI_CODI, d.DPTO_CODI, d.SGD_DIR_DIRECCION,
							 d.SGD_DIR_NOMBRE
							 from SGD_DIRB_DRECCIBORR d
							 where d.RADI_NUME_RADI = $numBorrador and SGD_DIR_TIPO > 701
							 order by d.SGD_DIR_TIPO ";
						 $rsF=$db->query($isql);
						 $copiasReg = "";
						 $nroCopia = 0;
						 while(!$rsF->EOF){
						 	$nombre = "";
							$nroCopia = $nroCopia + 1;
						 	$SGD_OEM_CODIGO = $rsF->fields['SGD_OEM_CODIGO'] ;
							$SGD_CIU_CODIGO = $rsF->fields['SGD_CIU_CODIGO'] ;
							$SGD_DOC_FUN    = $rsF->fields['SGD_DOC_FUN'] ;
							$MUNI_CODI      = $rsF->fields['MUNI_CODI'] ;
							$DPTO_CODI      = $rsF->fields['DPTO_CODI'] ;
							if($SGD_CIU_CODIGO > 0){
								$isql = "SELECT SGD_CIU_NOMBRE, SGD_CIU_APELL1, SGD_CIU_APELL2
									from SGD_CIU_CIUDADANO
									where SGD_CIU_CODIGO = $SGD_CIU_CODIGO ";
								$rsN = $db->query($isql);
								if(!$rsN->EOF) $nombre = trim($rsN->fields['SGD_CIU_NOMBRE']) . " " . trim($rsN->fields['SGD_CIU_APELL1']) . " " .trim($rsN->fields['SGD_CIU_APELL2']) ;
							}
							if($SGD_OEM_CODIGO > 0){
								$isql = "SELECT SGD_OEM_OEMPRESA
									from SGD_OEM_OEMPRESAS
									where SGD_OEM_CODIGO = $SGD_OEM_CODIGO ";
								$rsN = $db->query($isql);
								if(!$rsN->EOF) $nombre = trim($rsN->fields['SGD_OEM_OEMPRESA']) ;
							}

							if((int)$SGD_DOC_FUN > 0){
								$isql = "SELECT USUA_NOMB
									from USUARIO
									where USUA_DOC = '$SGD_DOC_FUN' ";
								$rsN = $db->query($isql);
								if(!$rsN->EOF) $nombre = trim($rsN->fields['USUA_NOMB']) ;
							}
							$nombre = $nroCopia . ") " . $nombre;
						 	if($copiasReg) $copiasReg .= " -";
						 	$copiasReg .= $nombre ;
							$copiasReg .= " " . trim($rsF->fields['SGD_DIR_DIRECCION']) ;

							$isql = "SELECT m.muni_nomb, d.DPTO_NOMB
										FROM MUNICIPIO m, DEPARTAMENTO d
										WHERE m.MUNI_CODI = $MUNI_CODI AND m.DPTO_CODI = $DPTO_CODI
										AND m.DPTO_CODI = d.DPTO_CODI ";
							$rsN = $db->query($isql);
							$lugar = "";
							if(!$rsN->EOF) {
								$lugar = " " . trim($rsN->fields['MUNI_NOMB']) . " " . trim($rsN->fields['DPTO_NOMB']) ;
							}
							$copiasReg .= $lugar ;
							$rsF->MoveNext();
						 }
						 $isql = "SELECT U.USUA_NOMB FROM SGD_FIRM_FIRMANTES F, USUARIO U
						 		WHERE F.RADI_NUME_RADI = $rad_salida AND F.TIPO_SOLICITUD IN(1,3)
								AND F.ESTADO_VOBO = 1 AND F.USUA_DOC=U.USUA_DOC";
						 //echo "isql2: $isql";
						 $rsF=$db->query($isql);
						 $usuVoBo = "";
						 while(!$rsF->EOF){
						 	if($usuVoBo) $usuVoBo .= ", ";
						 	$usuVoBo .= $rsF->fields['USUA_NOMB'] ;
							$rsF->MoveNext();
						 }
             $isql = "SELECT sgd_dir_nomremdes NOMBRE_COMPLETO , sgd_dir_direccion, MUNI_CODI, DPTO_CODI FROM SGD_DIR_DRECCIONES WHERE radi_nume_radi = $rad_salida ORDER BY SGD_DIR_TIPO ASC";
						 $rsD = $db->query($isql);
             if (!$rsD->EOF) {
                $sgd_dir_nombreCompleto =  trim($rsD->fields['NOMBRE_COMPLETO']);
                $sgd_dir_direccion = trim($rsD->fields['SGD_DIR_DIRECCION']);
                $muni_codi = trim($rsD->fields['MUNI_CODI']);
                $dpto_codi = trim($rsD->fields['DPTO_CODI']);
             }
						 include_once "$ruta_raiz/jh_class/funciones_sgd.php";
						 $a = new LOCALIZACION($dpto_codi, $muni_codi, $db);
             $dpto_nombre_us1 = $a->departamento;
             $muni_nombre_us1 = $a->municipio;

						 $ra_asun = $asu;
						 $radicado_p = $radPadre;
						 $anoRadicado = substr($rad_salida, 0,4);
						 $secuenciaRadicado = substr(substr($rad_salida, -7),0,6);
						 fputs($fp, "archivoInicial=$linkArchSimple" . "\n");
            fputs($fp, "archivoFinal=$archivoFinal" . "\n");
            fputs($fp, "<Radicado>=$rad_salida\n");
            fputs($fp, "<USUARIO>=$nombret_us1_u\n");
            fputs($fp, "<SGD_CIU_DIRECCION>=$sgd_dir_direccion\n");
            fputs($fp, "<DPTO_NOMB>=$dpto_nombre_us1\n");
            fputs($fp, "<MUNI_NOMB>=$muni_nombre_us1\n");
            fputs($fp, "<NOMBRE_DE_LA_EMPRESA>=$nombret_us3_u\n");
            fputs($fp, "*DOC_FALTA*=$docsF\n");
            fputs($fp, "*RAD_E_PADRE*=$radicado_p\n");
            fputs($fp, "RAD_E_PADRE=$radicado_p\n");
            fputs($fp, "*CTA_INT*=$cuentai\n");
            fputs($fp, "CTA_INT=$cuentai\n");
            fputs($fp, "RAD_GUIONES=$radGuiones\n");
            fputs($fp, "*ASUNTO*=$ra_asun\n");
            fputs($fp, "*F_RAD_E*=$fecha_e\n");
            fputs($fp, "*SAN_FECHA_RADICADO*=$fecha_e\n");
            fputs($fp, "*RA_ASUN*=$ra_asun\n");
            fputs($fp, "RA_ASUN=$ra_asun\n");
            fputs($fp, "*NOM_R*=$sgd_dir_nombreCompleto\n");
            fputs($fp, "NOM_R=$sgd_dir_nombreCompleto\n");
            fputs($fp, "*DIR_R*=$sgd_dir_direccion\n");
            fputs($fp, "DIR_R=$sgd_dir_direccion\n");
            fputs($fp, "*DEPTO_R*=$dpto_nombre_us1\n");
            fputs($fp, "DEPTO_R=$dpto_nombre_us1\n");
            fputs($fp, "*MPIO_R*=$muni_nombre_us1\n");
            fputs($fp, "MPIO_R=$muni_nombre_us1\n");
            fputs($fp, "*TEL_R*=$telefono_us1\n");
            fputs($fp, "TEL_R=$telefono_us1\n");
            fputs($fp, "*MAIL_R*=$mail_us1\n");
            fputs($fp, "MAIL_R=$mail_us1\n");
            fputs($fp, "*DOC_R*=$cc_documentous1\n");
            fputs($fp, "DOC_R=$cc_documentous1\n");
            fputs($fp, "*NOM_P*=$nombret_us2_u\n");
            fputs($fp, "NOM_P=$nombret_us2_u\n");
            fputs($fp, "*DIR_P*=$direccion_us2\n");
            fputs($fp, "DIR_P=$direccion_us2\n");
            fputs($fp, "*DEPTO_P*=$dpto_nombre_us2\n");
            fputs($fp, "DEPTO_P=$dpto_nombre_us2\n");
            fputs($fp, "*MPIO_P*=$muni_nombre_us2\n");
            fputs($fp, "MPIO_P=$muni_nombre_us2\n");
            fputs($fp, "*TEL_P*=$telefono_us1\n");
            fputs($fp, "TEL_P=$telefono_us1\n");
            fputs($fp, "*MAIL_P*=$mail_us2\n");
            fputs($fp, "*DOC_P*=$cc_documento_us2\n");
            fputs($fp, "*F_RAD_S*=$fecha_hoy_corto\n");
            fputs($fp, "F_RAD_S=$fecha_hoy_corto\n");
            fputs($fp, "*RAD_E*=$radicado_p\n");
            fputs($fp, "RAD_E=$radicado_p\n");
            fputs($fp, "*SAN_RADICACION*=$radicado_p\n");
            fputs($fp, "*SECTOR*=$sector_nombre\n");
            fputs($fp, "*NRO_PAGS*=$radi_nume_hoja\n");
            fputs($fp, "*DESC_ANEXOS*=$radi_desc_anex\n");
            fputs($fp, "*F_HOY_CORTO*=$fecha_hoy_corto\n");
            fputs($fp, "F_HOY_CORTO=$fecha_hoy_corto\n");
            fputs($fp, "*F_HOY*=$fecha_hoy\n");
            fputs($fp, "F_HOY=$fecha_hoy\n");
            fputs($fp, "*NUM_DOCTO*=$secuenciaDocto\n");
            fputs($fp, "*F_DOCTO*=$fechaDocumento\n");
            fputs($fp, "*F_DOCTO1*=$fechaDocumento2\n");
            fputs($fp, "*FUNCIONARIO*=$usua_nomb\n");
            fputs($fp, "*LOGIN*=$krd\n");
            fputs($fp, "LOGIN=$krd\n");
            fputs($fp, "*DEP_NOMB*=$dependencianomb\n");
            fputs($fp, "DEP_NOMB=$dependencianomb\n");
            fputs($fp, "*CIU_TER*=$terr_ciu_nomb\n");
            fputs($fp, "*DEP_SIGLA*=$dep_sigla\n");
            fputs($fp, "DEP_SIGLA=$dep_sigla\n");
            fputs($fp, "*DIR_TER*=$terr_direccion\n");
            fputs($fp, "*EXPEDIENTE*=$expRadi\n");
            fputs($fp, "*NUM_EXPEDIENTE*=$expRadi\n");
            fputs($fp, "NUM_EXPEDIENTE=$expRadi\n");
            fputs($fp, "*DIGNATARIO*=$otro_us1\n");
            fputs($fp, "*DEPE_CODI*=$dependencia\n");
            fputs($fp, "DEPE_CODI=$dependencia\n");
            fputs($fp, "*DEPENDENCIA*=$dependencia\n");
            fputs($fp, "*DEPENDENCIA_NOMBRE*=$dependencia_nombre\n");
            fputs($fp, "DEPENDENCIA_NOMBRE=$dependencia_nombre\n");
            fputs($fp, "*F_RAD*=$fecha_hoy_corto\n");
            fputs($fp, "F_RAD=$fecha_hoy_corto\n");
            fputs($fp, "*RAD_S*=$rad_salida\n");
            fputs($fp, "RAD_BARRAS=*$rad_salida*\n");
            fputs($fp, "RAD_S=$rad_salida\n");
            fputs($fp, "*DEPTO_R*=$dpto_nombre_us1\n");
            fputs($fp, "DEPTO_R=$dpto_nombre_us1\n");
            fputs($fp, "*MPIO_R*=$muni_nombre_us1\n");
            fputs($fp, "MPIO_R=$muni_nombre_us1\n");
            fputs($fp, "*RAD_ASUNTO*=$ra_asun\n");
            fputs($fp, "RAD_ASUNTO=$ra_asun\n");
            fputs($fp, "*LOGINORFEO*=$krd\n");
            fputs($fp, "*DIR_R*=$sgd_dir_direccion\n");
            fputs($fp, "*DEPENDENCIAORFEO*=$dependencia\n");
            fputs($fp, "DEPENDENCIAORFEO=$dependencia\n");
            fputs($fp, "*DEPE_CODI*=$dependencia\n");
            fputs($fp, "DEPE_CODI=$dependencia\n");
            fputs($fp,"CCNRO_BORR=$numBorrador\n");
			fputs($fp,"CCF_DOCTO1=$usuVoBo\n");
			fputs($fp, "*SECUENCIA_RADICADO*=$secuenciaRadicado\n");
			fputs($fp, "*ANO_RADICADO*=$anoRadicado\n");
			fputs($fp, "SECUENCIA_RADICADO=$secuenciaRadicado\n");
			fputs($fp, "ANO_RADICADO=$anoRadicado\n");


						 for ($i_count=0;$i_count<count ($campos);$i_count++){
							fputs ($fp,trim($campos[$i_count])."=".trim($datos[$i_count])."\n");
						}
						 fclose($fp);
						$fp = fopen("$ruta_raiz/bodega/masiva/$archInsumo", 'r');
						if ($fp) {
							$contenidoCSV = file("$ruta_raiz/bodega/masiva/$archInsumo");
							fclose($fp);
						} else {
							echo "<br><b>No hay acceso para crear el archivo $archInsumo <b>";
							exit();
						}
						$accion = false;
						$docx = new OoXml();
						$archivoACargar = str_replace('../', '../', $linkarchivo_grabar);
						$docx->cargarOdt("$archivoACargar", $nombrearchivo);
						$docx->setWorkDir(WORKDIR);
						$accion = $docx->abrirOdt();
						//$docx->debug = true;
						if (!$accion) {
							die("<CENTER><table class=borde_tab><tr><td class=titulosError>Problemas en el servidor abriendo archivo DOCX para combinaci&oacute;n.</td></tr></table>");
						}
						$docx->cargarContenido();
						//Se recorre el archivo de insumo
						foreach ($contenidoCSV as $line_num => $line) {
							if ($line_num > 1) { //Desde la linea 2 hasta el final del archivo de insumo estan los datos de reemplazo
								$cadaLinea = explode("=", $line);
								$cadaVariable[$line_num - 2] = $cadaLinea[0];
								$cadaValor[$line_num - 2] = $cadaLinea[1];
							}
						}
						$tipoUnitario = '1';
						if ($vp == "s") {
							$linkarchivo_grabar = str_replace("bodega/", "", $linkarchivotmp);
							$linkarchivo_grabar = str_replace("./", "", $linkarchivo_grabar);
							$docx->setVariable($cadaVariable, $cadaValor);
							$archivoDefinitivo = $odt->salvarCambios(null, $linkarchivo_grabar, '1');
						} else {
              $linkarchivo_grabar = str_replace("bodega/", "", $linkarchivo_grabar);
							$docx->setVariable($cadaVariable, $cadaValor);
							$linkarchivo_grabar = str_replace("..", "", $linkarchivo_grabar);
							$docx->salvarCambios(null, $linkarchivo_grabar, '1');
						}

						$db->conn->CommitTrans();
						$docx->borrar();
					}
					// echo "<br>  lugar: ".getcwd()."<br> ";
					chdir($ABSOL_PATH);

					 rewinddir();
           // echo "<br>  lugar: ".getcwd()."<br>";

          if ($paFirDig == 1) {
            $dirBod = "bodega/";
            include "include/convierteWordAPdf.php";
            // include($dirBod."include/convierteWordAPdf.php");
            $isqlH = "update RADICADO set RADI_NUME_HOJA = 1
                      where RADI_NUME_RADI = $rad_salida";
            $rsH = $db->query($isqlH);
          }elseif($paFirDig == 2){
						$dirBod = "bodega/";
            include "include/convierteWordAPdf.php";
            // include($dirBod."include/convierteWordAPdf.php");
            $isqlH = "update RADICADO set RADI_NUME_HOJA = 1
                      where RADI_NUME_RADI = $rad_salida";
            $rsH = $db->query($isqlH);

					}else
			{
				$pathFinal = $dano . "/" . $depCrea . "/docs/". $pathFinal;
			}

/*
          if ($paFirDig == 1) {
              if($firmaRadicador == "true") {
                // Si el usuario que radica para firma mec�nica es el firmante llama procedimiento de firma mec�nica
                if(!$clavefm) {
                  ?>
                  <script>
                    alert("Antes de oprimir el boton radicar con firma mecanica, debe digitar su clave de firma mecanica. Este radicado no quedo firmado, para firmarlo busquelo en su bandeja Firma mecanica");
                  </script>
                  <?php
                }else {
                  $radicadoP = $nurad;
                  $desdeRadica = 1;
                  include("../../../firmar.php");
                  if($totalFirmas == 1) {
                  				// Aqu� Inicia proceso de conversion a pdf 23 de Agosto de 2019
                    $dirBod = "../../";
                    include("../../../include/convierteWordAPdf.php");
                    $isqlH = "update RADICADO set RADI_NUME_HOJA = 1
                    where RADI_NUME_RADI = $rad_salida";
                    $rsH = $db->query($isqlH);
                  }
                }
              }
            }
*/

			$isql = "UPDATE RADICADO SET RADI_PATH = '$pathFinal' WHERE RADI_NUME_RADI = $nurad ";
			$rs=$conexion->query($isql);

	}		// cierra el else de $noRad=="-1"



// echo getcwd();
// $us='LUHU';
// $pw= 'XUzTCpcRtV';
// $cc= '1015455511';
// $pin= '17399490';
if($paFirDig == 2){
	$pathArc= $ABSOL_PATH.'bodega'.$pathFinal;
	include	 './firma/firmaUsuUpme.php';

	// $pdf_base64 = "base64pdf.txt";
	//Get File content from txt file
	// $pdf_base64_handler = fopen($pdf_base64,'r');
	// $pdf_content = fread ($pdf_base64,filesize($pdf_base64));
	// fclose ($pdf_base64_handler);
	//Decode pdf content


	if($pdf_base64){

		$pdf_decoded = base64_decode ($pdf_base64);
		$pdf = fopen ($pathArc,'w');
		fwrite ($pdf,$pdf_decoded);
		fclose ($pdf);
		echo "<br><center><h3>Este Radicado ha sido firmado Digitalmente</h3></center>";
	}else{

		?>

		<center>
		  <br>
			<input type='button' name='FirmaDigital' class="btn btn-success" id="btnFirmaUpme" value='Intentar de Nuevo'
			onClick="muestra_oculta('divFirmaDigital')" >
		</center>
		<?php
	}
}

// echo 'Done';
?>


<?php
// if($us){
	//   Esto es un codigo para generar la firma digital por medio de un archivo .jar

// 	$pathJar= $ABSOL_PATH.'firma/AllInOneJar.jar';
// 	echo "<br>antes de ejecutar, el path es:  $pathFinal<br>";
// 	echo "<br>$pathJar<br>";
// 	$pathArc= $ABSOL_PATH.'bodega'.$pathFinal;
// 	echo "$pathArc";
//
// 	#--tipodocumento 1 = cedula de ciudadania
// 	shell_exec('ulimit -n 10000');
// 	$comando = <<<EOT
// 	java -jar $pathJar --login $us --password $pw --documento $cc --pinfirma $pin --tipodocumento 1 --formatoentrada archivo --formatosalida archivo --entrada $pathArc --salida $pathArc --tsa false --test true
// 	EOT;
// 	echo "<br>$comando<br>";
// 	$salida = shell_exec($comando);
// 	echo "<pre>$salida</pre>";
// 	echo "<br>us= $us pw= $pw cc $cc pin $pin<br>";
// }
?>

<script type="text/javascript">

    // Muestra las imagenes de los radicados
    function funlinkArchivo(numrad, rutaRaiz){
        var nombreventana = "linkVistArch";
        var url           = rutaRaiz + "/linkArchivo.php?<?php echo session_name()."=".session_id()?>"+"&numrad="+numrad;
        var ventana       = window.open(url,nombreventana,'scrollbars=1,height=50,width=250');
        //setTimeout(nombreventana.close, 70);
        return;
    }


</script>

<div id="divFirmaDigital" class="container">
	<form method="post" name="formulario" action="../firma/firmarDigitalAux.php">
		 <div class="row">


 		 	<input type="hidden" name="nurad" value="<?=$nurad?>">
			<input type="hidden" name="absol_path" value="<?=$ABSOL_PATH?>">
			<input type="hidden" name="path_final" value="<?=$pathFinal?>">

			<input type=hidden name='documento' title='documento' id='documento' placeholder="Documento" value="<?= $usua_doc?>" size=15 >

			<div class="col-sm-4">
				<input type=text name='pin' title='pin'  id='pin' placeholder="Pin"  size=15  >
			</div>
			<div class="col-sm-1">
				<center>
						<p>
						<input type="submit" />
					</p>
				</center>
			</div>
		 </div>
	 </form>
		 <br>
</div>

<center>
  <br>
  <Input type = "button" value = "Cerrar" onclick = "window.close ()" >
</center>

</body>
</html>
