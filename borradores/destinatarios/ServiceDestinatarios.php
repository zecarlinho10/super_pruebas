<?php
/************************************************************************************/
/* Sistema de Gestion Documental		                                             */
/*	                                                                                 */
/* Nombre pagina: ServiceDestinatarios.php                                           */
/*                                                                                   */
/*  Nombre Desarrollador   Correo     Fecha   Modificacion                           */
/*	Stevens Sandoval					  08 Febrero 2020					         */
/*************************************************************************************/


session_start();
$ruta_raiz = "../../";

header("Access-Control-Allow-Origin: *");


require_once("$ruta_raiz/include/db/ConnectionHandler.php");



$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

// $db->conn->debug=true;

$nombusuario = $_SESSION['usua_nomb'];
$usua_nomb = $_SESSION['usua_nomb'];
$depe_nomb = $_SESSION['depe_nomb'];
$dependencia   = $_SESSION["dependencia"];

//SERVICIO PARA ACTUIALIZAR DESTINATARIO PRINCIPAL O COPIA
    if( $_POST["optionDestinatario"] == 'updateDestinatario')
    {
      
      $value          = $_POST["value"];
      $query          = $_POST["query"]; 
      $CodigoBorrador = $_POST["CodigoBorrador"]; 
      $tpradic        = $_POST["tpradic"];

      if($tpradic == 3)
      {

          $isql = "update SGD_DIRB_DRECCIBORR set sgd_tdes_codigo=$value 
          where SGD_DOC_FUN = '$query'
          and SGD_ANEX_CODIGO ='$CodigoBorrador'";
          
          $rsg=$db->query($isql);

          if($rsg) {$code = 200; $message = 'success';}
          else{ $code = 400; $message = 'error'; }
      }
      if($tpradic == 1)
      {
          if($value == 1)
          { 
            //ACTUALIZO TODOS LOS DESTINATARIOS EN 2 (COPIA)
            $isql = "UPDATE SGD_DIRB_DRECCIBORR 
                      SET sgd_tdes_codigo = 2
                      where SGD_ANEX_CODIGO = '$CodigoBorrador'";

            $rsg  =$db->query($isql);

            //ACTUALIZO DESTINATARIO PRINCIPAL 1 (PRINCIPAL)
            if($rsg)
            {
             $isql = "update SGD_DIRB_DRECCIBORR set sgd_tdes_codigo=$value 
              where SGD_CIU_CODIGO = '$query'
              and SGD_ANEX_CODIGO ='$CodigoBorrador'";
              
              $rsw = $db->query($isql);

              if($rsw) { $code = 200; $message = 'success';}
              else{ $code = 400; $message = 'error'; }
            }

          }

          if($value == 2)
          {
              $isql = "update SGD_DIRB_DRECCIBORR set sgd_tdes_codigo=$value 
              where SGD_CIU_CODIGO = '$query'
              and SGD_ANEX_CODIGO ='$CodigoBorrador'";
              
              $rsg =$db->query($isql);

              if($rsg) { $code = 200; $message = 'success';}
              else{ $code = 400; $message = 'error'; }
          }
          
       

      }
      
        $response = array(

          'status' => $code,
          'message' => $tpradic,                      
        );
        header('Content-type: application/json');
        echo json_encode($response);
    
    }


    //SERVICIO BUSQUEDA DE DESTINATARIO
    if( $_POST["optionDestinatario"] == 'getSearch')
    {
        $tpradic        = $_POST["tpradic"];        
        $QueryString    = $_POST["QueryString"]; 
        $QueryNumeric   = $_POST["QueryNumeric"];
        $QueryMail      = $_POST["QueryMail"];

        if(!empty($QueryNumeric) )
        {
          $SqlQuery = "SGD_CIU_CEDULA ilike '%$QueryNumeric%'";  
      
        }
        
        if(!empty($QueryString))
        {

          $SqlQuery = "concat(SGD_CIU_NOMBRE, SGD_CIU_APELL1) ilike '%$QueryString%'";
         
        }
       
        if(!empty($QueryMail))
        {
          $SqlQuery = "SGD_CIU_EMAIL ilike '%$QueryMail%'";
        }


        $isql = "SELECT u.sgd_ciu_nombre as NOMBRE,
                  u.sgd_ciu_apell1 as APELLIDO,     
                  u.sgd_ciu_email as EMAIL,         
                  u.sgd_ciu_cedula as CEDULA,
                  u.sgd_ciu_codigo as CIU_CODIGO,
                  u.sgd_ciu_cargo as CARGO,
                  u.sgd_ciu_telefono as TELEFONO,
                  u.sgd_ciu_direccion as DIRECCION,
                  u.tdid_codi as TDID,
                  u.muni_codi, u.dpto_codi, muni_nomb as MUNI_NOMB, dpto_nomb as DPTO_NOMB
                  FROM sgd_ciu_ciudadano u, municipio m, departamento d
                  WHERE $SqlQuery  
                  AND enable = 'TRUE'                         
                  AND U.MUNI_CODI = M.MUNI_CODI AND U.DPTO_CODI = m.DPTO_CODI AND U.DPTO_CODI = D.DPTO_CODI
                  ORDER BY u.SGD_CIU_NOMBRE ASC
                  LIMIT 50";


        $rsg=$db->query($isql);
       
        if ($rsg) {
    
          $i=0;
          $data = array();
					
          while(!$rsg->EOF){
          
              $objeto = array(

                  'nombre' 	      => $rsg->fields['NOMBRE'],
                  'apellido'      => $rsg->fields["APELLIDO"],        
                  'direccion'     => $rsg->fields["DIRECCION"],
                  'municipio'     => $rsg->fields["MUNI_NOMB"],
                  'departamento'  => $rsg->fields["DPTO_NOMB"],
                  'ciu_codigo'    => $rsg->fields["CIU_CODIGO"],
                  'cedula'        => $rsg->fields["CEDULA"],
                  'email'         => $rsg->fields["EMAIL"],
                  'cargo'         => $rsg->fields["CARGO"],
                  'telefono'      => $rsg->fields["TELEFONO"],
                  'tdid_codi'     => $rsg->fields["TDID"],                

              );

              $data[$i] = $objeto;
							$i++;
							
							$rsg->MoveNext();
          }
         
          $response = array(

            'status' => 200,
            'message' => "success",  
            'data' => $data               
          );
          
        }          
       
        header('Content-type: application/json');
         echo json_encode($response);
       
    
    }


    if( $_POST["optionDestinatario"] == 'saveDestinatario')
    {

      $ciu_codigo        = $_POST["ciu_codigo"];   
      $borrador           = $_POST["borrador"];    

      if( !empty($ciu_codigo) )
      {
        


        $isql = "SELECT *  FROM sgd_ciu_ciudadano WHERE  sgd_ciu_codigo = $ciu_codigo";            
        $rsg=$db->query($isql);                    
        if ($rsg) {
            while(!$rsg->EOF){            
              $nombre 	     = $rsg->fields["SGD_CIU_NOMBRE"];
              $apellido      = $rsg->fields["SGD_CIU_APELL1"];
              $cedula        = $rsg->fields["SGD_CIU_CEDULA"]; 
              $muni_codi     = $rsg->fields["MUNI_CODI"];    
              $dpto_codi     = $rsg->fields["DPTO_CODI"];                
              $id_pais       = $rsg->fields["ID_PAIS"];
              $id_cont       = $rsg->fields["ID_CONT"];
              
              $sgd_ciu_codigo    = $rsg->fields["SGD_CIU_CODIGO"];             
              $direccion     = $rsg->fields["SGD_CIU_DIRECCION"];
              $telefono      = $rsg->fields["SGD_CIU_TELEFONO"];
              $email         = $rsg->fields["SGD_CIU_EMAIL"];

              $cargo         = $rsg->fields["SGD_CIU_CARGO"];
              
              $tdid_codi     = $rsg->fields["TDID_CODI"];                
                $rsg->MoveNext();
            }
          }
          // Destinatario principal
          $wsql = "SELECT COUNT(*) AS INDICADOR FROM SGD_DIRB_DRECCIBORR 
                    WHERE sgd_anex_codigo = '$borrador'
                    AND SGD_TDES_CODIGO = 1 ";

          $rsw  = $db->query($wsql);

          $dest_principal = $rsw->fields["INDICADOR"];
          $dest_principal = intval($dest_principal);
          if($dest_principal < 1 )
          { 
              //1 PARA DESTINATARIO PRINCIPAL
              $sgd_tdes_codigo = 1;
                     
          }
          else {
              //2 PARA COPIAS 
              $sgd_tdes_codigo = 2;
          }

          //Encontrar el id siguiente      
          $nextval= $db->nextId("sec_dir_direccionesborr");
          $sgd_dir_codigo = $nextval;
          $sgd_trd_codigo = 4;
          $grbNombresUs1 = '';

          if ($nextval==-1)  {
            echo "<span class='etextomenu'>No se encontro la secuencia sec_dir_direccionesborr";
          }else{

                $isql = "INSERT INTO SGD_DIRB_DRECCIBORR (
                  SGD_TRD_CODIGO, 
                  SGD_DIR_NOMREMDES, 
                  SGD_DIR_NOMBRE,
                  SGD_DIR_APELLIDO,
                  SGD_DIR_DOC,
                  MUNI_CODI,
                  DPTO_CODI,
                  ID_PAIS,
                  ID_CONT,
                  SGD_DOC_FUN, 
                  SGD_OEM_CODIGO,
                  SGD_CIU_CODIGO, 
                  SGD_ESP_CODI,
                  RADI_NUME_RADI,
                  SGD_SEC_CODIGO,
                  SGD_DIR_DIRECCION,
                  SGD_DIR_TELEFONO,
                  SGD_DIR_MAIL,
                  SGD_DIR_TIPO,
                  SGD_DIR_CODIGO,
                  SGD_ANEX_CODIGO,
                  SGD_TDES_CODIGO
                ) ";
                      
              $isql .= "values (
                $sgd_trd_codigo, 
                '$grbNombresUs1',
                '$nombre',
                '$apellido',
                '$cedula',
                $muni_codi, 
                $dpto_codi,
                $id_pais, 
                $id_cont,
                0,
                0,
                $sgd_ciu_codigo,
                0,
                $borrador, 
                0,
                '$direccion',
                '".trim($telefono)."',
                '$email',
                1, 
                $sgd_dir_codigo, 
                '$borrador',
                $sgd_tdes_codigo
                )";
             
              $rsg = $db->query($isql);                         
             
              if($rsg)
              { 
                $rsql = "SELECT COUNT(*) AS INDICADOR FROM SGD_DIRB_DRECCIBORR 
                WHERE sgd_anex_codigo = '$borrador'";
                
                $rsw  = $db->query($rsql);
                
                $num_destinos = $rsw->fields["INDICADOR"];
                $num_destinos = intval($num_destinos);

                $isql = "UPDATE SGD_BORR_BORRADOR SET BORR_NUM_DESTINOS = $num_destinos
                WHERE BORR_NUME_BORR = $borrador ";

                $rsb  = $db->query($isql);
               
                $response = array(

                    'status' => 200,
                    'message' => "success",  
                    'data' => $validate,           

                );
                              
              }else{

                $response = array(

                  'status' => 400,
                  'message' => "error",
                  'data'    => $isql

                  );

              }

              header('Content-type: application/json');
              echo json_encode($response);
             
        }
      }
    }

    if( $_POST["optionDestinatario"] == 'getDestinatarios')
    {
        $borrador = $_POST["borrador"];

      $isql = "SELECT u.sgd_dir_nombre, u.sgd_dir_apellido, u.sgd_dir_doc,
            u.sgd_dir_mail, 
            u.sgd_dir_telefono,
            u.sgd_dir_direccion,
            u.sgd_ciu_codigo,            
            u.sgd_dir_codigo,
            u.sgd_tdes_codigo,
            u.muni_codi, 
            u.dpto_codi, 
            m.muni_nomb, 
            d.dpto_nomb             
            FROM SGD_DIRB_DRECCIBORR u, municipio m, departamento d
            WHERE SGD_ANEX_CODIGO = '$borrador'                           
            AND u.muni_codi = m.muni_codi
            AND u.dpto_codi = m.dpto_codi
            AND u.dpto_codi = d.dpto_codi
            ORDER BY u.SGD_TDES_CODIGO ASC";
          
            $rsg=$db->query($isql);

          if ($rsg) 
          {

            $i=0;
            $data = array();

            while(!$rsg->EOF){

              $objeto = array(
                  'nombre' 	      => $rsg->fields["SGD_DIR_NOMBRE"],
                  'apellido'      => $rsg->fields["SGD_DIR_APELLIDO"],        
                  'direccion'     => $rsg->fields["SGD_DIR_DIRECCION"],
                  'municipio'     => $rsg->fields["MUNI_NOMB"],
                  'departamento'  => $rsg->fields["DPTO_NOMB"],
                  'ciu_codigo'    => $rsg->fields["SGD_CIU_CODIGO"],
                  'cedula'        => $rsg->fields["SGD_DIR_DOC"],
                  'email'         => $rsg->fields["SGD_DIR_MAIL"],                 
                  'telefono'      => $rsg->fields["SGD_DIR_TELEFONO"],                  
                  'sgd_tdes_codigo' => $rsg->fields["SGD_TDES_CODIGO"],
              );

              $data[$i] = $objeto;
              $i++;
              
              $rsg->MoveNext();
            }
          }
         
          header('Content-type: application/json');
          echo json_encode($data);
    }


    if( $_POST["optionDestinatario"] == 'deleteDestinatario')
    {

        $tpradic   = $_POST["tpradic"];        
        $query     = $_POST["query"];
        $borrador = $_POST["borrador"]; 
       
        if( $tpradic == 3 )
        {
          $SqlQuery = "SGD_DOC_FUN = '$query'";     
        }
        
        if(  $tpradic == 1 )
        {

          $SqlQuery = "SGD_CIU_CODIGO = $query";

        }   

      $isql ="DELETE FROM SGD_DIRB_DRECCIBORR 
              WHERE SGD_ANEX_CODIGO = '$borrador'                           
              AND $SqlQuery";

      
      $rsg=$db->query($isql);
      
        if($rsg)
        {
            $rsql = "UPDATE SGD_BORR_BORRADOR SET 
                  BORR_NUM_DESTINOS = BORR_NUM_DESTINOS - 1,
                  WHERE BORR_NUME_BORR = $borrador ";
                 
            $rsB  = $db->query($rsql);

            $response = array(
            'status' => 200,
            'message' => "success",                 

              );
        }
        else
        {
          $response = array(

            'status' => 400,
            'message' => "error",
            'data'    => 'data'

            );
        }

      header('Content-type: application/json');
      echo json_encode($response);
    
    }
 
    if( $_POST["optionDestinatario"] == 'getDependencias')
    {   
       
        $isql = "SELECT depe_codi, depe_nomb 
          FROM dependencia d2 
          WHERE depe_codi not in (999)
          ORDER BY depe_codi ASC";
        
        $rsDep = $db->query($isql);

        if ($rsDep) 
        {

          $i=0;
          $data = array();

          while(!$rsDep->EOF){

            $objeto = array(
                'depe_nombre' 	      => $rsDep->fields["DEPE_CODI"].' - '.$rsDep->fields["DEPE_NOMB"],  
                'depe_codi'	      => $rsDep->fields["DEPE_CODI"],
            );

            $data[$i] = $objeto;
            $i++;
            
            $rsDep->MoveNext();
          }
        }
       
        header('Content-type: application/json');
        echo json_encode($data);
    }
    if( $_POST["optionDestinatario"] == 'getUsuariosDependencia')
    {   

      $depe_codi =  $_POST["depe_codi"];
    
        $isql = "SELECT u.USUA_NOMB, u.SGD_ROL_CODIGO, u.USUA_CODI,
                  u.USUA_DOC 
                  FROM USUARIO u
                  WHERE u.DEPE_CODI=$depe_codi  and u.usua_esta='1'
                  ORDER BY u.usua_NOMB DESC";
        
        $rsDep = $db->query($isql);

        if ($rsDep) 
        {

          $i=0;
          $data = array();

          while(!$rsDep->EOF){

            $objeto = array(
                'nombre'        =>  $rsDep->fields["USUA_NOMB"],
                'rol_codigo'    =>  $rsDep->fields["SGD_ROL_CODIGO"],  
                'usua_codi'	    =>  $rsDep->fields["USUA_CODI"],
                'usua_doc'      =>  $rsDep->fields["USUA_DOC"],
            );

            $data[$i] = $objeto;
            $i++;
            
            $rsDep->MoveNext();
          }


          $response = array(

            'status' => 200,
            'message' => "success",
            'data'    => $data

            );
        }
        else{

          $response = array(

            'status' => 400,
            'message' => "error",
            'data'    => 'Error'

            );
        }
        header('Content-type: application/json');
        echo json_encode($response);

    }

    if( $_POST["optionDestinatario"] == 'saveUsuario')
    {

      $usua_doc           = $_POST["usua_doc"];   
      $borrador           = $_POST["borrador"];    

      if( !empty($usua_doc) )
      {
        
        $isql = "SELECT u.USUA_DOC, u.USUA_NOMB, u.ID,  
                  u.USU_TELEFONO1, u.USUA_EMAIL, u.DEPE_CODI, 
                  d.ID_PAIS, d.DPTO_CODI, d.MUNI_CODI,d.ID_CONT, d.DEPE_NOMB   
                 FROM usuario u
                 inner join  dependencia d 
                 on u.DEPE_CODI = d.DEPE_CODI
                 WHERE  USUA_DOC = '$usua_doc'";            

        $rsg=$db->query($isql);   

        if ($rsg) {

            while(!$rsg->EOF){            
              $nombre 	     = $rsg->fields["USUA_NOMB"];             
              $cedula        = $rsg->fields["USUA_DOC"];               
              $depe_codi     = $rsg->fields["DEPE_CODI"]; 
              
              $muni_codi     = $rsg->fields["MUNI_CODI"];
              $dpto_codi     = $rsg->fields["DPTO_CODI"];
              
              $id_pais       = $rsg->fields["ID_PAIS"];
              $id_cont       = $rsg->fields["ID_CONT"];
              $direccion     = $rsg->fields["DEPE_NOMB"];
              
              $telefono      = $rsg->fields["USU_TELEFONO1"];
              $email         = $rsg->fields["USUA_EMAIL"];
              
                $rsg->MoveNext();
            }

                // Destinatario principal
              $wsql = "SELECT COUNT(*) AS INDICADOR FROM SGD_DIRB_DRECCIBORR 
              WHERE sgd_anex_codigo = '$borrador'
              AND SGD_TDES_CODIGO = 1 ";

              $rsw  = $db->query($wsql);

              $dest_principal = $rsw->fields["INDICADOR"];
              $dest_principal = intval($dest_principal);
              
              if($dest_principal < 1 )
                { 
                    //1 PARA DESTINATARIO PRINCIPAL
                    $sgd_tdes_codigo = 1;
                          
                }
                else {
                    //2 PARA COPIAS 
                    $sgd_tdes_codigo = 2;
                }

             //Encontrar el id siguiente      
              $nextval= $db->nextId("sec_dir_direccionesborr");
              $sgd_dir_codigo = $nextval;
              $sgd_trd_codigo = 4;
              $grbNombresUs1 = '';
              $sgd_ciu_codigo = 0;

              if ($nextval==-1)  {
                echo "<span class='etextomenu'>No se encontro la secuencia sec_dir_direccionesborr";
              }else{

                $isql = "INSERT INTO SGD_DIRB_DRECCIBORR (
                  SGD_TRD_CODIGO, 
                  SGD_DIR_NOMREMDES, 
                  SGD_DIR_NOMBRE,
                  SGD_DIR_APELLIDO,
                  SGD_DIR_DOC,
                  MUNI_CODI,
                  DPTO_CODI,
                  ID_PAIS,
                  ID_CONT,
                  SGD_DOC_FUN, 
                  SGD_OEM_CODIGO,
                  SGD_CIU_CODIGO, 
                  SGD_ESP_CODI,
                  RADI_NUME_RADI,
                  SGD_SEC_CODIGO,
                  SGD_DIR_DIRECCION,
                  SGD_DIR_TELEFONO,
                  SGD_DIR_MAIL,
                  SGD_DIR_TIPO,
                  SGD_DIR_CODIGO,
                  SGD_ANEX_CODIGO,
                  SGD_TDES_CODIGO
                ) ";
                      
              $isql .= "values (
                $sgd_trd_codigo, 
                '$grbNombresUs1',
                '$nombre',
                '$apellido',
                '$cedula',
                $muni_codi, 
                $dpto_codi,
                $id_pais, 
                $id_cont,
                $cedula,
                0,
                $sgd_ciu_codigo,
                0,
                $borrador, 
                0,
                '$direccion',
                '".trim($telefono)."',
                '$email',
                1, 
                $sgd_dir_codigo, 
                '$borrador',
                $sgd_tdes_codigo
                )";
                            
              $rsg = $db->query($isql);   
              
              if($rsg)
              { 
                $rsql = "SELECT COUNT(*) AS INDICADOR FROM SGD_DIRB_DRECCIBORR 
                WHERE sgd_anex_codigo = '$borrador'";
                
                $rsw  = $db->query($rsql);
                
                $num_destinos = $rsw->fields["INDICADOR"];
                $num_destinos = intval($num_destinos);

                $isql = "UPDATE SGD_BORR_BORRADOR SET BORR_NUM_DESTINOS = $num_destinos
                WHERE BORR_NUME_BORR = $borrador ";

                $rsb  = $db->query($isql);
               
                $response = array(

                    'status' => 200,
                    'message' => "success",  
                   
                );
                              
              }else{

                $response = array(

                  'status' => 400,
                  'message' => "error",
                  'data'    => $isql

                  );

              }

              header('Content-type: application/json');
              echo json_encode($response);

              }



          }


      }

    }
    
    if( $_POST["optionDestinatario"] == 'getUsuarios')
    {
      $tpradic        = $_POST["tpradic"];        
      $QueryString    = $_POST["QueryString"]; 
      $QueryNumeric   = $_POST["QueryNumeric"];
      $QueryMail      = $_POST["QueryMail"];

        if(!empty($QueryNumeric) )
        {
          $SqlQuery = "USUA_DOC ilike '%$QueryNumeric%'";     
        }
        
        if(!empty($QueryString))
        {

          $SqlQuery = "USUA_NOMB ilike '%$QueryString%'";

        }
      
        if(!empty($QueryMail))
        {
          $SqlQuery = "USUA_EMAIL ilike '%$QueryMail%'";
        }

        $isql = "SELECT  USUA_NOMB, SGD_ROL_CODIGO, USUA_CODI,
                        USUA_DOC, USUA_EMAIL 
                  FROM USUARIO 
                  WHERE $SqlQuery 
                  AND  USUA_ESTA ='1'
                  ORDER BY USUA_NOMB DESC";

        $rsDep = $db->query($isql);
        
        if ($rsDep) 
        {

                $i=0;
                $data = array();

                while(!$rsDep->EOF){

                  $objeto = array(
                      'nombre'        =>  $rsDep->fields["USUA_NOMB"],
                      'rol_codigo'    =>  $rsDep->fields["SGD_ROL_CODIGO"],  
                      'usua_codi'	    =>  $rsDep->fields["USUA_CODI"],
                      'usua_doc'      =>  $rsDep->fields["USUA_DOC"],
                  );

                  $data[$i] = $objeto;
                  $i++;
                  
                  $rsDep->MoveNext();
                  
                }
        
          $response = array(
                  'status' => 200,
                  'message' => "success",
                  'data'    => $data      
                  );
        }

        else{

            $response = array(

              'status' => 400,
              'message' => "error",
              'data'    => 'Error'

              );
          }


        header('Content-type: application/json');
        echo json_encode($response);


    }

  

  
  
?>  

