<?php

/**
* @module index_frames
*
* @author sep1983   <sep1983@tuta.io> - Orpyca.
* @author Osmar Castillo <oacastillol@gmail.com> - Fundacion Correlibre.
* @author Jairo Losada   <jlosada@gmail.com> - Fundacion Correlibre.
*
* @license  GNU AFFERO GENERAL PUBLIC LICENSE
*
* @copyleft
* ArgoPhp es una versión 2018 por @correlibre basada en OrfeoGpl v.4.5
* Desarrollos tomados de Orfeo version qeu Inicia en la SuperServicios año 2003

ArgoPhp Models are the data definition of OrfeoGPL Information System
Copyright (C) 2010 Correlibre.org.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU Affero General Public License as published by
the Free Software Foundation, either version 3 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU Affero General Public License for more details.

You should have received a copy of the GNU Affero General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
*/

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
session_start();

$ruta_raiz = ".";
include_once "include/tx/sanitize.php";
if (!$_SESSION['dependencia'] || $_GET['close']) {
    header("Location: $ruta_raiz/login.php");
    echo "<script>parent.frames.location.reload();top.location.reload();</script>";
}

include_once "$ruta_raiz/include/db/ConnectionHandler.php";
include_once "$ruta_raiz/config.php";
require_once "include/tx/Menus.php";
$db = new ConnectionHandler($ruta_raiz);
$menuObject = new Menus($db);
$cambioKrd = $_GET["cambioKrd"];
if ($cambioKrd && $krd != $cambioKrd) {
    $_SESSION["krd"] = $_GET["cambioKrd"];
    $krd = $cambioKrd;
    $_SESSION["dependencia"] = $_GET["cambioDepeCodi"];
    $_SESSION["codusuario"]  = $_GET["cambioUsuaCodi"];
    include "session_orfeo.php";
    session_regenerate_id();
}
$krd            = $_SESSION["krd"];
$dependencia    = $_SESSION["dependencia"];
$usua_doc       = $_SESSION["usua_doc"];
$codusuario     = $_SESSION["codusuario"];
$tip3Nombre     = $_SESSION["tip3Nombre"];
$tip3desc       = $_SESSION["tip3desc"];
$tpDescRad      = $_SESSION["tpDescRad"];
$tip3img        = $_SESSION["tip3img"];
$ESTILOS_PATH   = $_SESSION["ESTILOS_PATH"];
$nombUser       = $_SESSION["usua_nomb"];
$tpNumRad       = $_SESSION["tpNumRad"];
$tpPerRad       = $_SESSION["tpPerRad"];

$fechah         = date("Ymdhms");
$phpsession     = "c=$fechah&";


$sqlFechaHoy    = $db->conn->DBTimeStamp(time());

