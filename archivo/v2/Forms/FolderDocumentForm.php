<?

include_once "../Controllers/FolderController.php";

include_once "$ruta_raiz/include/counterPages.php";
include_once "$ruta_raiz/include/countTotalFolios.php";


class FolderDocumentForm {

    private $db;
    private $ruta_raiz;
    private $errors = [];
    private $logs = ["documentsSuccess" => [], "documentsFail" => []];
    private $folderController;

    function __construct($db, $ruta_raiz){
        $this->db = $db;
        $this->ruta_raiz = $ruta_raiz;
        $this->folderController = new FolderController($this->db, $this->ruta_raiz);
    }

    function validateIncludeDocumentsIntoFolder($idFolder, $documents){
        $totalCurrentFolios = $this->folderController->getTotalFoliosFolder($idFolder);
        $sql = "SELECT sat.cantidad_folios from sgd_arch_carpetas sac, sgd_arch_tipocarpeta sat where sac.id = '$idFolder' and sac.id_tipo_carpeta = sat.id";

        $result = $this->db->conn->Execute($sql);

        if ($result){
            $totalFoliosFolder = intval($result->fields["CANTIDAD_FOLIOS"]);
        }

        foreach ($documents as $document) {
            if ($document["TIPO_DOCUMENTO"] == 'Radicado'){
                $foliosRad = get_total_folios($document["NUMERO_DOCUMENTO"], $this->ruta_raiz);
                if (($foliosRad + $totalCurrentFolios) <= $totalFoliosFolder){
                    $this->logs["documentsSuccess"][] = $document;
                    $totalCurrentFolios += $foliosRad;

                } else {
                    $this->logs["documentsFail"][] = $document;
                }

            } else if ($document["TIPO_DOCUMENTO"] == 'Anexo'){
                $sqlAnexo = "SELECT ae.anex_cantidad_folios from anexos_expediente ae where ae.anex_codigo = '{$document["NUMERO_DOCUMENTO"]}'";

                $resultAnexo = $this->db->conn->Execute($sqlAnexo);
                $foliosAnex = intval($resultAnexo->fields["ANEX_CANTIDAD_FOLIOS"]);
                
                if (($foliosAnex + $totalCurrentFolios) <= $totalFoliosFolder){
                    $this->logs["documentsSuccess"][] = $document;
                    $totalCurrentFolios += $foliosAnex;

                } else {
                    $this->logs["documentsFail"][] = $document;
                }
            }
        }
    }

    // Obtener documentos permitidos para la inclusión en la carpeta
    function getAllowedDocuments(){
        return $this->logs["documentsSuccess"];
    }

    // Obtener documentos que no caben en la carpeta
    function getNotAllowedDocuments(){
        return $this->logs["documentsFail"];
    }

    function getLogs(){
        return $this->logs;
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