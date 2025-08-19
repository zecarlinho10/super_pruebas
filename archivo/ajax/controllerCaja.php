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
include("$ruta_raiz/include/tx/Archivo.php");
$db = new ConnectionHandler("$ruta_raiz");
$archivo = new Archivo($db);
$objeto="caja";
if (isset($_GET["action"])) {

    switch ($_GET["action"]) {


            // crud tipo caja     
        case "nuevo_tipo":
            $data=$_POST["data"];
            $nombre = $data["nombre"];
            $proposcion = $data["proporcion"];
            $query = "INSERT INTO sgd_arch_tipocaja (tipo, proporcion) VALUES('$nombre', $proposcion)";
            $res = $db->conn->query($query);
            if ($res) {
                echo "Se guardó correctamente";
            } else {
                echo "este tipo de  caja ya existe";
            }
            break;


        case "editar_tipo":
            $data = $_POST["data"];
            $nuevo_tipo = $data["nombre"];
            $proposcion = $data["proporcion"];
            $id = $data["id_tipo"];
            $query = "UPDATE sgd_arch_tipocaja SET tipo='$nuevo_tipo', proporcion=$proposcion WHERE id=$id";
            $res = $db->conn->query($query);
            if ($res) {
                echo "Se editó correctamente nuevo tipo: $nuevo_tipo proporcion:$proposcion";
            } else {
                echo "No edito correctamente no se edito correctamente vuelva a intentar";
            }
            break;


        case "eliminar_tipo":
            $id_box = $_POST["id_tipo"];
            $query="SELECT tipo FROM sgd_arch_caja WHERE tipo=$id_box";
            $res_validacion = $db->conn->query($query);
            if($res_validacion){
                echo "No se puede eliminar porque este tipo de caja se está usando actualmente";
                die;
            }
            $query = "DELETE FROM sgd_arch_tipocaja WHERE id=$id_box";
            $res = $db->conn->query($query);
            if ($res) {
                echo "Se eliminó correctamente";
            } else {
                echo "Error";
            }
            break;


        case "tipo_byId":
                $id_box = $_POST["id_tipo"];
                $query = "SELECT * FROM sgd_arch_tipocaja WHERE id=$id_box";
                $res = $db->conn->GetArray($query);
                $tipo_caja=json_encode($res[0]);
                echo $tipo_caja;
        break;    


            // fin crud tipo caja 




            // CRUD CAJAS
        case "nuevacaja":
            $data = $_POST["data"];
            $archivo_id = $data["archivo"];
            $tipo_caja = $data["tipocaja"];
            $cod_caja=$data["cod_caja"];
            $observacion=$data["observacion"];
            $tipo_accion="crear";            
            $id_asoc = $archivo->proporcionCaja($archivo_id, $tipo_caja, $tipo_accion );            
            $id_nodo=$id_asoc["id"];
            $nuevacapacidad=$id_asoc["nueva_capacidad"];            
            if(empty($id_asoc)){
                echo "No hay espacio en los entrepaños de este archivo";
                die;
            }            
            $query = "INSERT INTO sgd_arch_caja ( codigo, tipo, id_archivo, estado ) VALUES( '$cod_caja', $tipo_caja, $id_nodo, 0)";
            $res = $db->conn->query($query);
            if ($res){ 
               //actualizacion de 
                $update_capacidad=$archivo->update_capacidad_nodo($id_nodo, $nuevacapacidad );                                           
                $new_recuriva = $archivo->update_porcentajeNodos($archivo_id);               
               // ejecutar el historico                     
               $accion="Creacion";
                $queryId="SELECT LASTVAL()";
                $id=$db->conn->GetArray($queryId); 
                $historico=$archivo->insert_historico($id[0]["LASTVAL"], $id_nodo, $accion, $observacion, $objeto);                
                echo "Se creo la caja correctamente";
            } else {
                echo "No se creo la caja correctamente el codigo ya Existe";
            }
            break;


        case "moverCaja":
            // capturamos la data el id y el nodo 

            $data = $_GET["data"];
            $caja = $data["id_caja"];
            $archivo_nodo = $data["nodo"];
            // tengo que validar que el nuevo nodo no sea el mismo en donde estaba la caja consulto el nodo actual de la caja
            $sql_ruta_actual="SELECT id_archivo from sgd_arch_caja where id=$caja";
            $id_actual= $db->conn->query($sql_ruta_actual);            
            if($id_actual===$archivo_nodo){
                
                echo "La ruta es igual a la ruta actual";
                die;
            }
            $tipo_accion="mover";            
            //buscamos la proporcion de la caja que vamos a ingresar 
            $query_propor="select ct.id as id_tipo  from sgd_arch_tipoCaja ct
            inner join sgd_arch_caja c on ct.id=c.tipo where c.id=$caja";
            $res_prop= $db->conn->GetArray($query_propor); 
            $proporcion=$res_prop[0]["PROPORCION"];        
            $tipoCaja=$res_prop[0]["ID_TIPO"];             
            $capacidad=$archivo->proporcionCaja($archivo_nodo, $tipoCaja, $tipo_accion ); 
            $estado=$capacidad["estado"];                       
            $nuevacapacidad=$capacidad["nuevacapacidad"];                       
            if($estado=="ok"){                
                $query="UPDATE sgd_arch_caja SET id_archivo=$archivo_nodo WHERE id=$caja";
                $res = $db->conn->query($query);
                $update_capacidad=$archivo->update_capacidad_nodo($archivo_nodo, $nuevacapacidad );                 
                if($res){
                    /// ejecutar el historico 
                    //1. QUERY  2. ID 3. OBSERVACION
                    $observacion=$data["observacion"];
                    ///ejecuto el historico 
                    $accion="Movimiento";                    
                    $historico=$archivo->insert_historico($caja, $archivo_nodo, $accion, $observacion, $objeto);
                    echo "se movio correctamente la caja ";
                }else{
                    echo "No es posible mover la caja";
                }
            }elseif($capacidad=="no"){
                echo "la ubicacion deseada no tiene espacio";
            }            
            break;


            case "editar_caja":
                $tipo=$_POST["sel_tipo"];
                $codigo=$_POST["codigo_ref"];
                $observacion=$_POST['observacion_edit'];
                $id=$_POST["id"];
                $query="UPDATE sgd_arch_caja SET tipo=$tipo, codigo='$codigo' WHERE id=$id";
                $res = $db->conn->query($query);                
                if($res){
                    /// ejecutar el historico 
                    $accion="Editar";
                    $archivo_nodo="N/A";                    
                    $historico=$archivo->insert_historico($id, $archivo_nodo, $accion, $observacion, $objeto); 

                    header("location:$ruta_raiz./archivo/gestion/views_cajas/adminCajas.php?estado=Ok");
                }else{
                    header("location:$ruta_raiz./archivo/gestion/views_cajas/adminCajas.php?estado=Error");
                }
                

            break;    


        case "eliminar_caja":
            $id=$_GET["data"];
            $query="DELETE FROM sgd_arch_caja WHERE id=$id";
            $res = $db->conn->query($query);
            if($res){
                echo "se ha eliminado la caja";
            }else{
                echo "No se pudo eliminar la caja intentelo esta asociada a un expediente";
            }

            

        break;

        case "historialCaja":
            $id=$_POST["data"];
            $query_history="select d.depe_nomb, u.usua_nomb, c.codigo, c.id_archivo, ah.accion, ah.comentario, ah.fecha, ah.ubicacion, ah.tipo_objeto
            from sgd_arch_historico ah
            inner join dependencia d on d.depe_codi=ah.depe_codi
            inner join usuario u on  d.depe_codi=u.depe_codi and u.usua_codi=ah.usua_codi
            inner join sgd_arch_caja c on c.id=ah.id_objeto
            where ah.id_objeto=$id";
            $res_history_caja= $db->conn->GetArray($query_history); 
            echo json_encode($res_history_caja);
            
        break;

        case "listar_cajas":
            $dataAll = [];
            $query = "SELECT c.id,  tc.tipo as tipo, c.id_archivo, c.codigo, c.estado, c.capacidad FROM sgd_arch_caja c
            inner join sgd_arch_tipocaja tc on c.tipo=tc.id order by c.id desc limit 100";
            $archivo = new Archivo($db);
            $res = $db->conn->GetArray($query);
            for ($i = 0; $i < count($res); $i++) {
                $value = $res[$i];
                $row = $archivo->get_rute_hoja($value["ID_ARCHIVO"]);
                $estado=$value["ESTADO"];
                $id=$value["ID"];
                $id_caja = $value["CODIGO"];
                $tipo_caja = $value["TIPO"];
                $capacidad = $value["CAPACIDAD"];
                $data = array("id"=>$id, "codigo" => $id_caja, "estado"=>$estado, 
                            "tipo" => $tipo_caja, "ruta" => implode("/", $row),
                            "capacidad"=>"$capacidad %");
                array_push($dataAll, $data);
            }
            echo json_encode($dataAll);
            break;

        case "listar_parameter": 
            $dataAll = [];
            if (isset($_GET["data"])) {
                $data = $_GET["data"];
                $query_caja = "SELECT c.id,  tc.tipo as tipo, c.id_archivo, c.codigo, c.estado FROM sgd_arch_caja c
                inner join sgd_arch_tipocaja tc on c.tipo=tc.id WHERE ";                 
                if(isset($data["tipocaja"]) && !isset($data["Nodo"])){
                    $tipoCaja=$data["tipocaja"];
                    $query_caja.="c.tipo=$tipoCaja";
                    
                }elseif(isset($data["Nodo"]) && isset($data["tipocaja"])){
                    $tipoCaja=$data["tipocaja"];
                    $nodo=$data["Nodo"];                    
                    // los entrepaños asociados a un determinado nodo
                    $entrepaños=$archivo->get_nodosForType(5, $nodo);                                         
                    foreach($entrepaños as $entrepaño){
                        $query= "SELECT c.id,  tc.tipo as tipo, c.id_archivo, c.codigo, c.estado FROM sgd_arch_caja c
                        inner join sgd_arch_tipocaja tc on c.tipo=tc.id WHERE id_archivo=$entrepaño AND c.tipo=$tipoCaja";                        
                        $res = $db->conn->GetArray($query);                        
                        for ($i = 0; $i < count($res); $i++) {
                            $value = $res[$i];
                            $row = $archivo->get_rute_hoja($value["ID_ARCHIVO"]);
                            $estado=$value["ESTADO"];
                            $id=$value["ID"];
                            $id_caja = $value["CODIGO"];
                            $tipo_caja = $value["TIPO"];
                            $data = array("id"=>$id, "codigo" => $id_caja, "estado"=>$estado, "tipo" => $tipo_caja, "ruta" => implode("/", $row));
                            array_push($dataAll, $data);
                        }
                        
                    }
                echo json_encode($dataAll);                        
                }

            }
        break;

        case "listar_cajas_id":
            $dataAll = [];
            $codigo=$_GET["data"];
            $query = "SELECT c.id,  tc.tipo as tipo, c.id_archivo, c.codigo, c.estado, c.capacidad FROM sgd_arch_caja c
            inner join sgd_arch_tipocaja tc on c.tipo=tc.id and c.codigo='$codigo'";
            $res = $db->conn->GetArray($query);
            $row = $archivo->get_rute_hoja($res[0]["ID_ARCHIVO"]);
            $estado=$res[0]["ESTADO"];
            $id=$res[0]["ID"];
            $id_caja = $res[0]["CODIGO"];
            $tipo_caja = $res[0]["TIPO"];
            $capacidad = $res[0]["CAPACIDAD"];
            $data = array("id"=>$id, "codigo" => $id_caja, "estado"=>$estado,
                        "tipo" => $tipo_caja, "ruta" => implode("/", $row),
                        "capacidad" => $capacidad
                    );
            array_push($dataAll, $data);
            echo json_encode($dataAll);                         
        break;

        case "cajabyId":
            $dataAll = [];
            $codigo=$_GET["data"];
            $query = "SELECT c.id,  tc.tipo as tipo, c.id_archivo, c.codigo, c.estado FROM sgd_arch_caja c
            inner join sgd_arch_tipocaja tc on c.tipo=tc.id and c.id='$codigo'";
            $res = $db->conn->GetArray($query);
            $row = $archivo->get_rute_hoja($res[0]["ID_ARCHIVO"]);
            $estado=$res[0]["ESTADO"];
            $id=$res[0]["ID"];
            $id_caja = $res[0]["CODIGO"];
            $tipo_caja = $res[0]["TIPO"];
            $data = array("id"=>$id, "codigo" => $id_caja, "estado"=>$estado,"tipo" => $tipo_caja, "ruta" => implode("/", $row));
            array_push($dataAll, $data);
            echo json_encode($dataAll);                         
        break;

        // fin crud cajas 
        
        
        //FUNCIONALIDADES ADICIONALES REQUERIDAS PARA EL MODULO CAJAS

        case "ver_ruta":
                $dataAll=[];
                $nodo_id=$_GET["data"];
                $sql="SELECT d.depe_nomb, u.usua_nomb, a.capacidad from sgd_arch_archivo a
                inner join dependencia d on d.depe_codi=a.depe_codi
                inner join usuario u on  d.depe_codi=u.depe_codi and u.usua_codi=a.usua_codi
                where a.id=$nodo_id";
                $res = $db->conn->GetArray($sql);
                $custodio=$res[0]["USUA_NOMB"];
                $dependencia=$res[0]["DEPE_NOMB"];
                $capacidad=$res[0]["CAPACIDAD"];
                $row = $archivo->get_rute_hoja($nodo_id);                
                $ruta[0]=implode("/", $row);
                $all_ruta=array("ruta" =>$ruta, "custodio"=>$custodio,  "dependencia"=>$dependencia, "capacidad"=>$capacidad);
                echo json_encode($all_ruta);                         
        break;

        case "listarArbol":
            $listNivel=[];
            if (isset($_GET["data"])) {
                $id=$_GET["data"];                
                $arbol=$archivo->getListaArchivo($id);
                foreach($arbol as $nivel){
                    $nom_nivel=$nivel["NOM_ARCHIVO"];
                    $id_nivel=$nivel["ID"];
                    $nivel=Array("nombre"=>$nom_nivel, "id"=>$id_nivel);
                    array_push($listNivel, $nivel);
                }

                echo json_encode($listNivel);
            }

        break;

        

        }
    
}



