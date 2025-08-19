<?php
	if(!isset($ruta_raiz))
		$ruta_raiz='../..';

	require $ruta_raiz.'/include/guzzle/vendor/autoload.php';	
	//require 'cmisClient/cmis/cmis_repository_wrapper.php';
	use GuzzleHttp\Psr7\Request;
	class alfrescoClientW {

		private $baseurl;
		private $httpClient;
		private $authData; // array(user,pass)
		function __construct($baseurl,$authData,$ruta_raiz='..') {
			
			if($baseurl!=''){
				include "$ruta_raiz/config.php";
				if($baseurl!="workflow"){
					$baseurl=$alfresco_url_api;
				}else{
					$baseurl=$alfresco_url_api_workflow;
				}
				
				$authData=$alfrescoAuth;
				$this->baseurl=$baseurl;
				$this->httpClient = new GuzzleHttp\Client(['base_uri' => $baseurl,'auth' => $authData]);
				$this->authData=$authData;
			}
		}


		/* 
			Funcion para traer una lista de tareas
		*/
		function getTaskList(){
			
			$search_param ='tasks/';
			
			$res=$this->httpClient->get($search_param);
			
			// echo var_dump($res);
			$response=json_decode((string) $res->getBody()); //respuesta de la peticion
			// echo "<pre>";
			// var_dump($response);
			// echo "</pre>";
			return $response;
		}


		/* 
			Funcion para traer una tarea en especifico
		*/
		function getTask($id_task){
			$search_param ='tasks/'.$id_task;
			$res=$this->httpClient->get($search_param);
			$response=json_decode((string) $res->getBody()); //respuesta de la peticion
			return $response;
		}


		/* 
			Funcion para obtener nodos segun el termino buscado
		*/
		function getNode($radicado){
			$search_param ="queries/nodes?term=$radicado";
			$res=$this->httpClient->get($search_param);
			$response=json_decode((string) $res->getBody()); //respuesta de la peticion
			return $response;
		}

		/* 
			Funcion para obtener la imagen principal segun el nodo
		*/
		function getImage($nodo){

			// get /nodes/{nodeId}/content 
			$search_param ="/nodes/$nodo/content?attachment=false";

			$path = "../bodega/prpr11.pdf";
			$file_path = fopen($path,'w');

			
			include "$ruta_raiz/config.php";

			// $prueba = $aClient->getImage("a8e1d490-55a6-4987-97f7-bc259fcf8d37");
			// $prueba = $aClient->getNode("2-2020");
			// $URIF = "http://68.183.104.176/alfresco/api/-default-/public/alfresco/versions/1/nodes/$idnodo/content";
			
			$url = $alfresco_url_api.'nodes/'.$nodo.'/content';

			
			
			// $ch = curl_init($url);
			

			// $data = curl_exec($ch);

			// curl_close($ch);

			$curl = curl_init();
			curl_setopt($curl, CURLOPT_FILE, $file_path);
			
			curl_setopt_array($curl, 
				array(
					CURLOPT_URL => $url,
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_ENCODING => '',
					CURLOPT_MAXREDIRS => 10,
					CURLOPT_TIMEOUT => 0,
					CURLOPT_FOLLOWLOCATION => true,
					CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
					CURLOPT_CUSTOMREQUEST => 'GET',
					CURLOPT_HTTPHEADER => array(
						'Authorization: Basic YWRtaW46YWRtaW4='
					)
				)
			);

			$response = curl_exec($curl);
			curl_close($curl);
			
			fclose($file_path);

			return $response;
		}


		function sendFile($id,$file, $name, $title=null, $descrip=null, $volume=null, $date=null, $digit=null){
			//var_dump($name);
			// $name = "pruebaMacarena.pdf";
			if(!is_null($title)){
				$res=$this->httpClient->post('nodes/'.$id.'/children',
					[ 'multipart' =>[
					['name' => 'name', 'contents' =>$name],
					['name' =>'nodeType', 'contents'=>'minradicacion:AnexosSecundarios' ],
					['name' =>'filedata','contents' =>$file, 'filename' => $name],
					['name' => 'minradicacion:titulo', 'contents' => $title],
					['name' => 'minradicacion:fecha', 'contents' => $date],
					['name' => 'minradicacion:digitalizable', 'contents' => $digit],
					['name' => 'minradicacion:volumen', 'contents' => $volume],
					['name' => 'minradicacion:descripcion', 'contents' => $descrip]]]); 
			}else{
				$res=$this->httpClient->post('nodes/'.$id.'/children',
					[ 'multipart' =>[
					['name' => 'name', 'contents' =>$name],
					['name' =>'nodeType', 'contents'=>'minradicacion:ImagenPrincipal' ],
					['name' =>'filedata','contents' =>$file, 'filename' => $name]]]);
			}
			  
				 
				return json_decode($res->getBody());
		} 
		
		function castNumToAlfresco($numrad,$params,$ent,$coddepe,$consecutivo){
			
			$codParam;
			foreach($params as $param){
			//var_dump($param);
			$param=str_replace(" ",'',$param);
				switch($param){
					case '-':
					$codParam.="-";
					
	
					break;
	
					case 'TIPORAD':	
					$codParam.= $ent;
		
					break;
	
					case 'DEPENDENCIA':
					$codParam.= $coddepe;
					break;
	
					case 'CONSECUTIVO':
		
					$codParam.=$consecutivo;
					break;
					case 'AÑO':
		
					$codParam.= Date("Y");
					break;	
			
				}
			}
			while(substr($codParam,-1)=='-'){
				$codParam=substr($codParam,0,-1);
			}
			
			$type=substr($numrad,-1);
			//return $type.substr($numrad,0,-1);
			return $codParam;
		}
	


		/* 
			Funcion para cambiar el estado de una tarea
			por completa.
		*/
		function updateTask($id_task){
			

			$uri ='tasks/'.$id_task.'?select=state';
			// $uri ='tasks/2345?select=state';
			$uri2 = $this->baseurl.$uri;

			$json = ['state'=>'completed'];
			
			$res = $this->httpClient->request('PUT', $uri, ['json' => $json]);

			// echo "hola2 <br><br><pre>";
			// echo var_dump($res);
			// echo "</pre><br><br>hola2";
			$response=json_decode((string) $res->getBody()); //respuesta de la peticion
			// echo "<pre>";
			// var_dump($response);
			// echo "</pre>";
			return $response;
		}

		/* 
			Funcion para obtener una lista de procesos
		*/
		function getProcessList(){
			
			$uri ='processes/';
			// $uri ='tasks/2345?select=state';
			$uri2 = $this->baseurl.$uri;

			// $json = ['state'=>'completed'];
			
			$res = $this->httpClient->get($uri);

			// echo "hola2 <br><br><pre>";
			// echo var_dump($res);
			// echo "</pre><br><br>hola2";
			$response=json_decode((string) $res->getBody()); //respuesta de la peticion
			// echo "<pre>";
			// var_dump($response);
			// echo "</pre>";
			return $response;
		}

		/* 
			Funcion para obtener los items de un
			proceso en especifico
		*/
		function getProcessItems($id_process){
			
			$uri ='processes/'.$id_process.'/items';
			// $uri ='tasks/2345?select=state';
			$uri2 = $this->baseurl.$uri;

			// $json = ['state'=>'completed'];
			
			$res = $this->httpClient->get($uri);

			// echo "hola2 <br><br><pre>";
			// echo var_dump($res);
			// echo "</pre><br><br>hola2";
			$response=json_decode((string) $res->getBody()); //respuesta de la peticion
			// echo "<pre>";
			// var_dump($response);
			// echo "</pre>";
			return $response;
		}

		/* 
			Funcion para obtener insertar en el proceso un nodo.
		*/
		function postProcessItems($id_process, $id_nodo){
			
			$uri ='processes/'.$id_process.'/items';

			// $json = ['state'=>'completed'];
			$res = $this->httpClient->post($uri,
				['json' =>	[
						["id"=> $id_nodo]
					]
				]
				);

			// echo "hola2 <br><br><pre>";
			// echo var_dump($res);
			// echo "</pre><br><br>hola2";
			$response=json_decode((string) $res->getBody()); //respuesta de la peticion
			// echo "<pre>";
			// var_dump($response);
			// echo "</pre>";
			return $response;
		}

		// /processes/{processId}/items

		
		/****** 
			Manejo de respuestas negativas en la peticion
		******/
		function handleResponse($connection_query){
			//$data_response=array();
			//$ref=$connection_query->getStatusCode()|201;
			if(($connection_query->getStatusCode()|201)==201){
				$data_reponse=json_decode($connection_query->getBody());
			}else
			{ 
				$data_response=0;
			}
			return $data_response;
		}

		//Usuario se loggea en orfeo y este por default trae en la bandeja de entrada trae las carpetas principales 
		///Lueego de que le hace clicck 
		//ConsultarAtributos del usuario
		//Esta funcion devuelve todas las propiedades de un solo usuario o una propiedad en especifico
		function getUserProperties($username,$key=null){
				if(!is_null($username)){
				$search_param='queries/people?term='.$username.'&orderby=id';
						$res=$this->httpClient->get($search_param);
			}
			$response=json_decode((string) $res->getBody()); //respuesta de la peticion

				if(!is_null($key))
				$val=true;
			else
				$val=false;
			
			foreach($response->list->entries as $index=>$values){
			if($val==true)   
				$data=(isset($values->entry->{$key}))?
				$values->entry->{$key}:null;
			else
				$data=$value->entry;	  
			}
			return $data; //retorna todos los datos del usuario o todos uno en particular
		}


	
	

	
   }
?>

