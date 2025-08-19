<?
session_start();
if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");

include_once "../Models/Folder.php";
include_once "../Models/UnitConservation.php";

include_once "$ruta_raiz/include/counterPages.php";
include_once "$ruta_raiz/include/countTotalFolios.php";
include_once "$ruta_raiz/include/tx/Historico.php";
include_once "$ruta_raiz/include/tx/Archivo.php";


class FolderController {

    private $db;
    private $ruta_raiz;
    private $history;
    private $archivo;

    function __construct($db, $ruta_raiz){
        $this->db = $db;
        $this->ruta_raiz = $ruta_raiz;
        $this->history = new Historico($this->db);
        $this->archivo = new Archivo($this->db);
    }

    // Obtener una caja con espacio suficiente para un tipo de carpeta
    private function getAvailableBoxId($unitConservationId){
        $sql = "SELECT sac.id, sac.codigo, sat.tipo, sat.proporcion 
        from sgd_arch_caja sac inner join sgd_arch_tipocaja sat on (sat.id = sac.tipo)
        where 
            ((select coalesce(sum(sat.proporcion / cast(tipoc.json_capacidad::json->>sat.tipo::text as integer)), 0) from sgd_arch_carpetas carp 
            inner join sgd_arch_tipocarpeta tipoc on (tipoc.id = carp.id_tipo_carpeta)
            where carp.id_caja = sac.id) + 
            (select sat.proporcion / cast(tipocarp2.json_capacidad::json->>sat.tipo::text as integer) from sgd_arch_tipocarpeta tipocarp2 where tipocarp2.id = '$unitConservationId')) <= sat.proporcion order by sat.proporcion limit 1";

        $result = $this->db->conn->Execute($sql);
        return $result->fields["ID"];
    }

    // Create a folder
    function createFolder(Folder $folder){

        $sqlTomo = "SELECT coalesce(max(sac.tomo), 0) as tomo from sgd_arch_carpetas sac where sac.id_expediente = '{$folder->getIdExpedient()}'";

        $resultTomo = $this->db->conn->Execute($sqlTomo);
        $tomo = intval($resultTomo->fields["TOMO"]) + 1;

        $boxAvailableId = $this->getAvailableBoxId($folder->getUnitConservationId());

        $sql = "INSERT INTO sgd_arch_carpetas(codigo, id_expediente, tomo, id_caja, id_tipo_carpeta) VALUES ('{$folder->getCode()}', '{$folder->getIdExpedient()}', '$tomo', '$boxAvailableId', '{$folder->getUnitConservationId()}') returning id";

        $result = $this->db->conn->Execute($sql);
        if ($result){
            $this->updateHistoryExpedient('InsertFolder', array(
                "folder" => $folder, "boxId" => $boxAvailableId)
            );

            $this->archivo->insert_historico($boxAvailableId, $folder->getCode(), 'Inclusion', "Carpeta: {$folder->getCode()} - Exp: {$folder->getIdExpedient()}", 'caja');
        }

        $this->updateBoxCapacity($boxAvailableId, $folder->getUnitConservationId());
        return $result->fields["ID"];
    }

    // Actualizar el historial de un expediente
    private function updateHistoryExpedient($action, $data){
        if ($action == "InsertFolder"){
            $numExpedient = $data["folder"]->getIdExpedient();
            $codigoCarpeta = $data["folder"]->getCode();
            $codigoCaja = $this->getBoxData($data["boxId"])->fields["CODIGO"];

            $this->history->insertarHistoricoExp(
                $numExpedient, array(""), 
                $_SESSION['dependencia'], 
                $_SESSION["codusuario"], 
                "Inserción de carpeta $codigoCarpeta en caja $codigoCaja",
                '103', 0
            );
        }
    }

    // Actualizar la capacidad de una caja
    private function updateBoxCapacity($boxId, $conservationUnitId){

        // Obtiene el tipo y capacidad de la caja.
        $sql= "SELECT capacidad, sat.tipo as tipo, sac.id as id_caja from sgd_arch_caja sac 
                join sgd_arch_tipocaja sat 
                on sac.tipo = sat.id 
                where sac.id ='$boxId'";

        $res_caja = $this->db->query($sql);
        $capacidad = $res_caja->fields['CAPACIDAD'];
        $tipo = $res_caja->fields['TIPO'];

        // Obtiene el valor puntual de unidades segun json=>  "x100": 20.  
        $sql = "SELECT json_capacidad->'$tipo' as numero from sgd_arch_tipocarpeta sat where sat.id = '$conservationUnitId'";

        $rsf= $this->db->query($sql);

        $numero = $rsf->fields['NUMERO'];
        $tam_aux = 100 / $numero;
        $capacidad_actual = $capacidad + $tam_aux;

        $sql_update_capacidad= "UPDATE sgd_arch_caja
        set capacidad = $capacidad_actual
        where id = '$boxId'";

        $this->db->query($sql_update_capacidad);
    }

