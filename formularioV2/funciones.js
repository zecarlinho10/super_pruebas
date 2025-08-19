$('#tipoDocumento').change(function() {
    if ($('#tipoDocumento').val() == 5) {
        $('#title_Nombre').html('Razón social <font color="#FF0000">*</font>');
        $('.div_apellidos').hide();
        $('#apellidos_remitente').prop('disabled', true);
    } else {
        $('#title_Nombre').html('Nombres <font color="#FF0000">*</font>');
        $('.div_apellidos').show();
        $('#apellidos_remitente').prop('disabled', false);
    }
});

$('input[name=esExtranjero]').click(function() {
    infoPais = {
        pais: ''
    };
    if ($('input[name=esExtranjero]').is(':checked')) {
        $.ajax({
            type: 'POST',
            url: '../include/ajax/ajaxDiviPola.php',
            dataType: 'json',
            data: { idPais: infoPais, pais: '', vSearch: 'paisWeb' },
            success: function(data) {
                $('#selectPais').empty();
                $.each(data, function(i, item) {
                    if (item['CODIGO'] == 1) datos = ' selected ';
                    else datos = '  ';
                    $('#selectPais').append(
                        '<option value=' +
                            item['CODIGO'] +
                            ' ' +
                            datos +
                            ' >' +
                            item['NOMBRE'] +
                            '</option>'
                    );
                });
            }
        });
        $('#selectDpto').prop('disabled', true);
        $('#selectMuni').prop('disabled', true);
    } else {
        infoPais = {
            pais: 170
        };
        $.ajax({
            type: 'POST',
            url: '../include/ajax/ajaxDiviPola.php',
            dataType: 'json',
            data: { idPais: infoPais, pais: 'COLOMBIA', vSearch: 'paisWeb' },
            success: function(data) {
                $('#selectPais').empty();
                $.each(data, function(i, item) {
                    if (item['CODIGO'] == 1) datos = ' selected ';
                    else datos = '  ';
                    $('#selectPais').append(
                        '<option value=' +
                            item['CODIGO'] +
                            ' ' +
                            datos +
                            ' >' +
                            item['NOMBRE'] +
                            '</option>'
                    );
                });
            }
        });
        $('#selectDpto').prop('disabled', false);
        $('#selectMuni').prop('disabled', false);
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
    acceptedFiles: allowedTypes,
        //'.png,.jpg,.gif,.bmp,.jpeg,.pdf,.tif,.docx,.xlsx,.doc,.xls,.odt,.ods,.odp,.ppt,pptx,',
    parallelUploads: 1,
    maxFilesize: upload_max_filesize,
    dictFileTooBig: 'El tamaño de su archivo es: {{filesize}}MB, y el maximo permitido es: {{maxFilesize}}MB.',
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

/* grecaptcha.ready(function() {
    grecaptcha
        .execute(reCAPTCHA_site_key, {
            action: 'formVentanilla'
        })
        .then(function(token) {
            $('#g-recaptcha-response').val(token);
            $.post('./validaRecaptcha.php', { grecaptcharesponse: token })
                .done(function(data) {
                    data = $.parseJSON(data);
                    //console.log(data);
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
}); */

function cambioTema(temaCambiado) {
    $('#temaCambiado').val(temaCambiado);
    document.getElementById('form-pqrs').submit();
}

function cargarMediosRespuesta(esAnonimo, selected_item) {
    $.ajax({
        type: 'POST',
        url: './mediosRespuesta.php',
        dataType: 'json',
        data: { anonimo: esAnonimo },
        success: function(data) {
            $('#campo_mediorespuesta').empty();
            if (selected_item == '0' || !selected_item) {
                option_selected = 'selected';
            } else {
                option_selected = '';
            }
            $('#campo_mediorespuesta').append(
                "<option value='0' " +
                    option_selected +
                    '>-- Seleccione Medio Respuesta --</option>'
            );
            $.each(data, function(i, item) {
                if (item['CODIGO'] == selected_item) datos = ' selected ';
                else datos = '  ';
                $('#campo_mediorespuesta').append(
                    '<option value=' +
                        item['CODIGO'] +
                        ' ' +
                        datos +
                        ' >' +
                        item['NOMBRE'] +
                        '</option>'
                );
            });
        }
    });
}

function cargarTipoPoblacion(dataSelect) {
    $.ajax({
        type: 'POST',
        url: './tipoPoblacion.php',
        dataType: 'json',
        success: function(data) {
            $('#tipoPoblacion').empty();
            $.each(data, function(i, item) {
                datos = '';
                if ($.inArray(item['CODIGO'], dataSelect) != -1) {
                    datos = ' selected';
                } else if (item['CODIGO'] == 0 && dataSelect == null) {
                    datos = ' selected';
                } else {
                    datos = '  ';
                }

                $('#tipoPoblacion').append(
                    '<option value=' +
                        item['CODIGO'] +
                        ' ' +
                        datos +
                        ' >' +
                        item['NOMBRE'] +
                        '</option>'
                );
            });
        }
    });
}

$('#chkAnonimo').change(function() {
    showAnonimo();
});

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

function toogleCamposMedioRespuesta() {
    if ($('#campo_mediorespuesta').val() == 1) {
        $('#lbl_direccion').html('Dirección');
        $('.div_infDireccion').show();
        $('.div_infEmailVerifica').show();
        $('#lbl_email_verifica').html(
            'Confirme E-mail  <font color="#FF0000">*</font>'
        );
        $('.div_infEmail').show();
        $('#lbl_email').html('E-mail <font color="#FF0000">*</font>');
        $('#campo_direccion').removeAttr('required');
        $('#campo_email_verifica').attr('required', 'true');
        $('#campo_email').attr('required', 'true');
    } else if ($('#campo_mediorespuesta').val() == 2) {
        $('.div_infDireccion').show();
        $('#lbl_direccion').html('Dirección <font color="#FF0000">*</font>');
        $('.div_infEmailVerifica').show();
        $('#lbl_email_verifica').html('Confirme E-mail');
        $('.div_infEmail').show();
        $('#lbl_email').html('E-mail');
        $('#campo_direccion').attr('required', 'true');
        $('#campo_email_verifica').removeAttr('required');
        $('#campo_email').removeAttr('required');
    } else if ($('#campo_mediorespuesta').val() == 3) {
        $('.div_infDireccion').show();
        $('.div_infEmailVerifica').show();
        $('.div_infEmail').show();
        $('#campo_direccion').removeAttr('required');
        $('#campo_email_verifica').removeAttr('required');
        $('#campo_email').removeAttr('required');
    } else {
        $('#campo_direccion').removeAttr('required');
        $('#campo_email_verifica').removeAttr('required');
        $('#campo_email').removeAttr('required');
    }
    $('#form-pqrs').validator('update');
}

$('#campo_mediorespuesta').change(function() {
    toogleCamposMedioRespuesta();
});

function mensajeError(mensaje) {
    $('#alertError').show();
    $('#mensaje_validacion').html(mensaje);
    $('#form-pqrs').validator('update');
    $('#form-pqrs').validator('validate');
    $('#envSolicitud').prop('disabled', 'true');
}

$('input , select').change(function() {
    $('#form-pqrs').validator('update');
    if ($('#envSolicitud').is(':disabled')) {
        $('#envSolicitud').removeAttr('disabled');
    }
});
