<?php
session_start();

$ruta_raiz = "..";
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$krd            = $_SESSION["krd"];
$dependencia    = $_SESSION["dependencia"];
$usua_doc       = $_SESSION["usua_doc"];
$codusuario     = $_SESSION["codusuario"];	
// if (!$dependencia)   include "$ruta_raiz/rec_session.php";

?>
<html>
<head>
<title>Editar Firmantes</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="<?=$ruta_raiz?>/estilos/orfeo.css">
<?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
</head>
<body bgcolor="#FFFFFF" topmargin="0" onLoad="window_onload();">
<div id="spiffycalendar" class="text"></div>
<link rel="stylesheet" type="text/css" href="js/spiffyCal/spiffyCal_v2_1.css">
<?php
		if($ayuda) {
					?>
					<script>
					window.open('ayuda.php','nuevaVentana','top=360, width=560, height=440, left=240, scrollbars=yes')
					</script> <?php
			
		}  
 include_once "$ruta_raiz/include/db/ConnectionHandler.php";
error_reporting(7);
 $db = new ConnectionHandler("$ruta_raiz");	 
// $db->conn->debug = true;
 $accion_sal = "Firmar Documentos";
 $nomcarpeta = "Documentos pendientes de firma digital";
 $pagina_sig = "firmarDocumentos2.php";
 $pagina_sig2 = "contarfirmas.php";
 $dt_Antier= date('Ymd', strtotime('-4 day')) ;
  if ($orden_cambio==1)  {
 	if (!$orderTipo)  {
	   $orderTipo=" DESC";
	}else  {
	   $orderTipo="";
	}
 }
 
 	if (!$orderNo)  {
	   		$orderNo=2;
			$orderTipo=" desc ";
	}

	if($busqRadicados) 	{
		$busqRadicados = trim($busqRadicados);
		$textElements = explode(",", $busqRadicados);
		$newText = "";
		$dep_sel = $dependencia;
		foreach ($textElements as $item)
		{
			 $item = trim ( $item );
			 if ( strlen ( $item ) != 0)  {
				$busqRadicadosTmp .= " cast(fr.radi_nume_radi as char(15)) like '%$item%' or";
			 }
		}
		if(substr($busqRadicadosTmp,-2)=="or") {
		 $busqRadicadosTmp = substr($busqRadicadosTmp,0,strlen($busqRadicadosTmp)-2);
		}
		if(trim($busqRadicadosTmp))  {
		 $whereFiltro .= "and ( $busqRadicadosTmp ) ";
		}
	}

 $encabezado = "".session_name()."=".session_id()."&ruta_raiz=$ruta_raiz&filtroSelect=$filtroSelect&tpAnulacion=$tpAnulacion$busqRadicados=&busqRadicados&orderTipo=$orderTipo&radicado=$radicado&orderNo=";
 $linkPagina = "$PHP_SELF?$encabezado&orderTipo=$orderTipo&orderNo=$orderNo";
 $carpeta = "nada";
 include "../envios/paEncabeza.php";
 $pagina_actual = $PHP_SELF;
?>
         <td width="63" valign="bottom">
        	<a href="cuerpoPendientesFirma.php?<?=$phpsession ?>&ayuda=1">
        	<img src="<?=$ruta_raiz?>/imagenes/internas/ayuda.jpg" name="Image1" width="63" height="30" border="0"  align="right" ></a>		
		</td>
<?php			
  include "../envios/paBuscar.php";   
  
  include "paOpciones.php"; 
    
	/*  GENERACION LISTADO DE RADICADOS
	 *  Aqui utilizamos la clase adodb para generar el listado de los radicados
	 *  Esta clase cuenta con una adaptacion a las clases utiilzadas de orfeo.
	 *  el archivo original es adodb-pager.inc.php la modificada es adodb-paginacion.inc.php
	 */
error_reporting(7);

?>
  <form name=formEnviar action='../firma/<?=$pagina_sig?>?<?=$encabezado?>' method=post>
     	<input type=hidden value=<?=$pagina_sig?> name=pagina_sig id=pagina_sig>
  <td>Clave de Firma : <input type=text name=clavefm maxlength=15></td>
 <?php
 //include "claveFirma.php"; 
//$db->conn->debug = true;
	include "$ruta_raiz/include/query/firma/queryCuerpoPendientesFirma.php";
	$rs=$db->conn->Execute($query);  
	
	if (!$rs->EOF)  {
		if (!$ayuda) {
			while(!$rs->EOF) { 
				$record_id = $rs->fields['CHK_SOL_FIRMA'];
				if (strlen(trim ($radicados)) > 0) {
					$radicados = $radicados . ",";
				}
				$radicados = $radicados .  $record_id;
				$rs->MoveNext();	
			}
			$codigo = 3;
			//include("InventariarFirmas2.php");
		}
		$pager = new ADODB_Pager($db,$query,'adodb', true,$orderNo,$orderTipo);
		$pager->toRefLinks = $linkPagina;
		$pager->toRefVars = $encabezado;
		$pager->checkTitulo = true; 
		if($_GET["adodb_next_page"]) $pager->curr_page = $_GET["adodb_next_page"];
		$pager->Render($rows_per_page=20,$linkPagina,$checkbox=chkEnviar);		
	} 
	else{
		echo "<hr><center><b>NO se encontro nada con el criterio de busqueda</center></b></hr>";	
	}
	
 ?>
  </form>

</body>

</html>