    // Obtener los datos de la caja
    private function getBoxData($boxId){
        $sql = "SELECT sac.codigo from sgd_arch_caja sac WHERE id = '$boxId'";
        return $this->db->conn->Execute($sql);
    }

    // Traer un folder por su respectivo Id
    function getFolder($idFolder){
        $sqlCurrentFolder = "SELECT sac.id as id_carpeta, sac.codigo as codigo_carpeta, sac.id_expediente, sac.tomo, sac2.id as id_caja, sac2.codigo as codigo_caja, sac.fecha_creacion, sat.id as id_uni_coservacion, sat.nombre as unidad_conservacion, 
        sat.cantidad_folios, (select to_char(min(sacd.fecha_documento), 'YYYY-MM-DD') from sgd_arch_carpeta_docs sacd where sacd.id_carpeta = sac.id) as fecha_inicial, (select to_char(max(sacd2.fecha_documento), 'YYYY-MM-DD') from sgd_arch_carpeta_docs sacd2 where sacd2.id_carpeta = sac.id) as fecha_final from sgd_arch_carpetas sac, sgd_arch_caja sac2, sgd_arch_tipocarpeta sat where sac.id = '$idFolder' and sac2.id = sac.id_caja and sat.id = sac.id_tipo_carpeta";

        $resultCurrentFolder = $this->db->conn->Execute($sqlCurrentFolder);

        if ($resultCurrentFolder){
            $idFolder = $resultCurrentFolder->fields["ID_CARPETA"];
            $resultCurrentFolder->fields["TOTAL_FOLIOS"] = $this->getTotalFoliosFolder($idFolder);
        }

        return $resultCurrentFolder->fields;
    }

    // Incluir los documentos en una carpeta
    function includeDocs($idCarpeta, $documents){
        $dateAction = date('Y-m-d H:i:s');
        $docs = "";

        foreach ($documents as $index => $value) {
            $docs .= "('$idCarpeta', '{$value["NUMERO_DOCUMENTO"]}', '{$value["TIPO_DOCUMENTO"]}', '$dateAction', '{$value["FECHA_DOCUMENTO"]}', '{$value["NUMERO_FOLIOS"]}')";

            if ($index + 1 != count($documents)){
                $docs .= ", ";
            }
        }

        $sql = "INSERT INTO sgd_arch_carpeta_docs(id_carpeta, id_documento, tipo_objeto, fecha_inclusion, fecha_documento, numero_folios) VALUES $docs";



        $this->db->conn->Execute($sql);
    }

    // Obtener la el último tomo creado de un expediente
    function getDataLastFolder($numExpedient, $inJSON = false){
        $sql = "SELECT sac.id as id_carpeta, sac.codigo as codigo_carpeta, sac.id_expediente, sac.tomo, sac2.id as id_caja, sac2.codigo as codigo_caja, sac.fecha_creacion, sat.id as id_uni_coservacion, sat.nombre as unidad_conservacion, 
        sat.cantidad_folios, (select to_char(min(sacd.fecha_documento), 'YYYY-MM-DD') from sgd_arch_carpeta_docs sacd where sacd.id_carpeta = sac.id) as fecha_inicial, (select to_char(max(sacd2.fecha_documento), 'YYYY-MM-DD') from sgd_arch_carpeta_docs sacd2 where sacd2.id_carpeta = sac.id) as fecha_final from sgd_arch_carpetas sac, sgd_arch_caja sac2, sgd_arch_tipocarpeta sat where sac2.id = sac.id_caja and sat.id = sac.id_tipo_carpeta and sac.id_expediente = '$numExpedient' order by sac.fecha_creacion desc limit 1";

        $result = $this->db->conn->GetArray($sql);

        if ($result){
            $idFolder = $result[0]["ID_CARPETA"];
            $result[0]["TOTAL_FOLIOS"] = $this->getTotalFoliosFolder($idFolder);
        }

        if ($inJSON){
            return json_encode($result[0]);
        }

        return $result->fields;
    }

    // Obtener el total de folios de una carpeta
    function getTotalFoliosFolder($idFolder){
        $totalFolios = 0;

        $sql = "SELECT id_documento from sgd_arch_carpeta_docs carpdocs where carpdocs.id_carpeta = '$idFolder' and carpdocs.tipo_objeto = 'Radicado'";

        $resultRadicados = $this->db->conn->GetArray($sql);

        if ($resultRadicados){
            foreach ($resultRadicados as $radicado) {
                $totalFolios += get_total_folios($radicado["ID_DOCUMENTO"], $this->ruta_raiz);
            }
        }

        $sqlAnexos = "SELECT sum(ae.anex_cantidad_folios) as total from sgd_arch_carpeta_docs carpdocs inner join anexos_expediente ae on (ae.anex_codigo = carpdocs.id_documento) 
        where carpdocs.id_carpeta = '$idFolder' and carpdocs.tipo_objeto = 'Anexo'";

        $resultAnex = $this->db->conn->Execute($sqlAnexos);

        if ($resultAnex){
            $totalFolios += intval($resultAnex->fields["TOTAL"]);
        }

        return $totalFolios;
    }
}