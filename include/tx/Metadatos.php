<?php

require_once($ruta_raiz . '/include/tx/Historico.php');
class Metadatos
{
    var $db;
    var $tabla;
    var $modelo;
    var $historico;
    function __construct($db)
    {
        $this->db = $db;
        $this->tabla = "SGD_RAD_METADATOS";
        $this->modelo =  array( "id" => "RAD_META_ID",
                         "proceso" => "RAD_META_PROCESO",
                         "datos" => "RAD_META_DATOS",
                         "etapa" => "RAD_META_ETAPA",
                         "radicado" => "RADI_NUME_RADI",
                         "expediente" => "SGD_EXP_NUMERO");
        $this->historico = new Historico($db);
    }
    /*Inserta en la base de datos un metadato
     *Ya debe estar sanitizado
     *return Bool true si se realizo con exito, false en caso contrario
     */
    function insertMetadatos($proceso, $datos, $etapa, $radicado = null, $expediente = null, $dependencia = 0, $codusuario = 0, $id = null)
    {
        if (is_null($radicado) && is_null($expediente)) {
            //echo "ERROR::El numero de radicado y el expediente es nulo";
            return false;
        }
        $campoRelacionado = "";
        $valorRelacionado = "";
        if (is_null($radicado)) {
            $campoRelacionado = $this->modelo["expediente"];
            $valorRelacionado = $expediente;
        } else {
            $campoRelacionado = $this->modelo["radicado"];
            $valorRelacionado = $radicado;
        }

        $sql = "SELECT * FROM " . $this->tabla . " WHERE " . $this->modelo["proceso"] . " = " . $proceso . " AND " . $this->modelo["etapa"] . " = " . $etapa . " AND " . $campoRelacionado . " = '" . $valorRelacionado . "'";
        $existe = $this->db->conn->query($sql);
        if (!$existe->EOF) {
#            echo "ERROR:: Ya existe la relacion, actualice";
            return false;
        } else {
            $sql = "INSERT INTO " . $this->tabla . " (";
            $datosInsert = array();
            foreach ($this->modelo as $key => $value) {
                if (isset(${$key})) {
                    $datosInsert[$value] = ${$key};
                    if ($key == "datos" || $key == "expediente") {
                        $datosInsert[$value] = "'" . ${$key} . "'";
                    }
                }
            }
            $sql .= join(",", array_keys($datosInsert)) . ") VALUES (" . join(',', array_values($datosInsert)) . " ) ";
            $rs  = $this->db->conn->Execute($sql);
            if (gettype($rs) == "object" && $rs->EOF) {
                //var_dump($rs);
                $sqlProceso = "select sgd_prc_descrip as NAME from sgd_prc_proceso where sgd_prc_codigo=$proceso";
                $rsProceso  = $this->db->conn->Execute($sqlProceso);
                $name = gettype($rsProceso) == "object" && ! $rsProceso->EOF ? $rsProceso->fields['NAME'] : $proceso;
                $this->historico->insertarHistorico(
                    array($radicado),
                    $dependencia,
                    $codusuario,
                    $dependencia,
                    $codusuario,
                    " Se agregan los datos del proceso $name en la etapa $etapa",
                    21
                );
                return true;
            } else {
#                echo $rs? 'true' : 'false';
                return false;
            }
        }
    }
    /* Trae los metadatos de un formulario en especifico
    *
    */
    function getOne($proceso = null, $etapa = null, $radicado = null, $expediente = null, $id = null)
    {
        if (!is_null($id)) {
            $sql = "select * from " . $this->tabla . " where " . $this->modelo["id"] . " = $id";
        } else {
            if (!is_null($proceso) && !is_null($etapa)) {
                $sql = "SELECT * FROM " . $this->tabla . " WHERE " . $this->modelo["proceso"] . " = $proceso AND " . $this->modelo["etapa"] . " = $etapa AND ";
                if (! is_null($radicado)) {
                    $sql .= $this->modelo["radicado"] . " = $radicado";
                } elseif (! is_null($expediente)) {
                    $sql .= $this->modelo["expediente"] . " = '$expediente'";
                } else {
                    return false;
                }
            } else {
                return false;
            }
        }
        $rs = $this->db->getResult($sql);
        if (!$rs->EOF) {
            $objeto = array();
            foreach ($this->modelo as $key => $value) {
                $objeto[$key] = $rs->fields[$value];
            }
            return $objeto;
        } else {
            return false;
        }
    }
    /* Metodo que permite el cambio de los metadatos del radicado
     * unicamente deja cambiar los metadatos
     */
    function updateMetadatos($proceso, $datos, $etapa, $radicado = null, $expediente = null, $dependencia = 0, $codusuario = 0, $id = null)
    {
        $lastObject = $this->getOne($proceso, $etapa, $radicado, $expediente, $id);
        $sql = " UPDATE " . $this->tabla . " SET " . $this->modelo["datos"] . " = '" . $datos . "' WHERE " . $this->modelo['id'] . " = " . $lastObject['id'];
        $rs  = $this->db->conn->Execute($sql);
        if (gettype($rs) == "object" && $rs->EOF) {
            #                var_dump($rs);
            $sqlProceso = "select sgd_prc_descrip as NAME from sgd_prc_proceso where sgd_prc_codigo=$proceso";
            $rsProceso  = $this->db->conn->Execute($sqlProceso);
            $name = gettype($rsProceso) == "object" && ! $rsProceso->EOF ? $rsProceso->fields['NAME'] : $proceso;
            $this->historico->insertarHistorico(
                array( $radicado),
                $dependencia,
                $codusuario,
                $dependencia,
                $codusuario,
                " Se modifican los datos del proceso $name en la etapa $etapa",
                21
            );
            return true;
        } else {
            #                echo $rs? 'true' : 'false';
            return false;
        }
    }
    /*Metodo que elimina los Metadatos
     *
     */
    function deleteMetadatos($proceso = null, $etapa = null, $radicado = null, $expediente = null, $id = null)
    {
        $lastObject = $this->getOne($proceso, $etapa, $radicado, $expediente, $id);
        if (gettype($lastObject) == "array") {
            if (isset($lastObject["id"])) {
                $sql = "DELETE FROM " . $this->tabla . " WHERE " . $this->modelo['id'] . " = " . $lastObject["id"];
                $rs  = $this->db->conn->Execute($sql);
                if (gettype($rs) == "object" && $rs->EOF) {
                    #                var_dump($rs);
                    return true;
                } else {
                    #                echo $rs? 'true' : 'false';
                    return false;
                }
            } else {
                return false;
            }
        } else {
            return $lastObject;
        }
    }

