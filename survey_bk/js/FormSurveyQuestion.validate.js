//Validamos el Formulario 
$("#formQuestion").validate({
			rules: {
				field_id: "required",
				field_description: "required",
				field_limit: {
					required: true,
					minlength: 1,
					maxlength: 3
				},
				field_type : "required",
				field_choicename : "required"
			},
			messages: {
				field_id: "El campo id es requerido",
				field_description: "El campo descripcion es requerido",
				field_limit: {
					required: "Numero entre 1 a 999",
					minlength: "Muy Bajo",
					maxlength: "Muy alto, hasta 999"
				},
				field_type: "Favor seleccionar un tipo de campo",
				field_choicename: "Favor seleccionar que listar"
			}
		});




		// validate signup form on keyup and submit
		/*$("#formQuestion").validate({
			rules: {
				firstname: "required",
				lastname: "required",
				username: {
					required: true,
					minlength: 2
				},
				password: {
					required: true,
					minlength: 5
				},
				confirm_password: {
					required: true,
					minlength: 5,
					equalTo: "#password"
				},
				email: {
					required: true,
					email: true
				},
				topic: {
					required: "#newsletter:checked",
					minlength: 2
				},
				agree: "required"
			},
			messages: {
				firstname: "Please enter your firstname",
				lastname: "Please enter your lastname",
				username: {
					required: "Please enter a username",
					minlength: "Your username must consist of at least 2 characters"
				},
				password: {
					required: "Please provide a password",
					minlength: "Your password must be at least 5 characters long"
				},
				confirm_password: {
					required: "Please provide a password",
					minlength: "Your password must be at least 5 characters long",
					equalTo: "Please enter the same password as above"
				},
				email: "Please enter a valid email address",
				agree: "Please accept our policy",
				topic: "Please select at least 2 topics"
			}
		}); */