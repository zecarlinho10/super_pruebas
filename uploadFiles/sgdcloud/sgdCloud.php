<?php
session_start();
ini_set("display_errors",0);
date_default_timezone_set('America/Bogota');
$ruta_raiz = "../..";
foreach ($_GET as $key => $valor)
    $$key = $valor;
foreach ($_POST as $key => $valor)
    $$key = $valor;
$krd = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc = $_SESSION["usua_doc"];
$codusuario = $_SESSION["codusuario"];
$id_rol = $_SESSION["id_rol"];
$id_rol = 5;
$ruta_raiz = "../..";
include('validadte.php');
$script = "operSGDCloud.php";
include ('sgdCloud-class.php');
//include_once "tpDocumento.php";
include ($ruta_raiz.'/config.php');
//@$ruta_owonclod se importa directamenete del archivo de configuraciones (config.php)
$cloud = new sgdCloud($ruta_owonclod, $ruta_raiz);
//$cloud->setUserLogin();
$ownUser = $cloud->dataUser();
if (!$fechaIni)
    $fechaIni = date('d/m/y');
if (!$fechaFin)
    $fechaFin = date('d/m/y');
$optionTp = "";
//colocar permiso
$_SESSION['usua_scan'] =1;
if (!$_SESSION['usua_scan'] == 1) {
    die('Notiene permiso de acceder');
}
/* datos a cconfigurar* */
//$userOwncloud='digitalizador5';
$userOwncloud = $cloud->getUserCloud();
$ukrd = $cloud->getUserLogin();
$classR = '';
$classA = '';
$classE = ' class="active"';
$styleAE = ' style="background-color: #4A646C; color: white;"';
$styleAA ='  style="background-color: #4A646C; color: white; opacity: 0.6;"';
if (!$tpAxion)
    $tpAxion = 'ENTRADA';
switch ($tpAxion) {
  case 'RADICADOS':
    $dataDD = 'R';
    $classR = ' class="active"';
    break;
  case 'ENTRADA':
    $dataDD = 'F';
    $classE = ' class="active"';
    $classA = '';
    $styleAE = ' style="background-color:  #4A646C; color: white;"';
    $styleAA ='  style="background-color: #4A646C; color: white; opacity: 0.6;"';
    break;
  case 'info':
    $dataDD = 'I';
    $classI = ' class="active"';
    break;
  default:
    $dataDD = 'A';
    $classA = ' class="active"';
    $classE = '';
    $styleAA ='  style="background-color: #4A646C; color: white;"';
    $styleAE = ' style="background-color: #4A646C; color: white; opacity: 0.6;"';
    $numtp = count($tdocumentales);
    for ($i = 0; $i < $numtp; $i++) {
        $nomTP = $tdocumentales[$i]["DESCRIP"];
        $codTP = $tdocumentales[$i]["CODIGO"];
        $optionTp.="<option value='$codTP'>$nomTP</option>";
    }

    break;
}

$carpS = $tpAxion;

