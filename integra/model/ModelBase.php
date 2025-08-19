<?php 

require_once(realpath(dirname(__FILE__))."/ModelBase.php");
include_once(realpath(dirname(__FILE__)."/../")."/libs/Connection/Connection.php");

class ModelBase
{

    protected $db;
    protected $tableName="";

    public function __construct()
    {
        $this->db = Connection::getCurrentInstance();
        //$this->db->conn->debug=true;
    }

    protected function execute($query, $params = null)
    {
        return $this->db->conn->Execute($query, $params);
    }

    protected function rsToJs($rs)
    {
        $i = 0;
        $object = new jsonObject();
        if ($rs != null) {
            while (! $rs->EOF) {
                $rs->MoveNext();
            }
        }
    }
}

?>
