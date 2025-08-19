<?php

require_once(realpath(dirname(__FILE__))."/ModelBase.php");

class EstructuraOrganizacional  extends ModelBase{
	
    public function __construct(){
        parent::__construct();
        $this->tableName = $this->db->schema ."ESTRUCTURA_ORGANIZACIONAL";
    }

    public function listTipo(){
        $sql = "select id_estructura_organizacional,id_tipo_nivel, nombre, codigo, activo from ".$this->tableName;
        $rs = $this->db->conn->Execute($sql);
        return $rs;
    }
    
    public function listTipoEstado($status ='S'){
        $sql = "select id_estructura_organizacional,id_tipo_nivel, nombre, codigo, activo  from ".$this->tableName ."
	            where activo = ? ";
        $rs = $this->db->conn->Execute($sql,array($status));
        return $rs;
    }
}

