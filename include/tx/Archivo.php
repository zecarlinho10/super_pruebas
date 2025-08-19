<?php
class Archivo
{
    /*** Attributes: ***/
    /**
    * Clase que maneja los Archivos Fisicos 
    *
    */

    var $db;
    var $rutaRaiz=".";

    /**
    *  VARIABLES DEL USUARIO ACTUAL
    */
    var $dependencia;
    var $dependenciaRadicacion;
    var $usuaDoc;
    var $usuaLogin;
    var $usuaCodi;
    var $codiNivel=1;
    var $noDigitosRad;
    var $noDigitosDep=3;
    var $metaDatos;  //variable que almacena datos adicionales del radicado en formato Json.


    /** 
    *  VARIABLES DE TABLA ARCHIVO
    */

    var $codigo;
    var $nom_archivo;
    var $id_padre;
    var $id_tipo_arch;
    var $depe_codi;
    var $capacidad;
    var $ref_uno;
    var $ref_dos;
    var $usua_codi;
    var $nivel;
    var $json_capacidad;


    function __construct($db){
        $this->Archivo($db);
        if($_SESSION["dependencia"]) {
            $this->dependenciaRadicacion = $_SESSION["dependencia"];
        }

    }

    function Archivo($db){
        /**
         * Constructor de la clase Historico
         * @db variable en la cual se recibe el cursor sobre el cual se esta trabajando.
         *
         */
        global $HTTP_SERVER_VARS,$PHP_SELF,$HTTP_SESSION_VARS,$HTTP_GET_VARS,$krd;
        //global $HTTP_GET_VARS;
        $this->db=$db;
        $this->rutaRaiz=$db->rutaRaiz;
        $this->dependencia= $_SESSION['dependencia'];
        $this->usuaDoc    = $_SESSION['usua_doc'];
        $this->usuaDoc    =$_SESSION['nivelus'];
        $this->usuaLogin  = $krd;
        $this->usuaCodi   = $_SESSION['codusuario'];
       
    }

    /** FUNCION GET UBICACION CARPETA
    * Devuelve la ubicacion de la carpeta.
    * @param $carpeta int Contiene el id de la carpeta
    * @return Ubicacion 
    */

    function getUbicacionCarpeta($carpeta){


        $iSql = "";
        $rs = $this->db->query($iSql);

        //        return $ubicacion;
    }

    function getPrueba($string){
        $prueba = "funcion de prueba: ".$string;

        return $prueba;
    }

    function getCustodio($idArchivo){
        $iSql = "SELECT u.usua_nomb, d.depe_nomb 
        FROM usuario u
        INNER JOIN sgd_arch_archivo saa on saa.depe_codi=u.depe_codi AND saa.usua_codi = u.usua_codi 
        INNER JOIN dependencia d on d.depe_codi = saa.depe_codi
        inner join sgd_arch_caja sac on saa.id =sac.id_archivo 
        WHERE sac.id = $idArchivo";
        $rs = $this->db->conn->GetArray($iSql); 
        if ($rs && !$rs->EOF) return $rs; 
    }

    function getSecuenciaArchivo(){
        $iSql = "SELECT last_value 
                FROM sgd_arch_archivo_id_seq";

        $rs = $this->db->query($iSql);
        if ($rs && !$rs->EOF) {
            $secuencia =  $rs->fields["LAST_VALUE"];
            return $secuencia;
        }
    }

    function getListaArchivo($codigo){
        // var_dump($codigo);
        $iSql = "WITH RECURSIVE archivo_heredado AS (
                    SELECT
                        id_padre, id, nivel, nom_archivo,
                        id_tipo_arch, usua_codi, depe_codi, capacidad,
                        ref_uno, ref_dos, json_capacidad 
                    FROM
                        sgd_arch_archivo
                    WHERE
                        id=$codigo -- AND id_tipo_arch=0 
                    UNION
                        SELECT
                            a.id_padre, a.id, a.nivel, 
                            a.nom_archivo, a.id_tipo_arch, a.usua_codi,
                            a.depe_codi, a.capacidad, a.ref_uno,
                            a.ref_dos, a.json_capacidad 
                        FROM
                            sgd_arch_archivo a 
                        INNER JOIN archivo_heredado h ON h.id = a.id_padre
                ) SELECT *
                FROM
                    archivo_heredado;";
        // var_dump($iSql);
        $rs = $this->db->query($iSql);
        
