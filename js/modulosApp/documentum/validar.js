let registrosVentana = document.querySelector('select[name=tablesize]');
let atras = document.querySelector('.atras');
let inicio = document.querySelector('.inicio');
let siguiente = document.querySelector('.siguiente');
let final = document.querySelector('.final');
var busca = document.querySelector('#envia22');


busca.onclick=function(){
	if(recorrerCampos() >0){
		return true;
	}else{
		alert('Debe asignar un parámetro de búsqueda como mínimo');
		return false;
	}

	
};
atras.onclick=function(){
	let pagActual=document.querySelector('input[name=pagina_actual]').value;
	if(pagActual>1){
		document.querySelector('input[name=pagina_actual]').value=parseInt(pagActual)-1;
		buscar();	
	}else{
		return false;
	}
	
};
siguiente.onclick=function(){
	let total_paginas=document.querySelector('input[name=total_paginas]').value;
	let pagActual=document.querySelector('input[name=pagina_actual]').value;
	if(pagActual<parseInt(total_paginas)-1){
		
		document.querySelector('input[name=pagina_actual]').value=parseInt(pagActual)+1;
		buscar();
	}else{
		return false;
	}

};
inicio.onclick=function(){
	document.querySelector('input[name=pagina_actual]').value=0;
	buscar();
};

final.onclick=function(){
	let total_paginas=document.querySelector('input[name=total_paginas]').value;
	document.querySelector('input[name=pagina_actual]').value=parseInt(total_paginas)-1;
	buscar();
};

registrosVentana.onchange=function () {
	document.querySelector('input[name=pagina_actual]').value=0;
	buscar();
}

function validarInputs(element){
	let validar =0;

	if(element.length>0){
		for (var i = 0; i < element.length; i++) {
			if(element[i].value.trim() != ''){
				validar=1;
			}
		}
	}
	return validar;
}

function validarSelects(element){
	let validar =0;

	if(element.length>0){
		for (var i = 0; i < element.length; i++) {
			if(element[i].value.trim() != 0){
				validar=1;
			}
		}
	}
	return validar;
}


function recorrerCampos(){
		//validar campos vacios
	let formulario=document.querySelector("#formSeleccion");
	let inputText=formulario.querySelectorAll("input[type=text]");
	let inputNumber=formulario.querySelectorAll("input[type=number]");
	let inputDate=formulario.querySelectorAll("input[type=date]");
	let listadDes=formulario.querySelectorAll("select");
	
	let val1 = parseInt(validarInputs(inputText),10);
	let val2 =parseInt(validarInputs(inputNumber),10);
	let val3 =parseInt(validarInputs(inputDate),10);
	let val4 =parseInt(validarSelects(listadDes),10);

	let validaDatosForm=val1+val2+val3+val4;
	return validaDatosForm;
	
}


function buscar(){
	var buscar = document.querySelector('#envia22');
	
	buscar.click();
}


// para resetear paginador

let tablaCampos=document.querySelector('#busqueda_datos');




