<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Prestamos</title>

    <link rel="shortcut icon" href="<?= $ruta_raiz ?>/img/favicon.png">
    <!-- Bootstrap core CSS -->
    <?php include_once $ruta_raiz . "/htmlheader.inc.php"; ?>

    <link rel="stylesheet" type="text/css" media="screen" href="<?= $ruta_raiz . "/estilos/bootstrap.min.css" ?>">
    <script src="<?= $ruta_raiz . "/js/plugin/sweetalert/sweetalert2.all.min.js" ?>"></script>
    <link rel="stylesheet" href="./css/styles.css">
</head>
<body>
    <br/>

    <div class="container-table">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <td colspan="10">
                        <h4><b><i class="glyphicon glyphicon-inbox"></i> Expedientes Solicitados</b></h4>
                    </td>
                </tr>
                <!--<th scope="col">
                    <input type="checkbox" id="btnSelectAll">
                </th>-->
                <th scope="col">Expediente</th>
                <th scope="col">Login solicitante</th>
                <th scope="col">Dependencia solicitante</th>
                <th scope="col">Fecha Solicitud</th>
                <th scope="col">Observaciones</th>
                <th scope="col">Estado</th>
                <th scope="col">Acción</th>
            </thead>
            <tbody id="tableBodyExpedients">
                <? foreach ($expedients as $expedient): ?>
                    <tr>
                        <!--<td>
                            <input type="checkbox" value="" name="" id="">
                        </td>-->
                        <td><?= $expedient["SGD_NUM_EXPEDIENTE"] ?></td>
                        <td><?= $expedient["USUA_LOGIN"] ?></td>
                        <td><?= $expedient["DEPENDENCIA"] ?></td>
                        <td><?= $expedient["SGD_FECHA_SOLICITUD"] ?></td>
                        <td><?= $expedient["OBSERVACIONES"] ?></td>
                        <td><?= $expedient["ESTADO"] ?></td>
                        <td>
                            <button data-expediente="<?= $expedient["SGD_NUM_EXPEDIENTE"] ?>" class="btn btn-link btnCancelRequest">Cancelar solicitud</button>
                        </td>
                    </tr>
                <? endforeach; ?>
                <!-- The information is loaded between AJAX -->                 
            </tbody>
        </table>
    </div>

    <script src="./js/gestionPrestamos.js"></script>
</body>
</html>