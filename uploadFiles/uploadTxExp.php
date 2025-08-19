<?
session_start();
ini_set('display_errors',0);
/*
 * Lista Subseries documentales
 * @autor Jairo Losada Correlibre/Supersolidaria/Infometika
 * @fecha 2009/06 Modificacion Variables Globales.
 * @modificacion Se incluyen aSociacion de anexos
 */
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$krd = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc    = $_SESSION["usua_doc"];
$codusuario  = $_SESSION["codusuario"];
$CONTENT_PATH=$_SESSION["CONTENT_PATH"];
$digitos_dependencia =  $_SESSION["digitosDependencia"];
$ruta_raiz   = "..";
/**
 * Retorna la cantidad de bytes de una expresion como 7M, 4G u 8K.
 *
 * @param char $var
 * @return numeric
 */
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

/*  REALIZAR TRANSACCIONES
 *  Este archivo realiza las transacciones de radicados en Orfeo.
 */
?>
<html>
<head>
<title>Realizar Transaccion - Orfeo </title>
 <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
</head>
<?
/**
  * Inclusi/dbon de archivos para utilizar la libreria ADODB
  *
  */
   include_once "$ruta_raiz/include/db/ConnectionHandler.php";
   $db = new ConnectionHandler("$ruta_raiz");

//  $db->conn->debug = true;
 /*
	* Genreamos el encabezado que envia las variable a la paginas siguientes.
	* Por problemas en las sesiones enviamos el usuario.
	* @$encabezado  Incluye las variables que deben enviarse a la singuiente pagina.
	* @$linkPagina  Link en caso de recarga de esta pagina.
	*/
	$encabezado = "".session_name()."=".session_id()."&krd=$krd&depeBuscada=$depeBuscada&filtroSelect=$filtroSelect&tpAnulacion=$tpAnulacion";

/*  FILTRO DE DATOS
 *  @$setFiltroSelect  Contiene los valores digitados por el usuario separados por coma.
 *  @$filtroSelect Si SetfiltoSelect contiene algunvalor la siguiente rutina realiza el arreglo de la condicion para la consulta a la base de datos y lo almacena en whereFiltro.
 *  @$whereFiltro  Si filtroSelect trae valor la rutina del where para este filtro es almacenado aqui.
 *
 */
if($checkValue)
{
	$num = count($checkValue);
	$i = 0;
	while ($i < $num)
	{
		$record_id = key($checkValue);
		$setFiltroSelect .= $record_id ;
		$radicadosSel[] = $record_id;
		if($i<=($num-2))
		{
			$setFiltroSelect .= ",";
		}
  	next($checkValue);
	$i++;
	}
	if ($radicadosSel)
	{
		$whereFiltro = " and b.radi_nume_radi in($setFiltroSelect)";
	}
}
 if($setFiltroSelect)
 {
		$filtroSelect = $setFiltroSelect;
 }

if($asocImgAnexo!="") $causaAccion = $asocImgAnexo;
  else $causaAccion = $asocImgRad;

if($asocImgRad){
	 $classTr = "aler alert-success";
	}else{
	 $classTr = "alert alert-block alert-info";
}
?>
<body>
<br>
<?
/**
 * Aqui se intenta subir el archivo al sitio original
 *
 */
$ruta_raiz = "..";
include ("$ruta_raiz/include/upload/upload_class.php"); //classes is the map where the class file is stored (one above the root)
$max_size = return_bytes(ini_get('upload_max_filesize')); // the max. size for uploading
$my_upload = new file_upload;
$my_upload->language="es";
$my_upload->upload_dir = $CONTENT_PATH."tmp/"; // "files" is the folder for the uploaded files (you have to create this folder)
$my_upload->extensions = array(".tif",".tiff",".jpeg", ".pdf", ".jpg", ".odt", ".html",".doc",".xls",".docx",".xlsx", ".gif",".htm",".png",".svg",".pptx",".ppt",".odp",".csv",".txt",".zip",".rar",".xml"); // specify the allowed extensions here
//$my_upload->extensions = "de"; // use this to switch the messages into an other language (translate first!!!)
$my_upload->max_length_filename = 200; // change this value to fit your field length in your database (standard 100)
$my_upload->rename_file = true;

