<?php
session_start();
$ruta_raiz = "..";

if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");

include_once    ("$ruta_raiz/include/db/ConnectionHandler.php");
include_once    ("$ruta_raiz/include/tx/Historico.php");
include_once    ("$ruta_raiz/include/tx/Prestamo.php");

$db = new ConnectionHandler($ruta_raiz);
$historico = new Historico($db);
$prestamo = new Prestamo($db);


$krd          = $_SESSION["krd"];
$dependencia  = $_SESSION["dependencia"];
$usua_doc     = $_SESSION["usua_doc"];
$codusuario   = $_SESSION["codusuario"];
$tip3Nombre   = $_SESSION["tip3Nombre"];
$tip3desc     = $_SESSION["tip3desc"];
$tip3img      = $_SESSION["tip3img"];
$lonRadicado  = $_SESSION["lonRadicado"] ;
$lonExpediente  = $_SESSION["lonExpediente"];

// Permiso para poder editar la fecha de vencimiento de prestamo;
$perm_fecha_venc_prestamo = $_SESSION["perm_fecha_venc_prestamo"];

$errors = array();
$_SESSION["updated"] = false;

if (!empty($_POST)) {

    $idPrestamo = $_GET["idPrestamo"];
    $radicado = $_GET["numRad"];
    $dep = $_GET["dependencia"];
    $newFechVenc = $_POST["newFechVenc"];

    if ($perm_fecha_venc_prestamo == 2){
        if(!$prestamo->existePrestamo($idPrestamo)){
            addError("El prestamo no existe");
        }
    
        if (empty($newFechVenc)){
            addError("Se debe seleccionar una fecha");
        }
    
        if (empty($errors)){
            $result = $prestamo->actualizarFechaVenc($newFechVenc, $idPrestamo, $radicado, $dep);
            if ($result == 200){
                $_SESSION["updated"] = true;
            }
        }
    } else {
        addError("No tienes permiso para realizar está acción");
    }
}

// Se adicionan los errores encontrados
function addError($message){
    global $errors;
    $errors[] = $message;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Fecha Vencimiento</title>

    <!-- Bootstrap core CSS -->
    <?php include_once "../htmlheader.inc.php"; ?>

    <!--Necesario para hacer visible el calendario -->
    <script src="<?= $ruta_raiz ?>/js/popcalendar.js"></script>
</head>
<body>

    <!-- Se recorre los errores que se reconozcan -->
    <?php if(!empty($errors)): ?>
        <?php foreach ($errors as $value): ?>
            <div class="alert alert-danger alert-dismissible show" role="alert">
                <strong>Error! </strong> <?= $value ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- (Si) no ha sido actualizado ningún prestamo se muestra el formulario para actualizar -->
    <?php if(!$_SESSION["updated"]): ?>
        <form class="smart-form" method="POST">
            <table class="table table-bordered">
                <tr bgcolor="white">
                    <td style="margin-top: 3rem;">
                        Nueva Fecha de Vencimiento <br/>
                        <label class="input">
                            <i class="icon-append fa fa-calendar"></i>
                            <input id="newDate" autocomplete="off" type="text" placeholder="Seleccione la Fecha (aaaa-mm-dd)" name="newFechVenc">
                        </label>
                    </td>
                </tr>
            </table>			
            
            <div style="margin-top: 2rem;">
                <center>
                    <button class="btn btn-default" id="btnClose" style="margin-right: 1.5rem;">Cancelar</button>
                    <button type="submit" class="btn btn-primary" style="margin-left: 1.5rem;">Cambiar Fecha</button> 
                </center>  
            </div> 
        </form>
    <?php else: ?>
        <div class="alert alert-success alert-dismissible" role="alert">
            <strong>Actualización correcta</strong> Se actualizó correctamente la fecha de vencimiento
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <div style="margin-top: 2rem;">
            <center>
                <button class="btn btn-default" id="btnClose" style="margin-right: 1.5rem;">Salir</button>
            </center>  
        </div>
    <?php endif; ?>

    <script>

        document.getElementById('btnClose').addEventListener('click', () => {
            opener.location.reload()
            window.close()
        })

        $('#newDate').datepicker({
			dateFormat : 'yy-mm-dd',
			prevText : '<i class="fa fa-chevron-left"></i>',
			nextText : '<i class="fa fa-chevron-right"></i>',
			onSelect : function(selectedDate) {
			}
		});
    </script>

</body>
</html>