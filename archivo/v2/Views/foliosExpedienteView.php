<? session_start();
if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Folios por Expediente</title>

    <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>

    <link rel="stylesheet" href="<?= $ruta_raiz . "/archivo/v2/public/css/foliosExpediente.css" ?>">
</head>
<body>
    <!-- Container para mostrar los errores -->
    <div id="containerMessagesInfo"></div>

    <div class="alert alert-success alert-dismissible hide" id="messageSuccess" role="alert">
        <strong>Se creó correctamente la unidad de conservación</strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

    <div class="container-custom bg-white shadow">
      <!-- Nav tabs -->
        <ul class="nav nav-tabs" role="tablist">
            <li role="presentation" class="active">
                <a href="#listFoliosExp" aria-controls="listFoliosExp" role="tab" data-toggle="tab">Unidades de Conservación</a>
            </li>
            <li role="presentation">
                <a href="#listUnitConservation" aria-controls="listUnitConservation" role="tab" data-toggle="tab">Crear Unidad Conservación</a>
            </li>
        </ul>

        <!-- Tab panes -->
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active p-6" id="listFoliosExp">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Unidad de conservación</th>
                            <th scope="col">Cantidad de folios</th>
                            <th scope="col">Cantidad carpetas por tipo caja</th>
                        </tr>
                    </thead>
                    <tbody id="tableBodyUnitConservation">
                        
                    </tbody>
                </table>
            </div>

            <div role="tabpanel" class="tab-pane p-6" id="listUnitConservation">
                <form method="post" id="formNewUnitConservation">
                    <label for="inputNameUnit">Nombre Unidad de Conservación</label>
                    <input type="text" name="nameUnitConservation" class="form-control input-new-conservation-unit" placeholder="Ingrese el nombre de la unidad de conservación" id="inputNameUnit">

                    <br/>
                    <label for="inputNumberFolios">Número de folios</label>
                    <input type="number" id="inputNumberFolios" class="form-control input-new-conservation-unit" placeholder="Ingrese el número de folios" id="inputNumberFolios">

                    <? foreach ($typeBoxes as $typeBox): ?>
                        <br/>
                        <label for="inputTipoCarpeta<?= $typeBox["TIPO"] ?>">Tipo de caja <?= $typeBox["TIPO"] ?></label>
                        <input type-box="<?= $typeBox["TIPO"] ?>" type="number" name="inputTypeBox" id="inputTipoCarpeta<?= $typeBox["TIPO"] ?>" placeholder="Ingrese la cantidad de capertas que caben en caja tipo <?= $typeBox["TIPO"] ?>" class="form-control input-new-conservation-unit">
                    <? endforeach ?>


                    <center>
                        <div class="loader hide" id="loaderUnit"></div>
                    </center>
                    <button type="submit" id="btnCreateConservationUnit" class="btn btn-success btn-block mt-2">Crear</button>
                </form>

            </div>
        </div>
    </div>

    <script src="<?= $ruta_raiz . "/archivo/v2/public/js/tipoCarpeta.js" ?>"></script>

</body>
</html>