?>
<!DOCTYPE html >
<html lang="es">
    <head>
        <title>Scan OwnCloud SGD</title>
        <script language="JavaScript" src="common.js"></script>
        <?php  include_once "$ruta_raiz/htmlheader.inc.php";  ?>
        <link href="<?=$ruta_raiz?>/estilos/correlibre.bootstrap.min.css" rel="stylesheet">
        <!-- JS file -->
        <script src="<?=$ruta_raiz?>/include/EasyAutocomplete/jquery.easy-autocomplete.min.js"></script>

        <!-- CSS file -->
        <link rel="stylesheet" href="<?=$ruta_raiz?>/include/EasyAutocomplete/easy-autocomplete.min.css">

        <!-- Additional CSS Themes file - not required-->
        <link rel="stylesheet" href="<?=$ruta_raiz?>/include/EasyAutocomplete/easy-autocomplete.themes.min.css">
        <script type="text/javascript">
        function nombreItem(){
    alert($(this).val());

  }
    function Listar() {
      var usA = document.getElementById('user').value;
      var poststr = "action=Listar&usA=" + usA;
      url = "<? echo $script; ?>";
      partes(url, 'listados', poststr, '');
    }

    function subir(div, name, pages, user, peso, acc, k) {

    if (acc == 1 || acc == 2 || acc == 3) {
    if (acc == 1) {
    var txt = 'Se modificar\u00e1  el';
    var r = prompt(txt + " radicado " + name.slice(0, -4) + "\n  Esta Seguro de hacer esta acci\u00f3n \n Por favor Escriba la Obsevaci\u00f3n", "");
    if (r == false)
      return false;
    if (r.length <= 5){
      alert('Observaci\u00f3n debe ser de mas de 5 caracteres' );
    return false;
    }

    }
    if (acc == 2) {
      txt = 'Definitivo del';
    var r = confirm(txt + " radicado " + name.slice(0, -4) + " Esta Seguro de hacer esta acci\u00f3n");

    if (r == false)
      return false;
    }
    if (acc == 3) {
      var txt = 'Se va a anexar al ';
      var r = document.getElementsByName("desc")[k].value;
      var idTp = name.replace('.','');
      var tprCodigo = document.getElementById("tpCodigo_"+idTp).value;

    }
    }
    // return false;
    document.getElementById(div).innerHTML = '<center><img  alt="Procesando" src="<?= $ruta_raiz; ?>/imagenes/loading.gif"></center>';
    var poststr = "action=<?php echo $dataDD; ?>subir&name=" + name + "&pages=" + pages + "&userOwn=" + user + "&pesoA=" + peso+'&r='+r+"&tprCodigo="+tprCodigo;
    url = "<?php echo $script; ?>";
    partes(url, div, poststr, '');
    } // Fin de Subir ...


            function subirf(div, name, pages, user, peso, acc) {

            if (acc == 1 || acc == 2) {
            if (acc == 1) {
            var txt = 'Se modificara el';
            var r = prompt(txt + " radicado " + name.slice(0, -4) + "\n  Esta Seguro de hacer esta accion \n Por favor Escriba la Obsevacion", "");


            if (r == false)
            return false;
            if (r.length <= 10){
            alert('Observacion debe ser de mas 10 caracteres' );
            return false;
            }

            }
            if (acc == 2) {
            txt = 'Definitivo del';
            var r = confirm(txt + " radicado " + name.slice(0, -4) + " Esta Seguro de hacer esta accion");

            if (r == false)
            return false;
            }
            }
            //         return false;
            document.getElementById(div).innerHTML = '<center><img  alt="Procesando" src="<?= $ruta_raiz; ?>/imagenes/loading.gif"></center>';
            var poststr = "action=<?php echo $dataDD; ?>subirf&name=" + name + "&pages=" + pages + "&userOwn=" + user + "&pesoA=" + peso+'&r='+r;
            url = "<?php echo $script; ?>";
            partes(url, div, poststr, '');
            }
            function subir2(div, name, pages, user, peso, tpdoc) {
            //document.getElementById(div).innerHTML = '<center><img  alt="Procesando" src="<?= $ruta_raiz; ?>/imagenes/loading.gif"></center>';
            var tpdocS = document.getElementById(tpdoc).value;
            //var comentarioS = document.getElementById(comentario).value;
            alert(tpdocS);
            if (tpdocS == '-') {
            alert('Debe selecionar un tipo de documento');
            return false;
            }
            alert(comentarioS);
            if (comentarioS == '-') {
            alert('Debe selecionar un Comentario');
            return false;
            }
	    var txt = 'El anexo al';
            var r = prompt(txt + " radicado " + name.substring(0, 14) + " necesita una observacion \n Por favor Escriba la Obsevacion", "");
            //alert( );
            //if (r == false)
            //return false;
	    document.getElementById(div).innerHTML = '<center><img  alt="Procesando" src="<?= $ruta_raiz; ?>/imagenes/loading.gif"></center>';
            var poststr = "action=<?php echo $dataDD; ?>subir&name=" + name + "&pages=" + pages + "&userOwn=" + user + "&pesoA=" + peso + "&tpdoc=" + tpdocS + "&comentario=" + r;
            url = "<?php echo $script; ?>";
            partes(url, div, poststr, '');

            }
