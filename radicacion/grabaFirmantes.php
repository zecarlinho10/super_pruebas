<?php
/*************************************************************************************/
/* Sistema de Gestion Documental		    */
/*	    */
/* Nombre pagina: grabaFirmantes.php                                                 */
/*   */
/*  Nombre Desarrollador   Correo     Fecha   Modificacion                           */
/*	Lucia Ojeda	Acosta					  22 Mayo 2019									 */
/*************************************************************************************/

session_start(); 
$ruta_raiz = "..";
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

include "../config.php"; 
require_once("$ruta_raiz/include/db/ConnectionHandler.php");  
$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);	 
//Se comentan lineas de iniciar el envio de correo para el IGAC
/*
	require_once("../PHPMailer_v5.1/class.phpmailer.php");
	$admPHPMailer = $correoAlerta;
	$userPHPMailer = $correoAlerta;
	$passwdPHPMailer = $claveCorreoAlerta;
	$hostPHPMailer = "outlook.office365.com";      // Para fuera Gmail es "ssl://smtp.gmail.com"
	$portPHPMailer = "587";                         // Para Gmail el Puerto es "465"
	$debugPHPMailer = "1";  // Si esta en 2 mostrara una depuracion al enviar correo.  En 1 los evita.
*/

//$db->conn->debug=true;
$nombusuario = $_SESSION['usua_nomb'];
$usua_nomb = $_SESSION['usua_nomb'];
$depe_nomb = $_SESSION['depe_nomb'];
$dependencia   = $_SESSION["dependencia"];
$perm_firmardocs = $_SESSION["PERM_FIRMARDOCS"];

switch ($tpradic) {
    case 0:
	 	echo "No selecciono el tipo de radicacion, cierre esta ventana y seleccione el tipo de radicacion en la ventana anterior";
		return;
        break;
    case 1:
        echo "Tipo de radicacion: Salida";
        break;
    case 3:
        echo "Tipo de radicacion: Memorando";
        break;
    case 5:
        echo "Tipo de radicacion: Resolucion";
        break;
}

?>
<html>
<head>
	<title>Grabar Firmantes</title>
	  <?php include_once "../htmlheader.inc.php"; ?>
  <meta http-equiv="Cache-Control" content="cache">
  <meta http-equiv="Pragma" content="public">
<?php
//variable con elementos de sesi�n
$encabezado = session_name()."=".session_id()."&krd=$krd" ;
?>
<script>
function f_close(){
	window.opener.document.formulario.submit();
	window.close();
}

function solicitarFirma () {
	marcados = 0;
	radicados = "";
	for(i=0;i<document.formFirmantes.elements.length;i++){
		if(document.formFirmantes.elements[i].checked==1)	{
			marcados++;
			if (radicados.length > 0)
				radicados = radicados + ",";
			radicados = radicados +  (document.formFirmantes.elements[i].value) ;
		}
	}
	if(marcados>=1)	{
		document.formFirmantes.radicados.value = radicados; 
		document.formFirmantes.submit();
	}else{
		alert("Debe seleccionar al menos un firmante");
	}	
	window.opener.document.formulario.submit();
	//opener.window.close();  //funciona perfecta esta linea
}
</script>
<?php  
   error_reporting(7);  
  ?> 
