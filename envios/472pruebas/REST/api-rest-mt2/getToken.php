<?php
/*
error_reporting(E_ALL);
ini_set('display_errors', '1');
*/
function getCertificado($tipoFileId, $idPdf, $radicado,$destino,$filaA,$filaB,$filaC,$filaD,$filaE){
		$retornar = "";

		$ruta_raiz = "../..";
		include_once("$ruta_raiz/class_control/anexo.php");
		include_once("$ruta_raiz/class_control/anex_tipo.php");
		include_once "$ruta_raiz/include/tx/Historico.php";

		$krd         = $_SESSION["krd"];
		$dependencia = $_SESSION["dependencia"];
		$db = new ConnectionHandler($ruta_raiz);
		$historico = new Historico($db);
		$url_Api472 = "http://mailcertapi.lleida.net/cgi-bin/mailcertapi.cgi";

 
			
		### PARAMETROS GENERALES DE CONFIGURACION PARA INVOCAR EL SERVICIO
		$action = "list_pdf";
		$user = "supertransporte.gov.co@4-72";
		$password = "SPN2019";

		$sqlFechaHoy= $db->conn->OffsetDate(0,$db->conn->sysTimeStamp);
		$sqlF="SELECT COUNT(*) AS TOTAL FROM ANEXOS WHERE anex_radi_nume=$radicado AND idcertificado = '$idPdf'";
				//echo $sqlF;
				//rerturn;
				$rsF = $db->query($sqlF);
				$cont=0;
				while (!$rsF->EOF) {
					$cont = $rsF->fields["TOTAL"];
					$rsF->MoveNext();
				}

				if($cont<1){


					### SE CONSTRUYE LA CABECERA PARA REALIZAR EL CONSUMO DEL SERVICIO
					$headerF = array('Content-Type: application/x-www-form-urlencoded','Accept: application/xml');


					### PARAMETROS DE CONFIGURACION PARA CAPTURAR EL CERTIFICADO DEL CORREO
					$action = "download_pdf";	
					//$parametros = "action=$action&user=$user&password=$password&file_id=$file_id";
					$positivo="";
					if($filaA=="KO"){
						$positivo="de NO ";
					}
					$descripcion1 = "";
					$descripcion2 = "";
					if($tipoFileId=='file_id'){
						$descripcion = 'Anexo certificado '.$positivo.'entrega mail:'.$destino;
						$descripcion1 = $descripcion . '...registro exitoso en BD';

					}
					else if($tipoFileId=='add_id'){
						$descripcion = 'Anexo acuse de visualizacion, mail:'.$destino;
						$descripcion2 = $descripcion . '...registro exitoso en BD';
					}

					$parametros = "action=$action&user=$user&password=$password&file_id=$idPdf";

					###SE INICIA LA CREACIÓN DEL OBJETO CLIENTE
					$chf = curl_init($url_Api472);
						
					curl_setopt($chf, CURLOPT_RETURNTRANSFER, true); 	// SE OBTIENE UNA RESPUESTA DE LA URL, TRUE SI ES CORRECTO, FALSE SI NO LO ES
					curl_setopt($chf, CURLOPT_POST, true);				// SE ESTABLECE EL VERBO O METODO QUE SE VA A UTILIZAR PARA LA PETICION
					curl_setopt($chf, CURLOPT_SSL_VERIFYHOST, false);
					curl_setopt($chf, CURLOPT_SSL_VERIFYPEER, false);
					curl_setopt($chf, CURLOPT_SSLVERSION, 6);
					curl_setopt($chf, CURLOPT_HTTPHEADER, $headerF); 	// SE DEFINE LA CABECERA DE LA PETICION
					curl_setopt($chf, CURLOPT_POSTFIELDS, $parametros);	// SE ENVIA EL ARRAY CON LA DATA
					//curl_setopt($chf, CURLOPT_POSTFIELDS, 'action=list_pdf&user=mintransporte.gov.co@4-72&password=SPN2019&mail_to=SISTEMAS@CCBUGA.ORG.CO');


					###SE OBTIENE LA RESPUESTA
					$response = curl_exec($chf);
						
					###MUESTRA LOS POSIBLES ERRORES
					$err = curl_error($chf);

					###SE CIERRA EL CURL
					curl_close($chf);


					if ($response) {
						//echo "</pre><br><br>-----Respuesta PDF: --------<br><pre>"; print_r($response); echo "</pre><br>";
			    		$anex       =  new Anexo($db);
					    
					    $hist      = new Historico($db);
					    $anexTip    =  new Anex_tipo($db);

					    $radicado_rem_p=1;
					    
					    $auxnumero=$anex->obtenerMaximoNumeroAnexo($radicado);
					    
						do {
							$auxnumero++;
							$codigo = trim($radicado).trim(str_pad($auxnumero,5,"0",STR_PAD_LEFT));
						}while ($anex->existeAnexo($codigo));
						$archivoconversion=trim("1").trim(trim($radicado)."_".trim($auxnumero).".pdf");
						$anex_codigo=trim($codigo);
						

						$respUpdate="OK";
					    $resp1="OK";
						$bien2 = false;
			            $anoR = substr($radicado,0,4);
						$dep = intval(substr($radicado,4,3));
						$ruta = "../../bodega/".$anoR."/".$dep."/docs/".$archivoconversion;
						$file = fopen($ruta ,"w");
						fwrite($file, $response);
						fclose($file);
						$tamano=filesize($ruta);
						
						$retornar = $descripcion . "... proceso exitoso";

						$isql1 = "insert into anexos (sgd_rem_destino, anex_radi_nume, anex_codigo, anex_tipo
								 ,anex_tamano, anex_solo_lect, anex_creador, anex_desc, anex_numero, anex_nomb_archivo
								 ,anex_borrado, anex_salida, sgd_dir_tipo, anex_depe_creador, sgd_tpr_codigo
								 ,anex_fech_anex, SGD_EXP_NUMERO, MREC_CODI, idcertificado)
								values ($radicado_rem_p,$radicado,'$anex_codigo',7,$tamano,'N','$krd','$descripcion',$auxnumero
										,'$archivoconversion','N','0',$radicado_rem_p,$dependencia,0,$sqlFechaHoy,'','0', $idPdf)";
						$bien = $db->conn->query($isql1);
						//Si actualizo BD correctamente
						if ($bien){
							

			            	$retornar = "registro exitoso en BD";	

				            //$bien = $db->conn->query($isql);
						}
						else{
							//echo "Error al ingresar registro en BD";
							$retornar = "Error al ingresar registro en BD";
						}
						
					} 
					else {
						//echo "Error CURL :" . $response;
						$retornar = "Error CURL :" . $response; // mostramos el error
					}
					if($tipoFileId=='file_id'){
						$filaE = '';
						$descripcion2 = '';
						$descripcion1 = $descripcion . '...registro exitoso en BD';
					}
					else if($tipoFileId=='add_id'){
						$filaB = '';
						$descripcion1 = '';
						$descripcion2 = $descripcion . '...registro exitoso en BD';
					}
					$arrayRad[0]=$radicado;
					$historico->insertarHistorico($arrayRad,$dependencia,$_SESSION["codusuario"],$dependencia,$_SESSION["codusuario"], "Cargue masivo 472: " . $descripcion1.$descripcion2,29);
				}
				else{
					$retornar = "Ya existe el certificado";
					//echo "Ya existe el certificado";
					if($tipoFileId=='file_id'){
						$filaE = '';
						$descripcion2 = '';
						$descripcion1 = "Ya existe el certificado";
					}
					else if($tipoFileId=='add_id'){
						$filaB = '';
						$descripcion1 = '';
						$descripcion2 = "Ya existe el certificado";
					}		
				}
				$estado="NO ENTREGADO";
				if($filaA=="OK"){
					$estado="ENTREGADO";
				}
				$isql2 = "INSERT INTO auditoria_certificados 
							(usuario, fecha, radicado,ok, idcertificadoentrega, 
							 estadocertificadoentrega, mailto, asunto, 
							 idcertificadoapertura, estadocertificadoapertura) 
					      VALUES ('$krd',$sqlFechaHoy,$radicado,'$estado','$filaB','$descripcion1','$filaC','$filaD','$filaE','$descripcion2')";
				

				

				//$retornar=$isql2;
				$bien2 = $db->conn->query($isql2);
	return $retornar;
}

?>