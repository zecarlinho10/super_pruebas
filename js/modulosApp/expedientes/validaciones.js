let stateCheck = setInterval(() => {
  if (document.readyState === 'complete') {
    clearInterval(stateCheck);
		    // document ready
		    //capturamos los elementos

			function validarLimite(objeto, limit){
				let caracteres = objeto.value.length;
				if(caracteres>limit){
					objeto.style.backgroundColor = 'eed5d2';
				}else{
					objeto.style.backgroundColor = 'white';
				}
			}
			function validarInputsVacios(){
				let vacios = 0;
			  let inputs = document.querySelectorAll('input[type=text]');
			  let listasDesplegables = document.querySelectorAll('select');
			  let areasTexto = document.querySelectorAll('textarea');

			  inputs.forEach(function(input){
			  	if(input.value.trim() ==""){
			  		input.style.backgroundColor = 'eed5d2';
			  		vacios++;
			  	}
			  });

			  listasDesplegables.forEach(function(lista){
			  	if(lista.value =="0" && lista.name != "nivelExp"){
			  		lista.style.backgroundColor = 'eed5d2';
			  		vacios++;
			  	}
			  });

			  areasTexto.forEach(function(textar){
			  	if(textar.value ==""){
			  		
			  		textar.style.backgroundColor = 'eed5d2';
			  		vacios++;
			  	}else{
			  		if(textar.name == "nombreExpediente"){
			  			validarLimite(textar,60);
			  		}else{
			  			validarLimite(textar,250);
			  		}
			  		
			  	}
			  });
			  return vacios;

			}

			let formulario = document.querySelector("form[name=TipoDocu]");
		    let submitCrearExp = formulario.querySelector("input[type=submit]");
		    let textAreNombExp = document.querySelector("#nombExp");
		    let textAresuntExp = document.querySelector("#asunExp");

		    
		    $('input[name=crearExpediente]').click(function() {
  				let vacios = validarInputsVacios();
  				if(vacios>0){
  					return false;	
  				}
  				
			});

		    //control de eventos
			textAreNombExp.onkeyup = function() {this.value=this.value.toUpperCase()};
		    textAresuntExp.onkeyup = function() {this.value=this.value.toUpperCase()};
		    submitCrearExp.onclick = function() {validarInputsVacios()};


  }
}, 100);



