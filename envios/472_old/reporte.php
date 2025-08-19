<?php
//error_reporting(E_ALL);
//ini_set('display_errors', '1');
session_start();
if (empty($_SESSION["krd"])) {
    if (empty($_REQUEST["krd"])) {
        header('Location: ../../login.php');
    }
    include "../../rec_session.php";
}
$ruta_raiz = "../../";
$fecha = date("Ymdhis");

$_SESSION["idFormulario"] = sha1(microtime(true) . mt_rand(10000, 90000));

include "$ruta_raiz/config.php";
include_once( "$ruta_raiz/include/db/ConnectionHandler.php" );
$db = new ConnectionHandler( "$ruta_raiz" );

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<title>.:.Reporte certificados 472.:.</title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<!--Deshabilitar modo de compatiblidad de Internet Explorer-->

<link rel="stylesheet" href="../../estilos/bootstrap.min.css"
	type="text/css" />
<link rel="stylesheet"
	href="../../estilos/CRA.bootstrap.min.css?jashd=<?php echo date("ymdhmi")?>"
	type="text/css" />

<!-- CSS -->
<link href="../../estilos/jquery-ui.css" rel="stylesheet">
	
	<!-- Bootstrap core CSS -->
	<link href="../../estilos/bootstrap.min.css" rel="stylesheet" />
	<link
		href="../../estilos/bootstrap-chosen.css?sdf=<?php echo date("ymdhis")?>"
		rel="stylesheet" />
	<link href="../../estilos/bootstrap-dialog.css" rel="stylesheet" />


	<!-- IE10 viewport hack for Surface/desktop Windows 8 bug -->


	<link href="../../estilos/ie10-viewport-bug-workaround.css"
		rel="stylesheet" />

	<!-- Custom styles for this template -->
	<link href="../../estilos/dashboard.css" rel="stylesheet" />

	</script>
	
	<style>
		table.negro {
		  font-family: arial, sans-serif;
		  border-collapse: collapse;
		  border: 1px solid #000000;
		}

		table.gris {
		  font-family: arial, sans-serif;
		  border-collapse: collapse;
		  border: 1px solid #999999;
		}

		table.gris td, th {
		  border: 1px solid #dddddd;
		  text-align: left;
		  padding: 8px;
		}

		table.gris tr:nth-child(even) {
		  background-color: #dddddd;
		}
	</style>

<?php
	
?>

</head>
<body>
	<div class="panel panel-primary">
		<div class="panel-heading">
			<h3>Reporte general</h3>
		</div>
		<form id="reporte" class="" autocomplete="off"
					enctype="multipart/form-data" method="post" action="reporte.php" name="reporte" >
			<div class="row form-group">
				<table>
					<tr>
					  <td>
					  </td>
					  <td>
						<label for="txtFechaInicio">&nbsp;&nbsp;&nbsp;&nbsp;Fecha Inicio*
						</label>
					  </td>
					  <td>
						<input class="form-control obligatorio" value=""
							maxlength="150" title="Debe Dilígenciar fecha de Inicio, el campo es obligatorio"
							minlenght="3" name="txtFechaInicio" tabindex="4"
							id="txtFechaInicio" type="date" required/>
					  </td>
					</tr>
					<tr>
					  <td>
					  </td>
					  <td>
						<label for="txtFechaFin">&nbsp;&nbsp;&nbsp;&nbsp;Fecha Fin*
						</label>
					  </td>
					  <td>
						<input class="form-control obligatorio" value=""
							maxlength="150" title="Debe Dilígenciar fecha de Finalizado, el campo es obligatorio"
							minlenght="3" name="txtFechaFin" tabindex="4"
							id="txtFechaFin" type="date" required/>
					  </td>
					</tr>
					<tr>
					  <td colspan="3">
					  	<input type="submit" name="ingresar">
					  </td>
					  
					</tr>
				</table>
			</div>
			<div class="panel-body">
				<table >
					<?php
						$txtFechaInicio = $_POST['txtFechaInicio'];
						$txtFechaFin = $_POST['txtFechaFin'];
						$fechaInicio=$db->conn->DBTimeStamp($txtFechaInicio);
						$fechaFin=$db->conn->DBTimeStamp($txtFechaFin);
						$fechaFin=str_replace("'", "", "$fechaFin");
						$fechaFin="'".$fechaFin." 23:59:59'";

						if($txtFechaInicio && $txtFechaFin){
						?>
							<table  class='gris' >
                                      <thead>
                                        <tr>
                                          <th>USUARIO</th>
                                          <th>FECHA</th>
                                          <th>RADICADO</th>
                                          <th>ESTADO</th>
                                          <th>ID CERTIFICADO ENVIO</th>
                                          <th>Estado Certificado Envío</th>
                                          <th>DESTINO</th>
                                          <th>ASUNTO</th>
                                          <th>ID CERTIFICADO APERTURA</th>
                                          <th>Estado Certificado apertura</th>
                                        </tr>
                                      </thead>
                                      <tbody>

						<?php
							$sql = "SELECT usuario AS USUARIO, fecha AS FECHA, radicado AS RADICADO,ok AS OK , 
										   idcertificadoentrega AS IDENTRGA, estadocertificadoentrega AS ESTADOENTREGA, 
										   mailto AS MAILTO, asunto AS ASUNTO, idcertificadoapertura AS IDAPERTURA, 
										   estadocertificadoapertura AS ESTADOAPERTURA
									FROM auditoria_certificados
									WHERE fecha >=".$fechaInicio." AND fecha <=".$fechaFin;

							$rs=$db->query($sql);
							while (! $rs->EOF) {
								echo "<tr>
										<td>".$rs->fields['USUARIO']."</td>
										<td>".$rs->fields['FECHA']."</td>
										<td>".$rs->fields["RADICADO"]."</td>
										<td>".$rs->fields["OK"]."</td>
										<td>".$rs->fields["IDENTRGA"]."</td>
										<td>".$rs->fields["ESTADOENTREGA"]."</td>
										<td>".$rs->fields["MAILTO"]."</td>
										<td>".$rs->fields["ASUNTO"]."</td>
										<td>".$rs->fields["IDAPERTURA"]."</td>
										<td>".$rs->fields["ESTADOAPERTURA"]."</td>
									  </tr>";
								$rs->MoveNext ();
							}
						}
					?>
					</tbody>
				</table>
			</div>
		</form>
	</div>
</body>
</html>