        if ($rs && !$rs->EOF) {
            // var_dump("Llenado desde BD");
            $i=0;
            $iSql2 = "SELECT u.usua_nomb, d.depe_nomb
                      FROM   usuario u, dependencia d 
                      WHERE  u.usua_codi = ".$rs->fields['USUA_CODI']." AND
                             u.depe_codi = ".$rs->fields['DEPE_CODI']." AND 
                             u.depe_codi = d.depe_codi";
            // var_dump($iSql);
            $rs2 = $this->db->query($iSql2);

            $usua_nomb =       utf8_encode($rs2->fields["USUA_NOMB"]);
            $depe_nomb =       utf8_encode($rs2->fields["DEPE_NOMB"]);
            do {
                $id_padre =        $rs->fields["ID_PADRE"];
                $codigo =          $rs->fields["ID"];
                $nivel =           $rs->fields["NIVEL"];
                $nom_archivo =     utf8_encode($rs->fields["NOM_ARCHIVO"]);
                $id_tipo_arch =        $rs->fields["ID_TIPO_ARCH"];
                $usua_codi =       $rs->fields["USUA_CODI"];
                $depe_codi =       $rs->fields["DEPE_CODI"];
                $capacidad =       $rs->fields["CAPACIDAD"];
                $ref_uno =         utf8_encode($rs->fields["REF_UNO"]);
                $ref_dos =         utf8_encode($rs->fields["REF_DOS"]);
                $json_capacidad =  $rs->fields["JSON_CAPACIDAD"];

                $archivoGen[$i]["ID_PADRE"] =      $id_padre;
                $archivoGen[$i]["ID"]=          $codigo;
                $archivoGen[$i]["NIVEL"]=           $nivel;
                $archivoGen[$i]["NOM_ARCHIVO"]=     utf8_decode($nom_archivo);
                $archivoGen[$i]["ID_TIPO_ARCH"]=        $id_tipo_arch;
                $archivoGen[$i]["USUA_CODI"]=       $usua_codi;
                $archivoGen[$i]["DEPE_CODI"]=       $depe_codi;
                $archivoGen[$i]["CAPACIDAD"]=       $capacidad;
                $archivoGen[$i]["REF_UNO"]=         utf8_decode($ref_uno);
                $archivoGen[$i]["REF_DOS"]=         utf8_decode($ref_dos);
                $archivoGen[$i]["JSON_CAPACIDAD"]=  json_encode($json_capacidad);
                $archivoGen[$i]["RUTA"]=            implode(' / ',$this->get_rute_hoja($codigo));
                $archivoGen[$i]["USUA_NOMB"]=       utf8_decode($usua_nomb);
                $archivoGen[$i]["DEPE_NOMB"]=       utf8_decode($depe_nomb);
            
                $i++;
                $rs->MoveNext();
            }while(!$rs->EOF);
        }
        return $archivoGen;
    }

    function getArchivosGenerales(){
        $iSql = "SELECT a.id_padre, a.id, a.nivel, a.nom_archivo,
                        a.id_tipo_arch, a.capacidad, a.ref_uno, a.ref_dos, 
                        a.json_capacidad, a.usua_codi, a.depe_codi, 
                        u.usua_nomb, d.depe_nomb 
                    FROM sgd_arch_archivo a
                    INNER JOIN usuario u 
                        ON a.usua_codi = u.usua_codi 
                    INNER JOIN dependencia d 
                        ON a.depe_codi = d.depe_codi
                    WHERE
                        a.id_tipo_arch=0 and 
                        u.depe_codi = d.depe_codi and 
                        d.depe_codi = a.depe_codi ";
        
        $rs = $this->db->query($iSql);
        if ($rs && !$rs->EOF) {
            // var_dump("Llenado desde BD");
            $i=0;
                do {
                    $id_padre =        $rs->fields["ID_PADRE"];
                    $codigo =          $rs->fields["ID"];
                    $nivel =           $rs->fields["NIVEL"];
                    $nom_archivo =     utf8_encode($rs->fields["NOM_ARCHIVO"]);
                    $id_tipo_arch =        $rs->fields["ID_TIPO_ARCH"];
                    $usua_codi =       $rs->fields["USUA_CODI"];
                    $depe_codi =       $rs->fields["DEPE_CODI"];
                    $capacidad =       $rs->fields["CAPACIDAD"];
                    $ref_uno =         utf8_encode($rs->fields["REF_UNO"]);
                    $ref_dos =         utf8_encode($rs->fields["REF_DOS"]);
                    $json_capacidad =  $rs->fields["JSON_CAPACIDAD"];
                    $usua_nomb =       utf8_encode($rs->fields["USUA_NOMB"]);
                    $depe_nomb =       utf8_encode($rs->fields["DEPE_NOMB"]);

                    
                    $archivoGen[$i]["ID_PADRE"] =      $id_padre;
                    $archivoGen[$i]["ID"]=          $codigo;
                    $archivoGen[$i]["NIVEL"]=           $nivel;
                    $archivoGen[$i]["NOM_ARCHIVO"]=     utf8_decode($nom_archivo);
                    $archivoGen[$i]["ID_TIPO_ARCH"]=        $id_tipo_arch;
                    $archivoGen[$i]["USUA_CODI"]=       $usua_codi;
                    $archivoGen[$i]["DEPE_CODI"]=       $depe_codi;
                    $archivoGen[$i]["CAPACIDAD"]=       $capacidad;
                    $archivoGen[$i]["REF_UNO"]=         utf8_decode($ref_uno);
                    $archivoGen[$i]["REF_DOS"]=         utf8_decode($ref_dos);
                    $archivoGen[$i]["JSON_CAPACIDAD"]=  json_encode($json_capacidad);
                    $archivoGen[$i]["RUTA"]=            implode(' / ',$this->get_rute_hoja($codigo));
                    $archivoGen[$i]["USUA_NOMB"]=       utf8_decode($usua_nomb);
                    $archivoGen[$i]["DEPE_NOMB"]=       utf8_decode($depe_nomb);

                    $i++;
                    $rs->MoveNext();
                }while(!$rs->EOF);
        }
        return $archivoGen;
    }

    function getDatosArchivo($arrayCodigo){

        if(is_array($arrayCodigo)){
            $arrayCodigoStr = implode(", ", $arrayCodigo);
            // var_dump($arrayCodigoStr);
            $iSql = "SELECT *
                    FROM
                        sgd_arch_archivo
                    WHERE
                        id in ($arrayCodigoStr)";
        }else{
            $iSql = "SELECT *
                    FROM
                        sgd_arch_archivo
                    WHERE
                        id=$arrayCodigo";
        }
        
        $rs = $this->db->query($iSql);
        if ($rs && !$rs->EOF) {
            // var_dump("Llenado desde BD");
            $i=0;
                do {
                    $id_padre =        $rs->fields["ID_PADRE"];
                    $codigo =          $rs->fields["ID"];
                    $nivel =           $rs->fields["NIVEL"];
                    $nom_archivo =     utf8_encode($rs->fields["NOM_ARCHIVO"]);
                    $id_tipo_arch =        $rs->fields["ID_TIPO_ARCH"];
                    $usua_codi =       $rs->fields["USUA_CODI"];
                    $depe_codi =       $rs->fields["DEPE_CODI"];
                    $capacidad =       $rs->fields["CAPACIDAD"];
                    $ref_uno =         utf8_encode($rs->fields["REF_UNO"]);
                    $ref_dos =         utf8_encode($rs->fields["REF_DOS"]);
                    $json_capacidad =  $rs->fields["JSON_CAPACIDAD"];
                    $usua_nomb =       utf8_encode($rs->fields["USUA_NOMB"]);
                    $depe_nomb =       utf8_encode($rs->fields["DEPE_NOMB"]);
                    $longitud =       $rs->fields["LONGITUD"];
                    
                    $archivoGen[$i]["ID_PADRE"] =      $id_padre;
                    $archivoGen[$i]["ID"]=          $codigo;
                    $archivoGen[$i]["NIVEL"]=           $nivel;
                    $archivoGen[$i]["NOM_ARCHIVO"]=     utf8_decode($nom_archivo);
                    $archivoGen[$i]["ID_TIPO_ARCH"]=        $id_tipo_arch;
                    $archivoGen[$i]["USUA_CODI"]=       $usua_codi;
                    $archivoGen[$i]["DEPE_CODI"]=       $depe_codi;
                    $archivoGen[$i]["CAPACIDAD"]=       $capacidad;
                    $archivoGen[$i]["REF_UNO"]=         utf8_decode($ref_uno);
                    $archivoGen[$i]["REF_DOS"]=         utf8_decode($ref_dos);
                    $archivoGen[$i]["JSON_CAPACIDAD"]=  json_encode($json_capacidad);
                    $archivoGen[$i]["RUTA"]=            implode(' / ',$this->get_rute_hoja($codigo));
                    $archivoGen[$i]["USUA_NOMB"]=       utf8_decode($usua_nomb);
                    $archivoGen[$i]["DEPE_NOMB"]=       utf8_decode($depe_nomb);
                    $archivoGen[$i]["LONGITUD"]=       $longitud;

                    $i++;
                    $rs->MoveNext();
                }while(!$rs->EOF);
        }
        return $archivoGen;
    }

    function getTiposArchivo(){
        $iSql = "SELECT * FROM tipo_archivo";
        $rs = $this->db->query($iSql);
        if ($rs && !$rs->EOF) {
            // var_dump("Llenado desde BD");
            $i=0;
                do {
                $codigo =  $rs->fields["ID_PADRE"];
                $tipo =    utf8_encode($rs->fields["NOM_ARCHIVO"]);
                                
                $tipoArchivo[$i]["ID"] =      $codigo;
                $tipoArchivo[$i]["TIPO"]=         $tipo;
                
                $i++;
                $rs->MoveNext();
                }while(!$rs->EOF);
                 
        }
        return $tipoArchivo;
    }

    function crearArchivo($nom_archivo, $tipo_archivo, $ult_nivel, $usua_codi, $depe_codi, $cantidades, $longitudes){
        // $id_tipo_arch =$this->getTiposArchivo($id_tipo_arch);
        
        $iSql = "INSERT INTO sgd_arch_archivo(nom_archivo, id_tipo_arch, usua_codi, depe_codi) VALUES ('".$nom_archivo."',0,$usua_codi,$depe_codi)"; //Insercion archivo padre
        // var_dump($iSql);
        $this->db->query($iSql);
        $idPadre = $this->getSecuenciaArchivo();   // Para asociacion como codPadre
        $idArchGeneral = $idPadre;
        $numPadres = 1; //
        $sqlHijos = "INSERT INTO sgd_arch_archivo(id_padre, nivel, nom_archivo, id_tipo_arch, usua_codi, depe_codi, longitud) VALUES";
        $consecutivo = 1;
        for ($nivel=1; $nivel <= $ult_nivel; $nivel++) { // Barrido nivel
            for ($padre=1; $padre <= $numPadres; $padre++) { // Barrido sobre nodos padre
                for ($hijo=1; $hijo <= $cantidades[$nivel-1] ; $hijo++) { // Barrido de nodos hijos
                    // $consecutivo = $hijo*$padre;
                    if($hijo == 1 && $nivel ==1) $sqlHijos .= "($idPadre,$nivel,'".$tipo_archivo[$nivel-1][1]." ".$consecutivo."',".$tipo_archivo[$nivel-1][0].",$usua_codi,$depe_codi,".$longitudes[$nivel-1].")";
                    else                        $sqlHijos .= ",($idPadre,$nivel,'".$tipo_archivo[$nivel-1][1]." ".$consecutivo."',".$tipo_archivo[$nivel-1][0].",$usua_codi,$depe_codi,".$longitudes[$nivel-1].")";      
                    $consecutivo++;
                }
                $idPadre++;
            }
            $consecutivo= 1;
            $numPadres = $cantidades[$nivel-1]*$numPadres; // Redefine por cada nivel el numero de nodos padre
        }
        // var_dump($sqlHijos);
        $this->db->query($sqlHijos);
        return $idArchGeneral;
    }

    function borrarArchivo($id_archivo){
        $iSql = "SELECT id, nom_archivo FROM sgd_arch_archivo WHERE id = $id_archivo";
        $rs1 = $this->db->query($iSql);
        
        if ($rs1 && !$rs1->EOF) {
            // var_dump("Hola mundo");
            $iSql = "SELECT id_padre nom_archivo FROM sgd_arch_archivo WHERE id_padre = $id_archivo";
            $rs2 = $this->db->query($iSql);
            if ($rs2 && !$rs2->EOF) {
                $mensaje = "ERROR - El archivo esta asociado a otro. Pruebe asociando el archivo hijo a otro archivo padre desde la opción \"Modificar\".";
            }else{
                // var_dump("Se puede borrar");
                $iSql = "DELETE FROM sgd_arch_archivo WHERE id=$id_archivo;"; //Insercion archivo padre
                $rsD = $this->db->query($iSql);
                if($rsD == false) $mensaje = "ERROR - El archivo tiene elementos asociados. Pruebe eliminando la asociacion desde el \"Administrador de cajas\". ";
                else $mensaje = "El archivo fue eliminado exitosamente.";
            }
            $respBorrado["NOM_ARCHIVO"] =   utf8_encode($rs1->fields["NOM_ARCHIVO"]);
        }else{
            $mensaje = "ERROR - No existe el archivo con el ID introducido.";
        }
        $respBorrado["ID"] =            $id_archivo;
        $respBorrado["MENSAJE"] =           $mensaje;
        
        return $respBorrado;
    }

    function modificarArchivo($codigo,$newCodPadre,$newNombre,$newRef1,$newRef2,$newLongitud,$tipoArchivo){
        
        if($tipoArchivo == "1"){ // Si se modifica un edificio
            $iSql = "UPDATE sgd_arch_archivo
                     SET nom_archivo='$newNombre', ref_uno='$newRef1', ref_dos='$newRef2', id_padre=$newCodPadre
                     WHERE id=$codigo;";
        }else if($tipoArchivo == "5" || $tipoArchivo == "9"){
            $iSql = "UPDATE sgd_arch_archivo
                     SET nom_archivo='$newNombre', id_padre=$newCodPadre, longitud=$newLongitud
                     WHERE id=$codigo;";
        }else if($tipoArchivo == "0"){
            $iSql = "UPDATE sgd_arch_archivo
                     SET nom_archivo='$newNombre'
                     WHERE id=$codigo;";
        }else{
            $iSql = "UPDATE sgd_arch_archivo
                     SET nom_archivo='$newNombre', id_padre=$newCodPadre
                     WHERE id=$codigo;";
        }
        // var_dump($iSql);
        $rs1 = $this->db->query($iSql);
        return $rs1;
    }

    //FUNCION PARA ASOCIAR UNA CAJA A UN NODO DEL ARCHIVO POR DEFECTO EL LO COLOCA EN UN TIPO 5 ENTREPAÑO

    function get_asoc_box($id_archivo ){
        // lista todos los nodos de tipo entrepaño que pertenecen a ese archivo
        $allNodos=[];
        $query_recursive="WITH RECURSIVE hojas AS ( 
                SELECT nom_archivo, id_padre, id, id_tipo_arch, capacidad 
                from sgd_arch_archivo  
                WHERE
                id=$id_archivo            
                UNION              
                SELECT a.nom_archivo, a.id_padre, a.id, a.id_tipo_arch, a.capacidad from sgd_arch_archivo a                 
                INNER JOIN hojas h ON h.id = a.id_padre                       
                )SELECT
                id
                FROM
                hojas where id_tipo_arch=5 order by id ASC";        
                
        $all_entrepaños=$this->db->conn->GetArray($query_recursive);                        
        foreach ($all_entrepaños as $key => $value) {            
            array_push($allNodos, $value["ID"]);
        }
        return $allNodos;
    }

    function proporcionCaja($id_archivo, $id_tipocaja, $accion ){
        if($accion=="crear"){
            $id_nodo=$this->get_asoc_box($id_archivo);         
            foreach($id_nodo as $nodo){
                $propocion=$this->get_proporcion_nodo($nodo, $id_tipocaja );    
                $sql_capacidad="SELECT capacidad from sgd_arch_archivo where id=$nodo";
                $cantidad_query=$this->db->conn->GetArray($sql_capacidad);
                $capacidad=$cantidad_query[0]["CAPACIDAD"];
                $nueva_capacidad=$propocion+$capacidad;
                
                return $arreglopropocion=array("id"=>$nodo, "nueva_capacidad"=>$nueva_capacidad);
                
            }   
        }elseif($accion=="mover"){
            $propocion=$this->get_proporcion_nodo($id_archivo, $id_tipocaja );    
            $sql_capacidad="SELECT capacidad from sgd_arch_archivo where id=$id_archivo";
            $cantidad_query=$this->db->conn->GetArray($sql_capacidad);
            $capacidad=$cantidad_query[0]["CAPACIDAD"];
            $nueva_capacidad=$propocion+$capacidad;
            if($nueva_capacidad>100){
                return "no";
            }else{
                return array("estado"=>"ok", "nuevacapacidad"=>$nueva_capacidad);
            }
        }
    }

    


    function get_rute_hoja($id_nodo){        
        // ME DEVUELVE TODOS LOS NODOS PADRE DE UN NODO HASTA EL NODO PADRE GENERAL
        $query="WITH RECURSIVE hojas AS (	
            SELECT nom_archivo,id_padre, id, id_tipo_arch 
            from sgd_arch_archivo  	
            where id=$id_nodo
            UNION all         
            select a.nom_archivo,a.id_padre, a.id, a.id_tipo_arch
            from sgd_arch_archivo a 
            inner join hojas h on  a.id =h.id_padre
            
        )SELECT
            nom_archivo as nivel
        FROM
            hojas";

        $rute_caja=$this->db->conn->GetArray($query);
        $arrayRute=[];
        foreach($rute_caja as $value){
            // array_push($arrayRute, $value["NIVEL"]);

            
            array_unshift($arrayRute, $value["NIVEL"]);
        }        
        return ($arrayRute);
    }


    function get_proporcion_nodo($id_nodo, $id_caja){        
        // traemos la longitud  del tipo de caja
        $query_long_caja="SELECT proporcion FROM sgd_arch_tipocaja WHERE id=$id_caja";
        $long_caja=$this->db->conn->GetArray($query_long_caja);

        // traemos la longitud del nodo 
        $query_long="SELECT longitud from sgd_arch_archivo a where id=$id_nodo";
        $longitud_nodos=$this->db->conn->GetArray($query_long);
        $porcentaje=100;            // x%                100%              
        $proporcion_caja=(float)$long_caja[0]["PROPORCION"]*$porcentaje/(float)$longitud_nodos[0]["LONGITUD"];
        return $proporcion_caja;
    }




    function update_capacidad_nodo($id_nodo, $nuevaCapacidad){

        $query_mincapa="UPDATE  sgd_arch_archivo SET capacidad=$nuevaCapacidad WHERE id=$id_nodo";
        $res=$this->db->conn->query($query_mincapa);        
        return  $query_mincapa;
        
    }
    
    //muestra todos los nodos por tipo de un archivo 
    function get_nodosForType($id_tipo, $id_archivo){ 
        $allNodosArray=[];
        $query="WITH RECURSIVE hojas AS ( 
            SELECT nom_archivo,id_padre, id, id_tipo_arch, capacidad 
            from sgd_arch_archivo  
            WHERE
            id=$id_archivo            
            UNION              
            SELECT a.nom_archivo, a.id_padre, a.id, a.id_tipo_arch, a.capacidad from sgd_arch_archivo a                 
            INNER JOIN hojas h ON h.id = a.id_padre                       
            )SELECT
            *
            FROM
            hojas where id_tipo_arch=$id_tipo"; 
            $all_nodos=$this->db->conn->GetArray($query);
            foreach ($all_nodos as $key => $value) {
                array_push($allNodosArray, $value["ID"]);
            }
        return $allNodosArray;  
    }

    function update_porcentajeNodos($id_nodo_archi){
        $arrayQueryUpdate=[];
        $arrayTipos= array(4,3,2,1);
        for($i=0; $i<count($arrayTipos); ++$i){
            $tipo=$arrayTipos[$i];            
            //digame cuantos del tipo 4 luego 3 luego 2 luego 1 tiene a la fecha 
            
            $query="WITH RECURSIVE archivo_heredado AS (
                SELECT
                    id_padre, id, nivel, nom_archivo,
                    id_tipo_arch, usua_codi, depe_codi, capacidad,
                    ref_uno, ref_dos, json_capacidad 
                FROM
                sgd_arch_archivo
                WHERE
                    id=$id_nodo_archi  
                UNION
                    SELECT
                        a.id_padre, a.id, a.nivel, 
                        a.nom_archivo, a.id_tipo_arch, a.usua_codi,
                        a.depe_codi, a.capacidad, a.ref_uno,
                        a.ref_dos, a.json_capacidad 
                    FROM
                    sgd_arch_archivo a 
                    INNER JOIN archivo_heredado h ON h.id = a.id_padre
            ) SELECT 
            id            
            FROM
                archivo_heredado where id_tipo_arch=$tipo order by id desc";
                
            $res=$this->db->conn->GetArray($query);            
            $nextTipo=$tipo+1;            
            for($e=0; $e<count($res); ++$e){
                
                $tipo_2=$res[$e]["ID"];            
                    $sql="WITH RECURSIVE hojas AS (
                        SELECT nom_archivo,id_padre, id, id_tipo_arch, capacidad 
                        from sgd_arch_archivo 
                        WHERE id= $tipo_2
                        UNION 
                        SELECT a.nom_archivo, a.id_padre, a.id, a.id_tipo_arch, a.capacidad 
                        from sgd_arch_archivo a 
                        INNER JOIN hojas h ON h.id = a.id_padre )
                        select                        
                        capacidad                        
                        FROM hojas where id_tipo_arch=$nextTipo order by id desc";
                $res_2=$this->db->conn->GetArray($sql);
                $suma=0;
                for($h=0; $h<count($res_2); ++$h){
                    $capacidad=$res_2[$h]["CAPACIDAD"];
                    $suma+=(float)$capacidad;                    
                }
                $suma;
                $numeroHijos=count($res_2);
                (float)$newcapacidad=$suma/$numeroHijos;
                
                if(!is_nan($newcapacidad)&& $newcapacidad!=0){                    
                    // echo $query_update="UPDATE sgd_arch_archivo SET capacidad=$newcapacidad WHERE id=$tipo_2";           
                    $res=$this->db->conn->query($query_update);                    
                    
                }               
            }
            
        }
        
    }
    

    function insert_historico($id_objeto, $id_nodo, $accion, $observacion, $objeto ){
        $dependencia=$this->dependencia;
        $usuaCodi=$this->usuaCodi; 
        $db=$this->db; 
        
        switch ($accion) {
            case 'Movimiento':                
                    $ubicacion=$this->get_rute_hoja($id_nodo);
                    $ubicacionString= implode("/", $ubicacion);
                    $query_historico="INSERT INTO sgd_arch_historico (depe_codi, usua_codi, id_objeto, accion, comentario, fecha, tipo_objeto, ubicacion ) 
                    VALUES ($dependencia, $usuaCodi, $id_objeto, '$accion', '$observacion', NOW(), '$objeto','$ubicacionString' )";  
                    $res = $db->conn->query($query_historico); 
                    return $query_historico;                                
                break;

            case 'Creacion':        
                    $ubicacion=$this->get_rute_hoja($id_nodo);
                    $ubicacionString= implode("/", $ubicacion);
                    $query_historico="INSERT INTO sgd_arch_historico (depe_codi, usua_codi, id_objeto, accion, comentario, fecha, tipo_objeto,  ubicacion) 
                    VALUES ($dependencia, $usuaCodi, $id_objeto, '$accion', '$observacion', NOW(), '$objeto','$ubicacionString' )";  
                    $res = $db->conn->query($query_historico); 
                    return $query_historico;                                
                break;
            
            case 'Editar':
                    $query_historico="INSERT INTO sgd_arch_historico (depe_codi, usua_codi, id_objeto, accion, comentario, fecha, tipo_objeto, ubicacion) 
                    VALUES ($dependencia, $usuaCodi, $id_objeto, '$accion', '$observacion', NOW(),'$objeto','$id_nodo' )";  
                    $res = $db->conn->query($query_historico); 
                    return $query_historico;                                
                
                break;                  
        }

    }

}
?>