if (
    $_SESSION["usua_perm_envios"] >= 1 || $_SESSION["usua_perm_adminflujos"] == 1
    || $_SESSION["usua_perm_modifica"]  >= 1 || $_SESSION["usua_perm_intergapps"] == 1
    || $_SESSION["usua_perm_impresion"] >= 1 || ($_SESSION["usua_perm_anu"] == 3 or $_SESSION["usua_perm_anu"] == 1)
    || $_SESSION["usua_perm_trd"]       == 1 || $_SESSION["usua_admin_archivo"] >= 1
    || $_SESSION["usua_perm_prestamo"]  == 1 || $_SESSION["usua_perm_dev"] == 1
    || $_SESSION["usua_perm_secuencia"]  || $_SESSION["masivos472"] >= 1
) {
    //Menú de Acciones
    $menuAcciones = 1;
    $acciones = array();
    if ($_SESSION["usua_perm_anu"] == 3 or $_SESSION["usua_perm_anu"] == 1) {
        $anulacion = array('subMenu' => 0,
                         'url' => "anulacion/cuerpo_anulacion.php?$phpsession&tpAnulacion=1&fechah=$fechah",
                         'nombre' => "Anulaci&oacute;n");
        $acciones['anulacion'] = $anulacion;
    }
    if ($_SESSION["usua_perm_adminflujos"] == 1) {
        $sub = array(
        "crearFlujo" => array('subMenu' => 0,
                          'url' => "./process/flows/flujos.php?$phpsession&accion=1",
                          'nombre' => "Crear Proceso"),
        "editarFlujo" => array('subMenu' => 0,
                           'url' => "./process/flows/texto_version2/seleccionaProceso.php?$phpsession&accion=2",
                           'nombre' => "Editar Flujo"),
            "InitFlujo" => array('subMenu' => 0,
                                'url' => "./process/controllers/initProcessExpController.php",
                                'nombre' => "Inicializa proceso en expediente")
        );
        $sub = array(
        "crearFlujo" => array('subMenu' => 0,
                          'url' => "./Administracion/flujos/texto_version2/creaProceso.php?$phpsession&accion=1",
                          'nombre' => "Crear Proceso"),
        "editarFlujo" => array('subMenu' => 0,
                           'url' => "././Administracion/flujos/texto_version2/seleccionaProceso.php?$phpsession&accion=2",
                           'nombre' => "Editar Flujo")
        );
        $flujos = array('subMenu' => 1,'url' => "#",'nombre' => "Editor Flujos",'sub' => $sub);
        $acciones['flujos'] = $flujos;
    }
    if ($_SESSION["usua_perm_envios"] >= 1) {
        $envios = array('subMenu' => 0,
                   'url' => "radicacion/formRadEnvios.php?$phpsession&fechah=$fechah&usr=" . md5($dep) . "&primera=1&ent=1",
                   'nombre' => "Envios");
        $acciones['envios'] = $envios;

        $solicitud = array('subMenu' => 0,
                   'url' => "radicacion/formRadSolicitud.php?$phpsession",
                   'nombre' => "Entrega de documentos");
        $acciones['solicitud'] = $solicitud;


    }
    if ($_SESSION["masivos472"] >= 1) {
        $sub = array(
        'cargue' => array('subMenu' => 0,
                        'url' => "./envios/472/masivos.php?$phpsession &fechah=$fechah",
                        'nombre' => 'Cargue Masivos de Certificados 472'),
        'reporte' => array('subMenu' => 0,
                           'url' => "./envios/472/reporte.php?$phpsession&fechah=$fechah",
                           'nombre' => 'Reporte de Cargue de certificados'),
        );
        $masivos472 = array('subMenu' => 1,'url' => "#",'nombre' => 'Masivas 472','sub' => $sub);
        $acciones["masivos472"] = $masivos472;
    }
    if ($_SESSION["usua_perm_trd"] >= 1) {
        $sub = array(
        'series' => array('subMenu' => 0,
                        'url' => "./trd/admin_series.php?$phpsession &fechah=$fechah",
                        'nombre' => 'Series'),
        'subSeries' => array('subMenu' => 0,
                           'url' => "./trd/admin_subseries.php?$phpsession&fechah=$fechah",
                           'nombre' => 'Subseries'),
        'matrizRelacion' => array('subMenu' => 0,
                                'url' => "./trd/cuerpoMatriTRD.php?$phpsession&fechah=$fechah",
                                'nombre' => 'Matriz Relaci&oacute;n'),
        'tiposDocumentales' => array('subMenu' => 0,
                                   'url' => "./trd/admin_tipodoc.php?$phpsession&fechah=$fechah",
                                   'nombre' => 'Tipos Documentales'),
        'modificacionTRD' => array('subMenu' => 0,
                                 'url' => "./trd/procModTrdArea.php?$phpsession&fechah=$fechah",
                                 'nombre' => 'Modificacion TRD Area'),
        'ListadoTablas' => array('subMenu' => 0,
                               'url' => "./trd/informe_trd.php?$phpsession&fechah=$fechah",
                               'nombre' => 'Listado Tablas de Retencion Documental'),
        'VersionTablas' => array('subMenu' => 0,
                               'url' => "./trd/version_trd.php?$phpsession&fechah=$fechah",
                               'nombre' => 'Versionar CCD / TRD '),

        );
        $trdMenu = array('subMenu' => 1,'url' => "#",'nombre' => 'TRD','sub' => $sub);
        $acciones["trd"] = $trdMenu;
    }
    if ($_SESSION["usua_perm_impresion"] >= 1) {
        if (!isset($usua_perm_impresion)) {
            $usua_perm_impresion = "";
        }
        $enviar = array('subMenu' => 0,
                    'url' => "envios/cuerpoMarcaEnviar.php?porEnviar=0&$phpsession&fechaf=$fechah&usua_perm_impresion=$usua_perm_impresion&carpeta=8&nomcarpeta=Documentos pendientes de Env&iacute;o&orderTipo=desc&orderNo=3",
                    'nombre' => "Por Enviar");
        $acciones["enviar"] = $enviar;
    }
    if ($_SESSION["usua_perm_modifica"] >= 1) {
        $modificacion = array('subMenu' => 0,
                          'url' => "radicacion/edtradicado.php?$phpsession&fechah=$fechah&primera=1&ent=2",
                          'nombre' => "Modificaci&oacute;n");
        $acciones["modificacion"] = $modificacion;
    }
    if ($_SESSION["usua_perm_prestamo"] == 1) {
        $sub = array(
        "prestamoDocumentos" => array('subMenu' => 0,
                                  'url' => "./prestamo/prestamo.php?opcionMenu=1",
                                  'nombre' => 'Prestamo de documentos'),
        "devolucionDocumentos" => array('subMenu' => 0,
                                  'url' => "./prestamo/prestamo.php?opcionMenu=2",
                                  'nombre' => 'Devolucion de documentos'),
        "generacionReportes" => array('subMenu' => 0,
                                  'url' => "./prestamo/prestamo.php?opcionMenu=0",
                                  'nombre' => 'Generacion de reportes'),
        "cancelarSolicitudes" => array('subMenu' => 0,
                                   'url' => "./prestamo/prestamo.php?opcionMenu=3",
                                   'nombre' => 'Cancelar solicitudes'),
                                
        "solicitudPrestamoDocumentos" => array('subMenu' => 0,
                                  'url' => "./prestamo/solicitud.php",
                                  'nombre' => 'Solicitud de prestamo de documentos'),

        "prestamoExpedientes" => array('subMenu' => 0,
                                   'url' => "./expediente/prestamo/prestarExpedientes.php",
                                   'nombre' => 'Prestamo de expedientes'),

        "gestionPrestamos" => array('subMenu' => 0,
                                'url' => "./expediente/prestamo/gestionPrestamos.php",
                                'nombre' => 'Gestión Prestamos Expediente'),

	"solicitudPrestamoDocumentos" => array('subMenu' => 0,
                                    'url' => "./prestamo/solicitud.php",
                                    'nombre' => 'Solicitud de prestamo de documentos')


        //"prestamosMasivos" => array('subMenu' => 0,
        //                           'url' => "./prestamo/prestamosMasivos.php?opcionMenu=4",
        //                           'nombre' => 'Préstamos gestion documental')

        );
        $prestamo = array('subMenu' => 1,'url' => "#",'nombre' => "Prestamo",'sub' => $sub);
        $acciones["prestamo"] = $prestamo;
    } elseif ($_SESSION["usua_perm_prestamo_masivo"] >= 1) {
      //Prestamos masivos
        $sub = array(
       			    
              "solicitudPrestamoDocumentos" => array('subMenu' => 0,
                                  'url' => "./prestamo/solicitud.php",
                                  'nombre' => 'Solicitud de prestamo de documentos')

		    
	);
        $prestamo = array('subMenu' => 1,'url' => "#",'nombre' => "Prestamo",'sub' => $sub);
        $acciones["prestamo"] = $prestamo;
    }

    if ($_SESSION["USUA_PERM_RAD_ESPECIAL"] >= 1) {
        $reasignarEspecial = array('subMenu' => 0,
                               'url' => "reasigna_rad_new.php?$phpsession&fechah=$fechah&usr=" . md5($dep) . "&primera=1&ent=1",
                               'nombre' => "Reasignar Radicado Especial");
        $acciones["reasignarEspecial"] = $reasignarEspecial;
    }
    if ($_SESSION["USUA_PERM_TRANS_RAD"] >= 1) {
        $trasladarRadicados = array('subMenu' => 0,
                                'url' => "Administracion/usuario/trasladar_radicados.php?$phpsession&fechah=$fechah &usr=" . md5($dep) . "&primera=1&ent=1",
                                'nombre' => "Transladar Radicados");
        $acciones["trasladarRadicados"] = $trasladarRadicados;
    }
    if ($_SESSION["usua_admin_archivo"] >= 1) {
        $num_exp = $menuObject->getArchiveCount();
        // $sub = array(
        // "archivo" => array('subMenu' => 0,
        //                'url' => "./expediente/cuerpo_exp.php?$phpsession&fechaf=$fechah&carpeta=8&nomcarpeta=Expedientes&orno=1&adodb_next_page=1",
        //                'nombre' => "Actualización Archivo ($num_exp)")
        // );

        $sub = array(
            "archivo"=>array('subMenu'=>0,
                             'url'=>"./archivo/v2/archivo.php",
                             'nombre'=>"1. Archivo ($num_exp)")
          );

        $sub["foliosExpediente"] = array('subMenu' => 0,
        'url' => "archivo/v2/foliosExpediente.php?$phpsession&fechah=$fechah&$orno&adodb_next_page",
        'nombre' => "Folios por Expediente");
        //if ($_SESSION["usua_admin_archivo"] != 3 and $_SESSION["usua_admin_archivo"] != 4) {
        /*        if ($_SESSION["usua_admin_archivo"] >= 2) {
            $sub["busquedaAvanzada"] = array('subMenu' => 0,
                                     'url' => "archivo/busqueda_archivo.php?$phpsession&dep_sel=$dep_sel&fechah=$fechah&$orno&adodb_next_page&nomcarpeta&tipo_archivo=$tipo_archivo&carpeta",
                                     'nombre' => '2. Busqueda Avanzada');
        }
        $sub["reporteArchivados"] = array('subMenu' => 0,
                                    'url' => "archivo/reporte_archivo.php?$phpsession&adodb_next_page&nomcarpeta&fechah=$fechah&$orno&carpeta&tipo=1",
                                    'nombre' => '3. Reporte por Radicados Archivados');
        //if ($_SESSION["usua_admin_archivo"] != 3 and $_SESSION["usua_admin_archivo"] != 4) {
        if ($_SESSION["usua_admin_archivo"] >= 3) {
            $sub["cambioColeccion"] = array('subMenu' => 0,
                                    'url' => "archivo/inventario.php?$phpsession&fechah=$fechah&$orno&adodb_next_page&nomcarpeta&carpeta&tipo=2",
                                    'nombre' => '4.Cambio de Coleccion');
            $sub["inventarioConsolidado"] = array('subMenu' => 0,
                                          'url' => "archivo/inventario.php?$phpsession&fechah=$fechah&$orno&nomcarpeta&carpeta&tipo=1",
                                          'nombre' => '5.Inventario Consolidado Capacidad');
        */
            $sub["formatoInventario"] = array('subMenu' => 0,
                                      'url' => "archivo/formatoUnico.php?$phpsession&fechah=$fechah&$orno&adodb_next_page",
                                      'nombre' => 'Formato Unico De Inventario Documental');
            /*            $sub["radicadosSinExpediente"] = array('subMenu' => 0,
                                           'url' => "archivo/sinexp.php?$phpsession&fechah=$fechah&$orno&adodb_next_page&nomcarpeta&carpeta&tipo=3",
                                           'nombre' => '7.Radicados Archivados Sin Expediente');
            $sub["alertaExpedientes"] = array('subMenu' => 0,
                                      'url' => "archivo/alerta.php?$phpsession&fechah=$fechah&$orno&adodb_next_page",
                                      'nombre' => '8.Alerta Expedientes');
        }
        $sub["buquedaGeneral"] = array('subMenu' => 0,
                                 'url' => "archivo/busqueda_central.php?$phpsession&fechah=$fechah&$orno&adodb_next_page",
                                 'nombre' => '9.Busqueda Archivo Central');
        $sub["buquedaFondo"] = array('subMenu' => 0,
                               'url' => "archivo/busqueda_Fondo_Gestion.php?$phpsession&fechah=$fechah&$orno&adodb_next_page",
                               'nombre' => '10.Busqueda Archivo Fondo Gestion');
        //if ($_SESSION["usua_admin_archivo"] == 3 or $_SESSION["usua_admin_archivo"] == 5) {
        if ($_SESSION["usua_admin_archivo"] >= 4) {
            $sub["insertarCentral"] = array('subMenu' => 0,
                                    'url' => "archivo/insertar_central.php?$phpsession&fechah=$fechah&$orno&adodb_next_page",
                                    'nombre' => '11.Insertar Archivo Central');
        }
        if ($_SESSION["USUA_PERM_RAD_ESPECIAL"] >= 1) {
            $reasignarEspecial = array('subMenu' => 0,
                                   'url' => "reasigna_rad_new.php?$phpsession&fechah=$fechah&usr=" . md5($dep) . "&primera=1&ent=1",
                                   'nombre' => "Reasignar Radicado Especial");
            $acciones["reasignarEspecial"] = $reasignarEspecial;
        }
    //if ($_SESSION["usua_admin_archivo"] >= 4) {
        if ($_SESSION["usua_admin_archivo"] >= 4) {
            $sub["insertarFondo"] = array('subMenu' => 0,
                                  'url' => "archivo/insertar_Fondo_Gestion.php?$phpsession&fechah=$fechah&$orno&adodb_next_page",
                                  'nombre' => '12.Insertar Archivo Fondo Gestion');
                                  }*/
        //if ($_SESSION["usua_admin_archivo"] == 2 or $_SESSION["usua_admin_archivo"] == 5) {
            if ($_SESSION["usua_admin_archivo"] >= 4) {
                $sub["administracionEdificios"] = array('subMenu' => 0,
                                            'url' => "archivo/edificios.php",
                                            'nombre' => 'Administraci&oacute;n de Edificios');
                $sub["administracionCajas"] = array('subMenu' => 0,
                                            'url' => "archivo/cajas.php",
                                            'nombre' => 'Administraci&oacute;n de Cajas');

                $sub["administracionRelacion"] = array('subMenu' => 0,
                                           'url' => "archivo/dependenciaEdificios.php",
                                           'nombre' => 'Administracion de Relaci&oacute;n Dependencia-Edificios');
            }

            if($_SESSION["usua_admin_archivo"]){
                $sub["administracionEdificios"]=array('subMenu'=>0,
                                                      'url'=>"archivo/gestion/adminEdificio.php?$phpsession&fechah=$fechah&$orno&adodb_next_page",
                                                      'nombre'=>'13.Administraci&oacute;n de edificios');
                $sub["administracionCajas"]=array('subMenu'=>0,
                                                      'url'=>"archivo/gestion/views_cajas/adminCajas.php?$phpsession&fechah=$fechah&$orno&adodb_next_page",
                                                      'nombre'=>'15.Administraci&oacute;n de cajas');
              }
            $archivoMenu = array('subMenu' => 1,'url' => "#",'nombre' => "Archivo", 'sub' => $sub);
            $acciones["archivo"] = $archivoMenu;
    }
} else {
    $menuAcciones = 0;
}

