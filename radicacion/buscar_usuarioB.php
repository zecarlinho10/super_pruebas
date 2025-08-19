<?php
session_start();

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
$usua_perm_destin = $_SESSION["usua_perm_destin"];

if (!$ruta_raiz)	$ruta_raiz="..";
//com IGAC if(!$_SESSION['dependencia']) include "$ruta_raiz/rec_session.php"; 

require_once("$ruta_raiz/include/db/ConnectionHandler.php");
if (!$db) $db = new ConnectionHandler("$ruta_raiz");
include("crea_combos_universales.php");	
error_reporting(7);
$db->conn->SetFetchMode(ADODB_FETCH_NUM);	
//$db->conn->debug=true;
?>
<html>
<head>
<title>Busqueda Remitente / Destino</title>
<?php include_once "../htmlheader.inc.php"; ?>
<link rel="stylesheet" href="../estilos/orfeo.css" type="text/css">
<SCRIPT Language="JavaScript" SRC="../js/crea_combos_2.js"></SCRIPT>
<script LANGUAGE="JavaScript">

<?php
// Convertimos los vectores de los paises, dptos y municipios creados en crea_combos_universales.php a vectores en JavaScript.
echo arrayToJsArray($vpaisesv, 'vp'); 
echo arrayToJsArray($vdptosv, 'vd');
echo arrayToJsArray($vmcposv, 'vm');
?>

function popuponclick()
   {
         my_window = window.open("","","titlebar=no, toolbar=no, width=480,height=210,top=180,left=390");
         my_window.document.write('<font color="red"><h2> Advertencia!</h2></font>');
	 //my_window.document.write('<img src="../iconos/pinguino-03.gif" width="140" height="170"' + 'la opcion' + '/>');
	 my_window.document.write('<h3> <font color="blue"> Busque siempre la empresa y no el funcionario, solo busque en la tabla ciudadano cuando el documento vaya dirigido a una persona natural. </h3>'); 
	// var ventana = window.self; 
	 //ventana.opener = window.self; 
	 setTimeout("my_window.close()", 8000);
  }
function verif_data()
{	
	var nomb =	document.formu1.nombre_nus1.value.substring(0,6).toUpperCase(); 
	tabla=new Array();
	tabla[0] = 'ALCALD';
	tabla[1] = 'ASOCIA';
	tabla[2] = 'AUTOPI';
	tabla[3] = 'CAMARA';			
	tabla[4] = 'COMERC';
	tabla[5] = 'COMUNI';
	tabla[6] = 'CONCEJ';
	tabla[7] = 'CONCES';	
	tabla[8] = 'CONSEJ';
	tabla[9] = 'CONSOR';
	tabla[10] = 'CONSTR';
	tabla[11] = 'CONSUL';			
	tabla[12] = 'CONTRA';
	tabla[13] = 'COOPER';
	tabla[14] = 'CORPOR';
	tabla[15] = 'DEFENS';			
	tabla[16] = 'DEPART';
	tabla[17] = 'DESARR';
	tabla[18] = 'DIRECC';
	tabla[19] = 'EMPRES';			
	tabla[20] = 'ESTACI';
	tabla[21] = 'ESTRUC';
	tabla[22] = 'FEDERA';
	tabla[23] = 'FERROC';	
	tabla[24] = 'FIDUCI';
	tabla[25] = 'FISCAL';
	tabla[26] = 'FUNDAC';
	tabla[27] = 'GOBERN';			
	tabla[28] = 'HACIEN';
	tabla[29] = 'INDUST';
	tabla[30] = 'INGENI';
	tabla[31] = 'INSTIT';			
	tabla[32] = 'INTERV';
	tabla[33] = 'INVERS';
	tabla[34] = 'JUZGAD';	
	tabla[35] = 'MALD';
	tabla[1] = 'ASOCIA';
	tabla[2] = 'AUTOPI';
	tabla[3] = 'CAMARA';			
	tabla[4] = 'COMERC';
	tabla[5] = 'COMUNI';
	tabla[6] = 'CINIST';
	tabla[36] = 'MUNICI';
	tabla[37] = 'OFICIN';
	tabla[38] = 'ORGANI';			
	tabla[39] = 'PERSON';
	tabla[40] = 'POLICI';
	tabla[41] = 'PRESID';
	tabla[42] = 'PROCUR';			
	tabla[43] = 'PRODUC';
	tabla[44] = 'PROPIE';			
	tabla[45] = 'PROMOT';
	tabla[46] = 'PROYEC';
	tabla[47] = 'PUERTO';	
	tabla[48] = 'REGIST';
	tabla[49] = 'SECRET';
	tabla[50] = 'SENADO';
	tabla[51] = 'SERVIC';			
	tabla[52] = 'SOCIED';
	tabla[53] = 'SUPERI';
	tabla[54] = 'TERMIN';
	tabla[55] = 'TRANSP';			
	tabla[56] = 'TRIBUN';	
	tabla[57] = 'UNIVER';	
	tabla[58] = 'VEEDUR';	
	tabla[59] = 'INVIAS';		
	tabla[60] = 'CENTRO';
	for(i=0;i<=tabla.length;i++)
	 { 
		 if ((document.formu1.tagregar.value ==0) && nomb==tabla[i])
		 	{   //alert("Seleccione adecuadamente la tabla de creacion. No puede crear una empresa en la tabla CIUDADANO");
				//return false;
			}
	}

if (document.formu1.idcont4.value && document.formu1.idpais4.value && document.formu1.codep_us4.value && document.formu1.muni_us4.value == 0)
	{	alert("Seleccione la geograf�a completa del destinatario");
		return false;
	}

	if (document.formu1.direccion_nus1.value=='')
	{	alert("Debe colocar una Direcci�n.");
		return false;
	}
	if (document.formu1.nombre_nus1.value=='')
	{	alert("Debe colocar un nombre.");
		return false;
	}
	return true;
}
function pasar_datos(fecha)
{
<?php
	($busq_salida==true)? $i_registros=1 : $i_registros=3;
	$i_registros=3;
	 for($i=1;$i<=$i_registros;$i++)
	 {
	 echo "documento = document.formu1.documento_us$i.value;\n";
	 echo "if(documento)
			{	
				nombre = document.formu1.nombre_us$i.value + ' ';
				apellido1 = document.formu1.prim_apell_us$i.value  + ' ' ;
				apellido2 = document.formu1.seg_apell_us$i.value  + ' ' ;
				opener.document.formulario.documento_us$i.value = documento;
				opener.document.formulario.nombre_us$i.value = nombre ;
				opener.document.formulario.prim_apel_us$i.value = apellido1;
				opener.document.formulario.seg_apel_us$i.value  = apellido2;
				opener.document.formulario.telefono_us$i.value  = document.formu1.telefono_us$i.value;      
				opener.document.formulario.mail_us$i.value      = document.formu1.mail_us$i.value;  
				opener.document.formulario.direccion_us$i.value = document.formu1.direccion_us$i.value;
				opener.document.formulario.tipo_emp_us$i.value = document.formu1.tipo_emp_us$i.value;
				opener.document.formulario.cc_documento_us$i.value = document.formu1.cc_documento_us$i.value;
				opener.document.formulario.tablOrig.value = document.formu1.tablOrig.value;
				opener.document.formulario.muni_nomb1.value = document.formu1.muni_nomb1.value;";
	 			
				if ($_GET['tipoval'])
				{	echo "	opener.document.formulario.idcont$i.value = document.formu1.idcont$i.value;
						opener.document.formulario.idpais$i.value = document.formu1.idpais$i.value;
						opener.document.formulario.codep_us$i.value = document.formu1.codep_us$i.value;
						opener.document.formulario.muni_us$i.value = document.formu1.muni_us$i.value;
						}";
				}
				else
				{	echo "	opener.document.formulario.idcont$i.value = document.formu1.idcont$i.value;
						opener.cambia(opener.document.formulario,'idpais$i','idcont$i');
						opener.document.formulario.idpais$i.value = document.formu1.idpais$i.value;
						opener.cambia(opener.document.formulario,'codep_us$i','idpais$i');
						opener.document.formulario.codep_us$i.value = document.formu1.codep_us$i.value;
						opener.cambia(opener.document.formulario,'muni_us$i','codep_us$i');
						opener.document.formulario.muni_us$i.value = document.formu1.muni_us$i.value;
						}";
				}
	}
	echo "opener.focus(); window.close();\n";
	?>   
}
</script>
</head>
<body bgcolor="#FFFFFF">
<script LANGUAGE="JavaScript">
tipo_emp=new Array();
nombre=new Array();
documento=new Array();
cc_documento=new Array();      
direccion=new Array();
apell1=new Array();
apell2=new Array();
telefono=new Array();
mail=new Array();
codigo = new Array();
codigo_muni = new Array();   
codigo_dpto = new Array();      
codigo_pais = new Array();
codigo_cont = new Array();
muni_nomb = new Array();

	//popuponclick();
