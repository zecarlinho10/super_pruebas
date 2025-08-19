<?

class Folder {

    private $id;
    private $code;
    private $idExpedient;
    private $tomo;
    private $idBox;
    private $unitConservationId;
    private $dateCreated;
    private $totalFolios;

    function __construct($id, $code, $idExpedient, $tomo, $idBox, $unitConservationId, $dateCreated, $totalFolios = 0){
        $this->id = $id;
        $this->code = $code;
        $this->idExpedient = $idExpedient;
        $this->tomo = $tomo;
        $this->idBox = $idBox;
        $this->unitConservationId = $unitConservationId;
        $this->dateCreated = $dateCreated;
        $this->totalFolios = $totalFolios;
    }

    function getId(){
        return $this->id;
    }

    function getCode(){
        return $this->code;
    }

    function getIdExpedient(){
        return $this->idExpedient;
    }

    function getTomo(){
        return $this->tomo;
    }

    function getIdBox(){
        return $this->idBox;
    }

    function getUnitConservationId(){
        return $this->unitConservationId;
    }

    function getDateCreated(){
        return $this->dateCreated;
    }

    function getTotalFolios(){
        return $this->totalFolios;
    }
}