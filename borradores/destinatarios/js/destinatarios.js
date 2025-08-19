$(document).ready(function(){
    
    $('#dependencia').change(function(){
       var depe_codi = this.value;

      
        $.ajax({
            method: 'POST',
            url: '../destinatarios/ServiceDestinatarios.php',
            dataType: 'json',                        
            data: { 
                optionDestinatario: 'getUsuariosDependencia',
                depe_codi: depe_codi,               
              },
        
            success:function(response){
               
               if(response.status == 200 && response.data.length > 0)
                {       
                    setTimeout(function(){ 
            
                        buildTableDependencias(response.data); 
                      }, 500);
                  
                }
            
            }
        });
    });
    
    $('#SearchInput').keyup(function(){
        
        var searchInput = $('#SearchInput').val();
        var tpradic = $("#tpradic").val();
        let table;

        var QueryMail = '', QueryNumeric = '', QueryString = '';
        
            if (searchInput.length >= 3){
            
            search = searchInput.trim();             
            var is_mail = validateMail(search);
                
            if(is_mail == 'TRUE')
            {
                QueryMail = search;
            }
            else
            {
                var is_character = validateNumeric(search);

                if (is_character == 'TRUE')
                {
                    QueryNumeric = search;
                }
                else
                {
                    QueryString = search;

                }
            }

            //console.log('MAIL :'+QueryMail)
            //console.log('NUMERIC :'+QueryNumeric)
            //console.log('STRING :'+QueryString)
            
                
            if(tpradic == 1)
                {
                    $.ajax({
                        method: 'POST',
                        url: '../destinatarios/ServiceDestinatarios.php',
                        dataType: 'json',                        
                        data: { 
                            optionDestinatario: 'getSearch',
                            tpradic: tpradic, 
                            QueryString: QueryString,
                            QueryNumeric: QueryNumeric, 
                            QueryMail: QueryMail
                          },
                    
                        success:function(response){
                         
                            if(response.status == 200 && response.data.length > 0)
                            {      
                              
                                setTimeout(function(){ 
                                   
                                    buildTable(response.data); 
                                  }, 500);
                              
                            }
                            else{
                                setTimeout(function(){ 
                                        
                                    nulldata();   
                                }, 3000);
                            }
                            
                           
                        },
                    
                    });
                    

                }

                 
                if(tpradic == 3 || tpradic ==5)
                {
                    $.ajax({
                        method: 'POST',
                        url: '../destinatarios/ServiceDestinatarios.php',
                        dataType: 'json',                        
                        data: { 
                            optionDestinatario: 'getUsuarios',
                            tpradic: tpradic, 
                            QueryString: QueryString,
                            QueryNumeric: QueryNumeric, 
                            QueryMail: QueryMail
                          },
                    
                        success:function(response){
                            //console.log(response);
                            if(response.status == 200 && response.data.length > 0)
                            {       
                                setTimeout(function(){ 
                        
                                    buildTableDependencias(response.data); 
                                  }, 500);
                              
                            }
                            else{
                                setTimeout(function(){ 
                                        
                                    nulldata();   
                                }, 3000);
                            }
                            
                           
                        },
                    
                    });
                }

            }
            if (searchInput.length == '')
            {
                
                    if( tpradic == 1){table = document.getElementById('tableBox'); }          
                    if( tpradic == 3){table = document.getElementById('tableDependencias');}
        
                    table.innerHTML = '';     
            }
           
    });

    
    
    function validateMail (value){
        
        let re=/^([\da-z_\.-]+)@([\da-z\.-]+)\.([a-z\.]{1,6})$/
        if(!re.exec(value)){
              
            return 'FALSE'
        }
        else {
            
            return 'TRUE'
        }
        
    
          
    }


    function validateNumeric(value)
    {
        //VALIDA EL TIPO DE DATO RECIBIDO SI ES CHARACTER
        
        let validate = /^[0-9]+$/;
          if(value.match(validate)){
            return 'TRUE';
          }
          else{  
            return 'FALSE';
        }
    }

    function nulldata()
    {   
        let table;
        let tpradic = document.getElementById('tpradic').value; 
       
        if( tpradic == 1){
           
            table = document.getElementById('tableBox'); }          
        if( tpradic == 3){
           
            table = document.getElementById('tableDependencias');}

        table.innerHTML = '';          
           
        var row = ` <div class="alert alert-danger" role="alert" width="300px">Busquedad sin resultados !! </div>
                       
                        `
        table.innerHTML += row


    }
    function buildTable(data)
    {
        
      
       let tableBox = document.getElementById('tableBox');
   
        tableBox.innerHTML = '';


      for( let i=0; i< data.length; i++)
      {
        let row = `<tr>
                        <td>${data[i].nombre} </td>
                        <td>${data[i].apellido}</td>                                         
                        <td>${data[i].cedula}</td>
                        <td>${data[i].cargo}</td>    
                        <td>${data[i].direccion}-${data[i].municipio}</td>
                        <td>${data[i].telefono}</td>
                        <td>${data[i].email}</td>
                        <td>
                          <button type="button" class="btn btn-md" onclick="selectDestinatario(${data[i].ciu_codigo})"> 
                          <i class="fa fa-check-circle-o" aria-hidden="true"></i>
                         </button>
                        </td>
                    </tr>`

            tableBox.innerHTML += row
                      
      }
    }

   function buildTableDependencias (data)
   {

    let tableBox = document.getElementById('tableDependencias');
   
        tableBox.innerHTML = '';

        for( var i=0; i< data.length; i++)
        { 
            let jefe = 'USUARIO';
            let usua_codi = data[i].usua_codi;
            if( usua_codi == 1){ jefe = 'JEFE'}

            var row = `<tr>
                        <td>${data[i].nombre}</td>
                        <td>${data[i].usua_doc}</td>                                              
                        <td>${jefe}</td>
                        <td>
                            <button type="button" class="btn btn-md" onclick="selectUsuario(${data[i].usua_doc})"> 
                                <i class="fa fa-check-circle-o" aria-hidden="true"></i>
                            </button>
                        </td>
                    </tr>`

            tableBox.innerHTML += row
                        
        }
   }
    
    
});
//QUERY

