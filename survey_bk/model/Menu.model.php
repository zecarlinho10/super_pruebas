<?php  
/**
* Modelo encuestas
*/
class Menu extends AbstractModel
{
	#Se instancia el nombre de la tabla a usar
	protected $table = "PROJECTS";


	#Aqui de bajo, los metodos que no corresponden al modelo abstracto
	function getMenuActive(){

      $iSql = "select * from PROJECTS where activo=1 and id>=1";

   $rs = $this->db->conn->query($iSql);
   
   //var_dump($grupos);
   while(!$rs->EOF){
     $nameProject = $rs->fields["NAME"]; 
     $nameProjectDev = $rs->fields["NAME_DEV"]; 
     $idProject = $rs->fields["ID"]; 
     // echo "$idProject -".$grupos[$idProject]["NAME_DEV"]."== $nameProject <br>";
     
     if($grupos[$idProject]["NAME_DEV"]==$nameProjectDev){
   ?>
   <li>
    <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i> <?=$grupos[$idProject]["NAME"]?><span class="fa arrow"></span></a>
    <ul class="nav nav-second-level">
        <li>
            <a href="index.php?new=1&dat=repXdia&idProject=<?=$idProject?>">Avance</a>
        </li>
       <?php
         /** Buscamos en los campos del proyecto si hay menus fijos para mostrar */
          $iSql = "select field_objecttype, FIELD_DESCRIPTION, FIELD_CHOICENAME, FIELD_MENU,FIELD_ID, TYPE_PLOT from fields where field_menu is not null and poll_id='$idProject' ";
          //$db->conn->debug = true;
          $rsMenu = $db->conn->query($iSql);
          //var_dump($grupos);
          while(!$rsMenu->EOF){
            $typeQuestion = $rsMenu->fields["FIELD_OBJECTTYPE"];
            $textQuestionS = $rsMenu->fields["FIELD_DESCRIPTION"];
            $nameChoice   = $rsMenu->fields["FIELD_CHOICENAME"];
            $selectQuestion   = $rsMenu->fields["FIELD_ID"];
            $nameMenu   = $rsMenu->fields["FIELD_MENU"];
            $typePlot   = $rsMenu->fields["TYPE_PLOT"];
            
            
            //if(($_SESSION['ADMINISTRACION']==0   && ($nameMenu=="Departamento" || $nameMenu=="Municipio")) || $_SESSION['ADMINISTRACION']>0 ){
            ?> 
            <li>
              <a href="index.php?new=1&dat=repXgeneric&idProject=<?=$idProject?>&selectQuestion=<?=$selectQuestion?>&typePlot=<?=$typePlot?>"><?=$nameMenu?></a>
            </li>
            <?php
            //}
            $rsMenu->MoveNext();
           }
       ?>
        <li>
         <a href="index.php?new=1&dat=repXincidencias&idProject=<?=$idProject?>">Incidencias</a>
        </li>
        <?php
        if(($_SESSION['ADMINISTRACION']==0   && ($nameMenu=="Departamento" || $nameMenu=="Municipio")) || $_SESSION['ADMINISTRACION']>0 ){
        ?>
        <li>
            <a href="index.php?new=1&dat=repXgeneric&idProject=<?=$idProject?>">Reporte Generico</a>
        </li>
        <?php
        }
        ?>
    </ul>
  </li>  
 <?php
     }
   
     $rs->MoveNext();
   }

	}
}
?>