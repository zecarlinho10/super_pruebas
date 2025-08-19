//funcion que reemplaza '0' en ''
function replaceArrayElements(element, index, array) {
	if(element.innerHTML == '0') element.innerHTML = '';
    
}

let lista1 = document.querySelectorAll('tr.listado1 > td:nth-child(3) > span:nth-child(1)');
let lista2 = document.querySelectorAll('tr.listado2 > td:nth-child(3) > span:nth-child(1)');


lista1.forEach(replaceArrayElements);
lista2.forEach(replaceArrayElements);
