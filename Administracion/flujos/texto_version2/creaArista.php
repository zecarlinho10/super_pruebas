<?php
  /**
   * @author Jairo Losada   <jlosada@gmail.com>
   * @author Cesar Gonzalez <aurigadl@gmail.com>
   * @license  GNU AFFERO GENERAL PUBLIC LICENSE
   * @copyright

    SIIM2 Models are the data definition of SIIM2 Information System
    Copyright (C) 2013 Infometrika Ltda.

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

  /**
   * Pagina que crea las aristas de un proceso
   * @autor Jairo Losada 2009-08
   *        Correlibre.org 2013
   * @licencia GNU/GPL V 3
  */
  foreach ($_GET as $key => $valor)   ${$key} = $valor;
  foreach ($_POST as $key => $valor)   ${$key} = $valor;

  if($_GET["crear"]) $crear = $_GET["crear"];
  if($_GET["proceso"]) $proceso = $_GET["proceso"];
  if($_GET["etapaCreaArista"]) $etapaCreaArista = $_GET["etapaCreaArista"];

  if($_POST["nombreEtapa"]) $nombreEtapa = $_POST["nombreEtapa"];
  if($_POST["etapaInicial"]) $etapaInicial = $_POST["etapaInicial"];
  if($_POST["etapaFinal"]) $etapaFinal = $_POST["etapaFinal"];
  if($_POST["terminoEtapa"]) $terminoEtapa = $_POST["terminoEtapa"];
  if($_POST["nombreProceso"]) $nombreProceso = $_POST["nombreProceso"];
  if($_POST["codserie"]) $codserie = $_POST["codserie"];
  if($_POST["tsub"]) $tsub = $_POST["tsub"];
  if($_POST["tipo"]) $tipo = $_POST["tipo"];
  if($_POST["proceso"]) $proceso = $_POST["proceso"];
  if($_POST["etapaAEliminar"]) $etapaAEliminar = $_POST["etapaAEliminar"];
  if($_POST["clickboton"]) $clickboton = $_POST["clickboton"];
  if($_POST["etapaInicial"]) $cetapaInicial = $_POST["etapaInicial"];
  if($_POST["etapaFinal"]) $etapaFinal = $_POST["etapaFinal"];
  if($_POST["descripcionArista"]) $descripcionArista = $_POST["descripcionArista"];
  if($_POST["diasMinimo"]) $diasMinimo = $_POST["diasMinimo"];
  if($_POST["diasMaximo"]) $diasMaximo = $_POST["diasMaximo"];
  if($_POST["trad"]) $trad = $_POST["trad"];
  if($_POST["tipificacion"]) $tipificacion = $_POST["tipificacion"];
  if($_POST["automatico"]) $automatico = $_POST["automatico"];
  if($_POST["ClickCrea"]) $ClickCrea = $_POST["ClickCrea"];
  if($_POST["clickboton"]) $clickboton = $_POST["clickboton"];
  if($_POST["Button_x"]) $Button_x = $_POST["Button_x"];
  if($_POST["Button_y"]) $Button_y = $_POST["Button_y"];
  if($_POST["Button"]) $Button = $_POST["Button"];

  $ruta_raiz = "../../..";
  $entrada = 0;
  $modificaciones = 0;
  $salida = 0;
  $trdDisabled = false;

  include "$ruta_raiz/config.php";
  include_once "$ruta_raiz/include/db/ConnectionHandler.php";
    $db = new ConnectionHandler( "$ruta_raiz" );
    //$db->conn->debug = true;
    if (!defined('ADODB_FETCH_ASSOC'))define('ADODB_FETCH_ASSOC',2);
    $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
  if( $_GET['proceso'] != '' ){
    $procesoSelected = $_GET['proceso'];
  }elseif ( $_POST['proceso'] != ''){
    $procesoSelected = $_POST['proceso'];
  }
  include_once "$ruta_raiz/include/query/flujos/queryAristas.php";
  $rsDepMax = $db->conn->Execute( $sqlMax );
  $idEtapas = $rsDepMax->fields['MAXETAPAS'];
?>