// Menú de Administración
if ($_SESSION["usua_admin_sistema"] >= 1 || $tiene_acceso_admin) {
    $menuAdministracion = 1;
    $administracion = array();
    $sub = array(
    "crearFlujo" => array('subMenu' => 0,
        'url' => "./Administracion/usuario/cuerpoConsulta.php",
        'nombre' => "Permisos TRD"),
    "editarFlujo" => array('subMenu' => 0,
        'url' => "./Administracion/usuario/index.php?$sendSession",
        'nombre' => "Usuarios y Perfiles")
    );
    $usuarios = array('subMenu' => 1,'url' => "#",'nombre' => "Usuarios y permisos",'sub' => $sub);
    $administracion['permisosPermisos'] = $usuarios;
    $tarifas = array('subMenu' => 0,
                   'url' => "./Administracion/tbasicas/adm_tarifas.php?$sendSession",
                   'nombre' => "Tarifas");
    $administracion["tarifas"] = $tarifas;
    $grupos = array('subMenu' => 0,
                   'url' => "./Administracion/grupos/adm_grupos.php?$sendSession",
                   'nombre' => "Grupos");
    $administracion["grupos"] = $grupos;
    $videos = array('subMenu' => 0,
    'url' => "./Administracion/ayuda/adm_videos.php?$sendSession",
    'nombre' => "Videos");
    $administracion["videos"] = $videos;
    $dependencias = array('subMenu' => 0,
                        'url' => "./Administracion/tbasicas/adm_dependencias.php?$sendSession",
                        'nombre' => "Dependencias");
    $administracion["dependencias"] = $dependencias;
    $diasHabiles = array('subMenu' => 0,
                       'url' => "./Administracion/tbasicas/adm_nohabiles.php?$sendSession",
                       'nombre' => "Dias no habiles");
    $administracion["diasNoHabiles"] = $diasHabiles;
    $correspondencia = array('subMenu' => 0,
                           'url' => "./Administracion/tbasicas/adm_fenvios.php?$sendSession",
                           'nombre' => "Env&iacute;o de correspondencia");
    $administracion["envioCorrespondencia"] = $correspondencia;
    $msjRapido = array('subMenu' => 0,
                     'url' => "./Administracion/tbasicas/adm_mensajeRapido.php?$sendSession",
                     'nombre' => "Mensajes Rapidos");
    $administracion["mensajesRapidos"] = $msjRapido;
    $tablaSencilla = array('subMenu' => 0,
                         'url' => "./Administracion/tbasicas/adm_tsencillas.php?$sendSession",
                         'nombre' => "Tablas sencillas");
    $administracion["tablasSencillas"] = $tablaSencilla;
    $tiposRadic = array('subMenu' => 0,
                      'url' => "./Administracion/tbasicas/adm_trad.php?$sendSession",
                      'nombre' => "Tipos de radicaci&oacute;n");
    $administracion["tiposRadicados"] = $tiposRadic;
    $paises = array('subMenu' => 0,
                  'url' => "./Administracion/tbasicas/adm_paises.php?$sendSession?",
                  'nombre' => "Pa&iacute;ses");
    $administracion["paises"] = $paises;
    $departamentos = array('subMenu' => 0,
                         'url' => "./Administracion/tbasicas/adm_dptos.php?$sendSession",
                         'nombre' => "Departamentos");
    $administracion["departamentos"] = $departamentos;
    $municipios = array('subMenu' => 0,
                      'url' => "./Administracion/tbasicas/adm_mcpios.php?$sendSession",
                      'nombre' => "Municipios");
    $administracion["municipios"] = $municipios;
    $plantillas = array('subMenu' => 0,
                      'url' => "./Administracion/tbasicas/adm_plantillas.php?$sendSession",
                      'nombre' => "Plantillas");
    $administracion["plantillas"] = $plantillas;
    $reasigmas = array('subMenu' => 0,
                      'url' => "./reasignar/rea_aut_rad.php?$sendSession",
                      'nombre' => "Reasignación masiva");
    $administracion["reasigmas"] = $reasigmas;
    $survey = array('subMenu' => 0,
                  'url' => "./survey/index.php?mod=Survey&controlador=Survey&accion=tolist",
                  'nombre' => "Formularios");
    $administracion["survey"] = $survey;
    // Modulo gestion de borradores:
    $borradores = array('subMenu' => 0,
                  'url' => "./gestion_borradores.php",
                  'nombre' => "Gestion de Borradores");
    $administracion["borradores"] = $borradores;


    $adminExtensiones = array('subMenu'=>0,
                  'url'=>"./Administracion/adm_tiposAnexo.php",
                  'nombre'=>"Formatos de archivos");
    $administracion["adminExtensiones"]=$adminExtensiones;

    
    // Actualizacion formulario para reinicio de secuencias
    // @autor neiderlar 2021
    $adminExtensiones = array('subMenu'=>0,
                  'url'=>"./Administracion/adm_tiposAnexo.php",
                  'nombre'=>"Formatos de archivos");
    $administracion["adminExtensiones"]=$adminExtensiones;
   

 
    if ($_SESSION["usua_perm_secuencia"] >= 1) {
        $inisecuencias = array('subMenu' => 0,
                'url' => "./db/gestion_secuencias.php",
                'nombre' => "Iniciar Secuencias DB");
        $administracion["Iniciar Secuencias DB"] = $inisecuencias;
        }
    } else {
    $menuAdministracion = 0;
}

