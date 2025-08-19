function obtenerExpediente(){
    var validarVista = document.querySelector('#validaVista').value.trim();
    let expediente = null;
    if(validarVista=='0'){
        expediente = document.querySelector('.active>a>.nada').innerHTML.trim();
    }else{
        expediente = validarVista;    
    }
    
    return expediente;
}

//funcion para validar que vista está cargando(Por consulta exp o radicado)
function obtenerTipoVista(){
    var validarVista = document.querySelector('#validaVista').value.trim();
    let tipo = null;
    if(validarVista=='0'){
        tipo = 'radicado';
    }else{
        tipo = 'expediente';
    }
    
    return tipo;
}
  
$( document ).ready(function() {
    //let expediente = document.querySelector('.active>a>.nada').innerHTML.trim();
  $( "#grabadorapidoexpediente" ).hide();

  $('body').on('click', "button[name^=edittemasexp]", function () {
      //
      let expediente = obtenerExpediente();
    $("button[name='savetemasexp_"+expediente+"']").show();//mostrarmos boton de guardado actual
    $("button[name='edittemasexp_"+expediente+"']").hide();//ocultamos boton de editar

    //ocultamos los span que muestran la data
    $("#nombre_" + expediente).hide();
    $("#descr_" + expediente).hide();

    //mostramos los inputs para la edicion
    $("textarea[name='etique_"+expediente+"[nombre]']").show();
    $("textarea[name='etique_"+expediente+"[asunto]']").show();
  })

  $('body').on('click', "button[name^='savetemasexp']", function () {

      let expediente = obtenerExpediente();
      let tipoVista = obtenerTipoVista();
      let redireccionar = 'expediente/lista_expedientes';
      if(tipoVista=='expediente'){
        redireccionar = 'listaConsulta';
      }
    var complement = $(this).val();
    var datos = $("textarea[name^='etique_" + complement + "']").serialize() + "&saveEtiq=1";
    var envio = $.post( "./"+redireccionar+".php", datos, function( data ) {
        //$( ".result" ).html( data );
    }).done(function(data) {
        let expediente = obtenerExpediente();

        //vamos a obtener el nombre y descripcion del expediente con el foco
        
        let inputNombre = "etique_"+expediente+"[nombre]";//nombre del input del nombre
        let inputAsunto = "etique_"+expediente+"[asunto]";//nombre del input del asunto
        //nuevos datos a actualizar
        let nuevoNombre = document.querySelector('textarea[name="'+inputNombre+'"]').value;
        let nuevoAsunto = document.querySelector('textarea[name="'+inputAsunto+'"]').value;
        
        //id de los span que muestra los datos
        let nombre = "nombre_" + expediente;
        let descripcion = "descr_" + expediente;
        
        let spanNombre = document.querySelector('#'+nombre);
        let spanDescri = document.querySelector('#'+descripcion);
        
        //console.log(typeof(data));
        // console.log(data);
         let color = " exito";
        if(parseInt(data, 10) == 0){
            spanNombre.innerHTML = nuevoNombre;
            spanDescri.innerHTML = nuevoAsunto;
        }else{
            color = " fallo";
        }
        
        spanNombre.className += color;
        spanDescri.className += color;
        

        


    })
    .fail(function(data) {
        let nombre = "nombre_" + expediente;
        let descripcion = "descr_" + expediente;

        let spanNombre = document.querySelector('#'+nombre);
        let spanDescri = document.querySelector('#'+descripcion);
       

        spanNombre.className += " fallo";
        spanDescri.className += " fallo";
    })
    .always(function(data) {
        $("button[name='savetemasexp_"+expediente+"']").hide();
        $("button[name='edittemasexp_"+expediente+"']").show();
        $("textarea[name='etique_"+expediente+"[nombre]']").hide();
        $("textarea[name='etique_"+expediente+"[asunto]']").hide();

         
        $("#nombre_" + expediente).show();
        $("#descr_" + expediente).show();
        let spanNombre =document.querySelector("#nombre_" + expediente);
        let spanDescri = document.querySelector("#descr_" + expediente);
        setTimeout(function(){
            spanNombre.classList.remove("exito");
            spanDescri.classList.remove("exito");
            }, 350);
        setTimeout(function(){
            spanNombre.classList.remove("fallo");
            spanDescri.classList.remove("fallo");
            }, 350);
        
    });


    //setTimeout(function(){ parent.frames.location.reload();top.location.reload(); }, 90);
    //parent.frames.location.reload();top.location.reload();
  });
 
  
});
