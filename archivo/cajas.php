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
$estanteObj = new Estante($db);
$caja = new Caja($db);
//$id = $edificio->insert('Bodega 1', 1, "ARCHIVO", 1, 11, 1);
$buttonlabel = 'Crear';
$error_msg = null;
/*Creación y edición de nuevos registros*/
if (!empty($_POST)) {
    if (
        isset($_POST['nombre']) && !is_null($_POST['nombre']) &&
        isset($_POST['tipo_caja']) && !is_null($_POST['tipo_caja']) &&
        isset($_POST['estante']) && !is_null($_POST['estante']) &&
        isset($_POST['cara']) && !is_null($_POST['cara']) &&
        isset($_POST['entrepanio']) && !is_null($_POST['entrepanio']) &&
        !isset($_POST['modificar']) && is_null($_POST['modificar'])
    ) {
        $is_valid = $estanteObj->isValidSpace($_POST['estante'], $_POST['entrepanio'], $_POST['cara']);
        if ($is_valid['status']) {
            $answer = $caja->insert($_POST['nombre'], $_POST['tipo_caja'], $_POST['estante'], $_POST['cara'], $_POST['entrepanio']);
            if (!$answer['status']) {
                $error_msg = $answer['value'];
            }
        } else {
                $error_msg = $is_valid['value'];
        }
    }
    if (
        isset($_POST['id']) && !is_null($_POST['id']) &&
        isset($_POST['nombre']) && !is_null($_POST['nombre']) &&
        isset($_POST['tipo_caja']) && !is_null($_POST['tipo_caja']) &&
        isset($_POST['estante']) && !is_null($_POST['estante']) &&
        isset($_POST['cara']) && !is_null($_POST['cara']) &&
        isset($_POST['entrepanio']) && !is_null($_POST['entrepanio']) &&
        isset($_POST['modificar']) && !is_null($_POST['modificar'])
    ) {
        $is_valid = $estanteObj->isValidSpace($_POST['estante'], $_POST['entrepanio'], $_POST['cara']);
        if ($is_valid['status']) {
            $answer = $caja->update($_POST['id'], $_POST['nombre'], $_POST['tipo_caja'], $_POST['estante'], $_POST['cara'], $_POST['entrepanio']);
            if (!$answer['status']) {
                $error_msg = $answer['value'];
            }
        } else {
            $error_msg = $is_valid['value'];
        }
    }
}
/*Precargar la información de un registgro previo, para edición y eliminación*/
if (!empty($_GET) && isset($_GET['id']) && !is_null($_GET['id'])) {
    $buttonlabel = 'Guardar';
    if (is_null($_GET['eliminar'])) {
        $rs = $caja->getById($_GET['id']);
        if ($rs['status']) {
            $rs = $rs['value'];
            $nombre = $rs['NOMBRE'];
            $tipo_caja = $rs['TIPO_CAJA'];
            $estante = $rs['ESTANTE_ID'];
            $cara = $rs['CARA'];
            $entrepanio = $rs['ENTREPANIO'];
            $id_row = $rs['ID'];
        } else {
            $error_msg = $answer['value'];
        }
    } else {
    /*Se realiza la eliminación de los*/
        if ($_GET['eliminar'] == substr(md5($_GET['id']), 7, 5)) {
            $buttonlabel = 'Crear';
            $answer = $caja->delete($_GET['id']);
            if (!$answer['status']) {
                $error_msg = $answer['value'];
            }
        } else {
            $error_msg = 'No es posible eliminar el estante';
        }
    }
}
if (!empty($_GET) && isset($_GET['estante']) && !is_null($_GET['estante'])) {
    $estante = $_GET['estante'];
    ;
    ;
    ;
    $ans1 = $caja->getAll($_GET['estante']);
} else {
    $ans1 = $caja->getAll();
}

$fields = array('Accion' => false,
                'Nombre Caja' => 'NOMBRE',
                'Tipo Caja' => 'TIPO_CAJA',
                'Estante' => 'NAME',
                'Cara' => 'CARASL',
                'N. Entrapaño/Bandeja' => 'ENTREPANIO');


$htmlSelectEstante = $estanteObj->getMenuList()->getMenu2('estante', $estante, true, false, false, 'id="estante" class="form-control"');

?>
<html>
<head>
<?php include_once "$ruta_raiz/htmlheader.inc.php";?>
</head>
<body>
<div class="container">
<div class='row'>
<center>
<h1>Administrador de Cajas</h1>
</center>
</div>
<div class='row'>
<form class="form-inline" method='POST'>
<div class='row'>
<?php if (!empty($_GET) && isset($_GET['id']) && !is_null($_GET['id'])) {?>
  <input type="hidden" name="id" value='<?=$id_row;?>'>
  <input type="hidden" name="modificar" value='1'>
<?php }?>
<div class="form-group col-sm-2">
         <label for="nombreCaja">Id. caja</label>
  <input type="text" class="form-control " id="nombreCaja" name="nombre" value='<?=$nombre;?>'>
</div>
<div class="form-group col-sm-2">
  <label for="tipo_caja">Tipo Caja</label>
  <input type="text" class="form-control " id="modulo" name="tipo_caja" value='<?=$tipo_caja;?>'>
</div>
<div class="form-group col-sm-3">
  <label for="edificio">Nombre del Estante-Modulo</label>
  <?=$htmlSelectEstante;?>
</div>

<div class="form-group col-sm-2">
  <label for="cara">Cara del estante</label>
  <select name='cara' id='cara' class="form-control">
  <option value=1 <?php echo ($cara == 1 ? 'selected' : '' );?>>Cara A</option>
  <option value=2 <?php echo ($cara == 2 ? 'selected' : '' );?>>Cara B</option>
  </select>
</div>


<div class="form-group col-sm-2">
  <label for="entrepanio">N. Entrepaño o Bandeja</label>
  <input type="number" class="form-control " id="entrepanios" name="entrepanio" value='<?=$entrepanio;?>'>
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
        window.history.pushState({}, "Hide", "./cajas.php");
    }

</script>
</body>
</html>
