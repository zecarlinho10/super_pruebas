<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prestamo Expedientes</title>

    <link rel="shortcut icon" href="<?= $ruta_raiz ?>/img/favicon.png">
    <!-- Bootstrap core CSS -->
    <?php include_once $ruta_raiz . "/htmlheader.inc.php"; ?>

    <link rel="stylesheet" type="text/css" media="screen" href="<?= $ruta_raiz . "/estilos/bootstrap.min.css" ?>">
    <script src="<?= $ruta_raiz . "/js/plugin/sweetalert/sweetalert2.all.min.js" ?>"></script>
    <link rel="stylesheet" href="./css/styles.css">

</head>
<body>
    <br><br>
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
		<div class="jarviswidget jarviswidget-color-darken" id="wid-id-0" data-widget-editbutton="false">
			<header><b>PRESTAMO DE EXPEDIENTES</b></header>
			<div>
                <form id="formFilterExpedients">
                    <div class="widget-body no-padding">
                        <table class='table table-striped table-hover'>
                            <tr>
                                <td>Expediente</td>
                                <td>
                                    <input id="inputExpedient" type="text" name="inputNumExpedient" class="form-control" placeholder="Ingrese el número del expediente">
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Dependencia
                                </td>
                                <td>
                                    <select id="inputDependencias" name="inputDependencia" class="form-control">
                                        <option value="">-- TODAS LAS DEPENDENCIAS --</option>
                                        <? foreach ($resultDependencias as $dependencia): ?>
                                            <option value="<?= $dependencia["CODIGO"] ?>"><?= $dependencia["NOMBRE"] ?></option>
                                        <? endforeach; ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>Usuario</td>
                                <td>
                                    <select id="inputUsers" name="inputUserExpedient" class="form-control">
                                        <option value="">-- TODOS LOS USUARIOS --</option>
                                        <? foreach($resultUsers as $user): ?>
                                            <option value="<?= $user["USUA_LOGIN"] ?>"><?= $user["USUA_NOMB"] ?></option>
                                        <? endforeach; ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>Fecha inicial</td>
                                <td>
                                    <input id="inputDateInitial" type="date" name="dateInitial" class="form-control">
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Fecha final
                                </td>
                                <td>
                                    <input id="inputDateFinal" type="date" name="dateFinal" class="form-control">
                                </td>
                            </tr>
                        </table>
                    </div>

                    <br>
                    <div align="right">
                        <button type="submit" class="btn btn-primary" align="right">
                        <span class="glyphicon glyphicon-search"></span> Buscar</button>
                    </div>
                    <br>
                </form>
			</div>
        </div>
    </dvi>
 
    <br/>

    <div class="container-table" id="container-table">
    </div>
    <div class="container-table">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <td colspan="4">
                        <h4><b><i class="glyphicon glyphicon-inbox"></i> Expedientes</b></h4>
                    </td>
                    <td colspan="3" class="text-right">
                        <button id="btnRequestPhysicalFile" class="btn btn-link">Solicitar físico</button>
                    </td>
                </tr>
                <th scope="col">
                    <input type="checkbox" id="btnSelectAll">
                </th>
                <th scope="col">Expediente</th>
                <th scope="col">Nombre</th>
                <th scope="col">Serie/Subserie</th>
                <th scope="col">Dependencia</th>
                <th scope="col">Usuario</th>
                <th scope="col">Estado</th>
            </thead>
            <tbody id="tableBodyExpedients">
                <!-- The information is loaded between AJAX -->                 
            </tbody>
        </table>
        <div class="adjust text-center hide" id="loaderExpedients">
            <div class="loader2"></div>
            <strong>Cargando...</strong>
        </div>
    </div>


    <!-- Modal    |   First Folder --> 
    <div class="modal" id="modalRequestExpedient" tabindex="-1" role="dialog" aria-labelledby="modalConfirmarBLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header modal-header-danger" >
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h3>
                        <i class="glyphicon glyphicon-link"></i> 
                        <label class="modal-title" id="modalBorrarTitulo">Reservar expedientes</label>
                    </h3> 
                </div>
                <div class="modal-body fs-18">

                    <table class="table table-striped">
                        <tbody class="tableBodyInfoRequestModal">
                            <tr>
                                <td>Expedientes</td>
                                <td id="infoExpedientsModal"></td>
                            </tr>
                            <tr>
                                <td>Login</td>
                                <td><?= $_SESSION['usua_nomb'] ?></td>
                            </tr>
                            <tr>
                                <td>Dependencia</td>
                                <td><?= $_SESSION["dependencia"] ?></td>
                            </tr>
                            <tr>
                                <td>Fecha solicitud</td>
                                <td><?= date('Y-m-d') ?></td>
                            </tr>
                            <tr>
                                <td>Acción</td>
                                <td>Solicitar</td>
                            </tr>
                            <tr>
                                <td>Observaciones</td>
                                <td>
                                    <textarea required id="observacionesReserva" rows="10" class="form-control" placeholder="Ingrese las observaciones"></textarea>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" id="btnModalRequestExpedient" class="btn btn-primary" data-dismiss="modal">Solicitar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="./js/filterExpedients.js"></script>
</body>
</html>
