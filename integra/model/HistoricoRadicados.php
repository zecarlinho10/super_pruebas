
<?php
require_once (realpath(dirname(__FILE__)) . "/ModelBase.php");

class HistoricoRadicados extends ModelBase
{

    public function __construct()
    {
        parent::__construct();
	$this->tableName = $this->db->schema . "VW_HISTORICO_RADICADO_ST";
	//$this->db->conn->setFetchMode(1);
	//$this->db->conn->debug=true; 
    }

    public function listTipo()
    {
        $sql = "select CONS_MAESTRO_RADICACION,
    NUMERO_RADICADO,
    FECHA_RADICACION,
    HORA_RADICACION,
    NOMBRE_ORIGEN_RADICADO,
    NOMBRE_MODULO,
    TIPO_RADICADO_O_PQR,
    TIPO_SOLICITUD,
    MEDIO_RECEPCION,
    ASUNTO,
    TIPO_SOLICITANTE,
    REMITENTE_O_SOLICITANTE,
    EMAIL_SOLICITANTE,
    CONS_SOLICITUD_DOCUMENTAL,
    NOMBRE_ACCION_DOCUMENTO_O_PQR,
    ESTADO_DOCUMENTO_O_PQR,
    USUARIO_DE_LA_ACCION,
    DEPENDENCIA,
    case when ANEXOS_PQR= 1 then 'Sí' else 'No' end ANEXOS, 
    USUARIO_ACTUAL
     from " . $this->tableName;
        $rs = $this->db->conn->Execute($sql);
        return $rs;
    }

    protected function construirQuery(array $parametros)
    {
        $sql = "select CONS_MAESTRO_RADICACION,
    NUMERO_RADICADO,
    FECHA_RADICACION,
    HORA_RADICACION,
    NOMBRE_ORIGEN_RADICADO,
    NOMBRE_MODULO,
    TIPO_RADICADO_O_PQR,
    TIPO_SOLICITUD,
    MEDIO_RECEPCION,
    ASUNTO,
    TIPO_SOLICITANTE,
    REMITENTE_O_SOLICITANTE,
    EMAIL_SOLICITANTE,
    CONS_SOLICITUD_DOCUMENTAL,
    NOMBRE_ACCION_DOCUMENTO_O_PQR,
    ESTADO_DOCUMENTO_O_PQR,
    USUARIO_DE_LA_ACCION,
    DEPENDENCIA,
    case when ANEXOS_PQR= 1 then 'Sí' else 'No' end ANEXOS, 
    USUARIO_ACTUAL
     from " . $this->tableName;
        $bind = array();
        $query = array();
        
        if (! empty($parametros)) {
            $sql .= " where  1=1 ";
            foreach ($parametros as $key => $value) {
                $sql .= " and  $key= ?";
                $bind[] = $value;
            }
        }
        $query["sql"] = $sql;
        $query["bind"] = $bind;
        return $query;
    }

    public function listRadicadosUsuario($usuario, $inicio = 0, $registros = 20)
    {
        if ($usuario == "ADMON" || empty($usuario)) {
            $usuario = 'alvarogalvez';
        }
        $query = $this->construirQuery(array(
            "usuario_actual" => $usuario
    ));
	$rs = $this->db->conn->selectLimit($query["sql"], $registros,$inicio, $query["bind"]);
	error_log(serialize($query));
        return $rs;
    }

    public function listRadicadosBusqueda(array $parametros, $usuario, $inicio = 0, $registros = 20)
    {
        $sql = "select CONS_MAESTRO_RADICACION,
    NUMERO_RADICADO,
    FECHA_RADICACION,
    HORA_RADICACION,
    NOMBRE_ORIGEN_RADICADO,
    NOMBRE_MODULO,
    TIPO_RADICADO_O_PQR,
    TIPO_SOLICITUD,
    MEDIO_RECEPCION,
    ASUNTO,
    TIPO_SOLICITANTE,
    REMITENTE_O_SOLICITANTE,
    EMAIL_SOLICITANTE,
    CONS_SOLICITUD_DOCUMENTAL,
    NOMBRE_ACCION_DOCUMENTO_O_PQR,
    ESTADO_DOCUMENTO_O_PQR,
    USUARIO_DE_LA_ACCION,
    DEPENDENCIA,
    case when ANEXOS_PQR= 1 then 'Sí' else 'No' end ANEXOS, 
    USUARIO_ACTUAL
     from " . $this->tableName;
        $bind = array();
        if (empty($parametros)) {
            $parametros["usuario_actual"] = $usuario;
        }
        $query = $this->construirQuery($parametros);
        $rs = $this->db->conn->selectLimit($query["sql"], $registros, $inicio, $query["bind"]);
        return $rs;
    }

    public function buscarRadicado($radicado)
    {
        $sql = "select CONS_MAESTRO_RADICACION,
    NUMERO_RADICADO,
    FECHA_RADICACION,
    HORA_RADICACION,
    NOMBRE_ORIGEN_RADICADO,
    NOMBRE_MODULO,
    TIPO_RADICADO_O_PQR,
    TIPO_SOLICITUD,
    MEDIO_RECEPCION,
    ASUNTO,
    TIPO_SOLICITANTE,
    REMITENTE_O_SOLICITANTE,
    EMAIL_SOLICITANTE,
    CONS_SOLICITUD_DOCUMENTAL,
    NOMBRE_ACCION_DOCUMENTO_O_PQR,
    ESTADO_DOCUMENTO_O_PQR,
    USUARIO_DE_LA_ACCION,
    DEPENDENCIA,
    case when ANEXOS_PQR= 1 then 'Sí' else 'No' end ANEXOS, 
    USUARIO_ACTUAL
     from " . $this->tableName . " where ";
    }

    public function totalRegistrosUsuario($parametros)
    {
        $sql = "select count(1) total from " . $this->tableName;
        $bin = array();
        if (! empty($parametros)) {
            $sql .= " where ";
            foreach ($parametros as $key => $value) {
                $sql .= " $key =? and ";
                $bind[] = $value;
            }
            $sql .= "  1=1 ";
        }
        
        $rs = $this->db->conn->Execute($sql, $bind);
        return $rs;
    }
}
