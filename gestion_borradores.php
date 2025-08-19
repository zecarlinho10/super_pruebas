<?php
session_start();
error_reporting(0);

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
$krdOld = $krd;
$carpetaOld = $carpeta;
$tipoCarpOld = $tipo_carp;

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

$krd = $_SESSION["krd"];


$dependencia = $_SESSION["dependencia"];
$depe_codi_territorial = $_SESSION['depe_codi_territorial'];
$usua_doc = $_SESSION["usua_doc"];
$usua_nomb =  $_SESSION["usua_nomb"];
$codusuario = $_SESSION["codusuario"];
$tpNumRad = $_SESSION["tpNumRad"];
$tpPerRad = $_SESSION["tpPerRad"];
$tpDescRad = $_SESSION["tpDescRad"];
$tpDepeRad = $_SESSION["tpDepeRad"];
$digitosDependencia  = $_SESSION["digitosDependencia"];
$nomcarpeta = "Borradores";
if (!$krd) $krd = $krdOsld;
$ruta_raiz = ".";

if ($ayuda) {
?>
	<script>
		window.open('borradores/ayuda.php', 'nuevaVentana', 'top=360, width=560, height=440, left=240, scrollbars=yes')
	</script> <?php

			}

			require_once("$ruta_raiz/include/db/ConnectionHandler.php");
			if (!$carpeta) $carpeta = $carpetaOld;
			error_reporting(7);
			$db = new ConnectionHandler($ruta_raiz);
			// $db->conn->debug = true;
			$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
			$arreglo = "";
			$self = $_SERVER['PHP_SELF'];  // Obtenemos la p�gina en la que nos encontramos
			$pagPadre = end(explode("/", $self));
			if ($pagPadre == "cuerpoBorrador.php")  header("refresh:120; url=$self");  // Refrescamos cada 120 segundos
				?>
<html>

<head>
	<title>..::
		<?$entidad?> - OrfeoGpl Correlibre ::..
	</title>

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" media="screen" rel="shortcut icon" href="$ruta_raiz/img/favicon.png">
	<!-- Bootstrap core CSS -->
	<link rel="stylesheet" type="text/css" media="screen" href="./estilos/bootstrap.min.css">
	<!-- font-awesome CSS -->
	<link rel="stylesheet" type="text/css" media="screen" href="./estilos/font-awesome.css">
	<!-- Bootstrap core CSS -->
	<link rel="stylesheet" type="text/css" media="screen" href="./estilos/font-awesome.min.css">
	<link rel="stylesheet" type="text/css" media="screen" href="./estilos/smartadmin-production.css">
	<link rel="stylesheet" type="text/css" media="screen" href="./estilos/smartadmin-skins.css">
	<link rel="stylesheet" type="text/css" media="screen" href="./estilos/siim_temp.css">
	<link rel="stylesheet" type="text/css" media="screen" href="./estilos/lockscreen.css">
	<link rel="stylesheet" type="text/css" media="screen" href="./estilos/uploadfile.css">
	<link rel="stylesheet" type="text/css" media="screen" href="./estilos/theme.default_tablesort.css">







	<link rel="stylesheet" type="text/css" href="./estilos/fonts-min.css">
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

	<script type="text/javascript" src="js/plugin/sweetalert/sweetalert2.all.min.js"></script>


	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.24/datatables.min.css" />
	<script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.24/datatables.min.js"></script>

	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>

	<script>
		if (typeof jQuery === "undefined") {
			var script = document.createElement('script');
			script.src = 'https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js';
			script.type = 'text/javascript';
			document.getElementsByTagName('head')[0].appendChild(script);
		}

		function verRevisados(documento) {
			nombreventana = "verRev";
			//url="<?= $ruta_raiz ?>/borradores/verRevisados.php?arreglo=" + documento +"&<?= "&krd=$krd&" . session_name() . "=" . trim(session_id()) ?>";
			url = "<?= $ruta_raiz ?>/borradores/verDetalleRev.php?arreglo=" + documento + "&todosDet=" + 1 + "&<?= "&krd=$krd&" . session_name() . "=" . trim(session_id()) ?>";
			window.open(url, nombreventana, 'top=50,left=50,height=350,width=700,scrollbars=yes,resizable=yes');
			return;
		}

		function window_onload() {
			document.getElementById('depsel8').style.display = 'none';
		}

		function enviarVerB() {
			window.open("borradores/gestion_borradoresBorrados.php", "MIS BORRADORES BORRADOS", "height=400,width=1000,scrollbars=yes,top=300,left=100");
		}


		$(document).ready(function() {

			let table = $("#tabla_data").DataTable({
				dom: 'lrtip',
				"bLengthChange": false,
				ordering: false,
				"paging": false


			});



			$("#buscar").on('keyup', function() {
				table.search(this.value).draw();
			});


		});



		function selectDate() {
			let elements = [];
			let fechaInicial = $('#fecha_inicial').val();
			let fechaFinal = $('#fecha_final').val();
			elements = document.form2.elements;

			for (var element of elements) {
				let data = element.dataset.fecha_crea;
				let fecha_creacion = new Date(data);
				let dateInicial = new Date(fechaInicial);
				let dateFinal = new Date(fechaFinal);
				if (fecha_creacion >= dateInicial && fecha_creacion <= dateFinal) {
					element.checked = true;
					enviarB();
				}





			}


			/*for(i=0; i< elements.length;i++){
				let data=elements[i].dataset.fecha_crea;
				console.log(elements[i].dataset);
			    let fecha_creacion= new Date(data);
				
				
			}*/


			//	console.log(data);				
			//	let fecha_creacion= new Date(data);
			//	console.log(fecha_creacion >= new Date(fechaInicial) && fecha_creacion <= new Date(fechaFinal));
			//	if(fecha_creacion >= new Date(fechaInicial) && fecha_creacion <= new Date(fechaFinal)){
			//		  document.form2.elements[i].checked=true;
			//		  enviarB();
			//document.form2.estado.value="BORRADO";


			//	}
			//}


		}



		// funcion para seleccionar todos los elementos de la tabla
		function selectAll() {

			for (i = 3; i < document.form2.elements.length; i++) {
				document.form2.elements[i].checked = true;
			}

		}


		function unSelect() {

			for (i = 3; i < document.form2.elements.length; i++) {
				document.form2.elements[i].checked = false;
			}

		}

		//funcion para balidad los borradores a borrar revisar la logica esta en ajax_deleteAllBorradores.php

		function enviarB() {
			sw = 0;
			let listString = " ";
			document.form2.listado.value = "";
			listaBorrados = [];
			for (i = 3; i < document.form2.elements.length; i++)
				if (document.form2.elements[i].checked) {
					document.form2.listado.value = document.form2.listado.value + "," + document.form2.elements[i].value;
					sw = 1;

					document.form2.estado.value = "BORRADO";

					if (+document.form2.elements[i].value) {
						listString = listString + document.form2.elements[i].value + '<br>';
					}

				}
			if (sw == 0) {
				Swal.fire({
					title: 'Eliminar Borradores por Fecha',
					html: `<form id="form_date" >
			<label for="fecha_inicial">Fecha Inicial</label><br>
				<input type=date name=fecha_inicial id="fecha_inicial" valign="middle" class="btn btn-success" placeholder="DD/MM/YYYY" data-date-format="YYYY-MM-DD"><br>
				<label for="fecha_final">Fecha Final</label><br>
				<input type=date name=fecha_final id="fecha_final" valign="middle" class="btn btn-success" placeholder="DD/MM/YYYY" data-date-format="YYYY-MM-DD"><br>				
				</form>`,

					preConfirm: () => {
						selectDate();
					}
				})
				return;
			}
			Swal.fire({
				title: 'Seguro desea Eliminar estos Borradores',
				confirmButtonText: 'Eliminar',
				html: `${listString}`,
				focusConfirm: false,
				preConfirm: () => {
					document.form2.submit();
				}
			})
		}



		function enviarFirmar() {
			sw = 0;
			var lista_borrador = '';
			document.form2.listado.value = "";
			for (i = 3; i < document.form2.elements.length; i++)
				if (document.form2.elements[i].checked) {

					document.form2.listado.value = document.form2.listado.value + "," + document.form2.elements[i].value;
					sw = 1;
					lista_borrador = lista_borrador + document.form2.elements[i].value + ',';
					// document.form2.estado.value="BORRADO";
				}
			if (sw == 0) {
				Swal.fire({
					icon: 'error',

					text: 'Seleccione al menos un borrador',

				})
				return;
			}

			Swal.fire({
				title: 'Firmar Borradores',
				html: `<input type="password" id="password" class="swal2-input" placeholder="Password">`,
				confirmButtonText: 'Firmar',
				focusConfirm: false,
				showLoaderOnConfirm: true,

				preConfirm: () => {

					const password = Swal.getPopup().querySelector('#password').value
					if (!password) {
						Swal.showValidationMessage(`Por favor, ingrese contraseña.`)
					}
					return $.ajax({
						type: "POST",
						url: "borradores/ajax_firmarBorrador_multiple_mecanica.php",
						data: {
							lista_borrador: lista_borrador,
							clave: password
						},
						success: function(data) {

							data = JSON.parse(data);
							return data
						}
					});




				},
				allowOutsideClick: () => !Swal.isLoading()
			}).then((result) => {
				let a = JSON.parse(result.value);

				b = '';
				a.borradores.forEach(
					element => b = b + element.borrador + ' - ' + element.estado + '<br>'
				);

				Swal.fire({
					title: `${a.mensaje}`,
					html: `${b}`
				}).then(function() {
					location.reload();
				})
			})
		}



		function enviarRE() {
			sw = 0;
			for (i = 3; i < document.form2.elements.length; i++)
				if (document.form2.elements[i].checked) {
					sw = 1;
					window.location = 'genarchivo_en_linea.php?numrad=' + document.form2.elements[i].value;

				}
			if (sw == 0) {
				alert("Debe seleccionar un numero de borrador");
				return;
			}
		}


		function selectDepe() {

			let dependencia = $("#depe_select").val();
			if (dependencia != "") {
				$.ajax({
					type: "POST",
					url: "borradores/ajax_depUser.php",
					data: {
						dependencia: dependencia
					},
					success: function(data) {
						$("#usuarios_select").empty();
						$("#usuariosSelect").removeAttr("hidden");
						let usuarios = JSON.parse(data);
						$("#usuarios_select").append(`<option value="">Seleccione un usuario...</option>`);
						for (let usuario of usuarios) {

							let select = `
							<option value="${usuario.USUA_CODI}">${usuario.USUA_LOGIN}</option>
							`

							$("#usuarios_select").append(select);

						}
					}

				})


			} else {
				$("#BuscarAvanzada").r("disabled");

			}



		}

		function verBoton() {
			console.log("hola");
			$("#BuscarAvanzada").removeAttr("disabled");


		}
	</script>
	<script>
		<?php
		include "libjs.php";
		?>
	</script>


	<style>
		.md-green {
			color: #2FCA10;
		}

		.md-blue {
			color: #0023ff;
			font-size: '32px';
		}

		.md-black {
			color: #000000;
		}

		.md-purple {
			color: #900C3F;
		}

		.md-32 {
			font-size: 32px;
		}
	</style>

