<?
session_start();

class UnitConservation {

    private $id;
    private $name;
    private $numberFolios;
    private $numberFoldersPerBoxType = array();

    function __construct($id, $name, $numberFolios, $numberFoldersPerBoxType){
        $this->id = $id;
        $this->name = $name;
        $this->numberFolios = $numberFolios;
        $this->numberFoldersPerBoxType = $numberFoldersPerBoxType;
    }

    public function getId(){
        return $this->id;
    }

    public function getName(){
        return $this->name;
    }

    public function getNumberFolios(){
        return $this->numberFolios;
    }

    public function getNumberFoldersPerBoxType(){
        return $this->numberFoldersPerBoxType;
    }

}


?>