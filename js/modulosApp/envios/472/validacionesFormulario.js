// Variables y constantes
let contrato = document.querySelector("#contrato");
let servicio = document.querySelector("#servicio");
let forma_pago = document.querySelector("#forma_pago");


//Inicializacion y Listeners
document.addEventListener("DOMContentLoaded", function() {
    contrato.addEventListener("change",function(){
    	document.formEnviar.submit();
    })
    servicio.addEventListener("change",function(){
    	document.formEnviar.submit();
    })
	});
	if(contrato.selectedIndex!=0 && servicio.selectedIndex!=0 && forma_pago.selectedIndex!=0){
		habilitarSolicitudGuia();
	}

// Funciones

// validar selects vacios
function validarValor(currentValue, index, array){
	let parametrosDiv = document.querySelector("#parametros");
	let parametros = parametrosDiv.querySelectorAll('select');
	let validaDatos=0;
	for (var i = 0; i < parametros.length; i++) {
		if(parseInt(parametros[i].value, 10)>0){
			validaDatos++;	
		}
		
	}
	if(validaDatos<3){
		deshabilitarSolicitudGuia();
		document.querySelector("#wid-id-1").style.display="none";
	}else{
		habilitarSolicitudGuia();
	}

}

function checkSel(currentValue, index, array){
	currentValue.checked = true;
}

function checkDes(currentValue, index, array){
	currentValue.checked = false;
}

function habilitarSolicitudGuia(){
	let areaSolicitarGuia = document.querySelector("#solicitar_guia");
	areaSolicitarGuia.innerHTML='<input type="button" value="Continuar" name="continuar" class="btn btn-primary">';
}

function deshabilitarSolicitudGuia(){
	let areaSolicitarGuia = document.querySelector("#solicitar_guia");
	areaSolicitarGuia.innerHTML='';
}

function controlarCheckBox(element){
	let checkAll = document.querySelectorAll('td[class=check]>input');
	
	if (element.checked == false){
		checkAll.forEach(checkDes);
	}else{
		checkAll.forEach(checkSel);
	}
	
}
validarValor(1,1,1);


contrato.onchange = function() {validarValor(this)};
servicio.onchange = function() {validarValor(this)};
forma_pago.onchange = function() {validarValor(this)};
let inputSolicitarGuia = document.querySelector("input[name=continuar]");
inputSolicitarGuia.onclick=function(){
	document.querySelector("#wid-id-1").style.display="block";
	deshabilitarSolicitudGuia();
};

let checkAll = document.querySelector('#all');
checkAll.onclick = function(){controlarCheckBox(this)}

let solicitarGuia = document.querySelector('#solicitar_guia_button');

solicitarGuia.onclick=function(){
	
	document.querySelector("#formEnviar").action="solicitarGuia.php";
	document.querySelector("#formEnviar").submit();
	
}
if(document.querySelector("#solicitar_guia_button")){
	deshabilitarSolicitudGuia();
}