function pasar(indice,tipo_us)
{ 
<?php
	error_reporting(0);
	$nombre_essp = strtoupper($nombre_essp);

	(!$envio_salida and !$busq_salida)? $i_registros=3 : $i_registros=1;	
    $i_registros=3;
	for($i=1;$i<=$i_registros;$i++) 
	{
	
		echo "if(tipo_us==$i)
		{
				document.formu1.documento_us$i.value = documento[indice];
				document.formu1.no_documento1.value = cc_documento[indice];
				document.formu1.codigo.value = codigo[indice];			   
				document.formu1.cc_documento_us$i.value = cc_documento[indice];
				document.formu1.nombre_nus1.value = nombre[indice]; 
				document.formu1.nombre_us$i.value = nombre[indice]; 
				document.formu1.prim_apell_us$i.value = apell1[indice];
				document.formu1.prim_apell_nus1.value = apell1[indice];
				document.formu1.seg_apell_us$i.value = apell2[indice];
				document.formu1.seg_apell_nus1.value = apell2[indice];			   
				document.formu1.direccion_us$i.value = direccion[indice];
				document.formu1.direccion_nus1.value = direccion[indice];			   
				document.formu1.telefono_us$i.value = telefono[indice];
				document.formu1.telefono_nus1.value = telefono[indice];			   
				document.formu1.mail_us$i.value = mail[indice];
				document.formu1.mail_nus1.value = mail[indice];			   
				document.formu1.tipo_emp_us$i.value = tipo_emp[indice];
				// document.formu1.tagregar.value = tipo_emp[indice];			   
				document.formu1.muni_us$i.value = codigo_muni[indice];
				document.formu1.codep_us$i.value = codigo_dpto[indice];
				document.formu1.idpais$i.value = codigo_pais[indice];
				document.formu1.idcont$i.value = codigo_cont[indice];
				document.formu1.idcont4.value = codigo_cont[indice];
				cambia(formu1,'idpais4','idcont4');
				document.formu1.idpais4.value = codigo_pais[indice];
				cambia(formu1,'codep_us4','idpais4');
				document.formu1.codep_us4.value = codigo_dpto[indice];
				cambia(formu1,'muni_us4','codep_us4');
				document.formu1.muni_us4.value = codigo_muni[indice];
				document.formu1.muni_nomb1.value = muni_nomb[indice];
		}";
		}
	?> 
}

function activa_chk(forma)
{	//alert(forma.tbusqueda.value);
	//var obj = document.getElementById(chk_desact);
	if (forma.tbusqueda.value == 1)
		forma.chk_desact.disabled = false;
	else
		forma.chk_desact.disabled = true;
}
</script>
<?php
if(!$envio_salida and !$busq_salida)
{
	$label_us = $nombreTp1;
	$label_pred = $nombreTp2;
	$label_emp = $nombreTp3;
}
else
{
	$label_us = "DESTINATARIO";
	$label_pred = "$nombreTp2";	
	$label_emp = "$nombreTp3"; 
}

$tbusqueda = $_POST['tbusqueda'];
//if (!$tbusqueda) $tbusqueda = 2;

if($tagregar and $agregar)	{	$tbusqueda=$tagregar;	}

if($no_documento1 and ($agregar or $modificar))	{	$no_documento = $no_documento1; }
if(!$no_documento1 and $nombre_nus1 and ($agregar or $modificar))	{	$nombre_essp = $nombre_nus1;	}

