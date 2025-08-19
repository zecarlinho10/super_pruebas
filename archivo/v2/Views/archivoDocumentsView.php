<? ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archivo</title>

    <link rel="shortcut icon" href="<?=$ruta_raiz?>/img/favicon.png">

    <!--<script src= $ruta_raiz . "/js/plugin/sweetalert/sweetalert2.all.min.js" ?>"></script>-->

    <script type="text/javascript" src="<?= $ruta_raiz . "/js/jquery.min.js" ?>"></script>

  	<link rel="stylesheet" type="text/css" media="screen" href="<?= $ruta_raiz . "/estilos/bootstrap.min.css" ?>">

	<link href="<?= $ruta_raiz . "/estilos/jquery.dataTables.min.css" ?>" rel="stylesheet">
	<script type="text/javascript" src="<?= $ruta_raiz . "/js/jquery.dataTables.min.js" ?>"></script>
	<script type="text/javascript" src="<?= $ruta_raiz . "/js/dataTables.buttons.min.js" ?>"></script>
	<script type="text/javascript" src="<?= $ruta_raiz . "/js/dataTables.select.min.js" ?>"></script>
    
</head>
<body>
    
    <div class="container-custom bg-white shadow">
      <!-- Nav tabs -->
        <ul class="nav nav-tabs" role="tablist">
            <li role="presentation" class="active item-menu-tab">
                <a href="#forFiling" aria-controls="forFiling" role="tab" data-toggle="tab">Por Archivar</a>
            </li>
            <li role="presentation" class="item-menu-tab">
                <a href="#archived" aria-controls="archived" role="tab" data-toggle="tab">Archivado</a>
            </li>
            <li role="presentation" class="item-menu-tab">
                <a href="#forExclude" aria-controls="forExclude" role="tab" data-toggle="tab">Por Excluir</a>
            </li>
        </ul>

        <br/><br/>

        <!-- Tab panes -->
        <div class="tab-content">

            <div class="row">
                <div class="col-md-6">
                    <div class="col-md-6">
                        <label for="min">Fecha inclusión inicial</label><br/>
                        <input type="date" class="form-control" id="min" name="min"></td>
                    </div>
                    <div class="col-md-6">
                        <label for="max">Fecha inclusión final</label><br/>
                        <input type="date" class="form-control" id="max" name="max">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="">Seleccione la dependencia a la cual pertenece</label>
                    <select name="" id="inputDependencia" class="form-control">
                        <option value="-1">-- TODAS LAS DEPENDENCIAS --</option>
                        <? foreach ($dependencias as $dependencia): ?>
                            <option value="<?= $dependencia["CODIGO"] ?>"><?= $dependencia["NOMBRE"] ?></option>
                        <? endforeach; ?>
                    </select>
                </div>
            </div>

            <br/><br/>

            <div role="tabpanel" class="tab-pane active p-6" id="forFiling">
                <table id="tableDocsForFiling" class="table table-striped" style="width:100%; font-size:15px;">
                    <thead class="thead-dark">
                        <tr>
                            <th>Tipo documento</th>
                            <th>Código</th>
                            <th>Fecha</th>
                            <th>Expediente</th>
                            <th>Fecha Inclusión</th>
                            <th>Tipo Documental</th>
                            <th>Archivar</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Tipo documento</th>
                            <th>Código</th>
                            <th>Fecha</th>
                            <th>Expediente</th>
                            <th>Fecha Inclusión</th>
                            <th>Tipo Documental</th>
                            <th>Archivar</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div role="tabpanel" class="tab-pane p-6" id="archived">
                <table id="tableDocsFiling" class="table table-striped" style="width:100%; font-size:15px;">
                    <thead class="thead-dark">
                        <tr>
                            <th>Tipo documento</th>
                            <th>Código</th>
                            <th>Fecha</th>
                            <th>Expediente</th>
                            <th>Fecha Inclusión</th>
                            <th>Tipo Documental</th>
                            <th>Fecha archivo</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Tipo documento</th>
                            <th>Código</th>
                            <th>Fecha</th>
                            <th>Expediente</th>
                            <th>Fecha Inclusión</th>
                            <th>Tipo Documental</th>
                            <th>Fecha archivo</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <script src="./public/js/globalArchivo.js"></script>
    <script src="./public/js/getParamsURL.js"></script>
    <script src="./public/js/menuTab.js"></script>
    <script src="<?= $ruta_raiz . "/archivo/v2/public/js/dataTablesArchivo.js" ?>"></script>

</body>
</html>