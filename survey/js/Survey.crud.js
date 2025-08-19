/**
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/
	//Obtenemos las clases
    $('.relevante').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '100%'
    });

	/*$(document).ready(function () {*/

		$(".pick-a-color").pickAColor({
		  showSpectrum           	: true,
			showSavedColors         : true,
			saveColorsPerElement    : true,
			fadeMenuToggle          : true,
			showAdvanced			: true,
			showBasicColors         : true,
			showHexInput            : true,
			allowBlank				: true,
			inlineDropdown			: true
		});
		
	/*});*/

	/*Funciones pertenecientes a guardar el formulario */
	function saveFormAjax () {

		/*var form = $('#FormSurvey');

		$.ajax({
		  	beforeSend:function()
		  	 {
			console.log("antes de enviar");
		  	 },
		   type: "POST",
		   url: "survey/controller/SaveSurveyController.php",
		   data: form.serialize(),
		
		   success: function(resp,resp2){   
				alert("Guardado con exito");
				location.reload();
		   },

		   error: function(jqXHR,estado,error){ //colocar un case
		   		alert("NO se pudo Guardar");
		   },

		    timeout: 10000

		  });*/
		  alert ("HEllo");
	}

	function testing(){
		/*Se verifica si se debe validar todos los campos y como hacerlo */
		saveFormAjax();
	}

 //noty_alert ('Cargado y listo 2' ,'information','bottomRight','','alert("acepto")','alert("cancelo")');
 
	function JustNumber(e) {
		tecla = (document.all) ? e.keyCode : e.which;
		if (tecla==8)
		return true;
		patron =/[0-9\d]/;
		te = String.fromCharCode(tecla);
		return patron.test(te);
	}



