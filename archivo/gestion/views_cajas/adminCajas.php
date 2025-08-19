<?php
session_start();
$ruta_raiz = "../../../";

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$dependencia = $_SESSION["dependencia"];
$codusuario = $_SESSION["codusuario"];
$tpNumRad = $_SESSION["tpNumRad"];
$tpDescRad   = $_SESSION["tpDescRad"];
$lonRadicado = $_SESSION["lonRadicado"];
//$is_edit = trim($_GET['tpradic']);

//var_dump($tpNumRad);
$is_edit = 1;


$entrada = 0;
$modificaciones = 0;
$salida = 0;
if (!$fecha_busq) $fecha_busq = date("Y-m-d");
$tituloVentana = "Adjuntar Archivo";
$descr = "";

include_once "$ruta_raiz/include/db/ConnectionHandler.php";
include("$ruta_raiz/include/tx/Archivo.php");
$db = new ConnectionHandler("$ruta_raiz");
$archivo = new Archivo($db);
?>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Administrador de cajas</title>
    <?php include_once $ruta_raiz . "htmlheader.inc.php"; ?>
    <link rel="stylesheet" href="<?php echo $ruta_raiz; ?>estilos/orfeo.css">
    <script language="JavaScript" src="<?php echo $ruta_raiz; ?>js/formchek.js"></script>
    <script src="<?php echo $ruta_raiz; ?>dist/js/jquery-3.4.1.js"></script>    
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="estilos_cajas.css">
    <script type="text/javascript" src="<?php echo $ruta_raiz; ?>js/plugin/sweetalert/sweetalert2.all.min.js"></script>
    
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons"
      rel="stylesheet">

    <style type="text/css">
    .tftable {font-size:12px;color:#333333;width:100%;border-width: 1px;border-color: #729ea5;border-collapse: collapse;}
    .tftable th {font-size:12px;background-color:#acc8cc;border-width: 1px;padding: 8px;border-style: solid;border-color: #729ea5;text-align:left;}
    .tftable tr {background-color:#d4e3e5;}
    .tftable td {font-size:12px;border-width: 1px;padding: 8px;border-style: solid;border-color: #729ea5;}
    .tftable tr:hover {background-color:#ffffff;}


    .md-green { color:#2FCA10;}
    .md-blue { 	color:#0023ff;
                font-size: '48px';
                }
    .md-black { color:#000000;}
    .md-purple {color:  #900C3F  ; }
    .md-32 { font-size: 32px; }

    </style>

</head>
<script src="<?php echo $ruta_raiz; ?>js/funcionArchivo/cajas.js"></script>
<script>
function reubicacion() {

    const boton = document.getElementById("btn_enviar_re");
          
          
            // boton.removeAttribute('disabled')
          
    boton.setAttribute('disabled', "true");
          
    var paqueteDeDatos = new FormData();
					/* Todos los campos deben ser añadidos al objeto FormData. Para ello 
					usamos el método append. Los argumentos son el nombre con el que se mandará el 
					dato al script que lo reciba, y el valor del dato.
					Presta especial atención a la forma en que agregamos el contenido 
					del campo de fichero, con el nombre 'archivo'. */
					paqueteDeDatos.append('archivo', $('#archivo')[0].files[0]);

					var destino = "../../ajax/ajaxMoverExpedientes.php"; // El script que va a recibir los campos de formulario.
					/* Se envia el paquete de datos por ajax. */
					$.ajax({
						url: destino,
						type: 'POST', // Siempre que se envíen ficheros, por POST, no por GET.
						contentType: false,
						data: paqueteDeDatos, // Al atributo data se le asigna el objeto FormData.
						processData: false,
						cache: false, 
						success: function(resultado){ // En caso de que todo salga bien.
							
                            // console.log(resultado);
                            const data = document.querySelector(".res_ubicacion");
                            var aa = JSON.parse(resultado);
                            let cosa= '';
                            let titulo= "<h1>Resultado</h1>";
                            let elementos= '';
                            let tabla = '<table class="tftable" border="1">';
                            tabla = tabla + '<tr><th>Expediente</th><th>Caja</th><th>Estado</th><th>Capacidad</th></tr>';

                            aa.forEach(element => {

                                let ff = "<tr>"+
                                "<td>"+element["expediente"]+"</td>"+
                                "<td>"+element["caja"]+"</td>"+
                                "<td>"+element["estado"]+"</td>"+
                                "<td>"+element["capacidad"]+"</td></tr>";
                                tabla = tabla + ff;

                            });
                            tabla = tabla + "</table>";
                            cosa = titulo + tabla;
                            data.innerHTML = cosa;
						},
						error: function (){ // Si hay algún error.
							alert("Algo ha fallado.");
						}
    
                    });
}
</script>
    

<body>
    <?php
    include_once "$ruta_raiz/include/db/ConnectionHandler.php";
    $db = new ConnectionHandler("$ruta_raiz");
    // if (!defined('ADODB_FETCH_ASSOC'))define('ADODB_FETCH_ASSOC',2);
    // $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
    $db->conn->debug = false;
    // $encabezado = "&krd=$krd&dep_sel=$dep_sel&descr=$descr";
    // $variables = "&krd=$krd&".session_name()."=".trim(session_id())."&descr=$descr"."&dependencia=$dependencia"."&codusuario=$codusuario";
    // if (!$lectura) $lectura = 0;
    //$arrayprueba=$archivo->update_porcentajeNodos(16);
    //var_dump($arrayprueba);
    ?>



    <form enctype="multipart/form-data" method="post" name="formulario" id="formulario" action=''>
        <table style="border-collapse: collapse; border: none;" align="center" class="table table-bordered table-hover dataTable no-footer smart-form">

            <div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">
                <header>
                    <center>
                        <h2>ADMINISTRAR CAJAS</h2>
                    </center>
                </header>
                <!-- <div> -->
                <?php $estado = $_GET["estado"];
                if ($estado == "Ok") {
                ?>  
                    <h4 style="background-color:#22b14c; text-align: center; color: white;">Se editó correctamente la caja</h4>
                <?php } elseif ($estado == "Error") {

                ?>
                    <h4 style="background-color:#ec1c24; text-align: center; color: white;">No se editó correctamente la caja, vuelva a intentarlo</h4>

                <?php } ?>
                    <!-- </div> -->
            </div>
            <tr>
                <td colspan=2>
                    <div class="tipocajas">
                        <h1>Administrador tipo cajas</h1>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tipocajaModal">Administrar tipo cajas</button>

                    </div>
                </td>
            </tr>
            <tr>
                <td class="col1" width="50%" align="right">
                    <div id="adm_ed_cod">
                        <b>Codigo Caja :</b>
                    </div>
                </td>
                <td class="col2" width="50%">                
                    <font color="" face="Arial, Helvetica, sans-serif">
                        <input id="stringCodigo" name="text_codi" type="text" size="25" maxlength="" class="text_input" id="selCodigo" onfocus="view_busqueda_codigo(0)">
                        <label>
                        <input name="codigoBoton" id="busqueda_caja" type="button" class="btn btn-primary" value="buscar por codigo" disabled="disalbled" onclick="buscarCodigo()">
                    </label>
                    </font>                        
                </td>
            </tr>
            <tr>
                <td class="col1" width="50%" align="right"><b>Archivo o bodega :</b>
                </td>
                <td class="col2" width="50%">
                    <select name='selArchivoBodega' id="selArchivo" onchange="selectnivel()" onfocus="view_busqueda_codigo(1)">
                        <option value="undefined" selected="true" disabled="disabled">Seleccione Archivo</option>
                        <?php $queryusers = "SELECT id ,nom_archivo FROM sgd_arch_archivo WHERE id_padre IS NULL order by codigo asc";
                        $rsUser = $db->conn->GetArray($queryusers);
                        foreach ($rsUser as $key => $nom_archivo) :
                        ?>
                            <option value="<?php echo $nom_archivo["ID"]; ?>"><?php echo $nom_archivo["NOM_ARCHIVO"]; ?></option>
                        <?php
                        endforeach;
                        ?>
                    </select>

                    <select name="select_nivel" id="select_nivel" hidden>

                    </select>
                </td>
            <tr>
                <td class="col1" width="50%" align="right"><b>
                        Tipo de caja :</b>
                </td>
                <td>
                    <div class="form-group">
                    <select  name='sel_tipo' id="selTipoCaja">
                        <option value="undefined"  selected="true" >...</option>
                        <?php $querytiposCaja = "SELECT id, tipo FROM sgd_arch_tipocaja order by tipo asc";
                        $rsTipos = $db->conn->GetArray($querytiposCaja);
                        foreach ($rsTipos as $key => $tipo) :
                        ?>
                            <option selected value='<?php echo $tipo["ID"]; ?>'><?php echo $tipo["TIPO"]; ?></option>
                        <?php
                        endforeach;
                        ?>
                    </select>                    
                    </div>
                    
                </td>
            </tr>
            <tr>

                
                <td align=center>
                    <a href='javascript:;' onclick='location.reload()'>
                        <i class="material-icons md-blue ">refresh</i> 
                    </a>
                    <label>
                         
                        <input name="Nueva" type="button" class="btn btn-success" value="Nueva Caja" data-toggle="modal" data-target="#nuevaCajaModal">
                    </label>

                    <input name="Nueva" type="button" class="btn btn-success" value="Masiva Expedientes" data-toggle="modal" data-target="#masivaModal">                    
                </td>

                
                <td align=center>
                    <label>
                        <input name="buscar" id="b_busquedaAvan" type="button" class="btn btn-primary" value="BUSCAR" disabled="disalbled" onclick="Busqueda_Personalizada()">
                    </label>                    
                </td>
            </tr>
        </table>
    </form>

    <table id="list_cajas" style="border-collapse: collapse; border: none;" align="center" class="table table-striped dataTable">
        <thead>
            <tr>
                <th>Codigo</th>
                <th>Tipo de caja</th>
                <th>Ubicacion actual</th>
                <th>Estado</th>
                <th>Capacidad</th>
                <th>Eliminar</th>
                <th>Accion</th>
                <th>Historial</th>
            </tr>
        </thead>
        <tbody id="rows">
            <tr>
            <div class="modal fade" id="editcaja_Modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header" style="background: #404040" >
                                <h5  style="color: white"   class="modal-title" id="exampleModalLabel">EDITAR ATRIBUTOS DE LA CAJA:</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span style="color: red" aria-hidden="true">&times;</span>
                                </button>
                                <div id="cabecero_edit">

                                </div>
                            </div>
                            <div class="modal-body" style="background: #f0f1f1" >                                
                                <form action="../../ajax/controllerCaja.php?action=editar_caja" method="post" class="form-inline">
                                    
                                    <div class="form-group row">
                                        <label for="sel_tipo">Seleccionar Nuevo Tipo</label>
                                        <select onchange='' name='sel_tipo' id="selTipoCaja">
                                            <option value="undefined" selected="true" disabled="disabled">Seleccione Caja</option>
                                            <?php $querytiposCaja = "SELECT id, tipo FROM sgd_arch_tipocaja order by tipo asc";
                                            $rsTipos = $db->conn->GetArray($querytiposCaja);
                                            foreach ($rsTipos as $key => $tipo) :
                                            ?>
                                                <option selected value='<?php echo $tipo["ID"]; ?>'><?php echo $tipo["TIPO"]; ?></option>
                                            <?php
                                            endforeach;
                                            ?>
                                        </select>
                                    </div>
                                    <div class="form-group row">
                                        <label for="codigo_ref">Codigo de Referencia </label>
                                        <input type="text" name="codigo_ref" id="codigo_ref">
                                    </div>
                                    <div class="form-group">
                                        <label for="observacion_edit">Observacion</label>
                                        <textarea name="observacion_edit" id="observacion_edit" cols="30" rows="10"></textarea>                                    
                                    </div>
                                    <input type="hidden" name="id" id="hidden_val" value=>

                                    <input type="submit" class="btn btn-primary" value="Editar">
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </tr>
        </tbody>
    </table>
    <!--modal adminsitrador de tipos cajas-->
    <div class="modal fade" id="tipocajaModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Administrador de Tipo Cajas</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="">
                        <div class="form-group">
                            <label for="">Nuevo tipo</label>
                            <input type="text" name="nuevoTipo" id="nuevo_tipo">
                        </div>
                        <div class="form-group">
                            <label for="">Proporcion en Metros</label>
                            <input type="number" name="proporcion" id="proporcion">                            
                        </div>

                        <div class="form-group">
                                <button id="crearTipo" type="button" class="btn btn-primary" onclick="functiontipo()">Crear Nuevo Tipo</button>
                            </div>
                        <div class="form-group">
                            <table class="table table-bordered table-hover dataTable no-footer smart-form">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Proporcion</th>
                                        <th>Eliminar</th>
                                        <th>Seleccion/Editar</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php $querytiposCaja = "SELECT id, tipo, proporcion FROM sgd_arch_tipocaja order by tipo asc";
                                    $rsTipos = $db->conn->GetArray($querytiposCaja);
                                    foreach ($rsTipos as $key => $tipo) :
                                        $tipo_caja = $tipo["TIPO"];
                                    ?>
                                        <tr>
                                            <td><?php echo $tipo["TIPO"] ?></td>
                                            <td><?php echo $tipo["PROPORCION"] ?> <strong>Metros</strong> </td>
                                            <td>
                                                <a type="button" class="btn btn-danger" onclick="eliminarTipo(<?php echo $tipo['ID']; ?>)">eliminar</a>
                                                
                                            <td  width="3%"> <a type="button" id="edit_tipo" class="btn btn-success" onclick="editarTipo(<?php echo $tipo['ID']; ?>)">Editar</a> <input id="checktipo" type=checkbox name='checkValue' onchange="seleccionarTipo(<?php echo $tipo['ID']; ?>)"></td>
                                            </td>
                                        </tr>
                                    <?php
                                    endforeach;
                                    ?>

                                </tbody>

                            </table>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!--fin modal adminsitrador de tipos cajas-->
    <!--modal nueva cajas-->
    <div class="modal fade" id="nuevaCajaModal" tabindex="-1" role="dialog" aria-labelledby="nuevacajaModal" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background: #404040">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" style="color: red">&times;</span>
                    </button>
                    <h5 class="modal-title" id="exampleModalLabel" style="color: white">Nueva de Caja</h5>                    
                </div>
                <div class="modal-body" style="background: #f0f1f1">
                    <form action="">
                        <div class="form-group">
                            <label for="sel_tipo">Tipo Caja</label>
                            <select name='sel_tipoNewbox' id="select_cajaTipo" required>
                                <option value=''>...</option>
                                <?php $querytiposCaja = "SELECT id, tipo, proporcion  FROM sgd_arch_tipocaja";
                                $rsTipos = $db->conn->GetArray($querytiposCaja);
                                foreach ($rsTipos as $key => $tipo) :
                                ?>
                                    <option id="option_cajaTipo" selected value='<?php echo $tipo["ID"]; ?>' selected data-proporcion=<?php echo $tipo["PROPORCION"];?> ><?php echo $tipo["TIPO"]; ?></option>
                                <?php
                                endforeach;
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="selArchivoNewBox">Archivo</label>
                            <select name='selArchivoBodega' id="select_Archivo" required>
                                <option selected value='null'>...</option>
                                <?php $queryusers = "SELECT id ,nom_archivo FROM sgd_arch_archivo WHERE id_padre IS NULL";
                                $rsUser = $db->conn->GetArray($queryusers);
                                foreach ($rsUser as $key => $nom_archivo) :
                                ?>
                                    <option id="optionArchivo" value="<?php echo $nom_archivo["ID"]; ?>"> <?php echo $nom_archivo["ID"]; ?> -- <?php echo $nom_archivo["NOM_ARCHIVO"]; ?></option>
                                <?php
                                endforeach;
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="codigo">Codigo</label>
                            <input type="text" name="codigo" id="codigo" required>
                        </div>
                        <div class="form-group">
                            <label for="Observacion" required >Observacion</label>
                            <textarea name="Observacion" id="Observacion" cols="15" rows="5"></textarea>
                        </div>
                        <button type="button" class="btn btn-primary" onclick="newBox()">Crear Caja</button>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!--fin modal nueva cajas-->

    <!--modal nueva cajas-->
    <div class="modal fade" id="masivaModal" tabindex="-1" role="dialog" aria-labelledby="masivaModal" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background: #404040">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" style="color: red">&times;</span>
                    </button>
                    <h5 class="modal-title" id="exampleModalLabel" style="color: white">Reubicación Masiva de Expedientes</h5>                    
                </div>
                <div class="modal-body" style="background: #f0f1f1">
                    <!-- <form action="../../ajax/ajaxMoverExpedientes.php" method="post" id="form_masiva_expedientes" enctype="multipart/form-data"> -->
                        <input type="file" name="archivo" id="archivo">
                        <br>
                        
                        <button type="button" class="btn btn-secondary"  name="btn_enviar_re" id="btn_enviar_re" onclick="reubicacion()">Enviar</button>
                        <div class="res_ubicacion" id="res_ubicacion" name="res_ubicacion"></div>
                    <!-- </form> -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!--fin modal nueva cajas-->

    <!--modal historico -->

    <?php
        $tipoObj="cajas"; // Necesario para que aparezca en el modal
        include "$ruta_raiz/archivo/gestion/verHistorico.php";
    ?>

    <!--fin modal historico -->
</body>


</html>