if(!$formulario)
{
?>  
<form method="post" name="formu1" id="formu1" action="buscar_usuarioB.php?busq_salida=<?=$busq_salida?>&krd=<?=$krd?>&verrad=<?=$verrad?>&nombre_essp=<?=$nombre_essp?>&nombreTp1=<?=$nombreTp1?>&nombreTp2=<?=$nombreTp2?>&nombreTp3=<?=$nombreTp3?>&tipoval=<?=$_GET['tipoval'] ?>" >
<?php
}
?> 
<input type="hidden" name="radicados" value="<?= $radicados_old?>">
<table border=0 width=100% class="table table-bordered table-hover dataTable no-footer smart-form">
<tr> 
	<td width="30%" class="titulos5"><font class="tituloListado">BUSCAR POR </font></td>
	<td width="50%" class="titulos5">
		<select name='tbusqueda' class='select' onchange="activa_chk(this.form)">
				<?php
				if($tbusqueda==0){$datos = "selected";$tbusqueda=0;$tablOrig="CIU";}else{$datos= "";}
				?> 
			<option value=0 <?=$datos ?>>CIUDADANO/EMPRESAS</option>
				<?php
				if($tbusqueda==1){$datos = "selected";$tbusqueda=1;}else{$datos= "";}
			if (strlen($nombreTp3) > 0) echo "<option value=1 $datos>$nombreTp3</option>";
				
				if($tbusqueda==2){$datos = "selected";$tbusqueda=2;$tablOrig="EMP";}else{$datos= "";}
				?> 
			<option value=2 <?=$datos ?>>ENTIDADES</option>
				<?php if($tbusqueda==6){$datos = " selected ";$tbusqueda=6;$tablOrig="FUN";}else{$datos= "";}?>
			<option value=6 <?=$datos ?>>USUARIO</option>
		</select>
		<span class="alarmas"><blink>RECUERDE Seleccionar destino de los MEMORANDOS &uacute;nicamente de la tabla USUARIO </span>
	</td>
	<td width="20%" rowspan="2" align="center" > 
		<input type=submit name=buscar value='BUSCAR' class="btn btn-success">
	</td>
</tr>
<tr> 
	<td class="listado5" valign="middle">
		<span class="titulos5">Documento</span> 
		<input type=text name=no_documento value='' class="tex_area">
		</font>
	</td>
	<td class="listado5" valign="middle">
		<span class="titulos5">Nombre</span> 
		<input type=text name=nombre_essp value="<?=$nombre_essp?>" class="tex_area">
		<!-- <input type="checkbox" name="chk_desact" id="chk_desact" <?php ($_POST['tbusqueda'] != 1)? print "disabled" : print "";?>>Incluir no vigentes  -->
	</td>
</tr>
</table>
<br>

<TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">

  <div style="height: 34px; background-color: rgba(158, 158, 158, 0.3);">
  <div class="jarviswidget jarviswidget-color-blue" id="wid-id-1" data-widget-editbutton="false" style="width: 300px; height: 34px; background-color: rgba(62, 69, 81, 0.7) ;">
	<header><h2>RESULTADO DE BUSQUEDA </h2></header>
	</div>
  </div>