    /* Metodo que trae los campos del formulario
     * return array OBJECTS con los FIELD_ID(NOMBRES)
     */
    function getFields($proceso, $etapa)
    {
        $sql = "SELECT ID FROM PROJECTS WHERE PROCESO=" . $proceso . ' AND ETAPA =' . $etapa;
        $rs = $this->db->getResult($sql);
        if (!$rs->EOF) {
            $idProject = $rs->fields['ID'];
        } else {
            return false;
        }
        $sql = "SELECT FIELD_ID,FIELD_ORDER FROM FIELDS WHERE PROJECT_ID =$idProject AND ESTADO =1";
        $rs = $this->db->getResult($sql);
        $objects = array();
        while (!$rs->EOF) {
            $objects[$rs->fields['FIELD_ORDER']] = $rs->fields['FIELD_ID'];
            $rs->MoveNext();
        }
        return $objects;
    }
    /* Metodo que valida los campos del json
     * return json valido para guardar
     */
    function validateJson($json, $fields)
    {
        $jsonArray = json_decode($json, true);
        $jsonAns = array();
        foreach ($fields as $key => $value) {
            if (isset($jsonArray[$value])) {
                $jsonAns[$value] = $jsonArray[$value];
            }
        }
        if (count($jsonAns) > 0) {
            return json_encode($jsonAns);
        } else {
            return null;
        }
    }
     /* Pasa los datos del POST to json
     * return json valido para guardar
     */
    function postToJson($post, $fields)
    {
        $jsonAns = array();
        foreach ($fields as $key => $value) {
            if (isset($post[$value])) {
                $jsonAns[$value] = $post[$value];
            }
        }
        if (count($jsonAns) > 0) {
            return json_encode($jsonAns);
        } else {
            return null;
        }
    }
    /* Metodo que agrega metadatos del radicado
     *
     */
    function agregarMetadatos($proceso, $json, $etapa, $radicado = null, $expediente = null, $dependencia = 0, $codusuario = 0, $id = null)
    {
        $fields = $this->getFields($proceso, $etapa);

        $datos = $this->validateJson($json, $fields);

        if (isset($datos)) {
            //$this->db->conn->debug = true;
            $insert = $this->insertMetadatos($proceso, $datos, $etapa, $radicado, $expediente, $dependencia, $codusuario, $id);
        }
              //
        //var_dump($insert);


        if ($insert) {
            return array('return' => true, 'msg' => "Se agregaron los campos adecuadamente");
        } else {
            return array('return' => false, 'msg' => "Ocurrio un error al guardar los campos");
        }
    }

