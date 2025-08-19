<?php

include_once($ruta_raiz . '/include/tx/classSanitize.php');
class Estante
{
    var $db;
    var $sanitize;
    function __construct($db)
    {
        $this->db = $db;
        $this->sanitize = new classSanitize();
    }
    function insert($edificioId, $nombre, $nombreModulo, $caras, $numEntrepanios)
    {
        $valores = array($this->sanitize->noSql($edificioId),
                     $this->sanitize->noSql($nombre),
                     $this->sanitize->noSql($nombreModulo),
                     $this->sanitize->noSql($caras),
                     $this->sanitize->noSql($numEntrepanios));
        $sql = 'insert  into sgd_arch_estante(edificio_id,nombre,nombre_modulo,caras,num_entrepanios) values(?,?,?,?,?) returning id;';
        $this->db->conn->prepare($sql);
        $rs = $this->db->conn->Execute($sql, $valores);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'value' => $this->db->conn->errorMsg());
        } else {
            return array('status' => true,'value' => $rs->fields['ID']);
        }
    }
    function update($id, $edificioId, $nombre, $nombreModulo, $caras, $numEntrepanios)
    {
        $valores = array($this->sanitize->noSql($edificioId),
                     $this->sanitize->noSql($nombre),
                     $this->sanitize->noSql($nombreModulo),
                     $this->sanitize->noSql($caras),
                         $this->sanitize->noSql($numEntrepanios),
                     $id);
        $sql = 'UPDATE sgd_arch_estante set edificio_id=?, nombre=?, nombre_modulo=?, caras=?, num_entrepanios=?, fecha_modificacion=now() where id=? returning id;';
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
        $sql = 'DELETE from sgd_arch_estante where id=? returning id;';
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
        $sql = "SELECT es.ID,es.EDIFICIO_ID,ed.nombre_archivo,es.NOMBRE,es.NOMBRE_MODULO,es.CARAS,case when es.caras=1 then 'A' when es.caras=2 then 'B' when es.caras=3 then 'A y B' end as CARASL,es.NUM_ENTREPANIOS from sgd_arch_estante es left join sgd_arch_edificios ed on es.EDIFICIO_ID=ed.ID where es.id=?;";
        $this->db->conn->prepare($sql);
        $rs = $this->db->conn->Execute($sql, $valores);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'value' => $this->db->conn->errorMsg());
        } else {
            return array('status' => true,'value' => $rs->fields);
        }
    }
    function getAll()
    {
        $sql = "SELECT es.ID,es.EDIFICIO_ID,ed.nombre_archivo||', '||ed.NOMBRE_EDIFICIO as nombre_arch,es.NOMBRE,es.NOMBRE_MODULO,es.CARAS,case when es.caras=1 then 'A' when es.caras=2 then 'B' when es.caras=3 then 'A y B' end as CARASL,es.NUM_ENTREPANIOS, caja.cajas from sgd_arch_estante es left join sgd_arch_edificios ed on es.EDIFICIO_ID=ed.ID left join (select string_agg(c.nombre::text, ', ') cajas, c.estante_id   from sgd_arch_caja c group by estante_id) caja on caja.estante_id=es.id";
        $this->db->conn->prepare($sql);
        $rs = $this->db->conn->Execute($sql, $valores);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'value' => $this->db->conn->errorMsg());
        } else {
            return array('status' => true,'value' => $rs);
        }
    }
    function getMenuList($id = false)
    {
        $sql = "SELECT e.nombre||', '||e.NOMBRE_MODULO||' - '||ed.nombre_archivo||', '||ed.nombre_edificio as name,e.id from sgd_arch_estante e left join sgd_arch_edificios ed on e.edificio_id=ed.id order by name";
        $rs = $this->db->conn->Execute($sql);
        return $rs;
    }
    function isValidSpace($id_estante, $entrepanio, $cara)
    {
        $sql = 'SELECT caras,num_entrepanios from sgd_arch_estante where id=?';
        $valores = array($id_estante);
        $rs = $this->db->conn->Execute($sql, $valores);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'value' => 'El Estante no existe');
        } else {
            if ($rs->fields['CARAS'] != 3 and $rs->fields['CARAS'] != $cara) {
                return array('status' => false,'value' => "La cara no esta habilitada en el estante");
            }
            if ($entrepanio < 1 || $entrepanio > $rs->fields['NUM_ENTREPANIOS']) {
                return array('status' => false,'value' => "La entrepaño no esta habilitado en el estante");
            }
            return array('status' => true);
        }
    }
}
