<?php
session_start();

$krdOld = $krd;
if(!$krd) $krd = $krdOld;
if (!$ruta_raiz)	$ruta_raiz= ".";

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;


$krd = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$depe_codi_territorial = $_SESSION['depe_codi_territorial'];
$usua_doc = $_SESSION["usua_doc"];
$codusuario = $_SESSION["codusuario"];
$tpNumRad = $_SESSION["tpNumRad"];
$tpPerRad = $_SESSION["tpPerRad"];
$tpDescRad = $_SESSION["tpDescRad"];
$tpDepeRad = $_SESSION["tpDepeRad"];
$entidad          = $_SESSION["entidad"];
$perm_firma_digital  = $_SESSION["PERM_FIRMA_DIGITAL"];



$cc = $_GET["cc"];
$pin = $_GET["pin"];
$addFirma=0;

if (!isset($_SESSION['dependencia']))	include "./rec_session.php";
include_once "$ruta_raiz/class_control/AplIntegrada.php";
if (!$usua)	$usua=$krd;
include_once "$ruta_raiz/include/db/ConnectionHandler.php";
if (!$ent)	$ent= substr(trim($numrad),strlen($numrad)-1,1);
$nombreTp3 = $tip3Nombre[3][$ent];
if (!$db)	$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_NUM);
$dbAux = new ConnectionHandler($ruta_raiz);
$dbAux->conn->SetFetchMode(ADODB_FETCH_NUM);
$dbAux->conn->SetFetchMode(ADODB_FETCH_ASSOC);
$db->conn->SetFetchMode(ADODB_FETCH_NUM);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
$objApl = new AplIntegrada($dbAux);
$conexion = & $db;
$rowar=array();
$mensaje="";
$tipoDocumento = explode("-", $tipoLista);
$tipoDocumentoSeleccionado = $tipoDocumento[1];
$isql = "select USUA_LOGIN,USUA_PASW,CODI_NIVEL from usuario where (usua_login ='$usua') ";
$rs=$db->query($isql);



//$db->conn->debug = true;
include "radicacion/crea_combos_universales.php";


?>
<html>
<head>
<title>Destinatarios</title>
<?php include_once "htmlheader.inc.php"; ?>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!--
<link rel="stylesheet" type="text/css" media="screen" href="estilos/font-awesome.min.css">
<link rel="stylesheet" type="text/css" media="screen" href="estilos/bootstrap.min.css">
<link rel="stylesheet" type="text/css" media="screen" href="estilos/smartadmin-production.css">
<link rel="stylesheet" type="text/css" media="screen" href="estilos/smartadmin-skins.css">
<link rel="stylesheet" type="text/css" media="screen" href="estilos/siim_temp.css">
<link rel="stylesheet" type="text/css" media="screen" href="estilos/lockscreen.css">
<link rel="stylesheet" type="text/css" media="screen" href="estilos/theme.default_tablesort.css">
<link rel="stylesheet" type="text/css" href="estilos/sweetalert2.min.css">-->

<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">




