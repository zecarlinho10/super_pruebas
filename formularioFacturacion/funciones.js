$('#tipoDocumento').change(function() {
    if ($('#tipoDocumento').val() == 5) {
        $('#title_Nombre').html('Razón social <font color="#FF0000">*</font>');
	$('#lbl_numid').html('N&uacute;mero de identificaci&oacute;n, sin dígito de verificación. <font color="#FF0000">*</font>');
        $('.div_apellidos').hide();
        $('#apellidos_remitente').prop('disabled', true);
    } else {
        $('#title_Nombre').html('Nombres <font color="#FF0000">*</font>');
	$('#lbl_numid').html('N&uacute;mero de identificaci&oacute;n.<font color="#FF0000">*</font>');
        $('.div_apellidos').show();
        $('#apellidos_remitente').prop('disabled', false);
    }
});


$('#pestanas  > li > a').click(function() {
    event.preventDefault();
    $('#form-pqrs').validator('update');
    estadoValida = validarFormulario();
    tabActual = $('.nav-tabs > .active').find('a').attr('href');
    tabSiguiente = $(this).attr('href');
    tabActual = tabActual.replace('#tab', '');
    tabSiguiente = tabSiguiente.replace('#tab', '');
    tabSiguienteOrden = parseInt(tabActual) + 1;

    if (
        (estadoValida == false && tabActual < tabSiguiente) ||
        tabSiguiente > tabSiguienteOrden
    ) {
        return false;
    }
});

$('.btnNext').click(function() {
    $('#form-pqrs').validator('update');
    estadoValida = validarFormulario();
    if (estadoValida != false) {
        $('.nav-tabs > .active').next('li').find('a').trigger('click');
    }
});

$('.btnPrevious').click(function() {
    $('.nav-tabs > .active').prev('li').find('a').trigger('click');
});

$('#menu3').tab('show'); // Select last tab

$('#nextItem').click('.bs.tab', function(e) {
    e.target; // newly activated tab
    e.relatedTarget; // previous active tab
});

$('#uploadFiles').dropzone({
    url: '../uploadFiles/uploadFile.php', // If not using a form element
    acceptedFiles:
        '.png,.jpg,.gif,.bmp,.jpeg,.pdf,.tif,.docx,.xlsx,.doc,.xls,.odt,.ods,.odp,.ppt,pptx,',
    parallelUploads: 1,
    init: function() {
        var self = this;
        // config
        self.options.addRemoveLinks = true;
        self.options.dictRemoveFile = 'Delete';
        //New file added
        self.on('addedfile', function(file) {
            console.log('Archivo Añadido ', file);
        });
        // Send file starts
        self.on('sending', function(file) {
            console.log('Cargando....', file);
            $('.meter').show();
        });

        // File upload Progress
        self.on('totaluploadprogress', function(progress) {
            console.log('progreso ', progress);
            $('.roller').width(progress + '%');
        });

        self.on('queuecomplete', function(progress) {
            $('.meter').delay(999).slideUp(999);
        });

        // On removing file
        self.on('removedfile', function(file) {
            console.log(file);
        });
        this.on('addedfile', function(file) {});
    }
});

// Example starter JavaScript for disabling form submissions if there are invalid fields
(function() {
    'use strict';
    window.addEventListener(
        'load',
        function() {
            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.getElementsByClassName('needs-validation');
            // Loop over them and prevent submission
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener(
                    'submit',
                    function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    },
                    false
                );
            });
        },
        false
    );
})();

grecaptcha.ready(function() {
    grecaptcha
        .execute(reCAPTCHA_site_key, {
            action: 'formVentanilla'
        })
        .then(function(token) {
            $('#g-recaptcha-response').val(token);
            $.post('./validaRecaptcha.php', { grecaptcharesponse: token })
                .done(function(data) {
                    data = $.parseJSON(data);
		    console.log(data);
                    if (data.success) {
                        $('#captcha_valido').val(data.action);
                    } else {
                        mensajeError('<li>El captcha es incorrecto</li>');
                    }
                })
                .fail(function() {
                    mensajeError('<li>El captcha es incorrecto</li>');
                });
        });
});

function cambioTema(temaCambiado) {
    $('#temaCambiado').val(temaCambiado);
    document.getElementById('form-pqrs').submit();
}




$('#selectDpto').change(function(data) {
    $.ajax({
        type: 'POST',
        url: '../include/ajax/ajaxDiviPola.php',
        dataType: 'json',
        data: {
            idPais: $('#selectPais').val(),
            idDpto: $('#selectDpto').val(),
            vSearch: 'muni'
        },
        success: function(data) {
            $('#selectMuni').empty();
            $('#selectMuni').append(
                "<option value='0'>-- Seleccione Municipio --</option>"
            );
            $.each(data, function(i, item) {
                if (item['MUNI_CODI'] == 1) datos = ' selected ';
                else datos = '  ';
                $('#selectMuni').append(
                    '<option value=' +
                        item['MUNI_CODI'] +
                        ' ' +
                        datos +
                        ' >' +
                        item['MUNI_NOMB'] +
                        '</option>'
                );
            });
        }
    });
});


function mensajeError(mensaje) {
    $('#alertError').show();
    $('#mensaje_validacion').html(mensaje);
    $('#form-pqrs').validator('update');
    $('#form-pqrs').validator('validate');
    $('#envSolicitud').prop('disabled', 'true');
}
function clearData(){
    $("#nombre_remitente").val('');
    $("#apellidos_remitente").val('');
    $("#campo_email").val('');
    $("#campo_direccion").val('');
    $("#campo_telefono").val('');
    $("#selectDpto").val('');
    $('#selectDpto').trigger('change');
}
$('#search').click(function(){
    clearData();
    tipoDocumento = $('#tipoDocumento').val();
    documento  = $('#campo_numid').val();
    captchaVal = $('#g-recaptcha-response').val();
    console.log(tipoDocumento+" "+documento);
    if(tipoDocumento != 0 && 'null' != documento){
	$.ajax({
            type: 'GET',
            url: 'empresa.php',
            dataType: 'json',
            data: {
		tipo_documento: tipoDocumento,
		documento: documento,
		valid: captchaVal
            },
	    success:function(data){
		if( !data.error){
		    $("#nombre_remitente").val(data.name);
		    $("#apellidos_remitente").val(data.lastname);
		    $("#campo_email").val(data.email);
		    $("#campo_direccion").val(data.address);
		    $("#campo_telefono").val(data.phone);
		    $("#selectPais").val(data.country);
		    $("#selectDpto").val(data.department);
		    $('#selectDpto').trigger('change');
		    setTimeout(function(){$("#selectMuni").val(data.city);}, 500);
		    
		}
	    },
	    error:function(error){
		console.log(error);
	    }
	});
    }else{
	
    }
});
$('input , select').change(function() {
	$('#form-pqrs').validator('update');
	if ($('#envSolicitud').is(':disabled')) {
            $('#envSolicitud').removeAttr('disabled');
	}
});
