<?php

include_once($ruta_raiz . '/include/tx/classSanitize.php');
class Caja
{
    var $db;
    var $sanitize;
    function __construct($db)
    {
        $this->db = $db;
        $this->sanitize = new classSanitize();
    }
    function insert($nombre, $tipoCaja, $estanteId, $cara, $entrepanio)
    {
        $valores = array($this->sanitize->noSql($nombre),
                     $this->sanitize->noSql($tipoCaja),
                     $this->sanitize->noSql($estanteId),
                     $this->sanitize->noSql($cara),
                     $this->sanitize->noSql($entrepanio));
        $sql = 'insert  into sgd_arch_caja(nombre,tipo_caja,estante_id,cara,entrepanio) values(?,?,?,?,?) returning id;';
        $this->db->conn->prepare($sql);
        $rs = $this->db->conn->Execute($sql, $valores);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'values' => $this->db->conn->errorMsg());
        } else {
            return array('status' => true,'value' => $rs->fields['ID']);
        }
    }
    function update($id, $edificioId, $nombre, $nombreModulo, $cara, $entrepanio)
    {
        $valores = array($this->sanitize->noSql($nombre),
                     $this->sanitize->noSql($tipoCaja),
                     $this->sanitize->noSql($estanteId),
                     $this->sanitize->noSql($cara),
                     $this->sanitize->noSql($entrepanio),
                     $id);
        $sql = 'UPDATE sgd_arch_caja set nombre=?, tipo_caja=?, estante_id=?, cara=?, entrepanio=?, fecha_modificacion=now() where id=? returning id;';
        $this->db->conn->prepare($sql);
        $rs = $this->db->conn->Execute($sql, $valores);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'value' => $this->db->conn->errorMsg());
        } else {
            return array('status' => true,'value' => $rs->fields['ID']);
        }
    }
    function delete($id)
    {
        $valores = array($id);
        $sql = 'DELETE from sgd_arch_caja where id=? returning id;';
        $this->db->conn->prepare($sql);
        $rs = $this->db->conn->Execute($sql, $valores);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'value' => $this->db->conn->errorMsg());
        } else {
            return array('status' => true,'value' => $rs->fields['ID']);
        }
    }
    function getById($id)
    {
        $valores = array($id);
        $sql = "SELECT c.id,c.nombre,c.tipo_caja,c.estante_id,e.name,c.cara,case when c.cara=1 then 'A' when c.cara=2 then 'B'  end as CARASL, c.entrepanio from sgd_arch_caja c left join (SELECT e.nombre||', '||e.NOMBRE_MODULO||' - '||ed.nombre_archivo||', '||ed.nombre_edificio as name,e.id from sgd_arch_estante e left join sgd_arch_edificios ed on e.edificio_id=ed.id) e on e.id=c.estante_id where c.id=?;";
        $this->db->conn->prepare($sql);
        $rs = $this->db->conn->Execute($sql, $valores);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'value' => $this->db->conn->errorMsg());
        } else {
            return array('status' => true,'value' => $rs->fields);
        }
    }
    function getAll($estante_id = false)
    {
        $sql = "SELECT c.id,c.nombre,c.tipo_caja,c.estante_id,e.name,c.cara,case when c.cara=1 then 'A' when c.cara=2 then 'B'  end as CARASL, c.entrepanio from sgd_arch_caja c left join (SELECT e.nombre||', '||e.NOMBRE_MODULO||' - '||ed.nombre_archivo||', '||ed.nombre_edificio as name,e.id from sgd_arch_estante e left join sgd_arch_edificios ed on e.edificio_id=ed.id) e on e.id=c.estante_id ";
        if ($estante_id != false) {
            $sql .= ' where c.estante_id=?';
            $valores = array($estante_id);
        }
        $this->db->conn->prepare($sql);
        $rs = $this->db->conn->Execute($sql, $valores);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'value' => $this->db->conn->errorMsg());
        } else {
            return array('status' => true,'value' => $rs);
        }
    }
}
