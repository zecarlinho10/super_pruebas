<?php


if(!isset($ruta_raiz))
	$ruta_raiz='../..';

require $ruta_raiz.'/include/guzzle/vendor/autoload.php';	
require 'cmisClient/cmis/cmis_repository_wrapper.php';
class alfrescoClient {

	private $baseurl;
	private $httpClient;
	private $authData; // array(user,pass)
	function __construct($baseurl,$authData,$ruta_raiz='..') {
		if($baseurl!=''){
			include "$ruta_raiz/config.php";
			$baseurl=$alfresco_url_api;
			$authData=$alfrescoAuth;
			$this->baseurl=$baseurl;
			$this->httpClient = new GuzzleHttp\Client(['base_uri' => $baseurl,'auth' => $authData]);
			$this->authData=$authData;
		}
	}

	 


	
	//Manejo de respuestas negativas en la peticion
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

	//Consulta de los Folders de un usuario
	function getSitesFolderByUser($id){
	    if(!is_null($id)){
		     $search_param='people/'.$id.'/sites';
                     $res=$this->httpClient->get($search_param);
	     }
	     $response=json_decode((string) $res->getBody()); //respuesta de la peticion
	     return $response; 	
	}
	//funncion para obtener la informacion de contendores que pertenecen un sitie
	
	//Esta Funcion puede desplegar las carpetas 
/*	function getElementSite($idSite, $containerId=null){
               
                $routeContainer='/containers';   
		if(!is_null($containerId))
			$routeContainer=$routeContainer.$containderId;

		if(!is_null($id)){


		     $search_param='/sites/'.$idSite.$routeContainer;
                     $res=$this->httpClient->get($search_param);
	     }
		$response=json_decode((string) $res->getBody()); respuesta de la peticion
                return $response;
			
	
	} 	
	
	function querySitebyUser($id){
		Primero consulto en sites-este usuraio
				//$res=$this->httpClient->get 
			
			}
		//Agregar usuario a Alfresco 
			function insertUserSite($id){
		//Metodo poost
			if(!isset($user)){
				$res=$this-httpClient->get
			}
	}
	function insertUserSystem($id){
	}
        */
	
	function getFolderContent($id=null){
	//	$res = $this->httpClient->request('GET', 'nodes/-my-/children');
		// anterior tambien funciona
		if(is_null($id) && $this->$authData[0])
			$res = $this->httpClient->get('nodes/-my-/children');
		else
			$res = $this->httpClient->get('nodes/'.$id.'/children');
		return json_decode((string) $res->getBody());
	}


// $properties && $aspects deben ser arreglos
	function createFile($parentId='-my-',$name='MyRadFromOrfeo.txt', $type='cm:content',$properties=null,$aspects=null){

		//Multiples nodos, se asume que vienen con sus cprrespondientes properties y aspects
		if(is_array($name)){
			for($i=0;$i<count($name);$i++){
				if(is_array($type)){
					if(!is_null($type[$i]))
						$json[] = ['name'=>$name[$i],'nodeType'=>$type[$i],'properties'=>$properties[$i],'aspectNames'=>$aspects[$i]];
					else
						$json[] = ['name'=>$name[$i],'nodeType'=>$type[0],'properties'=>$properties[$i],'aspectNames'=>$aspects[$i]];
				}else{
					$json[] = ['name'=>$name[$i],'nodeType'=>$type,'properties'=>$properties[$i],'aspectNames'=>$aspects[$i]];
				}
			}
			//$json = [['name' => $name[0] , 'nodeType'=>$type],['name' => $name[1] , 'nodeType'=>$type]];

		}elseif(is_null($properties)){
			$json = [
				'name'=>$name,
				'nodeType'=>$type,
			];
		}else if(!is_null($aspects)){
			$json = [
				'name'=>$name,
				'nodeType'=>$type,
				'properties'=>$properties,
				'aspectNames'=>$aspects
			];
		}else {
			$json = [
				'name'=>$name,
				'nodeType'=>$type,
				'properties'=>$properties,
			];
		}
		try {

			$res=$this->httpClient->post('nodes/'.$parentId.'/children',
			[
				'json' => $json
			]);
		//	var_dump($res);	
			return	$res;
		} catch (exception $e) {
			//echo "******aaaaaa***";
		//	var_dump($e);
		}
	}
	function modifyNode($id,$name=null, $type=null,$properties=null,$aspects=null){
		// if(!is_null($name))
		// if(!is_null($type))
		if(is_null($properties) && !is_null($aspects)){
			$res=$this->httpClient->put('nodes/'.$id,[
				'json' => [
		//			'name'=>$name,
		//			'nodeType'=>'cm:content',
					'aspectNames'=>$aspects
				]
			]);
		} else {
			$res=$this->httpClient->put('nodes/'.$id,[
				'json' => [
		//			'name'=>$name,
		//			'nodeType'=>$type,
					'properties'=>$properties,
					'aspectNames'=>$aspects
				]
			]);
		}
		//var_dump($res);
	}


