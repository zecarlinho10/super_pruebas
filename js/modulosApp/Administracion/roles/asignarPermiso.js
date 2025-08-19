//EN ESTA PARTE ASIGNAMOS MODIFICAMOS CIERTAS CLASES PARA LA VALIDACION
let btnAsignarRol=document.querySelectorAll('#listaRoles>span');

function asignarClases(element, index, array) {
    element.className+=` ${index}`;
    element.parentNode.querySelector('div').className+=`${index}`;
   
}

btnAsignarRol.forEach(asignarClases);

$('#listaRoles>span').click(function() {
	var claseActual = $( this ).attr('class').split(" ", 3);
	 if(claseActual.length>2){

		$(`div[class=${claseActual[1]}]`).slideUp();	 
		$(this).removeClass("mostrando");
	 }else{
	 	$(this).addClass("mostrando");
  		$(`div[class=${claseActual[1]}]`).slideDown();	 	
	 }
  
});

$('#bdt_basic2 > tr > td:nth-child(1) > a > i').click(function() {
	var trPadre = $(this).parent().closest('tr');
	let accion = "guardar";
	let tipo = "permisos";
	let id = trPadre.find("a").attr('data-id');//	"2"

	let nombre = trPadre.find("td:nth-child(2) > label > input").val();

	let descripcion = trPadre.find("td:nth-child(3) > label > input").val();

	let crud = trPadre.find("td:nth-child(4) > label > select").val();

	var grupo='';
	var contador = 0;
	let checkboxTotal = trPadre.find("td:nth-child(5) > div > div > span > input");
	checkboxTotal.each(function( index ) {
		
		 if( $(this).prop('checked') ) {
			grupo += ','+$(this).val();
		 }
	});

	//envio asincrono
	var datos  = {'accion':accion,
				  'tipo'  :tipo,
				  'id'    :id,
				  'nombre':nombre,
				  'descripcion':descripcion,
				  'crud'  :crud,
				  'grupo' :grupo
				}

	$.post("ajaxPermisos.php", datos).done(function (data) {
		if (data['estado'] == 1) {
			$(data['valor']).each(function (index) {
				$('#usuarios_membresias option[value=' + data['valor'][index] + ']').attr('selected', true);
			});
			$('#alert-success').html('Permisos asignados correctamente');
			$('.alert-success').show().delay(3000).fadeOut();

		}else{
			$('#alert-danger').html('Error al asignar permisos');
			$('.alert-danger').show().delay(3000).fadeOut();
		}
	});
	
});
