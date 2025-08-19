<?php
session_start();
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$ruta_raiz = "..";     
$krdOld = $krd;
error_reporting(0);
$krd = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc = $_SESSION["usua_doc"];
$codusuario = $_SESSION["codusuario"]
//if(!$krd) $krd=$krdOld;
//if(!isset($_SESSION['dependencia']))	include "$ruta_raiz/rec_session.php";

?>
<html>
<head>
<title>Orden de Revisiones</title>
<?php include_once "../htmlheader.inc.php"; ?>
<link rel="stylesheet" href="../estilos/orfeo.css">



<script language="javascript">
function validarEntero(valor){ 
    //intento convertir a entero. 
    //si era un entero no le afecta, si no lo era lo intenta convertir 
    valor = parseInt(valor);

    //Compruebo si es un valor numérico 
    if (isNaN(valor)) { 
       //entonces (no es numero) devuelvo el valor cadena vacia 
       return "";
    }else{ 
       //En caso contrario (Si era un número) devuelvo el valor 
       return valor;
    } 
}

function compruebaValidoEntero(){ 
   	enteroValidado = validarEntero(document.frmOrden.numero.value);
   	if (enteroValidado == ""){ 
      	//si era la cadena vacía es que no era válido. Lo aviso 
      	alert ("Debe escribir un entero!") ;
      	//selecciono el texto 
      	document.frmOrden.numero.select();
      	//coloco otra vez el foco 
      	document.frmOrden.numero.focus();
   	}else 
      	document.frmOrden.numero.value = enteroValidado;
} 
</script> 


<script language="javascript">
  
  function validOrden(cantVobos,campo) {
    usado1 = validarEntero(document.frmOrden.usado.value);
    //document.getElementById('usado').value;
    //alert(usado1);
    
 //   if(document.getElementById('usado').value < cantVobos) { 
    if(usado1 < cantVobos) {
      //alert("usado es menor que cant");
      if(document.getElementById(campo).value > 0) {
        //document.getElementById('usado').value = document.getElementById('usado').value + 1;
        usado1 = usado1 + 1;
        //alert(usado1);
        //alert(document.getElementById('usado').value);
        if(document.getElementById(campo).value == usado1) {
          
        }else {
          alert("Debe colocar el orden " + usado1);
          //document.getElementById('usado').value = document.getElementById('usado').value - 1;
          usado1 = usado1 - 1
          document.getElementById(campo).value = "";
		  document.getElementById(campo).focus();
          //usado1 = validarEntero(document.frmOrden.usado.value);
         // alert(document.getElementById('usado').value);
        // alert(usado1);
          
        }
      }else{
       // document.frmOrden.orden1.value = "";
       // document.frmOrden.orden2.value = "";
       // document.frmOrden.orden3.value = "";
        document.getElementById('usado').value = "";
        usado1=0;
        alert("no es mayor que cero");        
      }
    }else {
       // document.frmOrden.orden1.value = "";
       // document.frmOrden.orden2.value = "";
       // document.frmOrden.orden3.value = "";
        document.frmOrden.usado.value = "";
        usado1=0;
      alert("ya tenia todos los ordenes grabados, debe volver a grabar todos los campos de orden");
     
    }
  document.getElementById('usado').value = usado1;
  }
  
  function borrar(cantVobos) {
	for(i=0;i<cantVobos;i++) {
		  comple = i +1;
		  campo = "orden" + comple; 
		  //document.frmOrden.campo.value = "";
		  document.frmOrden.getElementById(campo).value = "";
	}
  }
  
  function validTodo(cantVobos) { 
	  mal = false;
	  for(i=0;i<cantVobos;i++) {
		  comple = i +1;
		  campo = "orden" + comple; 
		  
		  if(document.getElementById(campo).value == "") {
			//borrar(cantVobos);
			mal = true;
		  }
		  //alert(document.getElementById(campo).value);
	  }
	  if(mal==true) {
		  alert("Debe llenar todos los campos de orden antes de oprimir el boton Grabar Orden.");
			return false;
	  }
	
  }
  
  function cerrar() {
	  window.opener.document.formulario.submit();
		window.close();
  }
</script>
</head>

