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

    //$("#field_type").val('');

	/* Cambiamos el display en el formulario para que se muestre el tipo de datos */
	$("#field_type").change(function() {

		var a = $("#field_type").val();
		switch(a) {
		    case 'select_one':
			    $( "#div_field_choicename" ).show( "2000");
    			$('#select_lista').prop( "disabled", false );
    			toogleHoriVert(false);
    			toogleTextArea(false);
		        break;

		    case 'select_multiple':
		        $('#div_field_choicename').show("2000");
		        $('#select_lista').prop( "disabled", false );
		        toogleHoriVert(false);
		        toogleTextArea(false);
		        break;

		    case 'radio':
		        $('#div_field_choicename').show("2000");
		        $('#select_lista').prop( "disabled", false );
		        toogleHoriVert(true);
		        toogleTextArea(false);
		        break;

		    case 'check':
		        $('#div_field_choicename').show("2000");
		        $('#select_lista').prop( "disabled", false );
		        toogleHoriVert(true);
		        toogleTextArea(false);
		        break;

		    case 'note':
		    	$('#div_field_choicename').hide("2000");
		        $('#select_lista').prop( "disabled", true );
		        toogleHoriVert(false);
		    	toogleTextArea(false);
		    	break;

		    case 'aveas':
		    	$('#div_field_choicename').hide("2000");
		        $('#select_lista').prop( "disabled", true );
		        toogleHoriVert(false);
		    	toogleTextArea(false);
		    	break;

          case 'file':
            $('#div_field_choicename').hide("2000");
              $('#select_lista').prop( "disabled", true );
              toogleHoriVert(false);
            toogleTextArea(false);
            break;

		default:
			$('#div_field_choicename').hide("2000");
			$('#select_lista').prop( "disabled", true );
			toogleHoriVert(false);
			toogleTextArea(true);
		}
	});

	function toogleHoriVert(estado){

		/*Si es true se Muestra, si es falso no se muestran y se desabilitan*/
		if (estado === true) {
		        //Horizontal y Vertical
		        $('#div_field_appearence').show("2000");
		        $('#btn_horizontal').removeAttr("disabled");
		        $('#btn_vertical').removeAttr("disabled");
				//$('#btn_horizontal input').prop( "checked", false );
		}else{
			//Horizontal y Vertical
		        $('#div_field_appearence').hide("2000");
				$('#btn_horizontal').attr("disabled");
		        $('#btn_vertical').attr("disabled");
		        //$('#btn_horizontal input').prop( "checked", true );
		}

	}

	function toogleTextArea(estado){

		if (estado === true) {
			$('#div_input_area').show("2000");
		}else{
			$('#div_input_area').hide("2000");
		}
	}




