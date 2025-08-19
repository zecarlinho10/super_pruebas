<?php

include_once($ruta_raiz . '/include/tx/classSanitize.php');
class Edificio
{
    var $db;
    var $sanitize;
    function __construct($db)
    {
        $this->db = $db;
        $this->sanitize = new classSanitize();
    }
    function insert($nombreArchivo, $tipoArchivo, $nombreEdificio, $numeroPiso, $dptoCodi, $muniCodi)
    {
        $valores = array($this->sanitize->noSql($nombreArchivo),
                     $this->sanitize->noSql($tipoArchivo),
                     $this->sanitize->noSql($nombreEdificio),
                     $this->sanitize->noSql($numeroPiso),
                     $this->sanitize->noSql($muniCodi),
                     $this->sanitize->noSql($dptoCodi));
        $sql = 'insert  into sgd_arch_edificios(nombre_archivo,tipo_archivo,nombre_edificio,numero_piso,muni_codi,dpto_codi) values(?,?,?,?,?,?) returning id;';
        $this->db->conn->prepare($sql);
        $rs = $this->db->conn->Execute($sql, $valores);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'value' => $this->db->conn->errorMsg());
        } else {
            return array('status' => true,'value' => $rs->fields['ID']);
        }
    }
    function update($id, $nombreArchivo, $tipoArchivo, $nombreEdificio, $numeroPiso, $dptoCodi, $muniCodi)
    {
        $valores = array($this->sanitize->noSql($nombreArchivo),
                     $this->sanitize->noSql($tipoArchivo),
                     $this->sanitize->noSql($nombreEdificio),
                     $this->sanitize->noSql($numeroPiso),
                     $this->sanitize->noSql($muniCodi),
                     $this->sanitize->noSql($dptoCodi),
                     $id);
        $sql = 'UPDATE sgd_arch_edificios set nombre_archivo=?, tipo_archivo=?, nombre_edificio=?, numero_piso=? ,muni_codi=? ,dpto_codi=?, fecha_modificacion=now() where id=? returning id;';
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
        $sql = 'DELETE from sgd_arch_edificios where id=? returning id;';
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
        $sql = "SELECT e.id,e.nombre_archivo,e.tipo_archivo,case when e.tipo_archivo=1 then 'Archivo de Gestión' when e.tipo_archivo=2 then 'Archivo Central' when e.tipo_archivo=3 then 'Archivo Historico' end as t_archivo, e.nombre_edificio,e.numero_piso,e.dpto_codi,d.dpto_nomb,e.muni_codi,m.muni_nomb,e.fecha_creacion,e.fecha_modificacion from sgd_arch_edificios e left join departamento d on e.dpto_codi=d.dpto_codi and d.id_pais=170 and d.id_cont=1 left join municipio m on e.muni_codi=m.muni_codi and e.dpto_codi=m.dpto_codi and m.id_pais=170 and m.id_cont=1 where id=?;";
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
        $sql = "SELECT e.id,e.nombre_archivo,e.tipo_archivo,case when e.tipo_archivo=1 then 'Archivo de Gestión' when e.tipo_archivo=2 then 'Archivo Central' when e.tipo_archivo=3 then 'Archivo Historico' end as t_archivo, e.nombre_edificio,e.numero_piso,e.dpto_codi,d.dpto_nomb,e.muni_codi,m.muni_nomb,e.fecha_creacion,e.fecha_modificacion,es.estantes,dep.dependencias from sgd_arch_edificios e left join departamento d on e.dpto_codi=d.dpto_codi and d.id_pais=170 and d.id_cont=1 left join municipio m on e.muni_codi=m.muni_codi and e.dpto_codi=m.dpto_codi and m.id_pais=170 and m.id_cont=1 left join (select string_agg(nombre||'-'||nombre_modulo, ', ') estantes,edificio_id from sgd_arch_estante group by edificio_id) es on e.id=es.edificio_id left join (select string_agg(depe_codi::text, ', ') dependencias,edificio_id   from sgd_arch_depe_edif group by edificio_id) dep on dep.edificio_id=e.id order by id";
        $this->db->conn->prepare($sql);
        $rs = $this->db->conn->Execute($sql, $valores);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'value' => $this->db->conn->errorMsg());
        } else {
            return array('status' => true,'value' => $rs);
        }
    }
    function getMenuList()
    {
        $sql = "SELECT e.nombre_archivo||', '||e.NOMBRE_EDIFICIO as nombre_arch,e.id from sgd_arch_edificios e order by nombre_arch";
        $rs = $this->db->conn->Execute($sql);
        return $rs;
    }
    function getDepeList()
    {
        $sql = "SELECT e.nombre_archivo||', '||e.NOMBRE_EDIFICIO as nombre_arch,e.id,dep.dependencias from sgd_arch_edificios e left join (select string_agg(depe_codi::text, ', ') dependencias,edificio_id   from sgd_arch_depe_edif group by edificio_id) dep on dep.edificio_id=e.id order by nombre_arch";
        $rs = $this->db->conn->Execute($sql);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'value' => $this->db->conn->errorMsg());
        } else {
            return array('status' => true,'value' => $rs);
        }
    }
    function addDependencia($depe_codi, $edificio_id)
    {
        $valores = array($this->sanitize->noSql($depe_codi),
                     $this->sanitize->noSql($edificio_id));
        $sql = 'insert  into sgd_arch_depe_edif(depe_codi,edificio_id) values(?,?) returning id;';
        $this->db->conn->prepare($sql);
        $rs = $this->db->conn->Execute($sql, $valores);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'value' => $this->db->conn->errorMsg());
        } else {
            return array('status' => true,'value' => $rs->fields['ID']);
        }
    }
    function removeDependencia($depe_codi, $edificio_id)
    {
        $valores = array($this->sanitize->noSql($depe_codi),
                         $this->sanitize->noSql($edificio_id));
        $sql = 'DELETE from sgd_arch_depe_edif where depe_codi=? and edificio_id=? returning id;';
        $this->db->conn->prepare($sql);
        $rs = $this->db->conn->Execute($sql, $valores);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'value' => $this->db->conn->errorMsg());
        } else {
            return array('status' => true,'value' => $rs->fields['ID']);
        }
    }
    function removeAllDependencias($edificio_id)
    {
        $valores = array($this->sanitize->noSql($edificio_id));
        $sql = 'DELETE from sgd_arch_depe_edif where edificio_id=? returning id;';
        $this->db->conn->prepare($sql);
        $rs = $this->db->conn->Execute($sql, $valores);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'value' => $this->db->conn->errorMsg());
        } else {
            return array('status' => true,'value' => $rs->fields['ID']);
        }
    }
    function getDependencias($edificio_id)
    {
        $valores = array($this->sanitize->noSql($edificio_id));
        $sql = 'select d.depe_codi,d.depe_nomb,e.edificio_id from dependencia d left join sgd_arch_depe_edif e on d.depe_codi=e.depe_codi and edificio_id=? order by d.depe_codi';
        $this->db->conn->prepare($sql);
        $rs = $this->db->conn->Execute($sql, $valores);
        if (!$rs || $rs->EOF) {
            return array('status' => false,'value' => $this->db->conn->errorMsg());
        } else {
            return array('status' => true,'value' => $rs);
        }
    }
}
