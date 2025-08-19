<link href="<?=$ruta_raiz?>/estilos/modal.colors.css" rel="stylesheet">
<script src="<?=$ruta_raiz?>/archivo/gestion/js/tablaHistorico.js"></script>

<?php
// $tipoObj = $_SESSION["tipo_obj"];
?>

<div class="modal fade" id="ModalHistorico" tabindex="-1" role="dialog" aria-labelledby="nuevacajaModal" aria-hidden="true">
        <div class="modal-dialog" style="width:95%;"  role="document">
            <div class="modal-content">
                <div class="modal-header modal-header-primary"">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h3><i class="glyphicon glyphicon-info-sign"></i> 
                    <label class="modal-title" id="modalInfoTitulo"> Histórico de <?=$tipoObj?> </label></h3> 
                </div>
                <div class="modal-body" style='width:auto'>
                    <div id=text_info>
                    
                        <label id=info_caja>
                        Hola mundo
                        </label>
                    
                    </div>                 
                    <!-- NEW WIDGET START -->
                    <article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">

                        <!-- Widget ID (each widget will need unique ID)-->
                        <div class="jarviswidget jarviswidget-color-darken" id="wid-id-0" data-widget-editbutton="false">
                        <header id="header_table" style="text-align: center;"> </header>
                        <!-- widget div-->
                        <div>
                            <!-- widget content -->
                            <div class="widget-body no-padding">
                                    <div class="widget-body-toolbar"> <!-- Barra de busqueda -->
                                        <div style="position:absolute; left: 440; top:5;" id="selectorAccion" hidden> <!-- Selector -->
                                            <span class="smart-form">
                                                <label class="select" style="width:230px">
                                                <select id="AccionCaliope" name="AccionCaliope" size="1" aria-controls="dt_basic" onchange="accionSeleccion()">
                                                <option value="0" selected="selected">Escoja una accion...</option>
                                                <!-- <option value="1">Modificar</option>
                                                <option value="2">Borrar</option> -->
                                                </select>
                                            </span>
                                        </div>
                                    </div>
                                <table id="dt_basic" class="table table-condensed table-striped table-hover smart-form">
                                    <thead>
                                        <tr id = "head_history">
                                            <script>
                                            getHeader();
                                            </script>
                                            <!-- LEEME: Insertar por medio de jQuery $("#head-history").append(tHead);  
                                                donde tHead = `<th>Col 1</th>
                                                                <th>Col 2</th>`-->
                                        </tr>
                                    </thead>
                                    <tbody id ="rows_history" >
                                        <!-- LEEME: Insertar por medio de jQuery:
                                            data.forEach(element => { // data viene de un ajax
                                            let row=`
                                            <tr id=rows_list_history>
                                                <td>${element.NOMBRE_ATRIBUTO}</td>
                                                <td>${element.NOMBRE_ATRIBUTO2}</td>  
                                            </tr>
                                            `
                                            $("#rows_history").append(row);  -->
                                    </tbody>
                                </table>
                            </div>
                            <!-- end widget content -->
                    </article>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>