</TABLE>
  <TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
    <thead>
      <tr class="grisCCCCCC" align="center"> 
        <?php
        if($tbusqueda == 0 or $tbusqueda == 2) {  	?>
        <th width="11%" >DOCUMENTO</th>
        <th width="11%"  >NOMBRE</th>
        <?php if ($tbusqueda == 2) {  	?>
        <th width="14%"  >SIGLA</th>
        <?php }  ?>
        <?php  if($tbusqueda==0) {  ?>
        <th width="14%"  >PRIM.<BR>APELLIDO</th>
        <th width="15%"  >SEG.<BR>APELLIDO</th>
        <?php  }  ?>
        <th width="14%" >DIRECCION</th>
        <th width="9%"  >MUNICIPIO</th>
        <?php
        }else {
        ?>
          <th width="11%"  >NOMBRE</th>
          <th width="14%"  >LOGIN</th>
          <th width="14%" >DIRECCION</th>
        <?php
        }  ?>
        <th width="7%"  >TELEFONO</th>
        <th width="7%"  >EMAIL</th>	
        <th colspan="3"  >COLOCAR COMO </th>
      </tr> 
    </thead>
    <tbody>
    <?php
      $grilla = "timpar";
      $i = 0;
      if($modificar=="MODIFICAR" or $agregar=="AGREGAR")
	{
		$muni_tmp = explode("-",$muni_us4);
   		$muni_tmp = $muni_tmp[2];
   		$dpto_tmp = explode("-",$codep_us4);
   		$dpto_tmp = $dpto_tmp[1];
   }
   if($modificar=="MODIFICAR" and $tagregar==0)
   {	$isql = "update SGD_CIU_CIUDADANO set SGD_CIU_CEDULA='$no_documento1', SGD_CIU_NOMBRE='$nombre_nus1', 
      			SGD_CIU_DIRECCION='$direccion_nus1', SGD_CIU_APELL1='$prim_apell_nus1', SGD_CIU_APELL2='$seg_apell_nus1',
      			SGD_CIU_TELEFONO='$telefono_nus1', SGD_CIU_EMAIL='$mail_nus1', ID_CONT=$idcont4, ID_PAIS=$idpais4, 
      			DPTO_CODI=$dpto_tmp, MUNI_CODI=$muni_tmp where SGD_CIU_CODIGO=$codigo ";
	   	$rs=$db->query($isql);
			if (!$rs){
				die ("<span class='etextomenu'>No se pudo actualizar SGD_CIU_CIUDADANO ($isql) "); 	
			}
      $isql = "select * from SGD_CIU_CIUDADANO where SGD_CIU_CEDULA='$no_documento1'";
			$rs=$db->query($isql);

	  }

	 $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);		
   if($agregar=="AGREGAR" and $tagregar==0)
   {
		$cedula = 999999;
		if($no_documento)
	{
			$isql = "select SGD_CIU_CEDULA  from SGD_CIU_CIUDADANO WHERE  SGD_CIU_CEDULA='$no_documento'";
			$rs=$db->query($isql);
			
			if  (!$rs->EOF)	$cedula = $rs->fields["SGD_CIU_CEDULA"] ;
	   $flag ==0;
	  }
	   //echo "--->Doc >$no_documento<";
     if($cedula==$no_documento and $no_documento!="" and $no_documento!=0)
	 {
	   echo "<center><b><font color=red><center><< No se ha podido agregar el usuario, El usuario ya se encuentra >> </center></font>";
     }else
	 {
	 	 
 	
   	$nextval=$db->nextId("sec_ciu_ciudadano");
		if ($nextval==-1){
			die ("<span class='etextomenu'>No se encontr� la secuencia sec_ciu_ciudadano ");						   
		}
	   error_reporting(7);
			$isql = "INSERT INTO SGD_CIU_CIUDADANO(SGD_CIU_CEDULA, TDID_CODI, SGD_CIU_CODIGO, SGD_CIU_NOMBRE,
					SGD_CIU_DIRECCION, SGD_CIU_APELL1, SGD_CIU_APELL2, SGD_CIU_TELEFONO, SGD_CIU_EMAIL, ID_CONT, ID_PAIS, 
					DPTO_CODI, MUNI_CODI, SGD_CIU_CREADOR, SGD_CIU_FECHA) values ('$no_documento', 2, $nextval, '$nombre_nus1', '$direccion_nus1', 
					'$prim_apell_nus1', '$seg_apell_nus1','$telefono_nus1', '$mail_nus1', 
					$idcont4, $idpais4, $dpto_tmp, $muni_tmp, '$krd', current_date)";
	   if (!trim($no_documento)) $nombre_essp = "$nombre_nus1 $prim_apell_nus1 $seg_apell_nus1";
		 $rs=$db->query($isql);
		 if (!$rs){
				$db->conn->RollbackTrans();
				die ("<span class='etextomenu'>No se pudo actualizar SGD_CIU_CIUDADANO ($isql) "); 	
		 }
	   }
	   if ($flag==1)
	   {
			echo "<center><b><font color=red><center>No se ha podido agregar el usuario, verifique que los datos sean correctos</center></font>";
	   }
       $isql = "select * from SGD_CIU_CIUDADANO where SGD_CIU_CEDULA='$no_documento1'";
	   	 $rs=$db->query($isql);
   }
   if($agregar=="AGREGAR" and $tagregar==2)
   {
			$nextval=$db->nextId("sec_oem_oempresas");

		if ($nextval==-1)
		{	die ("<span class='etextomenu'>No se encontrï¿½ la secuencia sec_oem_oempresas ");						   
		}
			 
		$isql = "INSERT INTO SGD_OEM_OEMPRESAS( tdid_codi, SGD_OEM_CODIGO, SGD_OEM_NIT, SGD_OEM_OEMPRESA, SGD_OEM_DIRECCION, 
				SGD_OEM_REP_LEGAL, SGD_OEM_SIGLA, SGD_OEM_TELEFONO, ID_CONT, ID_PAIS, DPTO_CODI, MUNI_CODI,SGD_OEM_CREADOR, SGD_OEM_FECHA,SGD_OEM_EMAIL) 
				values (4, $nextval, '$no_documento', '$nombre_nus1', '$direccion_nus1', '$seg_apell_nus1', '$prim_apell_nus1', '$telefono_nus1',
						$idcont4, $idpais4, $dpto_tmp, $muni_tmp,'$krd', current_date, '$mail_nus1')";
		$rs=$db->query($isql);
			 
		if (!$rs)
				die ("<span class='titulosError'>No se pudo insertar en SGD_OEM_OEMPRESAS ($isql) "); 	
		
 }
   if($modificar=="MODIFICAR" and $tagregar==2)
	{	$isql = "UPDATE SGD_OEM_OEMPRESAS SET SGD_OEM_NIT='$no_documento1', SGD_OEM_OEMPRESA='$nombre_nus1', 
				SGD_OEM_DIRECCION='$direccion_nus1', SGD_OEM_REP_LEGAL='$seg_apell_nus1', SGD_OEM_SIGLA='$prim_apell_nus1',
				SGD_OEM_TELEFONO='$telefono_nus1', ID_CONT=$idcont4, ID_PAIS= $idpais4, DPTO_CODI=$dpto_tmp, 
				MUNI_CODI=$muni_tmp where SGD_OEM_CODIGO='$codigo'";
		$rs=$db->query($isql);
		 
		 if (!$rs){
				$db->conn->RollbackTrans();
		 }
 	 }
 if($no_documento or $nombre_essp)
{	if($tbusqueda==0)
	{	
//	$array_nombre = split(" ",$nombre_essp."    "); 
	$array_nombre = explode(" ",$nombre_essp."    "); 
   		$isql = "select O.*, M.MUNI_NOMB  from SGD_CIU_CIUDADANO O, MUNICIPIO M ";
		if($nombre_essp)
   		{	
            if($array_nombre[0]) {
                $where_split = " UPPER(concat(sgd_ciu_nombre,sgd_ciu_apell1,sgd_ciu_apell2))" . " LIKE '%". $array_nombre[0] ."%' ";
            }
			if($array_nombre[1]) {
                $where_split .= " and UPPER( concat(sgd_ciu_nombre,sgd_ciu_apell1,sgd_ciu_apell2)) LIKE '%". $array_nombre[1] ."%' ";}
			if($array_nombre[2]) {$where_split .= " and        UPPER(concat(sgd_ciu_nombre,sgd_ciu_apell1,sgd_ciu_apell2)) LIKE '%". $array_nombre[2] ."%' ";}
			if($array_nombre[3]) {$where_split .= " and UPPER(concat(sgd_ciu_nombre,sgd_ciu_apell1,sgd_ciu_apell2)) LIKE '%". $array_nombre[3] ."%' ";}         
			$isql .= " where $where_split ";
		}

	   if($no_documento)
	   {	if($nombre_eesp) $isql .= " and "; else 	   $isql .= " where ";
			$isql .= " SGD_CIU_CEDULA='$no_documento' ";
	   }
	   $isql .= " AND O.ID_CONT = M.ID_CONT AND O.ID_PAIS = M.ID_PAIS AND O.DPTO_CODI = M.DPTO_CODI AND O.MUNI_CODI = M.MUNI_CODI AND O.ENABLE = 'TRUE'";
	   $isql .= " order by sgd_ciu_nombre,sgd_ciu_apell1,sgd_ciu_apell2 "; 
	}
	if($tbusqueda==2)
	{	$isql = "select SGD_OEM_NIT AS SGD_CIU_CEDULA,SGD_OEM_OEMPRESA as SGD_CIU_NOMBRE,SGD_OEM_REP_LEGAL as SGD_CIU_APELL2, ".
				"SGD_OEM_CODIGO AS SGD_CIU_CODIGO,SGD_OEM_DIRECCION as SGD_CIU_DIRECCION,SGD_OEM_TELEFONO AS SGD_CIU_TELEFONO, SGD_OEM_EMAIL AS SGD_CIU_EMAIL, ".
				"SGD_OEM_SIGLA AS SGD_CIU_APELL1,O.MUNI_CODI,O.DPTO_CODI,O.ID_PAIS,O.ID_CONT, M.MUNI_NOMB from SGD_OEM_OEMPRESAS O, MUNICIPIO M	where SGD_OEM_OEMPRESA LIKE '%$nombre_essp%'
				AND O.ID_CONT = M.ID_CONT AND O.ID_PAIS = M.ID_PAIS AND O.DPTO_CODI = M.DPTO_CODI AND O.MUNI_CODI = M.MUNI_CODI AND SGD_OEM_ESTADO = '1' ";
		if($no_documento)	{	$isql .= " and SGD_OEM_NIT = '$no_documento'   ";  }
		$isql .= " order by sgd_oem_oempresa"; 
	} 
	if($tbusqueda==1)
	{	$isql = "select NIT_DE_LA_EMPRESA AS SGD_CIU_CEDULA,NOMBRE_DE_LA_EMPRESA as SGD_CIU_NOMBRE,SIGLA_DE_LA_EMPRESA as SGD_CIU_APELL1, ".
				"IDENTIFICADOR_EMPRESA AS SGD_CIU_CODIGO,DIRECCION as SGD_CIU_DIRECCION,TELEFONO_1 AS SGD_CIU_TELEFONO, EMAIL AS SGD_CIU_EMAIL,".
				"NOMBRE_REP_LEGAL as SGD_CIU_APELL2,SIGLA_DE_LA_EMPRESA as SGD_CIU_APELL1,CODIGO_DEL_DEPARTAMENTO as DPTO_CODI, ".
				"CODIGO_DEL_MUNICIPIO as MUNI_CODI,ID_PAIS, ID_CONT from BODEGA_EMPRESAS ".
				"WHERE (SIGLA_DE_LA_EMPRESA LIKE '%$nombre_essp%' OR NOMBRE_DE_LA_EMPRESA LIKE '%$nombre_essp%') ";
		//Si incluye ESP desactivas
		if (!isset($_POST['chk_desact']))	$isql.= " and ACTIVA = 1 ";
		if(strlen(trim($no_documento))>0)
		{	$isql.= " and NIT_DE_LA_EMPRESA like '%$no_documento%'"; 
			$isql .= " order by NOMBRE_DE_LA_EMPRESA ";
	   	}
	}
		if($tbusqueda==6)
   		{	
            $array_nombre =  preg_split("/[\s]+/",$nombre_essp);
   			//Query que busca funcionario
	 		$isql = "select usua_doc AS SGD_CIU_CEDULA,usua_nomb as SGD_CIU_NOMBRE,USUA_DOC AS SGD_CIU_CODIGO, ".
					"dependencia.depe_nomb as SGD_CIU_DIRECCION,USUARIO.USUA_EXT  AS SGD_CIU_TELEFONO,USUARIO.USUA_LOGIN as SGD_CIU_APELL1, ".
					"dependencia.ID_CONT, dependencia.ID_PAIS, dependencia.DPTO_CODI as DPTO_CODI,dependencia.MUNI_CODI as MUNI_CODI,USUARIO.usua_email as SGD_CIU_EMAIL ".
       				"from USUARIO,dependencia where USUA_ESTA='1' AND USUARIO.depe_codi = dependencia.depe_codi ";
			if($nombre_essp)
   			{	
                if($array_nombre[0]) {$where_split = "  UPPER(USUA_NOMB) LIKE '%". $array_nombre[0] ."%' ";}
				if($array_nombre[1]) {$where_split .= " AND UPPER(USUA_NOMB) LIKE '%". $array_nombre[1] ."%' ";}
				if($array_nombre[2]) {$where_split .= " AND UPPER(USUA_NOMB) LIKE '%". $array_nombre[2] ."%' ";}
				if($array_nombre[3]) {$where_split .= " AND UPPER(USUA_NOMB) LIKE '%". $array_nombre[3] ."%' ";}     	 
				$isql .= " and $where_split ";
   			}
			if($no_documento)
			{	if($nombre_eesp) $isql .= " and "; else 	   $isql .= " and ";
				$isql .= " usua_doc='$no_documento' ";
			}
			$isql .= " order by usua_nomb "; 
		}
		$rs=$db->query($isql); 
	  	$tipo_emp = $tbusqueda;
		if($rs && !$rs->EOF)
		{	
			while(!$rs->EOF)
			{	
				($grilla=="timparr") ? $grilla="timparr" : $grilla="tparr";
?>				
				<tr class='<?=$grilla ?>'> 
						<?PHP if ($tbusqueda <> 6) { ?>
							<TD class="listado5"> <font size="-3"><?=$rs->fields["SGD_CIU_CEDULA"] ?></font></TD>
						<?PHP } ?>
						<TD class="listado5"> <font size="-3"> <?=substr($rs->fields["SGD_CIU_NOMBRE"],0,120) ?></font></TD>
						<TD class="listado5"> <font size="-3"> <?=substr($rs->fields["SGD_CIU_APELL1"],0,70) ?></font></TD>
						<?PHP if ($tbusqueda ==0) { ?>
						<TD class="listado5"> <font size="-3"> <?=$rs->fields["SGD_CIU_APELL2"] ?> </font></TD>
						<?PHP } ?>
						<TD class="listado5"> <font size="-3"> <?=$rs->fields["SGD_CIU_DIRECCION"] ?></font></TD>
						<?PHP if ($tbusqueda <> 6) { ?>
							<TD class="listado5"> <font size="-3"> <?=$rs->fields["MUNI_NOMB"] ?> </font></TD>
						<?PHP } ?>
						<TD class="listado5"> <font size="-3"> <?=$rs->fields["SGD_CIU_TELEFONO"] ?> </font></TD>
						<TD class="listado5"> <font size="-3"> <?=$rs->fields["SGD_CIU_EMAIL"] ?></font></TD>
						<TD width="6%" align="center" valign="top" class="listado5">
							<font size="-3"><a href="#" onClick="pasar('<?=$i ?>',1);" class="titulos5"><?=$label_us?></a></font>
						</TD>
						<?php 		
				if(!$envio_salida or $ent==5) 
				{ 
	?>
					<td width="6%" align="center" valign="top" class="listado5">
						<font size="-3"><a href="#" onClick="pasar('<?=$i ?>',2);" class="titulos5"><?=$label_pred?></a></font>
					</td>
    <?php
					if($tbusqueda==1)
					{
	?>
						<td width="7%" align="center" valign="top" class="listado5"><font size="-3">
							<a href="#" onClick="pasar('<?=$i ?>',3);" class="titulos5"><?=$label_emp?></a></font>
						</td>
    <?php
					}
				}
		?>
  </tr><script>
		<?php 
			$cc_documento = trim($rs->fields["SGD_CIU_CODIGO"]) . " ";			
			$email = str_replace('"',' ',$rs->fields["SGD_CIU_EMAIL"]) . " ";
			$telefono = str_replace('"',' ',$rs->fields["SGD_CIU_TELEFONO"]) . " ";
			$direccion = str_replace('"',' ',$rs->fields["SGD_CIU_DIRECCION"]) . " ";
			$apell2 = str_replace('"',' ',$rs->fields["SGD_CIU_APELL2"]) . " ";
			$apell1 = str_replace('"',' ',$rs->fields["SGD_CIU_APELL1"]) . " ";
			$nombre = str_replace('"',' ',$rs->fields["SGD_CIU_NOMBRE"]) . " ";
			$codigo = trim($rs->fields["SGD_CIU_CODIGO"]);
				
			$codigo_cont = $rs->fields["ID_CONT"] ;
			$codigo_pais = $rs->fields["ID_PAIS"] ;
			$codigo_dpto = $codigo_pais."-".$rs->fields["DPTO_CODI"];
			$codigo_muni = $codigo_dpto."-".$rs->fields["MUNI_CODI"];
			$cc_documento = trim($rs->fields["SGD_CIU_CEDULA"]) ;			
			$muni_nomb = $rs->fields["MUNI_NOMB"] ;
		?>
			tipo_emp[<?=$i?>]= "<?=$tbusqueda?>";
			documento[<?=$i?>]= "<?=$codigo?>";
			cc_documento[<?=$i?>]= "<?=$cc_documento?>";
			nombre[<?=$i?>]= "<?=$nombre?>";
			apell1[<?=$i?>]= "<?=$apell1?>";
			apell2[<?=$i?>]= "<?=$apell2?>";
			direccion[<?=$i?>]= "<?=$direccion?>";
			telefono[<?=$i?>]= "<?=$telefono?>";
			mail[<?=$i?>]= "<?=$email?>";
			codigo[<?=$i?>]= "<?=$codigo?>";			 
			codigo_muni[<?=$i?>]= "<?=$codigo_muni?>";
			codigo_dpto[<?=$i?>]= "<?=$codigo_dpto?>";			 
			codigo_pais[<?=$i?>]= "<?=$codigo_pais?>";
			codigo_cont[<?=$i?>]= "<?=$codigo_cont?>";
			muni_nomb[<?=$i?>]= "<?=$muni_nomb?>";
		</script>
  <?php
				$i++;
				$rs->MoveNext();
			}
		echo "<span class='listado2'>Registros Encontrados</span>";
	}else 
	{
			echo "<span class='titulosError'>No se encontraron Registros -- $no_documento</span>";
	}
	}
	?>
	</tbody>
