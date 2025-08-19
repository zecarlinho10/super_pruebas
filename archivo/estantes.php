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
include_once "$ruta_raiz/archivo/view/ViewController.php";
$db   = new ConnectionHandler("$ruta_raiz");
//$db->conn->debug = true;
$edificioObj = new Edificio($db);
$estante = new Estante($db);
//$id = $edificio->insert('Bodega 1', 1, "ARCHIVO", 1, 11, 1);
$buttonlabel = 'Crear';
$error_msg = null;
/*Creación y edición de nuevos registros*/
if (!empty($_POST)) {
    if (
        isset($_POST['edificio']) && !is_null($_POST['edificio']) &&
        isset($_POST['nombre']) && !is_null($_POST['nombre']) &&
        isset($_POST['modulo']) && !is_null($_POST['modulo']) &&
        isset($_POST['caras']) && !is_null($_POST['caras']) &&
        isset($_POST['entrepanios']) && !is_null($_POST['entrepanios']) &&
        !isset($_POST['modificar']) && is_null($_POST['modificar'])
    ) {
        $answer = $estante->insert($_POST['edificio'], $_POST['nombre'], $_POST['modulo'], $_POST['caras'], $_POST['entrepanios']);
        if (!$answer['status']) {
            $error_msg = $answer['value'];
        }
    }
    if (
        isset($_POST['id']) && !is_null($_POST['id']) &&
        isset($_POST['edificio']) && !is_null($_POST['edificio']) &&
        isset($_POST['nombre']) && !is_null($_POST['nombre']) &&
        isset($_POST['modulo']) && !is_null($_POST['modulo']) &&
        isset($_POST['caras']) && !is_null($_POST['caras']) &&
        isset($_POST['entrepanios']) && !is_null($_POST['entrepanios']) &&
        isset($_POST['modificar']) && !is_null($_POST['modificar'])
    ) {
        $answer = $estante->update($_POST['id'], $_POST['edificio'], $_POST['nombre'], $_POST['modulo'], $_POST['caras'], $_POST['entrepanios']);
        if (!$answer['status']) {
            $error_msg = $answer['value'];
        }
    }
}
/*Precargar la información de un registgro previo, para edición y eliminación*/
if (!empty($_GET) && isset($_GET['id']) && !is_null($_GET['id'])) {
    $buttonlabel = 'Guardar';
    if (is_null($_GET['eliminar'])) {
        $rs = $estante->getById($_GET['id']);
        if ($rs['status']) {
            $rs = $rs['value'];
            $edificio = $rs['EDIFICIO_ID'];
            $nombre = $rs['NOMBRE'];
            $modulo = $rs['NOMBRE_MODULO'];
            $caras = $rs['CARAS'];
            $entrepanios = $rs['NUM_ENTREPANIOS'];
            $id_row = $rs['ID'];
        } else {
            $error_msg = $answer['value'];
        }
    } else {
    /*Se realiza la eliminación de los*/
        if ($_GET['eliminar'] == substr(md5($_GET['id']), 7, 5)) {
            $buttonlabel = 'Crear';
            $answer = $estante->delete($_GET['id']);
            if (!$answer['status']) {
                $error_msg = $answer['value'];
            }
        } else {
            $error_msg = 'No es posible eliminar el estante';
        }
    }
}
$ans1 = $estante->getAll();

$fields = array('Accion' => false,
                'Id. Estante' => 'NOMBRE',
                'Modulo' => 'NOMBRE_MODULO',
                'Nombre Bodega, Edificio' => 'NOMBRE_ARCH',
                'Caras' => 'CARASL',
                'N. Entrapaños/Bandejas' => 'NUM_ENTREPANIOS',
                'Cajas' => array('nombre' => 'CAJAS','especial' => './cajas.php?estante='));


$htmlSelectEdificio = $edificioObj->getMenuList()->getMenu2('edificio', $edificio, true, false, false, 'id="edificio" class="form-control"');

?>
<html>
<head>
<?php include_once "$ruta_raiz/htmlheader.inc.php";?>
</head>
<body>
<div class="container">
<div class='row'>
<center>
<h1>Administrador de Estantes</h1>
</center>
</div>
<div class='row'>
<form class="form-inline" method='POST'>
<div class='row'>
<?php if (!empty($_GET) && isset($_GET['id']) && !is_null($_GET['id'])) {?>
  <input type="hidden" name="id" value='<?=$id_row;?>'>
  <input type="hidden" name="modificar" value='1'>
<?php }?>
<div class="form-group col-sm-3">
  <label for="edificio">Nombre del Archivo o bodega</label>
  <?=$htmlSelectEdificio;?>
</div>
<div class="form-group col-sm-2">
         <label for="nombreEstante">Id. estante</label>
  <input type="text" class="form-control " id="nombreEstante" name="nombre" value='<?=$nombre;?>'>
</div>
<div class="form-group col-sm-2">
  <label for="modulo">Id. Modulo</label>
  <input type="text" class="form-control " id="modulo" name="modulo" value='<?=$modulo;?>'>
</div>
<div class="form-group col-sm-2">
  <label for="caras">Caras habilitadas</label>
  <select name='caras' id='caras' class="form-control">
  <option value=1 <?php echo ($caras == 1 ? 'selected' : '' );?>>Cara A</option>
  <option value=2 <?php echo ($caras == 2 ? 'selected' : '' );?>>Cara B</option>
  <option value=3 <?php echo ($caras == 3 ? 'selected' : '' );?>>Caras A y B</option>
  </select>
</div>


<div class="form-group col-sm-2">
  <label for="entrepanios">N. Entrepaños o Bandejas</label>
  <input type="number" class="form-control " id="entrepanios" name="entrepanios" value='<?=$entrepanios;?>'>
</div>
      <button type="submit" class="btn btn-primary col-sm-1"><?=$buttonlabel;?></button>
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
<?php if ($ans1['status']) {
    ViewController::echoToList($fields, $ans1['value']);
}?>
</div>
</div>

</div>
<script type="text/javascript">
    if(typeof window.history.pushState == 'function') {
        window.history.pushState({}, "Hide", "./estantes.php");
    }

</script>
</body>
</html>
