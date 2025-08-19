<?
session_start();
if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");



class UnitConservationController {

    private $db;

    function __construct($db){
        $this->db = $db;
    }

    function create($unitConservation){
        $capacidadFolders = json_encode($unitConservation->getNumberFoldersPerBoxType(), JSON_NUMERIC_CHECK);

        $sql = "INSERT INTO sgd_arch_tipocarpeta(nombre, cantidad_folios, json_capacidad) VALUES ('{$unitConservation->getName()}', '{$unitConservation->getNumberFolios()}', '$capacidadFolders')";
        $this->db->conn->Execute($sql);
    }

    function getAll($inJson = false){
        $sql = "SELECT id, nombre, cantidad_folios, json_capacidad FROM sgd_arch_tipocarpeta ORDER BY nombre";
        $unitConservations = $this->db->conn->GetArray($sql);

        if ($inJson){
            return json_encode($unitConservations);
        }

        return $unitConservations;
    }

    function getTypeBoxes($inJSON = false){
        $sql = "SELECT id, tipo from sgd_arch_tipocaja";
        $result = $this->db->conn->GetArray($sql);

        if ($inJSON){
            return json_encode($result);
        }

        return $result;
    }
}

?>