if(isset($_POST['Realizar'])) {
	$tmpFile = strtolower(trim($_FILES['upload']['name']));

	//Trick to remove leading zeros from dependencia for the upload dir
	//$depe_dir = ltrim(substr($valRadio,4,$_SESSION['digitosDependencia']),'0'); *ACA SE DEBE MODIFICAR*
	$depe_dir = ltrim(substr($valRadio,4,$digitos_dependencia),'0');
	$uploadDir = $CONTENT_PATH.substr($valRadio,0,4)."/".$depe_dir."/exp/";
	$ext =  array_pop(explode(".",$tmpFile));
	$sql = "select max(anex_numero) from anexos_expediente where anex_exp_nume = '$valRadio'";
	$rs = $db->conn->Execute($sql);
	if(!$rs->fields["MAX"]){
		$numero = 1;
		$name = $valRadio.str_pad($numero,4,"0",STR_PAD_LEFT);
	}else{
		$numero = $rs->fields["MAX"]+1;
		$name = $valRadio.str_pad($numero,4,"0",STR_PAD_LEFT);

	}
	$sqlExt = "select anex_tipo_codi tipo from anexos_tipo where anex_tipo_ext ilike ('%$ext%') limit 1";
	$rsExt = $db->conn->Execute($sqlExt);
	if (!$rsExt->fields["TIPO"]){
		$anex_tipo = 0;
	}else{
		$anex_tipo = $rsExt->fields["TIPO"];
	}
	$newFile = $name;
	$fileGrb = substr($valRadio,0,4)."/".$depe_dir."/exp/$name".".".$ext;
	$nomArch = "$newFile.$ext";
	$fileGrb = strtolower($fileGrb);
  	$my_upload->the_file = $_FILES['upload']['name'];
	$my_upload->upload_dir = $uploadDir;
	$my_upload->the_temp_file = $_FILES['upload']['tmp_name'];
	$my_upload->http_error = $_FILES['upload']['error'];
	$my_upload->replace = (isset($_POST['replace'])) ? $_POST['replace'] : "n"; // because only a checked checkboxes is true
	$my_upload->do_filename_check = (isset($_POST['check'])) ? $_POST['check'] : "n"; // use this boolean to check for a valid filename
	if ($my_upload->upload($newFile)) {
		// new name is an additional filename information, use this to rename the uploaded file
		$full_path = $my_upload->upload_dir.$my_upload->file_copy;
		$info = $my_upload->get_uploaded_file_info($full_path);
		// ... or do something like insert the filename to the database
		$img_hash=hash_file('sha256',$full_path);

	}else{
		die("<table class='table table-bordered'><tr><td class=titulosError>Ocurrio un Error la Fila no fue cargada Correctamente <p>".$my_upload->show_error_string()."<br><blockquote>".nl2br($info)."</blockquote></td></tr></table>");
	}
}
?>
<table cellspace=2 WIDTH=60% id=tb_general align="left" class="table table-bordered ">
<tr>
	<td colspan="2" class="<?=$classTr?>"><b><CENTER>ACCION REQUERIDA --> <?=$causaAccion ?></CENTER></b></td>
</tr>
<tr>
	<td align="right" bgcolor="#CCCCCC" height="25" class="titulos2">EXPEDIENTES INVOLUCRADOS :
	</td>
<td  width="65%" height="25" class="listado2_no_identa"><?=$valRadio?>
</td>
</tr>
<tr>
<td align="right" bgcolor="#CCCCCC" height="25" class="titulos2">Datos Fila Asociada :
</td>
<td  width="65%" height="25" class="listado2_no_identa">
<?=$info?>
</td>
</tr>
<tr>
<td align="right" bgcolor="#CCCCCC" height="25" class="titulos2">FECHA Y HORA :
</td>
<td  width="65%" height="25" class="listado2_no_identa">
<?=date("m-d-Y  H:i:s")?>
</td>
</tr>
<tr>
<td align="right" bgcolor="#CCCCCC" height="25" class="titulos2">USUARIO ORIGEN:
</td>
<td  width="65%" height="25" class="listado2_no_identa">
<?=$_SESSION['usua_nomb']?>
</td>
</tr>
<tr>
<td align="right" bgcolor="#CCCCCC" height="25" class="titulos2">DEPENDENCIA ORIGEN:
</td>
<td  width="65%" height="25" class="listado2_no_identa">
<?=$_SESSION['depe_nomb']?>
</td>
</tr>
</table>
<table class="borde_tab">
<tr><td class="titulosError">
<?
  // Si son anexos....
$sql = "insert into anexos_expediente (	anex_exp_nume,
					anex_codigo,
					anex_numero,
					anex_nomb_archivo,
					anex_tipo,
					anex_tamano,
					anex_solo_lect,
					anex_desc,
					anex_borrado,
					anex_usudoc_creador,
					anex_depe_creador,
					anex_fech_anex,
					anex_hash)
	values (	'$valRadio',
			'$name',
			$numero,
			'$nomArch',
			$anex_tipo,
			{$_FILES['upload']['size']},
			0,
			'{$_POST['observa']}',
			0,
			'{$_SESSION['usua_doc']}',
			{$_SESSION['dependencia']},
			now(),
			'$img_hash')";
$rs = $db->conn->Execute($sql);
$Isql = "insert into sgd_hfld_histflujodoc (	sgd_fexp_codigo,
						sgd_hfld_fech,
						sgd_exp_numero,
						usua_doc,
						usua_codi,
						depe_codi,
						sgd_ttr_codigo,
						sgd_hfld_observa)
	values (0,
		now(),
		'$valRadio',
		'{$_SESSION['usua_doc']}',
		{$_SESSION['codusuario']},
		{$_SESSION['dependencia']},
		91,
		'Anexar Documento a Expediente')";
$rsHist = $db->conn->Execute($Isql);
	
?>
</td></tr>
</table>
</form>
</body>
</html>