<html>
<head>
  <title>Creaaci&oacute;n de Conexi&oacute;n</title>
  <meta charset="utf-8">
  <!-- Bootstrap core CSS -->
  <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>

  <script language="JavaScript">
    var nodo = 0;
    function nuevoAjax(){
      var xmlhttp=false;
      if(typeof XMLHttpRequest!='undefined'){
        xmlhttp = new XMLHttpRequest();
      } else {
        try {
          this.xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
        } catch (e) {
          try {
            this.xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
          } catch (E) {
            xmlhttp = false;
          }
        }
      }
      return xmlhttp;
    }

    function $(elemento){
      return document.getElementById(elemento);
    }

    function consulta(componente){
      var compon;
      var param = "";
      var nodo = "";
      var nomcompo = componente.id.substr( 0, 4 );

      if( nomcompo == "tsub" ){
        nodo = componente.id.substr( 4 );
        compon = "tipo";
        param = "&tsub=" + componente.value;
      } else {
        nodo = componente.id.substr(8);
        compon = "tsub";
        param = "&subserie=1";
      }
      pagina = "trd.php?codserie=" + $("codserie").value + param;
      ajax = nuevoAjax();
      ajax.open("GET",pagina ,true);
      ajax.onreadystatechange=function() {
        if (ajax.readyState==4) {
          $(compon).innerHTML = ajax.responseText;
        }
      }
      ajax.send(null)
    }

    function validarDatos(){
      if(document.frmCrearArista.descripcionArista.value == ""){
        alert("Debe ingresar la descripcion de la Conexion." );
        document.frmCrearArista.descripcionArista.focus();
        return false;
      }

      var minimo = document.frmCrearArista.diasMinimo.value;
      var maximo = document.frmCrearArista.diasMaximo.value;
      var enteroMin = parseInt(minimo);
      var enteroMax = parseInt(maximo);

      if( enteroMin < 0 || enteroMin > 999 ){
        alert("El valor para Dias Minimo debe estar entre 0 y 999" );
        document.frmCrearArista.diasMinimo.focus();
        return false;
      }

      if( enteroMax < 0 || enteroMax > 999 ){
        alert("El valor para Dias Maximo debe estar entre 0 y 999" );
        document.frmCrearArista.diasMaximo.focus();
        return false;
      }

      if( minimo != '' && isNaN(enteroMin) ){
        alert( "Solo debe ingresar numeros en dias minimo" );
        document.frmCrearArista.diasMinimo.focus();
        return false;
      }

      if( maximo != '' && isNaN(enteroMax) ){
        alert( "Solo debe ingresar numeros en dias maximo" );
        document.frmCrearArista.diasMaxnimo.focus();
        return false;
      }

      var automatico = document.frmCrearArista.automatico.checked;
      var tipifica = document.frmCrearArista.tipificacion.checked;
      var rolOrigen = document.frmCrearArista.codRolOri.value;
      var rolDestino = document.frmCrearArista.codRolDes.value;

      if( automatico && ( ( !tipifica && ( rolOrigen == 0 || rolDestino == 0) ) ||
          ( tipifica && ( rolOrigen == 0 || rolDestino == 0) && !( rolOrigen == 0 && rolDestino == 0) )
        )
      ){
        alert("Si selecciona automático, debe seleccionar una tipificación o los roles de origen y destino.");
        return false;
      }

      var serieDoc = document.frmCrearArista.codserie.value;
      var subserieDoc = document.frmCrearArista.tsub.value;
      var tipoDoc = document.frmCrearArista.tipo.value;
      var trad = document.frmCrearArista.trad.value;

      if( tipifica && ( serieDoc == 0 || subserieDoc == 0 || tipoDoc == 0 || trad == 0 )){
        alert("Si selecciona tipificacion, debe seleccionar la serie, subserie y tipo documental. \nadicional debe seleccionar un tipo de radicado");
        return false;
      }

      document.frmCrearArista.submit();
    }

    function Start(URL, WIDTH, HEIGHT){
      windowprops = "top=0,left=0,location=no,status=no, menubar=no,scrollbars=yes, resizable=yes,width=700,height=500";
      window.open(URL , "preview", windowprops);
    }

    function cerrar(){
      window.close();
      window.opener.regresar();
    }

    function regresar(){
      window.location.reload();
      window.close();
    }

    function verificaEliminacion( aristaParaEliminacion, form ){
      var confirmaEliminacion = confirm("Seguro que desea eliminar la conexion: " + aristaParaEliminacion);
      if( confirmaEliminacion ){
        form.submit();
        return true;
      } else {
        if (form.aristaAEliminar.length){
          for (var b = 0; b < form.aristaAEliminar.length; b++){
            if (form.aristaAEliminar[b].checked){
              form.aristaAEliminar[b].checked = false;
              break;
            }
          }
        } else {
          form.aristaAEliminar.checked = false;
        }
        return false;
      }
    }

    function verificaEtapas(){
      //Verificar primero si hay etapas para el flujo, si no hay no se pueden crear aristas
      <?
        if( $idEtapas < 1 ){
      ?>
          alert("El flujo para el Proceso seleccionado no tiene Etapas,\npor lo tanto no puede crear Conexiones. \nSera redireccionado a la pagina de creacion de etapas.");
          window.location = 'creaEtapa.php?proceso=<?=$procesoSelected?>';
      <?
        } else {
      ?>
          return true;
      <?
        }
      ?>
    }
  </script>
