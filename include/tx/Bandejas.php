<?php
/**
 * @author Jairo Losada   <jlosada@gmail.com>
 * @author fundacion Correlibre.org  02/2016
 * @license  GNU AFFERO GENERAL PUBLIC LICENSE
 * @copyright

OrfeoGpl Models are the data definition of OrfeoGpl Information System
Copyright (C) 2013 Infometrika Ltda.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU Affero General Public License as published by
the Free Software Foundation, either version 3 of the License, or
any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU Affero General Public License for more details.

You should have received a copy of the GNU Affero General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */


class Bandejas
{
  /** Aggregations: */

  /** Compositions: */

   /*** Attributes: ***/
	 /**
   * Clase que maneja los Historicos de los documentos
   *
   * @param int     Dependencia Dependencia de Territorial que Anula
   * @param number  usuaDoc    Documento de Usuario
   * @param number  depeCodi   Dependencia de Usuario Buscado
   * @db 	Objeto  conexion
   * @access public
   */
 var  $db;
 var  $codUsuario;
 var  $depeCodi;
 

 function __construct($db)
 {
    /**
  * Constructor de la clase Historico
  * @db variable en la cual se recibe el cursor sobre el cual se esta trabajando.
  *
  */
  $this->db=$db;
 }
 function Bandejas($db)
 {
    /**
  * Constructor de la clase Historico
	* @db variable en la cual se recibe el cursor sobre el cual se esta trabajando.
	*
	*/
	$this->db=$db;
 }
 /**
  * Metodo que trae los datos principales de un usuario a partir del codigo y la dependencia
  *
  * @param number $codUsuario
  * @param number $depeCodi
  *
  */
// Clase qeu trae los valores de las carpetas Generales del sistema
// 
function getCarpetasGenerales(){

		
	$iSql = "select c.carp_codi, c.carp_desc carp_desc, NRADS, r.CONTADOR_NOLEIDOS
    from  (SELECT CARP_CODI, COUNT(RADI_NUME_RADI) NRADS, count(CASE  WHEN (radi_leido =0) THEN 1 ELSE NULL END) CONTADOR_NOLEIDOS
            FROM radicado
             where (radi_usua_actu=".$this->codUsuario." and radi_depe_actu=".$this->depeCodi.")
              and carp_per=0
            group by CARP_CODI
     ) r right outer join carpeta c on (c.carp_codi = r.carp_codi)
     
     order by c.carp_codi";			
	//$this->db->conn->debug = true;			
	$nRads=0;
	$nRadsNoLeidos=0;
	$rs  = $this->db->conn->query($iSql);
	$auxdevueltos = 0;
	while(!$rs->EOF){
		$nRads=0;
		$nRadsNoLeidos=0;
		$numdata    = trim($rs->fields["CARP_CODI"]); 
		//$rsCarpDesc = $db->query($sqlCarpDep);
		$desccarpt  = $rs->fields["CARP_DESC"];
		$nRads      = $rs->fields["NRADS"];
		$nRadsNoLeidos      = $rs->fields["CONTADOR_NOLEIDOS"];
		if($nRadsNoLeidos>=1) $nRadsNoLeidos = " $nRadsNoLeidos /"; else $nRadsNoLeidos = " $nRadsNoLeidos /";
		if($numdata==0) $numdata = 9998;
		$data       = (empty($descripcionCarpeta))? trim($desccarpt) : $descripcionCarpeta;
		if($desccarpt=='Devueltos'){$auxdevueltos = 1;}
			$carpetaData[$numdata] = "$desccarpt ($nRadsNoLeidos $nRads)";
			$rs->MoveNext();
		}
	
	return $carpetaData;

}
function getCarpetasPersonales(){

  $iSql = "select c.CODI_CARP carp_codi, UPPER(c.NOMB_carp) carp_desc, NRADS, r.CONTADOR_NOLEIDOS
    from  (SELECT CARP_CODI, COUNT(RADI_NUME_RADI) NRADS, count(CASE  WHEN (radi_leido =0) THEN 1 ELSE NULL END) CONTADOR_NOLEIDOS
            FROM radicado
             where (radi_usua_actu=".$this->codUsuario." and radi_depe_actu=".$this->depeCodi.")
              and carp_per=1
            group by CARP_CODI
     ) r right outer join carpeta_per c on (c.CODI_carp = r.carp_codi)
     WHERE
      c.usua_codi=".$this->codUsuario."   and c.depe_codi=".$this->depeCodi."
     order by c.CODI_CARP";     
  //$this->db->conn->debug = true;      
  $nRads=0;
  $nRadsNoLeidos=0;
  $rs  = $this->db->conn->query($iSql);
  $auxdevueltos = 0;
  while(!$rs->EOF){
    $nRads=0;
    $nRadsNoLeidos=0;
    $numdata    = trim($rs->fields["CARP_CODI"]); 
    //$rsCarpDesc = $db->query($sqlCarpDep);
    $desccarpt  = $rs->fields["CARP_DESC"];
    $nRads      = $rs->fields["NRADS"];
    $nRadsNoLeidos      = $rs->fields["CONTADOR_NOLEIDOS"];
    if($nRadsNoLeidos>=1) $nRadsNoLeidos = " $nRadsNoLeidos /"; else $nRadsNoLeidos = " $nRadsNoLeidos /";
    if($numdata==0) $numdata = 9998;
    $data       = (empty($descripcionCarpeta))? trim($desccarpt) : $descripcionCarpeta;
    if($desccarpt=='Devueltos'){$auxdevueltos = 1;}
      $carpetaData[$numdata] = "$desccarpt ($nRadsNoLeidos $nRads)";
      $rs->MoveNext();
    }
  
  return $carpetaData;

}
    function getContadorInformados($cod, $dependencia){
        $isql   =" SELECT COUNT(1) AS CONTADOR
               FROM INFORMADOS
             WHERE DEPE_CODI=$dependencia
              and usua_codi=$cod
              and info_conjunto=0";
        
        $rs1     = $this->db->conn->query($isql);
        $numerot = ($rs1)? $rs1->fields["CONTADOR"] : 0;
        return $numerot;
    }
    function getContadorAgendados($usua_doc, $dependencia,$vencido){
	    //$sqlFechaHoy=$db->conn->DBTimeStamp(time());
	    if($vencido)
		    $operacion=' < ';
	    else
		    $operacion=' >= ';
        $isql   =" SELECT COUNT(1)  AS CONTADOR
               FROM (SELECT DISTINCT(RADI_NUME_RADI) FROM SGD_AGEN_AGENDADOS 
             WHERE DEPE_CODI='$dependencia'
              and usua_doc='$usua_doc'
	      and sgd_agen_activo=1
		and (SGD_AGEN_FECHPLAZO $operacion ".$this->db->conn->sysTimeStamp.")) AS AG";

        $rs1     = $this->db->conn->query($isql);
        $numerot = ($rs1)? $rs1->fields["CONTADOR"] : 0;
        return $numerot;
    }
    