<body>
<?php
   // include "$ruta_raiz/config.php";
	include_once "$ruta_raiz/include/db/ConnectionHandler.php";
    $db = new ConnectionHandler("$ruta_raiz");
    if (!defined('ADODB_FETCH_ASSOC'))define('ADODB_FETCH_ASSOC',2);
    $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
 // $db->conn->debug = true;
  if($accionOrden){
    if($ordenNum){
      if($accionOrden=="up") $nuevoOrdenNum = $ordenNum - 1; else $nuevoOrdenNum = $ordenNum + 1;  
      $isql = "UPDATE SGD_FIRM_FIRMANTES SET ORDEN_REVIS = $nuevoOrdenNum
							WHERE ANEX_CODIGO = '$arreglo' AND USUA_DOC = '$numDoc' ";
      $db->conn->query($isql);
      $isql = "UPDATE SGD_FIRM_FIRMANTES SET ORDEN_REVIS = $ordenNum
							WHERE ANEX_CODIGO = '$arreglo' AND USUA_DOC <> '$numDoc' and ORDEN_REVIS=$nuevoOrdenNum";
      $db->conn->query($isql);
      
      $isql = "UPDATE SGD_BORR_BORRADOR SET BORR_TIPO_REVIS = 1
							WHERE BORR_NUME_BORR = $arreglo";
      $db->conn->query($isql);
    }
 // $db->conn->debug = false;
  
  }
	if($grabarOrden) { 
		
		$grabarOK = "SI";
		for($x=1;$x<=$num;$x++) {
			$ordenU = "";
			$ordenU = trim($orden[$x]);
			if($ordenU == "") $grabarOK = "NO";
		}
		
		if($grabarOK == "SI") {
			/*validar que no hay repetidos antes de grabar*/
			$faltaorden = false;
			for($ii=1;$ii<=$num;$ii++) {
				$siesta = "NO";
				for($jj=1;$jj<=$num;$jj++) {
					if($orden[$jj] == $ii) $siesta = "SI";
				}
				if($siesta == "NO") $faltaorden = true;
			}
			if($faltaorden == true) {
				?> <script> alert("Falta grabar un orden, revise que no tenga repetidos");
				</script>
				<?php
			}else {
			
				for($x=1;$x<=$num;$x++) {
					$ordenU = "";
					$ordenU = $orden[$x];
					if ($ordenU) {
						$grabarTipo = true;
						$nroDoc  = $numsDocs[$x];
						$isql = "UPDATE SGD_FIRM_FIRMANTES SET ORDEN_REVIS = $ordenU
							WHERE ANEX_CODIGO = '$arreglo' AND USUA_DOC = '$nroDoc' ";
						$db->conn->query($isql);
					}
				}
				if($grabarTipo == true) {
					$isql = "UPDATE SGD_BORR_BORRADOR SET BORR_TIPO_REVIS = 1
							WHERE BORR_NUME_BORR = $arreglo";
					$db->conn->query($isql);
				}
				?>
					<script>
					
					window.close();
					</script>  <?php
			}
			?>
			<script>
			//window.opener.document.formulario.submit();
			//window.close();
			</script>  <?php
		}
	}

?>
<FORM name=frmOrden action='./ordenRevision.php?krd=<?=$krd?>' method=post>
  <input type="hidden" name="usado" id="usado">
  <div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">
	<header><center><h2>ESTABLECER ORDEN DE REVISION BORRADOR NRO. <?= $arreglo?></h2></center></header>
	</div>
<?php

?>
<table border=0 width=100% class="table table-bordered table-hover dataTable no-footer smart-form">