</head>

<body onload="verificaEtapas()">
<?
  if( $aristaAEliminar ){
    $queryELimina = "DELETE FROM SGD_FARS_FARISTAS WHERE SGD_FARS_CODIGO = " .$aristaAEliminar;
    $rs = $db->conn->query( $queryELimina );

    if($rs) {
      $resultadoInsercion = "Se elimin&oacute; la conexi&oacute;n de forma satisfactoria";
    } else {
      $resultadoInsercion = "Error eliminando la conexi&oacute;n";
    }
  }

  if ($_GET['etapaCreaArista']) {
    $etapaInicial = $_GET['etapaCreaArista'];
  } elseif ($_POST['etapaCreaArista']) {
    $etapaInicial = $_POST['etapaCreaArista'];
  }

  if( $_POST['descripcionArista'] != '' && !$aristaAEliminar && $ClickCrea == 'Crear' && (
      (
        $_POST['automatico'] != null && (
          (
            $_POST['codRolOri'] != 0 &&
            $_POST['codRolDes'] != 0 &&
            $_POST['tipificacion'] == null &&
            $_POST['codserie'] == 0 &&
            $_POST['tsub'] == 0 &&
            $_POST['tipo'] == 0
          ) || (
            $_POST['tipificacion'] != null &&
            $_POST['codserie'] != null &&
            $_POST['tsub'] != null &&
            $_POST['tipo'] != null &&
            $_POST['codserie'] != 0 &&
            $_POST['tsub'] != 0 &&
            $_POST['tipo'] != 0 && (
              (
                $_POST['codRolOri'] != 0 && $_POST['codRolDes'] != 0
              ) || (
                $_POST['codRolOri'] == 0 && $_POST['codRolDes'] == 0
              )
            )
          )
        )
      ) || (
        $_POST['automatico'] == null &&
        $_POST['tipificacion'] == null &&
        $_POST['codRolOri'] == null &&
        $_POST['codRolDes'] == null&&
        $_POST['codserie'] == 0 &&
        $_POST['tsub'] == 0 &&
        $_POST['tipo'] == 0
      )
    )
  ){
    include "$ruta_raiz/include/tx/Proceso.php";
    $flujo = new AristaFlujo( $db );
    // if( $_POST['tipificacion'] != ''){
    //   $serieArista = $codserie;
    //   $subserieArista = $tsub;
    // } else {
    //   $serieArista = 0;
    //   $subserieArista = 0;
    // }

    $flujo->initArista( $etapaInicial, $etapaFinal, $descripcionArista, $diasMinimo, $diasMaximo, $trad, $codserie, $tsub, $tipo, $procesoSelected, $automatico, $tipificacion, $frmUrl, $frmNombre, $notificar, $codRolOri, $codRolDes );
    $resultadoInsercion = $flujo-> insertaArista();
  }

  $deshabilitaTRD = $tipificacion ? " " : "disabled=true";
  $deshabilitaAuto = $automatico ? " " : "disabled=true";
?>

