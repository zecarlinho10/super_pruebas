//Validamos el Formulario 
$("#formQuestion").validate({
			rules: {
				field_id: "required",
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
				field_limit: {
					required: "Numero entre 1 a 999",
					minlength: "Muy Bajo",
					maxlength: "Muy alto, hasta 999"
				},
				field_type: "Favor seleccionar un tipo de campo",
				field_choicename: "Favor seleccionar que listar"
			}
		});


