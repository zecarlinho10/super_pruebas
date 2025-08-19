<?php

require_once(realpath(dirname(__FILE__))."/ModelBase.php");

class TipoOrigenRadicado extends ModelBase{
	private $id_origen_radicado;
	private $nombre_origen_radicado;
	private $estado;
	public function __construct(){
	            parent::__construct();
	    $this->tableName = $this->db->schema ."TIPO_ORIGEN_RADICADO";
	}
	
	public function listTipo(){
	    $sql = "select id_origen_radicado,nombre_origen_radicado,estado from ".$this->tableName .";"; 
	    $rs = $this->db->conn->Execute($sql);
	    return $rs;
	}
	
	public function listTipoEstado($status ='S'){
	    $sql = "select id_origen_radicado,nombre_origen_radicado,estado from ".$this->tableName ."
	            where estado = ?";
	    $rs = $this->db->conn->Execute($sql,array($status));
	    return $rs;
	}
}