function JustNumber(e) {
	   tecla = (document.all) ? e.keyCode : e.which;

	   if (tecla==8)
	   		return true;

	   patron =/[0-9\d]/;

	   te = String.fromCharCode(tecla);
	   return patron.test(te);
}

	/**
	* Pregunta si se desea eliminar la pregunta
	*/
	function confirmDeleteField(idpk,idProyecto){
		noty_alert ('¿ Seguro que desea eliminar la pregunta ? ' ,'confirm','center','','deleteField('+idpk+','+idProyecto+')');
	}
	/*
	* Eliminamos la pregunta
	*/
	function deleteField(idpk,idProyecto){
		/*Redireccionamos al controlador para que se pueda eliminar*/
		window.location.href = "index.php?mod=Survey&controlador=FieldSurvey&accion=delete&id="+idpk+"&idProyecto="+idProyecto;
	}

	function hideOrShow(elem,idpk,idProyecto,ocultar=false){
		/* Ocultar = true lo oculta, false lo Muestra */
		 //var id = $(elem).attr("id");

		$.ajax({
			beforeSend:function(){
				//$(elem).parent().html('<i class="fa fa-circle-o-notch fa-spin fa-fw"></i>');
				$("#td_"+idpk).html('<i class="fa fa-circle-o-notch fa-spin fa-fw"></i>');
		  	 },
		   type: "POST",
		   url: "controller/QuestionAjaxController.php",
		   data:  {idpk:idpk,idProyecto:idProyecto,ocultar:ocultar},

		   success: function(resp,resp2){
		   		var resp = jQuery.parseJSON(resp);
		   		$(elem).parent().html('');

		   		if (resp[0]) {
					//$(elem).parent().html(resp[1]);
					$("#td_"+idpk).html(resp[1]);
					return 0;
		   		}else{
		   			noty_alert ('Ocurrio un error '+resp[2] ,'error','bottomRight');
		   		}

				//location.reload();
		   },

		   error: function(jqXHR,estado,error){ //colocar un case
		   		noty_alert ('No se pudo actualizar: '+jqXHR ,'error','bottomRight');
		   },

		    timeout: 10000

		  });

	}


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

	noty_alert ('Cargado y funcional' ,'information','bottomRight','','alert("acepto")','alert("cancelo")');


	$( "#config_choice" ).click(function() {

		$("#formField").LoadingOverlay("show");
		$("#formField").find('input, textarea, button, select').attr('disabled','disabled');

  		//Ocultamos las Preguntas.
  		$('#div_list_question').hide(200);

  		//Mostramos el crudChoice
  		$('#div_crud_choice').show(200);

	});




	$( "#cerrar_cancelar_choice" ).click(function() {

		$("#formField").LoadingOverlay("hide");
		$("#formField").find('input, textarea, button, select').prop("disabled", false);

  		//Ocultamos las Preguntas.
  		$('#div_list_question').show(200);

  		//Mostramos el crudChoice
  		$('#div_crud_choice').hide(200);

  		//Eliminamos Todos los Atributos
  		$('#basic_choice tr').remove();
  		$('#nameSelector').val('');
  		$('#descriptSelector').val('');



	});


		function agregarCampo(){

		var t = new Date();
		var NewId = 't'+t.getHours()+''+t.getSeconds()+''+t.getMilliseconds();

			//Plantillas y clonar elementos Grupos
			var plaCho = $('#plantillaChoice').clone();
			var plaCho = $(plaCho).html().replace(/%Id%/g, NewId);

			$('#basic_choice').append(plaCho);

			event.stopPropagation();
		}

		//agregar elementos
		$( "a[name='agregar_choice']" ).on( "click", function(event) {

			var t = new Date();
			var NewId = 't'+t.getHours()+''+t.getSeconds()+''+t.getMilliseconds();

			//Plantillas y clonar elementos Grupos
			var plaCho = $('#plantillaChoice').clone();
			var plaCho = $(plaCho).html().replace(/%Id%/g, NewId);
			$('#basic_choice').prepend(plaCho);

			event.stopPropagation();

		});

		function eliminarCampo(elemento){
			$('#'+elemento).remove();
		}

  		$("#EnviarFormulario").on("click", function(e){

  			if ($("#tablaChoice tr").length <= 1) {
  				noty_alert ('Debe Agregar Por lo menos un Elemento' ,'warning','bottomRight');
  				return 0;
  			}

		/*Se verifica si se debe validar todos los campos y como hacerlo */
		if (!validarFormularioChoice()){
			//console.log("No deberia pasar");
			return;
		}else{

            e.preventDefault();
            var formData = new FormData(document.getElementById("form_crud_choice"));
            $.ajax({
                url: "controller/ChoiceAjaxControler.php",
                type: "post",
                dataType: "html",
                data: formData,
                cache: false,
                contentType: false,
	     		processData: false
            })
                .done(function(res){
					var res = jQuery.parseJSON(res);
                	if (res[0]==true){

						var nameSelector = $('#nameSelector').val();
						nameSelector = nameSelector.replace(/ /g, "_");
						nameSelector = nameSelector.toLowerCase();
						var descriptSelector = $('#descriptSelector').val();
						$('#select_lista').append('<option value="'+nameSelector+'" selected="selected">'+descriptSelector+'</option>');
						$( "#cerrar_cancelar_choice" ).click();
						noty_alert ('Selector Agregado Correctamente' ,'success','bottomRight');

                	}else{
                		 noty_alert ('Ocurrio un Error, No se pudo Agregar: '+res[1] ,'error','bottomRight');
                	}


                });
       	}

        });


		//Validamos el Formulario
	function validarFormularioChoice (){
		return $("#form_crud_choice").valid();
	}
