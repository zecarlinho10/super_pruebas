<?
session_start();
if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archivo Expediente</title>

    <link rel="shortcut icon" href="<?=$ruta_raiz?>/img/favicon.png">
    <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>

    <script src="<?= $ruta_raiz . "/js/plugin/sweetalert/sweetalert2.all.min.js" ?>"></script>

    <link rel="stylesheet" href="<?= $ruta_raiz . "/archivo/v2/public/css/foliosExpediente.css" ?>">
    <link rel="stylesheet" href="<?= $ruta_raiz . "/archivo/v2/public/css/archivoExpediente.css" ?>">

    <script src="<?= $ruta_raiz . "/archivo/v2/public/js/dataTable.js" ?>"></script>
</head>
<body>
    <div id="containerMessageError"></div>
    <div id="containerMessageSuccess"></div>


    <div class="container-title shadow p-2">
        <?= $typeDoc ?> No. <b><?= $numDocument ?></b> Perteneciente al expediente No. <b><?= $numExpediente ?></b>
        <a href="javascript:void(0)" id="btnShowSticker">
            <img src="<?= $ruta_raiz . "/img/icono_radicar.png" ?>" alt="">
        </a>
    </div>

    <div class="container-info bg-white p-2 hide" id="containerInfoFolder">

        <div class="row">

            <div class="col-md-6 fs-18 info-location">
                <p class="pl-13">Unidad de Conservación: <span id="infoConservationUnitName">--/--</span></p>
            </div>  

            <div class="col-md-3 fs-18 info-location">
                Fecha inicial: <span id="infoDateInitialDoc">--/--</span>
            </div>

            <div class="col-md-3 fs-18 info-location">
                Fecha final: <span id="infoDateFinalDoc">--/--</span>
            </div>
        </div>

        <br/><br/>

       <div class="row">
            <div class="col-md-6 fs-18 info-location">
                <img src="<?= $ruta_raiz . "/archivo/v2/public/img/folder.gif" ?>" alt="Imagen Carpeta"><span>Carpeta No.<span id="infoFolderTomo">--/--</span></span>
                <img src="<?= $ruta_raiz . "/img/icono_radicar.png" ?>" alt="Sticker carpeta" height="16" width="25" class="imgSticker" title="Ver Sticker"> <span>//</span>
                <img src="<?= $ruta_raiz . "/archivo/v2/public/img/caja.png" ?>" alt="Imagen Caja" width="25" height="25"><span>Caja No.<span id="infoBoxCode">--/--</span></span>
                <img id="btnShowStickerBox" src="<?= $ruta_raiz . "/img/icono_radicar.png" ?>" alt="Sticker caja" height="16" width="25" class="imgSticker" title="Ver Sticker">
            </div>

            <div class="col-md-3 fs-18 info-location">
                Total de folios:  <span id="infoTotalFoliosFolder">--/--</span>/<span id="infoTotalFoliosConservationUnit">00</span>
            </div>

            <div class="col-md-3 fs-18 info-location">
                Total de folios seleccionados: <span id="countFolios" class="folios-selected">0</span>
            </div>
       </div>
    </div>


    <div class="container-custom p-2 text-center" id="containerNoFolderCreated">
        <p>NO SE HA CREADO EL PRIMER TOMO DEL EXPEDIENTE</p>
        <button class="btn btn-primary" id="btnShowModalNewFolder">Crear carpeta</button>
    </div>

    
<!-- Tabla para visualizacion de niveles y cod padre -->