$opciones = array(
  "plantillas" => array('subMenu' => 0,
                      'url' => "javascript:void(0);",
                      'nombre' => 'Plantillas'),
  "ayuda" => array('subMenu' => 0,
                 'url' => "$url_ayuda",
                 'nombre' => ' Ayuda '),
  /*"formatos" => array('subMenu' => 0,
                    'url' => "formatos.php?fechah=$fechah&info=false",
                    'nombre' => ' Formatos '),*/
  "creditos" => array('subMenu' => 0,
                  'url' => "menu/creditos.php?fechah=$fechah&info=false",
                  'nombre' => ' Creditos '),
);

$usuario = array(
  'perfil' => array('subMenu' => 0,'url' => "mod_datos.php?&fechah=$fechah&info=false",'nombre' => 'Perfil'),
);

$rs = $menuObject->getUsers($_SESSION["usua_email"]);
while (!$rs->EOF) {
    $cambioKrd = $rs->fields["USUA_LOGIN"];
    $cambioUsuaCodi = $rs->fields["USUA_CODI"];
    $cambioDepeCodi = $rs->fields["DEPE_CODI"];
    $cambioDepeNomb = $rs->fields["DEPE_NOMB"];
    $emailUs = $rs->fields["USUA_EMAIL"];
    $usuario["usuario$cambioDepeCodi"] = array('subMenu' => 0,
                                           'url' => "index_frames.php?&fechah=$fechah&info=false&cambioKrd=$cambioKrd&cambioUsuaCodi=$cambioUsuaCodi&cambioDepeCodi=$cambioDepeCodi",
                                           "nombre" => "$cambioDepeCodi - $cambioDepeNomb ($cambioKrd) - $emailUs",
                                           "noframe" => true);
    $rs->MoveNext();
}
if ($_SESSION["autentica_por_LDAP"] != 1) {
    $usuario["cambioDeClave"] = array('subMenu' => 0,'url' => "contraxx.php?&fechah=$fechah", 'nombre' => "Cambio de clave");
}
$usuario["salir"] = array('subMenu' => 0,'url' => "cerrar_session.php?",'nombre' => " Salir ","noframe" => true);

