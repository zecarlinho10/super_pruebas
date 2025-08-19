<?

use function GuzzleHttp\Psr7\str;

session_start();
if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");


include_once "../Models/UnitConservation.php";

class UnitConservationForm {

    private $errors = [];
    private $unitConservation;
    private $db;

    function __construct(UnitConservation $unitConservation, $db){
        $this->unitConservation = $unitConservation;
        $this->db = $db;

        $this->validate();
    }

    function validate(){
        if ($this->checkExistsUnitConservation()){
            $this->addError("La unidad de conservación ya existe");
        }

        if (strval($this->unitConservation->getNumberFolios()) <= 0){
            $this->addError("La cantidad de folios debe ser mayor a 0");
        }

        if (!$this->existsAllTypeBoxes()){
            $this->addError("Los tipos de cajas que ingresó no es correcto");
        } else {
            $this->validateNumberFoliosPerTypeBox();
        }
    }

    // Validar que los tipos de cajas que envie el usuario existan en db.
    private function existsAllTypeBoxes(){
        $typeBoxesInput = array_keys($this->unitConservation->getNumberFoldersPerBoxType());
        $arrayTypeBoxesFormated = implode("', '", $typeBoxesInput);

        $sql = "SELECT count(*) as total_input_data, (select count(*) from sgd_arch_tipocaja) as total_tipos_cajas from sgd_arch_tipocaja sat where tipo in ('$arrayTypeBoxesFormated')";

        $result = $this->db->conn->Execute($sql);
        $cajasIngresadas = $result->fields["TOTAL_INPUT_DATA"];
        $totalDeTipoDeCajas = $result->fields["TOTAL_TIPOS_CAJAS"];

        if ($cajasIngresadas == $totalDeTipoDeCajas and intval($totalDeTipoDeCajas) == count($this->unitConservation->getNumberFoldersPerBoxType())){
            return true;
        }

        return false;
    }

    private function validateNumberFoliosPerTypeBox(){
        foreach ($this->unitConservation->getNumberFoldersPerBoxType() as $nameTypeBox => $numberFolders) {
            if (intval($numberFolders) <= 0){
                $this->addError("La cantidad de carpetas de la caja: " . $nameTypeBox . " es incorrecta.");
            }
        }
    }

    private function checkExistsUnitConservation(){
        $sql = "SELECT COUNT(*) as total FROM sgd_arch_tipocarpeta WHERE nombre = '{$this->unitConservation->getName()}'";

        $result = $this->db->conn->Execute($sql);

        if ($result and $result->fields["TOTAL"] != '0'){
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