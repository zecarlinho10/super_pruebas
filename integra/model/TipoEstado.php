<?php
require_once(realpath(dirname(__FILE__))."/ModelBase.php");

class TipoEstado extends ModelBase{
 private $tipoEstado;
 
 public function __construct(){
             parent::__construct();
     $this->tableName = $this->db->schema ."TIPO_ESTADO"; 
 }
}
