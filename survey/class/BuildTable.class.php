<?php /**
*@author Cesar Buelvas Torres
*@mail cejebuto@gmail.com
*@date 01/02/2017
* 
*/
class BuildTable extends AbstractModel
{
	#Se instancia el nombre de la tabla a usar
	protected $table = "tbl_table_survey";
	
	/**
	*Procedimiento que permite Crear una tabla
	*/
	function createTable($nameTable,$arrayField){

		#Evito a toda costa los espacios en blanco
		$nameTable = str_replace(" ","_",$nameTable);

		if($nameTable == ""){
			return "No existe un nombre de la tabla para crear";
		}

		if(!is_array($arrayField) or $arrayField == NULL){
			return "Los campos a insertarse deben ser arrays no nulos";	
		}

		$name_seq = $nameTable."_seq";

		#Creamos la secuencia
		if (!self::createSequence($name_seq)){
			return "No se pudo crear secuencia ".$name_seq; 
		}

		//self::tprint($arrayField); exit;

		#Sql para crear Talba
		$sql = "CREATE TABLE ".$nameTable." (
			_id numeric NOT NULL,
			_submission_time text NOT NULL DEFAULT now(), 
			_ip_user character varying(50),
			_geolocation character varying(200),
			eliminadas numeric DEFAULT 0 ";
			foreach ($arrayField as $key => $value) {
				$sql .= ",".$key." ".$value;
			}
		$sql .= " , CONSTRAINT ".$nameTable."_cons PRIMARY KEY ( _id ) ) ";

		if(!self::execute($sql)){
			return "No se pudo crear la Tabla";
		}

		#Establecemos la secuencia que usara esta tabla
		$sql = "ALTER TABLE ".$nameTable." ALTER COLUMN _id SET DEFAULT nextval('".$name_seq."')";		
		if(!self::execute($sql)){
			return "No se pudo Alterar la tabla";
		}
		return true;
	}

	/**
	*Procedimiento que inserta, y establece una relacion 
	*/
	function setRelacion($idProject, $nameTable ){

		#Evito a toda costa los espacios en blanco
		$nameTable = str_replace(" ","_",$nameTable);

		if($idProject=="" or $nameTable == ""){
			return "NO se puede establecer una relacion, no existe nombre id projecto o nombre de tabla";
		}

		#insertamos la relacion
		$arrayInser = ["id_proyecto"=>$idProject,"name_table"=>$nameTable];
		if (!self::insert($arrayInser)){
			return false;
		}
		return true;
	}

	/**
	*Procedimiento que permite Alterar una Tabla
	*/
	function alterTable($nameTable,$arrayField,$option){

		#Evito a toda costa los espacios en blanco
		$nameTable = str_replace(" ","_",$nameTable);

		if ($nameTable=="" or $arrayField == NULL or $option == "") {
			return "No se puede alterar la tabla, falta:  $nameTable | $arrayField | $option ";
		}

		#Indicamos que accion se debe ejecutar
		switch ($option) {
			case 'ADD':
					return self::alterTableAdd($nameTable,$arrayField);
				break;
			default:
				return "NO SE ESPECIFICO UNA OPCION VALIDA PARA ALTERAR LA TABLA : ".$option;
				break;
		}
		return false;
	}

	/**
	*Procedimiento que permite alterar una tabla, añadiendole un campo
	*/
	function alterTableAdd($nameTable,$arrayField){

		#Evito a toda costa los espacios en blanco
		$nameTable = str_replace(" ","_",$nameTable);

		#NOT NULL
		$sql = "ALTER TABLE ".$nameTable." ADD COLUMN ";
			foreach ($arrayField as $key => $value) {
				$sql .= "".$key." ".$value;
			}

		if(!self::execute($sql)){
			return "No se pudo crear una nueva columna a la tabla";
		}
		return true;
	}

	/**
	*Procedimiento que modificar el nombre de una columna
	*/
	function modifyColumn($oldName,$newName,$nameTable){

		#Evito a toda costa los espacios en blanco
		$nameTable = str_replace(" ","_",$nameTable);
		$newName = str_replace(" ","_",$newName);
		$oldName = str_replace(" ","_",$oldName);

		if ($oldName=="" or $newName == "" or $nameTable == "") {
			return "No se puede alterar la tabla, falta:  $oldName | $newName | $nameTable ";
		}

		#NOT NULL
		$sql = "ALTER TABLE ".$nameTable." RENAME ".$oldName." TO ".$newName;

		if(!self::execute($sql)){
			return "No se pudo crear una nueva columna a la tabla";
		}
		return true;

	}

	/**
	*Procedimiento que elimina una tabla
	*/
	function deleteTable(){

	}

	/**
	*Procedimiento que permite truncar una tabla
	*/
	function truncateTable(){

	}

	/**
	*Metodo que permite crear multiples campos en una tabla
	*/
	function createMultipleField($table){

	}

	/**
	*Metodo que permite saber si existe una tabla en especifica
	*/
	function isTable($table){

	}

	/**
	* Procedimiento que me permite listar, tablas 
	*/
	function listTable(){

	}


} ?>