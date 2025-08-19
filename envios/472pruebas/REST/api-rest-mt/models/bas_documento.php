<?php
require_once 'config/database.php';

class BasDocumento
{
    private $conn;
	/*  
	private $wsdl = "https://mintransporte.correocertificado4-72.com.co/webService.php?wsdl";
	private $usuario = "mintransporte@mintransporte.gov.co";
	private $password = "29938bfea5c259bbb283bcf447227672d1c39cfd"; // Reemplaza con la URL del WSDL del servicio SOAP
	
	private $wsdl = "https://test.correocertificado4-72.com.co/webService.php?wsdl";
	private $usuario = "XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX";
	private $password = "XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX"; // PASWWORD CIFRADO EN SHA1
	*/
	private $wsdl = "https://supertransporte.correocertificado4-72.com.co/webService.php?wsdl";
	private $usuario = "supertransporte@supertransporte.gov.co";
	private $password = "d7c678ad8d7b8f0c2955004047714e724856aeff"; //Acá va la contraseña en hash1
	
	private $ruta = 'bodega2/Certificados/'; //RUTA DONDE VA A QUEDAR EL ARCHIVO DEL CERTIFICADO
    public $respueta = array(
        "ok" => '',
        "msg" => '',
        "history" => '',
    );
    public $msgrta = array(
        "cadenab64" => '',
    );

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function autentica()
    {
        
    }

