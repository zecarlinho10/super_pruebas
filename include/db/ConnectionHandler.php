<?php
#echo "---"; exit;
class ConnectionHandler {

//Almacena un error, resultado de una transacci�
/**
  * ESTA CLASE INICIA LA CONEXION A LA BD SELECCIONADA
	* @$conn  objeto  Variable que almacena la conexion;
	* @$driver char  Variable que almacena la bd Utilizada.
	* @$rutaRaiz char Indica la ruta para encontrar la ubicacion de la raiz de la aplicacion.
	* @$dirOrfeo char Directorio del servidor web en el cual se encuentra instalado Orfeo.
	*
	*/

var $Error;
var $id_query;

var $driver;
var $rutaRaiz;
var $conn;
var $entidad;
var $entidad_largo;
var $entidad_tel;
var $entidad_dir;
var $querySql;
var $limitPsql;
var $limitOci8;
var $limitMsql;



/**
* Retorna el tipo de conexión en un string
* @return   string
*/
public function getdrive(){
  return $this->driver;
}


/* Metodo constructor */


function __construct($ruta_raiz){
  $this->ConnectionHandler($ruta_raiz);
}

function ConnectionHandler($ruta_raiz){
 define('ADODB_ASSOC_CASE',1);
 define('ADODB_FETCH_ASSOC',2);
 $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	//include ("$ruta_raiz/adodb/adodb-errorpear.inc.php");

	include ($ruta_raiz."/adodb/adodb.inc.php");
	include_once ("$ruta_raiz/adodb/adodb-paginacion.inc.php");
	include_once ("$ruta_raiz/adodb/tohtml.inc.php");
	include ("$ruta_raiz/config.php");
  include_once $ruta_raiz.'/include/tx/classSanitize.php';
  $ADODB_COUNTRECS = false;
  $this->sanar = new classSanitize();
  $this->driver = $driver;

  $this->conn  = NewADOConnection("$driver");
  $this->conn->debug=false;
  $this->conn->charSet = 'utf8';
  $this->rutaRaiz = $ruta_raiz;
//var_dump("$servidor,$usuario,$contrasena,$servicio");
  if ($this->conn->Connect($servidor,$usuario,$contrasena,$servicio) == false)
		die("0 Error de conexi&oacute;n a la B.D.");
  $this->conn->SetFetchMode(ADODB_FETCH_ASSOC);
	$this->entidad = $entidad;
	$this->entidad_largo = $entidad_largo;
	$this->entidad_tel = $entidad_tel;
	$this->entidad_dir = $entidad_dir;
}
    /**
    * Retorna la conexion de la base de datos.
    * @return   object
    */
    public function getdb(){
        return  $this->conn;
    }
    /**
    * Retorna true o false, si se conectó a la base de datos
    * @return   boolean
    */
    public function ifconnect(){
        return $this->ifconnect;
    }
function imagen()
{
	switch($this->entidad)
	{
		case "CRA":
			$imagen = "png/logoCRA.gif";
		break;
		case "DNP":
			$imagen = "png/logoDNP.gif";
		break;
		case "SSPD":
			$imagen = "png/escudoColombia.jpg";
		break;
		default:
			$imagen = "";
		break;
	}
	return($imagen);
}
//  Retorna False en caso de ocurrir error;
function query($sql)
{
$cursor = $this->conn->Execute($sql);

if (!$cursor){
//$error_object = ADODB_Pear_Error();
//$mensaje_error = $error_object->message;
$this ->log_error ("include/db/ConectionHandler - query linea: 69 ","No se pudo realizar la consulta \n $mensaje_error ",$sql,2);
}

  return $cursor;
}
//  Retorna la fecha actual segun la BD del driver;
function sysdate()
{
  if($this->driver == "postgres")  return "now()";
  if($this->driver == "oci8")  return "sysdate";
  if($this->driver == "mssql")  return "GETDATE()";
}

//  Retorna la fecha actual segun la BD del driver;
function limit($numRows)
{
  $this->limitOci8 = "";
  $this->limitMsql = "";
  $this->limitPsql = "";
  if($this->driver == "postgres")  $this->limitPsql = "limit $numRows";
  if($this->driver == "oci8")  $this->limitOci8 = " and ROWNUM <= $numRows";
  if($this->driver == "mssql") $this->limitMsql = " top $numRows ";
}

function getDriver(){
if($this->driver == "postgres")  $this->Driver = "postgres";
if($this->driver == "oci8")  $this->Driver = "oci8";
if($this->driver == "mssql") $this->Driver = "mssql";
}

/* Devuelve un array correspondiente a la fila de una consulta */
/*	function fetch_row() {

	//return ifx_fetch_row($this->id_query);

	ora_fetch_into($this->idconnection,$row, ORA_FETCHINTO_NULLS|ORA_FETCHINTO_ASSOC);
	$this->id_query=$row;
	return ($row);

	}
*/

/* Devuelve el nmero de campos de una consulta */
/*
	function numfields() {

	return ifx_num_fields($this->id_query);

	}

 */

/* Devuelve el nmero de registros de una consulta */
/*
	function numrows(){

	return ifx_affected_rows($this->id_query);

	}
*/

/* Funcion miembro que carga dos arrays con los nombres de los campos y el tipo de dato respectivamente. */
/*
	function fieldsinfo() {

	$types = ifx_fieldtypes($this->id_query);

	for ($i = 0; $i < count($types); $i++) {

	$this->fieldsnames[$i] = key($types);

	$this->$fieldstypes[$i] = $types[$this->fieldsnames[$i]];

	next($types);

	}

	}

*/
/* Funcion miembro que realiza una consulta a la base de datos y devuelve un record set */

function getResult($sql) {
	if ($sql == "") {
	$this ->log_error ("ConectionHandler-getResult","No se ha especificado una consulta SQL",$sql,2);
		$this->Error = "No ha especificado una consulta SQL";
		print($this->Error);
		return 0;
	}
	return ($this->query($sql));
}


/* Funcion miembro que ejecuta una instruccion sql a la base de datos. */

/*Log de errores Cesar Buelvas (cejebuto@gmail.com)*/
	function log_error($numero,$texto,$data,$tipo){

	// tipo = 1 (array)
	//tipo = 2 (sql)

	if ($tipo == 1){
		$array = $data;
		foreach ($array as $k => $valor) {
			$data_show .= "[$k] => $valor \n";
		}
	}else{
		$data_show = "$data";
	}

	//Sedebe crear el archivo donde guardar el log.
	//chown  www-data / apache error.log
	//chmod 777 error.log
   $ruta_absoluta = $_SESSION['RUTA_ABSOLUTA'];

	$ru_dt = "$ruta_absoluta/tmp/error.log";

	if (file_exists($ru_dt)){
		$ddf = fopen($ru_dt,'a');
fwrite($ddf,"[".date("r")."] --> $numero: $texto \n --------------------------- \n $data_show
---------------------------------------------------------------------------------------------
		");
	fclose($ddf);
		}
	}
/*Fin de la funcion de log de errores*/


/*
   Funcion miembro que recibe como parametros: nombre de la tabla, un array con los nombres de los campos,
   y un array con los valores respectivamente.
*/

	function insert($table,$record) {

  	$temp = array();
    $fieldsnames = array();
  	foreach($record as $fieldName=>$field )
  	{
      $fieldsnames[] = $fieldName;
      $temp[] = $field;


    }

  	$sql = "insert into " . $table . "(" . join(",",$fieldsnames) . ") values (" . join(",",$temp) . ")";

    if ($this->conn->debug==true)
  	{
  	 echo "<hr>(".$this->driver.") $sql<hr>";
  	}
		$this->querySql = $sql;
        //        $this->conn->debug=true;
		$res = $this->conn->Execute($sql);
      //  $this->conn->debug=false;
		if ($res==false){
 		$this ->log_error ("ConectionHandler-Insert","No se pudo insertar la consulta",$sql,2);
		}
		else
		{
		 $this ->log_error ("ConectionHandler","Consulta ejecutada correctamente",$sql,2);
		}
		return( $res );
	}


  function insert_survey($table,$record) {

    $temp = array();
    $fieldsnames = array();
    foreach($record as $fieldName=>$field )
    {
      $fieldsnames[] = $fieldName;
      $temp[] = "'".$field."'";


    }

    $sql = "insert into " . $table . "(" . join(",",$fieldsnames) . ") values (" . join(",",$temp) . ")";

    if ($this->conn->debug==true)
    {
     echo "<hr>(".$this->driver.") $sql<hr>";
    }
    $this->querySql = $sql;
        //        $this->conn->debug=true;
    $res = $this->conn->Execute($sql);
      //  $this->conn->debug=false;
    if ($res==false){
    $this ->log_error ("ConectionHandler-Insert","No se pudo insertar la consulta",$sql,2);
    }
    else
    {
     $this ->log_error ("ConectionHandler","Consulta ejecutada correctamente",$sql,2);
    }
    return( $res );
  }


/*
   Funcion miembro que recibe como parametros: nombre de la tabla,
   un array con los nombres de los campos
   ,un array con los valores, un array con los nombres de los campo id y
   un array con los valores de los campos id respectivamente.
*/



	function update($table, $record, $recordWhere) {

	$tmpSet = array();
	$tmpWhere = array();
	foreach($record as $fieldName=>$field )
	{
	  $tmpSet[] = $fieldName . "=" . $field;
	}

	foreach($recordWhere as $fieldName=>$field )
	{
	  $tmpWhere[] = " " . $fieldName . " = " . $field . " ";
	}
	$sql = "update " . $table ." set " . join(",",$tmpSet) . "    where " . join(" and ",$tmpWhere);
  if ($this->conn->debug==true)
  	{
  	 echo "<hr>(".$this->driver.") $sql<hr>";
  	}
  	$res = $this->conn->Execute( $sql );

  	if( !$res )
	{$this ->log_error ("ConectionHandler","No se pudo Actualizar la consulta",$sql,2);
		//$this->conn->RollbackTrans();
	}
	else
	{
		//$this->conn->CommitTrans();
	}
	return( $res );
	//return ($this->conn->Execute($sql));

}


/*
   Funcion miembro que recibe como parametros: nombre de la tabla, un array con los
   nombres de los campos id, y un array con los valores de los id.
*/


	function delete($table, $record) {

	$temp = array();

	foreach($record as $fieldName=>$field )
	{
	$tmpWhere[] = "  " . $fieldName . "=" . $field;
	}
	$sql = "delete from " . $table . " where " . join(" and ",$tmpWhere);

	//print("*** $sql ****");
  if ($this->conn->debug==true)
  	{
  	 echo "<hr>(".$this->driver.") $sql<hr>";
  	}
	return ($this->query($sql));

	}

	function nextId($secName){
		if ($this->conn->hasGenID)
			return $this->conn->GenID($secName);
		else{
			$retorno=-1;

			if ($this->driver=="oracle"){
				$q= "select $secName.nextval as SEC from dual";
				$this->conn->SetFetchMode(ADODB_FETCH_ASSOC);
				$rs=$this->query($q);
				//$rs!=false &&
				if  ( !$rs->EOF){
					$retorno = $rs->fields['SEC'];
					//print ("Retorna en la funcion de secuencia($retorno)");
				}
			}
			return $retorno;
		}
	}
/*
* @param $string string cadena para convertir caracteres especiales a mayuscula para busquedas
*/
static function fullUpper($string){
  return strtr(strtoupper($string), array(
      "à" => "À",
      "è" => "È",
      "ì" => "Ì",
      "ò" => "Ò",
      "ù" => "Ù",
      "á" => "Á",
      "é" => "É",
      "í" => "Í",
      "ó" => "Ó",
      "ú" => "Ú",
      "â" => "Â",
      "ê" => "Ê",
      "î" => "Î",
      "ô" => "Ô",
      "û" => "Û",
      "ç" => "Ç",
      "ñ" => "Ñ",
    ));
}
/*
* @param $string string cadena para convertir caracteres especiales a minuscula para busquedas
*/
static function fullLower($string){
  return strtr(strtolower($string), array(
      "À" => "à",
      "È" => "è",
      "Ì" => "ì",
      "Ò" => "ò",
      "Ù" => "ù",
      "Á" => "á",
      "É" => "é",
      "Í" => "í",
      "Ó" => "ó",
      "Ú" => "ú",
      "Â" => "â",
      "Ê" => "ê",
      "Î" => "î",
      "Ô" => "ô",
      "Û" => "û",
      "Ç" => "ç",
      "Ñ" => "ñ",
    ));
}

    /**
	* Retorna el valor de la secuencia actual, recibe como parametro la secuencia.
	* @return	integer
	*/
    public function getCurrentValueSequence($sequence){
    	$sql = "SELECT last_value FROM $sequence;";
    	$rs = $this->conn->Execute($sql);

    	if($rs){
    	   $sequence_value =$rs->fields["LAST_VALUE"];
    	}else{
    		return false;
    	}
    	return $sequence_value;
    }



	/*
    Funcion que devuelve true o false si este se encuentra en una tabla
    parametro 1 , nombre de la tabla
    parametro 2 , nombre del campo
    parametro 3 valor irrepetible
	*/
    public function ifexistKey($table,$column,$value)
        {

       $sql = "select ". $column. " from ".$table. " where ".$column." = '".$value."'";
        $rs = $this->conn->Execute($sql);
            if  (!$rs->EOF){
                return true;
            }else{
                return false;
            }
        }


	/*
    Funcion que devuelve true o false si este se encuentra en una tabla
    parametro 1 , nombre de la tabla
    parametro 2 , array con campos y valores

	*/
    function ifexistkeyArray ($table,$array)
        {

        $fieldsnames = array();
        $tmpWhere = array();

        foreach($array as $fieldName=>$field ){
            $fieldsnames[] = $fieldName;
            $tmpWhere[] = " " . $fieldName . " = '" . $field . "' ";
        }

        $sql =  "select ". join(",",$fieldsnames) . " from ".$table. " where ". join(" and ",$tmpWhere);

        $rs = $this->conn->Execute($sql);
            if  (!$rs->EOF){
                return true;
            }else{
                return false;
            }
        }




	/*
	Funcion que apartir del nombre de una tabla, nos devuelve los nombres de sus columnas o tublas
	*/

function getcolname($table){

    switch ($this->getdrive()) {
        case 'postgres':

           $sql =  "SELECT c.column_name AS column_name, c.data_type,
            c.is_nullable AS nullable
            FROM information_schema.columns c
            LEFT JOIN information_schema.element_types e ON
            c.table_catalog = e.object_catalog AND
            c.table_schema = e.object_schema AND
            c.table_name = e.object_name AND
            '".$table."' = e.object_type
            WHERE UPPER(c.table_name) = upper( '".$table."' )";

            $rs = $this->conn->Execute( $sql );
            $i =0;
           while(!$rs->EOF){
                $data[$i]['column_name'] =$rs->fields["COLUMN_NAME"];
                $data[$i]['data_type'] =$rs->fields["DATA_TYPE"];
                $data[$i]['nullable'] =$rs->fields["NULLABLE"];
                ++$i;
               $rs->MoveNext();
         }
            break;

        case 'oracle':
            # code...
            break;

        default:
            return false;
            break;
    }

    return $data;

}
/**
* Funcion que obtiene todos los registros de una tabla, EVITAR usar esta funcion para consultas pesadas
*/
function getSelectAll($table,$array,$arrayWhere = null,$orderBy = null,$notDebug=false){

$where ="";
$orderby = "";

if($orderBy != null ){
    $orderby = "ORDER BY ".$orderBy;
}

if($arrayWhere != null ){
    $tmpWhere = array();
    foreach($arrayWhere as $fieldName=>$field ){
      $tmpWhere[] = " " . $fieldName . " = '" . $field . "' ";
    }
    $where = " where ". join(" and ",$tmpWhere);
}

$fieldsnames = array();

foreach($array as $fieldName=>$field ){
    $fieldsnames[] = $field;
}

$sql =  "select ". join(",",$fieldsnames) . " from ".$table." ".$where." ".$orderby;
$rs = $this->conn->Execute($sql);

if(!$rs){
  if ($notDebug==false) {
    $this->conn->debug=true;
    $this->conn->Execute($sql);
    die();
  }else{
   return "";
  }
}

$i = 0;
while(!$rs->EOF){

  foreach($array as $fieldName=>$field ){
          #Obtengo los alias como llave
           $value = strtoupper($field);
          if (strpos($value,' AS ')) {
            $valueAux = explode(" AS ", $value);
            $value = $valueAux[1];
          }
          $fieldA =strtolower($value);

         #Paso los valores del alias al campo llave
         $data[$i][$fieldA] =$rs->fields[strtoupper($fieldA)];
      }

  ++$i;
  $rs->MoveNext();
}
  return $data;
}





    /**
    * Funcion que obtiene todos los registros de una tabla, EVITAR usar esta funcion para consultas pesadas
    */
  function getSelectStringSql($table,$array,$arrayWhere = null,$orderBy = null){
    $where ="";
    $orderby = "";

    if($orderBy != null ){
        $orderby = "ORDER BY ".$orderBy;
    }

    if($arrayWhere != null ){
        $tmpWhere = array();
        foreach($arrayWhere as $fieldName=>$field ){
          $tmpWhere[] = " " . $fieldName . " = " . $field . " ";
        }
        $where = " where ". join(" and ",$tmpWhere);
    }

    $fieldsnames = array();

    foreach($array as $fieldName=>$field ){
        $fieldsnames[] = $field;
    }
    $fieldsnames = array_reverse($fieldsnames);
    $sql =  "select ". join(",",$fieldsnames) . " from ".$table." ".$where." ".$orderby;

      return $sql;
  }

 /**
  *Funcion que recibe una consulta sql y retorna un array con los datos llave-valor
  */
  function getSqlArray($sql){

    $rs = $this->conn->Execute($sql);

    if(!$rs){
      $this->conn->debug=true;
      $this->conn->Execute($sql);
      die();
    }
    $auxK=array();
    $i=0;
   foreach ($rs->fields as $key => $value) {
      if($i%2!=0){
        $auxK[]=$key;
      }
    $i++;
    }
    $i=0;
    while(!$rs->EOF){
      foreach ($auxK as $key => $keyRS) {
        $array[$i][$keyRS] = $rs->fields[$keyRS];
      }
     $i++;
     $rs->MoveNext();
    }
    return $array;
  }
function getSqlKeyValue($sql){


  $rs = $this->conn->Execute($sql);

    if(!$rs){
      $this->conn->debug=true;
      $this->conn->Execute($sql);
      die();
    }

   $i=0;
   foreach ($rs->fields as $key => $value) {
       /*       echo $key."->".$value;
      if($i%2!=0){
                 echo "saved ->".$key;
        $auxK[]=$key;
      }
      $i++;*/
        $auxK[]=$key;
    }
    while(!$rs->EOF){

      $array[$rs->fields[$auxK[0]]] = $rs->fields[$auxK[1]];

     $rs->MoveNext();
    }
    return $array;

}
/*
*Funcion que crea una secuencia
*/
function createSequence($seqName,$start=1){

    if($this->conn->CreateSequence($seqName,$startID=1)){
      return true;
    }else{
      $this->conn->debug=true;
      $this->conn->CreateSequence($seqName,$startID=1);
      die();
    }

    return false;
}

    function recordCount ($arrayWhere,$table){

  if($arrayWhere != null ){
      $tmpWhere = array();
      foreach($arrayWhere as $fieldName=>$field ){
        $tmpWhere[] = " " . $fieldName . " = '" . $field . "' ";
      }
      $where = " where ". join(" and ",$tmpWhere);
  }

  $sql =  "select * from ".$table." ".$where;

  $rs = $this->conn->execute($sql);

  if(!$rs){
    $this->conn->debug=true;
    $this->conn->Execute($sql);
    die();
  }

  $a = 0;

  while(!$rs->EOF){
    ++ $a;
     $rs->MoveNext();
  }

  return $a;

}

    function recordCountSql ($sql){

        $rs = $this->conn->execute($sql);

        if(!$rs){
            $this->conn->debug=true;
            $this->conn->Execute($sql);
            die();
        }

        $a = 0;

        while(!$rs->EOF){
            ++ $a;
            $rs->MoveNext();
        }

        return $a;
    }

  function concat($string1,$string2){ //d.depe_codi || ' - ' ||d.depe_nomb
  	if($this->driver == "postgres"){
  		$retorno = $string1.' || '.$string2;
  		return $retorno;
  	}
  	if($this->driver == "oci8")  {
  		$retorno = $string1.' || '.$string2;
  		return $retorno;
  	}
  	if($this->driver == "mssql") {
  		$retorno = $string1.' || '.$string2;
  		return $retorno;
  	}
  }



/* Sanitizar los string */
function satinize($string){
   $sanar = $this->sanar;
   $string = $sanar->noSql($string);
   return $string;
}

function upperCase($string){
  	if($this->driver == "postgres"){
  		$retorno = " upper (".$string.") ";
  		return $retorno;
  	}
  	if($this->driver == "oci8")  {
  		$retorno = $string;
  		return $retorno;
  	}
  	if($this->driver == "mssql") {
  		$retorno = $string;
  		return $retorno;
  	}
}

function castText($string){
  	if($this->driver == "postgres"){
  		$retorno = $string."::text";
  		return $retorno;
  	}
  	if($this->driver == "oci8")  {
  		$retorno = $string;
  		return $retorno;
  	}
  	if($this->driver == "mssql") {
  		$retorno = $string;
  		return $retorno;
  	}
}

 /*
 function datoActualizado($mensaje) {
	echo  "<script>";
	echo  ("alert ('$mensaje');");
	echo  "</script>";

}

*/
/*
   Funcion miembro que libera los recursos de la consulta realizada.
*/

/*
	function free(){

	ifx_free_result($this->id_query);

	}

*/

/*
   Funcion miembro que cierra la conexion abierta a la base de datos.
*/

/*
	function close(){

	ifx_close($this->idconnection);

	}*/
}

?>
