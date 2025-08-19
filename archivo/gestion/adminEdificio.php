<?php
session_start();
$ruta_raiz = "../..";

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$dependencia = $_SESSION["dependencia"];
$codusuario = $_SESSION["codusuario"];

define('ADODB_ASSOC_CASE', 1);

include_once "$ruta_raiz/include/db/ConnectionHandler.php";
include("$ruta_raiz/include/tx/Archivo.php");
$db = new ConnectionHandler("$ruta_raiz");
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
// include "$ruta_raiz/tx/txOrfeo.php";

		?>  
        <html>
        <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Administrador de edificios</title>
        <link rel="shortcut icon" href="<?=$ruta_raiz?>/img/favicon.png">
        <?php include_once "$ruta_raiz/htmlheader.inc.php";?>
        <!-- <link rel="stylesheet" href="../../estilos/orfeo.css"> -->
        <!-- <script language="JavaScript" src="../../js/formchek.js"></script> -->
        <!-- <script src="../../dist/js/jquery-3.4.1.js"></script> -->
        <link href="<?=$ruta_raiz?>/estilos/bootstrap.min.css" rel="stylesheet">
        <link href="<?=$ruta_raiz?>/estilos/modal.colors.css" rel="stylesheet">
        <script src="<?=$ruta_raiz?>/archivo/gestion/js/tablaArchivo.js"></script>
        <script src="<?=$ruta_raiz?>/archivo/gestion/js/adminEdificios.js"></script>

        </head>
        <body>

        <style>
        .noborder td, .noborder th {
         border: none !important;
        }   
        </style>
        
        <form enctype="multipart/form-data" method="post" name="form2" id="form2"> <!-- action='cargarArchivo.php?&krd=&PHPSESSID=210412064918o1861543547ADMON&descr=&dependencia=900&codusuario=1'> -->
                <table id="tablaNiveles" align="center" class="table noborder table-hover dataTable no-footer smart-form">
                <tbody id="tabBodyNiveles">
                    <div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">
                        <header><center><h2>ADMINISTRAR EDIFICIOS</h2></center></header>
                    </div>

                    <tr>
                        
                        <td class="col1" width="32%" align="right">
                        <div id="adm_ed_depe" >
                            <b>Dependencia: </b>
                        </div >
                        </td>
                        <td class="col2" width="15%">
                            <?php
                                $sql      = "select depe_nomb, depe_codi from DEPENDENCIA where depe_estado = 1 order by depe_nomb";
                                $rs       = $db->query($sql);
                                // echo "<label class='select'>";
                                $dependencia = $rs->GetMenu2('depsel',0,"0:- Escoja una Dependencia -",false,0," id='depsel' style='width:230px' onchange='listaUsuarios(this)'");
                                // echo "</label>";
                                ?><label> <?=$dependencia?> </label><?
                            ?>
                        </td>
                        <td class="col3" width="7%" align="right">
                        <div id="adm_ed_usua" >
                            <b>Usuario: </b>
                        </div >
                        </td>
                        <td class="COL4" colspan=3>
                            <select id=sel_usua style="width:230px" name="sel_usua" disabled="true" onchange='usuarioSeleccionado(this)'>
                                <!-- <option value=-1 selected >- Seleccione -</option> value=-1 -->
                            </select> 
                        </td>
                    </tr>

                    <tr>
                        <td class="col1" width="32%" align="right">
                        <div id="adm_ed_archivo" >
                            <b>Archivo: </b>
                        </div >
                        </td>
                        <td class="col2"  width="15%">
                            <font color="" face="Arial, Helvetica, sans-serif">
                                <input name="text_adm_archivo" id="text_adm_archivo" type="text" size="30" class="text_input" value="">
                            </font>
                        </td>

                        <td class="col3" width="7%" align="right">
                        <div id="adm_ed_usua" >
                            <b>Tipo de Archivo: </b>
                        </div >
                        </td>
                        <td class="COL4" colspan=3>
                            <select id=sel_tipo_gestion style="width:230px" name="sel_tipo_gestion">
                                <option value="-1" selected >- Seleccione -</option>
                                <option value="Archivo Gestion"  >Archivo de Gestion</option>
                                <option value="Archivo Central"  >Archivo Central</option>
                            </select> 
                        </td>
                        
                    </tr>
                    <tr id="filaNivel1">
                        <td class="col1" width="32%" align="right" ><b>Nivel 1: </b>
                        </td>
                        <td class="col2" width="15%">
                            <select id=selNivel1 onchange="selNivel(this)" style="width:230px" name="selNivel1" data-nivel=1 data-first=1>
                                <option value=-1 selected >- Seleccione -</option> <!-- value=-1 -->
                                <option value=1 >Edificio</option>
                                <option value=2 >Repositorio</option>
                                <option value=3 >Piso</option>
                                <option value=4 >Fila</option>
                                <option value=5 >Entrepaño</option>
                                <option value=6 >Cuerpo</option>
                                <option value=7 >Estante</option>
                                <option value=8 >Cara</option>
                                <option value=9 >Bandeja</option>
                            </select> 
                        </td>
                        <td class="col3" width="7%" align="right" ><b>
                        Cantidad:</b>
                        </td>
                        <td class="col4">
                            <!-- <font face="Arial, Helvetica, sans-serif"> -->
                                <input name="text_cant1" id="text_cant1" type="number" min="1" size="7" maxlength="" class="text_input" value="1" disabled=true>
                            <!-- </font> -->
                        </td>
                    </tr>
                </tbody>    
                </table>
                <table id="tablaArchivo" align="center" class="table noborder table-hover dataTable no-footer smart-form">
                    <tr>
                        <div>
                            <td align=center width="50%">
                                
                                <label>
                                    <input name="insertar" type="button" class="btn btn-success" onClick="crearArchivo()" value="Crear">
                                </label>
                                <label>
                                    <input name="importar_csv" type="button" class="btn btn-info" onClick="importarCSV()" value="Importar CSV...">
                                </label>
                                
                            </td>
                        </div>
                        <div >
                            <td align=right width="15%">
                            <label>
                                    <input name="buscar" type="button" class="btn btn-primary" onClick="listaArchivo()" value="Buscar ID">
                                </label>
                            </td>
                            <td class="col1" align="right" width="7%">
                            <div id="adm_ed_cod" >
                                <b>ID Archivo:</b>
                            </div >
                            </td>
                            <td class="col2"">
                                <font color="" face="Arial, Helvetica, sans-serif">
                                    <input name="text_adm_codi" id="text_adm_codi" type="number" size="20"  class="text_input" value="">
                                </font>
                            </td>
                        </div>
                    </tr> 
                    <tr>
                        
                        </td>
                    </tr>
                </table>
        </form>

