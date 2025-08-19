<?php 
include_once(realpath(dirname(__FILE__))."/ConnectionVigia.php");
include_once(realpath(dirname(__FILE__))."/ConnectionException.php");


final class Connection{
	private static $db;
	private static $flag;
	private function Connection(){
		global $ruta_raiz;
		self::$db=new ConnectionVigia();
		self::$flag=true;
	}
	public static function getCurrentInstance(){
		if(!self::$flag)
			new Connection();
		return self::$db;
	}
}
