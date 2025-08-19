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
include_once "$ruta_raiz/archivo/view/ViewController.php";
$db   = new ConnectionHandler("$ruta_raiz");
//$db->conn->debug = true;
$edificio = new Edificio($db);
//$id = $edificio->insert('Bodega 1', 1, "ARCHIVO", 1, 11, 1);
$buttonlabel = 'Crear';
$error_msg = null;
/*Creación y edición de nuevos registros*/
if (!empty($_POST)) {
    if (
        isset($_POST['bodega']) && !is_null($_POST['bodega']) &&
        isset($_POST['tipo']) && !is_null($_POST['tipo']) &&
        isset($_POST['edificio']) && !is_null($_POST['edificio']) &&
        isset($_POST['piso']) && !is_null($_POST['piso']) &&
        isset($_POST['departamento']) && !is_null($_POST['departamento']) &&
        isset($_POST['municipio']) && !is_null($_POST['municipio']) &&
        !isset($_POST['modificar']) && is_null($_POST['modificar'])
    ) {
        $answer = $edificio->insert($_POST['bodega'], $_POST['tipo'], $_POST['edificio'], $_POST['piso'], $_POST['departamento'], $_POST['municipio']);
        if (!$answer['status']) {
            $error_msg = $answer['value'];
        }
    }
    if (
        isset($_POST['id']) && !is_null($_POST['id']) &&
        isset($_POST['bodega']) && !is_null($_POST['bodega']) &&
        isset($_POST['tipo']) && !is_null($_POST['tipo']) &&
        isset($_POST['edificio']) && !is_null($_POST['edificio']) &&
        isset($_POST['piso']) && !is_null($_POST['piso']) &&
        isset($_POST['departamento']) && !is_null($_POST['departamento']) &&
        isset($_POST['municipio']) && !is_null($_POST['municipio']) &&
        isset($_POST['modificar']) && !is_null($_POST['modificar'])
    ) {
        $answer = $edificio->update($_POST['id'], $_POST['bodega'], $_POST['tipo'], $_POST['edificio'], $_POST['piso'], $_POST['departamento'], $_POST['municipio']);
        if (!$answer['status']) {
            $error_msg = $answer['value'];
        }
    }
}
/*Precargar la información de un registgro previo, para edición y eliminación*/
if (!empty($_GET) && isset($_GET['id']) && !is_null($_GET['id'])) {
    $buttonlabel = 'Guardar';
    if (is_null($_GET['eliminar'])) {
        $rs = $edificio->getById($_GET['id']);
        if ($rs['status']) {
            $rs = $rs['value'];
            $nombreBodega = $rs['NOMBRE_ARCHIVO'];
            $tipo = $rs['TIPO_ARCHIVO'];
            $nombreEdifico = $rs['NOMBRE_EDIFICIO'];
            $numeroPiso = $rs['NUMERO_PISO'];
            $dptolabel = $rs['DPTO_NOMB'];
            $departamento = $rs['DPTO_CODI'];
            $munilabel = $rs['MUNI_NOMB'];
            $municipio = $rs['MUNI_CODI'];
            $id_row = $rs['ID'];
        } else {
            $error_msg = $answer['value'];
        }
    } else {
    /*Se realiza la eliminación de los*/
        if ($_GET['eliminar'] == substr(md5($_GET['id']), 7, 5)) {
            $buttonlabel = 'Crear';
            $answer = $edificio->delete($_GET['id']);
            if (!$answer['status']) {
                $error_msg = $answer['value'];
            }
        } else {
            $error_msg = 'No es posible eliminar el edificio';
        }
    }
}
$ans1 = $edificio->getAll();
$fields = array('Accion' => false,
                'Nombre Bodega' => 'NOMBRE_ARCHIVO',
                'Tipo de Archivo' => 'T_ARCHIVO',
                'Nombre del edificio' => 'NOMBRE_EDIFICIO',
                'Número del piso' => 'NUMERO_PISO',
                'Departamento' => 'DPTO_NOMB',
                'Municipio' => 'MUNI_NOMB',
                'Estantes' => array('nombre' => 'ESTANTES','especial' => "./estantes.php?edificio="),
                'Dependencias Relacionadas' => 'DEPENDENCIAS');

?>
<html>
<head>
<?php include_once "$ruta_raiz/htmlheader.inc.php";?>
</head>
<body>
<div class="container">
<div class='row'>
<center>
<h1>Administrador de Bodegas y Edificios</h1>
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
  <label for="nombreBodega">Nombre del Archivo o bodega</label>
  <input type="text" class="form-control" id="nombreBodega" name="bodega" value='<?=$nombreBodega;?>'>
