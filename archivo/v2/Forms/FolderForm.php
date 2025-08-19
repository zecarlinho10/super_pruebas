<?
session_start();
if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");

include_once "../Models/Folder.php";

class FolderForm {

    private $errors = [];
    private $folder;
    private $db;

    function __construct(Folder $folder, $db){
        $this->folder = $folder;
        $this->db = $db;

        $this->validate();
    }

    private function validate(){
        // Validar que el código no exista
        if (!empty($this->folder->getCode()) and $this->existsCodeFolder()){
            $this->addError("El código de la carpeta ya existe actualmente");
        }

        // Validar que el expediente exista
        if (!$this->existsExpedient()){
            $this->addError("El expediente no existe");
        }

        if (!$this->existsConservationUnit()){
            $this->addError("No existe la unidad de conservación");
        } else {
            if (!$this->checkBoxesAreAvailable()){
                $this->addError("No hay cajas disponibles para el tipo de carpeta que quiere crear");
            }
        }
    }

    // Verificar si hay cajas disponibles para agregar una carpeta nueva
    private function checkBoxesAreAvailable(){
        $sql = "SELECT count(*) as total from sgd_arch_caja sac inner join sgd_arch_tipocaja sat on (sat.id = sac.tipo) where ((select coalesce(sum(sat.proporcion / cast(tipoc.json_capacidad::json->>sat.tipo::text as integer)), 0) 
        from sgd_arch_carpetas carp inner join sgd_arch_tipocarpeta tipoc on (tipoc.id = carp.id_tipo_carpeta) where carp.id_caja = sac.id) + (select sat.proporcion / 
        cast(tipocarp2.json_capacidad::json->>sat.tipo::text as integer) from sgd_arch_tipocarpeta tipocarp2 where tipocarp2.id = '{$this->folder->getUnitConservationId()}')) <= sat.proporcion";

        $result = $this->db->conn->Execute($sql);

        if (intval($result->fields["TOTAL"]) > 0){
            return true;
        }

        return false;
    }

    private function existsConservationUnit(){
        $sql = "SELECT count(*) as total from sgd_arch_tipocarpeta sat where sat.id = '{$this->folder->getUnitConservationId()}'";

        $result = $this->db->conn->Execute($sql);

        if ($result->fields["TOTAL"] == '1'){
            return true;
        }

        return false;
    }

    private function existsCodeFolder(){
        $sql = "SELECT count(*) as total from sgd_arch_carpetas sac where sac.codigo = '{$this->folder->getCode()}'";

        $result = $this->db->conn->Execute($sql);

        if ($result->fields["TOTAL"] != '0'){
            return true;
        }

        return false;
    }

    private function existsExpedient(){
        $sql = "SELECT COUNT(*) as total FROM sgd_sexp_secexpedientes WHERE sgd_exp_numero = '{$this->folder->getIdExpedient()}'";

        $result = $this->db->conn->Execute($sql);

        if ($result->fields["TOTAL"] == '1'){
            return true;
        }

        return false;
    }

    private function addError($error){
        $this->errors[] = $error;
    }

    function isValid(){
        return empty($this->errors);
    }

    function getErrorsInHTML(){
        $HTML = "<ul>";
        foreach ($this->errors as $error) {
            $HTML .= "<li>$error</li>";
        }
        $HTML .= "</ul>";
        return $HTML;
    }
}