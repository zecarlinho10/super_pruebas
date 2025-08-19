<?php
session_start();
$ruta_raiz = "../../";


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
$db = new ConnectionHandler("$ruta_raiz");
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?php include_once "$ruta_raiz/htmlheader.inc.php";?>
        <link rel="stylesheet" type="text/css"  href="estilos_crono_tranfer.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>        
        <script type="text/javascript" src="<?php echo $ruta_raiz?>js/plugin/sweetalert/sweetalert2.all.min.js"></script>      
        
        <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>-->
    </head>

    <body>
        <header width="100%" id="header_tranfer"><h1>CRONOGRAMA DE TRANSFERENCIAS</h1></header>
        <table class="table table-bordered table-hover dataTable no-footer smart-form">
            <tr>
                <td width="50%">
                    <label for="Dependencia" class="label_table">Dependencia</label>
                </td>
                <td>
                    <select width="50%" name="depe" id="depe" onchange="list_subdepe()" >
                        <option value="">...</option>
                        <?php
                        $sql="SELECT depe_codi, depe_nomb FROM dependencia where depe_codi_padre=depe_codi order by depe_codi asc";
                        $query=$db->conn->GetArray($sql);
                        foreach($query as $depe):                        
                        ?>        
                        <option value=<?php echo $depe["DEPE_CODI"]?>><?php echo $depe["DEPE_CODI"]."-".$depe["DEPE_NOMB"]?></option>
                        <?php
                        endforeach
                        ?>                     
                    </select>
                </td>

            </tr>
            <tr>
                <td width="50%">
                    <label for="Subseccion" class="label_table">Subseccion</label>
                </td>
                <td>
                    <select width="50%" name="subDepe" id="subDepe" onchange="listsub1()">
                        <option value="">...</option>
                        
                    </select>
                </td>
            </tr>
            <tr>
                <td width="50%">
                    <label for="Subsec1" class="label_table">Subseccion1</label>
                                    
                </td>
                <td>
                <select width="50%" name="Subseccion1" id="Subsec1">
                        <option value="">...</option>                        
                </select>

                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div id="form-body"> 
                        <div>
                                <label for="mes">Mes</label><br>
                                <select name="mes" id="mes" onchange="days()">
                                    <option selected>...</option>
                                    <option value=1>Enero</option>
                                    <option value=2>Febrero</option>
                                    <option value=3>Marzo</option>
                                    <option value=4>Abril</option>
                                    <option value=5>Mayo</option>
                                    <option value=6>Junio</option>
                                    <option value=7>Julio</option>
                                    <option value=8>Agosto</option>
                                    <option value=9>Septiembre</option>
                                    <option value=10>Octubre</option>
                                    <option value=11>Noviembre</option>
                                    <option value=12>Diciembre</option>
                                </select>
                        </div>

                        <div>
                                <label for="mes">Dia</label><br>
                                <select name="day" id="day" >
                                    <option selected>...</option>
                                </select>
                        </div>
                        
                        <div>
                                <label for="activity">Actividad</label> <br>                                
                                <select name="activity" id="activity">
                                        <option value="" selected>...</option>
                                        <option value="Acompañamiento inicial GGISC">Acompañamiento inicial GGISC</option>
                                        <option value="Entrega y validación de FUID">Entrega y validación de FUID</option>
                                        <option value="Envío Transferencia" >Envío Transferencia</option>                                        
                                </select>
                        </div>
                    
                    
                        <button  class="btn btn-success" onclick="newSchedule()">Agregar</button> 
                        <!--<button  class="btn btn-primary">Buscar</button>-->
                    </div>
                   
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div id="head-table">
                        <h2>Transferencias</h2>
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div id="body-table">                    
                        <table class="table table-bordered table-hover dataTable no-footer smart-form" id="tabla_data">
                            <thead>
                                <tr>
                                    <th>Dependencia</th>
                                    <th>Subseccion</th>
                                    <th>Subseccion1</th>
                                    <th>Fecha</th>
                                    <th>Actividad</th>                                    
                                    <th>Editar</th>
                                    <th>Eliminar</th>
                                </tr>
                            </thead>
                            <tbody id="rows_tranfer">
                               
                            </tbody>

                        </table>
                    </div>
                </td>
            </tr>            
        </table>
    </body>
    <script src="cronogramatranfer.js"></script> 
</html>

