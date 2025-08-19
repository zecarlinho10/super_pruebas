<?php
/**
 * @author Ing. Neider Avendaño   <neiderlar@gmail.com>
 * 2021
 * @license  GNU AFFERO GENERAL PUBLIC LICENSE
 * @copyright
 * Valida permisos especificos de usuario de acuerdo a los perfiles asignados
 * y permite o rechaza la ejecucion de ciertas acciones dentro del sistema Orfeo
 */

//error_reporting(E_ALL);
//ini_set('display_errors', 1);

class Permiso
{
    /*** Attributes:
     * Clase que maneja los Permisos de usuarios
     */
    /* Variables privadas */
    private $ruta_raiz = "..";
    private $db, $krd, $idUser, $res;

     /**
     * Retorna Id del usuario a partir de dos parámetros
     * @usua_doc
     * @krd
     */
    public function getIdUser($krd, $ruta)
    {
            $this->krd = $krd;
        $qsql = "SELECT id, usua_codi, depe_codi
                FROM  usuario
                WHERE usua_login = '$this->krd'";
        include_once("$ruta/include/db/ConnectionHandler.php");
        include_once("$ruta/config.php");
        $this->db = new ConnectionHandler($ruta);
        if ($this->db) {
            $this->res = $this->db->conn->query($qsql);
            $id = $this->res->fields['ID'];
        }
        return $id;
    }

    /**
     * Valida si el usuario tiene permiso de Modificacion [USUA_PERM_MODIFICA].
     */
    public function permisoModificacion($krd, $ruta)
    {
        include_once("$ruta/include/db/ConnectionHandler.php");
        include_once("$ruta/config.php");
        //Se obtiene Id de usuario
        $this->idUser = $this->getIdUser($krd, $ruta);
        if ($this->idUser > 0) {
            $sql_perm = "SELECT
                            c.nombre,
                            c.crud,
                            c.descripcion
                        FROM
                            autm_membresias a,
                            autr_restric_grupo b,
                            autp_permisos c
                        where
                            a.autu_id = $this->idUser and
                            b.autg_id = a.autg_id and
                            b.autp_id = c.id ";

            $this->db = new ConnectionHandler($ruta);
            if ($this->db) {
                $sql = $this->db->conn->query($sql_perm);
                if (!$sql->EOF) {
                    while (!$sql->EOF && $sql != false) {
                        $llave = $sql->fields['NOMBRE'];
                        if ($llave == "USUA_PERM_MODIFICA"){
                            $permisoModificacion = true;
                        }
                        $crud  = $sql->fields['CRUD'];
                        $descp = $sql->fields['DESCRIPCION'];
                        $this->permisosUsuario[] = array('crud' => $crud,  'descripcion' => $descp, 'nombre' => $llave);
                        $sql->MoveNext();
                    }
                }
                if(!$permisoModificacion){
                    $permisoModificacion = false;
                }
            }
        }
        return $permisoModificacion; 
    }
}
