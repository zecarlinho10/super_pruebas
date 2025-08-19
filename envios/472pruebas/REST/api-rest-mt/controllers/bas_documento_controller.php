<?php
require_once 'models/bas_documento.php';

class bas_documentoController
{
    private $connection;
    private $model;

    public function __construct()
    {
        $this->model = new BasDocumento();
    }

    public function autentica($data)
    {
        return $this->model->autentica($data);
    }

    public function consulta($data)
    {
        return $this->model->consulta($data);
    }
    public function generar($data)
    {
        return $this->model->generar($data);
    }
    public function createdos($data)
    {
        return $this->model->createdos($data);
    }
}
