let stateCheck = setInterval(() => {
  if (document.readyState === 'complete') {
    clearInterval(stateCheck);
		    // document ready
		    //capturamos los elementos



			function mostrarDependencias(select){
				let selectPadre = document.querySelector("#dependencias>select");
				
				let data = {user_cod:0
			    };
				  var jqxhr = $.post( "../peticionesAjax/radiMail/cargueUsuarios.php", data, function(data) {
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
				 
				// Set another completion function for the request above	jqxhr.always(function() {
				jqxhr.always(function() {
				  //alert( "second finished" );
				});
				
			}
			//funcion para traer usuarios por dependencias seleccionadas
			function mostrarUsuarios(){
				
				var depen=$('#depe_select');//Select dependencias
				let selectPadre=document.querySelector("#usuaSelect");//Select de usuarios
				var data = {dependencias:depen.val()};//Dependencias seleccionadas
				var jqxhr = $.post( "../peticionesAjax/radiMail/cargueUsuarios.php", data, function(data) {
				  selectPadre.innerHTML = data;
				  selectPadre.style.display='block';		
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
			mostrarDependencias();
			let selectDepen = document.querySelector("#depe_select");
			
			selectDepen.onchange = function() {mostrarUsuarios()};
			
			

  }
}, 100);
