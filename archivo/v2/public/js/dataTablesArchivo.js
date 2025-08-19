


var table= $('#tableDocsForFiling').DataTable({
	language: {
		"decimal": "",
		"emptyTable": "No hay información",
		"info": "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
		"infoEmpty": "Mostrando 0 to 0 of 0 Entradas",
		"infoFiltered": "(Filtrado de _MAX_ total entradas)",
		"infoPostFix": "",
		"thousands": ",",
		"lengthMenu": "Mostrar _MENU_ Entradas",
		"loadingRecords": "Cargando...",
		"processing": "Procesando...",
		"search": "Buscar:",
		"zeroRecords": "Sin resultados encontrados",
		"paginate": {
			"first": "Primero",
			"last": "Ultimo",
			"next": "Siguiente",
			"previous": "Anterior"
		}
	},
	"processing": true,
	"serverSide": true,
	"ajax": `archivo.php?action=forFiling`
});


var tableDocsFiling = $('#tableDocsFiling').DataTable({
	language: {
		"decimal": "",
		"emptyTable": "No hay información",
		"info": "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
		"infoEmpty": "Mostrando 0 to 0 of 0 Entradas",
		"infoFiltered": "(Filtrado de _MAX_ total entradas)",
		"infoPostFix": "",
		"thousands": ",",
		"lengthMenu": "Mostrar _MENU_ Entradas",
		"loadingRecords": "Cargando...",
		"processing": "Procesando...",
		"search": "Buscar:",
		"zeroRecords": "Sin resultados encontrados",
		"paginate": {
			"first": "Primero",
			"last": "Ultimo",
			"next": "Siguiente",
			"previous": "Anterior"
		}
	},
	"processing": true,
	"serverSide": true,
	"ajax": "archivo.php?action=getDocsFiling"
})


$('#min, #max').on('change', function () {
	table.draw()
})


function funlinkArchivo(numrad, rutaRaiz){
	var nombreventana = "linkVistArch";
	var url           = rutaRaiz + "/linkArchivo.php?numrad="+numrad;
	window.open(url,nombreventana,'scrollbars=1,height=50,width=250');
	//setTimeout(nombreventana.close, 70);
	return;
}

inputDependencia.addEventListener('change', (e) => {
    let dependenciaPorArchivar = e.target.value
	let ajaxUrlForFiling = "archivo.php?action=forFiling"
	let ajaxUrlDocsFiling = "archivo.php?action=getDocsFiling"

	if (dependenciaPorArchivar && dependenciaPorArchivar != "-1"){
		ajaxUrlForFiling += `&dependencia=${dependenciaPorArchivar}`
		ajaxUrlDocsFiling += `&dependencia=${dependenciaPorArchivar}`
	}

	table.ajax.url(ajaxUrlForFiling)
	tableDocsFiling.ajax.url(ajaxUrlDocsFiling)

	table.draw()
	tableDocsFiling.draw()
})

