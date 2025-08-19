<?php



    // ini_set('display_errors', 1);
    // ini_set('display_startup_errors', 1);
    // error_reporting(E_ALL);
    session_start();
    $ruta_raiz = ".";

    include_once "$ruta_raiz/include/db/ConnectionHandler.php";

    if (!$db)	$db = new ConnectionHandler($ruta_raiz);
    $db->conn->SetFetchMode(ADODB_FETCH_NUM);
    $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

    $isql = "SELECT  r.radi_nume_radi, r.radi_path 
            from radicado r  
            where radi_fech_radi > '2021-02-08' 
            and radi_nume_folio is null
            order by radi_fech_radi ";
        $rsf=$db->query($isql);

    
    $num_actualizados= 0;
    $arr_modificados = [];
    $arr_pr = [];

    while(!$rsf->EOF) {
        $path = $rsf->fields['RADI_PATH'];
        $fin =  substr($path, -3);

        $radi_num = $rsf->fields['RADI_NUME_RADI'];
        if ($path!= null and $path!='null' and $fin=='pdf'){
            
            $inicio=  $path[0];    
            if ($inicio!='/') {
                $path = '/'.$path;
            }

            $archivoPDF = './bodega'.$path;
            

            // echo "$archivoPDF <br><br>";
            // echo $archivoPDF . " radi ".  $radi_num . "<br>";
            /* 
                Funcion para insertar numero de folios en el radicado
            */

            try {

                if (file_exists($archivoPDF)) {
                    
                    
                    $stream = fopen($archivoPDF, "r");
                    $content = fread ($stream, filesize($archivoPDF));
                    if(!$stream || !$content)
                        return 0;
            
                    $count = 0;
                    $regex  = "/\/Count\s+(\d+)/";
                    $regex2 = "/\/Page\W*(\d+)/";
                    $regex3 = "/\/N\s+(\d+)/";
                    if(preg_match_all($regex, $content, $matches))
                        $count = max($matches);
                    
                    $folios = $count[0];
            
                    $isql_f = "UPDATE radicado 
                            set radi_nume_folio = $folios
                            where radi_nume_radi = $radi_num";
                
            
                    $rs_folio=$db->query($isql_f);
                    $array = [
                        "radicado" => $radi_num,
                        "folios" => $folios,
                    ];
                    array_push($arr_modificados, $array);
                   
                    
                    echo "insert: $folios folios en el radicado $radi_num <br>";
                }else {
                    $array = [
                        "radicado" => $radi_num,
                        "pdf" => $archivoPDF,
                    ];
                    array_push($arr_pr, $array);
                    // "no existe <br>";
                }

            } catch (Exception $e) {
                echo "Error $e <br>";
            }
        
        
        }else {
            $array = [
                "radicado" => $radi_num,
                "archivo" => $path,
            ];
            array_push($arr_pr, $array);
            // "no existe <br>";
        }
        
        $rsf->MoveNext();
    }


    echo " <br><br>update exitoso <br><br>";
    var_dump ($arr_modificados);

    // echo " <br><br>update fallido <br><br> ";
    // var_dump ($arr_pr);
?>
