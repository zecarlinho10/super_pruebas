<?php

/**
 * secuenciasRadicacion.php
 * Autor: Infom�trika Ltda.
 * Fecha creaci�n: 09 - Noviembre - 2009
 * Fecha �ltima modificaci�n: apr-2021
 * Autor �ltima modificaci�n: @neiderlar
 * Descripci�n: Este script permite crear las secuencias de radicaci�n requeridas por el Sistema
 * de Gesti�n Documental Orfeo/GPL.
 * En la tabla DEPENDENCIA de la Base de Datos se deben haber ingresado previamente todas
 * las dependencias con su respectivo c�digo, se deben haber creado todas las columnas asociadas
 * a los diferentes tipos de radicaci�n y se deben haber ingresado los c�digos de las dependencias 
 * de los cuales se tomar�n las secuencias para numerar. (Ver http://orfeogpl.org/ata/node/250 -> Parametrizaci�n de tipos de radicaci�n por Martha Mera)
 */

// ini_set('display_errors', 1);
// error_reporting(E_ALL);

session_start();
// Ruta del directorio que contiene los scripts de Orfeo/GPL
$ruta_raiz = "..";

if (!$_SESSION['dependencia'])
    header("Location: $ruta_raiz/cerrar_session.php");

if (!$_SESSION["usua_admin_sistema"] && !$_SESSION["dependencia"] == 900) {
    header("Location: ../login.php", true, 301);
    exit();
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
    <title>Sistema de Gesti&oacute;n Documental Orfeo/GPL - Secuencias de radicaci&oacute;n</title>
    <script language="Javascript">
        function regresar() { //window.history.go(0);
            //window.location.href = window.location.href+;
            window.location.reload();
            //window.location.href='<a href="#" ></a>'
        }
    </script>
</head>

<body>
    <div id="spiffycalendar" class="text"></div>
    <div class="col-sm-12">
        <!-- widget grid -->
        <section id="widget-grid">
            <!-- row -->
            <div class="row">
                <!-- NEW WIDGET START -->
                <article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <!-- Widget ID (each widget will need unique ID)-->
                    <div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">

                        <header>
                            <h2>
                                Administraci&oacute;n de Secuencias de Radicación en Base de Datos<br>
                                <small><?= $tituloCrear ?></small>
                            </h2>
                        </header>

                        <!-- widget div-->
                        <div>
                            <!-- widget content -->
                            <div class="widget-body no-padding">
                                <form name='frmInfoConexionBD' id='frmInfoConexionBD' method='POST' action="<?php print $_SERVER['PHP_SELF']; ?>">
                                    <input type='hidden' name='<?= session_name() ?>' value='<?= session_id() ?>'>

                                    <table class="table table-bordered table-striped">
                                        <tr border="1">
                                            <td colspan="4">
                                                <h4 style="color:#FF0000";><b>...::: ¡ATENCIÓN! :::...</b></h4><br>
                                                <p style="color:#FF0000" ;>
                                                    * Las acciones de reinicio de secuencias afectarán todos los consecutivos que son necesarios para el correcto funcionamiento del Sistema de Gestion Documental ORFEO.<br>
                                                    * Se recomienda que sea ejecutada por un usuario Administrador de la Base de Datos.<br>
                                                    * Las acciones que se realizan en este formulario pueden ser irreversibles.
                                                </p>
                                            </td>
                                        </tr>
                                        <tr border="1">
                                            <td height="26" class='titulos5'>Conexi&oacute;n a la BD:</td>
                                            <td>
                                                <input type='radio' name='modoConexionBD' value='0' checked>
                                                Usar archivo de configuracion ORFEO
                                            </td>
                                            <td colspan="2">
                                                <input type='radio' name='modoConexionBD' value='1'>
                                                Ingresar datos de conexi&oacute;n a la BD
                                            </td>
                                        </tr>
                                        <tr>
                                            <td height="26" class='titulos5'>
                                                Acciones a realizar:
                                            </td>
                                            <td>
                                                <!--<input type='submit' value='Generar SQL Crear Secuencias' name='sqlCrearSecuencias'>-->
                                                <input type='submit' class="botones btn-success" value='Generar SQL Reiniciar Secuencias' name='sqlReiniciarSecuencias'><br><br>
                                                <input type='submit' class="botones btn-success" value='Ejecutar SQL Reiniciar Secuencias' name='reiniciarSecuencias'>
                                            </td>
                                            <td height="26" class='titulos5'>Motor de BD:</td>
                                            <td>
                                                <input type='radio' name='driver' value='postgres' checked>Postgres
                                                <br>
                                                <input type='radio' name='driver' value='oci8'>Oracle
                                                <br>
                                                <input type='radio' name='driver' value='mssql'>MS SQL Server (Usar ADOdb)
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">
                                            <td height="26" class='titulos5'>
                                                Servidor: <br>
                                                Puerto: <br>
                                                Nombre de la BD: <br>
                                            </td>
                                            <td>
                                                <input type='text' name='servidor' value='localhost'><br>
                                                <input type='text' name='puerto' value='5432'><br>
                                                <input type='text' name='bd' value='<?php print $_POST['bd']; ?>'>
                                            </td>
                                        <tr>
                                            <td colspan="2"></td>
                                            <td height="26" class='titulos5'>
                                                Usuario de conexi&oacute;n a la BD: <br>
                                                Contrase&ntilde;a de conexi&oacute;n a la BD:
                                            </td>
                                            <td>
                                                <input type='text' name='usuario' value='<?php print $_POST['usuario']; ?>'><br>
                                                <input type='password' name='contrasena'>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">
                                            </td>

                                            <td height="26" class='titulos5'>
                                                Accion a realizar:
                                            </td>
                                            <td colspan="2">
                                                <input type='submit' class="botones btn-success" value='Reiniciar Secuencias con ADOdb' name='reiniciarSecuenciasADOdb'>
                                            </td>
                                        </tr>
                                    </table>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </section>
    </div>
</body>

</html>

<?php
// Acciones del formulario
if ($_POST['modoConexionBD'] === '0') {

    if (!defined('ADODB_ASSOC_CASE'))   define('ADODB_ASSOC_CASE', 1);
    $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
    include_once($ruta_raiz . '/config.php');
    include_once($ruta_raiz . '/include/db/ConnectionHandler.php');

    // Conexi�n a la BD utilizando los datos del archivo config.php
    $conexion = new ConnectionHandler($ruta_raiz);
    $db = $conexion->conn;
} else if ($_POST['modoConexionBD'] === '1') {

    include($ruta_raiz . '/adodb/adodb.inc.php');
    // Nombre de la base de datos de Orfeo.
    $bd = $_POST['bd'];
    // Usuario de conexi�n con permisos de modificaci�n y creaci�n de objetos en la base de datos.
    $usuario = $_POST['usuario'];
    // Contrase�a del usuario de conexi�n a la BD.
    $contrasena = $_POST['contrasena'];
    // Nombre o IP del servidor de BD.
    $servidor = $_POST['servidor'];
    // Puerto de conexi�n a la BD.
    $puerto = $_POST['puerto'];

    // Conexi�n a la BD utilizando la informaci�n ingresada en el formulario.
    $db = NewADOConnection($_POST['driver']);
    //
    if ($db->Connect($servidor . ':' . $puerto, $usuario, $contrasena, $bd) == false) {
        die('Error de conexi&oacute;n a la BD.');
    }
}

//$db->debug = true;

// Verifica que se haya establecido la conexi�n a la BD.
if ($db) {
    // Arreglo con los nombre de las columnas que conforman la tabla DEPENDENCIA.
    $arrColumnas = $db->metaColumnNames('dependencia');
}

$arrSQLColumnas = array();

// Verifica el arreglo con los nombre de las columnas que conforman la tabla DEPENDENCIA.
if (is_array($arrColumnas)) {
    foreach ($arrColumnas as $arrColumnasClave => $arrColumnasValor) {

        if (
            strlen($arrColumnasClave) > strlen('DEPE_RAD_TP') &&
            (substr_compare($arrColumnasClave, 'DEPE_RAD_TP', 0, strlen('DEPE_RAD_TP')) === 0 ||
                substr_compare($arrColumnasValor, 'depe_rad_tp', 0, strlen('depe_rad_tp')) === 0)
        ) {

            /**
             *Arreglo que contiene los nombres de las columnas de la tabla DEPENDENCIA que coinciden con 
             * la cadena DEPE_RAD_TP o depe_rad_tp, asociadas a un tipo de radicado espec�fico, p.e. depe_rad_tp1, 
             * depe_rad_tp2, depe_rad_tp3 o DEPE_RAD_TP1, DEPE_RAD_TP2, DEPE_RAD_TP3.
             * El �ndice del arreglo corresponde al c�digo asociado al tipo de radicado, p.e. 1, 2, 3.
             */
            $arrSQLColumnas[substr($arrColumnasClave, strlen('DEPE_RAD_TP'), 1)] = $arrColumnasValor;

            /**
             * Arreglo que contiene los c�digos asociados a un tipo de radicado, p.e. 1,2,3.
             * El �ndice del arreglo corresponde al nombre de la columna de la tabla DEPENDENCIA
             * que coincide con la cadena DEPE_RAD_TP, asociadas a un tipo de radicado espec�fico, p.e. DEPE_RAD_TP1, 
             * DEPE_RAD_TP2, DEPE_RAD_TP3.
             */
            $arrTpRad[$arrColumnasClave] = substr($arrColumnasClave, strlen('DEPE_RAD_TP'), 1);
        }
    }
}

// Verifica que se haya establecido la conexi�n a la BD.
if ($db) {
    /**
     * Sentencia SQL para consultar los valores almacenados en las columnas de la tabla DEPENDENCIA asociadas a un 
     * tipo de radicado espec�fico (depe_rad_tp1, depe_rad_tp2, depe_rad_tp3). Los valores corresponden al c�digo de 
     * la dependencia de la cual toma la secuencia para generar el consecutivo de un tipo de radicado. p.e. depe_rad_tp1 = 100, 
     * depe_rad_tp2 = 100, depe_rad_tp3 = 900.
     */
    $sqlCodDepeSecuencia = 'SELECT ' . implode(',', $arrSQLColumnas) .
        ' FROM dependencia';

    $rsCodDepeSecuencia = $db->Execute($sqlCodDepeSecuencia);

    $arrCodDepeSecuenciaTpRad = array();
    $arrSQLEliminarSecuencia = array();
    $arrSQLCrearSecuencia = array();

    while (!$rsCodDepeSecuencia->EOF) {

        /**
         * Arreglo que contiene los valores almacenados en las columnas de la tabla DEPENDENCIA asociadas a un 
         * tipo de radicado espec�fico (depe_rad_tp1, depe_rad_tp2, depe_rad_tp3). El �ndice del arreglo corresponde
         * al nombre de la columna de la tabla DEPENDENCIA asociada a un tipo de radicado espec�fico, p.e. DEPE_RAD_TP1, 
         * DEPE_RAD_TP2, DEPE_RAD_TP3.
         */
        $arrCodDepeSecuenciaTpRad = $rsCodDepeSecuencia->GetRowAssoc(false);

        foreach ($arrCodDepeSecuenciaTpRad as $claveArrCodDepeSecuenciaTpRad => $valorArrCodDepeSecuenciaTpRad) {

            if (
                $valorArrCodDepeSecuenciaTpRad != '' &&
                $valorArrCodDepeSecuenciaTpRad != NULL
            ) {

                // Nombre de la secuencia a crear o eliminar.
                $nombreSecuencia = 'secr_tp' . $arrTpRad[$claveArrCodDepeSecuenciaTpRad] . '_' . $valorArrCodDepeSecuenciaTpRad;

                if (isset($_POST['sqlReiniciarSecuencias']) || isset($_POST['reiniciarSecuencias']) || isset($_POST['reiniciarSecuenciasADOdb'])) {

                    /**
                     * Arreglo que contiene las sentencias SQL para eliminar secuencias.
                     * El �ndice del arreglo es el nombre de la secuencia, p.e. secr_tp1_900, secr_tp2_900, secr_tp3_900
                     */
                    /*
					$arrSQLEliminarSecuencia[ 'secr_tp'.$arrTpRad[ $claveArrCodDepeSecuenciaTpRad ].'_'.$valorArrCodDepeSecuenciaTpRad ] = 
						'DROP SEQUENCE secr_tp'.$arrTpRad[ $claveArrCodDepeSecuenciaTpRad ].'_'.$valorArrCodDepeSecuenciaTpRad.';';
					*/
                    $arrSQLEliminarSecuencia[$nombreSecuencia] = 'DROP SEQUENCE ' . $nombreSecuencia . ';';

                    //print $sqlEliminarSecuencia.'<br>';
                }

                /**
                 * Arreglo que contiene las sentencias SQL para crear secuencias.
                 * El �ndice del arreglo es el nombre de la secuencia, p.e. secr_tp1_900, secr_tp2_900, secr_tp3_900
                 */
                /*
				$arrSQLCrearSecuencia[ 'secr_tp'.$arrTpRad[ $claveArrCodDepeSecuenciaTpRad ].'_'.$valorArrCodDepeSecuenciaTpRad ] = 
					'CREATE SEQUENCE secr_tp'.$arrTpRad[ $claveArrCodDepeSecuenciaTpRad ].'_'.$valorArrCodDepeSecuenciaTpRad.'
					INCREMENT 1
					MINVALUE 1
					MAXVALUE 9223372036854775807
					START 1
					CACHE 1;
					ALTER TABLE secr_tp'.$arrTpRad[ $claveArrCodDepeSecuenciaTpRad ].'_'.$valorArrCodDepeSecuenciaTpRad.' OWNER TO '.$usuario.';';
				*/
                $arrSQLCrearSecuencia[$nombreSecuencia] =
                    'CREATE SEQUENCE ' . $nombreSecuencia . '
					INCREMENT 1
					MINVALUE 1
					MAXVALUE 9223372036854775807
					START 1
					CACHE 1;
					ALTER TABLE ' . $nombreSecuencia . ' OWNER TO ' . $usuario . ';';

                //print $sqlCrearSecuencia.'<br>';
            }
        }

        $rsCodDepeSecuencia->MoveNext();
    }

    if (is_array($arrSQLEliminarSecuencia) && !isset($_POST['reiniciarSecuenciasADOdb']) && !isset($_POST['crearSecuenciasADOdb'])) {
        foreach ($arrSQLEliminarSecuencia as $claveSQLEliminarSecuencia => $valorSQLEliminarSecuencia) {
            print $valorSQLEliminarSecuencia . '<br>';

            if (isset($_POST['reiniciarSecuencias'])) {
                // Ejecuta las sentencias SQL para eliminar secuencias.
                if ($db->Execute($valorSQLEliminarSecuencia) === false) {
                    die('Error al eliminar la secuencia ' . $claveSQLEliminarSecuencia . ' ' . $db->ErrorMsg());
                } else {
                    print 'Secuencia ' . $claveSQLEliminarSecuencia . ' eliminada.<br><br>';
                }
            }
        }
    }

    if (is_array($arrSQLCrearSecuencia) && !isset($_POST['reiniciarSecuenciasADOdb']) && !isset($_POST['crearSecuenciasADOdb'])) {
        foreach ($arrSQLCrearSecuencia as $claveSQLCrearSecuencia => $valorSQLCrearSecuencia) {
            print $valorSQLCrearSecuencia . '<br>';
            // Ejecuta las sentencias SQL para crear secuencias.
            if (isset($_POST['crearSecuencias']) || isset($_POST['reiniciarSecuencias'])) {
                if ($db->Execute($valorSQLCrearSecuencia) === false) {
                    die('Error al crear la secuencia ' . $claveSQLCrearSecuencia . ' ' . $db->ErrorMsg());
                } else {
                    print 'Secuencia ' . $claveSQLCrearSecuencia . ' creada.<br><br>';
                }
            }
        }
    }

    // Eliminar secuencia utilizando ADOdb.
    if (isset($_POST['reiniciarSecuenciasADOdb'])) {
        foreach ($arrSQLEliminarSecuencia as $claveSQLEliminarSecuencia => $valorSQLEliminarSecuencia) {
            $db->DropSequence($claveSQLEliminarSecuencia);

            if ($db->ErrorMsg() == '') {
                print 'Secuencia ' . $claveSQLEliminarSecuencia . ' eliminada.<br><br>';
            } else {
                print $db->ErrorMsg() . '<br>';
            }
        }
    }
    // Crear secuencia utilizando ADOdb.
    if (isset($_POST['reiniciarSecuenciasADOdb']) || isset($_POST['crearSecuenciasADOdb'])) {
        foreach ($arrSQLCrearSecuencia as $claveSQLCrearSecuencia => $valorSQLCrearSecuencia) {
            // Valor de inicio de la secuencia.
            $inciarEn = 1;

            $db->CreateSequence($claveSQLCrearSecuencia, $inciarEn);

            if ($db->ErrorMsg() == '') {
                print 'Secuencia ' . $claveSQLCrearSecuencia . ' creada.<br><br>';
            } else {
                print $db->ErrorMsg() . '<br>';
            }
        }
    }
}
?>