function funlinkArchivo(numrad, rutaRaiz){
	var nombreventana = "linkVistArch";
	var url           = rutaRaiz + "../linkArchivo.php?<? echo session_name()."=".session_id()?>"+"&numrad="+numrad;
	var ventana       = window.open(url,nombreventana,'scrollbars=1,height=50,width=250');
	//setTimeout(nombreventana.close, 70);
	return;
}
function mostrar(url) {
  var urlT = url;
  document.getElementById('radAR').innerHTML ='RENOMBRAR ARCHIVO ';
  document.getElementById('nom_archO').readOnly = false;
  document.getElementById('nom_archO').value = '';
  document.getElementById('resultado').style='display:none';
  document.getElementById('operacion').style='display';

  var oldEmbed = document.getElementById('embed1');
  var newEmbed = oldEmbed.cloneNode(true);

  document.getElementById('nom_archO').value =urlT;
  //alert(urlT);
  newEmbed.src = urlT;
  oldEmbed.parentNode.replaceChild(newEmbed, oldEmbed);
  document.getElementById('nom_archi').value = '';

}
function renomArch(div,lonRadicad){

    var nomOrigen = document.getElementById('nom_archO').value;
    var nomDestino = document.getElementById('nom_archi').value;
    var longValRad = lonRadicad;
		if(nomDestino.length<lonRadicad){
				alert('El nombre del archivo debe corresponder al N\u00FAmero del Radicado('+lonRadicad+ 'd\u00EDgitos)');
				return false;
     }
     else {
       document.getElementById('nom_archO').readOnly = true;
       document.getElementById('resultado').style='display';
       document.getElementById('operacion').style='display:none';

// return false;
var poststr = "action=modNombreA&nameOrigen=" + nomOrigen + "&nameDestino=" + nomDestino;
url = "<?php echo $script; ?>";
partes(url, div, poststr, '');
}
}
        </script>
    <style>
    .ui-autocomplete-loading {
      background: white url("<?=$ruta_raiz?>/img/loading_16x16.gif") right center no-repeat;
    }
    </style>
