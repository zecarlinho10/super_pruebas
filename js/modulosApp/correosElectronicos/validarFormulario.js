

let sendForm=document.querySelector('#save');

sendForm.onclick=function(){
	let validacion=true;
	let mail_host=document.querySelector('#mail_host');
	let mail=document.querySelector('#mail');
	let pass=document.querySelector('#pass');
	let usuaSelect=document.querySelector('#usuaSelect');

	if(!mail_host.value){
		validacion = false;
	}

	if(!mail.value){
		validacion = false;
	}
		
	if(!pass.value){
		validacion = false;
	}
	
	if(!usuaSelect.value){
		validacion = false;
	}
				
	return validacion;
};
