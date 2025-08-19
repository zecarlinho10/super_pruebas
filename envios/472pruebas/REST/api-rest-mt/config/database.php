<?php

require_once 'definiciones.php';

class Database {

    private $host = host;
    private $user = user;
    private $pass = pass;
    private $db   = database;

    public $connection;   

    public function getConnection(){
        $this->connection = null;
        try {
            //$this->connection = new PDO("mysql:host=" .$this->host. ";dbname=" .$this->db, $this->user, $this->pass);
            $this->connection = oci_connect('nombre_BD', 'password_BD', 'Servidor');
            
            if (!$this->connection) {
                $e = oci_error();
                trigger_error(htmlentities($e['message'], ENT_QUOTES), E_USER_ERROR);
            }



        } catch (PDOException $exep) {
            echo 'Error: '.$exep->getMessage();
        }

        return $this->connection;
    }

}