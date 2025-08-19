<?php
if (!$ruta_raiz) {
    $ruta_raiz = "..";
}
session_start();
if (!$_SESSION['dependencia'] || $_GET['close']) {
    header("Location: $ruta_raiz/login.php");
    echo "<script>parent.frames.location.reload();top.location.reload();</script>";
}

  // Esto es para darle al usuario acceso al menu Opciones
include_once "$ruta_raiz/include/db/ConnectionHandler.php";
include_once "$ruta_raiz/config.php";
include_once "$ruta_raiz/archivo/model/Edificio.php";
include_once "$ruta_raiz/archivo/model/Estante.php";
include_once "$ruta_raiz/archivo/model/Caja.php";
include_once "$ruta_raiz/archivo/view/ViewController.php";
$db   = new ConnectionHandler("$ruta_raiz");
//$db->conn->debug = true;
$edificioObj = new Edificio($db);
//$id = $edificio->insert('Bodega 1', 1, "ARCHIVO", 1, 11, 1);
$buttonlabel = 'Crear';
$error_msg = null;
/*Creación y edición de nuevos registros*/
if (!empty($_POST)) {
    if (
        isset($_POST['edificio']) && !is_null($_POST['edificio'])
    ) {
        $edificio = $_POST['edificio'];
        $cleanDependencias = $edificioObj->removeAllDependencias($edificio);
        if (isset($_POST['dependencias'])) {
            $dependenciasNew = $_POST['dependencias'];
            $depe_final_ok = array();
            $depe_final_error = array();
            foreach ($dependenciasNew as $depe) {
                $status = $edificioObj->addDependencia($depe, $edificio);
                if ($status['status']) {
                    $depe_final_ok[] = $depe;
                } else {
                    $depe_final_error[] = $depe;
                }
            }
        }
        $dependencias = $edificioObj->getDependencias($edificio);
        if (!empty($depe_final_error)) {
            $error_msg = ' No es posible relacionar las dependencias : ' . implode(", ", $depe_final_error);
        }
    }
}
/*Precargar la información de un registgro previo, para edición y eliminación*/
if (!empty($_GET) && isset($_GET['id']) && !is_null($_GET['id'])) {
    $edificio = $_GET['id'];
    $dependencias = $edificioObj->getDependencias($edificio);
}
$ans1 = $edificioObj->getDepeList();

$fields = array('Accion' => false,
                'Bodega - Edificio' => 'NOMBRE_ARCH',
                'Dependencias' => 'DEPENDENCIAS' );


$htmlSelectEdificio = $edificioObj->getMenuList()->getMenu2('edificio', $edificio, true, false, false, 'id="edificio" class="form-control"');

?>
<html>
<head>
<?php include_once "$ruta_raiz/htmlheader.inc.php";?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css">
</head>
<body>
<div class="container">
<div class='row'>
<center>
<h1>Relacion Dependencias y Archivo</h1>
</center>
<hr>
</div>
<div class='row'>
<form class="form-horizontal" method='POST'>
<div class='row'>
<div class="form-group col-sm-5 align-self-center vcenter">
         <label for="edificio">Nombre Edifico, Bodega</label>
           <?=$htmlSelectEdificio;?>
</div>
<div class="form-group col-sm-5 col-sm-offset-2 vcenter">
  <label for="dependencias">Dependencias</label>
<?php if ($dependencias['status']) {
    ViewController::echoSelectList('dependencias', $dependencias['value']);
}?>
</div>
      <button type="submit" class="btn btn-primary col-sm-1 vcenter ">Guardar</button>
  </div>
</form>
</div>
<?php if (isset($error_msg) && !is_null($error_msg)) {?>
<div class='row'>
<div class="alert alert-warning alert-dismissible" role="alert">
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    <strong>Error!</strong><?=$error_msg;?>
</div>
</div>
<?php }?>
<div class='row'>
<hr/>
<?php if ($ans1['status']) {
    ViewController::echoToList($fields, $ans1['value'], false);
}?>
</div>
</div>

</div>
<style>
.vcenter {
   display: inline-block;
   vertical-align: middle;
   float: none;
}
</style>
<script type="text/javascript">
    if(typeof window.history.pushState == 'function') {
        window.history.pushState({}, "Hide", "./dependenciaEdificios.php");
    }
    $(document).ready(function() {
    $("#edificio").on("change",function(){
        location = '?id='+this.value;
        console.log(this.value);
    });
    $('#dependencias').multiselect({
            includeSelectAllOption: true,
            selectAllText:'Seleccionar todos',
            enableFiltering:true,
            numberDisplayed: 1,
        });
    });
</script>
</body>
</html>
