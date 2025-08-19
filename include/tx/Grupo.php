<?php
include_once "$ruta_raiz/include/tx/Historico.php";




class Grupo {


    function __construct($db){
        $this->db=$db;
        $this->db->conn->debug=false;
        $this->hist = new Historico($db);
    }

    function nuevo($nombre, $dependencia){ 

        $isql = "insert into SGD_GRUPOS (SGD_GRUP_NOMBRE,DEPENDENCIA_ID,ACTIVO) ";
        $isql .= 'values ('."'".$nombre."',".$dependencia.',true )';
        $rsg=$this->db->query($isql);
        if (!$rsg)  {
          return "<span class='etextomenu' style='color: red;' >No se pudo ejecutar la acción</span>";
        }else {
         return "<span class='etextomenu' style='color: green;' >El grupo ha sido creado satisfactoriamente.</span>";
        }
  
    }

    function cabiarEstado($grupoId){ 
      $sql = "SELECT  ID, ACTIVO AS ESTADO FROM SGD_GRUPOS WHERE ID=".$grupoId;
      $rs =  $this->db->conn->Execute($sql); 
      if($rs->fields["ESTADO"] == 't'){
        $isql = "UPDATE SGD_GRUPOS SET ACTIVO = false WHERE ID=".$grupoId;
      }else {
        $isql = "UPDATE SGD_GRUPOS SET ACTIVO = true WHERE ID=".$grupoId;
      }  
      $rsg=$this->db->query($isql);
      if (!$rsg)  {
        return "<span class='etextomenu' style='color: red;' >No se pudo ejecutar la acción</span>";
      }else {
       return "<span class='etextomenu' style='color: green;' >El grupo ha sido cambiado de estado satisfactoriamente.</span>";
      }
    }
    function asignarLider($grupoId,$userId){ 
      $isql = "UPDATE SGD_GRUPOS SET LIDER =" .$userId. " WHERE ID=".$grupoId;
      $rsg = $this->db->query($isql);
      if (!$rsg)  {
        return "<span class='etextomenu' style='color: red;' >No se pudo ejecutar la acción</span>";
      }else {
       return "<span class='etextomenu' style='color: green;' >El lider ha sido cambiado satisfactoriamente.</span>";
      }
    }
    function eliminarIntegrante($grupoId,$userId){ 
      $isql = "DELETE FROM SGD_USUARIOS_GRUPOS WHERE GRUPO_ID=".$grupoId." AND USUARIO_ID=".$userId;
      $rsg = $this->db->query($isql);
      if (!$rsg)  {
        return "<span class='etextomenu' style='color: red;' >No se pudo ejecutar la acción</span>";
      }else {
       return "<span class='etextomenu' style='color: green;' >El integrante ha sido eliminado satisfactoriamente.</span>";
      }
    }
    
    function agregarIntegrante($depe_codi,$grupoId,$usua_doc) {
        $sql  = "SELECT * FROM USUARIO WHERE USUA_DOC = '".$usua_doc."'";
        $rs = $this->db->query($sql);
        if ($rs->fields["DEPE_CODI"]==$depe_codi) {
          $isql = "SELECT COUNT(*) FROM SGD_USUARIOS_GRUPOS WHERE GRUPO_ID=".$grupoId;
          $rs2=$this->db->query($isql);
          if ($rs2->fields["COUNT"]=='0'){
            $isql = "UPDATE SGD_GRUPOS SET LIDER =" .$rs->fields["ID"]. " WHERE ID=".$grupoId;
            $this->db->query($isql);
          }
          $isql = "INSERT INTO SGD_USUARIOS_GRUPOS (GRUPO_ID,USUARIO_ID) ";
          $isql .= 'values ('."'".$grupoId."',".$rs->fields["ID"].' )';
          $rsg=$this->db->query($isql);

          if (!$rsg)  {
            return "<span class='etextomenu' style='color: red;' >No se pudo ejecutar la acción</span>";
          }else {
          return "<span class='etextomenu' style='color: green;' >El usuario ha sido agregado satisfactoriamente.</span>";
          }
        }else{
          return "<span class='etextomenu' style='color: red;' >El usuario no pertenece a la dependencia seleccionada.</span>";
        }
    }
} 


?>