</table>
<BR>
<TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
  <thead>
    <div style="height: 34px; background-color: rgba(158, 158, 158, 0.3);">
    <div class="jarviswidget jarviswidget-color-blue" id="wid-id-1" data-widget-editbutton="false" style="width: 300px; height: 34px; background-color: rgba(62, 69, 81, 0.7) ;">
    <header><h2>DATOS A COLOCAR EN LA RADICACION</h2></header>
    </div>
    </div>
  
    <tr align="center" > 
      <th CLASS=titulos5>USUARIO</th>
      <th CLASS=titulos5 >DOCUMENTO</th>
      <th CLASS=titulos5 >NOMBRE</th>
      <th CLASS=titulos5 >PRIM.<BR>APELLIDO o SIGLA</th>
      <th CLASS=titulos5 >SEG.<BR>APELLIDO o REP LEGAL</th>
      <th CLASS=titulos5 >DIRECCION</th>
      <th CLASS=titulos5 >TELEFONO</th>
      <th CLASS=titulos5 >EMAIL</th>
    </tr>
  </thead>
  <tbody>
    <tr class='<?=$grilla ?>'> 
      <td align="center"  class="listado5"><font face="Arial, Helvetica, sans-serif"><?=$nombreTp1?></font></td>
      <TD align="center" class="listado5">
		<input type="hidden" name="tipo_emp_us1" value="<?=$tipo_emp_us1?>">
		<input type="hidden" name="documento_us1" size="3" value="<?=$documento_us1?>" >
		<input type="hidden" name="muni_us1" value="<?=$muni_us1 ?>" >
		<input type="hidden" name="codep_us1" value="<?=$codep_us1 ?>" >
		<input type="hidden" name="idpais1" value="<?=$idpais1 ?>" >
		<input type="hidden" name="idcont1" value="<?=$idcont1 ?>" >
		<input type="text" name="cc_documento_us1" value="<?=$cc_documento_us1 ?>" class="ecajasfecha">
	</TD>
	<TD align="center" class="listado5"> <input type="text" name="nombre_us1" value="<?=$nombre_us1?>" class="ecajasfecha" size="15"> </TD>
	<TD align="center" class="listado5"> <input type="text" name="prim_apell_us1" value="<?=$prim_apell_us1 ?>" class="ecajasfecha" size="14"> </TD>
	<TD align="center" class="listado5"> <input type="text" name="seg_apell_us1" value="<?=$seg_apell_us1 ?>" class="ecajasfecha" size="14"> </TD>
	<TD align="center" class="listado5"> <input type="text" name="direccion_us1" value="<?=$direccion_us1 ?>" class="ecajasfecha" size="15"> </TD>
	<TD align="center" class="listado5"> <input type="text" name="telefono_us1" value="<?=$telefono_us1 ?>" class="ecajasfecha" size="10"> </TD>
	<TD align="center" class="listado5"> <input type="text" name="mail_us1" value="<?=$mail_us1 ?>" class="ecajasfecha" size="16"> </TD>
	