$radicacion = array();
$menuRadicacion = 0;
/*  Las siguientes 6 líneas se comentan para IGAC, descomentar para permitir radicar borradores desde correspondencia
if ($_SESSION["perm_radi"]>=1) {
    $menuRadicacion = 1;
    $radicacion["radBorradores"]=array('subMenu'=>0,
                                  'url'=>"radicar/selBorrador.php?$phpsession&primera=1&ent=2&depende=$dependencia",
                                  'nombre'=>'Borradores');
}  */
if ($_SESSION["USUA_PERM_RADBORRADOR"] >= 1) {
    $menuRadicacion = 1;
    $radicacion["nuevoBorrador"] = array('subMenu' => 0,
                                   'url' => "borradores/anexarBorrador.php?$phpsession",
                   'nombre' => 'Nuevo Borrador');
}

$i = 0;
foreach ($tpNumRad as $key => $valueTp) {
  $valueDesc = $tpDescRad[$key];
  if($valueTp == 1 || $valueTp == 2) {
    $enlace9   = "radicacion/chequear.php?$phpsession&primera=1&ent=$valueTp&depende=$dependencia";
  } else {
    $enlace9   = "radicacion/NEW.php?$phpsession&ent=$valueTp&dependencia=$dependencia";
  }
  if(($valueTp==2 && ($dependencia == 534 or $dependencia == 535 or $dependencia ==90)) or $valueTp<>2){  
    if ($tpPerRad[$valueTp] == 1 or $tpPerRad[$valueTp] == 3) {
        $radicacion["radica$i"] = array('subMenu' => 0,'url' => "$enlace9",'nombre' => "$valueDesc");
        $menuRadicacion = 1;
        $i++;
    }
  }
}

