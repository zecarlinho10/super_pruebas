/**
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/
            var camposRequeridos;
	iniciar();

	function iniciar(){
		//$( "#micombo" ).combobox();
		//Obtenemos las condiciones anidadas
		var condAnidadas = setCondicionesAnidadas();
	        setAjaxCondAnidadas(condAnidadas); //cejebuto
		camposRequeridos= setCamposRequeridosCondicionalmente();

		console.log(camposRequeridos);

	}
function groupBy(xs, key) {
  return xs.reduce(function(rv, x) {
    (rv[x[key]] = rv[x[key]] || []).push(x);
    return rv;
  }, {});
};
	function saveForm(){

		/*Se verifica si se debe validar todos los campos y como hacerlo */
		if (!validarFormulario()){
			//console.log("No deberia pasar");
			return;
		}else{
			//console.log("Guarda");
			//saveFormAjax();
            saveFormNormal();
		}

	}
    
    /*Funciones pertenecientes a guardar el formulario */
	function saveFormNormal () {

		var form = $('#FormSurvey');
        var formDatos = form.serialize();
        form.submit();
      
	}
	
	
	/*Funciones pertenecientes a guardar el formulario */
	function saveFormAjax () {

		var form = $('#FormSurvey');
        var formDatos = form.serialize();

		if ( $( "#ACCESOPUBLICO" ).length ) {
 			var accesoPublico = true;
 			var cUrl = "../";
		}else{
			var accesoPublico = false;
			var cUrl = "";
		}
		//console.log(accesoPublico); return 0;
		var fd = new FormData();
        var files = $(':file')[0].files[0]; // en Jquery el # es el id y el : es el tipo
        fd.append('file',files);
		$.ajax({
		  	beforeSend:function()
		  	 {
			//console.log("antes de enviar");
                form.find('input, textarea, button, select, file').attr('disabled','disabled');
		  	 },
		   type: "POST",
           processData: false,
           contentType: false,

		   url: cUrl+"survey/controller/SaveSurveyController.php",
		   data:fd,
		   success: function(resp,resp2){

				if (resp==""){
					if (accesoPublico==true) {
						window.location.href = "enviado.html";
	    	           	return 0;
    	        }

					noty_alert('Guardado con exito los archivos.','success','bottomRight','location.reload()');
				}else{

					if (accesoPublico==true) {
						//window.location.href = "error.html";
	    	           	return 0;
    	            }

					noty_alert('NO SE PUDO GUARDAR -> <pre>'+ resp +'</pre>','error','bottomRight','','','',false);
                    form.find('input, textarea, button, select').removeAttr("disabled");
				}
		   },

		   error: function(jqXHR,estado,error){ //colocar un case
		   		//alert("NO se pudo Guardar");
		   		noty_alert('OCURRIO UN ERROR FATAL : '+jqXHR,'error','bottomRight');
                form.find('input, textarea, button, select').removeAttr("disabled");
		   },

		    timeout: 10000

		  });
        
        // Aqui guardamos los datos... 
		$.ajax({
		  	beforeSend:function()
		  	 {
			//console.log("antes de enviar");
                form.find('input, textarea, button, select, file').attr('disabled','disabled');
		  	 },
		   type: "POST",
           processData: false,
           contentType: false,

		   url: cUrl+"survey/controller/SaveSurveyController.php",
		   data:formDatos,
		   success: function(resp,resp2){

				if (resp==""){
					if (accesoPublico==true) {
						window.location.href = "enviado.html";
	    	           	return 0;
    	        }

					noty_alert('Guardado con exito los datos','success','bottomRight','location.reload()');
				}else{

					if (accesoPublico==true) {
						//window.location.href = "error.html";
	    	           	return 0;
    	            }

					noty_alert('NO SE PUDO GUARDAR -> <pre>'+ resp +'</pre>','error','bottomRight','','','',false);
                    form.find('input, textarea, button, select').removeAttr("disabled");
				}
		   },

		   error: function(jqXHR,estado,error){ //colocar un case
		   		//alert("NO se pudo Guardar");
		   		noty_alert('OCURRIO UN ERROR FATAL : '+jqXHR,'error','bottomRight');
                form.find('input, textarea, button, select').removeAttr("disabled");
		   },

		    timeout: 10000

		  });        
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
	* Recorremos la clase
	*/
	function setCondicionesAnidadas(){

		var condAnidadas = new Array();

		//Obtenemos todos los selectores
		var select = document.getElementsByTagName("select");
		//Recorremos todos los selectores
		jQuery.each(select, function( index ) {
			//El selector que tiene el atributo nested, se toma ese atributo y se genera el ajax
	  		if (select[index].hasAttribute("nested")) {
	  			//console.log($( this ));
	  			condAnidadas[index] = $( this ).attr("nested");

                //Obtengo el DOOM del selector que tiene la propiedad nested, a este le añado el evento focus que llame a la funcion onrefrehs y le paso como parametro el valor de la propedad nested
                var oneSelect = document.getElementById(select[index].id);
                oneSelect.addEventListener('focus',function(e){ onrefresh(condAnidadas[index],select[index]); }, true);

	  		}

		});
		// where ID_DEPARTAMENTO = $P7
		return condAnidadas;
	}
function updateInputsRequired(select){
    jQuery.each(select,function(index){
	console.log(select[index].condicion);
	console.log(index);
	if($('#'+select[index].idVal).val()===select[index].condicion){
	    console.log($('#'+select[index].idInput));	// 
	    $('#'+select[index].idInput).prop('required',true);
	}else{
	    $('#'+select[index].idInput).prop('required',false);
	}
    })
    /*
    if($('#'+select).val()=== condicion){
	oneInput.required=true;
    }else{
	oneInput.required=false;
    }*/
}
/**
	* Recorremos la clase
	*/
	function setCamposRequeridosCondicionalmente(){

		var condAnidadas = new Array();

		//Obtenemos todos los selectores
	    var inputs = document.getElementsByTagName("input");
	    //Recorremos todos los selectores
		jQuery.each(inputs, function( index ) {
			//El selector que tiene el atributo nested, se toma ese atributo y se genera el ajax
	  		if (inputs[index].hasAttribute("nested")) {
	  			//console.log($( this ));
	  			condAnidadas[index] = $( this ).attr("nested");

			    //Obtengo el DOOM del selector que tiene la propiedad nested, a este le añado el evento focus que llame a la funcion onrefrehs y le paso como parametro el valor de la propedad nested
			    condAnidadas[index] = {
				idVal:condAnidadas[index].split('=')[0],
				condicion:condAnidadas[index].split('=')[1],
				idInput:inputs[index].id
			    };
	  		}

		});
	    condAnidadas=groupBy(condAnidadas,'idVal');
	    jQuery.each(condAnidadas, function(index){
		$('#'+index).on('change',function(event){
		    updateInputsRequired(condAnidadas[index])
		});
	    });
		// where ID_DEPARTAMENTO = $P7
		return condAnidadas;
	}
	/*$.fn.delayPasteKeyUp = function(fn,ms)
	{
		var ms = 500;
		var timer = 0;
		$(this).on("keyup", function()
		{
			clearTimeout(timer);
			timer = setTimeout(fn, ms);
		});
	}; */


 	/* function delayPasteKeyUp (inputSelector,ms)	{
 		//console.log(inputSelector); return 0;
		var timer = 0;
		$(inputSelector).on("keyup", function()
		{
			clearTimeout(timer);
			timer = setTimeout(llamadaAjaxSelector (inputSelector), ms);
		});
	} */

	/* function llamadaAjax (inputSelector){
		timer = 0;
		//delayPasteKeyUp(inputSelector,500);
		clearTimeout(timer);
		timer = setTimeout(llamadaAjaxSelector (inputSelector), 500);
		//console.log("AAA");
		// llamadaAjaxSelector(inputSelector);

	} */

	function llamadaAjax (inputSelector){
		// console.log('A'); console.log(inputSelector); return 0;

		if ( $( "#ACCESOPUBLICO" ).length ) {
 			var accesoPublico = true;
 			var cUrl = "../";
		}else{
			var accesoPublico = false;
			var cUrl = "";
		}

		nameIS = inputSelector.id;

		tamano = $( "input[id='"+nameIS+"']" ).val().length;
		//console.log(tamano); return 0;

		valor = $( "input[id='"+nameIS+"']" ).val();
		//Obtnemos el atributo sql ENCRIPTADO para enviar el jquery
		var sql = $( "input[id='"+nameIS+"']" ).parent().siblings('select').attr('sql');
		var nested = $( "input[id='"+nameIS+"']" ).parent().siblings('select').attr('nested');
		var idObject = $( "input[id='"+nameIS+"']" ).parent().siblings('select').attr('id');

		//SI EL SELECTOR TIENE LA PROPIEDAD NESTED, PROCEDEMOS A HACERLA PARTE DEL AJAX
		if (typeof nested !== typeof undefined && nested !== false) {
			//Si tiene nested !

		    // Remplazo la variable por su correspondiente
	        var condAnidadas = getObjetos(nested);

	        var whereFinal = nested;

		        //Recorremos los objetos involucrados y comparamos el id
		        jQuery.each(condAnidadas, function( j ) {

		            //Mientras el objeto no sea nulo
		            if (condAnidadas[j]!=null) {

		                //Siempre y cuando este definido
		                if ($("#"+condAnidadas[j]).attr('id') !== undefined ){
		                    idSelector = $("#"+condAnidadas[j]).attr('id');
		                    var newVal = $( "#"+condAnidadas[j]+" option:selected" ).val();
		                    whereFinal = whereFinal.replace("$"+idSelector,"'"+newVal+"'");
		                }else{
		                    whereFinal =whereFinal.replace("$"+condAnidadas[j],"''");
		                }
		            }

		        });//Terminamos de recorrer objetos anidados.


		}else{
			whereFinal = "";
		}

		//console.log(idObject);
		tamanoOption = $('#'+idObject+ ' option').length;

		if (tamano>2) {

			//busquedaAjax = true;

			 busquedaAjax = false;

			 if (parseInt(tamanoOption)==0 && tamano == 3 ) {

				busquedaAjax = true;

			}else{

				if (parseInt(tamanoOption) < 20 ) {
					busquedaAjax = true;
				}else{
					busquedaAjax = false;
				}

			}

			if (parseInt(tamano) < 20 ) {
					busquedaAjax = true;
			}else{
					busquedaAjax = false;
			}

			/* if (tamano==6 || tamano == 15 || tamano >=20) {
				busquedaAjax = true;
			} */

			 if ( busquedaAjax == true ) {

			 //var input = this.input; //idObject
			 var input = document.getElementById("#"+idObject); //idObject

			$.ajax({
			   async:false,
			   type: "POST",
			   url: cUrl+"survey/controller/AjaxSelectorController.php",
			   data: {valor: valor, sql: sql,whereFinal:whereFinal},

			   success: function(resp,resp2){

			   		var resp = jQuery.parseJSON(resp);
					if (resp[0]==true){
						//noty_alert('Select Refrescado','success','bottomRight');

						//console.log(idObject);
						setValueJsonSelect( resp[1], idObject );

						//input.autocomplete( "widget" ).is( ":visible" );
						//$("#"+idObject).autocomplete( "widget" ).is( ":visible" );

						 //$("#"+idObject).children('option').hide();
    					 //$("#"+idObject).children('option').show();

					}else{
						noty_alert('Error -> <pre>'+ resp +'</pre>','error','bottomRight','','','',false);
					}

			   },

			   error: function(jqXHR,estado,error){ //colocar un case
			   		//alert("NO se pudo Guardar");
			   		noty_alert('OCURRIO UN ERROR FATAL : '+jqXHR,'error','bottomRight');
			   },

			    timeout: 10000

			  });

			 }

		}else{
			deleteOptionSelect('#'+idObject);
		}

	}

    function onrefresh (condicionAnidada,objectSelect){
        // condicionAnidada = 'ID_DEPARTAMENTO = $P1 OR CESAR = $P2 AND BUELVAS = $P3';
        var condAnidadas = getObjetos(condicionAnidada);

        var whereFinal = condicionAnidada;

        //console.log(condAnidadas); return;

        //Recorremos los objetos involucrados y comparamos el id
        jQuery.each(condAnidadas, function( j ) {

            // Obtener y modificar los datos
            // var objectSelect = condAnidadas[j];
            // var idSelector = objectSelect.id;

            //Mientras el objeto no sea nulo
            if (condAnidadas[j]!=null) {

                //Siempre y cuando este definido
                if ($("#"+condAnidadas[j]).attr('id') !== undefined ){
                    //console.log( $("#"+condAnidadas[j]).attr('id') );
                    idSelector = $("#"+condAnidadas[j]).attr('id');
                    var newVal = $( "#"+condAnidadas[j]+" option:selected" ).val();
                    whereFinal = whereFinal.replace("$"+idSelector,"'"+newVal+"'");
                    //console.log('1');
                }else{
                    //console.log('2');
                    //Por un valor nulo
                    whereFinal =whereFinal.replace("$"+condAnidadas[j],"''");
                }
            }

        });//Terminamos de recorrer objetos anidados.

        //console.log('>'+objectSelect.id );
        refresSelectAjax(objectSelect.id,whereFinal);
        //$('#'+objectSelect.id).click();
        //$('#s').attr('size',$('#s option').length);
        //$('#'+objectSelect.id).attr('size',$('#'+objectSelect.id+' option').length);

    }

	/**
	* Construyo los ajax para las condiciones anidadas
	**/
	function setAjaxCondAnidadas (condAnidadas){

		var selecOrigenInvolucrado = new Array();

		//Se debe realizar un procedimiento inverso, recorrer todos los selectores y agregar el atributo para el ajax
		//Recorremos todas las condiciones anidadas
		jQuery.each(condAnidadas, function( index ) {
			//Recorremos si y solo si no este nulo
			if(condAnidadas[index] != null){
				// Array de Objetos involucrados
				selecOrigenInvolucrado =  getObjetos(condAnidadas[index]);
				//Obtenemos todos los selectores
				//var select = document.getElementsByTagName("select");

				//console.log(selecOrigenInvolucrado);

				//Recorremos los objetos involucrados y comparamos el id
				jQuery.each(selecOrigenInvolucrado, function( j ) {

					//Mientras el objeto no sea nulo
					if (selecOrigenInvolucrado[j]!=null) {
						//Obtener y modificar los datos
						var objectSelect = selecOrigenInvolucrado[j];
						$( "#" + selecOrigenInvolucrado[j] ).attr( "onchange", "selectRefres("+objectSelect+","+index+");" );
						//console.log($( "#" + selecOrigenInvolucrado[j] ));
					}

				});//Terminamos de recorrer objetos anidados.

			}// fin if
		});//Terminamos de recorrer condAnidadas

	}

	/**
	* Se obtienen todos los objetos involucrados en una de las condiciones
	*/
	function getObjetos(condicion){

		var preguntas = new Array();

		//Separo por las variables
		res = condicion.split("$");
		//console.log(res);

		for (var i = 1; i < res.length; i++) {
			auxS = String(res[i]);
			//console.log(auxS);
			aux = auxS.split(" ");
			if (aux[0]!='') {
				preguntas[i] = aux[0];
			}
		}
		//console.log(preguntas);
		return preguntas;
	}


	function selectRefres(objectSelect,indexDestino){
		//Corresponde el objeto, se reemplaza por this
		// el indexDestino es el id en el cuando recorre el seletor, y sabemos a que selector corresponde

		var idSelector = objectSelect.id;
		var newVal = $( "#"+idSelector+" option:selected" ).val();

		//Obtenemos todos los selectores
		var select = document.getElementsByTagName("select");
		//obtenemos el selector destino
		selectDestino = select[indexDestino];
		idenSelectDestino = '#'+selectDestino.id;

        //Desabilitamos el selector de destino
        /////enabledDisabledSelect(idenSelectDestino,false);
        $( idenSelectDestino+ 'option[value=""]').attr("selected",true);

        deleteOptionSelect(idenSelectDestino);
        $(idenSelectDestino).append($('<option>', {
            value: "",
            text : '-- Seleccione --'
        }));

        /*
		//Si es nulo, borramos las opciones del destino
		if (newVal == "") {
			//Desabilitamos el selector de destino
			enabledDisabledSelect(idenSelectDestino,false);
			$( idenSelectDestino+ 'option[value=""]').attr("selected",true);

			deleteOptionSelect(idenSelectDestino);
			$(idenSelectDestino).append($('<option>', {
		        value: "",
		        text : '-- Seleccione --'
		    }));


		}else{

			//Habilitamos el selector de destino
			enabledDisabledSelect(idenSelectDestino,true);

			whereInicial = selectDestino.getAttribute("nested");
			whereFinal=whereInicial.replace("$"+idSelector,"'"+newVal+"'");

			//console.log(whereFinal);
			refresSelectAjax(selectDestino.id,whereFinal);

		}
        */

	}

	function deleteOptionSelect(identificador = '', accion = true){
		//Si es true, se elimina
		if (accion == true) {
			$(identificador+' option').remove();
			$( identificador).siblings('div').children('ul li').remove();
			//$( identificador).siblings('button').children('span').val('-- seleccione --');
		}
	}

	function enabledDisabledSelect(identificador = '',accion = true){
		//Si es true, se muestra
		if (accion == true) {
			$( identificador).prop( "disabled", false );
			$( identificador).siblings('button').removeClass( "disabled" );
			$( identificador).parent().prop( "disabled", false );
		}else{
			$( identificador).prop( "disabled", true );
			$( identificador).siblings('button').addClass( "disabled" );
			$( identificador).parent().prop( "disabled", true );
		}
	}

	/*Funciones pertenecientes a guardar el formulario */
	function refresSelectAjax (idObject = '',whereFinal ='') {

		if(whereFinal == '' || whereFinal == null){
			//noty_alert('No se puede cargar','error','bottomRight');
		}

		if ( $( "#ACCESOPUBLICO" ).length ) {
 			var accesoPublico = true;
 			var cUrl = "../";
		}else{
			var accesoPublico = false;
			var cUrl = "";
		}

		//Obtenemos el id del proyecto
		var id_encuesta = $("#id_encuesta").val();
		var option = 'refresSelect';

		//console.log(idProyecto);
		//console.log(idObject);
		//console.log(whereFinal);

		$.ajax({
			async:false,
		  	beforeSend:function()
		  	 {
				//$("#wrapper").LoadingOverlay("show");
		  	 },
		   type: "POST",
		   url: cUrl+"survey/controller/ComplementAjaxSurvey.php",
		   data: {id_encuesta:id_encuesta,option:option,idObject:idObject,whereFinal:whereFinal},
		   success: function(resp){
				//alert("Guardado con exito");
				/*
				console.log(typeof(resp[0]));
				if (resp[1].isArray) { */


					var resp = jQuery.parseJSON(resp);
					if (resp[0]==true){
						//noty_alert('Select Refrescado','success','bottomRight');
						selectJson( resp[1], idObject );
					}else{
						noty_alert('Error -> <pre>'+ resp +'</pre>','error','bottomRight','','','',false);
					}
				/*
				}else{
					noty_alert('Error -> <pre> No se puede mostrar : <br> Este parametro podria estar mal construido </pre>','error','bottomRight','','','',false);
				} */
				$("#wrapper").LoadingOverlay("hide");
                //$('#'+idObject).click();
		   },

		   error: function(jqXHR,estado,error){ //colocar un case
		   		//alert("NO se pudo Guardar");
		   		noty_alert('OCURRIO UN ERROR FATAL : '+jqXHR,'error','bottomRight');
		   		$("#wrapper").LoadingOverlay("hide");
		   },

		    timeout: 10000

		  });
	}


    	function selectJson (data,identificador) {

    		identificador = '#'+identificador;

    		//Reiniciamos los selects
    		deleteOptionSelect(identificador);
    		var datos = "";
    		var ul = "";


    		//<option value=""> -- Seleccione -- </option>
    		//Agregamos los datos en el select
			    $(identificador).append($('<option>', {
			        value: "",
			        text : '-- Seleccione --'
			    }));

    		//Recorremos la data del json
    		$.each(data, function (key, value) {

    			//Agregamos los datos en el select
			    $(identificador).append($('<option>', {
			        value: key,
			        text : value
			    }));

			});

			//var option = '<option value="'+key+'">'+value+'</option>';

  		} //Fin funcion tablejson


    	function setValueJsonSelect (data,identificador) {

    		identificador = '#'+identificador;

    		//Reiniciamos los selects
    		deleteOptionSelect(identificador);
    		var datos = "";
    		var ul = "";


     		//Recorremos la data del json
    		$.each(data, function (key, value) {

    			//Agregamos los datos en el select
			    $(identificador).append($('<option>', {
			        value: key,
			        text : value
			    }));

			});

  		} //Fin funcion tablejson


		function displayFirtsElement (elemento){
			//console.log(elemento);

			if ( $( "#ACCESOPUBLICO" ).length ) {
	 			var accesoPublico = true;
	 			var cUrl = "../";
			}else{
				var accesoPublico = false;
				var cUrl = "";
			}

			nameDrop = elemento.name;

			//Obtnemos el atributo sql ENCRIPTADO para enviar el jquery
			var sql = $( "a[name='"+nameDrop+"']" ).parent().siblings('select').attr('sql');
			var nested = $( "a[name='"+nameDrop+"']" ).parent().siblings('select').attr('nested');
			var idObject = $( "a[name='"+nameDrop+"']" ).parent().siblings('select').attr('id');

			var valor = "";


			//SI EL SELECTOR TIENE LA PROPIEDAD NESTED, PROCEDEMOS A HACERLA PARTE DEL AJAX
			if (typeof nested !== typeof undefined && nested !== false) {
				//Si tiene nested !

			    // Remplazo la variable por su correspondiente
		        var condAnidadas = getObjetos(nested);

		        var whereFinal = nested;

			        //Recorremos los objetos involucrados y comparamos el id
			        jQuery.each(condAnidadas, function( j ) {

			            //Mientras el objeto no sea nulo
			            if (condAnidadas[j]!=null) {

			                //Siempre y cuando este definido
			                if ($("#"+condAnidadas[j]).attr('id') !== undefined ){
			                    idSelector = $("#"+condAnidadas[j]).attr('id');
			                    var newVal = $( "#"+condAnidadas[j]+" option:selected" ).val();
			                    whereFinal = whereFinal.replace("$"+idSelector,"'"+newVal+"'");
			                }else{
			                    whereFinal =whereFinal.replace("$"+condAnidadas[j],"''");
			                }
			            }

			        });//Terminamos de recorrer objetos anidados.


			}else{
				whereFinal = "";
			}

			//console.log(whereFinal); return 0;
      var formData = new FormData();
			$.each(files, function(key, value){
				formData.append(key, value);
			})
			$.ajax({
			   async:false,
			   type: "POST",
			   url: cUrl+"survey/controller/AjaxSelectorController.php",
			   data: {valor: valor, sql: sql,whereFinal:whereFinal, formData},

			   success: function(resp,resp2){

			   		var resp = jQuery.parseJSON(resp);
					if (resp[0]==true){
						//noty_alert('Select Refrescado','success','bottomRight');

						//console.log(resp[1]);
						setValueJsonSelect( resp[1], idObject );
					}else{
						noty_alert('Error -> <pre>'+ resp +'</pre>','error','bottomRight','','','',false);
					}

			   },

			   error: function(jqXHR,estado,error){ //colocar un case
			   		//alert("NO se pudo Guardar");
			   		noty_alert('OCURRIO UN ERROR FATAL : '+jqXHR,'error','bottomRight');
			   },

			    timeout: 10000

			  });

		}
