<?php
session_start();
/**
  * Se añadio compatibilidad con variables globales en Off
<<<<<<< HEAD
  * @autor Jairo Losada 2019-05
=======
  * @autor Diego Osoario / Jairo Losada 2019-03
  * @autor Correlibre / Cogeinsas / Infometrika
  *
>>>>>>> 9dae1d5464e9bab097f375839a327f43aaadbbe2
  * @licencia GNU/GPL V 3
  */
$krd = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc = $_SESSION["usua_doc"];
$codusuario = $_SESSION["codusuario"];
$tip3Nombre=$_SESSION["tip3Nombre"];
$tip3desc = $_SESSION["tip3desc"];
$tip3img =$_SESSION["tip3img"];
foreach ($_POST as $key => $valor)   ${$key} = $valor; 
$ruta_raiz = "..";
include_once $ruta_raiz."/include/tx/sanitize.php";

if(!isset($_SESSION['dependencia']))	include "$ruta_raiz/rec_session.php";
require_once("$ruta_raiz/include/db/ConnectionHandler.php");
define('ADODB_ASSOC_CASE', 1);
$db = new ConnectionHandler($ruta_raiz);
error_reporting(7);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
$verrad = "";
$allowedTypes='';
$rsTypes=$db->conn->query("Select anex_tipo_ext from anexos_tipo where entidad=true");
while(!$rsTypes->EOF){
	$allowedTypes.= '.'.$rsTypes->fields['ANEX_TIPO_EXT'].",";
	$rsTypes->MoveNext();
}
$allowedTypes=substr($allowedTypes,0,-1);

function return_bytes($val)
{	$val = trim($val);
	$ultimo = strtolower($val{strlen($val)-1});
	switch($ultimo)
	{	// El modificador 'G' se encuentra disponible desde PHP 5.1.0
		case 'g':	$val *= 1024;
		case 'm':	$val *= 1024;
		case 'k':	$val *= 1024;
	}
	return $val;
}
?>
<HTML>
<head>
<link rel="stylesheet" href="<?=$ruta_raiz?>/estilos/cogeinsas.css">
<?php include_once "$ruta_raiz/js/funtionImage.php"; ?>
<link rel="stylesheet" type="text/css" media="screen" href="<?=$ruta_raiz?>/estilos/bootstrap.min.css">
<link rel="stylesheet" type="text/css" media="screen" href="<?=$ruta_raiz?>/radiMail/css/smartadmin-production-plugins.min.css">      
<link rel="stylesheet" type="text/css" media="screen" href="<?=$ruta_raiz?>/radiMail/css/smartadmin-skins.min.css">                   
<link rel="stylesheet" type="text/css" media="screen" href="<?=$ruta_raiz?>/radiMail/css/smartadmin-rtl.min.css">                     
<script src="<?=$ruta_raiz?>/js/plugin/dropzone/dropzone.min.js"></script>  
<script>
Dropzone.options.mydropzone = {
    maxFilesize: <?=substr(ini_get('upload_max_filesize'),0,-1)?>, // MB
    acceptedFiles: '<?=$allowedTypes?>'
};
</script>

<?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>  
</head>
<BODY>
<?php 
$varBuscada = "RADI_NUME_RADI";
  include "$ruta_raiz/envios/paBuscar.php"; 
if($Buscar AND $busq_radicados_tmp){                                             
    include "$ruta_raiz/include/query/uploadFile/queryUploadFileRad.php";                     
	//$db->conn->debug=true;
    $rs=$db->conn->Execute($query);  
    if ($rs->EOF)  {                                                                  
        echo "<hr><center><b><span class='alarmas'>No se encuentra ningun radicado con el criterio de busqueda</span></center></b></hr>";  
	 }else{
	   while(!$rs->EOF){
	      $numRad[] = $rs->fields["IDT_NUMERO_RADICADO"];
	      $rs->MoveNext();
	   }
	   
	 //$valRadio=$busqRadicados.$valRadio2;
     $valRadio=implode(",",$numRad);
	}  

}
	if($valRadio){
	$valRadioArr = explode(",", $valRadio);
	?>	<!-- Widget ID (each widget will need unique ID)-->                              
    <div class="jarviswidget jarviswidget-color-blueLight" id="wid-id-0" data-widget-editbutton="false">
        <!-- widget options:
        usage: <div class="jarviswidget" id="wid-id-0" data-widget-editbutton="false">
        data-widget-colorbutton="false"
        data-widget-editbutton="false"
        data-widget-togglebutton="false"
        data-widget-deletebutton="false"
        data-widget-fullscreenbutton="false"
        data-widget-custombutton="false"
        data-widget-collapsed="true"
        data-widget-sortable="false"
        -->
        <header>
            <span class="widget-icon"> <i class="fa fa-cloud"></i> </span>
            <h2>Radicados Encontrados Correctamente <b><?=$valRadio?></b> </h2>
        </header>
        <!-- widget div-->
        <div>
        <!-- widget edit box -->
        <div class="jarviswidget-editbox">
            <!-- This area used as dropdown edit box -->
        </div>
        <!-- end widget edit box --><!-- widget content -->
        <div class="widget-body">
            <form action="uploadAnex.php?<?=$encabezado?>" class="dropzone" id="mydropzone" enctype="multipart/form-data">
                <textarea name="observa" id="observa" cols=70 rows=3 class="tex_area" maxlength='100' style="position:absolute; bottom:5px; right:10px;"> Anexo: </textarea>
                <input type=checkbox name=chkNivel checked class=ebutton style="display:none">
                <input type='hidden' name=depsel8 value='<?=$depsel8?>'>
                <input type='hidden' name=codTx value='<?=$codTx?>'>
                <input type='hidden' name=EnviaraV value='<?=$EnviaraV?>'>
                <input type='hidden' name=fechaAgenda value='<?=$fechaAgenda?>'>
                <input type=hidden name=enviar value=enviarsi>
                <input type=hidden name=enviara value='9'>
                <input type=hidden name="Realizar"  value="Realizar">
                <input type=hidden name=carpeta value=12>                                                           
                <input type=hidden name=carpper value=10001>                                   
                <input type="hidden" name="MAX_FILE_SIZE" value="<?php echo return_bytes(ini_get('upload_max_filesize')); ?>"><br>                                                                                                  
                <input type="hidden" name="replace" value="y">                                                          
                <input type="hidden" name="valRadio" value="<?=$valRadio?>">
                <input name="check" type="hidden" value="y" checked>
                <input type='hidden' name=depsel value='<?=$depsel?>'>
            </form>                                                                                             
        </div>                                                                                                          
        <!-- end widget content -->
        </div>                                                                                                
        <!-- end widget div -->
    </div>                                                                                                                    
    <!-- end widget -->            							
<?	}
?>
</BODY>
</HTML>