</tr>

<tr class='<?=$grilla ?>'> 
	<td align="center" class="listado5"> <font face="Arial, Helvetica, sans-serif"><?=$nombreTp2?><BR> o Seg. Not</font></TD>
	<TD align="center" class="listado5">
		<input type="hidden" name="tipo_emp_us2" value="<?=$tipo_emp_us2?>" > 
		<input type="hidden" name="documento_us2" value="<?=$documento_us2?>" >
		<input type="hidden" name="codep_us2" value="<?=$codep_us2 ?>" >
		<input type="hidden" name="muni_us2" value="<?=$muni_us2 ?>" >
		<input type="hidden" name="idpais2" value="<?=$idpais2 ?>" >
		<input type="hidden" name="idcont2" value="<?=$idcont2 ?>" > 
		<input type="text" name="cc_documento_us2" value="<?=$cc_documento_us2?>" class="ecajasfecha" size="13" >
	</TD>
	<TD align="center" class="listado5"> <input type="text" name="nombre_us2" value="<?=$nombre_us2 ?>" class="ecajasfecha" size="15"> </TD>
	<TD align="center" class="listado5"> <input type="text" name="prim_apell_us2" value="<?=$prim_apell_us2 ?>" class="ecajasfecha" size="14"> </TD>
	<TD align="center" class="listado5"> <input type="text" name="seg_apell_us2" value="<?=$seg_apell_us2 ?>" class="ecajasfecha" size="14"> </TD>
	<TD align="center" class="listado5"> <input type="text" name="direccion_us2" value="<?=$direccion_us2 ?>" class="ecajasfecha" size="15"> </TD>
	<TD align="center" class="listado5"> <input type="text" name="telefono_us2" value="<?=$telefono_us2 ?>" class="ecajasfecha" size="10"> </TD>
	<TD align="center" class="listado5"> <input type="text" name="mail_us2" value="<?=$mail_us2 ?>" class="ecajasfecha" size="16"> </TD>
