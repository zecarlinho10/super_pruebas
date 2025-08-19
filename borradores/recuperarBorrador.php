<?php
session_start();
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;


define('ADODB_ASSOC_CASE', 1);
$krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc    = $_SESSION["usua_doc"];
$codusuario  = $_SESSION["codusuario"];
$ruta_raiz = ".."; 
// if(!isset($_SESSION['dependencia']))	include "../rec_session.php";
include_once "$ruta_raiz/class_control/AplIntegrada.php";
if (!$usua)	$usua=$krd;
include_once "$ruta_raiz/include/db/ConnectionHandler.php";
if (!$db)	$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_NUM);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
// $db->conn->debug = true;


// echo "hola";
$borr = $_GET["radicado"];
// echo "$borr<br><br>" ;


    $isql_BUSCAR =  "SELECT bb.borr_nume_borr, bb.borr_path_borr from sgd_borr_borrador as  bb 
            inner join  radicado as rr 
            on rr.radi_nume_radi = cast(bb.borr_radicado as numeric) 
            where rr.radi_nume_radi in ($borr)";
    //  echo "$isql_BUSCAR<br><br>";
    $rs=$db->conn->query($isql_BUSCAR);

    // $rs=$db->query($isqlf);

    $Aux = $rs->fields['BORR_NUME_BORR'] ;
    $Path = $rs->fields['BORR_PATH_BORR'] ;


    if ($Aux!='') {
        $sql ="DELETE from anexos_borrador ab 
                where ab.borr_nume_borr = $Aux";

        $rs=$db->conn->query($sql);

        $sql = "DELETE from sgd_firm_firmantes 
                where anex_codigo = '$Aux'";

        $rs=$db->conn->query($sql);

        $sql = "DELETE from sgd_firrad_firmarads   
                where borr_nume_borr=$Aux";

        $rs=$db->conn->query($sql);

        
        // unlink("../bodega$Path");
        
    }
    
    
    // while(!$rs->EOF){
       
    //     
    //     $rs->MoveNext();
    // }

    
    // echo "<pre>";
    // var_dump($rs);
    // echo "</pre>";

    $isql = "UPDATE sgd_borr_borrador set borr_borrado = 0 where borr_nume_borr in 
    ( select bb.borr_nume_borr from sgd_borr_borrador as  bb inner join  
    radicado as rr on rr.radi_nume_radi = cast(bb.borr_radicado as numeric) 
    where rr.radi_nume_radi in ($borr))";

    $rs=$db->conn->query($isql);
    

    echo json_encode($Aux);
?>