<form name='frmCrearArista' action='creaArista.php?proceso=<?=$procesoSelected?>' method="post" class="smart-form">
  <table width="93%" class="table table-bordered" align="center">
    <tr bordercolor="#FFFFFF">
      <td colspan="2" class="titulos4">
        <center>
          <p><b><span class=etexto>ADMINISTRACI&Oacute;N DE FLUJOS</span></b></p>
          <p><b><span class=etexto>Crear conexi&oacute;n</span></b></p>
        </center>
      </td>
    </tr>
  </table>

  <table width=93% class="table table-bordered" align="center">
    <tr>
      <td><small>Etapa Inicial</small></td>
      <td colspan=3><label class="select state-success">
      <?
        $rsDep = $db->conn->Execute( $sql );
        print $rsDep->GetMenu2( "etapaInicial", $etapaInicial, false, false, 0," class='select'" );
      ?>
        </select>
      </td>
    </tr>
    <tr>
      <td><small>Etapa Final</small></td>
      <td colspan=3><label class="select state-success">
      <?
        $rsDep = $db->conn->Execute( $sql );
        print $rsDep->GetMenu2( "etapaFinal", $etapaFinal, false, false, 0," class='select'" );
      ?>
        </label>
      </td>
    </tr>
    <tr>
      <td><small>Descripci&oacute;n:</small></td>
      <td colspan=3>
        <label class="input state-success">
          <input type="text" name="descripcionArista" id="descripcionArista" value="<?=$descripcionArista?>" size=60 lenght=100 >
        </label>
      </td>
    </tr>
    <tr>
      <td height="23" align="left" colspan="1" width="25%">
        Url / Formulario
      </td>
      <td height="23" colspan="3" width="75%">
        <label class="input state-success">
          <input type="text" name="frmNombre" id="frmNombre" value="<?=$frmNombre?>" size=80 lenght=100  class="select state-success">
        </label>
      </td>
    </tr>
    <tr>
      <td height="23" align="left" colspan="1" width="25%">
        Nombre Formulario / Link
      </td>
      <td height="23" colspan="3" width="75%">
        <label class="input state-success">
          <input type="text" name="frmUrl" id="frmUrl" value="<?=$frmUrl?>" size=80 lenght=100 class="select state-success">
        </label>
      </td>
    </tr>
    <tr>
      <td width="25%">
        <small>D&iacute;as M&iacute;nimo:</small>
      </td>
      <td width="25%">
        <small>
          <label class="input state-success">
            <input type="text" name="diasMinimo" value="<?=$diasMinimo?>" size="15" lenght="3" >
          </label>
        </small>
      </td>
      <td width="25%">
        <small>D&iacute;as M&aacute;ximo</small>
      </td>
      <td width="25%">
        <label class="input state-success">
          <input type="text" name="diasMaximo" value="<?=$diasMaximo?>" size="15" lenght="3">
        </label>
      </td>
    </tr>
    <tr>
      <td width="25%"><small>Tipo de Radicado:</small></td>
      <td width="25%">
        <label class="select state-success">
        <?
          include_once "$ruta_raiz/include/query/flujos/queryTiposDoc.php";
          $rsDep = $db->conn->Execute( $sql );

          print $rsDep->GetMenu2( "trad", $trad, "0:-- Ninguno --", false, ""," class='select'" );
        ?>
        </label>
      </td>
      <td width="25%">
        <small>Proceso Autom&aacute;tico:</small>
      </td>
      <td width="25%">
        <input type="checkbox" name="automatico" <? if ($automatico) echo "checked"; else echo "";?> onchange="submit();">
      </td>
    </tr>
    <?php
      if($automatico){
    ?>
    <tr>
      <td width="25%">
        <small>Incluye Accion al Clasificar (Tipificaci&oacute;n:)
      </td>
      <td width="25%">
        <input type="checkbox" name="tipificacion" <? if ($tipificacion) echo "checked"; else echo "";?> onchange="submit();">
      </td>
      <td width="25%">
        Notificar al remitente:
      </td>
      <td width="25%">
        <input type="checkbox" name="notificar" value="$notificar" <? if ($notificar) echo "checked"; else echo "";?> >
      </td>
    </tr>
    <?php
      }
    ?>
  </table>

  <?php
    if($automatico){
      if($tipificacion){
  ?>
  <table width="93%" align="center" border="0" cellpadding="0" cellspacing="5" class="borde_tab" id=tablaTRD >
    <tr align="center">
      <td height="35" colspan="2" class="titulos4">
        Aplicaci&oacute;n de la TRD para la Conexi&oacute;n
      </td>
    </tr>
    <tr align="center">
      <td width="36%" >SERIE</td>
      <td width="64%" height="35" >
        <label class="select state-success">
        <?php
          include "$ruta_raiz/trd/actu_matritrd.php";
          if(!$codserie) $codserie = 0;
          $fechah=date("dmy") . " ". time("h_m_s");
          $fecha_hoy = Date("Y-m-d");
          $sqlFechaHoy=$db->conn->DBDate($fecha_hoy);
          $check=1;
          $fechaf=date("dmy") . "_" . time("hms");
          $num_car = 4;
          $nomb_varc = "sgd_srd_codigo";
          $nomb_varde = "sgd_srd_name";
          include "$ruta_raiz/include/query/trd/queryCodiDetalle.php";

          // $sqlConcat = $db->conn->Concat("$nomb_varde","' -- '","$nomb_varc");
          $querySerie = "select distinct ($sqlConcat) as detalle, id, sgd_srd_codigo
                         from sgd_srd_seriesrd
                         order by detalle";
          $rsD=$db->conn->query($querySerie);
          $comentarioDev = "Muestra las Series Docuementales";
          include "$ruta_raiz/include/tx/ComentarioTx.php";
          //$codserie = $_SESSION["serieProc"];
          print $rsD->GetMenu2("codserie", $codserie, "0:-- Seleccione --", false,"","onChange='consulta(this);' class='select' " . $deshabilitaTRD." id='codserie'"  );
        ?>
        </label>
      </td>
    </tr>
     <tr align="center">
      <td width="36%" >SUBSERIE</td>
      <td width="64%" height="35" >
        <label class="select state-success">
          <select name="tsub" id="tsub" onChange="consulta(this);" class="select">
            <option value="0" selected >-- Seleccione --</option>
          </select>
        </label>
      </td>
    </tr>
    <tr align="center">
      <td width="36%" >TIPO DE DOCUMENTO</td>
      <td width="64%" height="35" >
        <label class="select state-success">
          <select name="tipo" id="tipo" class="select">
            <option value="0" selected >-- Seleccione --</option>
          </select>
        </label>
      </td>
    </tr>
  </table>
  <?php
      }
  ?>
  <table width="93%" align="center" border="0" cellpadding="0" cellspacing="5" class="borde_tab" >
    <tr align="center">
      <td height="35" colspan="2" class="titulos4">Cambio en ROL para la Conexi&oacute;n</td>
    </tr>
    <tr align="center">
      <td width="36%" >Rol usuario origen</td>
      <td width="64%" height="35" >
        <label class="select state-success">
        <?php
          $querySerie = "select nombre, id from autg_grupos";
          $rsD=$db->conn->query($querySerie);

          print $rsD->GetMenu2("codRolOri", $codRolOri, "0:-- Seleccione --", false,"","class='select' " . $deshabilitaAuto );
        ?>
        </label>
      </td>
    </tr>
     <tr align="center">
      <td width="36%" >Rol usuario destino</td>
      <td width="64%" height="35" >
        <label class="select state-success">
        <?php
          $querySerie = "select nombre, id from autg_grupos";
          $rsD=$db->conn->query($querySerie);

          print $rsD->GetMenu2("codRolDes", $codRolDes, "0:-- Seleccione --", false,"","class='select' " . $deshabilitaAuto );
        ?>
        </label>
      </td>
    </tr>
    </tr>
  </table>
  <?php
    }
  ?>

  <input name='proceso' type='hidden' value='<?=$procesoSelected?>'>

  <table width=93% class="table table-bordered" align="center">
    <tr>
      <td height="30" colspan="2" >
        <footer>
          <input class="btn btn-success" type="submit" Value="Crear" onClick=" return validarDatos();" name="ClickCrea">
          <input class="btn" type=button name=Cerrar id=Cerrar Value="Cerrar" onclick='cerrar();'>
        </footer>
      </td>
    </tr>
  </table>

  <?
    if ($_POST['descripcionArista'] != '' || $aristaAEliminar != null ){
  ?>
    <center>
      <table class="table table-bordered">
        <tr>
          <td class=titulosError>
             <?=$resultadoInsercion?>
          </td>
        </tr>
      </table>
    </center>
  <?
    }
  ?>
  <?
    include("./listadoAristas.php");
  ?>
</form>
</body>
</html>