if ($_SESSION["usua_masiva"] == 1) {
    $menuRadicacion = 1;
    $sub = array("masivaExterna" => array('subMenu' => 0,
                                       'url' => "./radsalida/masiva/upload2PorExcel.php?$phpsession&fechah=$fechah",
                                       'nombre' => "Masiva externa"),
              "recuperarListado" => array('subMenu' => 0,
                                          'url' => "./radsalida/masiva/cuerpo_masiva_recuperar_listado.php?$phpsession&fechah=$fechah",
                                          'nombre' => "Recuperar Listado")
    );
    $radicacion["masiva"] = array('subMenu' => 1,'url' => "#",'nombre' => 'Masiva', 'sub' => $sub);
}

if ($_SESSION["usua_perm_owncloud"] >= 1) {
    $menuRadicacion = 1;
    $radicacion["ownCloud"] = array('subMenu' => 0,
                                'url' => "uploadFiles/orfeocloud/orfeoCloud.php?$phpsession&primera=1&ent=2&depende=$dependencia",
                                'nombre' => 'Cargar Archivos Owncloud');
}

if ($_SESSION["usua_perm_nextcloud"] >= 1) {
    $menuRadicacion = 1;
    $radicacion["nextCloud"] = array('subMenu' => 0,
                                'url' => "uploadFiles/sgdcloud/sgdCloud.php?$phpsession&primera=1&ent=2&depende=$dependencia",
                                'nombre' => 'Cargar Archivos Nextcloud - Codigo de Barras');
}

if ($_SESSION["perm_radi"] >= 1) {
    $menuRadicacion = 1;
    $sub =  array(  "subirRadicado" => array(   'subMenu' => 0,
                            'url' => "uploadFiles/uploadFileRadicado.php?$phpsession&primera=1&ent=2&depende=$dependencia",
                            'nombre' => "Asociar Imagen Radicado"),
            "subirExpediente" => array(   'subMenu' => 0,
                            'url' => "uploadFiles/uploadFileExpediente.php?$phpsession&primera=1&ent=2&depende=$dependencia",
                            'nombre' => "Asociar Imagen Expediente"));
    $radicacion["asociarImagenes"] = array(   'subMenu' => 1,
                        'url' => "#",
                        'nombre' => 'Asociar Imagen',
                        'sub' => $sub);
    /* $radicacion["asociarImagenes"]=array('subMenu'=>0,
                                         'url'=>"uploadFiles/uploadFileRadicado.php?$phpsession&primera=1&ent=2&depende=$dependencia",
                     'nombre'=>'Asociar Imagenes');
     */
   // $radicacion["asociarImagenes"]=array('subMenu'=>0,'url'=>"uploadFiles/uploadAnexRadicado.php?$phpsession&primera=1&ent=2&depende=$dependencia" ,'nombre'=>'Subir anexo');
    $radicacion["subirAnexos"] = array('subMenu' => 0,'url' => "uploadFiles/uploadAnexRadicado.php?$phpsession&primera=1&ent=2&depende=$dependencia" ,'nombre' => 'Subir anexos');
}

if ($_SESSION["USUA_PERM_RADIMAILCLIENT"] >= 1) {
    $menuRadicacion = 1;
    $radicacion["emailAutoClient"] = array('subMenu' => 0,'url' => "RadiMailClient/index.php",'nombre' => 'e-Mail Client');
}

if ($_SESSION["USUA_PERM_EXPORTEXP"] >= 1) {
    $menuRadicacion = 1;
    $radicacion["exportExpediente"] = array('subMenu' => 0,'url' => "expediente/expedienteZip.php",'nombre' => 'Exportar Expediente');
}

if ($_SESSION["PERM_DESCARGAEXP"] >= 1) {
    $menuRadicacion = 1;
    $radicacion["descargaExpediente"] = array('subMenu' => 0,'url' => "expediente/expedienteDownload.php",'nombre' => 'Descargar Expediente');
    $radicacion["descargaRadicado"] = array('subMenu' => 0,'url' => "reportes/radicadoDownload.php",'nombre' => "Descargar Radicados");
}