</div>

<div class="form-group col-sm-2">
  <label for="tipo">Tipo de Archivo</label>
  <select name='tipo' id='tipo' class="form-control">
  <option value=1 <?php echo ($tipo == 1 ? 'selected' : '' );?>>Archivo de gestión</option>
  <option value=2 <?php echo ($tipo == 2 ? 'selected' : '' );?>>Archivo Central</option>
  <option value=3 <?php echo ($tipo == 3 ? 'selected' : '' );?>>Archivo Historico</option>
  </select>
</div>
<div class="form-group col-sm-2">
  <label for="nombreEdificio">Nombre del Edificio</label>
  <input type="text" class="form-control " id="nombreEdificio" name="edificio" value='<?=$nombreEdifico;?>'>
</div>
<div class="form-group col-sm-2">
  <label for="piso">Número de piso</label>
  <input type="number" class="form-control " id="piso" name="piso" value='<?=$numeroPiso;?>'>
</div>
<div class="form-group col-sm-2">
  <label for="departamento">Departamento</label>
  <input type="text" class="form-control " id="departamento" name="dptolabel" value='<?=(isset($dptolabel) ? $dptolabel : "D.C.");?>'>
  <input type="hidden" name='departamento' value='<?=(isset($departamento) ? $departamento : "11");?>'>
</div>
<div class="form-group col-sm-1">
  <label for="municipio">Municipio</label>
  <input type="text" class="form-control " id="municipio" name="munilabel" value='<?=(isset($munilabel) ? $munilabel : "BOGOTÁ");?>'>
  <input type="hidden" name='municipio' value='<?=(isset($municipio) ? $municipio : "1");?>'>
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
<?php ViewController::echoToList($fields, $ans1['value']);?>
</div>
</div>

</div>
<script type="text/javascript">
    if(typeof window.history.pushState == 'function') {
        window.history.pushState({}, "Hide", "./edificios.php");
    }
    $(document).ready(function() {
    $("body").on("keyup", 'input[name$="munilabel"], input[name$="dptolabel"]', function(){
        if($(this).attr('autocomplete') === undefined){
            addAutocomple(this);
        };
    });
    function addAutocomple(element){
        var accion = $(element).attr('name');
        var actionSend = 'dep';

        if(accion=='dptolabel'){
            actionSend ='dep';
        }
        if(accion=='munilabel'){
            actionSend ='muni';
        }
        $(element).autocomplete({
            source: function (request, response) {
              if(accion=="munilabel"  && $('input[name$="departamento"]').val()==0 ){
                  alert("Debe seleccionar primero un Departamento de manera correcta.");
                  $('input[name$="dptolabel"]').focus();
              }
                $.ajax({
                    url      : "../radicacion/ajax_buscarDivipola.php",
                    dataType : "json",
                    type     : 'POST',
                    maxRows  : 12,
                    data: {
                        'action': actionSend,
                        'search': request.term,
                        'muni'  : $('input[name$="munilabel"]').val(),
                        'dep'   : $('input[name$="dptolabel"]').val(),
                        'pais'  : 'Colombia'
                    },
                    success: function (data) {

                        response($.map( data, function( item ) {
                            return {
                                label: item.NOMBRE,
                                id   : item.CODIGO
                            }

                        }));
                        if(accion=="dptolabel"){
                         $('input[name$="departamento"]').val('0');
                         $('input[name$="dptolabel"]').parent().removeClass('state-success').addClass('state-error');
                        }
                        if(accion=="munilabel"){
                         $('input[name$="municipio"]').val('0');
                         $('input[name$="munilabel"]').parent().removeClass('state-success').addClass('state-error');
                        }


                        $('.ui-autocomplete-input').removeClass('ui-autocomplete-loading');
                    }

                });
            },
            minLength: 1,
            select   : function(event, ui) {
                var setempty    = actionSend;
                var namehiddent = 'departamento';
                if(actionSend=='muni'){
                    namehiddent = 'municipio';
                }
                var nameinput = $(this).attr('name');
                $("input[name=" + namehiddent + "]").val(ui.item.id);
                switch(setempty) {
                    case 'muni':
                        $('input[name$="munilabel"]').parent().removeClass('state-error').addClass('state-success');
                        break;
                    case 'dep':
                        $('input[name$="munilabel"]').val('');
                        $('input[name$="municipio"]').val('');
                        $('input[name$="dptolabel"]').parent().removeClass('state-error').addClass('state-success');
                        $('input[name$="munilabel"]').focus();
                        break;
                }
            }
        });
    }
        });
</script>
</body>
</html>
