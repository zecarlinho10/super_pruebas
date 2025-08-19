/**
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/
	iniciar();


	function iniciar(){

		//Obtenemos las condiciones anidadas
		var condAnidadas = getCondicionesAnidadas();

		setAjaxCondAnidadas(condAnidadas); //cejebuto
		//console.log(condAnidadas);

		var countries = {
        "AD": "Andorra",
        "A2": "Andorra Test",
        "AE": "United Arab Emirates",
        "AF": "Afghanistan",
        "AG": "Antigua and Barbuda",
        "AI": "Anguilla",
        "AL": "Albania",
        "AM": "Armenia",
        "AN": "Netherlands Antilles",
        "AO": "Angola",
        "AQ": "Antarctica",
        "AR": "Argentina",
        "AS": "American Samoa",
        "AT": "Austria",
        "AU": "Australia",
        "AW": "Aruba",
        "AX": "\u00c5land Islands",
        "AZ": "Azerbaijan",
        "BA": "Bosnia and Herzegovina",
        "BB": "Barbados",
        "BD": "Bangladesh",
        "BE": "Belgium",
        "BF": "Burkina Faso",
        "BG": "Bulgaria",
        "BH": "Bahrain",
        "BI": "Burundi",
        "BJ": "Benin",
        "BL": "Saint Barth\u00e9lemy",
        "BM": "Bermuda",
        "BN": "Brunei",
        "BO": "Bolivia",
        "BQ": "British Antarctic Territory",
        "BR": "Brazil",
        "BS": "Bahamas",
        "BT": "Bhutan",
        "BV": "Bouvet Island",
        "BW": "Botswana",
        "BY": "Belarus",
        "BZ": "Belize",
        "CA": "Canada",
        "CC": "Cocos [Keeling] Islands",
        "CD": "Congo - Kinshasa",
        "CF": "Central African Republic",
        "CG": "Congo - Brazzaville",
        "CH": "Switzerland",
        "CI": "C\u00f4te d\u2019Ivoire",
        "CK": "Cook Islands",
        "CL": "Chile",
        "CM": "Cameroon",
        "CN": "China",
        "CO": "Colombia",
        "CR": "Costa Rica",
        "CS": "Serbia and Montenegro",
        "CT": "Canton and Enderbury Islands",
        "CU": "Cuba",
        "CV": "Cape Verde",
        "CX": "Christmas Island",
        "CY": "Cyprus",
        "CZ": "Czech Republic",
        "DD": "East Germany",
        "DE": "Germany",
        "DJ": "Djibouti",
        "DK": "Denmark",
        "DM": "Dominica",
        "DO": "Dominican Republic",
        "DZ": "Algeria",
        "EC": "Ecuador",
        "EE": "Estonia",
        "EG": "Egypt",
        "EH": "Western Sahara",
        "ER": "Eritrea",
        "ES": "Spain",
        "ET": "Ethiopia",
        "FI": "Finland",
        "FJ": "Fiji",
        "FK": "Falkland Islands",
        "FM": "Micronesia",
        "FO": "Faroe Islands",
        "FQ": "French Southern and Antarctic Territories",
        "FR": "France",
        "FX": "Metropolitan France",
        "GA": "Gabon",
        "GB": "United Kingdom",
        "GD": "Grenada",
        "GE": "Georgia",
        "GF": "French Guiana",
        "GG": "Guernsey",
        "GH": "Ghana",
        "GI": "Gibraltar",
        "GL": "Greenland",
        "GM": "Gambia",
        "GN": "Guinea",
        "GP": "Guadeloupe",
        "GQ": "Equatorial Guinea",
        "GR": "Greece",
        "GS": "South Georgia and the South Sandwich Islands",
        "GT": "Guatemala",
        "GU": "Guam",
        "GW": "Guinea-Bissau",
        "GY": "Guyana",
        "HK": "Hong Kong SAR China",
        "HM": "Heard Island and McDonald Islands",
        "HN": "Honduras",
        "HR": "Croatia",
        "HT": "Haiti",
        "HU": "Hungary",
        "ID": "Indonesia",
        "IE": "Ireland",
        "IL": "Israel",
        "IM": "Isle of Man",
        "IN": "India",
        "IO": "British Indian Ocean Territory",
        "IQ": "Iraq",
        "IR": "Iran",
        "IS": "Iceland",
        "IT": "Italy",
        "JE": "Jersey",
        "JM": "Jamaica",
        "JO": "Jordan",
        "JP": "Japan",
        "JT": "Johnston Island",
        "KE": "Kenya",
        "KG": "Kyrgyzstan",
        "KH": "Cambodia",
        "KI": "Kiribati",
        "KM": "Comoros",
        "KN": "Saint Kitts and Nevis",
        "KP": "North Korea",
        "KR": "South Korea",
        "KW": "Kuwait",
        "KY": "Cayman Islands",
        "KZ": "Kazakhstan",
        "LA": "Laos",
        "LB": "Lebanon",
        "LC": "Saint Lucia",
        "LI": "Liechtenstein",
        "LK": "Sri Lanka",
        "LR": "Liberia",
        "LS": "Lesotho",
        "LT": "Lithuania",
        "LU": "Luxembourg",
        "LV": "Latvia",
        "LY": "Libya",
        "MA": "Morocco",
        "MC": "Monaco",
        "MD": "Moldova",
        "ME": "Montenegro",
        "MF": "Saint Martin",
        "MG": "Madagascar",
        "MH": "Marshall Islands",
        "MI": "Midway Islands",
        "MK": "Macedonia",
        "ML": "Mali",
        "MM": "Myanmar [Burma]",
        "MN": "Mongolia",
        "MO": "Macau SAR China",
        "MP": "Northern Mariana Islands",
        "MQ": "Martinique",
        "MR": "Mauritania",
        "MS": "Montserrat",
        "MT": "Malta",
        "MU": "Mauritius",
        "MV": "Maldives",
        "MW": "Malawi",
        "MX": "Mexico",
        "MY": "Malaysia",
        "MZ": "Mozambique",
        "NA": "Namibia",
        "NC": "New Caledonia",
        "NE": "Niger",
        "NF": "Norfolk Island",
        "NG": "Nigeria",
        "NI": "Nicaragua",
        "NL": "Netherlands",
        "NO": "Norway",
        "NP": "Nepal",
        "NQ": "Dronning Maud Land",
        "NR": "Nauru",
        "NT": "Neutral Zone",
        "NU": "Niue",
        "NZ": "New Zealand",
        "OM": "Oman",
        "PA": "Panama",
        "PC": "Pacific Islands Trust Territory",
        "PE": "Peru",
        "PF": "French Polynesia",
        "PG": "Papua New Guinea",
        "PH": "Philippines",
        "PK": "Pakistan",
        "PL": "Poland",
        "PM": "Saint Pierre and Miquelon",
        "PN": "Pitcairn Islands",
        "PR": "Puerto Rico",
        "PS": "Palestinian Territories",
        "PT": "Portugal",
        "PU": "U.S. Miscellaneous Pacific Islands",
        "PW": "Palau",
        "PY": "Paraguay",
        "PZ": "Panama Canal Zone",
        "QA": "Qatar",
        "RE": "R\u00e9union",
        "RO": "Romania",
        "RS": "Serbia",
        "RU": "Russia",
        "RW": "Rwanda",
        "SA": "Saudi Arabia",
        "SB": "Solomon Islands",
        "SC": "Seychelles",
        "SD": "Sudan",
        "SE": "Sweden",
        "SG": "Singapore",
        "SH": "Saint Helena",
        "SI": "Slovenia",
        "SJ": "Svalbard and Jan Mayen",
        "SK": "Slovakia",
        "SL": "Sierra Leone",
        "SM": "San Marino",
        "SN": "Senegal",
        "SO": "Somalia",
        "SR": "Suriname",
        "ST": "S\u00e3o Tom\u00e9 and Pr\u00edncipe",
        "SU": "Union of Soviet Socialist Republics",
        "SV": "El Salvador",
        "SY": "Syria",
        "SZ": "Swaziland",
        "TC": "Turks and Caicos Islands",
        "TD": "Chad",
        "TF": "French Southern Territories",
        "TG": "Togo",
        "TH": "Thailand",
        "TJ": "Tajikistan",
        "TK": "Tokelau",
        "TL": "Timor-Leste",
        "TM": "Turkmenistan",
        "TN": "Tunisia",
        "TO": "Tonga",
        "TR": "Turkey",
        "TT": "Trinidad and Tobago",
        "TV": "Tuvalu",
        "TW": "Taiwan",
        "TZ": "Tanzania",
        "UA": "Ukraine",
        "UG": "Uganda",
        "UM": "U.S. Minor Outlying Islands",
        "US": "United States",
        "UY": "Uruguay",
        "UZ": "Uzbekistan",
        "VA": "Vatican City",
        "VC": "Saint Vincent and the Grenadines",
        "VD": "North Vietnam",
        "VE": "Venezuela",
        "VG": "British Virgin Islands",
        "VI": "U.S. Virgin Islands",
        "VN": "Vietnam",
        "VU": "Vanuatu",
        "WF": "Wallis and Futuna",
        "WK": "Wake Island",
        "WS": "Samoa",
        "YD": "People's Democratic Republic of Yemen",
        "YE": "Yemen",
        "YT": "Mayotte",
        "ZA": "South Africa",
        "ZM": "Zambia",
        "ZW": "Zimbabwe",
        "ZZ": "Unknown or Invalid Region"
    }
        var countriesArray = $.map(countries, function (value, key) { return { value: value, data: key }; });

        // Initialize ajax autocomplete:
        $('#autocomplete-ajax').autocomplete({
            // serviceUrl: '/autosuggest/service/url',
            lookup: countriesArray,
            lookupFilter: function(suggestion, originalQuery, queryLowerCase) {
                var re = new RegExp('\\b' + $.Autocomplete.utils.escapeRegExChars(queryLowerCase), 'gi');
                return re.test(suggestion.value);
            },
            onSelect: function(suggestion) {
                console.log('You selected: ' + suggestion.value + ', ' + suggestion.data);
            },
            onInvalidateSelection: function() {
                console.log('You selected: none');
            }
        });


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

		$.ajax({
		  	beforeSend:function()
		  	 {
			//console.log("antes de enviar");
		  	 },
		   type: "POST",
		   url: "survey/controller/SaveSurveyController.php",
		   data: form.serialize(),
		
		   success: function(resp,resp2){   
				//alert("Guardado con exito");
				//location.reload();
				if (resp==""){
					noty_alert('Guardado con exito','success','bottomRight','location.reload()');	
				}else{
					noty_alert('NO SE PUDO GUARDAR -> <pre>'+ resp +'</pre>','error','bottomRight','','','',false);	
				}
		   },

		   error: function(jqXHR,estado,error){ //colocar un case
		   		//alert("NO se pudo Guardar");
		   		noty_alert('OCURRIO UN ERROR FATAL : '+jqXHR,'error','bottomRight');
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
	function getCondicionesAnidadas(){

		var condAnidadas = new Array();

		//Obtenemos todos los selectores
		var select = document.getElementsByTagName("select");
		//Recorremos todos los selectores 
		jQuery.each(select, function( index ) {
			//El selector que tiene el atributo nested, se toma ese atributo y se genera el ajax
	  		if (select[index].hasAttribute("nested")) {
	  			//console.log($( this ));
	  			condAnidadas[index] = $( this ).attr("nested");
	  			//Disabled ? 
	  			$( "#"+select[index].id ).prop( "disabled", true );
	  		}

		});
		// where ID_DEPARTAMENTO = $P7
		return condAnidadas;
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
		//Obtenemos el id del proyecto
		var idProyecto = $("#_idProyecto").val();
		var option = 'refresSelect';

		//console.log(idProyecto);
		//console.log(idObject);
		//console.log(whereFinal);

		$.ajax({
		  	beforeSend:function()
		  	 {
				$("#wrapper").LoadingOverlay("show");
		  	 },
		   type: "POST",
		   url: "survey/controller/ComplementAjaxSurvey.php",
		   data: {idProyecto:idProyecto,option:option,idObject:idObject,whereFinal:whereFinal},
		
		   success: function(resp){   
				//alert("Guardado con exito");
				var resp = jQuery.parseJSON(resp);
				//console.log(resp); return 0;
				 if (resp[0]==true){
					//noty_alert('Select Refrescado','success','bottomRight');	
					selectJson( resp[1], idObject );
				}else{
					noty_alert('Error -> <pre>'+ resp +'</pre>','error','bottomRight','','','',false);	
				}
				$("#wrapper").LoadingOverlay("hide");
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

  		

 