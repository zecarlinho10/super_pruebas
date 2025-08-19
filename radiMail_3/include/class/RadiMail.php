<?php
/**
* @author Jairo Losada   <jlosada@gmail.com>
* @author Correlibre.org Modulo Propio creado en Correlibre.org
* @license  GNU AFFERO GENERAL PUBLIC LICENSE
* 
* @copyleft

Orfeo 4.5 / Argo are the data definition of OrfeoGpl Information System
Copyright (C) 2013 Correlibre.org.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU Affero General Public License as published by
the Free Software Fou@copyrightndation, either version 3 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU Affero General Public License for more details.

You should have received a copy of the GNU Affero General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
*/


class RadiMail{
  var $db;  // Variable Objeto de base de datos.
  var $mailsAuto=0;    // variable que registra en numero de  mails preProcesasdos (o Encontrados con historia en Orfeo.) 
  var $mailsNoAuto=0;  // variable que registra en numero de  mails no preProcesasdos (o no Encontrados con historia en Orfeo.)
  
  function __construct($db){
     $this->db = $db;
  }
  
  /** flagDirecciones  
    * Metodo que marca los correos que tienen un equivalente en la tabla sgd_dir_drecciones.
    * 
    * @mailBuzon string Buzon al cual pertenecen los correos.
    *
    */
  function flagDirecciones($mailBuzon=''){

    $iSql="SELECT id, msgno, asunto, desde, para, fecha, uniqueid, radi_nume_radi, id_direcciones, buzon 
           FROM radimail 
           WHERE radi_nume_radi IS NULL 
             and id_direcciones =0
           ORDER BY  FECHA desc limit 10 ";
           
     $rs = $this->db->conn->query($iSql);
     while(!$rs->EOF){
       
       // /<(.*?)>/   preg_replace($patterns, $replacements, $string);
       $desde = $rs->fields["DESDE"];
       $pattern = '/<(.*?)>/';
       preg_match($pattern, $desde, $matches, PREG_OFFSET_CAPTURE);
       $mailDesde =  $matches[1][0];
       if (!trim($mailDesde) and $desde){
         $mailDesde=$desde;
       }
       
       //var_dump($matches);
       // Ahora buscamos el correo en la tablar sgd_dir_drecciones para buscar coincidencias.
       if(trim($mailDesde) and strlen($mailDesde)>=5){
       $iSql = "SELECT ID, SGD_DIR_NOMBRE, SGD_DIR_MAIL 
                  FROM  SGD_DIR_DRECCIONES 
                WHERE 
                 upper(sgd_dir_mail) = '".strtoupper($mailDesde)."'
                 and sgd_dir_mail is not null
                limit 10 
                ";
                //$this->db->conn->debug = true;
          $rsDir = $this->db->conn->query($iSql)  ;        
          if(!$rsDir->EOF){

            $update="update radimail set id_direcciones=".$rsDir->fields["ID"]." WHERE id = ".$rs->fields["ID"];
            $this->mailsAuto++;
           // echo "$mailDesde -> Posee coincidencia en:" . $rsDir->fields["SGD_DIR_NOMBRE"]. "<BR>".$update; 
          
          }else{
            $update="update radimail set id_direcciones='-1' WHERE ID = ".$rs->fields["ID"];
            $this->mailsNoAuto++;
          }
          $this->db->query($update);
       }
       
       $rs->MoveNext();
     }
    
  }
  
}


?>