<style>
.md-green { color:#2FCA10;}
.md-blue { 	color:#0023ff;
			font-size: '32px';
			}
.md-black { color:#000000;}
</style>


<SCRIPT Language="JavaScript" SRC="js/crea_combos_2.js"></SCRIPT>
<script>

  
  
  function marcaRevEnOrden(){

		  document.formulario.submit();

  }

function f_close(){
	window.opener.document.form2.submit();
	window.close();
}

function actualizar(){
    document.formulario.submit();
}

</script>

<script language="javascript">
<?php
// Convertimos los vectores de los paises, dptos y municipios creados en crea_combos_universales.php a vectores en JavaScript.
$swIntegraAps = $objApl->comboRadiAplintegra($usua_doc);
$objApl->comboRadiAplisel();
?>

function regresar(){
	f_close();
}

</script>
</head>
<body bgcolor="#FFFFFF" topmargin="0">
<script>
function Start(URL, WIDTH, HEIGHT)
		{
		 windowprops = "top=0,left=0,location=no,status=no, menubar=no,scrollbars=yes, resizable=yes,width="+WIDTH+",height="+HEIGHT;
		 preview = window.open(URL , "preview", windowprops);
		}

function continuar_grabar()
		{
			document.formulario.pagSigte.value = "nuevo_archivo_borra.php";
			document.formulario.action=document.formulario.action+"&cc=GrabarDestinatario";
			document.formulario.submit();
		}
</script>

<?php
$i_copias = 0;
if ($codigo) {
	$isql = "select CODI_NIVEL
			,ANEX_SOLO_LECT
			,ANEX_CREADOR
			,ANEX_DESC
			,ANEX_TIPO_EXT
			,ANEX_NUMERO
			,ANEX_NOMB_ARCHIVO nombre
			,ANEX_SALIDA,ANEX_ESTADO,SGD_DIR_TIPO,RADI_NUME_SALIDA,SGD_DIR_DIRECCION from anexos, anexos_tipo,radicado ".
			"where anex_codigo='$codigo' and anex_radi_nume=radi_nume_radi and anex_tipo=anex_tipo_codi";
	$rs=$db->query($isql);
	if (!$rs->EOF){
		$docunivel=($rs->fields["CODI_NIVEL"]);
		$sololect=($rs->fields["ANEX_SOLO_LECT"]=="S");
		$remitente=$rs->fields["SGD_DIR_TIPO"];
		$extension=$rs->fields["ANEX_TIPO_EXT"];
		$radicado_salida=$rs->fields["ANEX_SALIDA"];
		$anex_estado=$rs->fields["ANEX_ESTADO"];
		$descr=$rs->fields["ANEX_DESC"];
		$radsalida = $rs->fields["RADI_NUME_SALIDA"];
		$direccionAlterna = $rs->fields["SGD_DIR_DIRECCION"];
		}
	}


	?>
<script>

function valToken(paFirDig,usRadFirma,cc,pin,addfirma){

  $.ajax({
        method: "POST",
        url: "radicar/obtenerToken.php",
        data: { 
              usuario: cc, 
              pass: pin
            },
      })
      .done(function(data) {
        res = JSON.parse(data);
        resp = res['httpStatus'];

        if (resp==201) {

          valTpRadi(paFirDig,usRadFirma,cc,pin,addfirma)
          
        }else{
	
          window.alert("Error validando credenciales de firma digital");
          // alert("Texto a mostrar");
        }

      });


}


function valTpRadi(paFirDig,usRadFirma,cc,pin,addfirma)
{
    let tpradic = document.getElementById("tpradic").value;
    var resp=null;

    
      if(paFirDig == 1) {

        document.getElementById("btnRadicar").disabled = true;
          if(usRadFirma==1){
            if(<?= $_SESSION["usua_perm_firma"] ?> == 1){
              var r = confirm("Se asignara un numero de radicado a este documento y se validara su firma digital. \n  Desea continuar?");
              if (r === false) return;
            }
          }

          
          document.formulario.pagSigte.value = "./radicar/radicaBorrador.php";
          document.formulario.action="./radicar/radicaBorrador.php?&variables=<?=$variables?>&radicado=<?=$radicado?>" + "&paFirDig=" + paFirDig+ "&addFirma="+0;
          document.formulario.submit();
      }else if (paFirDig == 2) {
        
        // document.getElementById("FirmaDigital").disabled = true;    
        document.getElementById("btnAgregarFirmaDigital").disabled = true;    
        document.formulario.pagSigte.value = "./radicar/radicaBorrador.php";
        document.formulario.action="./radicar/radicaBorrador.php?&variables=<?=$variables?>&radicado=<?=$radicado?>" + "&paFirDig=" + paFirDig+"&cc="+cc+"&pin="+pin+"&addFirma="+addfirma;
        document.formulario.submit();


        //  block of code to be executed if the condition1 is false and condition2 is true
      }else {
          document.getElementById("btnRadicar").disabled = true;
          document.formulario.pagSigte.value = "./radicar/radicaBorrador.php";
          document.formulario.action="./radicar/radicaBorrador.php?&variables=<?=$variables?>&radicado=<?=$radicado?>&paFirDig=1" +"&addFirma="+0;
          document.formulario.submit();
      }

}

async function valFirmarRadicarDigital(borrador,paFirDig,cc,pin,addfirma)
{

    // await valFirmar3(borrador, true);

    $.ajax({
            type: "POST",
            url: "borradores/ajax_firmarBorrador.php",
            data: {borrador: borrador, sinClave:true},
            success: function(data){
                // console.log(data);
                data= JSON.parse(data);

                document.getElementById("btnAgregarFirmaDigital").disabled = true;    
    document.formulario.pagSigte.value = "./radicar/radicaBorrador.php";
    document.formulario.action="./radicar/radicaBorrador.php?&variables=<?=$variables?>&radicado=<?=$radicado?>" + "&paFirDig=" + paFirDig+"&cc="+cc+"&pin="+pin+"&addFirma="+addfirma;
    document.formulario.submit();
                // if (data.mensaje) {
                //   alert(data.mensaje);  
                // }
                
                // location.reload();
            }
        });
    

    console.log("empezando");
    

}


function valFirmar(borrador)
{
				document.getElementById("btnFirmar").disabled = true;
				document.formulario.pagSigte.value = "./borradores/firmarBorrador.php";
				document.formulario.action="./borradores/firmarBorrador.php?&radicadoP=" + borrador;
				document.formulario.submit();
}

function valFirmar2(borrador , sinClave)
{

  var clave = document.getElementById("clavefm").value;

  

  $.ajax({
            type: "POST",
            url: "borradores/ajax_firmarBorrador.php",
            data: {borrador: borrador, clave:clave, sinClave:sinClave},
            success: function(data){
                // console.log(data);
                data= JSON.parse(data);
                if (data.mensaje) {
                  alert(data.mensaje);  
                }
                
                location.reload();
            }
        });
}




async function valFirmar3(borrador , sinClave)
{

  // var clave = document.getElementById("clavefm").value;

  console.log("firmando23");
  return new Promise(resolve => {
    
  
    $.ajax({
            type: "POST",
            url: "borradores/ajax_firmarBorrador.php",
            data: {borrador: borrador, sinClave:sinClave},
            success: function(data){
                // console.log(data);
                data= JSON.parse(data);
                // if (data.mensaje) {
                //   alert(data.mensaje);  
                // }
                
                // location.reload();
            }
        });
    });
}

function vistaPreliminar(paFirDig)
{
   
		if(paFirDig == 1) {
				document.getElementById("btnRadicar").disabled = true;
				document.formulario.pagSigte.value = "./radicar/vistaPreliminarNva.php";
				document.formulario.action="./radicar/vistaPreliminarNva.php?$variables"+"&variables" + "&paFirDig=" + paFirDig;
				document.formulario.submit();
		}else {
				document.getElementById("btnRadicar").disabled = true;
				document.formulario.pagSigte.value = "./radicar/vistaPreliminarNva.php";
				document.formulario.action="./radicar/vistaPreliminarNva.php?$variables"+"&variables";
				document.formulario.submit();
		}
}




//function valTpRadiF()
//{
//	document.formulario.submit();
//}

</script>

<!-- <?php
    // if($_POST['btnAgregarFirmaDigital']){
    //   $username=$_POST['username'];
    //   $password=$_POST['password'];
    //   $pin=$_POST['pin'];
    //   $documento=$_POST['documento'];
    //   $varFirmas = array($username, $password,$pin,$documento);

//}
?> -->

  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td>
        <?php

  if ($numBorrador) {
        if (isset($_REQUEST['revEnOrden']))  {
          $tipo_revisO = 1;
          $isql="update sgd_borr_borrador set borr_tipo_revis = $tipo_revisO where borr_nume_borr = $numBorrador";
          $rs=$db->query($isql);
        }else {
          $tipo_revisO = 0;
          $isql="update sgd_borr_borrador set borr_tipo_revis = $tipo_revisO where borr_nume_borr = $numBorrador";
          $rs=$db->query($isql);
        }
  }
  if (!$numBorrador) $numBorrador = 0;
    $datos_envio= "&otro_us11=$otro_us11&codigo=$codigo&dpto_nombre_us11=$dpto_nombre_us11&direccion_us11=".urlencode($direccion_us11)."&muni_nombre_us11=$muni_nombre_us11&nombret_us11=$nombret_us11";
    $datos_envio.="&otro_us2=$otro_us2&dpto_nombre_us2=$dpto_nombre_us2&muni_nombre_us2=$muni_nombre_us2&direccion_us2=".urlencode($direccion_us2)."&nombret_us2=$nombret_us2";
    $datos_envio.="&dpto_nombre_us3=$dpto_nombre_us3&muni_nombre_us3=$muni_nombre_us3&direccion_us3=".urlencode($direccion_us3)."&nombret_us3=$nombret_us3";
    $variables = "ent=$ent&radi=$radi&krd=$krd&".session_name()."=".trim(session_id())."&usua=$krd&contra=$drde&tipo=$tipo&ent=$ent&codigo=$codigo$datos_envio&numrad=$numrad&lectura=$lectura&creador=$creador&codusuario=$codusuario&arreglo=$arreglo&numBorrador=$numBorrador&tpradic=$tpradic";
    $variables = "&".session_name()."=".trim(session_id())."&usua=$krd&codusuario=$codusuario&arreglo=$arreglo&destModificado=$destModificado&tpradic=$tpradic";
    ?>

  <form method="post" name="formulario" id="formulario" action='<?=$pagSigte?>?<?=$variables?>'>
    <input type="hidden" name="usua" value="<?=$usua?>">
    <input type="hidden" name="contra" value="<?=$contra?>">
    <input type="hidden" name="anex_origen" value="<?=$tipo?>">
    <input type="hidden" name="tipo" value="<?=$tipo?>">
    <input type="hidden" name="pagSigte" value="<?=$pagSigte?>">
    <input type="hidden" name="tipoLista" value="<?=$tipoLista?>">
    <input type="hidden" name="reload" value="<?=rand(1,1000);?>_<?=date("Ymdis")?>">
    <input type="hidden" name="tipoDocumentoSeleccionado"  value="<?php echo $tipoDocumentoSeleccionado ?>">

    <?php
    $documentos = explode(",", $arreglo);
    $numD = count($documentos);
    if($numD>0) {
        $numBorrador = $documentos[0];
        $isql = "select BORR_ASUN_BORR asunto, BORR_DEPE_CREA, BORR_USUA_CREA, BORR_DESC_ANEX, BORR_RADICADO,
              ANEX_RADI_NUME, BORR_TIPO_RAD, BORR_TIPO_REVIS
              from SGD_BORR_BORRADOR
              where BORR_NUME_BORR=$numBorrador ";
        $rs=$db->query($isql);
        if (!$rs->EOF) 	{
            $asunto       = $rs->fields["ASUNTO"];
            $depCrea      = $rs->fields["BORR_DEPE_CREA"];
            $usuCrea      = $rs->fields["BORR_USUA_CREA"];
            $ane          = $rs->fields["BORR_DESC_ANEX"];
            $borrRadicado = $rs->fields["BORR_RADICADO"];
            $radPadre     = $rs->fields["ANEX_RADI_NUME"];
            if ($rs->fields["BORR_TIPO_RAD"] > 0) $tpradic = $rs->fields["BORR_TIPO_RAD"];
            $tipo_revisO = $rs->fields["BORR_TIPO_REVIS"];
            $usuaPermRadicar = "usua_prad_tp$tpradic";
            $usuaPermRadicar = $_SESSION["USUA_PRAD_TPR"][$tpradic];
        }
    }

  ?>
    <div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">
    <header><h2>GRABACION DESTINOS Y FIRMANTES DEL BORRADOR NRO <?=$numBorrador?>
    <?php
    if($radicado){

      // $sql_alfresco = " SELECT r.num_alfresco from radicado r 
      //           where r.radi_nume_radi = $radicado";
      // $rs_alfresco=$db->conn->Execute($sql_alfresco);
      // $radicado_alfresco=$rs_alfresco->fields['NUM_ALFRESCO'];
      echo "<br /> <font color=i'#000000'>Este borrador ya ha sido Radicado con N&uacute;mero : $radicado, No se genera un nuevo radicado.</font>";
    }
    ?>
    </h2></header>
    </div>

    <div style="height: 34px; background-color: rgba(158, 158, 158, 0.3);">
      <div class="jarviswidget jarviswidget-color-blue" id="wid-id-1" data-widget-editbutton="false" style="width: 300px; height: 34px; background-color: rgba(62, 69, 81, 0.7) ;">
      <header><h2>ATRIBUTOS : </h2></header>
      </div>
    </div>


    <table border=0 width=100% class="table table-bordered table-hover dataTable no-footer smart-form">
      <tr>
        <td width=50% >
        <?php
          $us_1 = ""; $us_2 = ""; $us_3 = "";
          $datoss = "";
          if($nombret_us11 and $direccion_us11 and $dpto_nombre_us11 and $muni_nombre_us11)
          { $us_1 = "si"; $usuar=1;
            if($remitente==1)  {  $datoss1=" checked " ;  }
          }  else  {  $datoss1=" disabled " ;}
          $datoss = "";
          if($nombret_us2 and $direccion_us2 and $dpto_nombre_us2 and $muni_nombre_us2  )
          {$us_2 = "si"; $predi=1;
          if($remitente==2)  {  $datoss2=" checked  " ;  }
          }  else  {  $datoss2=" disabled " ;}
          $datoss = "";
          if($nombret_us3 and $direccion_us3 and $dpto_nombre_us3 and $muni_nombre_us3 )
          {  $us_3 = "si"; $empre=1;
            if($remitente==3){$datoss3=" checked  " ;  }
          }  else  {  $datoss3=" disabled " ;}
          if($remitente==7) $datoss4=" checked  " ;  else $datoss4 = "";
          if($us_1 or $us_2 or $us_3)  {
          }  else  {

            // $sql = " SELECT r.num_alfresco from radicado r 
            //           where r.radi_nume_radi = $radPadre";
            // $rs=$db->conn->Execute($sql);
            // $alfresco_padre=$rs->fields['NUM_ALFRESCO'];


            echo "<b>Asunto : </b>$asunto";
            echo "<br><b>Anexos : </b>$ane</br>";
            echo "<br><b>Radicado Padre : </b>$radPadre</br>";
          }
        ?>
        </td>

        <?php

        $isql = "SELECT * FROM SGD_TRAD_TIPORAD WHERE sgd_trad_codigo = $tpradic";
        $rsT=$db->query($isql);
        $tipoRad= $rsT->fields["SGD_TRAD_DESCR"];
        $sinFuente = $rsT->fields["SIN_FUENTE"];

        ?>

      <td ><b>Tipo de Radicacion : </b><?=$tipoRad?> </td>
      </tr>
    </table>

 
    

          <div id="destinos_div" name ="destinos_div">

           <!--DESTINATARIOS MEMORANDOS Y RAD SALIDA -->
           <?php if(  $sinFuente != 1 )  { ?>
                  <div style="height: 34px; background-color: rgba(158, 158, 158, 0.3);">
                      <div class="jarviswidget jarviswidget-color-blue" id="wid-id-1" data-widget-editbutton="false" style="width: 300px; height: 34px; background-color: rgba(62, 69, 81, 0.7) ;">
                          <header><h2>DESTINATARIOS : </h2></header>
                      </div>
                  </div>

                  <?php
                  
                        $queryDest = "SELECT COUNT(RADI_NUME_RADI) AS NRODEST from sgd_dirb_drecciborr where RADI_NUME_RADI = '$numBorrador' ";
                        $rsDest=$db->query($queryDest);
                        $i_destinos = 0;
                        $i_destinos = $rsDest->fields["NRODEST"];
                     ?>
                
                <?php }  ?>
            <!--DESTINATARIOS MEMORANDOS Y RAD SALIDA -->

          <div align="center">
            <table width="100%" align="left" border="0" cellpadding="0" cellspacing="5" class="borde_tab" >

              
        
                  <?php if( $i_destinos==0 && $sinFuente != 1)  {  ?>

                          <div class="alert alert-danger" role="alert" align="left">
                              No puede radicar. No ha grabado destinatario(s)
                          </div>  
                    <?php  }  ?>

                  
                <?php
                    $codigo = $numBorrador;
                    if($codigo)  {
                      $titulo = "Copia Remitente Padre";
                      $ubicImg = $ruta_raiz . "/iconos/reutilizar.jpg";
                      $imgCopiaRemPadre = "<a href='javascript:;' onclick='window.open(\"$ruta_raiz/borradores/datosRadPadre.php?&krd=$krd&radPadre=$radPadre&codigo=$codigo\",\"Copia Remitente\",\"height=30,width=400,scrollbars=no,top=300,left=250,scrollbars=no,resizable=no,status=no,location=no,toolbar=no,menubar=no\");'>
                        <img src='$ubicImg' name='Image2' width='20' height='20' border=0 alt='Copia Remitente Padre' title='$titulo'></a>";
                      // $imgCopiaRsemPadre = "";
                      ?>

                      <tr>
                    
                  <?php  $busq_salida="true"; ?>

                         <!--DESTINATARIOS MEMORANDOS Y RAD SALIDA -->
                          <?php if(     $sinFuente != 1  )  { ?>
                              <td width="1%" >
                              <input type="button" name="Button" value="Buscar Destino(s)" class="btn btn-success" onClick="Start('<?=$ruta_raiz?>/borradores/destinatarios/Destinatarios.php?busq_salida=<?=$busq_salida?>&codigo=<?=$codigo?>&tpradic=<?=$tpradic?>',1300,650);">
                              </td>
                              
                              <td width="10%"  >
                                <?php if($tpradic==1) { ?>
                                  <input type="button" name="Button" value="Nuevo" class="btn btn-primary" onClick="Start('<?=$ruta_raiz?>/radicacion/crear_destino.php?codigo=<?=$codigo?>',1024,400);">
                                <?php }?>
                              </td>
                          <?php }  ?>
                        <!--DESTINATARIOS MEMORANDOS Y RAD SALIDA -->
                        
                        <?php if($radPadre) { ?>
                        <td width="10%" ><?=$imgCopiaRemPadre ?></td>
                        <?php }else { ?>
                        <td width="10%" ></td>
                        <?php  } ?>
                        <!-- <td>
                          <input type='button' name='busqDest' class="btn btn-success" id="btnBusqDest" value='Buscar Destinos'
                          onClick="muestra_oculta('divBusquedaDestinatario')" >
                        </td> -->

                      </tr>
                  </table>

                  <div id='divBusquedaDestinatario' >

                      <?php
                      //echo getcwd();
                      //include 'radicacion/buscar_destinos2.php';
                      // echo "fantasma";
                      ?>
                  </div>

                  <table border=0 width=100% class="table table-bordered table-hover dataTable no-footer smart-form">
                     <?php   if(  $sinFuente != 1 )   { ?>
                          <thead>
                            <tr align="center" >
                                <tH class=titulos2 width="5%">Accion</tH>
                                <tH width="10%" class=titulos2 >Documento</tH>
                                <tH class=titulos2 width="20%" >Nombre</tH>
                                <tH class=titulos2 width="20%">Direccion</tH>
                                <tH class=titulos2 width="10%">Municipio</tH>
                                <tH class=titulos2 width="10%">Email</tH>
                                <?php if($tpradic == 3 || $tpradic == 1 ) { ?>
                                <tH class=titulos2 width="10%">Tipo Destinatario</tH>
                                <?php } ?>
                            </tr>
                          </thead>
                      <?php  } ?>
                    <tbody>
                      <input type="hidden" id="sgd_anex_codigo" value="<?php echo $codigo ?>" />      
                    <tr >
                      <?php
                      if($borrar)  {
                        $isql = "delete from SGD_DIRB_DRECCIBORR
                                where
                              sgd_anex_codigo='$codigo' and sgd_dir_tipo = $borrar ";

                        $rs=$db->query($isql);
                        $isql = "UPDATE SGD_BORR_BORRADOR SET 
                              BORR_NUM_DESTINOS = BORR_NUM_DESTINOS - 1,
                              WHERE BORR_NUME_BORR = $codigo ";
                        $rsB=$db->query($isql);
                        $destModificado = "SI";
                        $isql = "UPDATE SGD_DIRB_DRECCIBORR d
                                set sgd_dir_tipo = sgd_dir_tipo - 1
                              where RADI_NUME_RADI = $codigo  ";
                        $rsB=$db->query($isql);
                        
                      }
                      if($borrarFir)  {
                        $borrarFir = trim($borrarFir);
                        $isql = "delete from SGD_FIRM_FIRMANTES
                                where
                              anex_codigo='$codigo' and usua_doc = '$borrarFir'";
                        $rs=$db->query($isql);
                        $isql = "delete from SGD_FIRRAD_FIRMARADS
                                where
                              BORR_NUME_BORR = $codigo and usua_doc = '$borrarFir'";
                        $rs=$db->query($isql);
                        $destModificado = "SI";
                      }
                      //include_once "$ruta_raiz/include/query/queryNuevo_archivo.php";
                      $query1="select a.SGD_DIR_CODIGO,a.SGD_DIR_DIRECCION,a.SGD_DIR_TELEFONO,a.SGD_DIR_MAIL,b.SGD_CIU_NOMBRE NOMBRE,
                        b.SGD_CIU_APELL1 APELL1,b.SGD_CIU_APELL2 APELL2,b.SGD_CIU_CEDULA,a.SGD_DIR_TIPO,a.SGD_ESP_CODI,a.SGD_OEM_CODIGO,
                        a.SGD_CIU_CODIGO,a.SGD_DOC_FUN,a.SGD_DIR_NOMBRE
                            from SGD_DIRB_DRECCIBORR a
                            LEFT OUTER JOIN  sgd_ciu_ciudadano b ON   a.sgd_ciu_codigo = b.sgd_ciu_codigo
                            where
                            a.sgd_anex_codigo='$codigo'
                        order by sgd_dir_tipo ASC
                        ";
                        $query1="select a.SGD_DIR_CODIGO,a.SGD_DIR_DIRECCION,
                          a.SGD_DIR_TELEFONO,
                          a.SGD_DIR_MAIL,
                          a.SGD_DIR_NOMBRE NOMBRE,
                          a.SGD_DIR_DOC,
                          a.SGD_DIR_TIPO,
                          a.SGD_ESP_CODI,
                          a.SGD_OEM_CODIGO,
                          a.SGD_CIU_CODIGO,
                          a.SGD_DIR_DIRECCION DIRECCION,
                          a.SGD_DOC_FUN,
                          a.SGD_DIR_NOMBRE nombre,
                          a.MUNI_CODI,
                          a.DPTO_CODI,
                          a.sgd_dir_apellido,
                          a.id_pais,
                          a.SGD_TDES_CODIGO
                      FROM SGD_DIRB_DRECCIBORR a
                      WHERE
                              a.radi_nume_radi='$codigo'
                          order by SGD_TDES_CODIGO ASC
                          ";
                          // echo $query1;
                      $isql = $query1;
                      //$db->conn->debug = true;
                      $rs=$db->query($isql);
                      $i_copias = 0;

                      while($rs && !$rs->EOF)  {
                      $muni= $rs->fields['MUNI_CODI'];
                      $dpto=$rs->fields['DPTO_CODI'];
                      $pais=$rs->fields['ID_PAIS'];



                      $isql_nom= "SELECT m.muni_nomb as MUNICIPIO,
                                          d.dpto_nomb AS DPTO,
                                          p.nombre_pais AS PAIS
                                              from municipio m
                                              inner join departamento d
                                              on d.id_pais=m.id_pais and d.dpto_codi=m.dpto_codi
                                              inner join sgd_def_paises p
                                              on d.id_pais=p.id_pais
                                              where d.dpto_codi=$dpto and 
                                              m.muni_codi = $muni and p.id_pais=$pais";

                      $rs_nom=$db->query($isql_nom);


                      
                        $i_copias++;
                        $sgd_ciu_codigo   = ""; $sgd_esp_codi= ""; $sgd_oem_codi= "";
                        $sgd_ciu_codi     = $rs->fields["SGD_CIU_CODIGO"];
                        $sgd_esp_codi     = $rs->fields["SGD_ESP_CODI"];
                        $sgd_oem_codi     = $rs->fields["SGD_OEM_CODIGO"];
                        $sgd_dir_tipo     = $rs->fields["SGD_DIR_TIPO"];
                        $sgd_doc_fun      = $rs->fields["SGD_DOC_FUN"];
                        $sgd_tdes_codigo  = $rs->fields["SGD_TDES_CODIGO"];
                        $tablOrig = "";

                        $rs2=$db->query($isql);
                        $nombre_otros = "";
                        if($rs2 && !$rs2->EOF)
                          $nombre_otros =trim($rs->fields["NOMBRE"])." ".trim($rs->fields["SGD_DIR_APELLIDO"]);

                          ?>
                      <?php if(  $sinFuente != 1 )  { ?>
                          <td align="left"> 
                            <?php $client_id = ($tpradic == 3) ? $sgd_doc_fun : $sgd_ciu_codi  ?>

                              <button type="button" class="btn btn-md btn-danger" onclick="borrarDestinatario(<?=$client_id ?>)"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                          </td>

                    
                          <td align="left" ><?=$rs->fields["SGD_DIR_DOC"];?></td>
                          <td align="left"  colspan="1"><?=$nombre_otros?></td>
                          <td align="left" ><?=$rs->fields["SGD_DIR_DIRECCION"];?></td>
                          <td align="left" ><?=$rs_nom->fields["MUNICIPIO"];?> / <?=$rs_nom->fields["DPTO"];?></td>
                          <td width="68" align="left" ><?=$rs->fields["SGD_DIR_MAIL"];?></td>

                            <?php if($tpradic == 3 || $tpradic == 1) { ?>
                            
                            <td>
                            <select class="form-select" name="tdes_codigo" 
                                        id="tDestinatario_<?php echo $client_id ?>" 
                                        onchange="Destinatario(<?php echo $client_id ?>)">
                                    
                                    <option value="">--Seleccione --</option>
                                    
                                    <option value="1"
                                        <?=$sgd_tdes_codigo == '1' ? ' selected="selected"' : '';?> 
                                    >Destinatario</option>
                                    <option value="2"
                                        <?=$sgd_tdes_codigo == '2' ? ' selected="selected"' : '';?> 
                                    >Copia</option>
                                    
                                </select>
                            
                            </td>
                        <?php } ?>
                    
                      <?php } ?>     <!--Fuentes -->     
                      </tr>
                      <?php
                      $rs->MoveNext();
                    }
                    $queryFir = "SELECT COUNT(usua_doc) AS NROFIRM from sgd_firm_firmantes where anex_codigo = '$codigo' AND tipo_solicitud <> 1";
                    $rsFir=$db->query($queryFir);
                    $i_firmas = 0;
                    $i_firmas = $rsFir->fields["NROFIRM"];
                    ?>
                    </tbody>
                  </table>

                  <?php
                  }
                  $vOrden = "";
                  if($tipo_revisO == 1) {
                    $ubicImg = $ruta_raiz . "/iconos/ordenAsc.jpg";
                    $vOrden = "<a href='javascript:;' onclick='window.open(\"./borradores/ordenRevision.php?codusuario=$codusuario&arreglo=$arreglo\",\"revisiones\",\"height=350,width=650,scrollbars=yes,top=400,left=400\");'>
                      <img src='$ubicImg' name='Image1' width='20' height='20' border=0 align='middle' alt='Orden Revision' title='Orden Revision'></a>";
                  }
                ?>
          </div>
        </div>




    <div style="height: 34px; background-color: rgba(158, 158, 158, 0.3);">
    <div class="jarviswidget jarviswidget-color-blue" id="wid-id-1" data-widget-editbutton="false" style="width: 300px; height: 34px; background-color: rgba(62, 69, 81, 0.7) ;">
    <header><h2>FIRMANTES : </h2></header>
    </div>
    </div>

    <table width="50%"  border="0" cellpadding="0" cellspacing="5" class="borde_tab" >
      <tr>
        <?php
          if ($destModificado=="SI") {

            ?>
            <td width="30%"  align="center" >
            <input type="button" name="bfirm" value="Buscar Firmante(s)" class="btn btn-success" onClick="miventana=window.open('<?=$ruta_raiz?>/radicacion/grabaFirmantes2.php?codigo=<?=$codigo?>&tpradic=<?=$tpradic?>','nv','left=5,width=900,height=550');" >
            </td>
            <td width="20%">
            <?=$vOrden?>
            </td>
            <td align="left"> Revision en orden:
            <input type="checkbox" name="revEnOrden" <?php if ($tipo_revisO == 1) echo 'checked' ?> onclick="marcaRevEnOrden();">
        </td>

        <?php
          } ?>
    </tr>

    <?php
    if( $i_firmas==0)  {
      ?>
      <div class="alert alert-danger" role="alert">
          No puede radicar. No ha grabado firmante(s)
      </div>  <?php
    }  ?>
    </table>

    <table cellspacing="3"  WIDTH=100% class="table table-bordered table-hover dataTable smart-form" >
      <thead>
        <tr>
          <tH width="32%"  >Nombre Firmante</tH>
          <tH  width="14%">Tipo Firmante</tH>
          <tH  width="30%">Dependencia Firmante</tH>
          <tH  width="12%">Solicitado</tH>
          <tH  width="12%">Accion</tH>
        </tr>
      </thead>
  <?php
    $isql = "SELECT COUNT(f.USUA_DOC) AS NUMFIRMANTES
        FROM SGD_FIRM_FIRMANTES F
        WHERE F.anex_codigo = '$codigo'
        ORDER BY 1";
      $rsf =$db->query($isql);
    $numFirmantes = $rsf->fields['NUMFIRMANTES'];
    $isql = "SELECT U.USUA_NOMB, U.USUA_CODI, D.depe_nomb, F.USUA_DOC, F.tipo_solicitud, f.orden_revis
        FROM USUARIO U, SGD_FIRM_FIRMANTES F, dependencia D
        WHERE F.anex_codigo = '$codigo' and U.usua_doc = F.usua_doc and U.DEPE_CODI = D.depe_codi
        ORDER BY orden_revis,1";
        // echo "$isql...";
      $rsf =$db->query($isql);
    if(!$TodoVobo or $TodoVobo=="NO") {
      if($rsf->fields['TIPO_SOLICITUD'] == 2 &&  $rsf->fields["USUA_DOC"] == $_SESSION["usua_doc"] && $numFirmantes == 1) $TodoVobo = "SI";
      else $TodoVobo = "NO";
    }
    $soloFirmas = "SI";
    if($rsf && !$rsf->EOF)
    while($rsf && !$rsf->EOF){
      $nombreF =$rsf->fields["USUA_NOMB"];
      $dependF =$rsf->fields["DEPE_NOMB"];
      $documeF =$rsf->fields["USUA_DOC"];
      
    
      if( trim($documeF) == trim($usua_doc) && ($rsf->fields['TIPO_SOLICITUD'] == '2' OR $rsf->fields['TIPO_SOLICITUD'] == '3'))
        $usRadFirma = 1;
      else
        $usRadFirma = 0;
      
      
      if ($rsf->fields['USUA_CODI'] == 1) $tipous = "Jefe"; else $tipous = "Normal";
      switch($rsf->fields['TIPO_SOLICITUD']) {
        case 1: $tipoSol = "Revisión"; $soloFirmas = "NO";
          break;
        case 2: $tipoSol = "Firma";
          break;
        case 3: $tipoSol = "Revisión y Firma";	$soloFirmas = "NO";
          break;
      }
        ?>
          <tr>
        <TD align="left" >
          <?=$nombreF;?>
        </TD>
        <TD align="left" >
          <?=$tipous;?>
        </TD>
        <TD align="left" >
          <?=$dependF;?>
        </TD>
        <TD align="left" >
          <?=$tipoSol;?>
        </TD>
        <?php
        if ($destModificado=="SI") {  ?>
          <TD >
          <a href='nuevo_archivo_borra.php?<?=$variables?>&borrarFir=<?=$documeF?>&tpradic=<?=$tpradic?>'>Borrar</a></TD>
        <?php
          }  ?>
      </tr>
      <?PHP
      $rsf->MoveNext();
    }

    if($soloFirmas == "SI" and $numFirmantes > 0)   $TodoVobo = "SI";

    ?>

    </table>

      <input type=hidden name=i_copias value='<?=$i_copias?>'id="i_copias" >
      <input type=hidden name=codUsua value='<?=$codusuario?>'id="codUsua" >
      <input type=hidden name=TodoVobo value='<?=$TodoVobo?>'>
      <input type=hidden name=tpradic value='<?=$tpradic?>'id="tpradic" >
      <input type="hidden" name="numBorrador" value="<?=$numBorrador?>">
      <input type="hidden" name="usuCrea" value="<?=$usuCrea?>">
      <input type="hidden" name="depCrea" value="<?=$depCrea?>">
      <input type="hidden" name="asunto" value="<?=$asunto?>">
      <input type="hidden" name="radPadre" value="<?=$radPadre?>">
        <table cellspacing="3"  WIDTH=100% class="table table-bordered table-hover dataTable smart-form" >
      <?php
      /*  verificar si el borrador ya tiene todas las firmas  */

      // Firmas Solicitadas:
      $firmasSol = 0;
      $isql = "SELECT COUNT(SGD_FIRRAD_ID) AS FIRMASSOL
                  FROM SGD_FIRRAD_FIRMARADS F
                  WHERE F.BORR_NUME_BORR = $numBorrador";
      $rsC=$db->query($isql);
      $firmasSol =	$rsC->fields['FIRMASSOL'];


      // Firmas ya registradas:
      $tieneFirmas = 0;
      $isql = "SELECT COUNT(SGD_FIRRAD_ID) AS TIENEFIRMA
                  FROM SGD_FIRRAD_FIRMARADS F
                  WHERE F.BORR_NUME_BORR = $numBorrador AND F.usua_nomb_compl is not null";
      $rsC=$db->query($isql);
      $tieneFirmas =	$rsC->fields['TIENEFIRMA'];
          
      /* verificar si el borrador ya tiene la firma del usuario actual */
      $borradorFirmado = 0;
      $isql = "SELECT COUNT(SGD_FIRRAD_ID) as FIRMAACT
              FROM SGD_FIRRAD_FIRMARADS F
              WHERE F.BORR_NUME_BORR = $numBorrador 
              AND F.usua_nomb_compl is not null 
              and trim(usua_doc) = '$usua_doc'";
      $rsF=$db->query($isql);
      $borradorFirmado =	$rsF->fields['FIRMAACT'];
      // echo " <br>permiso FG: $perm_firma_digital<br>";

      // echo "<br>permiso tp $tpradic<br>";
      // echo " <br>permiso : $usuaPermRadicar<br>";
      if($usuaPermRadicar == 1) {
        if(($TodoVobo == "SI" && !$destModificado=="SI") OR $ordRad=="SI") {
              
          
          $sql = "SELECT
                sum (case when firma_digital=1 then 1 else 0 end) as firma_digital,
                sum (case when firma_digital=0 then 1 else 0 end) as firma_mecanica
                from sgd_firrad_firmarads sff 
                where borr_nume_borr = $numBorrador";

          $rs_firmas_todos= $db->conn->Execute($sql);

          $firmas_mecanicas = $rs_firmas_todos->fields["FIRMA_MECANICA"];

          if ($firmas_mecanicas=='0') {

            $sql = "SELECT * from sgd_firrad_firmarads sff 
            where borr_nume_borr = 	$numBorrador
            and usua_doc = '$usua_doc'";

            $rs=$db->query($sql);
            $firma_digital =	$rs->fields['FIRMA_DIGITAL'];
            $estado_firma_digital =	$rs->fields['ESTADO_FIRMA_DIGITAL'];
            $num_rad = $rs->fields["RADI_NUME_RADI"] ;

            

            if ($firma_digital=='1' and $estado_firma_digital=='0') {
              // Examina si el borrador ya fue radicado
              if (strlen($num_rad)>0) {
                                
                $texto_firma_digital = 'Firmar Digitalmente';
                $addFirma=1;
                
        
              }else{
                $texto_firma_digital = 'Radicar Firma Digital';
                $addFirma=0;
              }


              ?>

                <td >
                  <div class="row">
                    <div class="col-sm-2">
                      <input type=text name='username' title='username' id='username' placeholder="Codigo" size=15 >
                    </div>
                    
                    <div class="col-sm-2">
                      <input type=password name='password' title='password'  id='password'  placeholder="Contraseña" size=15 >
                    </div>


                    <span></span>

                    <?php 
                      //si solo es un firmante digital

                      	
                      $sql_unico = "SELECT count(*) as unico 
                      FROM  sgd_firrad_firmarads sff 
                      where borr_nume_borr = $numBorrador
                      and firma_digital = 1 and estado_firma_digital = 0";

                      $rs_unico=$db->query($sql_unico);
                      $unico = $rs_unico->fields["UNICO"];
                      if ($unico =='1'){
                    
                    ?>
                  
                    <div  class="col-sm-1">

                        <input type="button"  id='btnAgregarFirmaDigital' name="btnAgregarFirmaDigital" 
                        value="Radicar con Firma Digital"
                        class="btn btn-success"
                        onClick="valFirmarRadicarDigital(<?=$numBorrador?>,2,
                        document.getElementById('username').value,
                        document.getElementById('password').value,
                        <?=$addFirma?>
                        );">

                      
                    </div>


                    <?php 
                    
                      }else{

                    ?>


                      <div  class="col-sm-1">

                        <input type="button"  id='btnAgregarFirmaDigital' name="btnAgregarFirmaDigital" 
                        value="<?= $texto_firma_digital ?>"
                        class="btn btn-success"
                        onClick="valTpRadi(2,<?=$usRadFirma?>,
                        document.getElementById('username').value,
                        document.getElementById('password').value,
                        <?=$addFirma?>
                        );">

                      
                    </div>
                    <?php

                      }
                    ?>
                  </div>
                </td>
              <?php
              
            }else{
              // echo " ya fimo,,, ";
            }



          }else{
            // echo "hay un firmante mecanico";

            
            if($borradorFirmado > 0) { 

              // echo "ya firmo mecanicamente";

              //verificar si todos ya firmaron... 

              $sql = "SELECT u.usua_nomb AS user from sgd_firrad_firmarads sff
                    left join usuario u
                    on sff.usua_doc = u.usua_doc 
                    where borr_nume_borr = $numBorrador
                    and sgd_firrad_firma is null";

              $rs_temp= $db->conn->Execute($sql);
                            
              // $users = $rs_temp->fields["USER"];

              $falta_firma= null;
        
              while(!$rs_temp->EOF ) {

                $falta_firma.= $rs_temp->fields["USER"]."<br>";
                

                $rs_temp->MoveNext();
              }

              // var_dump($users);

              if (!$falta_firma ) {
              ?>
                        
                <input type='button' name='Radicar' id="btnRadicar" value='Radicar' onclick='valTpRadi(1,
                <?=$usRadFirma?>);' class="btn btn-success">
                        
              <?php
              }else{

                $vFaltaFirma = "<i class=\"material-icons md-black\" >drive_file_rename_outline</i> <p>$falta_firma</p>";

                echo $vFaltaFirma;
                
              }
                          
            }else{


              $sql = "SELECT * from sgd_firrad_firmarads sff 
              where borr_nume_borr = $numBorrador
              and usua_doc = '$usua_doc'";
              $rs_doc = $db->conn->Execute($sql);

              $firm = $rs_doc->fields["SGD_FIRRAD_ID"];
              
              // verifica si el usuario es firmante
              if ($firm != null) {

              ?>
                <td width="10%" >  
              <?php
                if($tieneFirmas == 0) { 
              ?>
                <input type='button' name='Radicar' id="btnRadicar" value='Radicar para firma manuscrita' onclick='valTpRadi(0);' class="btn btn-success">
              <?php }  ?>
                </td>  
                  <td>

              
              Clave de Firma : 
                  <input type=password name="clavefm" id="clavefm" maxlength=15>
                  <input type='button' name='firmar' id="btnFirmar" value='Firmar mecanicamente' 
                  onclick='valFirmar2(<?=$numBorrador?>, false);' class="btn btn-success"> 
                  <!-- <td>
                  <input type='button' name='firmar' id="btnFirmar" value='Firmar mecanicamente' 
                  onclick='valFirmar2(<?=$numBorrador?>, false);' class="btn btn-success"> 
                  </td> -->

                  </td>
              <?php 	
                }


            }
            
          }
          
                
      ?>


      <?php 	
        }
      } 
      
      ?>
  <?php


      $siVista = true;
      if($siVista) {
            $titulo = "Vista previa en pdf documento combinado";

            // <i class="material-icons md-blue">preview</i>
            // $ubicImg = $ruta_raiz . "/iconos/ojoAzul.jpg";

            

            $imgVistaPre = "<a href='javascript:;' onclick='window.open(\"./radicar/vistaPreliminarNva.php?&krd=$krd&numBorrador=$numBorrador\",\"Vista Previa Pdf\",\"height=200,width=300,scrollbars=yes,top=400,left=400\");'>
            <i class=\"material-icons md-blue\">preview</i>Vista previa</a>";
            ?><td width="15%" >
            <?=$imgVistaPre ?>


            </td>


              </tr>

            <?php
      }

      //var_dump($variables);
  ?>

  </table>

  <?php


  ?>



    </td>
    </tr>




  </form>

  </table>


  <center><span class="etextomenu">
  <table width="95%" border="0" cellspacing="1" cellpadding="0" align="center" class="t_bordeGris">
      <tr align="center">
        <td class="celdaGris" height="25"> <span class="etextomenu">
    <?php
      if($radicado_rem==7 and $i_copias==0)
    {
    echo " $mensaje <br><b><span  class='alarmas' >No puede generar envio, No ha anexado destinatario </span></b>";
    }else
    {
        echo "  $mensaje <input type='button' class='btn btn-primary' value='Cerrar' onclick='f_close();'> ";
    }
    ?>
    </TD>
  </TR>
  </TABLE>
  </span></center>

  <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script type="text/javascript" src="js/bootstrap.js"></script>  -->
  <script type="text/javascript" src="js/plugin/sweetalert/sweetalert2.all.min.js"></script>
  <script type="text/javascript" src="borradores/js/tx_destinatarios.js"></script>
  
   <script>
      function showPasword(){
        var x = document.getElementById("password");
        if(x.type==="password"){
          x.type="text";
        }else{
          x.type="password";
        }
      }


  </script>

</body>
</html>



