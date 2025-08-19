<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Radicaci&oacute;n de Borradores</title>
<link rel="stylesheet" href="../estilos/orfeo.css" type="text/css">
</head>
<body>

<script>
 // Muestra las imagenes de los radicados
 function funlinkArchivo(numrad, rutaRaiz){
        var nombreventana = "linkVistArch";
        var url           = rutaRaiz + "/linkArchivo.php?&numrad="+numrad;
        var ventana       = window.open(url,nombreventana,'scrollbars=1,height=50,width=250');
        //setTimeout(nombreventana.close, 70);
        return;
    }
</script>


<?php



// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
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


$reload = $_POST["reload"];
$reloadSession = $_SESSION["num_reload"];
// echo "$reload ---> ";
// var_dump($reloadSession);
$dirActual = getcwd();


// echo ">>>> $addFirma";
// die;


if($reloadSession[$reload]["num"]==$numBorrador){
	echo "El radicado: ";
	echo $reloadSession[$reload]["borrador"];
	echo " ya ha sido generado.";
	
	die();
}else{	
	$num_reload[$reload]["num"]=$numBorrador;
	$_SESSION["num_reload"]=$num_reload;
	
}


$ruta_raiz = "..";

if (!$usua)	$usua=$krd;
include_once "$ruta_raiz/include/db/ConnectionHandler.php";
if (!$ent)	$ent= substr(trim($numrad),strlen($numrad)-1,1);
$nombreTp3 = $tip3Nombre[3][$ent];
if (!$db)	$db = new ConnectionHandler($ruta_raiz);
define('ADODB_ASSOC_CASE', 1);
$sqlFechaHoy=$db->conn->DBTimeStamp(time());
$dbAux = new ConnectionHandler($ruta_raiz);
$dbAux->conn->SetFetchMode(ADODB_FETCH_NUM);
$dbAux->conn->SetFetchMode(ADODB_FETCH_ASSOC);
$db->conn->SetFetchMode(ADODB_FETCH_NUM);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
//$db->conn->debug = true;
$conexion = & $db;
$rowar=array();
$mensaje="";
error_reporting(7);
	$isql ="select count(*) as NROFIRMAS from SGD_FIRM_FIRMANTES a
			where a.anex_codigo='$numBorrador' AND TIPO_SOLICITUD IN(2,3)";
	$rsFir=$db->query($isql);
	$i_firmas = 0;
	$i_firmas = $rsFir->fields["NROFIRMAS"];
	if($i_firmas==0) {
		die ("<span class='titulosError'><center>No puede radicar el borrador porque no ha grabado firmante(s)");
		return;
	}

	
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
	

	$isql = "SELECT * from SGD_BORR_BORRADOR 
			where BORR_NUME_BORR = $numBorrador ";
	$rs=$db->conn->query($isql);
	
	
	if (!$rs->EOF) {
			$cod_usua_crea = $rs->fields["BORR_USUA_CREA"];
			$cod_depe_crea = $rs->fields["BORR_DEPE_CREA"];
			$nivel_acceso_aux = $rs->fields["BORR_ACCESO"];
			
			switch ($nivel_acceso_aux) {
				case 'Publico':
					$nivel_acceso = 0;
					break;
				case 'Reservado':
					$nivel_acceso = 1;
					break;
				case 'Clasificado':
					$nivel_acceso = 2;
					break;
			}
			
			$modo_envio = $rs->fields["BORR_MODO_ENVIO"];
			
			//****************************************** */
			//******Tipo radicacion */
		
				
				if ($rs->fields["BORR_NUM_DESTINOS"] == 0) {
					echo "<center><b><span class='titulosError'> No puede radicar porque no ha grabado destinos </span></b></center>";
					return;
				}else {
						$BORR_PATH_BORR = $rs->fields["BORR_PATH_BORR"];
						$ArchiBorrador = strtolower(end(explode("/", $BORR_PATH_BORR)));
						$Extension = end(explode(".", $ArchiBorrador));
						if ($Extension!="docx") {
							echo "<center><b><span class='titulosError'> No puede radicar porque el archivo no est� en formato docx </span></b></center>";
							return;
						}

				}
		

	}

	include "$ruta_raiz/include/tx/Tx.php";
	include("$ruta_raiz/include/tx/Radicacion.php");
	include("$ruta_raiz/class_control/Municipio.php");
	require_once("$ruta_raiz/include/tx/Expediente.php");

	$hist = new Historico($db);
	$Tx = new Tx($db);
	$objExpediente = new Expediente($db);		// Objeto expediente
	$expRadi = $objExpediente->consulta_exp($radPadre);

	$ent = $tpradic;   //OJO Este valor debe pasar de la pagina anterior segun sea radicacion de salida = 1 o memorando = 3
	$carp_codi =$ent;
	$carp_per = "0";

	//$db->conn->debug = true;	
	// echo "radP: ".$radPadre;

	$isql = "SELECT r.num_alfresco
					from radicado r
					WHERE r.radi_nume_radi = $radPadre";
			
	// echo "sql $isql";
	
	$rsR = $db->query($isql);
	if (!$rsR->EOF) { 
		$rad_alfresco  =  $rsR->fields["NUM_ALFRESCO"];
	}


	if($radPadre) {
		$radicadopadre = $radPadre;
		$tpRadicado = 0;
	}else $tpRadicado = 1;

	// Modo de Envio desde borradores:
	$med = $modo_envio;
	
 	$radi_usua_actu = $usuCrea;
	$coddepe = ltrim(substr($numBorrador,4,$digitosDependencia),"0");
	$dano = substr($numBorrador,0,4);
 	$usuActual = $radi_usua_actu;
	$depActual = $coddepe;
	/*if($radPadre and $ent==1) { //Se deja para validacion con variable $entidad_depsal 
	 	$usuActual = 1;
		$depActual = 999;
	}*/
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
	$rad->radiFechOfic =  date("Y/m/d");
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
	$rad->nivelRad     =$nivel_acceso;
	$rad->ra_asun = htmlspecialchars(stripcslashes($asu)); // HLP Este si sirve? Para radicar se utiliza la variable $rad->raAsun (linea 1342)
	$rad->radiPath = 'null';
	if (strlen(trim($aplintegra)) == 0)  $aplintegra = "0";
	$rad->sgd_apli_codi = $aplintegra;
	$rad->origen = "BORRADOR";
	$codTx = 2;
	$flag = 1;
	if($radicado){
		//si viene el radicado no generara un nuevo radicado
	
		$noRad = $radicado;
		
		// $isql = "SELECT r.num_alfresco
		// 			from radicado r
		// 			WHERE r.radi_nume_radi = $radicado";
			
		// $rsR = $db->query($isql);
		// if (!$rsR->EOF) { 
		// 	$numradalfresco  =  $rsR->fields["NUM_ALFRESCO"];
		// }
		//$numradalfresco = "3-2021-000189";
	}else{
		$noRad = $rad->newRadicado($ent, $tpDepeRad[$ent]);
	}
	// echo "<<<<<<<<<<<<$addFirma";
	// var_dump($addFirma);
	if ($noRad=="-1")  {
				die("<hr><b><font color=red><center>Error no genero un Numero de Secuencia o Inserto el radicado<br>SQL </center></font></b><hr>");
	}else if ($addFirma!='1') {

		

		// $db->conn->debug = true;
		$formatfecha = "'". date('d-m-Y H:i:s')."' ,'dd-mm-yyyy hh24:mi:ss'";
		$isql = "UPDATE SGD_FIRM_FIRMANTES
				 set RADI_NUME_RADI=$noRad
  				 where ANEX_CODIGO = '$numBorrador'
					  ";
		$rs2=$db->query($isql);
		
		//SI ES RADICADO DE SALIDA O MEMORANDO

			
			if(!$radPadreeeee) {   // Para pruebas elimino opcion de anexos en el padre.

				
						$rad_salida = $noRad;
						$radicadosSel[0] = $noRad;
						$hist->insertarHistorico($radicadosSel,  $dependencia , $codusuario, $coddepe, $radi_usua_actu, " ", $codTx);
						if (isset($expRadi) && $expRadi!=0)
								$resultadoExp = $objExpediente->insertar_expediente($expRadi,$noRad,$dependencia,$codusuario,$usua_doc);
						$nurad = $noRad;
						$isql = "UPDATE SGD_BORR_BORRADOR SET BORR_RADICADO =  $nurad, BORR_BORRADO=1  WHERE BORR_NUME_BORR = $numBorrador";
						$rs=$conexion->query($isql);
						
						//SI ES RADICADO DE SALIDA O MEMORANDO
						
							$isql = "select * from SGD_DIRB_DRECCIBORR where RADI_NUME_RADI = $numBorrador order by sgd_dir_tipo";
							$cTipos = 0;
							$isqlB = "";
							$rs=$db->conn->query($isql);


							if($radicado){
											
								$isql_d = "DELETE from SGD_DIR_DRECCIONES where
								radi_nume_radi = $radicado";
								$borrando=$db->conn->query($isql_d);
							
							}

						
						// Inserta direcciones en SGD_DIR_DRECCIONES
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
									$SGD_DOC_FUN = trim($rs->fields["SGD_DOC_FUN"]) ;
									$SGD_TRD_CODIGO = $rs->fields["SGD_TRD_CODIGO"] ;
									$SGD_DIR_TDOC = $rs->fields["SGD_DIR_TDOC"] ;
									$SGD_DIR_DOC = $rs->fields["SGD_DIR_DOC"] ;
									$ID_PAIS = $rs->fields["ID_PAIS"] ;
									$ID_CONT = $rs->fields["ID_CONT"] ;
									$SGD_DIR_TIPO = $rs->fields["SGD_DIR_TIPO"] ;
									$SGD_DIR_NOMREMDES = $rs->fields["SGD_DIR_NOMBRE"] ." ". $rs->fields["SGD_DIR_APELLIDO"];
									$SGD_DIR_NOMBRE = $rs->fields["SGD_DIR_NOMBRE"] ;
								
									//if (strlen(trim($SGD_DOC_FUN)) > 0 and $SGD_DOC_FUN <> '0' and $SGD_DOC_FUN != 0)
										//$isqlB = "select USUA_DOC,USUA_NOMB as DESTINATARIO, USUA_NOMB AS NOMBRE from usuario where USUA_DOC = '$SGD_DOC_FUN' ";
									//if ($isqlB) $rsB=$db->conn->query($isqlB);
									//if (!$rsB->EOF ) {
										//echo "haaaaaaaaaaaaada $SGD_DOC_FUN a";
										//$SGD_DIR_NOMREMDES = $rsB->fields["DESTINATARIO"] ;
										//$SGD_DIR_NOMBRE = $rsB->fields["NOMBRE"] ;
									//}
									
									
									if ($cTipos == 1)  {
											$SGD_DIR_TIPO = 1;
									} else  {
											$SGD_DIR_TIPO = 700 + $cTipos - 1;
									}
									//$db->conn->debug = true;
									//$nextval=$conexion->nextId("sec_dir_direcciones");
									//$nextval=$conexion->nextId("sgd_dir_drecciones_id_seq");   echo "nextval " . $nextval;
									$nextval = $db->nextId("sec_dir_drecciones");
									//$db->conn->debug = true;
									if ($nextval==-1)
									{
										echo "<span class='etextomenu'>No se encontro la secuencia sec_dir_direccionesborr ";
									} else {


											$isql = "insert into SGD_DIR_DRECCIONES(SGD_DIR_CODIGO, SGD_DIR_NOMREMDES, SGD_DIR_DOC, DPTO_CODI, MUNI_CODI,
											id_pais, id_cont, SGD_DOC_FUN, SGD_OEM_CODIGO, SGD_CIU_CODIGO, SGD_ESP_CODI, RADI_NUME_RADI, SGD_SEC_CODIGO,
											SGD_DIR_DIRECCION, SGD_DIR_TELEFONO, SGD_DIR_MAIL, SGD_DIR_TIPO, SGD_ANEX_CODIGO, SGD_DIR_NOMBRE, SGD_TRD_CODIGO)
											values ($nextval, '$SGD_DIR_NOMREMDES', '$SGD_DIR_DOC', $DPTO_CODI, $MUNI_CODI, $ID_PAIS, $ID_CONT,
											'$SGD_DOC_FUN', $sgd_oem_codigo, $SGD_CIU_CODIGO, $SGD_ESP_CODI, $nurad, 0,'$SGD_DIR_DIRECCION', '$SGD_DIR_TELEFONO',
											'$SGD_DIR_MAIL',$SGD_DIR_TIPO, $SGD_ANEX_CODIGO, '$SGD_DIR_NOMBRE', $SGD_TRD_CODIGO)";
											$rsg=$conexion->query($isql);
											
											if (!$rsg){
													die ("<span class='etextomenu'>250 No se ha podido actualizar la informacion de SGD_DIR_DRECCIONES </span>$isql ");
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
									//$db->conn->debug = true;
									$rs->MoveNext();
							}
							$ArchiBorrador = strtolower(end(explode("/", $BORR_PATH_BORR)));
							$Extension = end(explode(".", $ArchiBorrador));
						

						// inserta into ANEXOS
						if ($cTipos > 0) {  //grabar en la tabla ANEXOS
							$formatfecha = "'". date('d-m-Y H:i:s')."' ,'dd-mm-yyyy hh24:mi:ss'";
							$isql = "select * from SGD_DIR_DRECCIONES where RADI_NUME_RADI = $nurad order by sgd_dir_tipo";
							$cAnex = 0;
							$rs=$db->conn->query($isql);
							while (!$rs->EOF) {
									$cAnex++;
									$anexo = str_pad($cAnex, 5, "0", STR_PAD_LEFT);
									$anex_codigo = $nurad . $anexo;
									$anex_radi_nume = $nurad ;
									if ($cAnex == 1)  {
											if($Extension=="doc") $anex_tipo = 1; elseif($Extension=="docx") $anex_tipo = 24;
											$anex_nomb_archivo = "1" . $nurad . "_00001." . $Extension ;
											$anex_salida = 1;
											$sgd_rem_destino = 1;
											$sgd_dir_tipo = 1;
											$anex_depe_creador = $depCrea;
											$sgd_trad_codigo = 1;
											$anex_desc = $asu;
											$anex_fech_anex = "to_date($formatfecha)";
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
											$anex_fech_anex = "null";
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
										$anex_salida, $radi_nume_salida, to_date ($formatfecha), $anex_estado, $sgd_rem_destino, $sgd_dir_tipo, $anex_depe_creador,
										$anex_fech_anex, $sgd_trad_codigo, '$anex_creador', '$anex_desc')";
									if($cAnex==1) $rsg=$conexion->query($isql);
									/*
									if($paFirDig != 1) {
										$pathFinal = $anex_nomb_archivo;
										$isql = "UPDATE ANEXOS
												set ANEX_ESTADO = 3
												where RADI_NUME_SALIDA = $noRad ";
										$rsAnex=$db->query($isql);
									}  */

									if($tpradic == 3) {
										$isql = "UPDATE ANEXOS
												set ANEX_ESTADO = 4
												where RADI_NUME_SALIDA = $nurad ";
										$rsAnex=$db->query($isql);
									}  

									$rs->MoveNext();
							}
							$dano2 = substr($nurad,0,4);
							$archOrigen1 = "../bodega/" . $dano . "/" . $depCrea . "/docs/"  . $ArchiBorrador ;
							$archDestino1 = "../bodega/" . $dano2 . "/" . $depCrea . "/docs/1".$nurad ."_00001." . $Extension;
							if(!copy($archOrigen1, $archDestino1) )
							if(file_exists($archOrigen1))
							{
								if(unlink($archOrigen1)) {   }
							}
							

							
							$isql = "SELECT anex_numero from anexos a where anex_radi_nume =$nurad order by anex_numero desc";
							$rs=$conexion->query($isql);
							if($rs->fields["ANEX_NUMERO"]){
								$cAnex=$rs->fields["ANEX_NUMERO"];
							}

							// var_dump($cAnex);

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
											$anex_fech_anex = "null";
											$anex_numero = $cAnex;
											$isql = "insert into ANEXOS(ANEX_CODIGO,ANEX_RADI_NUME,ANEX_TIPO,ANEX_SOLO_LECT,ANEX_NUMERO,ANEX_NOMB_ARCHIVO,ANEX_BORRADO,
											ANEX_ORIGEN, ANEX_SALIDA, RADI_NUME_SALIDA, ANEX_RADI_FECH, ANEX_ESTADO, SGD_REM_DESTINO, SGD_DIR_TIPO, ANEX_DEPE_CREADOR,
											ANEX_FECH_ANEX, SGD_TRAD_CODIGO, ANEX_CREADOR, ANEX_DESC)
											values( $anex_codigo, $anex_radi_nume,  $anex_tipo, '$anex_solo_lect', $anex_numero, '$anex_nomb_archivo', '$anex_borrado', $anex_origen,
											$anex_salida, NULL, NULL, 0, $sgd_rem_destino, $sgd_dir_tipo, $anex_depe_creador,
											$anex_fech_anex, $sgd_trad_codigo, '$anex_creador', '$anex_desc')";
											$rsg=$conexion->query($isql);
											$archOrigen = "../bodega/" . $dano . "/" . $depCrea . "/docs/"  . $nomb_archivoanexo;
											$archDestino = "../bodega/" . $dano2 . "/" . $depCrea . "/docs/" .$anex_nomb_archivo;
											if(!copy($archOrigen, $archDestino) ) echo "NO COPIO el archivo anexo $anex_numero orig $archOrigen dest $archDestino ";
											if(file_exists($archOrigen))
											{
												if(unlink($archOrigen)) {   }
											}

											// echo "el sql de insert into anexos: $isql";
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


						if($radicado){
										
							$isql_d = "DELETE from SGD_DIR_DRECCIONES where
							radi_nume_radi = $radicado";
							$rs_delete=$db->conn->query($isql_d);
							
							}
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
								$SGD_DOC_FUN = $rs->fields["SGD_DOC_FUN"] ;
								$SGD_TRD_CODIGO = $rs->fields["SGD_TRD_CODIGO"] ;
								$SGD_DIR_TDOC = $rs->fields["SGD_DIR_TDOC"] ;
								$SGD_DIR_DOC = $rs->fields["SGD_DIR_DOC"] ;
								$ID_PAIS = $rs->fields["ID_PAIS"] ;
								$ID_CONT = $rs->fields["ID_CONT"] ;
								$SGD_DIR_TIPO = $rs->fields["SGD_DIR_TIPO"] ;
								$SGD_DIR_NOMREMDES = $rs->fields["SGD_DIR_NOMBRE"] ." ". $rs->fields["SGD_DIR_APELLIDO"];
								$SGD_DIR_NOMBRE = $rs->fields["SGD_DIR_NOMBRE"] ;

								// $SGD_DIR_DIRECCION = htmlentities($SGD_DIR_DIRECCION);
																
								if (strlen(trim($SGD_DOC_FUN)) > 0 and $SGD_DOC_FUN <> '0' )  $isqlB = "select USUA_DOC,USUA_NOMB as DESTINATARIO from usuario where USUA_DOC = '$SGD_DOC_FUN' ";
								if ($isqlB) $rsB=$db->conn->query($isqlB);
								if (!$rsB->EOF) {
									$SGD_DIR_NOMREMDES = $rsB->fields["DESTINATARIO"] ;
									$SGD_DIR_NOMBRE = $rsB->fields["NOMBRE"] ;
								}
								// if ($cTipos == 1)  {
								// 		$SGD_DIR_TIPO = 1;
								// } else  {
								// 		$SGD_DIR_TIPO = 700 + $cTipos - 1;
								// }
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
						// echo ">>>>>". $Extension;
						if ($cTipos > 0) {  //grabar en la tabla ANEXOS
							$formatfecha = "'". date('d-m-Y H:i:s')."' ,'dd-mm-yyyy hh24:mi:ss'";

							$cAnexPadre = 1;
							$isql = "select * from SGD_DIR_DRECCIONES where RADI_NUME_RADI = $nurad order by sgd_dir_tipo";
							$cAnex = 0;
							$rs=$db->conn->query($isql);
							while (!$rs->EOF) {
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
											$anex_fech_anex = "to_date($formatfecha)";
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
											$anex_fech_anex = "null";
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
										$anex_salida, $radi_nume_salida, to_date ($formatfecha), $anex_estado, $sgd_rem_destino, $sgd_dir_tipo, $anex_depe_creador,
										$anex_fech_anex, $sgd_trad_codigo, '$anex_creador', '$anex_desc')";
									echo "Anexo No:".$cAnex . "<br>";
									if($cAnex==1){

										//$conexion->debug = true;
										$rsg=$conexion->query($isql);
									}
									$nombrearchivoR = $anex_nomb_archivo;
									/*
									if($paFirDig != 1) {
										$isql = "UPDATE ANEXOS
												set ANEX_ESTADO = 3
												where RADI_NUME_SALIDA = $noRad ";
										$rsAnex=$db->query($isql);
									}  */	
									if($tpradic == 3) {
										$Anexsql = "UPDATE ANEXOS
												set ANEX_ESTADO = 4
												where RADI_NUME_SALIDA = $nurad ";
										$rsAnex=$db->query($Anexsql);
									}  		
									
									$rs->MoveNext();
							}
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
											$anex_fech_anex = "to_date($formatfecha)";
											$anex_numero = $cAnexPadre;
											$isql = "insert into ANEXOS(ANEX_CODIGO,ANEX_RADI_NUME,ANEX_TIPO,ANEX_SOLO_LECT,ANEX_NUMERO,ANEX_NOMB_ARCHIVO,ANEX_BORRADO,
											ANEX_ORIGEN, ANEX_SALIDA, RADI_NUME_SALIDA, ANEX_RADI_FECH, ANEX_ESTADO, SGD_REM_DESTINO, SGD_DIR_TIPO, ANEX_DEPE_CREADOR,
											ANEX_FECH_ANEX, SGD_TRAD_CODIGO, ANEX_CREADOR, ANEX_DESC)
											values( $anex_codigo, $anex_radi_nume,  $anex_tipo, '$anex_solo_lect', $anex_numero, '$anex_nomb_archivo', '$anex_borrado', $anex_origen,
											$anex_salida, NULL, to_date ($formatfecha), 0, $sgd_rem_destino, $sgd_dir_tipo, $anex_depe_creador,
											$anex_fech_anex, $sgd_trad_codigo, '$anex_creador', '$anex_desc')";
											$rsg=$conexion->query($isql);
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
			
			$isql = "UPDATE SGD_FIRRAD_FIRMARADS SET RADI_NUME_RADI = $rad_salida
					WHERE borr_nume_borr = $numBorrador";
			$rsU=$db->query($isql);
		

			// if ($addFirma==0){


			/***** INICIO DE COMBINACION DE PLANTILLA WORD *****/
			$directoriobase = "$ruta_raiz/bodega/";
			$linkarchivo = "$ruta_raiz/bodega" . strtolower($BORR_PATH_BORR);
			$ext = strtolower(end(explode(".", $linkarchivo)));
			$nombreArchivo = end(explode("/", $linkarchivo));
			
			
			//$linkarchivotmp=$directoriobase.substr(trim($nombreArchivo),0,4)."/".$cadena."/docs/tmp".$nombreArchivo;
			$linkArchSimple=strtolower($linkarchivo);
			if ($radPadreeeee) {
				$cadena = substr(trim($nombrearchivoR),5,$digitosDependencia);
				$cadena=intval($cadena);
				$linkarchivo_grabar = "../bodega/" . substr(trim($rad_salida),0,4)."/".$cadena."/docs/" .$nombrearchivoR ;
			}else{
				$cadena = substr(trim($nombreArchivo),4,$digitosDependencia); 
				$cadena=intval($cadena);
				$linkarchivo_grabar = "../bodega/" . substr(trim($rad_salida),0,4)."/".$cadena."/docs/" .$nombrearchivo ;
			}

			

			$depCrea = $cadena;
			//echo "<hr> linea 672 archivo grabar-----".$linkarchivo_grabar;
			$isql = "select to_char(radi_fech_radi, 'DD-MM-YYYY') as RADI_FECH_RADI from radicado where radi_nume_radi = $noRad ";
			$rs=$db->conn->query($isql);
		
			if (!$rs->EOF) {
				$fecha_hoy_corto =  $rs->fields["RADI_FECH_RADI"];
			}

			// Aqui comienza la creacion de la imagen del radicado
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

				//MEMORANDOS
				if($tpradic == 1 || $tpradic == 3)
				{
									
				//MODIFICACION DE COMBINACION MULTIPLE DESTINATARIO Y SOLUCION DE CRUXES DE BORRADORES
				$isql = "SELECT * from SGD_DIRB_DRECCIBORR u, MUNICIPIO m, DEPARTAMENTO d
				where SGD_ANEX_CODIGO = '$numBorrador'
				AND u.MUNI_CODI = M.MUNI_CODI 
				AND u.DPTO_CODI = m.DPTO_CODI AND u.DPTO_CODI = d.DPTO_CODI";
				
				$rsF=$db->query($isql);
					

								if($rsF)
								{
									$i=0;
									$data = array();
									
									while(!$rsF->EOF){
										
										$objeto = array(
											
											'sgd_dir_nombre'	 => $rsF->fields["SGD_DIR_NOMBRE"],
											'sgd_dir_apellido'   => $rsF->fields["SGD_DIR_APELLIDO"],        
											'sgd_dir_direccion'  => $rsF->fields["SGD_DIR_DIRECCION"],
											'muni_codi'    		 => $rsF->fields["MUNI_CODI"],
											'dpto_codi'  	     => $rsF->fields["DPTO_CODI"],
											'muni_nombre'		 => $rsF->fields["MUNI_NOMB"],
											'dpto_nombre'		 => $rsF->fields["DPTO_NOMB"],
											'sgd_ciu_codigo'     => $rsF->fields["SGD_CIU_CODIGO"],
											'sgd_dir_doc'        => $rsF->fields["SGD_DIR_DOC"],
											'sgd_dir_mail'       => $rsF->fields["SGD_DIR_MAIL"],                 
											'sgd_dir_telefono'   => $rsF->fields["SGD_DIR_TELEFONO"],                  
											'sgd_tdes_codigo' 	 => $rsF->fields["SGD_TDES_CODIGO"],
											'sgd_oem_codigo'	 => $rsF->fields["SGD_OEM_CODIGO"],
											'sgd_doc_fun'	 	 => $rsF->fields["SGD_DOC_FUN"],
											'sgd_dir_tdoc'		 => $rsF->fields["SGD_DIR_TDOC"],
										);

										$data[$i] = $objeto;
										$i++;
					
									$rsF->MoveNext();
									
									}
								}
								
								if(count($data) > 0)
								{

								//1 - RADICADOS DE SALIDA / CIUDADANOS - EMPRESAS
									if($tpradic == 1)
									{

										$iw=0; //ARRAY COPIAS DESTINATARIOS
										for($i=0; $i< count($data); $i++)
										{
											$sgd_ciu_codigo = $data[$i]["sgd_ciu_codigo"];
											$sgd_tdes_codigo = $data[$i]["sgd_tdes_codigo"];

											$SGD_CIU_NOMBRE 	= $data[$i]["sgd_dir_nombre"];
											$SGD_CIU_APELL1		= $data[$i]["sgd_dir_apellido"];
											$SGD_CIU_DIRECCION  = $data[$i]["sgd_dir_direccion"];
											$SGD_CIU_EMAIL		= $data[$i]["sgd_dir_mail"];
											$SGD_DIR_DOC		= $data[$i]["sgd_dir_doc"];
											$SGD_DIR_TELEFONO	= $data[$i]["sgd_dir_telefono"];
											$SGD_DIR_CARGO		= $data[$i]["sgd_dir_cargo"];
											$MUNI_CODI			= $data[$i]["muni_codi"];
											$DPTO_CODI         	= $data[$i]["dpto_codi"];	
											$MUNI_NOMBRE 		= $data[$i]["muni_nombre"];
											$DPTO_NOMBRE 		= $data[$i]["dpto_nombre"];
											$SGD_DIR_TDOC 		= $data[$i]["sgd_dir_tdoc"];

											//COMBINACION DEL DOCUMENTO
											$tipo_ciu = $SGD_DIR_TDOC;
												
												//EMPRESAS
												if($tipo_ciu == 4)
												{
													
													if($sgd_tdes_codigo == 1 )
													{
														
														$trimNombre =  trim($SGD_CIU_NOMBRE);
														$email 		=   $SGD_CIU_EMAIL;
														$dignatario	= 	$SGD_CIU_APELL1;
														$direccion 	=   $SGD_CIU_DIRECCION;												
														$municipio = trim($MUNI_NOMBRE);
														$municipio =  ucwords(mb_strtolower($municipio ,'UTF-8'));
														$municipio = rtrim($municipio);
														$cargo     = 	$SGD_DIR_CARGO;													
														$dpto 		= trim($DPTO_NOMBRE);

														
														if($dpto!='D.C.'){
															$dpto =  ucwords(mb_strtolower($dpto ,'UTF-8'));
														}
														$destino = " " . $municipio . " " . $dpto ;
														if($dptoDest_r!='D.C.'){
															$dptoDest_r = ucwords(mb_strtolower($dptoDest_r ,'UTF-8'));
														}


														if ($email != '-' && $email!='' && $email!='NULL' && $email!='0'){
															
															$mail_dignatario = "<br>".$email;
															$direccion = $mail_dignatario."<br>".$direccion;
														}
														else{
															$email = '';
														}	

														if ($dignatario!='') {

															// $nombre = ucwords(strtolower($trimNombre))."<br>".$dignatario.$mail_dignatario;
															$nombre = ucwords(strtolower($trimNombre));
															$direccion = $dignatario."<br>".$direccion;
														
														}else{

															$nombre = ucwords(strtolower($trimNombre));
														}
													}
													if($sgd_tdes_codigo == 2 )
													{
														
														$trimNombre = trim($SGD_CIU_NOMBRE);
														$c_email	=  $SGD_CIU_EMAIL;
														$arrayNCopias[$iw] = ucwords(strtolower($trimNombre));
														if ($c_email and $c_email!='') {
															$arrayNCopias[$iw].=' - '." (" .strtolower($c_email).")";
														}
														
														$iw++;

													}

												}
												else{

													if($sgd_tdes_codigo == 1 )
													{
														
														$trimNombre = trim($SGD_CIU_NOMBRE) . " " . trim($SGD_CIU_APELL1);
														$nombre 	= ucwords(mb_strtolower($trimNombre,  'UTF-8'));
														$email 		=  $SGD_CIU_EMAIL;

														
														if($email !="" && strlen($email) > 3){
															$email = (mb_strtolower($email));
															// $nombre = $nombre."<br>".$email;
															$direccion 	=   $email."<br>".$SGD_CIU_DIRECCION;
														}else{
															$direccion 	=   $SGD_CIU_DIRECCION;
														}

														
														$municipio = trim($MUNI_NOMBRE);
														$municipio =  ucwords(mb_strtolower($municipio ,'UTF-8'));
														$municipio = rtrim($municipio);

														$dpto = trim($DPTO_NOMBRE);
														if($dpto!='D.C.'){
															$dpto =  ucwords(mb_strtolower($dpto ,'UTF-8'));
														}
														
														$destino = " " . $municipio . " " . $dpto ;
														
														if($dptoDest_r!='D.C.'){
															$dptoDest_r = ucwords(mb_strtolower($dptoDest_r ,'UTF-8'));
														}
								
								
													
													}
													if($sgd_tdes_codigo == 2 )
													{
														$trimNombre = trim($SGD_CIU_NOMBRE) . " " . trim($SGD_CIU_APELL1);
														$c_email	=  $SGD_CIU_EMAIL;
														$arrayNCopias[$iw] = ucwords(strtolower($trimNombre));
														if ($c_email and $c_email!='') {
															$arrayNCopias[$iw].=' - '." (" .strtolower($c_email).")";
														}
														$iw++;
													}

													//SI NO HAY UN DESTINATARIO SELECCIONADO SE SELECCIONA UNA COPIA
													if($totalDestinatarios == 0 && empty($nombre) )
													{
														$trimNombre = trim($SGD_CIU_NOMBRE) . " " . trim($SGD_CIU_APELL1);
														$nombre 	= ucwords(strtolower($trimNombre));
														$email 		=  $SGD_CIU_EMAIL;
														
														if($email !="" && strlen($email) > 3){
															$nombre = $nombre;
															$direccion 	= $email."<br>".$SGD_CIU_DIRECCION;;
														}else {
															$direccion 	=    $SGD_CIU_DIRECCION;;
														}
														
														
														$municipio = trim($MUNI_NOMBRE);
														$municipio =  ucwords(mb_strtolower($municipio ,'UTF-8'));
														$municipio = rtrim($municipio);

														$dpto = trim($DPTO_NOMBRE);
														if($dpto!='D.C.'){
															$dpto =  ucwords(mb_strtolower($dpto ,'UTF-8'));
														}
														
														$destino = " " . $municipio . " " . $dpto ;
														
														if($dptoDest_r!='D.C.'){
															$dptoDest_r = ucwords(mb_strtolower($dptoDest_r ,'UTF-8'));
														}
													}

												}//else
											
											
										}//for
									}//if
								
								//3 - MEMORANDOS / RADICADOS INTERNOS
									if($tpradic == 3)
									{
											$sqlc = "SELECT count(*) AS  INDICADOR FROM SGD_DIRB_DRECCIBORR 
														WHERE RADI_NUME_RADI = '$numBorrador'
														AND SGD_TDES_CODIGO =1";
											
											$rsql	=	$db->conn->query($sqlc);
											$totalDestinatarios =  $rsql->fields["INDICADOR"];

											
											$io = 0; //ARRAY NOMBRES DE DEPENDENCIAS
											$ik = 0; //ARRAY COPIAS DEPENDENCIAS

											for($i=0; $i< count($data); $i++)
											{
												
												$sgd_doc_fun = $data[$i]["sgd_doc_fun"];
												$sgd_tdes_codigo = $data[$i]["sgd_tdes_codigo"];

												$isql = "SELECT u.USUA_NOMB, d.depe_nomb, u.USUA_EMAIL 
													from USUARIO u
													inner join dependencia d
													on u.depe_codi = d.depe_codi 
													where USUA_DOC = '$sgd_doc_fun'";
				
												$rsN = $db->query($isql);	
												
													//MULTIPLES DESTINATARIOS
													// 1 DESTINATARIO PRINCIPAL
													// 2 DESTINATARIO COPIA 
												if($totalDestinatarios > 1 && $sgd_tdes_codigo == 1)
												{
														$nom_temp= strtolower($rsN->fields['USUA_NOMB']." (".$rsN->fields['DEPE_NOMB'].")");								
														$arrayNombres[$io] = $nom_temp."<br>";							
														$io++;
				
												}

												if($totalDestinatarios > 1 && $sgd_tdes_codigo == 2)
												{   
													
													$trimNombre = trim($rsN->fields['USUA_NOMB']);
													$c_email	=  $rsN->fields['USUA_EMAIL'];

													$arrayNCopias[$ik] = ucwords(strtolower($trimNombre));
														if ($c_email and $c_email!='') {
															$arrayNCopias[$ik].=' - '." (" .strtolower($c_email).")";
														}
													$ik++;
												
												}
												
												// UN SOLO DESTINATARIO

												if($totalDestinatarios == 1 && $sgd_tdes_codigo == 1)
												{
													$trimNombre = trim($rsN->fields['USUA_NOMB']);
													$nombre = ucwords(strtolower($trimNombre));
													$dptoDest_r = $rsN->fields['DEPE_NOMB'];
												
												}

												if($totalDestinatarios == 1 && $sgd_tdes_codigo == 2)
												{
													//$nombre_copia .=  $rsN->fields['DEPE_NOMB'].', '; 
													//$correo_copia = $rsN->fields['USUA_EMAIL'];
													//$arrayNCopias[$ik] = $rsN->fields['DEPE_NOMB']; 
													$trimNombre = trim($rsN->fields['USUA_NOMB']);
													$c_email	=  $rsN->fields['USUA_EMAIL'];

													$arrayNCopias[$iw] = ucwords(strtolower($trimNombre));
														if ($c_email and $c_email!='') {
															$arrayNCopias[$iw].=' - '." (" .strtolower($c_email).")";
														}
													$ik++;
													
									
												}
												
												if($totalDestinatarios > 1 && count($arrayNombres) == 0)
												{  
													
													$trimNombre = trim($rsN->fields['USUA_NOMB']) ;
													$nombre = ucwords(strtolower($trimNombre));
													$dptoDest_r = $rsN->fields['DEPE_NOMB'];

												}



											}
										
										
									}
								}

								else{

									echo "Ha ocurrido un error";
									die();
								}
				}

				

				//FIRMAS 
					
				$isql = "SELECT U.USUA_NOMB,  F.TIPO_SOLICITUD  FROM SGD_FIRM_FIRMANTES F, USUARIO U
					WHERE F.RADI_NUME_RADI = $rad_salida AND F.TIPO_SOLICITUD IN(1,2,3)
						AND F.USUA_DOC=U.USUA_DOC --AND F.ESTADO_VOBO = 1";
				$rsF=$db->query($isql);
				//  echo "us::$isql<br>";
				$usuVoBo = "";
				$usuFirmas = "";
				while(!$rsF->EOF){

					$tipo = $rsF->fields['TIPO_SOLICITUD'];
					switch ($tipo) {
						case 1:
							if($usuVoBo) $usuVoBo .= ", ";
							$usuVoBo .= $rsF->fields['USUA_NOMB'] ;
							break;
						case 2:
							if($usuFirmas) $usuFirmas .= ", ";
							$usuFirmas .= $rsF->fields['USUA_NOMB'] ;
							break;
						case 3:
							if($usuVoBo) $usuVoBo .= ", ";
							$usuVoBo .= $rsF->fields['USUA_NOMB'] ;
							if($usuFirmas) $usuFirmas .= ", ";
							$usuFirmas .= $rsF->fields['USUA_NOMB'] ;
							break;
					}
				
					$rsF->MoveNext();

				}

				//  echo "us::$usuVoBo";
				$isql = "SELECT sgd_dir_nomremdes NOMBRE_COMPLETO ,
				sgd_dir_mail,
				sgd_dir_direccion, MUNI_CODI, DPTO_CODI
				FROM SGD_DIR_DRECCIONES
				WHERE radi_nume_radi = $rad_salida 
				ORDER BY SGD_DIR_TIPO ASC";
							$rsD = $db->query($isql);

				if (!$rsD->EOF) {
					$sgd_dir_nombreCompleto =  trim($rsD->fields['NOMBRE_COMPLETO']);

					
					if ($rsD->fields['SGD_DIR_MAIL']!=''and $rsD->fields['SGD_DIR_MAIL']!='-' and $ent!=3){
						
						$sgd_dir_nombreCompleto = $sgd_dir_nombreCompleto."<br>". $rsD->fields['SGD_DIR_MAIL'];
					}
					$sgd_dir_direccion =  trim($rsD->fields['SGD_DIR_DIRECCION']);
					$muni_codi = trim($rsD->fields['MUNI_CODI']);
					$dpto_codi = trim($rsD->fields['DPTO_CODI']);

					$sgd_dir_nombreCompleto = $sgd_dir_nombreCompleto;
				}
				

				
				
				// if ($sgd_dir_direccion=='-') {
				// 	$sgd_dir_direccion = '';
				// }

				// Mes en nombre
				$mes = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Cctubre','Noviembre','Diciembre'];
				$mdate_nombre = $mes[intval($mdate)-1];


				// Obtener Dependencia Nombre
				$isql_depe_nomb = " select depe_nomb from dependencia d 
									where depe_codi  = $dependencia";
				$rs_depe=$db->query($isql_depe_nomb);
				while(!$rs_depe->EOF){
					$dependencia_nombre = $rs_depe->fields['DEPE_NOMB'] ;
					$rs_depe->MoveNext();
				}


				
				
				// Radicado Padre
				if ($radPadre and $radPadre!=''){
					$Radicado_Padre = "Radicado Padre: $rad_alfresco";
				}else{
					$Radicado_Padre = "";
				}

				/*
				if((int)$SGD_DOC_FUN > 0){
					// echo "entra:<br><br>";
					$isql = "SELECT d.depe_nomb from usuario u 
							inner join dependencia d on 
							u.depe_codi = d.depe_codi 
							where u.usua_doc = '$SGD_DOC_FUN' ";
	
					// echo "sql:  $isql";
					$rsN = $db->query($isql);
					// var_dump($rsN);
					if(!$rsN->EOF){
						$dptoDest_r = $rsN->fields['DEPE_NOMB'] ;
					} 
				}*/


				// Ley

				$sql = "SELECT
							sum (case when firma_digital=1 then 1 else 0 end) as firma_digital,
							sum (case when firma_digital=0 then 1 else 0 end) as firma_mecanica
							from sgd_firrad_firmarads sff 
							where borr_nume_borr = $numBorrador";

				$rs_firmas_todos= $db->conn->Execute($sql);

				$firmas_mecanicas = $rs_firmas_todos->fields["FIRMA_MECANICA"];
				$firmas_digitales = $rs_firmas_todos->fields["FIRMA_DIGITAL"];

				$tabla_firmantes = null;
				if ($firmas_mecanicas=='0') {

					$Ley = "Documento firmado digitalmente amparado en las disposiciones referidas por la Ley 527 de 1999. Certificado Acreditado por Gestión de la Seguridad Electrónica. Acreditado ante la ONAC.";

					if ($firmas_digitales!='1') {
						
						$tabla_firmantes = "Firmantes Digitales: <br>";

						
						
						$sql = "SELECT uf.usua_cargo as cargo, u.usua_nomb as nombre FROM usuf_firma uf 
						left join usuario u 
						on u.usua_login = uf.usua_login 
						left join sgd_firrad_firmarads sff 
						on sff.usua_doc = u.usua_doc 
						where sff.borr_nume_borr = $numBorrador";

						$rs_nombres= $db->conn->Execute($sql);
						
						while(!$rs_nombres->EOF){
							
							$tabla_firmantes .=  "<br>".$rs_nombres->fields['NOMBRE'] . "<br>". $rs_nombres->fields['CARGO']."<br>";
							$rs_nombres->MoveNext();
						}
					}

				}else{

					//DOCUMENTO SIN FIRMAR

				
					//$Ley = "Documento firmado electrónicamente amparado en las disposiciones referidas por la Ley 527 de 1999.";
				}
				
				// Resolucion  Numero
				$resolucion_numero = substr($numradalfresco, -5);
							
				
				// $Anexo_Nombre = $anex_nomb_archivo;
				
				// Proyecto
				$sql_aprob= "select usua_nomb from usuario u 
							where usua_codi =$cod_usua_crea and depe_codi = $cod_depe_crea";
				$rs_aprob=$db->query($sql_aprob);
				while(!$rs_aprob->EOF){
					$res_proyecto = $rs_aprob->fields['USUA_NOMB'] ;
					$rs_aprob->MoveNext();
				}




				$sql_aprob= "select borr_desc_anex, borr_acceso
							from sgd_borr_borrador sbb 
							where borr_nume_borr = '$numBorrador'";
				$rs_aprob=$db->query($sql_aprob);
				while(!$rs_aprob->EOF){
					$Anexo_aux = $rs_aprob->fields['BORR_DESC_ANEX'] ;
					$acceso = $rs_aprob->fields['BORR_ACCESO'] ;
					$rs_aprob->MoveNext();
				}


				if ($Anexo_aux != '') {
					$Anexo_aux = ucwords(strtolower($Anexo_aux));
					$Anexo_Nombre = 'Anexos: '.$Anexo_aux;  
				}else{
					$Anexo_Nombre = ''; 
				}

				$ac_res = '';
				$ac_pub = '';
				$ac_cla = '';

				switch ($acceso) {
					case "Reservado":
						$ac_res = 'x';
						break;
					case "Clasificado":
						$ac_cla = 'x';
						break;
					case "Publico":
						$ac_pub = 'x';
						break;
				}
				

				

				include_once "$ruta_raiz/jh_class/funciones_sgd.php";
				$a = new LOCALIZACION($dpto_codi, $muni_codi, $db);
				$dpto_nombre_us1 = $a->departamento;
				$muni_nombre_us1 = $a->municipio;

				if($dpto_nombre_us1!='D.C.'){
					$dpto_nombre_us1 =  ucwords(mb_strtolower($dpto_nombre_us1 ,'UTF-8'));
				}
				$muni_nombre_us1 =  ucwords(mb_strtolower($muni_nombre_us1 ,'UTF-8'));

				if($dptoDest_r!='D.C.'){
					$dptoDest_r = ucwords(mb_strtolower($dptoDest_r ,'UTF-8'));
				}
				

				$sgd_dir_nombreCompleto =  ucfirst(strtolower($sgd_dir_nombreCompleto));
				$direccion = ucfirst(strtolower($direccion)); 
				

				$ra_asun =  ucfirst(strtolower($asu));

				$radicado_p = $radPadre;

				$dep_nom_r = "";

	
				if($copiasReg!=''){
					$copiasReg = "Copia a: $copiasReg";
				}

			

				fputs($fp, "*RAD_ASUNTO*=$ra_asun\n");
				fputs($fp, "RAD_ASUNTO=$ra_asun\n");
				fputs($fp, "*LOGINORFEO*=$krd\n");

				
				fputs($fp,"CCNRO_BORR=$numBorrador\n");
				fputs($fp,"CCF_DOCTO1=$usuVoBo\n");


				

				fputs($fp, "RAD_BARRAS=$numradalfresco\n");
				fputs ($fp, "rad_s=$numradalfresco\n");
				

				// fputs ($fp, "depe=$dependencia\n");
				fputs ($fp, "depe_var=$dependencia\n");

				//MEMORANDOS
				if( count($arrayNombres) > 0)
				{
				$arrayUnique = array_unique($arrayNombres);
				$nombreDependencias = implode("", $arrayUnique);
				
				fputs ($fp, "nombredestinatario=$nombreDependencias\n");
				fputs ($fp,"*NOM_R*=$nombreDependencias\n");
			   	fputs ($fp,"nom_r=$nombreDependencias\n");            
					
				}else
				{
					fputs($fp, "*NOM_R*=$nombre\n");
					fputs($fp, "NOM_R=$nombre\n");				
					fputs ($fp, "nombredestinatario=$nombre\n");               

				}
		
				
				
				
				fputs ($fp, "dptodestinatario=$dptoDest_r\n");

				fputs ($fp, "dptoremitente=$dependencia_nombre\n");
				fputs($fp, "fecha_r=$fecha_hoy_corto\n");
				fputs($fp, "FECHA_VAR=$fecha_hoy_corto\n");

				if($direccion =='-' || $direccion=='' || $direccion=='NULL' || $direccion=='0'){
					$direccion=$muni_nombre_us1.", ".$dpto_nombre_us1;
					
					fputs ($fp, "*DIR_R*=$direccion\n");
					fputs ($fp, "*MPIO_R*=\n");
					fputs ($fp, "*DEPTO_R*=\n");
				}else {
					fputs ($fp, "*DIR_R*=$direccion\n");
					fputs ($fp, "*MPIO_R*=$muni_nombre_us1\n");
					fputs ($fp, "*DEPTO_R*=$dpto_nombre_us1\n");
				}

				fputs($fp, "r_asunto=$ra_asun\n");
				
				$res_proyecto = ucwords(strtolower($res_proyecto));
				fputs ($fp, "res_proyecto=$res_proyecto\n");
				
				$usuVoBo = ucwords(strtolower($usuVoBo));
				fputs ($fp, "res_reviso=$usuVoBo\n");

				$usuFirmas = ucwords(strtolower($usuFirmas));
				fputs ($fp, "res_aprobacion=$usuFirmas\n");

				fputs ($fp, "vrdia=$ddate\n");
				fputs ($fp, "vrmes=$mdate_nombre\n");
				fputs ($fp, "vranio=$adate\n");

				fputs($fp, "resolucion_numero=$resolucion_numero\n");

				fputs($fp, "ley_texto=$Ley\n");
				fputs($fp, "rad_padre=$Radicado_Padre\n");
				$Anexo_Nombre = ucwords(strtolower($Anexo_Nombre));
				fputs($fp, "anexo_r=$Anexo_Nombre\n");
				fputs($fp, "ANEXO_VAR=$Anexo_Nombre\n");
				
				fputs($fp, "ac_res=$ac_res\n");
				fputs($fp, "ac_pub=$ac_pub\n");
				fputs($fp, "ac_cla=$ac_cla\n");

				fputs ($fp, "Tabla_Firmantes=$tabla_firmantes\n");

				//COPIAS
				if(count($arrayNCopias)> 0 )
				 {
					foreach ($arrayNCopias as &$valor) {
						$valor = ucwords($valor);
					}
					 $NcUnique = array_unique($arrayNCopias);
					 $Ncopias = implode(", ", $NcUnique);
					 $copiasReg = "Copia a: ". $Ncopias;
					
				 } 
				

				fputs ($fp, "copias_r=$copiasReg\n");


				/*Inicio area Comentada */  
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
				
			
				// fputs($fp, "*DIR_R*=$sgd_dir_direccion\n");
				// fputs($fp, "DIR_R=$sgd_dir_direccion\n");
				// fputs($fp, "*DEPTO_R*=$dpto_nombre_us1\n");
				// fputs($fp, "DEPTO_R=$dpto_nombre_us1\n");
				// fputs($fp, "*MPIO_R*=$muni_nombre_us1\n");
				// fputs($fp, "MPIO_R=$muni_nombre_us1\n");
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
				fputs($fp, "*FECHA_RAD*=$fecha_hoy_corto\n");
				fputs($fp, "*RAD_E*=$radicado_p\n");
				fputs($fp, "RAD_E=$radicado_p\n");
				fputs($fp, "*SAN_RADICACION*=$radicado_p\n");
				fputs($fp, "*SECTOR*=$sector_nombre\n");
				fputs($fp, "*NRO_PAGS*=$radi_nume_hoja\n");
				$radi_desc_anex = ucwords(strtolower($radi_desc_anex));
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
				// fputs($fp, "*DEPTO_R*=$dpto_nombre_us1\n");
				// fputs($fp, "DEPTO_R=$dpto_nombre_us1\n");
				// fputs($fp, "*MPIO_R*=$muni_nombre_us1\n");
				// fputs($fp, "MPIO_R=$muni_nombre_us1\n");
				fputs($fp, "*RAD_ASUNTO*=$ra_asun\n");
				fputs($fp, "RAD_ASUNTO=$ra_asun\n");
				fputs($fp, "*LOGINORFEO*=$krd\n");
				// fputs($fp, "*DIR_R*=$sgd_dir_direccion\n");
				fputs($fp, "*DEPENDENCIAORFEO*=$dependencia\n");
				fputs($fp, "DEPENDENCIAORFEO=$dependencia\n");
				fputs($fp, "*DEPE_CODI*=$dependencia\n");
				fputs($fp, "DEPE_CODI=$dependencia\n");
				fputs($fp,"CCNRO_BORR=$numBorrador\n");
				fputs($fp,"CCF_DOCTO1=$usuVoBo\n");
				/* Final del area comentada*/
				
				
	

	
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

			// SE reestablece la ruta original, que fue cambiada en la clase ooxml....
			chdir($dirActual);
			//echo "<br>Estamos en dir ". getcwd();

			if ($paFirDig == 0 or $paFirDig) {
				$dirBod = "..";

				include($dirBod."/include/convierteWordAPdf.php");

				$isqlH = "UPDATE RADICADO set RADI_NUME_HOJA = 1
							where RADI_NUME_RADI = $rad_salida";
				$rsH = $db->query($isqlH);

				/* 
					Funcion para insertar numero de folios en el radicado
				*/
				$archivoPDF = $pathPDFFinalMoved;
				$stream = fopen($archivoPDF, "r");
				$content = fread ($stream, filesize($archivoPDF));
				if(!$stream || !$content)
					return 0;

				$count = 0;
				$regex  = "/\/Count\s+(\d+)/";
				$regex2 = "/\/Page\W*(\d+)/";
				$regex3 = "/\/N\s+(\d+)/";
				if(preg_match_all($regex, $content, $matches))
					$count = max($matches);
				
				$folios = $count[0];

				$isql_f = "UPDATE radicado 
						set radi_nume_folio = $folios
						where radi_nume_radi = $noRad";
			

				$rs_folio=$db->query($isql_f);
				/* ************************* */
	
			}else{
				$pathFinal = $dano . "/" . $depCrea . "/docs/". $pathFinal;
			}
			

		if ($error){
			$isql = "UPDATE SGD_BORR_BORRADOR SET BORR_BORRADO=0 WHERE BORR_NUME_BORR = $numBorrador";
			$rs_error=$conexion->query($isql);
		}

		sleep(2);

		if (!file_exists($pathPDFFinalMoved)) {
			echo "Error Guardando el fichero $pathPDFFinalMoved d";
			$isql = "UPDATE SGD_BORR_BORRADOR SET BORR_BORRADO=0 WHERE BORR_NUME_BORR = $numBorrador";
			$rs_error=$conexion->query($isql);
		}


		if ($firmas_mecanicas!='0') {

			$sql_firmas = "SELECT count(*) as firmantes from sgd_firrad_firmarads sff  
			where borr_nume_borr =  $numBorrador
			and sgd_firrad_firma is null"; 

			$rs_sql_firmas=$conexion->query($sql_firmas);
			$firmantes = intval($rs_sql_firmas->fields["FIRMANTES"]) ;
			if ($firmantes==0) {
				$isql = "UPDATE SGD_BORR_BORRADOR SET 
				BORR_BORRADO=1 WHERE BORR_NUME_BORR = $numBorrador";
				$rs_borr=$conexion->query($isql);
			}else {

				if ($paFirDig == 0){
					$isql = "UPDATE SGD_BORR_BORRADOR SET 
					BORR_BORRADO=1 WHERE BORR_NUME_BORR = $numBorrador";
					$rs_borr=$conexion->query($isql);
				}else{
					$isql = "UPDATE SGD_BORR_BORRADOR SET 
					BORR_BORRADO=0 WHERE BORR_NUME_BORR = $numBorrador";
					$rs_borr=$conexion->query($isql);
				}
				
				
			}
		
		}

		

		// 

		// $firmantes = intval($rs_sql_firmas->fields["FIRMANTES"]) ;
		//

		
		$conexion->debug = true;
		$isql = "UPDATE RADICADO SET 
		RADI_PATH = '$pathFinal'		
		WHERE RADI_NUME_RADI = $nurad ";
		//echo "<br> $isql";
		$rs=$conexion->query($isql);

	}else{
		
	}		// cierra el else de $noRad=="-1"

	// if($paFirDig == 2){

	// 	// include('../config.php');
	// 	$ABSOL_PATH= $_SESSION["ABSOL_PATH"];

	// 	$isql = "SELECT radi_path from radicado where radi_nume_radi= $noRad";
	// 	// echo $isql."<br>";
	// 	$rs=$conexion->query($isql);
	// 	// var_dump($rs);
	// 	$RRR = $rs->fields["RADI_PATH"];

	// 	// echo "path desde radicado: $RRR";

	// 	$pathArc= $ABSOL_PATH.'bodega'.$RRR;
	// 	// $pathArc= $'bodega'.$RRR;
	// 	// echo "<br> path  $pathArc";
	// 	$name = $nurad;
	// 	include	 'firmaDigitalBorrador.php';


	// 	if($pdf_base64){	
			
	// 		echo "<br><center><h3>Este Radicado ha sido firmado Digitalmente</h3></center>";

	// 		/* Registrar en la tabla de control del firmas mecanicas SGD_FIRRAD_FIRMARADS la firma actual*/

	// 		$isql = "SELECT SGD_FIRRAD_ID
	// 				FROM SGD_FIRRAD_FIRMARADS F
	// 				WHERE F.BORR_NUME_BORR = $numBorrador 
	// 				--AND F.usua_nomb_compl is null 
	// 				and F.usua_doc = '$usua_doc'";

	// 		// echo "sgd_firrad_id : $isql";

	// 		$nombrefirmante=trim($usua_nomb);
	// 		$rsF=$db->query($isql);
			
	// 		$firradId =	$rsF->fields['SGD_FIRRAD_ID'];

	// 		$isql = "UPDATE SGD_FIRRAD_FIRMARADS set
	// 		SGD_FIRRAD_FIRMA = '1',
	// 		estado_firma_digital = 1, 
	// 		USUA_NOMB_COMPL = '$nombrefirmante', 
	// 		SGD_FIRRAD_FECHA =  $sqlFechaHoy 
	// 		WHERE SGD_FIRRAD_ID = $firradId ";

	// 		// echo "fd $isql";
	// 		$rs=$db->query($isql);
				
			


	// 		/* Registra en la tabla SGD_FIRM_FIRMANTES el estado_vobo del firmante*/
			
	// 		$sql_tipo = "SELECT * from sgd_firm_firmantes sff 
	// 		where anex_codigo = '$numBorrador' AND
	// 		usua_doc = '$usua_doc'";
			
	// 		$rs=$db->query($sql_tipo);
	// 		$tipo = $rs->fields["TIPO_SOLICITUD"] ;

	// 		if ($tipo=='2') {
				
	// 			$sql_update_firmantes = "UPDATE sgd_firm_firmantes sff
	// 			SET estado_vobo=1 
	// 			where anex_codigo = '$numBorrador' AND
	// 			usua_doc = '$usua_doc'";
				
	// 			$rs=$db->query($sql_update_firmantes);	
	// 		}


	// 		/* Registra en la tabla SGD_BORR_REVISION la firma digital*/
			
	// 		$isqlI = "INSERT INTO sgd_borr_revision (borr_nume_borr,  usua_codi, estado, observacion, fecha,usua_doc )
	// 		VALUES($numBorrador,".$_SESSION['codusuario'].", 'FIRMA DIGITAL','$usua_nomb', $sqlFechaHoy,".$usua_doc." )";
	// 		$resSqli = $db->conn->query($isqlI);
			

	// 		// Cuenta las firmas digitales del borrador cuyo estado
	// 		// sea 0 (NO REALIZADO)
	// 		$sql_estado_firmas = "SELECT count(*) as sinfirma 
	// 				from sgd_firrad_firmarads sff
	// 				where borr_nume_borr = $numBorrador
	// 				and estado_firma_digital = 0";
	// 		// echo "$sql_estado_firmas";
	// 		$rs_firmas=$conexion->query($sql_estado_firmas);

	// 		// Si no hay firmantes digitales pendientes, 
	// 		// da por terminado el borrador.
	// 		// $ll = $rs_firmas->fields["SINFIRMA"];
	// 		// echo "sin firma: $ll";
	// 		if ($rs_firmas->fields["SINFIRMA"]=='0'){
				
	// 			$sql = "UPDATE sgd_borr_borrador 
	// 					set borr_borrado =1 
	// 					where borr_nume_borr = $numBorrador";
		
	// 			$rs=$conexion->query($sql);
	// 		}else{
	// 			$sql = "UPDATE sgd_borr_borrador 
	// 					set borr_borrado =0 
	// 					where borr_nume_borr = $numBorrador";
		
	// 			$rs=$conexion->query($sql);
	// 		}

	// 	}else{

	// 		echo "<center>";
	// 		echo "Falló la firma digital<br>";
	// 		echo $error;
 	// 		echo "</center>";
			
	// 		$sql = "UPDATE sgd_borr_borrador 
	// 		set borr_borrado =0 
	// 		where borr_nume_borr = $numBorrador";

	// 		$rs=$conexion->query($sql);

	// 		echo "<center><br>";
	// 		echo "El Borrador seguira activo<br><br>";
	// 		echo "</center>";

	// 	}
	// }
	$num_reload[$reload]["radicado_alfresco"] = $numradalfresco;
	$_SESSION["num_reload"] = $num_reload;
	echo "<td> 
			<div > 
				<center>
					<a href='javascript:void(0)' 
						onclick=\"funlinkArchivo('$noRad','$ruta_raiz');\">
						Abrir Pdf Radicado: 
						$noRad
					</a>
				</center>
			</div>
		</td>";
	// echo 'Done';
?>
</body>
</html>