function selectUsuario(data){

    let borrador = document.getElementById('borrador').value;
    let tableBox = document.getElementById('tableDependencias');

    $.ajax({
        method: 'POST',
        url: '../destinatarios/ServiceDestinatarios.php',
        dataType: 'json',                        
        data: { 
            optionDestinatario: 'saveUsuario',                       
            usua_doc: data,
            borrador: borrador
          },

          success:function(response){

            if(response.status == 200)
            { 
                setTimeout(function(){ 
                        tableBox.innerHTML = '';
                        destinatariosBorrador();
                    }, 200);
            }
            else{

                alert('Ha ocurrido un Error');
            }
          }


        });
}


function selectDestinatario(data){

    //console.log(data);
    let borrador = document.getElementById('borrador').value;
    let tableBox = document.getElementById('tableBox');
   
    $.ajax({
        method: 'POST',
        url: '../destinatarios/ServiceDestinatarios.php',
        dataType: 'json',                        
        data: { 
            optionDestinatario: 'saveDestinatario',                       
            ciu_codigo: data,
            borrador: borrador
          },
    
        success:function(response){
            
            //console.log(response);
            
            if(response.status == 200)
            { 
                document.getElementById('SearchInput').value = '';  
               
               
                setTimeout(function(){ 
                    tableBox.innerHTML = '';
                    destinatariosBorrador();
                  }, 200);
               
            }

            if(response.status == 400)
            { 
                alert("Ocurrio un error");
            }
            
                
                       
        },
    
    });
   
    
    
}

function deleteDestinatario(data){

    let borrador = document.getElementById('borrador').value;
    var tpradic = $("#tpradic").val();
 
    $.ajax({
        method: 'POST',
        url: '../destinatarios/ServiceDestinatarios.php',
        dataType: 'json',                        
        data: { 
            optionDestinatario: 'deleteDestinatario',                                   
            borrador: borrador,
            query: data,
            tpradic: tpradic
          },
    
        success:function(data){
           
            if(data.status == 200)
            {
                destinatariosBorrador(); 
               
            }
           
        },
    
    });


}

function destinatariosBorrador(){

   
    let borrador = document.getElementById('borrador').value;
    
    
    let tableDestinatarios = document.getElementById('table_destinatarios');
    
    tableDestinatarios.innerHTML = '';
    
    $.ajax({
        method: 'POST',
        url: '../destinatarios/ServiceDestinatarios.php',
        dataType: 'json',                        
        data: { 
            optionDestinatario: 'getDestinatarios',                                   
            borrador: borrador
          },
    
        success:function(data){
            
            buildTableDestinatarios(data); 
        },
    
    });
    
    
}

function buildTableDestinatarios(data)
{
    
    let tableDestinatarios = document.getElementById('table_destinatarios');
    let tpradic  = document.getElementById('tpradic').value;
    var id;

        tableDestinatarios.innerHTML = '';

      let class_info = 'class="table-info"';

      for( var i=0; i< data.length; i++)
      {
        
        if (tpradic == 1 ){ id = data[i].ciu_codigo  }
        if (tpradic == 3 ){ id = data[i].cedula  }
        
        let class_destinatario = ( data[i].sgd_tdes_codigo == 1 ) ? class_info : '' ;
        let sgd_tdestinatario = ( data[i].sgd_tdes_codigo == 1 ) ? 'DESTINATARIO' : 'COPIA' ;
        let cargo = ( data[i].cargo == undefined ) ? '': data[i].cargo ;
        


        let row = `<tr ${class_destinatario}>
                        <td>${data[i].nombre} </td>
                        <td>${data[i].apellido}</td>                                         
                        <td>${data[i].cedula}</td>
                        <td>${cargo}</td>    
                        <td>${data[i].direccion}-${data[i].municipio}-${data[i].departamento}</td>
                        <td>${data[i].telefono}</td>
                        <td>${data[i].email}</td>
                        <td>
                          <button type="button" class="btn btn-md btn-danger" onclick="deleteDestinatario(${id})"> 
                                 <i class="fa fa-trash-o" aria-hidden="true"></i>
                         </button>
                        </td>
                    </tr>`

                    tableDestinatarios.innerHTML += row
                      
      }
}

function GetDependencias(){

    let tpradic = document.getElementById('tpradic').value;

    if(tpradic== 3 || tpradic == 5)
    {
            $.ajax({
                method: 'POST',
                url: '../destinatarios/ServiceDestinatarios.php',
                dataType: 'json',                        
                data: { 
                    optionDestinatario: 'getDependencias',                                   
                
                },
            
                success:function(data){
                   
                    buildSelectDependencias(data); 
                },
            
            });
    }
}


function buildSelectDependencias(data)
{
       
    var select = document.getElementById("dependencia");
    
   

    for (var i = 0; i < data.length; i++) {
        
        var option = document.createElement("option");
        
            option.value = data[i].depe_codi;
            option.text = data[i].depe_nombre;
        
            select.appendChild(option);

    }

        
}


destinatariosBorrador();
GetDependencias()