</tr>
<tr class='<?=$grilla ?>'> 
<td align="center" class="listado5"><font face="Arial, Helvetica, sans-serif"><?=$nombreTp3?></font></td>
	<TD align="center" class="listado5"><input type=hidden name='tipo_emp_us3' value='<?=$tipo_emp_us3?>' class="ecajasfecha" >
		<font face="Arial, Helvetica, sans-serif"> 
		<input type="hidden" name="tipo_emp_us3" value="<?=$tipo_emp_us3?>" > 
		<input type=hidden name=documento_us3 class=e_cajas size=3  value='<?=$documento_us3?>' >
		<input type=hidden name=codep_us3 value='<?=$codep_us3 ?>' size=4 class="ecajasfecha">
		<input type=hidden name=muni_us3 value='<?=$muni_us3 ?>' size=4 class="ecajasfecha">
		<input type="hidden" name="idpais3" value="<?=$idpais3 ?>" >
		<input type="hidden" name="idcont3" value="<?=$idcont3 ?>" >
		<input type=text name=cc_documento_us3 value='<?=$cc_documento_us3?>' size=13 class="ecajasfecha">	
	</TD>
	<TD align="center" class="listado5"> <input type="text" name="nombre_us3" value="<?=$nombre_us3 ?>" class="ecajasfecha" size="15"> </TD>
	<TD align="center" class="listado5"> <input type="text" name="prim_apell_us3" value="<?=$prim_apell_us3 ?>" class="ecajasfecha" size="14"> </TD>
	<TD align="center" class="listado5"> <input type="text" name="seg_apell_us3" value="<?=$seg_apell_us3 ?>" class="ecajasfecha" size="14"> </TD>
	<TD align="center" class="listado5"> <input type="text" name="direccion_us3" value="<?=$direccion_us3 ?>"class="ecajasfecha" size="15"> </TD>
	<TD align="center" class="listado5"> <input type="text" name="telefono_us3" value="<?=$telefono_us3 ?>" class="ecajasfecha" size="10"> </TD>
	<TD align="center" class="listado5"> <input type="text" name="mail_us3" value="<?=$mail_us3 ?>" class="ecajasfecha" size="16"> </TD>
</tr>
	<?php
	$nombre_tt = str_replace('"',' ',$rs->fields["SGD_CIU_NOMBRE"]);
	?><script>
		 nombre[<?=$i ?>]= "<?=$nombre_tt?>"; 
	</script>
  </tbody>
  </table>
  
  <center>
  <?php
    if($envio_salida) 
	{
	?>
      <input type=submit name=grb_destino value='Grabar el Destino de Este Radicado' class="botones:largo">
      <input type=hidden name=verrad_sal value='<?=$verrad_sal?>' >
    <?php 
	}else
	{
	?>
       <B><A href="javascript:pasar_datos('<?=$fechah?>');" ><span class="botones_largo">PASAR DATOS AL FORMULARIO DE RADICACION</span></a></B>
      <input type=hidden name=verrad_sal value='<?=$verrad_sal?>' >
    <?php
	}
	?> 
    <BR><BR>

  <TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
    <thead>
      <tr align="center" > 
        <th CLASS=titulos5>NRO IDENTIFN</th>
        <th CLASS=titulos5>NOMBRE</th>
        <th CLASS=titulos5>PRIMER<BR>APELLIDO o Sigla</th>
        <th CLASS=titulos5>SEG.<BR>APELLIDO </th>
        <th CLASS=titulos5>DIRECCION</th>
        <th CLASS=titulos5>TELEFONO</th>
        <th CLASS=titulos5>EMAIL</th>
      </tr>
    </thead>
    <tbody>
      <tr class='listado5' align="center"> 
        <TD>  
          <input type="hidden" readonly="yes" name="tablOrig" class="e_cajas" size="3" value='<?=$tablOrig?>' >
          <input type="hidden" name="muni_nomb1" value="<?=$muni_nomb1?>" >
          <input type="hidden" readonly="yes" name="codigo" class="e_cajas" size="3" value='<?=$codigo?>' >
          <input type="text" name="no_documento1" value="<?=$no_documento ?>" size="13" class="ecajasfecha">
        </TD>
        <TD><input type="text" name="nombre_nus1" value="<?=$nombre_nus1?>"class="ecajasfecha" size=15></TD>
        <TD><input type="text" name="prim_apell_nus1" value="<?=$prim_apell_nus1?>"class="ecajasfecha" size="14"></TD>
        <TD><input type="text" name="seg_apell_nus1" value="<?=$seg_apell_nus1?>" class="ecajasfecha" size="14"></TD>
        <TD><input type="text" name="direccion_nus1" value="<?=$direccion_nus1?>"class="ecajasfecha" size="15"></TD>
        <TD><input type="text" name="telefono_nus1" value="<?=$telefono_nus1?>" class="ecajasfecha" size="10"></TD>
        <TD><input type="text" name="mail_nus1" value="<?=$mail_nus1?>" class="ecajasfecha" size=16></TD>
      </tr>
