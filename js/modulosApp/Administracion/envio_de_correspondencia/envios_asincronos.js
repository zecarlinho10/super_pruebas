
let stateCheck = setInterval(() => {
  if (document.readyState === 'complete') {
    clearInterval(stateCheck);
	    // document ready
	    //capturamos los elementos
		function recogeDatos(objAjax) {
				miTexto=objAjax.responseText;
		        console.log(miTexto);
		    if (objAjax.readyState==4 && objAjax.status==200) {
		        miTexto=objAjax.responseText;
		        console.log(miTexto);
		    }

	    }

	    let xmlHttp = createXmlHttpRequestObject();
	    function cargarMedioRecepcion11(med_envio, objAjax){
	    	let medioEnvio = med_envio.value;
	    	misdatos="mEnvio="+medioEnvio;
	    	data = {
	    		'mEnvio' : medioEnvio
	    	}
	    	objAjax.open("POST", "adm_fenvios.php", true);
	    	objAjax.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
		    objAjax.onreadystatechange=recogeDatos(objAjax);
			objAjax.send(misdatos); //pasar datos como parámetro

		  //   if (objAjax.readyState==4 && objAjax.status==200) {
				// miTexto=objAjax.responseText;
				// console.log(miTexto);
				// //document.getElementById("comp").innerHTML=miTexto;
    // 		}
	    }

		function cargarMedioRecepcion(select){
			
			let medEnvio = select.value;
			if(medEnvio != '0'){
				console.log(medEnvio);
			    datos = {
				  'mEnvio':medEnvio
				};
				var envio = $.post( "./envios_asincronos/admin_envios_ajax.php", datos, function( data ) {
	    	//$( ".result" ).html( data );
			    }).done(function(data) {
			    	$('#medio_recep>select').remove();
			    	$( "#medio_recep" ).append( data );
			    })
			    .fail(function(data) {

			    })
			    .always(function(data) {

				    
			    });				
			}


		}

		let selectEnvio = document.querySelector("#sls_idfenv");
		let selectRecep = document.querySelector("#slc_cmb2");

	    //control de eventos
		//selectEnvio.onchange = function() {cargarMedioRecepcion(this)};




  }
}, 100);