if ($_SESSION["usuaPermRadEmail"] >= 1) {
    $menuRadicacion = 1;
    if (isset($radimail_version) && $radimail_version == 1) {
        $radicacion["email"] = array('subMenu' => 0,'url' => "radiMail/index.php",'nombre' => 'Client Mail');
    } else {
        $radicacion["email"] = array('subMenu' => 0,'url' => "radiMail4/radmail_manage.php",'nombre' => 'Client Mail');
    }
  // $radicacion["email"]=array('subMenu'=>0,'url'=>"radiMail_3/index.php",'nombre'=>'e-Mail');
}

if ($_SESSION["USUA_PERM_RADEMAIL_AUTO"] >= 1) {
    $menuRadicacion = 1;
    $radicacion["emailAuto"] = array('subMenu' => 0,'url' => "radiMail_3/index.php",'nombre' => 'e-Mail Automatico');
}

$bandejas = array();
$menuBandejas = 1;
$sub = array(
  "consultaClasica" => array('subMenu' => 0,
                           'url' => "busqueda/busquedaPiloto.php?$phpsession&&etapa=1&s_Listado=VerListado&fechah=$fechah",
                           'nombre' => 'Consulta Clasica'),
  "consultaExpedientes" => array('subMenu' => 0,
                               'url' => "busqueda/busquedaExp.php?etapa=1&s_Listado=VerListado&fechah=$fechah",
                                     'nombre' => 'Consulta Expedientes'),
 "consultaHistorico" => array('subMenu' => 0,
                           'url' => "integra/",
                           'nombre' => 'Consulta Hist&oacute;rica'),

  "Estadisticas" => array('subMenu' => 0,
                        'url' => "estadisticas/vistaFormConsulta.php?fechah=$fechah",
                        'nombre' => ' Reportes'),
);

$bandejas["consultas"] = array('subMenu' => 1,'url' => "#",'nombre' => 'Consultas','sub' => $sub);
$bandejas["general"] = array('subMenu' => 0,
                             'url' => "cuerpo.php?$phpsession$fechah&nomcarpeta=General&carpeta=9999&tipo_carpt=0",
                             'nombre' => 'General (Todos)');

require_once "include/tx/Bandejas.php";
$bandeja = new Bandejas($db);
$bandeja->codUsuario = $codusuario;
$bandeja->depeCodi = $dependencia;
$bandejasGenerales = $bandeja->getCarpetasGenerales();
foreach ($bandejasGenerales as $key => $value) {
    $valor = substr($value, 0, strpos($value, '(') - 1);
    $bandejas["bandeja_$key"] = array('subMenu' => 0,
                                    'url' => "\"cuerpo.php?$phpsession$fechah&nomcarpeta=$valor&carpeta=$key&tipo_carpt=0&order=14\"",
                                    'nombre' => "$value",
                                    'id' => "carpetap_$key");
};
//VoBo se encuentra incluido en el foreach
/*
$cont = $bandeja->getContadorFirmaMecanica($codusuario,$dependencia,$usua_doc);
$bandejas["firmaMecanica"] = array('subMenu'=>0,
                                'url'=>"\"firma/cuerpoPendientesFirma.php?$phpsession&orderTipo=desc&orderNo=3&carpeta=8&nomcarpeta=Documentos Para Firma Mecanica &orderTipo=desc&adodb_next_page=1\"",
                                'nombre'=>"Firma Mecánica ($cont)");
*/
$cont = $bandeja->getContadorBorradores($codusuario, $dependencia, $usua_doc);
$bandejas["borradores"] = array('subMenu' => 0,
                                'url' => "\"cuerpoBorrador.php?$phpsession&mostrar_opc_envio=1&orderNo=2&carpeta=8&nomcarpeta=Borradores&orderTipo=desc&adodb_next_page=1\"",
                                'nombre' => "Borradores ($cont)");

$cont = $bandeja->getContadorInformados($codusuario, $dependencia);
$bandejas["informados"] = array('subMenu' => 0,
                                'url' => "\"bandejaInformados.php?$phpsession&mostrar_opc_envio=1&orderNo=2&carpeta=8&nomcarpeta=Informados&orderTipo=desc&adodb_next_page=1\"",
                                'nombre' => "Informados ($cont)");
$contTG = $bandeja->getContadorTrabajoGrupo($codusuario, $dependencia);
if ($contTG > 0) {
    $bandejas["trabajoGrupo"] = array('subMenu' => 0,
                                          'url' => "\"tx/cuerpoInfConjunto.php?$phpsession&mostrar_opc_envio=1&orderNo=2&fechaf=$fechah&carpeta=66&nomcarpeta=Informados&orderTipo=desc&adodb_next_page=1 \"",
                                    'nombre' => "Trabajo en grupo ($contTG)");
}

//Agendados
$cont = $bandeja->getContadorAgendados($usua_doc, $dependencia, false);
$bandejas["agendados"] = array('subMenu' => 0,
                               'url' => "\"cuerpoAgenda.php?$phpsession&agendado=1&\"",
                               'nombre' => "Agendados ($cont)");
//Agendados vencidos
$cont = $bandeja->getContadorAgendados($usua_doc, $dependencia, true);
$bandejas["agendadosv"] = array('subMenu' => 0,
                                'url' => "\"cuerpoAgenda.php?$phpsession&agendado=2&\"",
                                'nombre' => "Agendados  vencidos($cont)");
