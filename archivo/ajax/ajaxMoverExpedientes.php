<?php


    session_start();

    $ruta_raiz = '../..';

// ini_set('display_errors', 1);

// ini_set('display_startup_errors', 1);

// error_reporting(E_ALL);

    foreach ($_GET as $key => $valor)   ${$key} = $valor;
    foreach ($_POST as $key => $valor)   ${$key} = $valor;

    include("$ruta_raiz/include/tx/Archivo.php");
    include_once ("$ruta_raiz/include/db/ConnectionHandler.php");
    $db = new ConnectionHandler($ruta_raiz);
    $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

    // $db->conn->debug = true;

    


    $archivo = new Archivo($db);


    // echo "hola";
    $resultado = [];
    
    if(isset($_FILES['archivo'])){
        $csv = $_FILES['archivo'];
        
        // validate to check uploaded file is a valid csv file
        $file_mimes = array(
            'text/x-comma-separated-values', 
                            'text/comma-separated-values', 
                            'application/octet-stream', 
                            'application/vnd.ms-excel', 
                            'application/x-csv', 
                            'text/x-csv', 'text/csv', 
                            'application/csv', 
                            'application/excel', 
                            'application/vnd.msexcel', 
                            'text/plain'
        );


        if(!empty($csv['name']) && in_array($csv['type'],$file_mimes)){
            
            if(is_uploaded_file($csv['tmp_name'])){
                
                $csv_file = fopen($csv['tmp_name'], 'r');
                //fgetcsv($csv_file);
                // get data records from csv file
                while(($emp_record = fgetcsv($csv_file)) !== FALSE){
                    
                    
                    if ($emp_record[0]!='caja' and $emp_record[1]!='expediente') {

                        // $exp= $emp_record[1];
                        // $caja= $emp_record[0];


                        $sql_validacion = "SELECT id_expediente, cj.codigo AS codigo
                        from  sgd_arch_carpetas cp
                        join sgd_arch_caja cj
                        on cp.id_caja = cj.id 
                        where cp.id_expediente = '$emp_record[1]'
                        --and cj.codigo = '$caja'";
                        
                        $res = $db->query( $sql_validacion );
                        // echo "$sql_validacion";
                        $exp = $res->fields["ID_EXPEDIENTE"];
                        $caja_old = $res->fields["CODIGO"];



                        $sql_caja = "SELECT * from sgd_arch_caja
                                    where codigo = '$emp_record[0]'";
                        $res = $db->query( $sql_caja );
                        $caja = $res->fields["CODIGO"];
                        
                        
                        
                        if ($caja and $exp and ($caja!=$caja_old)) {
                            
                            $respuesta = $archivo->update_ubicacion_caja($caja, $exp);
                            
                            // $sql_update= "UPDATE sgd_arch_carpetas 
                            // set id_caja = (select id from sgd_arch_caja where codigo = '$caja')
                            // where id_expediente = '$exp'";

                            // $res= $db->query($sql_update);


                            // var_dump($res);

                            array_push($resultado, $respuesta);

                        }else{

                            
                            if ($caja==$caja_old and $caja and $exp ) {
                                array_push($resultado, 
                                            ["expediente" => $emp_record[1],
                                            "caja"=>$emp_record[0], 
                                            "estado"=>"Ya se encuentra en caja $caja",
                                            "capacidad"=>"-"]);
                            }else {
                                array_push($resultado, 
                                            ["expediente" => $emp_record[1],
                                            "caja"=>$emp_record[0], 
                                            "estado"=>"Fallido. No existe Caja, Expediente o Carpeta relacionada",
                                            "capacidad"=>"-"]);
                            }
                            
                            
                        }

                        


                        


                        
                    }
                }
                fclose($csv_file);
                // $import_status = '?import_status=success';
            } else {
                $resultado = ["Error cargando el archivo"];
            
            }
        } else {
            $resultado = ["Error con formato de archivo"];
            
        }
    }else {
        $resultado = ["No registra archivo"];
    }
    





echo json_encode($resultado);

// $linea = 0;
// //Abrimos nuestro archivo
// $archivo = fopen("clientes.csv", "r");
// //Lo recorremos
// while (($datos = fgetcsv($archivo, ",")) == true) 
// {
//   $num = count($datos);
//   $linea++;
//   //Recorremos las columnas de esa linea
//   for ($columna = 0; $columna < $num; $columna++) 
//       {
//          echo $datos[$columna] . "\n";
//      }
// }
// //Cerramos el archivo
// fclose($archivo);
?>