<?php
/**
* @author Cesar Gonzalez <aurigadl@gmail.com>
* @license  GNU AFFERO GENERAL PUBLIC LICENSE
* @copyright

ORPYCA Models are the data definition of ORPYCA Information System
Copyright (C) 2020 ORPYCA.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU Affero General Public License as published by
the Free Software Foundation, either version 3 of the License, or
any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU Affero General Public License for more details.

You should have received a copy of the GNU Affero General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
*/

session_start();

$ruta_raiz = "..";

if (!$_SESSION['dependencia']){
    header ("Location: $ruta_raiz/cerrar_session.php");
}

include_once("$ruta_raiz/include/db/ConnectionHandler.php");
$db    = new ConnectionHandler("$ruta_raiz");

$idSolicitudPrestamos  = implode(', ',$_POST['checkValue']);
if(empty($idSolicitudPrestamos) and $_POST['idSolicitudPrestamos']){
    $idSolicitudPrestamos  = $_POST['idSolicitudPrestamos'];
}

$sqlNumRadicados = "SELECT p.radi_nume_radi FROM prestamo_solicitud p WHERE p.pres_sol_id in ($idSolicitudPrestamos)";

$rsNumRadicados = $db->conn->GetArray($sqlNumRadicados);
$numeroRadicados = implode(", ", array_column($rsNumRadicados, 'RADI_NUME_RADI'));


$solicitud  = $_POST['solicitud'];
$enviar     = $_POST['enviar'];
$contradrd  = $_POST['contradrd'];

$isqlFind = " Select
           u.usua_nomb as NOMBRE
           ,u.usua_login as LOGIN
         from
           prestamo_solicitud p,
           usuario u
         where
           u.usua_login = p.usua_login_actu
           and p.pres_sol_id in ( $idSolicitudPrestamos ) ";

$rsx = $db->conn->query( $isqlFind );

$nombreUsua = $rsx->fields['NOMBRE'];
$krd        = $rsx->fields['LOGIN'];

if($enviar){

    include_once("$ruta_raiz/include/tx/Tx.php");
    include_once("$ruta_raiz/include/tx/roles.php");
    include_once("$ruta_raiz/autenticaLDAP.php");
    include_once("$ruta_raiz/include/utils/Utils.php");

    $krd        = $_SESSION["krd"];
    $comentario = $_POST['comentario'];
    $mensajeError = null;
    $showError    = null;
    $showSuccess  = null;

    $roles = new Roles($db);
    $hist  = new Historico($db);

    if(empty($contradrd)){
        $mensajeError = "Contraseña incorrecta";
    }

    if ($roles->activoLdap($krd)) {
        //Verificamos que tenga correo en la DB,
        //si no tiene no se puede validar por LDAP

        $correoUsuario     = $roles->email;
        $ldapLoginUsuario  = $roles->$login_ldap;

        if (empty($correoUsuario)) {
            $mensajeError = "No tiene correo para autenticar por ldap";
        }

        if (checkldapuser($krd, $contradrd, '..') != 1) {
            $mensajeError = "Contraseña incorrecta al ingresar por ldap";
        }

    } else {
        if (!$roles->traerPermisos($krd, $contradrd)) {
            $mensajeError = "Contraseña incorrecta sin Ldap";
        };
    }

    if($solicitud == 'Entregar' and empty($mensajeError)){
        $usua_entrega = $_SESSION['krd'];
        $isql = "
            update
                prestamo_solicitud
            set
                pres_sol_estado = 2
              , pres_sol_fech_pres = now()
              , usua_login_rx = '$usua_entrega'
            where
              pres_sol_id in ($idSolicitudPrestamos)";

        $db->conn->query($isql);

        $radi = explode(',', $numeroRadicados);

        $hist->insertarHistorico($radi,
                                $_SESSION["depecodi"],
                                $_SESSION["codusuario"],
                                $_SESSION["depecodi"],
                                $_SESSION["codusuario"],
                                $comentario,
                                112);

        $mensajeSuccess = "Se realizo la solicitud de entrega de los documentos";
        $showSuccess = "<div class='alert alert-success' role='alert'>$mensajeSuccess</div>";

    }

    if($solicitud == 'Devolver' and empty($mensajeError)){

        $isql = "
            update
                prestamo_solicitud
            set
                pres_sol_estado = 3,
                pres_sol_fech_devo = now() 
            where
              pres_sol_id in ($idSolicitudPrestamos)";

        $db->conn->query($isql);

        $radi = explode(',', $numeroRadicados);

        $hist->insertarHistorico($radi,
                                $_SESSION["depecodi"],
                                $_SESSION["codusuario"],
                                $_SESSION["depecodi"],
                                $_SESSION["codusuario"],
                                $comentario,
                                113);

        $mensajeSuccess = "Se cancelo la solicitud de los documentos";
        $showSuccess = "<div class='alert alert-success' role='alert'>$mensajeSuccess</div>";

    }

    if($mensajeError){
        $showError = "<div class='alert alert-danger' role='alert'>$mensajeError</div>";
    }

}