</head>

<body topmargin="0" onLoad="setupDescriptions();window_onload();">
	<?php
	include_once "$ruta_raiz/tx/verLinkArchivo.php";
	$verLinkArchivo = new verLinkArchivo($db);
	$imagen = "flechadesc.gif";
	$krd = strtoupper($krd);
	$check = 1;

	$encabezado = "arreglo=$arreglo&carpeta=$carpeta&checkValue=$checkValue&asunto=$asunto";
	?>

	<div class="col-xs-12 col-sm-7 col-md-7 col-lg-4">
		<?php
		if (!$verrad) {
		?>

			<!-- <i class="glyphicon glyphicon-inbox"></i> Gestión Borradores</h1> -->

			<h1 class="page-title txt-color-blueDark"><i class="material-icons md-32 ">inventory</i> Gestión Borradores</h1>

		<?php
		} else {
		?>
			<h1 class="page-title txt-color-blueDark">
				<h3>Documentos asociados / respuesta (En borrador)</h3>


			<?php

		}
			?>
	</div>

	<table width="100%" align="center" cellspacing="0" cellpadding="0">
		<tr>
			<td></td>
		</tr>
	</table>
	<?php
	$imagen = "img_flecha_sort.gif";
	$row = array();
	echo "<input type=hidden name=sesion value=" . md5($krd) . "> ";
	echo "<input type=hidden name=krd value=$krd>";
	echo "<input type=hidden name=carpeta value=$carpeta>";
	?>

	<form name=form2 action='gestion_borradores.php?<?= $encabezado ?>&observacion=<?= $observacion ?>&arreglo=<?= $arreglo ?>&N=<?= $N ?>&asunto=<?= $asunto ?>' method=post>
		<table width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
			<tr>
				<?php
				$ubicImg = $ruta_raiz . "/iconos/refrescar.png";
				$vActualizar = "<a href='javascript:;' onclick='submit();'>
				<img src='$ubicImg' name='Image10' width='20' height='20' border=0 alt='Actualizar pagina' title='Actualizar'></a>";
				?>
				<?php
				if (!$verrad) {
				?>
					<td align="left" width="3%"> <span class='vinculos'><?= $vActualizar ?> </span> </td>
					<td align="left" width="10%">
						<a href='' target='mainFrame' onClick="enviarVerB();">Ver borrados</a>
					</td>
				<?php
				}
				?>
				<td align="right">

					<input type=button value="Borrar" name=Borrar valign="middle" class="btn btn-primary" onClick="enviarB();">
					<!-- <input type=button value="Firmar" name=Borrar valign="middle" class="btn btn-success" onClick="enviarFirmar();"> -->
					<input type="hidden" name="observacion" value="$observacion" />
					<input type="hidden" name="arreglo" value="$arreglo" />
					<input type="hidden" name="checkValue" value="$checkValue" />
					<input type="hidden" name="asunto" value="$asunto" />
					<input type="hidden" name="nomcarpeta" value=<?= $nomcarpeta ?> />
					<?php
					/* Borra los borradores seleccionados */
					if (isset($_POST['checkValue'])) {
						$arreglo .= $_POST['checkValue'];
						if ($estado == "BORRADO") {
							$documentos = explode(",", $listado);
							$numD = count($documentos);
							for ($i = 0; $i < $numD; $i++) {
								$isqlU = "UPDATE sgd_borr_borrador SET borr_borrado = 1";
								$whereDoc = "";
								if (strlen($documentos[$i]) == 14) {
									$arreglo = $documentos[$i];
									$whereDoc .= "BORR_NUME_BORR = $arreglo";
									if ($krd == 'TODOSLOSBORRADORES') $isqlU .= " WHERE (" . $whereDoc . " )";
									else $isqlU .= " WHERE (" . $whereDoc . ")"; //AND BORR_DEPE_CREA = $dependencia) AND BORR_USUA_CREA = $codusuario";
									$rsU = $db->conn->query($isqlU);
									$isqlU = "SELECT BORR_NUME_BORR, BORR_PATH_BORR FROM sgd_borr_borrador
												WHERE BORR_NUME_BORR = $arreglo AND borr_borrado = 1";
									$rsU = $db->conn->query($isqlU);
									if ($rsU->fields["BORR_NUME_BORR"] == $arreglo) {
										$ano = substr($arreglo, 0, 4);
										$ruta = $rsU->fields["BORR_PATH_BORR"];
										$dir = "./bodega/" . $ruta;
										if (file_exists($dir)) {
											if (unlink($dir)) {
												$isqlU = "SELECT ANEX_CODIGO, ANEX_TIPO, ANEX_TIPO_EXT FROM ANEXOS_BORRADOR, ANEXOS_TIPO T
												WHERE BORR_NUME_BORR = $arreglo AND ANEX_TIPO = T.ANEX_TIPO_CODI";
												$rsU = $db->conn->query($isqlU);
												while (!$rsU->EOF) {
													$anexo = $rsU->fields["ANEX_CODIGO"];
													$secuencia = substr($anexo, 14, 4);
													$extension = $rsU->fields["ANEX_TIPO_EXT"];
													$archivo = $arreglo . "_" . $secuencia . "." . $extension;
													$depenborr = ltrim(substr($anexo, 4, $digitosDependencia), "0");
													$dir = "./bodega/" . $ano . "/" . $depenborr . "/docs/" . $archivo;
													if (file_exists($dir)) {
														if (unlink($dir)) {
														}
													}
													$rsU->MoveNext();
												}  //while
												//echo "El archivo fue borrado";
											}
										} // file_exists
										//else
										//	echo "Este archivo no existe";
									}
								}  //  if strlen = 14
							}  //  for
						}
					}
					/* Fin Borra los borradores seleccionados */
					?>

					<input type=hidden name=estado value=$estado>
					<input type=hidden name=listado value=$listado>
				</td>
				<?php
				if (!$verrad) {
				?>
					<td align="right">
						<form id="form_date">
							<label for="buscar">Buscar</label>
							<input type=text name=buscar id="buscar">
						</form>
						<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#formularioBusqueda">Busqueda Avanzada</button>
						<input type=button value="limpiar" name=limpiar valign="middle" class="btn btn-success" onClick="unSelect();">
						<input type=button value="Seleccionar Todos" name=Borrar valign="middle" class="btn btn-primary" onClick="selectAll();">
					</td>

					<td align="right">
						<!-- <input type="button" value='Nuevo Borrador' name=Anexar valign='right' class="btn btn-success" onClick="window.location='./borradores/anexarBorrador.php?&radpadre=<?= $verrad ?>'"> -->
						<a href="cuerpoBorrador.php?<?= $phpsession ?>&ayuda=1">
							<!--<img src="<?= $ruta_raiz ?>/imagenes/internas/ayuda.jpg" name="Image1" width="63" height="30" border="0"  align="right" ></a>
				    -->
					</td>

					<!--Modal inicio-->


					<!-- Final Modal-->


				<?php
				}
				?>

			</tr>
			<tr>
				<td colspan="5">
					<?php
					if (strlen($orderNo) == 0) {
						$orderNo = '0';
						$order = 1;
					} else
						$order = $orderNo + 1;

					if ($orden_cambio == 1) {
						if (trim(strtoupper($orderTipo)) != "DESC")
							$orderTipo = "DESC";
						else
							$orderTipo = "ASC";
					}
					$sqlFecha = $db->conn->SQLDate("Y-m-d H:i A", "b.borr_fech_borr");
					$borra = "'BORRADO'";
					//$isql = 'SELECT substr(b.BORR_PATH_BORR,16,18) as "NUMDOCU",
					if ($verrad) $wRad = " and B.ANEX_RADI_NUME = $verrad ";
					$isql = 'SELECT b.BORR_NUME_BORR as "NUMDOCU",
						b.BORR_PATH_BORR as "HID_RADI_PATH",
					b.borr_asun_borr as asunto,' . $sqlFecha . ' as fecha_creacion, u.usua_login as creador, b.borr_desc_anex as anexos, b.borr_estado as estado,
					b.borr_obse as observacion, b.borr_num_destinos as destinos, cast(b.borr_nume_borr as char(14)) "CHK_CHKANULAR", borr_radicado, ANEX_RADI_NUME, BORR_TIPO_RAD
						FROM sgd_borr_borrador b, usuario u
						WHERE b.borr_depe_crea = u.depe_codi AND b.borr_usua_crea=u.usua_codi and  b.borr_borrado = 0 ' . $wRad . 'limit 100';



					if (isset($_POST['envioBusqueda'])) {
						$depeCode = $_POST['depe_select'];
						$usuario = $_POST['usuarios_select'];
						$fistdate = $_POST['firstdate'];
						$finallydate = $_POST['finallydate'];


						$isql = 'SELECT b.BORR_NUME_BORR as "NUMDOCU",
						b.BORR_PATH_BORR as "HID_RADI_PATH",
							b.borr_asun_borr as asunto, ' . $sqlFecha . ' as fecha_creacion, u.usua_login as creador, b.borr_desc_anex as anexos, b.borr_estado as estado,
					b.borr_obse as observacion, b.borr_num_destinos as destinos, cast(b.borr_nume_borr as char(14)) "CHK_CHKANULAR", borr_radicado, ANEX_RADI_NUME, BORR_TIPO_RAD
						FROM sgd_borr_borrador b, usuario u
						WHERE b.borr_depe_crea = u.depe_codi AND b.borr_usua_crea=u.usua_codi and  b.borr_depe_crea =' . $depeCode .  'AND b.borr_usua_crea=' . $usuario . 'AND b.borr_borrado = 0';
					}


					if ($krd == 'TODOSLOSBORRADORES') {
						$isql = 'SELECT b.BORR_NUME_BORR as "NUMDOCU",
                b.BORR_PATH_BORR        as "HID_RADI_PATH",
				b.borr_asun_borr as asunto, ' . $sqlFecha . ' as fecha_creacion, u.usua_login as creador, b.borr_desc_anex as anexos, b.borr_estado as estado,
				b.borr_obse as observacion, b.borr_num_destinos as destinos, to_char(b.borr_nume_borr) "CHK_CHKANULAR", borr_radicado, ANEX_RADI_NUME, BORR_TIPO_RAD
				FROM sgd_borr_borrador b, usuario u WHERE b.borr_depe_crea = u.depe_codi AND borr_usua_crea=u.usua_codi AND borr_borrado = 0 ' . $wRad . 'ORDER BY  BORR_FECH_BORR DESC';
					}

					?> <table cellspacing="3" WIDTH=100% class="table table-striped dataTable" id=tabla_data>
						<thead>
							<tr>
								<tH width='2%' align="center">#</tH>
								<tH width='10%' align="center">Numero Borrador</tH>
								<th width='10%'>Radicado</th>
								<tH width='15%' align="center">Asunto</tH>
								<tH width='6%' align="center">Revisar - Radicar</tH>
								<tH width='6%' align="center">Mi estado</tH>
								<tH width='7%' align="center">Fecha Creacion</tH>
								<tH width='5%' align="center">Creador</tH>
								<tH width='8%' align="center">Anexos</tH>
								<tH width='5%' align="center">Rev</tH>
								<tH width='6%' align="center">Destinos</tH>
								<tH width='6%' align="center">Modificar</tH>
								<tH width='3%' align="center">Adj</tH>
								<tH width='3%' align="center">Sel</tH>
								<tH width='3%' align="center">Padre</tH>
							</tr>
						</thead>
						<tbody>
							<?php
							//if (!$orden) $orden = 1;
							$rsR = $db->query($isql);
							$i = 1;
							$N = 1;

							while (!$rsR->EOF and $N <= 300) {
								$documento = trim($rsR->fields["NUMDOCU"]);
								$asunto =  trim($rsR->fields["ASUNTO"]);
								$fechaCreacion =  trim($rsR->fields["FECHA_CREACION"]);
								$creador =  trim($rsR->fields["CREADOR"]);
								$anexos =  trim($rsR->fields["ANEXOS"]);
								$estado =  trim($rsR->fields["ESTADO"]);
								$observacion = trim($rsR->fields["OBSERVACION"]);
								$destinos = trim($rsR->fields["DESTINOS"]);
								$radicado = trim($rsR->fields["BORR_RADICADO"]);
								$borr_path_borr = trim($rsR->fields["HID_RADI_PATH"]);
								$nombArchivo = strtolower(end(explode("/", $borr_path_borr)));
								$radPadre = $rsR->fields["ANEX_RADI_NUME"];
								$tpradic = $rsR->fields["BORR_TIPO_RAD"];
								$radicado = $rsR->fields["BORR_RADICADO"];

								if ($radPadre) {
									$titulo = "Rad Padre: " . $radPadre;
									$vPadre = $ruta_raiz . "/iconos/padre.png";
									$encabezado1 = "adodb_next_page=1";
									$imgPadre = "<a  href='verradicado.php?verrad=$radPadre&" . $encabezado1 . "' > <img src='$vPadre' name='Image1' width='20' height='20' border=0  title='$titulo'></a>";
								} else $imgPadre = "";

								$isqlE = "SELECT ESTADO_VOBO
        FROM SGD_FIRM_FIRMANTES
        WHERE anex_codigo = '$documento'
        and usua_doc = '" . $_SESSION["usua_doc"] . "'";
								$rsE = $db->query($isqlE);
								if ($rsE && !$rsE->EOF) {
									$miEstado = $rsE->fields["ESTADO_VOBO"];
									switch ($miEstado) {
										case 0:
											$letMiEstado = "PENDIENTE";
											break;
										case 1:
											$letMiEstado = "APROBADO";
											break;
										case 2:
											$letMiEstado = "RECHAZADO";
											break;
										default:
											$letMiEstado = "SIN DEFINIR";
									}
								}
								/****Revision de vistos buenos  ***/

								$isqlVobos = "SELECT count(*) as YOREVISO
      FROM SGD_FIRM_FIRMANTES
        WHERE anex_codigo = '$documento' and usua_doc = '" . $_SESSION["usua_doc"] . "'" . " AND TIPO_SOLICITUD IN(1,3)";
								$rsVobo = $db->query($isqlVobos);
								if ($rsVobo->fields["YOREVISO"] > 0) $yoReviso = true;
								else $yoReviso = false;

								$isqlVobos = "SELECT count(*) as totalVobos
      FROM SGD_FIRM_FIRMANTES
        WHERE anex_codigo = '$documento'
        AND TIPO_SOLICITUD IN(1,3)";
								$rsVobo = $db->query($isqlVobos);
								$totalVobos = $rsVobo->fields["TOTALVOBOS"];

								$isqlVoboPend = "SELECT count(estado_vobo) as pendientes
      FROM SGD_FIRM_FIRMANTES
        WHERE anex_codigo  = '$documento' and estado_vobo = 0
        AND TIPO_SOLICITUD IN(1,3)";
								$rsVobo = $db->query($isqlVoboPend);
								$totalPend = $rsVobo->fields["PENDIENTES"];
								//rechazados
								$isqlVoboRech = "SELECT count(estado_vobo) as rechazados
      FROM SGD_FIRM_FIRMANTES
        WHERE anex_codigo  = '$documento' and estado_vobo = 2
        AND TIPO_SOLICITUD IN(1,3)";
								$rsVobo = $db->query($isqlVoboRech);
								$totalRech = 0;
								$totalRech = $rsVobo->fields["RECHAZADOS"];
								//aprobados
								$isqlVoboApro = "SELECT count(estado_vobo) as APROBADOS
      FROM SGD_FIRM_FIRMANTES
        WHERE anex_codigo  = '$documento' and estado_vobo = 1
        AND TIPO_SOLICITUD IN(1,3)";
								$rsVobo = $db->query($isqlVoboApro);
								$totalApro = $rsVobo->fields["APROBADOS"];

								$yoActualRevis = true;
								$isql = "SELECT * FROM SGD_BORR_BORRADOR
        WHERE BORR_NUME_BORR = $documento
        -- AND BORR_TIPO_REVIS = 1";
								$rsT = $db->query($isql);

								if (!$rsT->EOF) {
									$isql = "SELECT * FROM SGD_FIRM_FIRMANTES
          WHERE anex_codigo = '$documento'
          AND TIPO_SOLICITUD IN(1,3) and estado_vobo <> 1
		  order by orden_revis";


									$rsOrden = $db->query($isql);
									$docUsOrden = trim($rsOrden->fields["USUA_DOC"]);
									$isql = "SELECT USUA_NOMB FROM USUARIO
          WHERE USUA_DOC = '$docUsOrden'";
									$rsOrden = $db->query($isql);
									if (!$rsOrden->EOF) {
										$nombreRevisorActual = $rsOrden->fields["USUA_NOMB"];
									}
									if ($docUsOrden <> $_SESSION["usua_doc"]) $yoActualRevis = false;
								}
								/*** Fin Revisi�n de vistos buenos   ***/

								//valida si el borrador fue creado en l�nea
								$sqlradlin = "SELECT contenido FROM radicado_en_linea WHERE radi_nume_radi=" . substr($nombArchivo, 0, 14);
								$rsradlin = $db->query($sqlradlin);
								if ($rsradlin->fields['CONTENIDO']) {
									$sqldatbor = "SELECT usua_nomb
            FROM usuario,sgd_dirb_drecciborr
            WHERE usua_doc=sgd_doc_fun
            AND radi_nume_radi=" . substr($nombArchivo, 0, 14);
									$rsdatbor = $db->query($sqldatbor);
									$sqldatebor = "SELECT * FROM sgd_borr_borrador WHERE borr_nume_borr=" . substr($nombArchivo, 0, 14);
									$rsdatebor = $db->query($sqldatebor);
									$dirborrador = "radicacion/radicado_pdf_vistaprevia.php?dest=" . $rsdatbor->fields['USUA_NOMB'] . "&editor1=" . urlencode($rsradlin->fields['CONTENIDO']) . "&asunto=" . urlencode($rsdatebor->fields['BORR_ASUN_BORR']) . "&anexos=" . $rsdatebor->fields['BORR_DESC_ANEX'];
								} else
									$depcodigo = intval(substr(trim($documento), 4, $digitosDependencia));
								$dirborrador = "./bodega/" . substr(trim($documento), 0, 4) . "/" .    $depcodigo     . "/docs/" . $nombArchivo . "?time=" . time();

								if ($totalVobos == 0) {
									$TodoVobo = "NO";
									$vLuz = "";
									$imgEstado = "";
									$letMiEstado = "N/A";
								} else {
									if ($yoReviso) {
										if ($yoActualRevis == true) {
											$vRevOk = $ruta_raiz . "/iconos/revOk.jpg";
											$vRevMal = $ruta_raiz . "/iconos/revMal.jpg";
											$imgRevOk = "<a href='javascript:;' onclick='window.open(\"./borradores/grabarObservacion.php?&krd=$krd&codusuario=$codusuario&estado=APROBADO&arreglo=$documento\",\"Observaciones\",\"toolbar=no,menubar=no,height=230,width=600,scrollbars=yes,top=400,left=400\");'>
            <img src='$vRevOk' name='Image2' width='20' height='20' border=0 align='left' alt='Aprobar' title='Aprobar'></a>";
											$imgRevMal = "<a href='javascript:;' onclick='window.open(\"./borradores/grabarObservacion.php?&krd=$krd&codusuario=$codusuario&estado=RECHAZADO&arreglo=$documento\",\"Observaciones\",\"toolbar=no,menubar=no,height=230,width=600,scrollbars=yes,top=400,left=400\");'>
            <img src='$vRevMal' name='Image3' width='20' height='20' border=0 align='right' alt='Rechazar' title='Rechazar'></a>";
										} else {
											$vEnRevision = $ruta_raiz . "/iconos/revisando.jpg";
											// $imgEnRevision = "  <img src='$vEnRevision' name='Image8' width='20' height='20' border=0 align='left' alt='Revisando $nombreRevisorActual' >";
											$imgEnRevision = "<i class=\"material-icons md-blue \" >assignment_ind</i> ";
										}
									} else {
										$imgRevOk = "";
										$imgRevMal = "";
										$letMiEstado = "N/A";
									}
									if ($totalVobos  == $totalPend) {
										$vLuz = $ruta_raiz . "/iconos/luzAmarill.jpg";
									}
									if ($totalVobos  > $totalPend and $totalRech == 0) {
										$vLuz = $ruta_raiz . "/iconos/luzAmarill.jpg";
									}
									if ($totalRech > 0) $vLuz = $ruta_raiz . "/iconos/luzRoja.jpg";
									if ($totalVobos  == $totalApro) {
										$TodoVobo = "SI";
										$vLuz = $ruta_raiz . "/iconos/luzVerde.jpg";
									} else 		    $TodoVobo = "NO";
									$imgEstado = "<a  href='javascript:verRevisados($documento )' > <img src='$vLuz' name='Image1' width='20' height='20' border=0  title='Ver Revisiones'></a>";
								}

								$imgRadicar = $ruta_raiz . "/iconos/caraFelizVerde.PNG";
								$imgRadicar2 = $ruta_raiz . "/iconos/caraFelizVerde.PNG";

								$vFirmar = "<a href='javascript:;' onclick='window.open(\"./nuevo_archivo_borra.php?&krd=$krd&codusuario=$codusuario&estado=$estado&arreglo=$documento&radicado=$radicado&TodoVobo=$TodoVobo\",\"vDestinos\",\"height=620,width=920,scrollbars=yes,top=400,left=300\");'>
	  <i class=\"material-icons md-blue \">create</i> 
	  </a>";

								$vRadicar = "<a href='javascript:;' onclick='window.open(\"./nuevo_archivo_borra.php?&krd=$krd&codusuario=$codusuario&estado=$estado&arreglo=$documento&radicado=$radicado&TodoVobo=$TodoVobo\",\"vDestinos\",\"height=620,width=920,scrollbars=yes,top=400,left=300\");'>
	  <i class=\"material-icons md-blue \">done_all</i> 
	  </a>";



								$ubicImg = $ruta_raiz . "/iconos/lapiz.png";
								$vModificar = "<a href='javascript:;' onclick='window.open(\"./borradores/modificarBorrador.php?&krd=$krd&codusuario=$codusuario&arreglo=$documento&creador=$creador&TodoVobo=$TodoVobo\",\"Observaciones\",\"height=400,width=750,scrollbars=yes,top=400,left=300\");'>
      <img src='$ubicImg' name='Image7' width='20' height='20' border=0 alt='Modificar' title='Modificar'></a>";

								$ubicImg = $ruta_raiz . "/iconos/anexo2.png";
								$vAnexar = "<a href='javascript:;' onclick='window.open(\"./borradores/anexarDocumentoABorrador.php?&krd=$krd&codusuario=$codusuario&estado=$estado&arreglo=$documento\",\"Anexar archivos\",\"height=280,width=650,scrollbars=yes,top=400,left=300\");'>
      <img src='$ubicImg' name='Image9' width='20' height='20' border=0 alt='Anexar archivo' title='Anexar'></a>";

								$titulo = "Destinos: " . $destinos;
								if ($destinos > 0) {
									$ubicImg = $ruta_raiz . "/iconos/flechaDerecha.png";
								} else {
									$ubicImg = $ruta_raiz . "/iconos/interrogacion.png";
								}
								$imgDestin = "<a href='javascript:;' onclick='window.open(\"./nuevo_archivo_borra.php?&krd=$krd&codusuario=$codusuario&estado=$estado&arreglo=$documento&TodoVobo=NO&destModificado=SI\",\"Observaciones\",\"height=620,width=920,scrollbars=yes,top=400,left=300\");'>
				<img src='$ubicImg' name='Image5' width='20' height='20' border=0 alt='Destinos' title='$titulo'></a>";



								$sql_alfresco = " SELECT r.num_alfresco from radicado r 
							where r.radi_nume_radi = $radicado";
								$rs_alfresco = $db->conn->Execute($sql_alfresco);
								$radicado_alfresco = $rs_alfresco->fields['NUM_ALFRESCO'];

							?>
								<tr>
									<td width="2%"> <span class='vinculos'><?= $N ?> </span> </td>
									<td width="10%"> <span class='vinculos'><a href='<?= $dirborrador ?>' class='vinculos'> <?= $nombArchivo ?> </a> </span> </td>
									<td width="5%"> <span class='vinculos'><?= $radicado_alfresco ?> </span> </td>
									<td width="15%"> <span class='vinculos'><?= $asunto ?> </span> </td>
									<?php

									//verifica si el usuario actual es firmante
									$sql_firmrad = "SELECT COUNT(*) k FROM sgd_firm_firmantes WHERE anex_codigo='" . substr($nombArchivo, 0, 14) . "' AND tipo_solicitud >=2 and usua_doc='" . $_SESSION["usua_doc"] . "'";
									$rs_firmrad = $db->conn->Execute($sql_firmrad);
									$firmante = $rs_firmrad->fields['K'];

									//se utiliza para ver el estado de los borradores (si ya estan firmados o no).
									$sql_firma_status = "SELECT count(sgd_firrad_id) AS FIRM_AUX
             FROM SGD_FIRRAD_FIRMARADS F
             WHERE F.BORR_NUME_BORR = '" . substr($nombArchivo, 0, 14) . "' AND F.usua_nomb_compl is not null and trim(usua_doc) = '$usua_doc'";
									$rs_sql_firma_status = $db->conn->Execute($sql_firma_status);

									$borrador = substr($nombArchivo, 0, 14);


									$sql = "SELECT estado_firma_digital , firma_digital 
 			FROM SGD_FIRRAD_FIRMARADS F
 			WHERE F.BORR_NUME_BORR = '" . substr($nombArchivo, 0, 14) . "' AND 
			F.usua_nomb_compl is not null and trim(usua_doc) = '$usua_doc'";

									$rs_digital = $db->conn->Execute($sql);

									$estado_firma_digital = $rs_digital->fields["ESTADO_FIRMA_DIGITAL"];
									$firma_digital = $rs_digital->fields["FIRMA_DIGITAL"];



									if ($totalVobos  == $totalApro) {
									?>
										<td align="center" width="9%">
											<?php

											// Verifica si hay firmantes ya registrados
											$sql = "SELECT count(*) as firmas from sgd_firrad_firmarads sff
   						where borr_nume_borr = $borrador";

											$rs_count = $db->conn->Execute($sql);
											$num_firmas = $rs_count->fields["FIRMAS"];


											if ($num_firmas != '0') {

												// Comprueba si todos tienen firmas digitales o mecanicas
												$sql = "SELECT
							sum (case when firma_digital=1 then 1 else 0 end) as firma_digital,
							sum (case when firma_digital=0 then 1 else 0 end) as firma_mecanica
							from sgd_firrad_firmarads sff 
							where borr_nume_borr = $borrador";

												$rs_firmas_todos = $db->conn->Execute($sql);

												$firmas_mecanicas = $rs_firmas_todos->fields["FIRMA_MECANICA"];

												// verifica si el borrador tiene firmas mecanicas.

												if ($firmas_mecanicas == '0') {

													$vFirmaDigital = "<a href='javascript:;' onclick='window.open(\"./nuevo_archivo_borra.php?&krd=$krd&codusuario=$codusuario&estado=$estado&arreglo=$documento&radicado=$radicado&TodoVobo=$TodoVobo\",\"vDestinos\",\"height=620,width=920,scrollbars=yes,top=400,left=300\");'>
										<i class=\"material-icons md-purple md-32\">add_task</i> 
										</a>";

													//comprobamos su el usuario ya firmo digitalmente
													$sql = "SELECT estado_firma_digital
								from sgd_firrad_firmarads sff 
								where borr_nume_borr = $borrador 
								and usua_doc = '$usua_doc' ";
													$rs_temp = $db->conn->Execute($sql);
													// echo $sql;

													$estado_firma = $rs_temp->fields["ESTADO_FIRMA_DIGITAL"];
													if ($estado_firma == '0') {
														echo $vFirmaDigital;
													} else {
														// echo "ya firmaste bby";

														$sql = "SELECT sff.usua_doc, u.usua_nomb 
									from sgd_firrad_firmarads sff 
									left join usuario u 
									on sff.usua_doc = u.usua_doc 
									where BORR_NUME_BORR = '" . substr($nombArchivo, 0, 14) . "'
									and firma_digital = 1
									and estado_firma_digital = 0";

														// echo $sql;

														$rs_faltas_dig = $db->conn->Execute($sql);
														$falta_firma_dig = null;

														while (!$rs_faltas_dig->EOF) {

															$falta_firma_dig .= $rs_faltas_dig->fields["USUA_NOMB"] . "<br>";


															$rs_faltas_dig->MoveNext();
														}



														$vFaltaFirmaDig = "<i class=\"material-icons md-black\" >task_alt</i> <p>$falta_firma_dig</p>";

														echo $vFaltaFirmaDig;
													}
												} else {

													// comprobamos que el usuario ya firmo Mecanicamente
													$sql = "SELECT sgd_firrad_firma as FIRMA, sgd_firrad_id  as ID_FIRMA
								from sgd_firrad_firmarads sff 
								where borr_nume_borr = $borrador 
								and usua_doc = '$usua_doc' ";
													$rs_temp = $db->conn->Execute($sql);

													$estado_firma = $rs_temp->fields["FIRMA"];
													$id_firma = $rs_temp->fields["ID_FIRMA"];

													if ($estado_firma == null and $id_firma != null) {
														echo $vFirmar;
													} else {
														// echo "ya firmaste bby";

														$sql = "SELECT u.usua_nomb AS user from sgd_firrad_firmarads sff
									left join usuario u
									on sff.usua_doc = u.usua_doc 
									where borr_nume_borr = $borrador
									and sgd_firrad_firma is null";

														$rs_temp = $db->conn->Execute($sql);

														// $users = $rs_temp->fields["USER"];

														$falta_firma = null;

														while (!$rs_temp->EOF) {

															$falta_firma .= $rs_temp->fields["USER"] . "<br>";


															$rs_temp->MoveNext();
														}

														// var_dump($users);

														if (!$falta_firma) {
															echo $vRadicar;
														} else {

															$vFaltaFirma = "<i class=\"material-icons md-black\" >drive_file_rename_outline</i> <p>$falta_firma</p>";

															echo $vFaltaFirma;
														}
													}
												}
											}

											// $sql = "SELECT sff.usua_doc, u.usua_nomb 
											// from sgd_firrad_firmarads sff 
											// left join usuario u 
											// on sff.usua_doc = u.usua_doc 
											// where BORR_NUME_BORR = '".substr($nombArchivo,0,15)."'
											// and sgd_firrad_firma is null";

											// $rs_faltas= $db->conn->Execute($sql);
											// $falta_firma= null;

											// while(!$rs_faltas->EOF ) {

											// 	$falta_firma.= $rs_faltas->fields["USUA_NOMB"]."<br>";


											// 	$rs_faltas->MoveNext();
											// }


											// // examina si dentro de los que faltan por firmar se encuentra el usuario logueado
											// $pos = strpos($falta_firma, $usua_nomb);

											// // verifica si el usuario es firmante
											// // y si faltan firmantes o  si de los que faltan, el usuario log se encuentra
											// if($firmante>0 and ($falta_firma ==null or $pos !== false)){




											// 	// si ya firmo mecanicamente el doc el usuario logueado
											// 	if($rs_sql_firma_status->fields["FIRM_AUX"]>0 ){

											// 		if ($firma_digital=='1' and $estado_firma_digital=='0') {

											// 			// Listo para firmar digitalmente
											// 			$vFirmaDigital = "<a href='javascript:;' onclick='window.open(\"./nuevo_archivo_borra.php?&krd=$krd&codusuario=$codusuario&estado=$estado&arreglo=$documento&radicado=$radicado&TodoVobo=$TodoVobo\",\"vDestinos\",\"height=620,width=920,scrollbars=yes,top=400,left=300\");'>
											// 			<i class=\"material-icons md-purple md-32\">add_task</i> 
											// 			</a>";

											// 			echo $vFirmaDigital;
											// 		}else if ($firma_digital=='1' and $estado_firma_digital=='1'){

											// 			$sql = "SELECT sff.usua_doc, u.usua_nomb 
											// 			from sgd_firrad_firmarads sff 
											// 			left join usuario u 
											// 			on sff.usua_doc = u.usua_doc 
											// 			where BORR_NUME_BORR = '".substr($nombArchivo,0,15)."'
											// 			and firma_digital = 1
											// 			and estado_firma_digital = 0";

											// 			$rs_faltas_dig= $db->conn->Execute($sql);
											// 			$falta_firma_dig= null;

											// 			while(!$rs_faltas_dig->EOF ) {

											// 				$falta_firma_dig.= $rs_faltas_dig->fields["USUA_NOMB"]."<br>";


											// 				$rs_faltas_dig->MoveNext();
											// 			}



											// 			$vFaltaFirmaDig = "<i class=\"material-icons md-black\" >task_alt</i> <p>$falta_firma_dig</p>";

											// 			echo $vFaltaFirmaDig;

											// 		}else{
											// 			// Listo para radicar
											// 			echo $vRadicar2;

											// 		}

											// 	}else {

											// 		// pendiente para firmar
											// 		echo $vRadicar;

											// 	}

											// }else{

											// 	if ($falta_firma != null) {
											// 		$vFaltaFirma = "<i class=\"material-icons md-black\" >drive_file_rename_outline</i> <p>$falta_firma</p>";

											// 		echo $vFaltaFirma;

											// 	}




											// }

											?>

										</td>

										<?php
									} else {
										if ($yoActualRevis == true) {
										?>
											<td width="9%"> <?= $imgRevOk ?> <?= $imgRevMal ?></td>
										<?php
										} else {
										?>

											<td width="9%" align="center"> <i class="material-icons md-black">assignment_ind</i>
												<p><?= $nombreRevisorActual ?></p>
											</td>
									<?php

										}
									}
									?>
									<td width="6%"> <span class='vinculos'><?= $letMiEstado ?> </span> </td>
									<td width="7%"> <span class='vinculos'><?= $fechaCreacion ?> </span> </td>
									<td width="5%"> <span class='vinculos'><?= $creador ?> </span> </td>
									<td width="8%"> <span class='vinculos'><?= $anexos ?> </span> </td>
									<td width="4%"> <?= $imgEstado ?></td>

									<?php
									/*
			$titulo = "Vista previa en pdf documento combinado";
			$ubicImg = $ruta_raiz . "/iconos/ojoAzul.jpg";
			$imgVistaPre = "<a href='javascript:;' onclick='window.open(\"./radicar/vistaPreliminarNva.php?&krd=$krd&numBorrador=$documento\",\"Vista Previa Pdf\",\"height=230,width=600,scrollbars=yes,top=400,left=400\");'>
				<img src='$ubicImg' name='Image3' width='40' height='25' border=0 alt='Vista previa en pdf documento combinado' title='$titulo'></a>";
			*/ ?>
									<td width="6%"><?= $imgDestin ?> </td>
									<td width="5%"> <span class='vinculos'><?= $vModificar ?> </span> </td>
									<td width="3%"> <span class='vinculos'><?= $vAnexar ?> </span> </td>
									<td width="3%"> <input type=checkbox name='checkValue' value='<?= $documento ?>' data-fecha_crea=<?= $fechaCreacion ?> class="ecajasfecha"> </td>
									<!--	<td  width="3%"> <span class='vinculos'><?= $imgVistaPre ?> </span> </td> -->
									<td width="3%"> <span class='vinculos'><?= $imgPadre ?> </span> </td>
								</tr>

								<?php $radAnex = FALSE;
								$sqlFecha = $db->conn->SQLDate("Y-m-d H:i A", "ANEX_FECH_ANEX");
								$isqlAnexos = "SELECT ANEX_NOMB_ARCHIVO," . $sqlFecha . "as ANEX_FECH_ANEX, ANEX_DESC FROM ANEXOS_BORRADOR
			 WHERE BORR_NUME_BORR = $documento order by 2";
								$rsAnex = $db->query($isqlAnexos);
								while (!$rsAnex->EOF) {
									$anexnomb = trim($rsAnex->fields["ANEX_NOMB_ARCHIVO"]);
									$anexNombShow = substr($anexnomb, -12);
									$anexdesc = trim($rsAnex->fields["ANEX_DESC"]);
									$anexFech = trim($rsAnex->fields["ANEX_FECH_ANEX"]);
									$coddepe = ltrim(substr(trim($documento), 4, $digitosDependencia), "0");
									$directorio = "./bodega/" . substr(trim($documento), 0, 4) . "/" . $coddepe . "/docs/" . $anexnomb;
								?> <tr>
										<td valign="baseline">&nbsp;</td>
										<td valign="baseline"> <img src="./iconos/docs_tree.gif"> <span>
												<a href='<?= $directorio ?>' title="Anexo <?= $anexnomb ?>"> ...<?= $anexNombShow ?> </a></span> </td>
										<td></td>
										<td valign="baseline"><?= $anexdesc ?></td>
										<td valign="baseline">&nbsp;</td>
										<td valign="baseline">&nbsp;</td>
										<td valign="baseline"><?= $anexFech ?></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td> <img src="<?= $ruta_raiz ?>/img/icono_borrar.png" onClick="borrarAnexoBorr('<?= $anexnomb ?>');" title="Borrar Anexo <?= $anexnomb ?>" alt="Borrar Anexo <?= $anexnomb ?>" width="10px"></td>
										<td colspan="3"></td>
										<td></td>
										<td></td>
									</tr>
							<?php
									$rsAnex->MoveNext();
								}

								$rsR->MoveNext();
								$N++;
							}  ?>
						</tbody>
					</table>
				</td>
			</tr>
		</table>
	</form>


	<div class="container-fluid">

		<table border=1 width=20% align="center" cellspacing="0" class=" table-bordered table-hover dataTable no-footer smart-form">




			<h4>Leyenda:</h4>
			<br>

			<tr>
				<td width="2%">
					<center><i class="material-icons md-blue">create</i></center>
				</td>
				<td width="10%">Firmar</td>
			</tr>

			<tr>
				<td width="2%">
					<center><i class="material-icons md-black">drive_file_rename_outline</i></center>
				</td>
				<td width="10%">Indica los usuarios que hacen falta por firmar</td>
			</tr>

			<tr>
				<td width="2%">
					<center><i class="material-icons md-purple md-48 ">add_task</i></center>
				</td>
				<td width="10%">Firma Digital</td>
			</tr>

			<tr>
				<td width="2%">
					<center><i class="material-icons md-black ">task_alt</i></center>
				</td>
				<td width="10%">Indica los usuarios que hacen falta por firmar digitalmente</td>
			</tr>
			<tr>
				<td width="2%">
					<center><i class="material-icons md-blue">done_all</i></center>
				</td>
				<td width="6%">Radicar Borrador</td>
			</tr>
			<tr>
				<td width="2%">
					<center><i class="material-icons md-black">assignment_ind</i></center>
				</td>
				<td width="6%">Indica que el Borrador esta siendo revisado por otra persona</td>
			</tr>
		</table>

		<div class="modal fade" id="formularioBusqueda" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<form action="gestion_borradores.php" method="POST">
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										<label for="usuario">Usuario</label>
										<select name="depe_select" id="depe_select" class="form-control" onchange="selectDepe()">
											<option value="">Seleccione una dependencia ... </option>
											<?php $queryusers = "SELECT depe_codi, depe_nomb FROM dependencia";
											$rsUser = $db->conn->GetArray($queryusers);
											foreach ($rsUser as $key => $dependencia) :
											?>
												<option value="<?php echo $dependencia["DEPE_CODI"]; ?>"><?php echo $dependencia["DEPE_NOMB"]; ?></option>
											<?php
											endforeach;
											?>

										</select>
									</div>
								</div>

								<div class="col-md-12" id="usuariosSelect" hidden>
									<select name="usuarios_select" id="usuarios_select" class="form-control" onchange="verBoton()">
										<option value=""> <?php  ?>...</option>

									</select>
								</div>
								<div class="col-md-12" id="fechainicial" hidden>
									<div class="form-group">
										<label for=""></label>
										<input type="date" name="firstdate" id="firstdate" class="form-control">
									</div>
								</div>
								<div class="col-md-12" id="fechafinal" hidden>
									<div class="form-group">
										<label for=""></label>
										<input type="date" name="finallydate" id="finallydate" class="form-control">
									</div>
								</div>
								<div class="col-md-12">
									<button type="submit" class="btn btn-primary" id="BuscarAvanzada" disabled="disalbled">Buscar</button>
									<input type="hidden" name="envioBusqueda" value="1">
									<p style="display:none"> <?php var_dump($rsUser); ?></p>
								</div>
							</div>

						</form>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
					</div>
				</div>
			</div>
		</div>


	</div>


	<script>
		function borrarAnexoBorr(nombreAnexo) {
			var bool = confirm("Seguro de eliminar el Anexo:" + nombreAnexo + " ?");
			if (bool) {

				$.ajax({
						method: "POST",
						url: "borradores/eliminarBorrador.php",
						data: {
							nombreAnexo: nombreAnexo
						}
					})
					.done(function(msg) {
						location.reload();
					});

			}



		}
	</script>
</body>

</html>