//tramite conjunto se encuentra comentado en la versión actual
$data     = "Ultimas Transacciones del Usuario";
$bandejas["transacciones"] = array('subMenu' => 0,
                                   'url' => "\"cuerpoTx.php?$phpsession&$fechah&nomcarpeta=$data&tipo_carpt=0\"",
                                   'nombre' => 'Transacciones');
/*
$bandejas["expedientes"] = array('subMenu' => 0,
                                 'url' => "\"cuerpoExp.php?$phpsession&$fechah&nomcarpeta=$data&tipo_carpt=0\"",
                                 'nombre' => 'Expedientes');
/* Agnedado esta comentado     $link2show $link3show*/
/*
include("include/query/queryCuerpoPrioritario.php");
$rsP = $db->conn->query($isqlPrioritario);
$numeroP = $rsP->fields["NUMEROP"];
$bandejas["prioritarios"] = array('subMenu' => 0,
                                  'url' => "\"cuerpoPrioritario.php\"",
                                  'nombre' => "Prioritarios($numeroP)");
*/
$sub = array(
  'nuevaCarpeta' => array('subMenu' => 0,
  'url' => "\"crear_carpeta.php?$phpsession&fechah=$fechah&adodb_next_page=1\"",
  'nombre' => ' Nueva Carpeta ')
);
$bandeja->codUsuario = $codusuario;
$bandeja->depeCodi = $dependencia;
$bandejasPersonales = $bandeja->getCarpetasPersonales();
if (is_array($bandejasPersonales)) {
    foreach ($bandejasPersonales as $key => $value) {
        $data = substr($value, 0, strpos($value, '(') - 1);
        $sub["bandeja_$key"] = array('subMenu' => 0,'url' => "\"cuerpo.php?$phpsession&fechah=$fechah&tipo_carp=1&carpeta=$key&nomcarpeta=$data\"",'nombre' => "$value",'id' => "carpetaPersonal_$key");
    }
}
$bandejas["personales"] = array('subMenu' => 1,'url' => "#",'nombre' => ' Personales ', 'sub' => $sub);

$valor = $acciones;
$acciones = array('nombre' => 'Acciones', 'menu' => $valor);
$valor = $administracion;
$administracion = array('nombre' => 'Administraci&oacute;n', 'menu' => $valor);
$valor = $usuario;
$usuario = array('nombre' => "$nombUser", 'menu' => $valor);
$valor = $radicacion;
$radicacion = array('nombre' => "Radicación", 'menu' => $valor);
$valor = $bandejas;
$bandejas = array('nombre' => "Bandejas", 'menu' => $valor);
$valor = $opciones;
$opciones = array('nombre' => "Opciones", 'menu' => $valor);
$valor = $certificados;
$certificados = array('nombre' => "Certificados", 'menu' => $valor);
if (file_exists($ruta_raiz . '/process/controllers/getReq.php')) {
    include_once $ruta_raiz . '/process/controllers/getReq.php';
    $getNot = getNotifications($db, $krd);
    $notificacion = array('nombre' => "notificacion", 'cantidad' => $getNot['cantidad'], 'menu' => $getNot['nots']);
} else {
    $notificacion = array('nombre' => "notificacion", 'cantidad' => 0, 'menu' => array());
}

$menus = array('acciones' => $acciones,
               'administracion' => $administracion,
               'usuario' => $usuario,
               'radicacion' => $radicacion,
               'bandejas' => $bandejas,
               'opciones' => $opciones,
               'certificados' => $certificados);
// '<pre>'.var_dump($menus).'</pre>';
// function imprimirKey($arr,$space){
//     if(is_array($arr)){
//         echo "$space{\n";
//         foreach($arr as $key => $value){
//             echo "$space$key\n";
//             imprimirKey($value,"-\t$space");
//         }
//         echo"$space}\n";
//     }
// }
// echo "<pre>";
// imprimirKey($menus,"");
// echo "</pre>";
$urlCargaValores = "\"include/tx/json/getRegistrosCarpetaGen.php?codUsuario=$codusuario&depeCodi=$dependencia&carpetaPer=\"";

include(SMARTY_DIR . 'Smarty.class.php');
$smarty = new Smarty();
$smarty->template_dir = "./themes/$theme";
$smarty->compile_dir = $CONTENT_PATH . '/tmp/';
$smarty->config_dir = './configs/';
$smarty->cache_dir = $CONTENT_PATH . '/tmp/';
$smarty->left_delimiter = '<!--{';
$smarty->right_delimiter = '}-->';
$smarty->assign("urlCargaValores", $urlCargaValores);
$smarty->assign("menuAcciones", $menuAcciones);
$smarty->assign("menuAdministracion", $menuAdministracion);
$smarty->assign("menuRadicacion", $menuRadicacion);
$smarty->assign("menuBandejas", $menuBandejas);
$smarty->assign("colorFondo", $colorFondo);
$smarty->assign("ambiente", $ambiente);
$smarty->assign("entidad", $entidad);
$smarty->assign("notificacion", $notificacion);
$smarty->assign("tema", $theme);
$smarty->assign("entidad_largo", $entidad_largo);
if ($menuAcciones) {
    $smarty->assign("acciones", $acciones);
}
if ($menuAdministracion) {
    $smarty->assign("administracion", $administracion);
}
if ($menuRadicacion) {
    $smarty->assign("radicacion", $radicacion);
}
if ($menuBandejas) {
    $smarty->assign("bandejas", $bandejas);
}
$smarty->assign("opciones", $opciones);
$smarty->assign("usuario", $usuario);
$smarty->assign("menus", $menus);
$smarty->display('index.tpl');