<link rel="stylesheet" href="../estilos/orfeo.css">
<style type="text/css">
<!--
.textoOpcion {  font-family: Arial, Helvetica, sans-serif; font-size: 8pt; color: #000000; text-decoration: underline}
-->
</style>
</head>

<body  topmargin="0" >

<?php
	if($codigo and $radicados) {  
		$isql = "SELECT BORR_ASUN_BORR FROM SGD_BORR_BORRADOR WHERE BORR_NUME_BORR = $codigo";
		$rs=$db->query($isql);
		$asunto = trim($rs->fields["BORR_ASUN_BORR"]);
		$codigo = (string) $codigo;
		$cedulas = explode(",", $radicados); 
		$numCed = count($cedulas,0);  
		for ($i = 0; $i < $numCed; $i++) {
			$numCedula = $cedulas[$i];  
			$cedulaf = explode("-", $numCedula); 
			$isql = "SELECT * FROM SGD_FIRM_FIRMANTES WHERE ANEX_CODIGO = '$codigo' AND USUA_DOC = '$cedulaf[0]'";
			$rs=$db->query($isql);
			if(!$rs->EOF) {
				$isql = "UPDATE SGD_FIRM_FIRMANTES SET TIPO_SOLICITUD = $cedulaf[1] 
					WHERE ANEX_CODIGO = '$codigo' AND USUA_DOC = '$cedulaf[0]'";
				$db->query($isql);
				// Se comenta envío de correo para IGAC
				//include "./correoSolRev.php";
			}else {
				$isql = "INSERT INTO SGD_FIRM_FIRMANTES (ANEX_CODIGO, USUA_DOC,TIPO_SOLICITUD) VALUES($codigo,$cedulaf[0],$cedulaf[1])";
				$db->query($isql);
				// Se comenta envío de correo para IGAC
				//include "./correoSolRev.php";
			}
		}
		?>
		<script>
		//opener.window.actualizar();
		//window.opener.document.formulario.submit();
		window.close();
		</script>
	<?php
	return;
}

    $encabezado = session_name()."=".session_id()."&dep_sel=$dep_sel&krd=$krd&usua_perm_impresion=$usua_perm_impresion&ascdesc=$ascdesc&orno=";
 	$check=1;
/*	$permFirmar = 99; 
	if ($tpradic == 1) $permFirmar = "perm_firmardocs in(1,2)";
	if ($tpradic == 3) $permFirmar = "perm_firmardocs in(1,3)"; */
	if($listaDocs) $wCondicion = " and u.usua_doc in($listaDocs) ";
	else $wCondicion = "";
    $isql = "SELECT usua_doc, usua_nomb, usua_codi, depe_nomb, perm_firmardocs
			 FROM USUARIO u, dependencia d
			 where  usua_esta = '1'
			 	and u.depe_codi = d.depe_codi " . $wCondicion .
			 " order by 2";
    $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
			    
	$rs=$db->query($isql); 
	      		
  	?>
	 <form name='formFirmantes'  method=post action='grabaFirmantes.php?&krd=<?=$krd?>&codigo=<?=$codigo?>&radicados=<?=$radicados?>&asunto=<?=$asunto?>'>
        <input type=hidden value=$radicados name=radicados >		
		<TABLE width="53%" align="center" cellspacing="0" cellpadding="0">
		
	   	<tr>
				<td  align="right">
				  <input type="button"  class="botones_mediano" align="right" name="grabarFirmante" value="Grabar Firmantes"   onclick="solicitarFirma();f_close();" ></td>
		 </tr>
		</table>
<!--		<TABLE width="98%" align="center" cellspacing="0" cellpadding="0">  -->

    <table border=0 width=100% class="table table-bordered table-hover dataTable no-footer smart-form">
           <tr> 
            <td class="grisCCCCCC"> 
    <!--          <table width="98%"  border="0"  cellpadding="0" cellspacing="5" class="borde_tab"'>  -->
			  
		<table border=0 width=100% class="table table-bordered table-hover dataTable no-footer smart-form">
			  
                <tr class='titulos3' > 
                  <td width='30%' align="center">
                  	    Nombre Firmante 
   	             </td>
                  <td  width='10%' align="center">
                  		Tipo Usuario 
                  </td>
                  <td  width='25%' align="center">
                  		Dependencia 
                  </td>	
                  <td  width='12%' align="center"> Seleccion</td>
                </tr>
                <?php
		 
		$i = 1;
		while($rs&&!$rs->EOF)  { 
			$swEsperaFirma =  false;
			$nombref = $rs->fields['USUA_NOMB']; 
			$depnomb = $rs->fields['DEPE_NOMB'];
			$permFirmarDocs = $rs->fields['PERM_FIRMARDOCS'];
			if ($rs->fields['USUA_CODI'] == 1) $tipous = "Jefe"; else $tipous = "Normal";
			$usuadoc = $rs->fields['USUA_DOC']; 
            if($data =="") $data = "NULL";
			error_reporting(7);
			if($i==1){
			    $formato ="listado2";
				$i=2;
			}else{
			    $formato ="listado1";
   				$i=1;
			}
			?>
			<tr class='<?=$formato?>'> 
			  <td class='<?=$leido ?>' width="30%"> <?=$nombref ?> </td>
			  <td class='<?=$leido ?>' width="13%"> <span class='$leido'> <?=$tipous ?></span> </td>
			  <td class='<?=$leido ?>' width="25%"> <span class='$leido'> <?=$depnomb ?></span> </td>
			  <input type=hidden name=tpradic value=<?=$tpradic ?>>
			  <td align='center' class='<?=$leido ?>' width="30%"> 
			<?php
			/* Permiso para firmar radicados $permFirmarDocs
				0=sin permiso  1= firmar salidas y memos  2 = firmar solo salidas  
				3 = firmar solo memos  4 = firmar salidas memos y resoluciones  
				5 = firmar solo resoluciones
			*/
			$limite = 0;
			$permFirmante[1] = "VoBo";
			$permFirmante[2] = "Firma";
			$permFirmante[3] = "Ambos";			
			switch($permFirmarDocs) {
			case 0: $limite = 1; break;	
			case 1: 			 // puede firmar salidas y memos
				switch ($tpradic) {
					case 1: $limite = 3; break;
					case 3: $limite = 3; break;
					default: $limite = 1; break;
				} 
				break;
			case 2:              // puede firmar solo salidas
				switch ($tpradic) {
					case 1: $limite = 3; break;
					default: $limite = 1; break;
				}
				break;
			case 3:             // puede firmar solo memos
				switch ($tpradic) {
					case 3:	$limite = 3; break;
					default: $limite = 1; break;
				}
				break;
			case 4:				// puede firmar salidas memos y resoluciones
				switch ($tpradic) {
					case 1: $limite = 3; break;
					case 3:	$limite = 3; break;
					case 5:	$limite = 3; break;
					case 6:	$limite = 3; break;
					
				}
				break;
			case 5:				// puede firmar resoluciones
				switch ($tpradic) {
					case 5:	$limite = 3; break;
					default: $limite = 1; break;
				}
				break;
			}
			$contador = 1;
			while($contador <= $limite) {
				$valtipof = $usuadoc . '-' . $contador ;
				echo "<input name='tipof[<?=$usuadoc?>]' type='radio' value=$valtipof ";
				if ($tipof[$usuadoc] == $contador) echo "checked"; else echo "";
				echo " >".$permFirmante[$contador];
				$contador = $contador + 1;
			}
	  ?>
	   
		  </td>
			 </tr>
             <?php
			$rs->MoveNext();	
	}
	 ?>
              </table>
            </TD>
          </tr>
       </TABLE>
	 </form>

</td></tr></table>
	  
  
<br>
</body>
</html>