<tr align="center" > 
	<th >Continente</font></th>
	<th >Pa&iacute;s</font></th>
	<th >Dpto / Estado</font></th>
	<th >Municipio</font></th>
	<!--
	<td colspan="3" rowspan="2" CLASS=grisCCCCCC>
		<select name="tagregar" disabled class="select">
		</select> 
	</td> 
	-->
</tr>
<tr class='celdaGris' align="center"> 
	<TD>
	<?php
		$i = 4;
		
		echo $Rs_Cont->GetMenu2("idcont$i",substr($_SESSION['cod_local'],0,1)*1,"$0:&lt;&lt; seleccione &gt;&gt;",false,0," CLASS=\"select\" id=\"idcont$i\" onchange=\"cambia(this.form, 'idpais$i', 'idcont$i')\" ");
		$Rs_Cont->Move(0);
		
	?>
	</TD>
	<TD>
	<?php
		if ($_SESSION['cod_local']) 
			$paiscodi = substr($_SESSION['cod_local'],2,3)*1;
		echo "<SELECT NAME=\"idpais$i\" ID=\"idpais$i\" CLASS=\"select\" onchange=\"cambia(this.form, 'codep_us$i', 'idpais$i')\">";
		while (!$Rs_pais->EOF)
		{	if ($_SESSION['cod_local'] and ($Rs_pais->fields['ID0'] == substr($_SESSION['cod_local'],0,1)*1))
				
				//Si hay local Y pais pertenece al continente.
				{	($paiscodi == $Rs_pais->fields['ID1'])? $s = " selected='selected'" : $s = "";
					echo "<option".$s." value='".$Rs_pais->fields['ID1']."'>".$Rs_pais->fields['NOMBRE']."</option>";
				}
			$Rs_pais->MoveNext();
		}
		echo "</SELECT>";
		$Rs_pais->Move(0);
	?>
	</TD>
	<TD>
	<?php
		echo "<SELECT NAME=\"codep_us$i\" ID=\"codep_us$i\" CLASS=\"select\" onchange=\"cambia(this.form, 'muni_us$i', 'codep_us$i')\">";
		while (!$Rs_dpto->EOF)
		{	if ($_SESSION['cod_local'] and ($Rs_dpto->fields['ID0'] == substr($_SESSION['cod_local'],2,3)*1))	//Si hay local Y dpto pertenece al pais.
			{	((substr($_SESSION['cod_local'],2,3)*1)."-".(substr($_SESSION['cod_local'],6,3)*1) == $Rs_dpto->fields['ID1'])? $s = " selected='selected'" : $s = "";
				echo "<option".$s." value='".$Rs_dpto->fields['ID1']."'>".$Rs_dpto->fields['NOMBRE']."</option>";
			}
			$Rs_dpto->MoveNext();
		}
		echo "</SELECT>";
		$Rs_dpto->Move(0);
	?>
	</TD>
	<TD>
	<?php
		echo "<SELECT NAME=\"muni_us$i\" ID=\"muni_us$i\" CLASS=\"select\" >";
		while (!$Rs_mcpo->EOF)
		{	if ($_SESSION['cod_local'] and ($Rs_mcpo->fields['ID'] == substr($_SESSION['cod_local'],2,3)*1) and ($Rs_mcpo->fields['ID0'] == substr($_SESSION['cod_local'],6,3)*1))	//Si hay local Y mcpio pertenece al pais Y dpto.
			{	((substr($_SESSION['cod_local'],2,3)*1)."-".(substr($_SESSION['cod_local'],10,3)*1) == $Rs_mcpo->fields['ID1'])? $s = " selected='selected'" : $s = "";
				echo "<option".$s." value='".$Rs_mcpo->fields['ID1']."'>".$Rs_mcpo->fields['NOMBRE']."</option>";
			}
			$Rs_mcpo->MoveNext();
		}
		echo "</SELECT>";
		$Rs_mcpo->Move(0);
	?> 
		</td>
</tr>
<?php 	
// if ($usua_perm_destin == '1') {  ?>
		<tr align="center" > 
			<td colspan="7"  CLASS=grisCCCCCC >
				<select name="tagregar" class="select">
					<option value='0'>CIUDADANO </option>
					<option value='2'>EMPRESA </option>
				</select> 
				<?php  if($dependencia == 409 and $codusuario==1) {  // cambiar 409 por el código de archivo y correspondencia?>
				<input type='SUBMIT' name='modificar' value='MODIFICAR' class="botones" onclick="return verif_data();">
				<?php  }  ?>				
				<input type='SUBMIT' name='agregar' value='AGREGAR' class="botones" onclick="return verif_data();">
			</td> 
		</tr>
<?php // }  ?>

  </tbody>
</table>
<?php

if(!$formulario)
{
?>
</form>
<?php
}
?>
<center><input type='button' value='Cerrar' class="btn btn-primary" onclick='window.close()'></center>
</body>
</html>