</head>
    <body>

    <nav1><div id="navigation">
            <ul id="apps" class="nav nav-tabs">

                <li data-id="files_index" ><a <?php echo $styleAE; ?> href="sgdCloud.php?tpAxion=ENTRADA" title="Entrada"  <?php echo $classE; ?>>&nbsp; Entrada&nbsp; &nbsp; </a>
                </li>
                <!-- <li data-id="files_index"><a style="" href="sgdCloud.php?tpAxion=RADICADOS" title=""  <?php echo $classR; ?>>Radicados</a>
                </li> -->
                <li data-id="gallery_index"><a s<?php echo $styleAA; ?> href="sgdCloud.php?tpAxion=ANEXOS" <?php echo $classA; ?> title="Anexos&nbsp; &nbsp; ">Anexos</a>
                </li>
                <!--<li data-id="calendar_index"><a style="" href="sgdCloud.php?tpAxion=info" <?php echo $classI; ?> title=""><span>Informe</span></a>
                </li>-->
                <!-- <li data-id="calendar_index"><a style="" href="sgdCloud.php" title=""><span>Ajustes</span></a>
                </li> -->
            </ul>
        </div></nav1>

    <div id="content" style="height: 244px; width: 80%;">
                            <!--[if IE 8]><style>input[type="checkbox"]{padding:0;}table td{position:static !important;}</style><![endif]-->
        <div id="notification" style="display: none;"></div>
        <?php
        if ($tpAxion == 'info') {
            ?>
            <table class="table table-bordered">
                <thead>
                <form action='' method="post" name='Informacion' class='form-smart'>
                    <tr>
                        <th id="headerName" style="width: 200px">

                            <span class="name">Fecha Inicio</span>
                        </th>
                        <th id="headerSize"> <input readonly="true" type="text" class="tex_area" name="fechaIni"	id="fechaIni" size="10" value="<?php echo $fechaIni; ?>" />
                            <script	language="javascript">
                                var A_CALTPL = {'imgpath': '<?= $ruta_raiz ?>/js/calendario/img/',
                                'months': ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                                'weekdays': ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'], 'yearscroll': true, 'weekstart': 1, 'centyear': 70}
                                new tcal({'formname': 'Informacion', 'controlname': 'fechaIni'}, A_CALTPL);
                            </script></th>
                        <th id="headerDate" style="width: 100px">
                            <span id="modified">Fecha Final</span></th>
                        <th id="headerDate" style="width: 100px">
                            <input readonly="true" type="text" class="tex_area" name="fechaFin"	id="fechaFin" size="10" value="<?php echo $fechaFin; ?>" />
                            <script	language="javascript">
                                new tcal({'formname': 'Informacion', 'controlname': 'fechaFin'}, A_CALTPL);
                            </script>	</th>
                        <th id="headerDate" style="width: 100px">
                            <input type="submit" value="Cosultar"></th>
                    </tr>
                </thead></table>
            <input type="hidden" name='tpAxion' value='info'>

            </form>
            <?

            echo $cloud->ListarRadSinImagenes(205, $fechaIni, $fechaFin);
            } else {
            ?>
            <table class='table table-bordered'>

                <?php
                if ($tpAxion == 'ANEXOS'){
						unset($ownUser);
						$ownUser[]=strtolower($krd);
	                    echo $cloud->ListarImagenes($ruta_owonclod, $ownUser, $carpS, strtolower($krd), $optionTp);
					}
                else{
					if ($_SESSION['usua_scan'] == 1)
						unset($ownUser);
						$ownUser[]=strtolower($krd);
      		            echo $cloud->ListarImagenesAvanzada($ruta_owonclod, $ownUser, $carpS, strtolower($krd), $optionTp,$carp_owonclod);
                }
                ?>

            </table>
        <?php }
//echo $ruta_owonclod;
?>
<div  id="modalPl" class="modal fade" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-lg"  >
        <div class="modal-content" style="height: 610px; width: 850px">
         <div class="modal-header alert alert-info">
           <button type="button" onclick="javascript:window.location.reload()" class="close  btnh2" data-dismiss="modal" aria-label="cerrar" ><span aria-hidden="true">X</span></button>
               <h4 class="modal-title text-center text-primary " id='modaltittle'><label id='radAR'></label></h4>
                </div>
                <div class="modal-body">
				              <div class="form-group ">
     					              <embed id="embed1" src="" width="800" height="400" type="application/pdf">
      		            </div>
                      <div id= "operacion" class="alert alert-success col-sm-12 col-lg-12 col-md-12">
                      <div class="form-group" >
                          <div class="col-sm-3"><label>NOMBRE</label></div>
                          <div class="col-sm-6">
                              <input type=text id="nom_archi" name=nom_archi  size=11 maxlength="25" class='form-control'>
                          </div>
        							    <div class=" col-sm-3">
                              <input type='hidden' value='0' id='nom_archO' name='nom_archO'>
                            <button type="button" class="btn btn-primary der"  onclick="renomArch('actu','<?php echo $lonRadicado; ?>');" >MODIFICAR</button>
                          </div>
                      </div>
                    </div>
                  <div id="resultado" class="alert alert-success col-sm-12 col-lg-12 col-md-12" style='display:none'>
                    <div id='actu'>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </div>

        <!-- config hints for javascript -->
        <input type="hidden" name="allowZipDownload" id="allowZipDownload" value="1" original-title="">

<input id="index-holder" type="hidden" size="100"/>

<script>

$("input[id^='tpDesc_']").focusin(function(){
    var indexx = $(this).attr("id");
     $("#index-holder").val(indexx);
    }
  );

var options = {
  url: "<?=$ruta_raiz?>/include/tx/json/getTiposDocumentales.php",
  getValue: "tpDescrip",
  list: {
    match: {
      enabled: true,
    },
     onSelectItemEvent: function(item) {
      var idElement=$("#index-holder").val();
      var idElementCodigo = idElement.replace("Desc","Codigo");

      var value = $("#"+idElement).getSelectedItemData().tpCodigo;
      $("#"+idElementCodigo).val(value).trigger("change");
    },

  },


  ajaxSettings: {
   dataType: "json",
   method: "POST",
   data: {
     dataType: "json",
     tpSearch: function(valor){
         var idElement=$("#index-holder").val();
         return $("#"+idElement).val();
       },
    }
  }


};

$("input[id^='tpDesc_']").easyAutocomplete(options);

function getBarrasImg(usuario, tipoDoc){
  var resultado = "<span class='glyphicon glyphicon-remove'></span>";
  $(".documento").each(function(indice,elemento){
    //$("#img_"+elemento.id).html("Procesando . . . ");
    $("#img_"+elemento.id).html("<div  class='alert alert-primary' ><center><img  alt='Procesando' src='../../imagenes/loading.gif'>Procesando...</center></div>");
    $.ajax({
    method: "POST",
    url: "getBarras.php",
    async: false,
    data: { archivo: elemento.getAttribute( "nombrearchivo" ), objId: elemento.id, usuarioLogin: usuario, tipoDoc: tipoDoc }
  }).done(function( msg ) {

    console.log(elemento);
    //$(elemento).text(msg);
    var obj = msg;
    if(obj["success"]=='OK')
       {
         nombreNuevoArchivo = obj["nuevo_archivo"];
         resultado = "<span class='glyphicon glyphicon-ok'></span>";
         console.log(nombreNuevoArchivo );
         console.log('nombreDocumento_'+elemento.id);
         $("#"+obj["objId"]).text(nombreNuevoArchivo);
       } else {
      resultado = "<span class='glyphicon glyphicon-remove'></span>";
    }

    $("#img_"+obj["objId"]).html(resultado);
  })
});
window.location.reload();
}

</script>
<br>
</body>
</html>
