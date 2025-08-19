<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" media="screen"
		rel="shortcut icon" href="<!--{$ruta_raiz}-->/img/favicon.png">
		<!-- Bootstrap core CSS -->
		<link rel="stylesheet" type="text/css" media="screen"
			href="<!--{$ruta_raiz}-->/estilos/bootstrap.min.css">
			<!-- font-awesome CSS -->
			<link rel="stylesheet" type="text/css" media="screen"
				href="<!--{$ruta_raiz}-->/estilos/font-awesome.css">
				<!-- Bootstrap core CSS -->
				<link rel="stylesheet" type="text/css" media="screen"
					href="<!--{$ruta_raiz}-->/estilos/font-awesome.min.css">
				<link rel="stylesheet" type="text/css" media="screen"
						href="<!--{$ruta_raiz}-->/estilos/smartadmin-production.css">
				<link rel="stylesheet" type="text/css" media="screen"
							href="<!--{$ruta_raiz}-->/estilos/smartadmin-skins.css">
				<link rel="stylesheet" type="text/css" media="screen"
								href="<!--{$ruta_raiz}-->/estilos/siim_temp.css">
				<link rel="stylesheet" type="text/css" media="screen"
									href="<!--{$ruta_raiz}-->/estilos/lockscreen.css">
				<link rel="stylesheet" type="text/css" media="screen"
										href="<!--{$ruta_raiz}-->/estilos/uploadfile.css">
				<link rel="stylesheet" type="text/css" media="screen"
											href="<!--{$ruta_raiz}-->/estilos/theme.default_tablesort.css">
				<script type="text/javascript"  				src="assets/js/jquery-3.5.1.min.js"></script>
				<script type="text/javascript" 					src="<!--{$ruta_raiz}-->/js/jquery.serializejson.js"></script>								
				<script type="text/javascript"					src="<!--{$ruta_raiz}-->/js/jquery-ui.min.js"></script>
				<script type="text/javascript"  				src="<!--{$ruta_raiz}-->/js/plugin/jquery-validate/jquery.validate.min.js"></script>
				<script type="text/javascript"					src="<!--{$ruta_raiz}-->/js/plugin/select2/select2.min.js"></script>
				<script type="text/javascript"					src="<!--{$ruta_raiz}-->/js/plugin/msie-fix/jquery.mb.browser.min.js"></script>
				<script type="text/javascript"					src="<!--{$ruta_raiz}-->/js/bootstrap.js"></script>
				<script type="text/javascript" 					src="<!--{$ruta_raiz}-->/js/jquery.form.js"></script>
				<script type="text/javascript"					src="assets/js/jquery.dataTables.min.js"></script>	
				<link rel="stylesheet" type="text/css" media="screen"	href="assets/style/jquery.dataTables.min.css" >						
											<!-- DEP -->
				<script type="text/javascript">
				$(document).ready(function() {
				    $('#resultados').DataTable( {
				        "processing": true,
				        "serverSide": true,
				        "bFilter": false,
				        "ajax": {
				        "url":"<!--{$ruta_raiz}-->/integra/index.php?action=search",
				        "type":"POST",
				        timeout: 60000,
				         "data": function ( d ) {
				           		d.filter = $('#forma').serializeJSON();
                                          }
				        }
				    });
				
				$('#buscar').click(function(){
				console.log($('#resultados').DataTable().ajax.json)
				  $('#resultados').DataTable().ajax.reload();
				  
					});
				$('#limpiar').click(function(){
					$('#forma').trigger("reset");
					});
					
				});
				
				</script>							