    /* Metodo devuelve un objeto en que
     * pone la la etapa y el proceso del formulario
     */
    function getEtapaProcesoByForm($idForm)
    {
        $sql = "SELECT PROCESO,ETAPA FROM PROJECTS WHERE ID = $idForm";
        $rs =  $this->db->conn->query($sql);
        if (!$rs->EOF) {
            $objeto["ETAPA"] = $rs->fields["ETAPA"];
            $objeto["PROCESO"] = $rs->fields["PROCESO"];
            return  $objeto;
        } else {
            return false;
        }
    }
    function getServicioByForm($idForm)
    {
        $sql = "SELECT servicioexterno_id SERVICIO FROM PROJECTS WHERE ID = $idForm";
        $rs =  $this->db->conn->query($sql);
        if (!$rs->EOF) {
            $objeto["SERVICIO"] = $rs->fields["SERVICIO"];
            return  $objeto;
        } else {
            return false;
        }
    }
    function getMetadatosByForm($idForm, $radicado)
    {
        $procesoEtapa = $this->getEtapaProcesoByForm($idForm);
        $objeto = $this->getOne($procesoEtapa["PROCESO"], $procesoEtapa["ETAPA"], $radicado);

        $miobjeto = json_decode($objeto["datos"]);

        if (!is_null($miobjeto)) {
            return $miobjeto;
        } else {
            return null;
        }
    }


    function modificarMetadatos($proceso, $json, $etapa, $radicado = null, $expediente = null, $dependencia = 0, $codusuario = 0, $id = null)
    {
        $fields = $this->getFields($proceso, $etapa);

        $datos = $this->validateJson($json, $fields);

        if (isset($datos)) {
            //$this->db->conn->debug = true;

            $insert = $this->updateMetadatos($proceso, $datos, $etapa, $radicado, $expediente, $dependencia, $codusuario, $id);
        }
              //
            //var_dump($insert);


        if ($insert) {
            return array('return' => true, 'msg' => "Se Modificaron los campos adecuadamente");
        } else {
            return array('return' => false, 'msg' => "Ocurrio un error al guardar los campos");
        }
    }

    function soapToJson($stringSoap, $fields)
    {
        $jsonAns = array();
        $post = array();
        $arrayPost = explode('|', $stringSoap);
        foreach ($arrayPost as $value) {
            $jsonVal = explode(':', $value);
            $llave = $jsonVal[0];
            unset($jsonVal[0]);
            $post[$llave] = implode(':', $jsonVal);
        }
        foreach ($fields as $key => $value) {
            if (isset($post[$value])) {
                $jsonAns[$value] = $post[$value];
            }
        }
        if (count($jsonAns) > 0) {
            return json_encode($jsonAns);
        } else {
            return null;
        }
    }
    /*Si el proceso tiene una carpeta predeterminada para su funcionamiento, se consulta*/
    function getCarpetaByProcess($proceso){
	$sqlq="SELECT CARP_CODI FROM SGD_PRC_PROCESO WHERE SGD_PRC_CODIGO='$proceso'";
        $rs =  $this->db->conn->query($sqlq);
        if (!$rs->EOF && !is_null($rs->fields["CARP_CODI"])) {
            $carpeta = $rs->fields["CARP_CODI"];
            return  $carpeta;
        } else {
            return false;
        }
    }
    /*Si el radicado es parte de un proceso y este tiene una carpeta especifica, esta se mantiene*/
    function getCarpetaByRadicado($radicado){
	$sqlq="SELECT p.CARP_CODI FROM SGD_PRC_PROCESO p left join sgd_rad_metadatos m on p.sgd_prc_codigo=m.rad_meta_proceso where rad_meta_etapa=1 and radi_nume_radi='$radicado'";
        $rs =  $this->db->conn->query($sqlq);
        if (!$rs->EOF && !is_null($rs->fields["CARP_CODI"])) {
            $carpeta = $rs->fields["CARP_CODI"];
            return  $carpeta;
        } else {
            return false;
        }
    }
}