?>
<html>

<head>
    <title>Solicitud prestamo</title>
    <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>

    <style>
        /* wrapper of table 2 */
        .wrapper {
          position: relative;
          padding: 0 5px;
          height: 250px;
          overflow-y: auto;
        }

        /* Magnific popup */
        #popup {
          position: relative;
          background: #FFF;
          padding: 20px;
          width: auto;
          max-width: 500px;
          margin: 20px auto;
        }
        /* Since the popup has a 20px margin, we need to adjust the wrapper position
        Note:
         this is only required because we aren't actually attaching the sticky header
         to the #popup, instead we're attaching it to the .mfp-wrap because that
         element scrolls instead of the window
        */
        #popup .tablesorter-sticky-wrapper {
          margin-left: 20px;
          margin-top: -20px;
        }
    </style>
</head>

<body>

    <form action='#' name="formulario" id="formulario" method="post">

        <input type="hidden" value='<?=$solicitud?>'  name="solicitud" readonly />

        <div class="col-sm-12"> <!-- widget grid -->
          <h2></h2>
          <section id="widget-grid">
            <!-- row -->
            <div class="row">
              <!-- NEW WIDGET START -->
              <article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <!-- Widget ID (each widget will need unique ID)-->
                <div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">

                  <header>
                  <h2> Solicitud de Prestamo - <?=$solicitud?> </h2>
                  </header>

                  <!-- widget div-->
                  <div>
                    <!-- widget content -->
                    <div class="widget-body">
                      <div class="table-responsive smart-form">
                        <table class="table table-bordered table-striped ">

                          <tr>
                              <td class=listado2><center>Radicados</center></td>
                              <td class=listado2>
                                <label class="input">
                                <input type="text" value='<?=$numeroRadicados?>' name="inputVisual" readonly />
                                <input type="text" name="idSolicitudPrestamos" value="<?=$idSolicitudPrestamos?>" readonly class="hide">
                                </label>
                              </td>
                          </tr>

                          <tr>
                            <td class=listado2><center>Comentario</td>
                            <td class=listado2>
                                <label class="input">
                                <input type="text" name="comentario" value='<?=$comentario?>'>
                                </label>
                            </td>
                          </tr>

                          <tr>
                              <td class=listado2>
                                <center>Contraseña del usuario:
                                    <br /> <?=$nombreUsua?>
                                </center>
                              </td>
                              <td class=listado2>
                                <label class="input">
                                <input type="password" name="contradrd" value="<?=$contradrd?>">
                                </label>
                              </td>
                          </tr>

                          <tr>
                              <td class=listado2 colspan="2">
                                <center>
                                    <input
                                        class='btn btn-primary btn-sm'
                                        type='submit'
                                        name='enviar'
                                        value="Enviar"/>
                                </center>
                              </td>
                          </tr>

                        </table>

                        <?=$showError?>
                        <?=$showSuccess?>

                      </div>
                    </div>
                  </div>
                </div>
              </article>
            </div>
          </section>
        </div>
    </form>

</body>