<!-- Tabla para visualizacion de niveles y cod padre -->



<form name=form1 id=form1 style='width:auto'>
<!-- widget grid -->
<section id="widget-grid" style='width:auto'>

<!-- row -->
<div class="row"style='width:auto' >

<!-- NEW WIDGET START -->
<article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">

    <!-- Widget ID (each widget will need unique ID)-->
    <div class="jarviswidget jarviswidget-color-darken" id="wid-id-0" data-widget-editbutton="false">
    <header> </header>

    <!-- widget div-->
    <div>
        <!-- widget content -->
        <div class="widget-body no-padding">
                <div class="widget-body-toolbar"> <!-- Barra de busqueda -->
                    <div style="position:absolute; left: 440; top:5;" id="selectorAccion" hidden>
                        <span class="smart-form">
                            <label class="select" style="width:230px">
                            <select id="AccionCaliope" name="AccionCaliope" size="1" aria-controls="dt_basic" onchange="accionSeleccion()">
                            <option value="0" selected="selected">Escoja una accion...</option>
                            <option value="1">Modificar</option>
                            <option value="2">Borrar</option>
                            </select>
                        </span>
                    </div>
                </div>
            <table id="dt_basic" class="table table-condensed table-striped table-hover smart-form">
                <thead>
                <tr>
                    <th  width=20>
                        <label class="checkbox">
                        <input type="checkbox" onclick="markAll();" value="checkAll" name="checkAll" id="checkAll"> 
                        <i></i>
                        </label>
                    </th>
                    <th>Código padre</th>
                    <th>Ubicación</th>
                    <th>Codigo</th>
                    <th>Nivel</th>
                    <th>Descripción</th>
                    <th>Dependencia</th>
                    <th>Usuario delegado</th>
                    <th>Capacidad</th>
                </tr>
                </thead>
                <tbody id ="tbl_arch_body" >
                    <script> buscarGeneral(); </script>
                </tbody>
            </table>

        </div>
        <!-- end widget content -->

    </div>
    <!-- end widget div -->

    </div>
    <!-- end widget -->
    </article>

</div>
<!-- end row -->

</section>
<!-- end widget grid -->

<!-- Modal -->
<div class="modal fade" id="modalConfirmarB" tabindex="-1" role="dialog" aria-labelledby="modalConfirmarBLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header modal-header-danger" >
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h3><i class="glyphicon glyphicon-warning-sign"></i> 
        <label class="modal-title" id="modalBorrarTitulo"> Confirmar borrado</label></h3> 
      </div>
      <div class="modal-body">
        ¿Está seguro que desea eliminar los archivos seleccionados?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="borrarArchivo()">Aceptar</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalInfo" tabindex="-1" role="dialog" aria-labelledby="modalInfoLabel" aria-hidden="true">
  <div class="modal-dialog" style="width:1000px;" role="document">
    <div class="modal-content">
      <div class="modal-header modal-header-primary" >
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h3><i class="glyphicon glyphicon-info-sign"></i> 
        <label class="modal-title" id="modalInfoTitulo"> ...</label></h3> 
      </div>
      <div class="modal-body" id="modalInfoText">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Aceptar</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalConfirmarM" tabindex="-1" role="dialog" aria-labelledby="modalConfirmarMLabel" aria-hidden="true">
  <div class="modal-dialog" style="width:80%;" role="document">
    <div class="modal-content">
      <div class="modal-header modal-header-primary" >
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h3><i class="glyphicon glyphicon-pencil"></i> 
        <label class="modal-title" id="modalConfirmarMTitulo"> Modificar archivo(s)</label></h3> 
      </div>
      <div class="modal-body" id="modalConfirmarMBody">
        <table id="tabla_mod" class="table table-bordered table-hover dataTable no-footer smart-form">
            <tbody id="tabla_mod_body">

            </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" onclick="modificarArchivo()">Modificar</button>
      </div>
    </div>
  </div>
</div>

</form>                
</body>
</html>