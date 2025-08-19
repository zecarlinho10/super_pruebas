function borrarDestinatario(client_id)
{
    let borrador = document.getElementById("sgd_anex_codigo").value;
    let tpradic = document.getElementById("tpradic").value;
   
    $.ajax({
        method: 'POST',
        url: 'borradores/destinatarios/ServiceDestinatarios.php',
        dataType: 'json',                        
        data: { 
            optionDestinatario: 'deleteDestinatario',                                   
            borrador: borrador,
            query: client_id,
            tpradic: tpradic
          },
    
        success:function(response){
          
            if(response.status == 200)
            {
                  Swal.fire({
                    title: '<strong>Registro eliminado con Exito</strong>',
                    icon: 'warning',
                    html: '',          
                    showCloseButton: true,       
                    focusConfirm: false,
                    confirmButtonText:
                      'Ok',
                  }).then((result) => {
                    window.location.reload();
                  })
                  
                
              
            }
            else
            {
                alert("Ha ocurrido un error");
                console.log(response);
            }
          
        },
    
    });
}

function Destinatario(client_id)
{
  var value = document.getElementById("tDestinatario_"+client_id).value;      
  var CodigoBorrador = document.getElementById("sgd_anex_codigo").value;
  let tpradic = document.getElementById("tpradic").value;      
          
          $.ajax({
            method: "POST",
            url: "borradores/destinatarios/ServiceDestinatarios.php",
            data: { 
                    
                    optionDestinatario: 'updateDestinatario', 
                    value: value, 
                    query: client_id, 
                    CodigoBorrador: CodigoBorrador ,
                    tpradic:tpradic
                  },
              })
            .done(function(response) {
             
              if(response.status == 200)
                {
                  Swal.fire({
                    title: '<strong>Registro actualizado con Exito</strong>',
                    icon: 'success',
                    html: '',          
                    showCloseButton: true,       
                    focusConfirm: false,
                    confirmButtonText:
                      'Ok',
                  }).then((result) => {
                    window.location.reload();
                  })
                  
                }
              
                else
                { 
                  console.log(response);
                    alert("Ha ocurrido un error");
                }
            });

}