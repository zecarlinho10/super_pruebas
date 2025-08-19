$(document).ready( function() {  

   $('.add').click(function(e){
    let id = $(this).attr("id");
     e.stopPropagation();
    if ($(this).hasClass('active')){
      $('#div_'+id).fadeOut(100);
      $(this).removeClass('active');
    } else {
      $('#div_'+id).delay(200).fadeIn(100);
      $(this).addClass('active');
    }
  });

  $('.radio > .button').click( function() {
    $('.radio').find('.button.active').removeClass('active');
    $(this).addClass('active');
  });
    
  function closeMenu(){
    $('.dialog').fadeOut(100);
    $('.add').removeClass('active');  
  }
    
  $(document.body).click( function(e) {
       closeMenu();
  });

  $(".dialog").click( function(e) {
      e.stopPropagation();
  });
  //enviamos la informacion de guardado de tipo de medio de envio
  $("select[name=type]").change( function(e) {
    let idAnex = $(this).attr("class");
    let id = idAnex;
    let codEnvio = $(this).val();
    let data = {idAnex:idAnex,codEnvio:codEnvio}
      var jqxhr = $.post( "cuerpoMarcaEnviar.php",data, function(dat) {
      })
        .done(function(dat) {
          if(dat!=0){
            $("#parr_"+id+">b").text(dat);
            $("#parr_"+id).addClass('exito');
          }else{
            $("#parr_"+id).addClass('fallo');
          }
        })
        .fail(function() {
          alert('Error de servidor');
            $("#parr_"+id).addClass('fallo');

        })
        .always(function(dat) {
          
        });
       
      // Perform other work here ...
       
      // Set another completion function for the request above
      jqxhr.always(function(dat) {
        if(dat!=0){
          e.stopPropagation();
          $('#div_'+id).fadeOut(100);
          $('#'+id).removeClass('active');

        }
        setTimeout(function(){
           $("#parr_"+id).removeClass('fallo');
           $("#parr_"+id).removeClass('exito');
         }, 350);
      });

  });

//Funcion para asignar ids como clases para los selects
$('select[name=type]').each(function( index ) {
  let padreSuperior=$(this).closest('div');
  let codAnex = padreSuperior.attr("title");
  $(this).addClass(codAnex);
});
        

});