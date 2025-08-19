let stateCheck = setInterval(() => {
  if (document.readyState === 'complete') {
    clearInterval(stateCheck);
		    // document ready
		    //capturamos los elementos


			let selectNivel = document.querySelector("select[name=nivelRad]");
			let selectDepen = document.querySelector("#dependencia > td> select");
			let selectUsuar = document.querySelector("#usuario > td> select");

			function mostrarDependencias(select){
				let dependencias = document.querySelector("#dependencia");
				let usuario = document.querySelector("#usuario");
				if(select.value == '3'){
					dependencias.style.display = 'block';
				}else{
					dependencias.style.display = 'none';
					usuario.style.display = 'none';
				}
			}
			//funcion para traer usuarios por dependencias seleccionadas
			function mostrarUsuarios(select,usuaSelect=null){
				let usuarios = document.querySelector("#usuario"); 
				let selectPadre = document.querySelector("#usuario > td"); 

				//parte ajax

				let depeAEnviar = $("#dependencia > td> select");
				let numRadicado = $("#numRadicado");
				let data = {dependencias:depeAEnviar.val(),
							numRadicado: numRadicado.val()
						   };

				var jqxhr = $.post( "../peticionesAjax/radicado/seguridad.php", data, function(data) {
				  selectPadre.innerHTML = data;
				})
				  .done(function() {
				    //alert( "second success" );
				  })
				  .fail(function() {
				    selectPadre.innerHTML = 'Error de servidor';
				  })
				  .always(function() {
				    //alert( "finished" );
				  });
				 
				// Perform other work here ...
				 
				// Set another completion function for the request above
				jqxhr.always(function() {
				  //alert( "second finished" );
				});

				usuarios.style.display = 'block';

			}


		    //control de eventos
			selectNivel.onchange = function() {mostrarDependencias(this)};
			selectDepen.onchange = function() {mostrarUsuarios(this, selectUsuar)};

  }
}, 100);
