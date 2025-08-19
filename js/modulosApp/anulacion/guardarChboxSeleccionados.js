let stateCheck = setInterval(() => {
  if (document.readyState === 'complete') {
    clearInterval(stateCheck);
		    // document ready
		    //capturamos los elementos

		    
			let selectNivel = document.querySelector("input[name=Enviar]");
			

			function seleccionarDatosChbox(){
				let checkboxSelect= document.querySelectorAll("input[value=CHKANULAR]");
				
				  checkboxSelect.forEach(function(checkbox){
				    if(checkbox.checked){
				//    	console.log(checkbox.id);
				    }
				  });
			}
			function guardarRadicados(){
				seleccionarDatosChbox();
				
			}


		    //control de eventos
			selectNivel.onclick = function() {guardarRadicados()};

  }
}, 100);
