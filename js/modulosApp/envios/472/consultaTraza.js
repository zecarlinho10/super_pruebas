

function checkSel(currentValue, index, array){
	currentValue.checked = true;
}

function checkDes(currentValue, index, array){
	currentValue.checked = false;
}

function controlarCheckBox(element){
	let checkAll = document.querySelectorAll('td[class=check]>input');
	
	if (element.checked == false){
		checkAll.forEach(checkDes);
	}else{
		checkAll.forEach(checkSel);
	}
	
}


let checkAll = document.querySelector('#all');
checkAll.onclick = function(){controlarCheckBox(this)}
let consultarGuia = document.querySelector("#consultar_guia_button");
consultarGuia.onclick=function(){
	document.querySelector("#formEnviar").action="consultarTrazabilidadGuia.php";
	document.querySelector("#formEnviar").submit();
	
}