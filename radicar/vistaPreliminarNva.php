<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Vista Previa</title>
<link rel="stylesheet" href="../estilos/orfeo.css" type="text/css">
</head>
<body>
<?php

session_start();
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

define('ADODB_ASSOC_CASE', 1);

$krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc    = $_SESSION["usua_doc"];
$codusuario  = $_SESSION["codusuario"];
$ruta_raiz = ".."; 
if(!isset($_SESSION['dependencia']))	include "../rec_session.php";
include_once "$ruta_raiz/class_control/AplIntegrada.php";
if (!$usua)	$usua=$krd;
include_once "$ruta_raiz/include/db/ConnectionHandler.php";
if (!$db)	$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_NUM);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
// $db->conn->debug = true;
error_reporting(7);


	$isql = "SELECT *
		from SGD_BORR_BORRADOR 
		where BORR_NUME_BORR = $numBorrador ";
		// echo $isql;
	$rs=$db->conn->query($isql);
	
	if (!$rs->EOF) {
		
		$borr_acesso    = $rs->fields["BORR_ACCESO"];
		$ra_asun  		= $rs->fields["BORR_ASUN_BORR"];
		$BORR_PATH_BORR = $rs->fields["BORR_PATH_BORR"];
		$ane            = $rs->fields["BORR_DESC_ANEX"];
		$radicado_p     = $rs->fields["ANEX_RADI_NUME"];
		$tpradic        = $rs->fields["BORR_TIPO_RAD"];	
		
	}

	
	$ent = $tpradic;   //OJO Este valor debe pasar de la pagina anterior segun sea radicacion de salida = 1 o memorando = 3				

	// select *
	// from sgd_dirb_drecciborr sdd  
	// where radi_nume_radi = 202109000000005 
	if($radPadre) {
		$radicadopadre = $radPadre;
		$tpRadicado = 0;
	}else $tpRadicado = 1;
	
	$coddepe = substr($numBorrador,4,3);
	$dano = substr($numBorrador,0,4);

	$rad_salida = $dano . "XXXXXXXX" . "-" . $ent;
	$ArchiBorrador = strtolower(end(explode("/", $BORR_PATH_BORR)));
	$archOrigen1 = "../bodega/" . $dano . "/" . $depCrea . "/docs/"  . $ArchiBorrador ;

					/***** Aqu� inicia la combinaci�n del documento  word *****/
					$directoriobase = "$ruta_raiz/bodega/";
					$linkarchivo = "$ruta_raiz/bodega" . strtolower($BORR_PATH_BORR);  
					$ext = strtolower(end(explode(".", $linkarchivo)));	
					$nombreArchivo = end(explode("/", $linkarchivo));	
					$linkarchivotmp=$directoriobase.substr(trim($nombreArchivo),0,4)."/".substr(trim($nombreArchivo),4,3)."/docs/tmp".$nombreArchivo;
					$linkArchSimple=strtolower($linkarchivo);
					$linkarchivo_grabar = "../bodega/" . substr(trim($numBorrador),0,4)."/".substr(trim($numBorrador),4,3)."/docs/" .$nombreArchivo ;
					$linkarchivo_grabar = $linkarchivo;					
					//echo "link Archivo grabar: $linkarchivo_grabar";
					$isql = "select to_char(BORR_FECH_BORR, 'DD-MM-YYYY') as RADI_FECH_RADI from SGD_BORR_BORRADOR where BORR_NUME_BORR = $numBorrador ";
					$rs=$db->conn->query($isql);
					if (!$rs->EOF) {
						$fecha_hoy_corto =  $rs->fields["RADI_FECH_RADI"];
					}
				
					
				
						
						$hora = date("H")."_".date("i")."_".date("s");
						$ddate = date('d');	// var que almacena el dia de la fecha
						$mdate = date('m');	// var que almacena el mes de la fecha
						$adate = date('Y');	// var que almacena el ano de la fecha
						
					if ($ext == "DOCX" || $ext == "docx") { 
							//Se abre archivo de insumo para lectura de los datos
						$fechaArchivo = $adate."_".$mdate."_".$ddate; // var que almacena  la fecha formateada						
						$archInsumo = "tmp_" . $usua_doc . "_" . $fechaArchivo . "_" . $hora . ".txt"; //var que almacena el nombre que tendra la pantilla
						$fp=fopen("$ruta_raiz/bodega/masiva/$archInsumo",'w+');
					}

						$campos["P_RAD_E"] = $noRad;
						$campos["P_USUA_CODI"] = $codusuario;
						$campos["P_DEPENDENCIA"] = $dependencia;
						$campos["P_USUA_DOC"] = $usua_doc;
						$campos["P_COD_REF"] = $anexo;
						//echo "archinsumo: $archInsumo";
					
						if (!$fp){
							echo "<br><font size='3' ><span class='etextomenu'>ERROR..No se pudo abrir el archivo $ruta_raiz/bodega/masiva/$archInsumo</br>";
							die;
						} 
						 
				
						//MODIFICACION DE COMBINACION MULTIPLE DESTINATARIO Y SOLUCION DE CRUXES DE BORRADORES
						if($tpradic == 1 || $tpradic == 3)
						{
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

							// var_dump($data);
							
							if(count($data) > 0)
							{

							//1 - RADICADOS DE SALIDA / CIUDADANOS - EMPRESAS
								if($tpradic == 1)
								{
									$sqlc = "SELECT count(*) AS  INDICADOR FROM SGD_DIRB_DRECCIBORR 
									WHERE RADI_NUME_RADI = '$numBorrador'
									AND SGD_TDES_CODIGO =1";
						
									$rsql	=	$db->conn->query($sqlc);
									$totalDestinatarios =  $rsql->fields["INDICADOR"];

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
										$MUNI_CODI			= $data[$i]["muni_codi"];
										$DPTO_CODI         	= $data[$i]["dpto_codi"];	
										$MUNI_NOMBRE 		= $data[$i]["muni_nombre"];
										$DPTO_NOMBRE 		= $data[$i]["dpto_nombre"];
										$SGD_DIR_TDOC 		= $data[$i]["sgd_dir_tdoc"];

										//COMBINACION DEL DOCUMENTO
										$tipo_ciu = $SGD_DIR_TDOC;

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
													$dpto = trim($DPTO_NOMBRE);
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
														// $direccion = $mail_dignatario."<br>".$direccion;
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
													
													// if($email !="" && strlen($email) > 3){$nombre = $nombre."<br>".$email; }

													// $direccion 	=   $SGD_CIU_DIRECCION;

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
													--AND SGD_TDES_CODIGO =1
													";
										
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
												$trimNombre = trim($rsN->fields['USUA_NOMB']) ;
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

								echo "Por favor seleccione un destinatario";
								return ;
							}
						}


						//FIRMAS DIGITALES
						 
						$isql = "SELECT U.USUA_NOMB, F.TIPO_SOLICITUD
							FROM SGD_FIRM_FIRMANTES F, USUARIO U
							WHERE F.anex_codigo = '$numBorrador' AND F.TIPO_SOLICITUD IN(1,3) 
							AND F.USUA_DOC = U.USUA_DOC";
						$rsF=$db->query($isql);
						$usuVoBo = "";
						$usuFirmas = "";
						while(!$rsF->EOF){
							// if($usuVoBo) $usuVoBo .= ", ";
							//  $usuVoBo .= $rsF->fields['USUA_NOMB'] ;
							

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
						$usuFirmas = ucwords(strtolower($usuFirmas));
						
						$isqlf = "SELECT U.USUA_NOMB FROM SGD_FIRM_FIRMANTES F, USUARIO U
							WHERE F.ANEX_CODIGO = '$numBorrador' AND F.TIPO_SOLICITUD=2 
							AND F.USUA_DOC=U.USUA_DOC";
						$rsFf=$db->query($isqlf);
						$usuFirmante = "";
						while(!$rsFf->EOF){
						if($usuFirmante) $usuFirmante .= ", ";
						$usuFirmante .= $rsFf->fields['USUA_NOMB'] ;
						$rsFf->MoveNext();
						}

						// Mes en nombre
						$mes = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Cctubre','Noviembre','Diciembre'];
						$mdate_nombre = $mes[intval($mdate)-1];
						

						$isql_depe_nomb = " select depe_nomb from dependencia d 
						 					where depe_codi  = $dependencia";
						$rs_depe=$db->query($isql_depe_nomb);
						while(!$rs_depe->EOF){
							$dependencia_nombre = $rs_depe->fields['DEPE_NOMB'] ;
							$rs_depe->MoveNext();
						}

						$rad_padre = "";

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

							if ($firmas_digitales!='1') {

								$Ley = "Documento firmado digitalmente amparado en las disposiciones referidas por la Ley 527 de 1999. Certificado Acreditado por Gestión de la Seguridad Electrónica. Acreditado ante la ONAC.";
								
								$sql = "SELECT uf.usua_cargo as cargo, u.usua_nomb as nombre FROM usuf_firma uf 
								left join usuario u 
								on u.usua_login = uf.usua_login 
								left join sgd_firrad_firmarads sff 
								on sff.usua_doc = u.usua_doc 
								where sff.borr_nume_borr = $numBorrador";

								$rs_nombres= $db->conn->Execute($sql);

								
								$tabla_firmantes = "Firmantes Digitales: <br>";
								
								while(!$rs_nombres->EOF){
									
									$tabla_firmantes .=  "<br>".$rs_nombres->fields['NOMBRE'] . "<br>". $rs_nombres->fields['CARGO']."<br>";
									$rs_nombres->MoveNext();
								}
			
							}

						}else{

							//DOCUMENTO SIN FIRMAR

							
							//$Ley = "Documento firmado electrónicamente amparado en las disposiciones referidas por la Ley 527 de 1999.";
						}
				
						
						 
						$sql_aprob= "SELECT BORR_DESC_ANEX, BORR_ACCESO,
						BORR_USUA_CREA, BORR_DEPE_CREA 
						from sgd_borr_borrador sbb 
						where borr_nume_borr = '$numBorrador'";

						$rs_aprob=$db->query($sql_aprob);
						while(!$rs_aprob->EOF){
							$Anexo_aux = $rs_aprob->fields['BORR_DESC_ANEX'] ;
							$acceso = $rs_aprob->fields['BORR_ACCESO'] ;
							$cod_usua_crea = $rs_aprob->fields["BORR_USUA_CREA"];
							$cod_depe_crea = $rs_aprob->fields["BORR_DEPE_CREA"];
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


						// Proyecto
						$sql_proyecto= "select usua_nomb from usuario u 
							where usua_codi =$cod_usua_crea and depe_codi = $cod_depe_crea";
						$rs_proyecto=$db->query($sql_proyecto);
						while(!$rs_proyecto->EOF){
							$res_proyecto =  ucwords(strtolower($rs_proyecto->fields['USUA_NOMB'] ));
							$rs_proyecto->MoveNext();
						}

					
						//ASUNTO
						$ra_asun =  ucfirst(strtolower($ra_asun));
						
						$municipio = ucwords(mb_strtolower($municipio ,'UTF-8'));
						$municipio = rtrim($municipio);

						$nombre = ucfirst(strtolower($nombre));
						$direccion = ucfirst(strtolower($direccion));
						

						
						if($dpto!='D.C.'){
							$dpto =  ucwords(mb_strtolower($dpto ,'UTF-8'));
						}
						if($dptoDest_r!='D.C.'){
							$dptoDest_r = ucwords(mb_strtolower($dptoDest_r ,'UTF-8'));
						}

						//  echo "dir:$dir";
						//  echo " m $municipio, d $dpto";

						fputs ($fp,"archivoInicial=$linkArchSimple"."\n");
						fputs ($fp,"archivoFinal=$archivoFinal"."\n");
						fputs ($fp,"RAD_S=$rad_salida\n");
						fputs ($fp,"CCRAD_S=$rad_salida\n");						 
						fputs ($fp,"CBRAD_S=*$rad_salida*\n");						 						 
						fputs ($fp,"<Radicado>=$rad_salida\n");
						fputs ($fp,"*RAD_E*=$radicado_p\n");
						fputs ($fp,"CCNRO_BORR=$numBorrador\n");
						fputs ($fp,"*ASUNTO*=$ra_asun\n");
						fputs ($fp,"CCASUNTO=$ra_asun\n");						 
						fputs ($fp,"FECHA_R*=$fecha_hoy_corto\n");
						fputs ($fp,"CCF_RAD_S=$fecha_hoy_corto\n");			
						fputs ($fp,"CCRAD_E=$radicado_p\n");
						fputs ($fp,"CCDESC_ANEXOS=$ane\n");
						fputs ($fp,"CCF_DOCTO1=$usuVoBo\n");
						fputs ($fp,"CCCOPIA_REM=$copiasReg\n");
						fputs ($fp,"FIRMANTE=$usuFirmante\n");

						// fputs($fp, "*DIR_R*=$dir\n");
						// fputs($fp, "DIR_R=$dir\n");

						fputs ($fp,"fecha_r=$fecha_hoy_corto\n");
						fputs ($fp,"ASUNTO=$ra_asun\n");
						

						

			fputs($fp, "RAD_BARRAS=$numradalfresco\n");
			// fputs($fp, "rad_s=$numradalfresco\n");
			fputs($fp, "var_rad_s=$numradalfresco\n");
			fputs ($fp, "rad2_s=$numradalfresco\n");

			// fputs ($fp, "depe=$dependencia\n");
			// fputs ($fp, "DEPE_VAR=$dependencia\n");
			fputs ($fp, "depe_var=$dependencia\n");

			//MEMORANDOS
			if( count($arrayNombres) > 0)
            {
               $arrayUnique = array_unique($arrayNombres);
               $nombreDependencias = implode("", $arrayUnique);
              
               fputs ($fp, "nombredestinatario=$nombreDependencias\n");            
			   fputs ($fp,"*NOM_R*=$nombreDependencias\n");
			   fputs ($fp,"nom_r=$nombreDependencias\n");
			}
			//FIN MEMORANDOS
			//RADICADOS DE SALIDA
			else
			{
				fputs ($fp,"*NOM_R*=$nombre\n");
				fputs ($fp,"nom_r=$nombre\n");
                fputs ($fp, "nombredestinatario=$nombre\n");               
			}

			
			fputs ($fp, "dptodestinatario=$dptoDest_r\n");


			fputs ($fp, "dptoremitente=$dependencia_nombre\n");

			fputs($fp, "DEP_NOM_R=$dep_nom_r\n");
			
			// fputs($fp, "MPIO_R=$muni_nombre_us1\n");
			// fputs($fp, "DEPTO_R=$dpto_nombre_us1\n");
			
			fputs($fp, "fecha_r=$fecha_hoy_corto\n");
			fputs($fp, "FECHA_VAR=$fecha_hoy_corto\n");
			

			if($direccion =='-' || $direccion=='' || $direccion=='NULL' || $direccion=='0'){
			
				$direccion=$municipio.", ".$dpto;
				
				
				fputs ($fp, "*DIR_R*=$direccion\n");
				fputs ($fp, "*MPIO_R*=\n");
				fputs ($fp, "*DEPTO_R*=\n");
				// fputs ($fp, "dir_r=$dir\n");
				// fputs ($fp, "mpio_r=\n");
				// fputs ($fp, "depto_r=\n");
				
			}else {
				
				fputs ($fp, "*DIR_R*=$direccion\n");
				fputs ($fp, "*DEPTO_R*=$dpto\n");
				fputs ($fp, "*MPIO_R*=$municipio\n");
				
				// fputs ($fp, "dir_r=$dir\n");
				// fputs ($fp, "mpio_r=$municipio,\n");
				// fputs ($fp, "depto_r=$dpto\n");
			}
			
			


			fputs ($fp, "vrdia=$ddate\n");
			
			
			fputs($fp, "r_asunto=$ra_asun\n");

			fputs ($fp, "res_proyecto=$res_proyecto\n");
			
			fputs ($fp, "res_reviso=$usuVoBo\n");
			fputs ($fp, "res_aprobacion=$usuFirmas\n");

			
			fputs ($fp, "vrmes=$mdate_nombre\n");
			fputs ($fp, "vranio=$adate\n");
			

			fputs($fp, "resolucion_numero=$resolucion_numero\n");

			fputs($fp, "ley_texto=$Ley\n");
			fputs($fp, "rad_padre=$Radicado_Padre\n");
			fputs($fp, "anexo_r=$Anexo_Nombre\n");
			fputs($fp, "ANEXO_VAR=$Anexo_Nombre\n");

			fputs($fp, "ac_res=$ac_res\n");
			fputs($fp, "ac_pub=$ac_pub\n");
			fputs($fp, "ac_cla=$ac_cla\n");
					
		
			fputs ($fp, "Tabla_Firmantes=$tabla_firmantes\n");
			
			//copias
			
			if(count($arrayNCopias)> 0 )
			{
				//var_dump($arrayNCopias);

				foreach ($arrayNCopias as &$valor) {
					$valor = ucwords($valor);
				}
				$NcUnique = array_unique($arrayNCopias);
				$Ncopias = implode(", ", $NcUnique);
				// $Ncopias = strtolower($Ncopias);
				$copiasReg = "Copia a: $Ncopias";
				
			}
			else{

				$copiasReg = '' ;
			}
			//copias
			fputs($fp, "copias_r=$copiasReg\n");

				 
						 
						 for ($i_count=0;$i_count<count ($campos);$i_count++){
							fputs ($fp,trim($campos[$i_count])."=".trim($datos[$i_count])."\n");
						}
						 fclose($fp);
						 
						$fp = fopen("$ruta_raiz/bodega/masiva/$archInsumo", 'r');
								if ($fp) {
									$contenidoCSV = file("$ruta_raiz/bodega/masiva/$archInsumo");
									fclose($fp);
									$comandoCopia = "cp $ruta_raiz/bodega/masiva/$archInsumo $ruta_raiz/bodegaCombina/tmp/$archInsumo";
									shell_exec($comandoCopia);
									$comandoCopia = "cp $linkarchivo_grabar $ruta_raiz/bodegaCombina/tmp/$nombreArchivo";   
									// echo "< br>prui: $comandoCopia";
									shell_exec($comandoCopia);
									?>
							
									<script>
									window.location="../combina/combinaDoc.php?&archInsumo=<?=$archInsumo?>&linkArchivo=<?=$nombreArchivo?>&ent=<?=$ent?>&link=<?=$linkarchivo_grabar?>";
									</script>
									
									<?php //echo "<A href='verPdfPrevio.php?&numBorrador=$numBorrador&nombreArchivo=$nombreArchivo&archInsumo=$archInsumo'>Espere que salga el mensaje de Combinaci�n Finalizada y luego de Click Aqu� para generar Pdf Borrador $numBorrador </A> ";?>
									
									<?php
								} else {
									echo "<br><b>No hay acceso para crear el archivo $archInsumo <b>";
									exit();
								}
							

						
						return;
					
?>
</body>
</html>