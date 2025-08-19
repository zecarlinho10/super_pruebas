<?php
session_start();
$ruta_raiz = "../../../";


foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$dependencia = $_SESSION["dependencia"];
$codusuario = $_SESSION["codusuario"];
$tpNumRad = $_SESSION["tpNumRad"];
$tpDescRad   = $_SESSION["tpDescRad"];
$lonRadicado =$_SESSION["lonRadicado"];
//$is_edit = trim($_GET['tpradic']);

//var_dump($tpNumRad);
$is_edit = 1;


$entrada = 0;
$modificaciones = 0;
$salida = 0;
if(!$fecha_busq) $fecha_busq=date("Y-m-d");
$tituloVentana = "Adjuntar Archivo";
$descr = "";

include_once "$ruta_raiz/include/db/ConnectionHandler.php";
include("$ruta_raiz/include/tx/Archivo.php");
$db = new ConnectionHandler("$ruta_raiz");
$archivo = new Archivo($db);
		?>  
<html>
        <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <title>Administrador de cajas</title>
        <?php include_once $ruta_raiz."htmlheader.inc.php"; ?>
        <link rel="stylesheet" href="<?php echo $ruta_raiz;?>estilos/orfeo.css">
        <script language="JavaScript" src="<?php echo $ruta_raiz;?>js/formchek.js"></script>
        <script src="<?php echo $ruta_raiz;?>dist/js/jquery-3.4.1.js"></script>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>        
        <link rel="stylesheet" href="estilos.css">  
        
        <script type="text/javascript" src="<?php echo $ruta_raiz;?>js/plugin/sweetalert/sweetalert2.all.min.js"></script>
        
        
        
        </head>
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
        ?>
        
        <form enctype="multipart/form-data" method="post" name="formulario" id="formulario" action=''>
            <table style="border-collapse: collapse; border: none;" align="center" class="table table-bordered table-hover dataTable no-footer smart-form">
            <?php
                $id=$_GET["id_caja"];
                $query = "SELECT c.id,  tc.tipo as tipo, c.id_archivo FROM sgd_arch_caja c
                inner join sgd_arch_tipocaja tc on c.tipo=tc.id and c.id=$id";                
                $res = $db->conn->GetArray($query);
                $row = $archivo->get_rute_hoja($res[0]["ID_ARCHIVO"]);
                $tipo_caja=$res[0]["TIPO"];
                
                ?>
                <tr>
                    <td>TIPO CAJA</td>                    
                    <td><?php echo $tipo_caja;?> </td>                    
                </tr>
                <?php              
                foreach($row as $key =>$nivel):
                ?>
                <tr>
                    <td>Nivel <?php echo $key;?></td>                    
                    <td><?php echo $nivel;?> </td>                    
                </tr>
                <?php              
                endforeach;
                ?>
                <tr>
                <td class="col1" width="50%" align="right" ><b>Nuevo Archivo</b>                
                </td>
                    <td>
                        <select name='selArchivoBodega' id="selArchivo" onchange="selectnivel()">
                        <option value="undefined" selected="true" disabled="disabled">Seleccione Archivo</option>
                        <?php $queryusers = "SELECT id ,nom_archivo FROM sgd_arch_archivo WHERE id_padre IS NULL order by id asc";
                        $rsUser = $db->conn->GetArray($queryusers);                        
                        foreach ($rsUser as $key => $nom_archivo) :
                        ?>
                        <option value="<?php echo $nom_archivo["ID"]; ?>"><?php echo $nom_archivo["NOM_ARCHIVO"]; ?></option>
                        <?php
                        endforeach;
                        ?>                
                    </td> 
                </tr>
                    <td class="col1" width="50%" align="right" ><b>Nivel</b></td>
                    <td>
                        <select name="select_nivel" id="select_nivel" onchange="vistaRuta()" hidden >
                                
                        </select>                            
                    </td>
                <tr>
                    <td><b> Info: Ruta</b></td>
                        <td>
                            <p id="nuevaruta"></p>
                        </td>
                </tr>
                <tr>
                    <td colspan=2>
                        <label for="Observacion">Observacion</label>
                        <textarea name="Observacion" id="Observacion" cols="30" rows="10"></textarea>
                    </td>
                </tr>
                <tr>                                
                    <td colspan=2>
                        <input name="Nueva" type="button" class="btn btn-success" value="Mover" onclick="mover_caja(<?php echo $id ?>)">
                        <a href="adminCajas.php" class="btn btn-primary">Volver</a>
                    </td>
                </tr>                
                </td>                                
                
                </table>
        </form>
        </body>
        <script src="<?php echo $ruta_raiz;?>js/funcionArchivo/editCaja.js"></script>  
</html>
        