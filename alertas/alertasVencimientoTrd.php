<?php
$krd            = $_SESSION["krd"];
$dependencia    = $_SESSION["dependencia"];
$usua_doc       = $_SESSION["usua_doc"];
$codusuario     = $_SESSION["codusuario"];
if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");


//ini_set("display_errors",1);

 //$ruta_raiz = "/var/www/html/orfeo47";
 $ruta_raiz = "..";
 include_once    ("$ruta_raiz/include/db/ConnectionHandler.php");


$db = new ConnectionHandler($ruta_raiz);

$iSql = "select sgd_srd_descrip nombre,
		to_char(sgd_srd_fechfin,'YYYY-MM-DD') fecha_fin,
		date_part('days',sgd_srd_fechfin-current_date) diasVencimiento
	from	sgd_srd_seriesrd
	where	sgd_srd_estado = 1
		and date_part('days',sgd_srd_fechfin-current_date) <= 5";
$rs=$db->conn->query($iSql);
$tableSeries = "<table class = 'table table-bordered table-hover dataTable no-footer smart-form'>
		<tbody>
		<tr style='background-color:#BFC9CA;'>
			<th colspan='3'>Series por vencer</th>
		</tr>
		<tr style='background-color:#EAEDED;font-size:10px;'>
			<th class='sorting'>Nombre</th>
			<th>Fecha Vencimiento</th>
			<th>Dias Termino</th>
		</tr>";
while (!$rs->EOF) {//ESTE ES EL WHILE
	$tableSeries .= "<tr style='font-size:10px;'>
				<td>{$rs->fields['NOMBRE']}</td>
				<td>{$rs->fields['FECHA_FIN']}</td>
				<td>{$rs->fields['DIASVENCIMIENTO']}</td>
			</tr>";
	$rs->MoveNext();
}//FIN DEL WHILE
$tableSeries .= "</tbody>
		</table>";

$sql = "select 	sgd_sbrd_descrip nombre,
		to_char(sgd_sbrd_fechfin,'YYYY-MM-DD') fecha_fin,
		date_part('days',sgd_sbrd_fechfin-current_date) diasVencimiento
	from	sgd_sbrd_subserierd
	where	sgd_sbrd_estado = 1
		and date_part('days',sgd_sbrd_fechfin-current_date) <= 100000";
$rs=$db->conn->query($sql);
$tableSubSeries = "<table class = 'table table-bordered table-hover dataTable no-footer smart-form'>
		<tbody>
		<tr style='background-color:#BFC9CA;'>
			<th colspan='3'>SubSeries por vencer</th>
		</tr>
		<tr style='background-color:#EAEDED;font-size:10px;'>
			<th>Nombre</th>
			<th>Fecha Vencimiento</th>
			<th>Dias Termino</th>
		</tr>";
while (!$rs->EOF) {//ESTE ES EL WHILE
	$tableSubSeries .= "<tr style='font-size:10px;'>
				<td>{$rs->fields['NOMBRE']}</td>
				<td>{$rs->fields['FECHA_FIN']}</td>
				<td>{$rs->fields['DIASVENCIMIENTO']}</td>
			</tr>";
	$rs->MoveNext();
}//FIN DEL WHILE
$tableSubSeries .= "</tbody>
		</table>";
			















































?>
