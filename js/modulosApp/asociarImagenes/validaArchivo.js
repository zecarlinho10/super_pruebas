let realizarForm = document.querySelector('form[name=realizarTx]');
let realizar = document.querySelector('#Realizar');
// Assign handlers immediately after making the request,
// and remember the jqxhr object for this request


realizarForm.addEventListener("submit", function (e) {
  e.preventDefault();
  if (!validar()) return false;

  let documentoSubir = document.querySelector("input[name=upload]").files[0];
  let extFile = documentoSubir.name.split('.');
  extFile = extFile[extFile.length - 1];
  let sizeFile = documentoSubir.size;
  let typeFile = documentoSubir.type;
  //console.log(`${extFile},${sizeFile},${typeFile}`);

  $.post("../../peticionesAjax/radicado/subirArchivo.php", { extFile: extFile, sizeFile: sizeFile, typeFile: typeFile }, function (data) {

    if (data == 1) {
      $(this).prop('disabled', true);

      document.realizarTx.submit();
    } else {

      let archivo_upload = document.querySelector('#archivo_upload');
      let contenido = archivo_upload.innerHTML;
      contenido = contenido.substr(0, 261);
      archivo_upload.innerHTML = contenido;
      archivo_upload.innerHTML += `<br><p><small class="alert alert-info" role="alert"><span class="info">${data}</span><br></small></p>
	                    <br><p><small class="alert alert-danger" role="alert">Error en cargue de archivo</small></p>`;
      return false;
    }
  });

});

function validar() {
  if (document.realizarTx.observa.value.length > 100) {
    alert('Demasiados caracteres en el texto, solo se permiten 100');
    return false;
  }

  if (document.realizarTx.observa.value.trim().length == 0) {
    alert('Ingrese observaciones!!');
    document.realizarTx.observa.focus();
    return false;
  }

  if (document.realizarTx.upload.value.length == 0) {
    alert('Seleccione la imagen a adjutar...');
    document.realizarTx.upload.focus();
    return false;
  }

  return true;
}
