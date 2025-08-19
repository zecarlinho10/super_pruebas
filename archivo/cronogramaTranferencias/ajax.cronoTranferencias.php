<?php
session_start();
$ruta_raiz = "../../";


foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$dependencia = $_SESSION["dependencia"];
$codusuario = $_SESSION["codusuario"];
$tpNumRad = $_SESSION["tpNumRad"];
$tpDescRad   = $_SESSION["tpDescRad"];
$lonRadicado = $_SESSION["lonRadicado"];
//$is_edit = trim($_GET['tpradic']);

//var_dump($tpNumRad);
$is_edit = 1;
$entrada = 0;
$modificaciones = 0;
$salida = 0;
if (!$fecha_busq) $fecha_busq = date("Y-m-d");
$tituloVentana = "Adjuntar Archivo";
$descr = "";

include_once "$ruta_raiz/include/db/ConnectionHandler.php";
$db = new ConnectionHandler("$ruta_raiz");
if(isset($_GET["action"])){
    $acction=$_GET["action"];
    //CONTROLADOR 
    switch ($acction) {
        //listar  subdependencias
        case 'listSubDepe':
            $id_padre=$_POST["cod_depe"];            
            $sql="WITH RECURSIVE hijos AS (
                SELECT DEPE_CODI,DEPE_CODI_PADRE, depe_nomb FROM DEPENDENCIA 
                WHERE DEPE_CODI_PADRE=$id_padre 
                UNION
                SELECT d.DEPE_CODI, d.DEPE_CODI_PADRE, d.depe_nomb FROM DEPENDENCIA d 
                INNER JOIN hijos h ON h.DEPE_CODI = d.DEPE_CODI_PADRE
                )
                SELECT DEPE_CODI, DEPE_CODI_PADRE, depe_nomb FROM  hijos where DEPE_CODI_PADRE=$id_padre";
            $query=$db->conn->GetArray($sql);
            $subDependencias=json_encode($query);
            echo $subDependencias;
            break; 
            
        case 'listSubDepe1':
            $cod_subDepe1=$_POST["cod_depe"];            
            $sql="SELECT DEPE_CODI,DEPE_CODI_PADRE, depe_nomb from  dependencia WHERE  DEPE_CODI_PADRE=$cod_subDepe1";
            $query=$db->conn->GetArray($sql);
            if($query){
                $subDependencias=json_encode($query);
                echo $subDependencias;                    
            }else{
                echo json_encode("no");
            }
            break; 

        //CRUD CRONOGGRAMAS 
        
        case 'newSchedule':
            $data=$_POST["data"];
            $day=$data["day"];
            $mouth=$data["mes"];
            $activity=$data["activity"];
            $date=$day."/".$mouth;
            $sql="INSERT INTO sgd_arch_crono_tranfer  (dependencia, subseccion, subseccion1, fecha,	actividad) VALUES";

            if(!empty($data["depe"]) && empty($data["subDep"]) && empty($data["Subsec1"]))
            {
                
                $depe=$data["depe"];
                $sqlvali="SELECT dependencia FROM sgd_arch_crono_tranfer WHERE dependencia=$depe and subseccion=$depe and subseccion1=$depe and actividad='$activity'";
                $query=$db->conn->GetArray($sqlvali);
                if($query){
                    echo "Ya se creo esta transferencia <br> Si desea puede modificar la Existente";
                    die;
                }else{                    
                    $sql.="($depe, $depe, $depe, TO_DATE('$date', 'DD/MM/YY'), '$activity')";   
                }

                
            }

            if(!empty($data["depe"]) && !empty($data["subDep"]) && empty($data["Subsec1"]))
            {   

                $depe=$data["depe"];
                $subDep=$data["subDep"];
                $sqlvali="SELECT dependencia FROM sgd_arch_crono_tranfer WHERE dependencia=$depe and subseccion=$subDep and subseccion1=$subDep and actividad='$activity'";
                $query=$db->conn->GetArray($sqlvali);
                if($query){
                    echo "Ya se creo esta transferencia <br> Si desea puede modificar la Existente";
                    die;
                }else{                    
                    $sql.="($depe, $subDep, $subDep, TO_DATE('$date', 'DD/MM/YY'), '$activity')";
                }
            }
            
            if(!empty($data["depe"]) && !empty($data["subDep"]) && !empty($data["Subsec1"]))
            {   
                $depe=$data["depe"];
                $subDep=$data["subDep"];
                $Subsec1=$data["Subsec1"];

                $sqlvali="SELECT dependencia FROM sgd_arch_crono_tranfer WHERE dependencia=$depe and subseccion=$subDep and subseccion1=$Subsec1 and actividad='$activity'";
                $query=$db->conn->GetArray($sqlvali);
                
                if($query){
                    echo "Ya se creo esta transferencia <br> Si desea puede modificar la Existente";
                    die;
                }else{                    
                    $sql.="($depe, $subDep, $Subsec1, TO_DATE('$date', 'DD/MM/YY'), '$activity')";
                }
            }
            $query=$db->conn->query($sql);
            if($query){
                $stringDate="0".$day."/"."0".$mouth;
                //return array ("date"=$stringDate "actividad"$activity);
                echo "Transferencia con actividad: <br> $activity <br> en la fecha $stringDate <br> se creo correctamente";
            }else{
                echo "Instentelo mas tarde";
            }
            break;

            case "listSchedule":
                
                //solo dependencia padre 
                $sql="SELECT c.id, d.depe_nomb as dependencia, s.depe_nomb as sub, l.depe_nomb as sub1, fecha, actividad 
                FROM sgd_arch_crono_tranfer c
                inner join dependencia d on c.dependencia=d.depe_codi
                inner join dependencia s on c.subseccion=s.depe_codi
                inner join dependencia l on subseccion1=l.depe_codi order by fecha asc";
                $query=$db->conn->GetArray($sql);
                if($query){
                    echo json_encode($query);

                }else{
                    echo json_encode("error");
                }

            break;

            case "searchById":
                $id_crono=$_GET["id"];
                $sql="SELECT actividad, fecha  FROM sgd_arch_crono_tranfer WHERE id=$id_crono";
                $query=$db->conn->GetArray($sql);
                if($query){
                    echo json_encode($query); 
                }


            break;    


            case "Edit":
                
                $mes=$_POST["mes"];
                $dia=$_POST["dia"];
                $actividad=$_POST["actividad"];
                $id=$_POST["id"];
                $date=$dia."/".$mes;
                $sql="UPDATE sgd_arch_crono_tranfer SET fecha = TO_DATE('$date', 'DD/MM'), actividad = '$actividad' WHERE id=$id";
                $query=$db->conn->query($sql);

                if($query){
                    echo "Se modifico correctamente la actividad y la fecha de esta transferencia";
                }else{
                    echo "No";
                }
                
            break;    


            case "delete":
                $id_crono=$_GET["id"];
                $sql="DELETE FROM sgd_arch_crono_tranfer WHERE id=$id_crono";
                $query=$db->conn->query($sql);
                if($query){
                    echo "Se elimino Correctamente esta tranferencia";
                }
            break;    


    }


}

?>