    public function consulta($data)
    {        
        try {
            $id_idmensaje = $data['idmensaje'];
            $id_estado = $data['estado'];
            $id_decripcion = $data['descripcion'];
            $id_fecha = $data['fecha_evento'];
            
            $query = 'SELECT * FROM SGD_RENV_REGENVIO WHERE ID_ENVIO = :idmensaje';
			
			### SE REGISTRA EN EL LOG, EL INGRESO AL INICIO DE ESTA FUNCION
			error_log("\n\n 1. Se consume el WS con el id:".$id_idmensaje.", en la fecha ".date("F j, Y, g:i:s a"),3,"/var/www/html/orfeo/InteroperabilidadREST/api-rest-mt/models/log_info.txt");

            //$query = 'SELECT * FROM SGD_RENV_REGENVIO';  
            //echo ($query);
            $stid = oci_parse($this->conn, $query);
            oci_bind_by_name($stid,':idmensaje',$id_idmensaje);
            oci_execute($stid);
            $num_rows = oci_fetch_all($stid, $result, null, null, OCI_FETCHSTATEMENT_BY_ROW);
            
            if ($num_rows > 0) {
                $this->respueta['ok'] = true;
                $this->respueta['msg'] = "[200] Se creo correctamente!";
				
				$result_id="";
				$fecha="";
				$numero_radicado="";
				$mail="";
				
                while (($row = oci_fetch_array($stid, OCI_ASSOC)) != false) {
                    $result[] = $row;
                }
				
				oci_free_statement($stid);
                $this->respueta['history'] = ($result);
				
				// Opciones de autenticación para el servicio SOAP
				$options = array(
					"style" => SOAP_RPC,
					"use" => SOAP_ENCODED,
					"soap_version" => SOAP_1_2,
					"cache_wsdl" => WSDL_CACHE_NONE,
					"connection_timeout" => 60,
					"trace" => true,
					"encoding" => "UTF-8",
					"exceptions" => false
					
				);
				$query = 'SELECT * FROM SGD_RENV_REGENVIO WHERE ID_ENVIO = :idmensaje';
				$stid = oci_parse($this->conn, $query);
				oci_bind_by_name($stid,':idmensaje',$id_idmensaje);
				oci_execute($stid);
				$row = oci_fetch_array($stid, OCI_ASSOC);
				if ($row) {
                    $result_id = $row["ID_ENVIO"];
					$fecha = substr($row["RADI_NUME_SAL"], 0, 4);
					$numero_radicado = $row["RADI_NUME_SAL"];
					$mail = $row['SGD_RENV_NOMBRE'];


					### SE REGISTRA EN EL LOG, EL INGRESO AL INICIO DE ESTA FUNCION
					error_log("\n 2. Si existe el ID con el numero de radicado:".$numero_radicado.", fecha ".date("F j, Y, g:i:s a"),3,"/var/www/html/orfeo/InteroperabilidadREST/api-rest-mt/models/log_info.txt");
                
                }
				try {
					// Crear instancia de SoapClient
					//Enviamos el Request
					$soap = new SoapClient($this->wsdl, $options);
					$soap->__setSoapHeaders(soapClientWSSecurityHeader($this->usuario, $this->password));
					$request_data = array('ObtenerTokenRequest'=>array(
						"idUsuario"=>$this->usuario,//strtolower($mail),
						"idMensaje"=>$result_id,
						"generarPDF"=>true
					));
					// Llamar a un método del servicio SOAP (por ejemplo, "ObtenerInformacion")
					$object = $soap->__soapCall('ObtenerToken', $request_data);

					// Procesar el resultado
					$respuesta = json_decode(json_encode($object), true);
					
					$mensaje = explode("=",$respuesta['hash']);
					
					$Token = $mensaje[3] ;
					$carpeta = $this->ruta.$fecha.'/'.$numero_radicado.'_';
					
					/*
					if (!is_dir($carpeta)) 
					{
						mkdir($carpeta, 0777, true);  // El tercer parámetro "true" crea directorios recursivamente
					}
					*/

					$ruta_guardado = $carpeta.$result_id.'.pdf';
					$path = $fecha.'/'.$numero_radicado.'_'.$result_id.'.pdf';

					//echo json_encode($respuesta);
					// Decodificar el base64 a datos binarios (bytes) del archivo PDF
					$pdf_data = base64_decode($Token);

					// Guardar el archivo en la carpeta especificada
					if($Token != "")
					{
						$archivo_guardado = file_put_contents($ruta_guardado, $pdf_data);
							
						oci_free_statement($stid);
						if ($archivo_guardado !== false) 
						{
							//echo "Archivo guardado exitosamente.";
							// printf($id_idmensaje);
							// update tabla con campo $id_idmensaje * ruta 
							$query_svae = '	UPDATE 	SGD_RENV_REGENVIO 
											SET 	SGD_RENV_RUTA_ANEXO = \''.$path.'\' 
											WHERE 	ID_ENVIO = \''.$result_id.'\'';
							
							$stid = oci_parse($this->conn, $query_svae);
							oci_execute($stid);					
							error_log("\n 3. Se consulta la informacion del id:".$id_idmensaje.", Se ejecuta correctamente, en la fecha ".date("F j, Y, g:i a"),3,"/var/www/html/orfeo/InteroperabilidadREST/api-rest-mt/models/log_info.txt");							
						} 
						else 
						{
							//echo "Error al guardar el archivo.";
							error_log("\n 4. Se consulta la informacion del id:".$id_idmensaje.", error guardando el archivo en la carpeta, en la fecha ".date("F j, Y, g:i:s a"),3,"/var/www/html/orfeo/InteroperabilidadREST/api-rest-mt/models/log_info.txt");
							$this->respueta['ok'] = false;
							$this->respueta['msg'] = '[500] Ha ocurrido un error inesperado!';
						}
					}
					else
					{
							error_log("\n 5. Se consulta la informacion del id:".$id_idmensaje.", no obtuvo el archivo desde el servicio soap, en la fecha ".date("F j, Y, g:i:s a"),3,"/var/www/html/orfeo//InteroperabilidadREST/api-rest-mt/models/log_info.txt");
							$this->respueta['ok'] = false;
							$this->respueta['msg'] = '[500] Ha ocurrido un error inesperado!';
					}
					
					$this->msgrta['cadenab64'] = $Token;
				} 
				catch (SoapFault $e) {
					// Manejo de errores
					error_log("\n 6. Se consulta la informacion del id:".$id_idmensaje.", error consumiendo el servicio soap, en la fecha ".date("F j, Y, g:i:s a"),3,"/var/www/html/orfeo/InteroperabilidadREST/api-rest-mt/models/log_info.txt");
					$this->respueta['ok'] = false;
					$this->respueta['msg'] = '[500] Ha ocurrido un error inesperado!';
				}
            } 
            else 
            {
				error_log("\n 7. Se consulta la informacion del id:".$id_idmensaje.", no se encontraron los correos, en la fecha ".date("F j, Y, g:i:s a"),3,"/var/www/html/orfeo/InteroperabilidadREST/api-rest-mt/models/log_info.txt");
                $this->respueta['ok'] = false;
                $this->respueta['msg'] = '[404] No existe el Email que estas buscando!';
            }
        } 
        catch (PDOException $e) 
        {
            $this->respueta['ok'] = false;
            $this->respueta['msg'] = '[404] No existe el Email que estas buscando!';

            error_log("\n 8. Ingreso por el catch de la funcion consulta:".$id_idmensaje.", en la fecha ".date("F j, Y, g:i:s a"),3,"/var/www/html/orfeo/InteroperabilidadREST/api-rest-mt/models/log_info.txt");
        }
        return $this->respueta;
    }



