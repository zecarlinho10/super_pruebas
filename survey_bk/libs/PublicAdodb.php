<?php
//Incluir ADODB ! // por que en la orginal , llaman de un parent o se extiende de directamente de adodb
/**
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/
$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
require_once    ("../include/db/ConnectionHandler.php");
class Adodb extends ConnectionHandler
{
    private static $instance = null;
 
    public function __construct()
    {   
        #Unicamente se extiende de la clase ConnectionHandler, para que essta se pueda usar como objeto
        parent::ConnectionHandler("../");
    }
    public static function singleton()
    {
        if( self::$instance == null )
        {
            self::$instance = new self();
        }
        return self::$instance;
    }
}
?>