//vamos a bloquear los roles administrador y canal de distribucion

let tablaRoles=document.querySelectorAll('#dt_basic>tbody>tr');
let rolAdministrador;
let rolCanalDistri;


function protegerRoles(element, index, array) {
    let nombreRol=element.querySelector('td:nth-child(2) > label:nth-child(1) > input:nth-child(1)').value
    if(nombreRol.toUpperCase().trim()=='ADMINISTRADOR DEL SISTEMA' || nombreRol.toUpperCase().trim()=='CANAL DE DISTRIBUCION'){
    	let descripcionRol = element.querySelector('td:nth-child(3) > label:nth-child(1) > input:nth-child(1)').value
    	element.innerHTML=`<td></td><td>${nombreRol}</td><td>${descripcionRol}</td>`;
    }
}

function obtenerNombresRoles(element, index, array) {
    let nombreRol=element.value;
    console.log(nombreRol);
}

// Nótese que se evita el 2° índice ya que no hay ningún elemento en esa posición del array
tablaRoles.forEach(protegerRoles);


//controlar y validar nombres duplicados de roles

let botonGuardar = $('#bdt_basic > tr > td:nth-child(1) > a:nth-child(2)');

botonGuardar.click(function() {
	let respuesta=0;
      //vamos a capturas la fila
   var padreSuperior=$(this).parent().parent().children();
   //
   var padreNombreRol = padreSuperior[1];
   let nombreRol = padreNombreRol.querySelector('label>input').value;
   let data ={nombreRol:nombreRol}
   //validar nombre en base de datos
	var jqxhr = $.post( "../../peticionesAjax/administracion/roles.php", data, function(data) {
	  
	});
	  jqxhr.done(function(data) {
	    if(data!=1){
	    	
	    	
	    }else{
	    	document.querySelector("#validar").value="1";
	    }
	  });
	  if(document.querySelector("#validar").value != "1"){
	  	let inputRol = padreNombreRol.querySelector('label>input');
	  	inputRol.style.background="#e29d8c";
	  	//setTimeout(padreNombreRol.querySelector('label>input').style.background='#ffffff', 2000);
	  	return false;
	  }else{
	  	let inputRol = padreNombreRol.querySelector('label>input');
	  	inputRol.style.background="#ffffff";
	  }
	  document.querySelector("#validar").value="0";
});