<?php
 
	$isql = "SELECT b.borr_asun_borr,b.BORR_OBSE from sgd_borr_borrador b WHERE cast(BORR_NUME_BORR as char(15)) ='".$arreglo . "'";
	$rs=$db->conn->query($isql);	
	$asunto =  trim($rs->fields["BORR_ASUN_BORR"]);
	?>
	<tr><p></p><p></p></tr>  	<tr></tr>
		<tr >
				<tH width="10%"  align="left" >Asunto : </tH>
				<td width="84%"  align="left"  class="listado" ><?= $asunto?> </td>			
		</tr>
		<tr></tr>	<tr></tr>

	<tr><td colspan="2" class="alert alert-danger">Aqu&iacute aparecen &uacutenicamente los usuarios que fueron solicitados para dar visto bueno. Usuario solicitado s&oacutelo para firma, no se lista aqu&iacute.
	</td></tr>		
	
	</table>	

	<table border=0 width=100% class="table table-bordered table-hover dataTable no-footer smart-form">
    
		<thead>
		<tr >
			<tH  width="2%"   align="left" >#</tH>
			<tH  width="25%"  align="center" >Usuario</tH>
			<tH  align="center" >Dependencia Usuario</tH>			
			<tH  align="center" >Orden Revision</tH>
		</tr>
		</thead>
		<?php
			$isql = "SELECT count(*) as numvobos
		from sgd_borr_borrador b, usuario u, dependencia d, SGD_FIRM_FIRMANTES f
		WHERE b.BORR_NUME_BORR ='$arreglo' 
			AND cast(b.BORR_NUME_BORR as char(15)) = f.anex_codigo
			AND f.TIPO_SOLICITUD IN(1,3)
			AND u.usua_doc = f.usua_doc AND u.depe_codi = d.depe_codi"; 
		$rs=$db->conn->query($isql);
		$cantVobos =  $rs->fields["NUMVOBOS"];
		
		$isql = "SELECT u.usua_nomb, d.depe_nomb, f.estado_vobo, u.usua_doc, orden_revis
		from sgd_borr_borrador b, usuario u, dependencia d, SGD_FIRM_FIRMANTES f
		WHERE b.BORR_NUME_BORR ='$arreglo' 
			AND cast(b.BORR_NUME_BORR as char(15)) = f.anex_codigo
			AND f.TIPO_SOLICITUD IN(1,3)
			AND u.usua_doc = f.usua_doc AND u.depe_codi = d.depe_codi
		ORDER BY orden_revis, usua_nomb"; 
		$rs=$db->conn->query($isql);
		$num = 0;
		$i=1;
		while(!$rs->EOF) {	
			$num = $num + 1;
			$usuarioR =  trim($rs->fields["USUA_NOMB"]);
			$depUsuario =  trim($rs->fields["DEPE_NOMB"]);
			$usuDoc =  trim($rs->fields["USUA_DOC"]);
			switch ($rs->fields["ESTADO_VOBO"]) {
				case 0:		$estadoRev = "PENDIENTE" ;  break;
				case 1:		$estadoRev = "APROBADO" ;	break;
				case 2:		$estadoRev = "RECHAZADO" ;	break;
			}
			$numsDocs[$num] = $usuDoc;
			$orden[$num] = $rs->fields["ORDEN_REVIS"];
			$selectOrden[$num] = $rs->fields["ORDEN_REVIS"];
			if($i==1){
  	    		$linea = "listado1"; 
				$i=2;
		 	}else{
	    		$linea ="listado2"; 
				$i=1;
		 	}
			
/*
			$comboRadOps="";
      $comboRad="<select onchange='valTpRadiF()' name='selectOrden' class='tex_area' >";
      $comboRadSelecc = "<option selected value='null'>- Orden -</option>";
      $sel = $sel1 = $sel2 = $sel3 ="";
      for($j=1;$j==$cantVobos;$j++) {
        $comboRadOps =$comboRadOps . "<option value='".$j."' $sel>".$j."</option>";
      }
      $comboRad = $comboRad.$comboRadSelecc.$comboRadOps."</select>";
*/
   
      
			
			
			?>
			<tr valign="top">
				<td class='<?=$linea ?>' width="2%"> <span class='vinculos'><?=$num?> </span> </td>
				<td class='<?=$linea ?>' width="25%"> <span class='vinculos'><?=$usuarioR?> <?=$usuDoc?></span> </td>
				<td class='<?=$linea ?>' width="25%"> <span class='vinculos'><?=$depUsuario?> </span> </td>			
				<td class='<?=$linea ?>' width="25%" align="center">
				<?php
				 if(empty($orden[$num])) $orden[$num]= $num;
				
				 if($num>=2){
          $ubicImg = $ruta_raiz . "/iconos/subir.jpg"; 
				?>
				<a href="ordenRevision.php?ordenNum=<?=$orden[$num]?>&accionOrden=up&arreglo=<?=$arreglo?>&numDoc=<?=$numsDocs[$num]?>" alt ="Subir" title="Subir"><img src='<?=$ubicImg?>' name='Image1' width='20' height='20' border=0 align='middle' alt='Subir Orden Revision' title='Subir Orden Revision'></a>
				<?php
				 }
				?>				
				<!--<input type='text' size="3" maxlength="2" class=tex_area name='orden[<?=$num?>]' id='orden<?=$num?>' value='<?=$orden[$num]?>' onchange="validOrden(<?=$cantVobos?>,'orden<?=$num?>');" > -->
				<?php
				 if($num<$cantVobos){
          $ubicImg = $ruta_raiz . "/iconos/bajar.jpg"; 
				?>				
				<a href="ordenRevision.php?ordenNum=<?=$orden[$num]?>&accionOrden=down&arreglo=<?=$arreglo?>&numDoc=<?=$numsDocs[$num]?>"  alt ="Bajar" title="Bajar"><img src='<?=$ubicImg?>' name='Image2' width='20' height='20' border=0 align='middle' alt='Bajar Orden Revision' title='Bajar Orden Revision'></a>
				<?php
				}
				?>
				</td>
				<input type='hidden' name='numsDocs[<?=$num?>]' value='<?=$numsDocs[$num]?>' >
			</tr>
			<?php  
			$numDocAnt = $numsDocs[$num];
			$rs->MoveNext();	
		}

	?>	<tr align="center"  >
			<td colspan="2" >
				<input name="Cerrar" type="button" class="btn btn-primary"  onClick="cerrar();" value="Cerrar">
			</td>
<!--			<td   colspan="2" >
				<input type="submit"  class="btn btn-success" align="right" name="grabarOrden"  value="Grabar Orden" onclick="validTodo(<?=$cantVobos?>);" > 
			</td> -->
		</tr>
		<input type=hidden name=num value=<?=$num?>>
		<input type=hidden name=arreglo value=<?=$arreglo?>>
	</table>
	
<!-- <input type=text name=numero size=8 value="" onblur="compruebaValidoEntero()"> -->
	</form>
</body>
</html>