    public function generar($data)
    {        
        try {            
            $cadena = $data['id_user'];
            $codificado = base64_encode($cadena);
            $decodificado = base64_decode($codificado);
			$query = 'SELECT * FROM SGD_RENV_REGENVIO WHERE ID_ENVIO = :idmensaje';
            //$query = 'SELECT * FROM SGD_RENV_REGENVIO';  
            
            $stid = oci_parse($this->conn, $query);
            oci_bind_by_name($stid,':idmensaje',$cadena);
            oci_execute($stid);
                
            $this->msgrta['ok'] = true;
            $this->msgrta['msg'] = "[200] Se creo correctamente!";
			$row = oci_fetch_array($stid, OCI_ASSOC);
			
			if ($row) 
			{
                $result = $row["ID_ENVIO"];
				$fecha = substr($row["RADI_NUME_SAL"], 0, 4);
				$numero_radicado = $row["RADI_NUME_SAL"];
				$mail = $row['SGD_RENV_NOMBRE'];
            }

			// Opciones de autenticación para el servicio SOAP
			$options = array(	"style" => SOAP_RPC,
								"use" => SOAP_ENCODED,
								"soap_version" => SOAP_1_2,
								"cache_wsdl" => WSDL_CACHE_NONE,
								"connection_timeout" => 60,
								"trace" => true,
								"encoding" => "UTF-8",
								"exceptions" => false	
							);

			try {
				// Crear instancia de SoapClient
				//Enviamos el Request
				$soap = new SoapClient($this->wsdl, $options);
				$soap->__setSoapHeaders(soapClientWSSecurityHeader($this->usuario, $this->password));
				$request_data = array('ObtenerTokenRequest'=>array(
					"idUsuario"=>$mail,
					"idMensaje"=>$result,
					"generarPDF"=>true
				));
				// Llamar a un método del servicio SOAP (por ejemplo, "ObtenerInformacion")
				$object = $soap->__soapCall('ObtenerToken', $request_data);

				// Procesar el resultado
				$respuesta = json_decode(json_encode($object), true);
				

				$mensaje = explode("=",$respuesta['hash']);
				echo implode($mensaje);
				$Token = $mensaje[3] ;
				$carpeta = $this->ruta.$fecha.'/'.$numero_radicado.'_';
				
				/*
				if (!is_dir($carpeta)) {
					mkdir($carpeta, 0777, true);  // El tercer parámetro "true" crea directorios recursivamente
				}
				*/

				$ruta_guardado = $carpeta.$result.'.pdf';

				// Decodificar el base64 a datos binarios (bytes) del archivo PDF
				$pdf_data = base64_decode($Token);

				// Guardar el archivo en la carpeta especificada
				$archivo_guardado = file_put_contents($ruta_guardado, "data:application/pdf;base64,".$pdf_data);

				if ($archivo_guardado !== false) 
				{
					//echo "Archivo guardado exitosamente.";
				} 
				else 
				{
					//echo "Error al guardar el archivo.";
				}
				$this->msgrta['cadenab64'] = $Token;
			} 
			catch (SoapFault $e) 
			{
				// Manejo de errores
				$this->msgrta['cadenab64'] = (json_encode($e));
				echo "Error: " . $e->getMessage();
			}
            $this->msgrta['history'] = ($ruta_guardado);
				
            //print " $cadena Cadena codificada:   $codificado , decodificado es :  $decodificado      ";            
            
			oci_free_statement($stid);
			oci_close($this->conn);
            //$this->msgrta['msg64'] = '[200] Se recibio Correctamente!';
        } 
        catch (PDOException $e) 
        {
            $this->respueta['cadenab64'] = 'err';
            //$this->respueta['msg'] = 'error: ' . $e->getMessage();
        }
        
        return $this->msgrta;
    }