</head>
<body >
	<div class="container-fluid">
		<div class="col-sm-12">
			<section id="widget-grid"> <!-- row -->
			<div class="row">
				<!-- NEW WIDGET START -->
				<article class="col-xs-12 col-sm-12 col-md-12 col-lg-12"> <!-- Widget ID (each widget will need unique ID)-->
				<div class="jarviswidget jarviswidget-color-darken" id="wid-id-1"
					data-widget-editbutton="false">
					<!-- widget div-->
					<div>
						<!-- widget content -->
						<div class="widget-body">
							<div class="row">
								<div class="col-md-12 col-xs-12 col-sm-12 ">Búsqueda Historica</div>
							</div>
							<form id="forma" class="form-group">
							<fielset calss="form-group widget-grid">
							<div class="row">
								<div class="col-md-4 col-xs-12 col-sm-12 ">
								<label for="maestro"> Cuenta Interna
									(Maestro Radicacion)</lable></div>
								<div class="col-md-4 col-xs-12 col-sm-12 ">
									<input name="maestro" id="maestro"  class="form-control"/>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4 col-xs-12 col-sm-12 ">
								<label for ="radicado"> Radicado</label></div>
								<div class="col-md-4 col-xs-12 col-sm-12 ">
									<input name="radicado" id="radicado"   class="form-control"  />
								</div>
							</div>
							<div class="row">
								<div class="col-md-4 col-xs-12 col-sm-12 ">
								<label for ="remitente_id">Documento Remitente</label></div>
								<div class="col-md-4 col-xs-12 col-sm-12 ">
									<input name="remitente_id" id="remitente_id"  class="form-control"  />
								</div>
							</div>
							<div class="row"">
								<div class="col-md-4 col-xs-12 col-sm-12 ">
								<label for ="remitente">Remitente</label></div>
								<div class="col-md-4 col-xs-12 col-sm-12 ">
									<input name="remitente" id="remitente"  class="form-control"  />
								</div>
							</div>
							<div class="row">
								<div class="col-md-4 col-xs-12 col-sm-12 ">
								<label for ="origen">Origen Radicado</label></div>
								<div class="col-md-4 col-xs-12 col-sm-12 ">
									<input name="origen" id="origen"   class="form-control"  />
								</div> 
							</div>
							<div class="row">
								<div class="col-md-4 col-xs-12 col-sm-12 ">Fecha Inicial</div>
								<div class="col-md-4 col-xs-12 col-sm-12 ">
									<input name="fechai" id="fechai" class="form-control hasDatepicker" />
								</div>
							</div>
							<div class="row">
								<div class="col-md-4 col-xs-12 col-sm-12 ">Fecha Final</div>
								<div class="col-md-4 col-xs-12 col-sm-12 ">
									<input name="fechaf" id="fechaf"   class="form-control hasDatepicker"  />
								</div>
							</div>
							<div class="row">
								<div class="col-md-4 col-xs-12 col-sm-12 ">Tipo Radicado o PQR</div>
								<div class="col-md-4 col-xs-12 col-sm-12 ">
									<input name="tipor" id="tipor"  class="form-control"  />
								</div>
							</div>
							<div class="row">
								<div class="col-md-4 col-xs-12 col-sm-12 ">Estado</div>
								<div class="col-md-4 col-xs-12 col-sm-12 ">
									<input name="estado" id="estado"   class="form-control"  />
								</div>
							</div>
							<div class="row">
								<div class="col-md-4 col-xs-12 col-sm-12 ">Dependencia</div>
								<div class="col-md-4 col-xs-12 col-sm-12 ">
									<input name="remitente" id="remitente"  class="form-control tex_area"  />
								</div>
							</div>
							<div class="row">
								<div class="col-lg-12 col-md-12 col-xs-12 col-sm-12  text-right">
								    <input type="button" name="buscar" value="Limpiar" class=" btn btn-default btn-primary"  />
									<input type="button" name="buscar" id="buscar" value="Buscar" class="btn btn-default btn-primary"  />
								</div>
							</div>
							<fielset>
							</form>
						</div>
					</div>
				
				</article>
			</div>
			</section>
			<section>
			<div class="row">
				<div class="col-md-12 col-sm12" />
				<!--{$krd}-->
				<table id="resultados" class="display" style="width: 100%">
					<thead>
						<tr>
							<th>Maestro Radicación</th>
							<th>Número de Radicado</th>
							<th>Fecha Radicacion</th>
 							<th>Hora Radicación</th>
							<th>Origen Radicado</th>
                                                        <th>Modulo</th>
							<th>Tipo Radicado O Pqr</th>
                                                        <th>Tipo de Solicitud</th>
							<th>Medio de Recepción</th>
							<th>Asunto</th>
 							<th>Tipo Solicitante</th>	
							<th>Remitente</th>
							<th>Correo Remitente</th>
                                                        <th></th>
 							<th>Estado</th>
							<th>Acción</th>
                                                        <th>Usuario Acción</th> 
							<th>Dependencia</th>
							<th>Anexos</th>
						</tr>
					</thead>
					<tfoot>
						<tr>
							<tr>
                                                        <th>Maestro Radicación</th>
							<th>Número de Radicado</th>
							<th>Fecha Radicacion</th>
 							<th>Hora Radicación</th>
							<th>Origen Radicado</th>
                                                        <th>Modulo</th>
							<th>Tipo Radicado O Pqr</th>
                                                        <th>Tipo de Solicitud</th>
							<th>Medio de Recepción</th>
							<th>Asunto</th>
 							<th>Tipo Solicitante</th>	
							<th>Remitente</th>
							<th>Correo Remitente</th>
                                                        <th></th> 
 							<th>Estado</th>	
							<th>Acción</th>
                                                        <th>Usuario Acción</th> 
							<th>Dependencia</th>
							<th>Anexos</th>
							</tr>
						</tr>
					</tfoot>
				</table>
			</div>
			</section>
		</div>
	</div>
</body>
</html>