	function queryNodeByRadinum($radinum){
		$info_rad=array();
		$str_value='term='.$radiNum.'&fields=id,name';
		
	       try{
		       $res=$this->httpClient->get('queries/nodes?'.$str_value);
	       }catch (\GuzzleHttp\Exception\BadResponseException $e) {
		    return $e->getResponse()->getBody()->getContents();
		}
		if($res->getStatusCode()==200){
		$data_res=json_decode($res->getBody());
		foreach($data_res->list->entries as $index=>$values){
		     if(isset($values))$info_rad[]=$values;
		} 	
		//return $data_res->list->entries[0]->entry->id;	
		}
		return $info_rad;
	}


      /*function upfile($path,$id){
	      $res=$this->httpClient->put('nodes/'.$id.'/content',['headers'=>['content-type' => 'application/octet-stream'] ,'form_params' =>[ fopen("$path/bodega/2020/900/20209002352.pdf",'r')]]); 
		      
		     // [ 'multipart' =>[['name' =>'20209002352','contents' =>fopen("$path/bodega/2020/900/20209002352.pdf",'r'), 'filename' => '20209002352.pdf']]]); 
           return json_decode($res->getStatusCode());       
      }
*/

	function getID($rad){
		     $search = "";	
		     $search_param='nodes/-my-/children?'.$search;
                     $res=$this->httpClient->get($search_param);
	     	     $response=json_decode((string) $res->getBody()); //respuesta de la peticion
		     return $response;	
	}

	
	function sendFile($path,$id,$file,$title=null, $descrip=null, $volume=null, $date=null, $digit=null){
		//var_dump($name);
		if(!is_null($title)){
			$res=$this->httpClient->post('nodes/'.$id.'/children',
				[ 'multipart' =>[
				['name' => 'name', 'contents' =>$name],
				['name' =>'nodeType', 'contents'=>'minradicacion:AnexosSecundarios' ],
				['name' =>'filedata','contents' =>fopen($file,'r'), 'filename' => $name],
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
				['name' =>'filedata','contents' =>fopen($file,'r'), 'filename' => $name]]]);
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

	function castNumToOrfeo($numrad){
		$type=substr($numrad,0,1);
		return substr($numrad,1).$type;
	}
	
	
	function generalSendFile($path,$fileName,$properties=null,$name,$aspects=null,$nodeType,$nodeId=null){

                if(is_null($nodeId)){
		
		       $nodeParent='-my-';

		}else{
		
		       $nodeParent=$nodeId;
		}
	        $arr_multipart=array();
		if(!is_null($path)&&!is_null($name)){
		
			if(count($properties)>0){
				foreach($properties as $index => $values){
				
				     $arr_multipart[]=["name" => $index, "contents" => $values];
				
				}			
			
			}
			if(count($aspects)>0){
				foreach($aspects as $index =>$values){
				    $arr_multipart[]=["name" => "aspects", "contents" => $values];
				
				
				}
			
			}
			$arr_multipart[]=["name" => "name", "contents" => $name];                      
			$arr_multipart[]=["name" => "nodeType", "contents" =>$nodeType];
                        $arr_multipart[]=["name" => "filedata", "contents" =>fopen($path, 'r'), "filename" => $fileName];
		 	//Posteriormente adiciono 
			$res=$this->httpClient->post("nodes/$nodeParent/children",["multipart" => $arr_multipart]);
			if($res->getStatusCode()==201){
			   
			   $status_send=json_decode((string)$res->getBody());
			}

		}else{
		
		         $status_send=array();
		}
		  return $status_send;
	
	}

	function getGroups(){
                     $res=$this->httpClient->get('groups/');
	     	     //$response=json_decode((string) $res->getBody()); //respuesta de la peticion
		     return json_decode((string) $res->getBody());
	}
	function getUsersByGroup($groupId){
                     $res=$this->httpClient->get("groups/$groupId/members?skipCount=0&maxItems=100&where=(memberType='PERSON')");
		     return json_decode((string) $res->getBody());
	}

//CMIS FUNCTION
	///Aqui coloco una funcion generica en la quee se envian sus metadatos mas el acontenido como tal
	function queryCmis($rad){
  		  $repo_url     = 'http://68.183.104.176/alfresco/api/-default-/public/cmis/versions/1.1/browser/root';
  		  $repo_username= 'admin';
  		  $repo_password= 'admin';
  		  $query        ="SELECT cmis:objectId FROM cmis:folder WHERE cmis:name = $rad";

  		  $client = new CMISService($repo_url, $repo_username, $repo_password);
 		   $objs   = $client->query($query);

  			  foreach($objs->objectList as $obj)
  			  {
   			    print_r($obj);
  			  }
	}
	function replacePrincipalImage($nodeId,$file){
		try{
                     //$res=$this->httpClient->get("nodes/$nodeId/children");
                     $res=$this->httpClient->get("nodes/$nodeId/children?where=(nodeType='minradicacion:ImagenPrincipal')");
		     //var_dump($res);
		     //var_dump($res->getBody());
	     	     $response=json_decode((string) $res->getBody()); //respuesta de la peticion
		     //var_dump($response);
		     for($i=0;$i<$response->list->pagination->count;$i++){
		     }
			$res=$this->httpClient->put('nodes/'.$response->list->entries[$i-1]->entry->id.'/content?majorVersion=true',
				['body' =>fopen($file,'r')]);
		    //return $this->downloadFile($response->list->entries[$i]->entry->id);
			return json_decode($res->getBody());
		} catch(exception $e){
			return false;
			}
	}
	function downloadPrincipalImage($nodeId){
		try{
                     //$res=$this->httpClient->get("nodes/$nodeId/children");
                     $res=$this->httpClient->get("nodes/$nodeId/children?where=(nodeType='minradicacion:ImagenPrincipal')");
		     //var_dump($res);
		     //var_dump($res->getBody());
	     	     $response=json_decode((string) $res->getBody()); //respuesta de la peticion
		     $j=0;
		     for($i=0;$i<$response->list->pagination->count;$i++){
			if($response->list->entries[$i]->entry->content->mimeType == 'application/pdf')
				$j=$i;
		     }
		     if($j==0)
			     $j=$i-1;
		    return $this->downloadFile($response->list->entries[$i-1]->entry->id);
		} catch(exception $e){
			return false;
		}

	}
	function downloadFile($nodeId){
		try{
                     $res=$this->httpClient->get("nodes/$nodeId/content");
		header('Content-Description: File Transfer');
		header('Content-Transfer-Encoding: binary');
		header('Expires: 0');
		header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
		header('Pragma: public');
		header('Content-Length: ' . $res->getHeaders()["Content-Length"][0]);
		     header('Content-Type: '.$res->getHeaders()["Content-Type"][0]);
			header('Content-Disposition: '.$res->getHeaders()["Content-Disposition"][0]);
		ob_clean();
		flush();
		echo $res->getBody()->getContents();
		die;
		} catch(exception $e){
			return false;
		}
	 
	}
	


	function getInfoNodo($nodo){
		$search_param ='nodes/'.$nodo;
			
		$res=$this->httpClient->get($search_param);
		
		// echo var_dump($res);
		$response=json_decode((string) $res->getBody()); //respuesta de la peticion
		// echo "<pre>";
		// var_dump($response);
		// echo "</pre>";
		return $response;
	}
   }
?>