    public function createdos($data)
    {        
        try 
        {
            $id_user = $data['id_user'];   
            $query = 'SELECT * FROM`bas_categoria` WHERE id_user = :id';
            $statement = $this->conn->prepare($query);            
            $statement->bindParam(":id", $id_user, PDO::PARAM_INT);
            print_r($id_user);
            $statement->execute();
            

            
            if ($statement->rowCount() > 0) 
            {
                $this->respueta['status'] = 'ok';
                $this->respueta['msg'] = $statement->fetch(PDO::FETCH_ASSOC);
            } 
            else 
            {
                $this->respueta['msg'] = 'No se encuentra el documento consultado';
            }

        } 
        catch (PDOException $e) 
        {
            $this->respueta['ok'] = 'err';
            $this->respueta['msg'] = 'error: ' . $e->getMessage();
        }
        return $this->respueta;
    }


	/*
    public function getparamstoUpdate($input)
    {
        $filterParams = [];
        foreach ($input as $param => $value) {
            $filterParams[] = "$param=:$param";
        }
        return implode(", ", $filterParams);
    }
	*/

	//Asociar todos los parametros a un sql
	public function bindAllValues($statement, $params)
	{
    	foreach ($params as $param => $value) {
        	$statement->bindValue(':' . $param, $value);
    	}
    	return $statement;
	}
	
}


function soapClientWSSecurityHeader($user, $password)
{
    // Creating date using yyyy-mm-ddThh:mm:ssZ format
    $tm_created = gmdate('Y-m-d\TH:i:s\Z');
    $tm_expires = gmdate('Y-m-d\TH:i:s\Z', gmdate('U') + 180); //only necessary if using the timestamp element

    // Generating and encoding a random number
    $simple_nonce = mt_rand();
    $encoded_nonce = base64_encode($simple_nonce);

    // Compiling WSS string
    $passdigest = base64_encode(sha1($simple_nonce . $tm_created . $password, true));

    // Initializing namespaces
    $ns_wsse = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd';
    $ns_wsu = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd';
    $password_type = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordDigest';
    $encoding_type = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-soap-message-security-1.0#Base64Binary';

    // Creating WSS identification header using SimpleXML
    $root = new SimpleXMLElement('<root/>');

    $security = $root->addChild('wsse:Security', null, $ns_wsse);

    $usernameToken = $security->addChild('wsse:UsernameToken', null, $ns_wsse);
    
    $usernameToken->addChild('wsse:Username', $user, $ns_wsse);
    
    $usernameToken->addChild('wsse:Password', $passdigest, $ns_wsse)->addAttribute('Type', $password_type);
    $usernameToken->addChild('wsse:Nonce', $encoded_nonce, $ns_wsse)->addAttribute('EncodingType', $encoding_type);
    $usernameToken->addChild('wsu:Created', $tm_created);


    // Recovering XML value from that object
    $root->registerXPathNamespace('wsse', $ns_wsse);
    $full = $root->xpath('/root/wsse:Security');
    $auth = $full[0]->asXML();
            
    return new SoapHeader($ns_wsse, 'Security', new SoapVar($auth, XSD_ANYXML), true);
}