   function getContadorFirmaMecanica($codusuario, $dependencia,$usua_doc){    
      //$this->db->conn->debug = true;
      $dt_Antier= date('Ymd', strtotime('-4 day')) ;
      $diasPlazo = "AND TO_CHAR(r.radi_fech_radi, 'yyyymmdd') >= '$dt_Antier' ";
      $diasPlazo = " ";
      //$sqlFecha = $this->$db->conn->SQLDate("Y-m-d H:i A","fr.SGD_FIRRAD_FECHSOLIC");
      $isql= 'SELECT count(*) as CONTADOR FROM
          (
				 select  
				 cast(r.RADI_NUME_RADI as char(20)) as "IDT_Numero Radicado",
				 r.ra_asun as "Asunto",
				 uf.USUA_NOMB as "Firmante",
				  us.USUA_NOMB as "Solicitado Por"
		         from usuario uf, usuario us,SGD_FIRRAD_FIRMARADS fr, radicado r
		         where  fr.radi_nume_radi not in (select radi_nume_radi from sgd_anu_anulados)
		         and trim(fr.USUA_DOC) = trim(uf.USUA_DOC) and
		         trim(fr.SGD_FIRRAD_DOCSOLIC) = trim(us.USUA_DOC) and
		         r.RADI_NUME_RADI = fr.RADI_NUME_RADI  
		         and trim(fr.USUA_DOC) = ' . "'$usua_doc'" . '
            and SGD_FIRRAD_FIRMA is null ' . $diasPlazo . ') c';
       $rs1     = $this->db->conn->query($isql);
       $numerot = ($rs1)? $rs1->fields["CONTADOR"] : 0;
       return $numerot;
    }

    function getContadorBorradores($codusuario, $dependencia,$usua_doc){
//$this->db->conn->debug = true;
    $isql = "SELECT count(*) as CONTADOR FROM
        (
        SELECT substr(b.BORR_PATH_BORR,16,18) as NUMDOCU 
        FROM sgd_borr_borrador b, usuario u
        WHERE b.borr_depe_crea = u.depe_codi AND borr_usua_crea=u.usua_codi 
            AND borr_usua_crea=" . $codusuario . " AND borr_depe_crea=" . $dependencia . "
            AND borr_borrado = 0
        UNION
        SELECT substr(b.BORR_PATH_BORR,16,18) as NUMDOCU
        FROM sgd_borr_borrador b, usuario u, sgd_firm_firmantes f, usuario uf
        WHERE f.usua_doc = uf.usua_doc AND f.anex_codigo = cast(b.BORR_NUME_BORR as char(15)) AND f.usua_doc = '" . $usua_doc . "' 
        AND b.borr_depe_crea = u.depe_codi AND borr_usua_crea=u.usua_codi AND b.borr_borrado = 0
        ) c"; 
        $rs1     = $this->db->conn->query($isql);
        $numerot = ($rs1)? $rs1->fields["CONTADOR"] : 0;
        return $numerot;
    }
    function getContadorTrabajoGrupo($cod, $dependencia){
	 $isql   =" SELECT COUNT(1) AS CONTADOR
	            FROM INFORMADOS
	            WHERE DEPE_CODI=$dependencia
	            and usua_codi=$cod
	            and info_conjunto >= 1";
        $rs1     = $this->db->conn->query($isql);
        $numerot = ($rs1)? $rs1->fields["CONTADOR"] : 0;
        return $numerot;
    }

}
?>
