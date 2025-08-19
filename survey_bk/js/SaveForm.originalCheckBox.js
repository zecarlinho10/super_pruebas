/**
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/
	iniciar();

	function iniciar(){
		//$( "#micombo" ).combobox();
		//Obtenemos las condiciones anidadas
		var condAnidadas = setCondicionesAnidadas();
		setAjaxCondAnidadas(condAnidadas); //cejebuto
		//console.log(condAnidadas);
	
	}

	function saveForm(){

		/*Se verifica si se debe validar todos los campos y como hacerlo */
		if (!validarFormulario()){
			//console.log("No deberia pasar");
			return;
		}else{
			//console.log("Guarda");
			saveFormAjax();
		}
		
	}

	/*Funciones pertenecientes a guardar el formulario */
	function saveFormAjax () {

		var form = $('#FormSurvey');

		if ( $( "#ACCESOPUBLICO" ).length ) {
 			var accesoPublico = true;
 			var cUrl = "../";
		}else{
			var accesoPublico = false;
			var cUrl = "";
		}
		//console.log(accesoPublico); return 0;
            
		$.ajax({
		  	beforeSend:function()
		  	 {
			//console.log("antes de enviar");
                form.find('input, textarea, button, select').attr('disabled','disabled');
		  	 },
		   type: "POST",
		   url: cUrl+"survey/controller/SaveSurveyController.php",
		   data: form.serialize(),

		   success: function(resp,resp2){   

				if (resp==""){
					if (accesoPublico==true) {
						window.location.href = "enviado.html";
	    	           	return 0;
    	            }

					noty_alert('Guardado con exito','success','bottomRight','location.reload()');	
				}else{

					if (accesoPublico==true) {
						window.location.href = "error.html";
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

	  			//Disabled ? 
	  			//$( "#"+select[index].id ).prop( "disabled", true );
                //$( "#"+select[index].id  ).attr( "onchange", "onrefresh("+condAnidadas[index]+");" );
                //$( "#"+select[index].id  ).attr( "onClick", "onrefresh("+condAnidadas[index]+");" );
                //$( "#"+select[index].id  ).attr( "focusin", "onrefresh('cesar');" );

	  		}

		});
		// where ID_DEPARTAMENTO = $P7
		return condAnidadas;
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

			    //Cuando se busca en live
			   /*  datos = '<li data-original-index="'+key+'">'
				  			+'<a tabindex="0" class="" data-tokens="null" role="option" aria-disabled="false" aria-selected="false">'
				  				+'<span class="text">'+value+'</span>'
				  				+'<span class="glyphicon glyphicon-ok check-mark"></span>'
				  			+'</a>'
				  		+'</li>';

			    //Agregamos los datos en el buttons
			    $( identificador).siblings('div').children('ul').append(datos); */

			});

			//var option = '<option value="'+key+'">'+value+'</option>';

  		} //Fin funcion tablejson
