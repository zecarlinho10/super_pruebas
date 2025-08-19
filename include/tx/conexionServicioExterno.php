<?php

  /*
  autenticaciÃ³n con auth 0
  conexiÃ³n usando valores de BD
   */
  /**
   * Clase para maenjar las conexiones a servicios externos, cuya definiciÃ³n se
   * encuentra en la tabla "servicioexterno", de la base de datos.
   */
class servicioExterno
{
    private $db;

    private $token;

    private $tipoConexion;
    private $metodo;
    private $url;
    private $parametros;
    private $respuesta;
    private $adicionalinfo;

    /**
     * Constructor de la clase
     * @param [type] $db conexiÃ³n para la BD
     */
    function __construct($db)
    {
        $this->db = $db;
    }

    /**
     * FunciÃ³n para ingresar un nuevo servicio a la BD
     * @param  string $nombre        Con el que se accedera a la conexiÃ³n
     * @param  string $descripcion   Breve descripciÃ³n de la conexiÃ³n
     * @param  string $tipoconexion  Sea REST o SOAP
     * @param  string $metodo        El metodo de la conexiÃ³n
     * @param  string $url           Url a la que se debe conectar
     * @param  string $parametros    JSON con mapeo de parametros a variables de orfeo.
     * @param  string $respuesta     JSON con mapeo de variables de orfeo a parametros.
     * @param  string $adicionalinfo En caso que se requiera hacer una modifiaciÃ³n a los valores
     * @return [type]                respuesta de la ejecuciÃ³n
     */
    function nuevoServicio($nombre, $descripcion, $tipoconexion, $metodo, $url, $parametros, $respuesta, $adicionalinfo)
    {
        $sql = "insert into servicioexterno (
                nombre,
                descripcion,
                tipoconexion,
                metodo,
                url,
                parametros,
                respuesta,
                adicionalinfo
              )
              values(
                $nombre,
                $descripcion,
                $tipoconexion,
                $metodo,
                $url,
                $parametros,
                $respuesta,
                $adicionalinfo
              )";
        $rs = $this->db->conn->query($sql);
        return $rs;
    }

    function editarServicio()
    {
        $sql = "update servicioexterno
              set  = ''
              where id=";

        $rs = $this->db->conn->query($sql);
    }

    /**
     * EjecuciÃ³n de la conexiÃ³n seleccionada,
     * Guarda los valores de definiciÃ³n de la conexiÃ³n
     * Determina la conexiÃ³n y el tipo para ejecuta la funciÃ³n necesaria.
     * @param  string $nomConexion Nombre de la conexiÃ³n a usar, guardado en BD
     * @return [type]              Resultado de ejecutar la peticiÃ³n.
     */
    function conexion($nomConexion)
    {
        $sql = "select *
              from servicioexterno
              where nombre = '$nomConexion'";
        $rs = $this->db->conn->query($sql);

        $this->tipoConexion = $rs->fields["TIPOCONEXION"];
        $this->metodo = $rs->fields["METODO"];
        $url = $rs->fields["URL"];

        $pattern = '/^\'/'; // Si la cadena empieza con comilla (').
        if (preg_match($pattern, $url)) {
            $url = eval("return $url;"); // Evalua la variable en la url
        }
        $this->url = $url;

        $this->parametros = $rs->fields["PARAMETROS"];
        $this->respuesta = $rs->fields["RESPUESTA"];
        $this->adicionalinfo = $rs->fields["ADICIONALINFO"];

      // echo "<br>tipoConexion: $this->tipoConexion";
      // echo "<br>metodo: $this->metodo";
      // echo "<br>url: $this->url";
      // echo "<br>parametros: $this->parametros";
      // echo "<br>respuesta: $this->respuesta";
      // echo "<br>adicionalinfo: $this->adicionalinfo";

        $conexion = strtoupper($this->tipoConexion);
        $metodo = strtoupper($this->metodo);

      // echo "<br><br>--------------------------<br><br>";
        if ($conexion == 'REST') {
          // echo "peticiÃ³n REST<br>";
            switch ($metodo) {
                case 'GET':
                    // echo "metodo GET";
                    $rsp = $this->restGet();
                    break;
                case 'POST':
                  // echo "metodo POST";
                    $rsp = $this->restPost();
                    break;
                case 'PUT':
                  // echo "metodo PUT";
                    break;
                case 'DELETE':
                  // echo "metodo DELETE";
                    break;
                default:
                  // echo "metodo desconocido";
                    $rsp = false;
            }
        } elseif ($conexion == 'SOAP') {
          // echo "peticiÃ³n SOAP<br>";
            $rsp = false;
        } else {
          // echo "peticiÃ³n desconocida";
            $rsp = false;
        }

      // echo "<br><br>--------------------------<br><br>";
        return $rsp;
    }

    /**
     * Ejecuta el metodo POST, con los valores almacenados en $parametros
     * Guarda la informaciÃ³n como se indica en $respuesta
     * @return [type] Resultado del desglose y ejecuciÃ³n de la conexiÃ³n.
     */
    private function restPost()
    {
        $url = $this->url;
        $parametros = json_decode($this->parametros, true);
        $respuesta = json_decode($this->respuesta, true);
        $adicionalinfo = json_decode($this->adicionalinfo, true);

      // echo "<br>";
      // echo "parametros: ";
      // var_dump($parametros);
      // echo "<br>";
      // echo "respuesta: ";
      // var_dump($respuesta);
      // echo "<br>";
      // echo "adicionalinfo: ";
      // var_dump($adicionalinfo);

      // TODO: cuadrar para si son peticiones previas aal envio o posteriores
        if ($adicionalinfo) {
          // echo "<br><br>adicionalinfo";
            $prepros = [];
            $postpros = [];
            foreach ($adicionalinfo as $clave => $valor) {
                if ($clave) {
                    $data[$clave] = $valor;
                }
            }
        }

        $data = [];
        if ($parametros) {
          // echo "<br>parametros";
            foreach ($parametros as $clave => $valor) {
              // echo "<br>$clave => $valor";
                $data[$clave] = eval("return $valor;");
            }
        }

        $body = json_encode($data);
        $authorization = $this->token ? 'Authorization: ' . $this->token : null;
      // echo "<br>Authorization: $authorization<br>";

        $ch = curl_init("$url");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json', $authorization));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $respBody = curl_exec($ch);
        curl_close($ch);

        $resp = json_decode($respBody, true);
        extract($resp); // convierte cada clave del arreglo en una variable

      // hace la conversiÃ³n para guardar los valores recibidos en las variables
        if ($respuesta) {
          // echo "<br><br>respuesta";
            foreach ($respuesta as $clave => $valor) {
              // echo "<br>$clave => $valor";
                eval("$clave = $$valor;");
            }
        }

      // Realiza los cambios indicados en adicionalinfo si los hay
        if ($adicionalinfo) {
          // echo "<br><br>adicionalinfo";
            foreach ($adicionalinfo as $clave => $valor) {
              // echo "<br>$clave => $valor";
                eval("$valor;");
            }
        }
        return $respBody;//"<div><p>Se ejecuto sin problemas</p></div>";
    }

    /**
     * Ejecuta el metodo GET, con los valores almacenados en $parametros
     * Guarda la informaciÃ³n como se indica en $respuesta
     * @return [type] Resultado del desglose y ejecuciÃ³n de la conexiÃ³n.
     */
    private function restGet()
    {
        $url = $this->url;
        $parametros = json_decode($this->parametros, true);
        $respuesta = json_decode($this->respuesta, true);
        $adicionalinfo = json_decode($this->adicionalinfo, true);

      // echo "<br>";
      // echo "parametros: ";
      // var_dump($parametros);
      // echo "<br>";
      // echo "respuesta: ";
      // var_dump($respuesta);
      // echo "<br>";
      // echo "adicionalinfo: ";
      // var_dump($adicionalinfo);

        $data = [];
        if ($parametros) {
          // echo "<br>parametros";
            foreach ($parametros as $clave => $valor) {
              // echo "<br>$clave => $valor";
                $data[eval("return $clave;")] = eval("return $valor;");
            }
        }

        $authorization = $this->token ? 'Authorization: ' . $this->token : null;
      // echo "<br>Authorization: $authorization";

      // Si hay parametors los adiciona a la url
        $url = $parametros ? $url . '?' . http_build_query($data) : $url;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json', $authorization));
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $respBody = curl_exec($ch);
        curl_close($ch);

        $resp = json_decode($respBody, true);
        extract($resp); // convierte cada clave del arreglo en una variable

      // hace la conversiÃ³n para guardar los valores recibidos en las variables
        if ($respuesta) {
          // echo "<br><br>respuesta";
            foreach ($respuesta as $clave => $valor) {
              // echo "<br>$clave => $valor";
                eval("$clave = $$valor;");
            }
        }

      // Realiza los cambios indicados en adicionalinfo si los hay
        if ($adicionalinfo) {
          // echo "<br><br>adicionalinfo";
            foreach ($adicionalinfo as $clave => $valor) {
              // echo "<br>$clave => $valor";
                eval("$valor;");
            }
        }

        return $respBody;//"<div><p>Se ejecuto sin problemas</p></div>";
    }

    function getFacturacion($radi_nume_radi, $jsonData)
    {
        $url = 'https://habilitacion.tributo.com.co/RecepcionDocumentos/API/api/DocumentReception/GetAceptacionRechazoDocumento';
        $jsonDatad = json_decode($jsonData, true);
        $body = array("NumeroRadicado" => $radi_nume_radi,
                      "CodigoAceptacionRechazo" => $jsonDatad['ACEPTACION'],
                      "CausalRechazo" => $jsonDatad['CAUSALRECHAZO'],
                      "Observaciones" => $jsonDatad['OBSERVACION'],
                      "Usuario" => "icetexinstitucional2020@gmail.com",
                      "Clave" => "5994471abb01112afcc18159f6cc74b4f511b99806da59b3caf5a9c173cacfc5");
        $body  = json_encode($body);
	$sqli = "insert into log_servicio(radi_nume_radi,body,date_send)values('$radi_nume_radi','$body',now()) RETURNING id;";
	$rs = $this->db->conn->Execute($sqli);
	$ids = $rs->fields['ID'];
//	var_dump($body);
        $ch = curl_init("$url");
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
	$respBody = curl_exec($ch);
	$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
//	var_dump($respBody);
        curl_close($ch);
        $resp = json_decode($respBody, true);
	$sqlu = "update log_servicio set response='$respBody',date_recibe=now(),status='$code' where id='$ids'";
        $rs = $this->db->conn->Execute($sqlu);
        return $resp;
    }

    function initCosmos($url,$radi_nume_radi,$data){
	$xmlbody=$this->getxml($data,$radi_nume_radi);    
        $headers = array(
                  "Content-type: text/xml;charset=\"utf-8\"",
                  "Accept: text/xml",
                  "Cache-Control: no-cache",
                  "Pragma: no-cache",
                  "SOAPAction: http://tempuri.org/ws_Interfaz_mercurioSoap/ingresarDatosSistemaMercurio", 
                  "Content-length: ".strlen($xmlbody),
        );
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $xmlbody);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	$bodyxml = htmlspecialchars($xmlbody,ENT_QUOTES);
        $sqli = "insert into log_servicio(radi_nume_radi,body,date_send)values('$radi_nume_radi','$xmlbody',now()) RETURNING id;";
        $rs = $this->db->conn->Execute($sqli);
        $ids = $rs->fields['ID'];
	$respBody = curl_exec($ch);
	$bodyResp = htmlspecialchars($respBody,ENT_QUOTES);
	$sqlu = "update log_servicio set response='$bodyResp',date_recibe=now(),status='$code' where id='$ids'";
	$rs = $this->db->conn->Execute($sqlu);
	$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $parser = simplexml_load_string($respBody);
        $namespace=$parser->getNamespaces(true);
	try{
           $respuesta = $parser->children('s',true)->Body->children('',true)->ingresarDatosSistemaMercurioResponse->ingresarDatosSistemaMercurioResult->children('a',true); 
	}catch(Exception $e){
	   $answer=array('status'=>false,'msg'=>$resultado);
	}
	$respuestaJson = json_decode(json_encode($respuesta),true);
	curl_close($ch);
	$resultado = $respuestaJson['transaccion']['descripcionTransaccion'];
	$pos =strpos($resultado, 'No_Caso');
	if($pos === false){
	   $answer=array('status'=>false,'msg'=>$resultado);
	}else{
	   $answer=array('status'=>true,'msg'=>explode(':',$resultado)[1]);
	}
	return $answer;
     }

    function getxml($data,$radi_nume_radi){
        $cedula_usuario_primer_paso=$data['cedula_usuario_primer_paso'];
        $desc_solicitud= $data['desc_solicitud'];
        $departamento=$data['departamento'];
        $direccion=$data['direccion'];
        $idEntidadSolicitante=$data['idEntidadSolicitante'];
        $municipio=$data['municipio'];
        $nombre_apellido=$data['nombre_apellido'];
        $telefono=$data['telefono'];
        $tipEntidadSolicitante=$data['tipEntidadSolicitante'];
        $fec_radicacion=$data['fec_radicacion'];
        $id_asunto=$data['id_asunto'];
	$server = $_SERVER["HTTP_HOST"];
        $rutaAmbiente = explode("/",$_SERVER["REQUEST_URI"]);
        $ambiente = $rutaAmbiente[1];
	$verificacion=$data['verificacion'];
        $ruta = "$server/$ambiente/linkArchivo.php?numrad=$radi_nume_radi/$verificacion";
        $observaciones=$data['observaciones'];
	$tip_documento=$data['tip_documento'];
	$xmlbody = <<<EOT
	<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:tem="http://tempuri.org/" xmlns:coem="http://schemas.datacontract.org/2004/07/coem.interfaces.comunes">
   	<soapenv:Header/>
   	<soapenv:Body>
      	<tem:ingresarDatosSistemaMercurio>
         <!--Optional:-->
         <tem:create_case>
            <!--Optional:-->
            <coem:cedula_usuario_primer_paso>$cedula_usuario_primer_paso</coem:cedula_usuario_primer_paso>
            <!--Optional:-->
            <coem:desc_solicitud>$desc_solicitud</coem:desc_solicitud>
            <!--Optional:-->
            <coem:entidadSolicitante>
               <!--Optional:-->
               <coem:departamento>$departamento</coem:departamento>
               <!--Optional:-->
               <coem:direccion>$direccion</coem:direccion>
               <!--Optional:-->
               <coem:idEntidadSolicitante>$idEntidadSolicitante</coem:idEntidadSolicitante>
               <!--Optional:-->
               <coem:municipio>$municipio</coem:municipio>
               <!--Optional:-->
               <coem:nombre_apellido>$nombre_apellido </coem:nombre_apellido>
               <!--Optional:-->
               <coem:telefono>$telefono</coem:telefono>
               <!--Optional:-->
               <coem:tipEntidadSolicitante>$tipEntidadSolicitante</coem:tipEntidadSolicitante>
	    </coem:entidadSolicitante>
	    <!--Optional:-->
            <coem:fec_radicacion>$fec_radicacion</coem:fec_radicacion>
            <!--Optional:-->
            <coem:idMercurio_usuario_primer_paso>$cedula_usuario_primer_paso</coem:idMercurio_usuario_primer_paso>
            <!--Optional:-->
            <coem:id_asunto>$id_asunto</coem:id_asunto>
            <!--Optional:-->
            <coem:id_ruta>$ruta</coem:id_ruta>
            <!--Optional:-->
            <coem:no_radicado>$radi_nume_radi</coem:no_radicado>
            <!--Optional:-->
            <coem:observaciones>$observaciones</coem:observaciones>
            <!--Optional:-->
            <coem:tip_documento>$tip_documento</coem:tip_documento>
         </tem:create_case>
      </tem:ingresarDatosSistemaMercurio>
   </soapenv:Body>
</soapenv:Envelope>
EOT;
	return $xmlbody;
	
     }
}
