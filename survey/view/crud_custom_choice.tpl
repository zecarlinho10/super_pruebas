<div>
	<div align="center">
		<h3> <div class="alert alert-info"> Insertar un Selector Personalizado  </div> </h3>
	</div>
		<h4> Nuevo Selector  : </h4> <br> 

		<form enctype="multipart/form-data" id="form_crud_choice" class="form" role="form">
			<div class="form-group">
				<label for="nameSelector" class="control-label">Identificador para el selector ( No se permiten tildes ni caracteres especiales) </label>
		     	<input type="text" class="form-control" name = "nameSelector" id="nameSelector" placeholder="Identificador del Selector" required>
			</div>
			<div class="form-group">
				<label for="descriptSelector" class="control-label">Nombre ( La que se mostrará al usuario final ) </label>
				<input type="text" class="form-control" name = 'descriptSelector' id="descriptSelector" placeholder="Nombre Selector" required>
			</div>
			<div class="form-group">
				<label for="genericSelector" class="control-label">Este selector se puede usar en todos los proyectos (generico) : </label>
				<input type="checkbox" name="genericSelector" id="genericSelector"  value="1" class="form-control relevante">
			</div>
		

		<br>
		<table id = "tablaChoice" class="table table-hover table-condensed">
		  <tr class="warning" >
		    <th>Valor</th>
		    <th>Label (Texto)</th>
		    <th>Imagen</th>
		    <th>
		    	<div class="btn-group">
		    		<a name = "agregar_choice" class="btn btn-success btn-xs"><i class="fa fa-plus" aria-hidden="true"></i></a>
		    	</div>
		    </th>
		  </tr>
		  <tbody id="basic_choice">
		  </tbody>
			{*Aqui hacemos el llamado a los campos*}
		</table>
	<input type="hidden" name="idProyecto" value = "{$smarty.get.idProyecto}">
	</form>
</div>

{assign var="tr_choice" value='
		<tr id = "%Id%">
		    <td><input name = "NV%Id%" class="form-control" type="text" required ></td>
		    <td><input name = "NL%Id%" class="form-control" type="text" required ></td>
		    <td><input class="btn btn-success"  name = "F%Id%" type="file" accept="image/*" /></td>
		    <td>
		    	<div class="btn-group">
		    		<a onclick="agregarCampo();" class="btn btn-success btn-xs"><i class="fa fa-plus" aria-hidden="true"></i></a>
		    		<a  onclick="eliminarCampo(\'%Id%\');" class="btn btn-danger btn-xs"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
		    	</div>
		    </td>
		</tr>
'}


{* Plantilla *}
<script id="plantillaChoice" type="text/html">
	{$tr_choice}
</script>


<hr>
<button id = "EnviarFormulario" class="btn btn-success" >Guardar</button>
<a id = "cerrar_cancelar_choice" class="btn btn-danger">Cancelar</a>