<div class="container-custom hide" id="containerListDocuments">
    <form name=form1 id=form1 style='width:auto'>
        <section id="widget-grid" style='width:auto'>
            <div class="row"style='width:auto' >
                <article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="jarviswidget jarviswidget-color-darken" id="wid-id-0" data-widget-editbutton="false">
                        <header class="header-table">
                            Documentos
                        </header>
                        <div>
                            <div class="widget-body no-padding">
                                <div class="widget-body-toolbar"> <!-- Barra de busqueda -->
                                    <div style="position:absolute; left: 440px; top:5px;" id="selectorAccion" hidden>
                                        <span class="smart-form">
                                            <label class="select" style="width:230px">
                                            <select id="AccionCaliope" name="AccionCaliope" size="1" aria-controls="dt_basic">
                                            <option value="0" selected="selected">Escoja una accion...</option>
                                            <option value="1">Incluir en carpeta</option>
                                            </select>
                                        </span>
                                    </div>
                                </div>
                                <table id="dt_basic" class="table table-bordered table-hover dataTable no-footer smart-form">
                                    <thead>
                                        <tr>
                                            <th class="sorting_1">
                                                <label class="checkbox">
                                                <input type="checkbox" onclick="markAll();" value="checkAll" name="checkAll" id="checkAll"> 
                                                <i></i>
                                                </label>
                                            </th>
                                            <th>Tipo de documento</th>
                                            <th>Documento</th>
                                            <th>Fecha documento</th>
                                            <th>Folios</th>
                                            <th>Asunto</th>
                                        </tr>
                                    </thead>
                                    <tbody id ="tbl_arch_body" >
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </section>
    </form> 
</div>

<!-- Modal    |   First Folder --> 
<div class="modal" id="modalFirstFolder" tabindex="-1" role="dialog" aria-labelledby="modalConfirmarBLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header modal-header-danger" >
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h3>
                    <i class="glyphicon glyphicon-warning-sign"></i> 
                    <label class="modal-title" id="modalBorrarTitulo">Confirmar creación</label>
                </h3> 
            </div>
            <div class="modal-body fs-18">
                Al parecer el expediente no tiene carpetas actualmente. ¿Quiere crear una carpeta nueva para incluir documentos?

                <br/><br/>

                <form action="" method="post">

                    <label for="inputCode">Código de la carpeta</label>
                    <input type="text" id="inputCodeFolder" placeholder="Ingrese el código de la carpeta" class="form-control">

                    <br/>

                    <label for="inputUnitConservationNewFolder">Unidad de Conservación:</label>
                    <select name="" id="inputUnitConservationNewFolder" class="form-control">
                        <!-- The data is loaded with AJAX -->
                    </select>
                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" id="btnCreateFirstFolder" class="btn btn-success" data-dismiss="modal">Crear carpeta</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal  |  New folder --> 
<div class="modal" id="modalNewFolder" tabindex="-1" role="dialog" aria-labelledby="modalConfirmarBLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header modal-header-danger" >
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h3>
                    <i class="glyphicon glyphicon-warning-sign"></i> 
                    <label class="modal-title" id="modalBorrarTitulo">Confirmar creación</label>
                </h3> 
            </div>
            <div class="modal-body fs-18">
                <form action="" method="post">

                    <label for="inputNewFolderCode">Código de la carpeta</label>
                    <input type="text" id="inputNewFolderCode" placeholder="Ingrese el código de la carpeta" class="form-control">

                    <br/>

                    <label for="inputUnitConservation">Unidad de Conservación:</label>
                    <select name="" id="inputUnitConservation" class="form-control">
                        <!-- The data is loaded with AJAX -->
                    </select>
                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" id="btnCreateNewFolder" class="btn btn-success" data-dismiss="modal">Crear carpeta</button>
            </div>
        </div>
    </div>
</div>


<script src="<?= $ruta_raiz . "/archivo/v2/public/js/global.js" ?>"></script>
<script src="<?= $ruta_raiz . "/archivo/v2/public/js/getParamsURL.js" ?>"></script>

<script src="<?= $ruta_raiz . "/archivo/v2/public/js/TableRow.js" ?>"></script>
<script src="<?= $ruta_raiz . "/archivo/v2/public/js/TableColumnDoc.js" ?>"></script>

<script src="<?= $ruta_raiz . "/archivo/v2/public/js/showDocuments.js" ?>"></script>
<script src="<?= $ruta_raiz . "/archivo/v2/public/js/infoFolder.js" ?>"></script>
<script src="<?= $ruta_raiz . "/archivo/v2/public/js/archivo.js" ?>"></script>


</body>
</html>
