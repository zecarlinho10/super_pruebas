// function tipo caja 
// NUEVO TIPO


list_cajas()

function functiontipo(){
    let nombre=$("#nuevo_tipo").val();
    let proporcion=$("#proporcion").val();
    let data={
        nombre:nombre,
        proporcion:proporcion
    }

    $.ajax({
        url:"../../ajax/controllerCaja.php?action=nuevo_tipo", ///home/fabio/src/archivo/ajax/controllerCaja.php
        method:"post",
        data:{data:data},
        
    }).done(function( data ){        
        Swal.fire({
            title: data,   
            preConfirm: () => {
                location.reload();
            }
        })
    })
    
}

//ELIMINAR TIPO
function eliminarTipo(id_tipo){

    $.ajax({
        url:"../../ajax/controllerCaja.php?action=eliminar_tipo",
        method:"post",
        data:{id_tipo:id_tipo}
        
    }).done(function(res){
        Swal.fire({
            title: res,   
            preConfirm: () => {
                location.reload();
            }
        })
    })

}
//EDITAR TIPO
function editarTipo(id_tipo) {
    
    let nombre=$("#nuevo_tipo").val();
    let proporcion=$("#proporcion").val();
    let data={
        nombre:nombre,
        proporcion:proporcion,
        id_tipo:id_tipo
    }
    $.ajax({
        url:"../../ajax/controllerCaja.php?action=editar_tipo", ///home/fabio/src/archivo/ajax/controllerCaja.php
        method:"post",
        data:{data:data},
        
    }).done(function( data ){
        Swal.fire({
            title: data,   
            preConfirm: () => {
                location.reload();
            }
        })
        
    })      


}

function seleccionarTipo(id_tipo) {

    $.ajax({
        url:"../../ajax/controllerCaja.php?action=tipo_byId",
        method:"post",
        data:{id_tipo:id_tipo}
        
    }).done(function(res){
        let data= JSON.parse(res);
        $("#nuevo_tipo").val(data.TIPO);
        $("#proporcion").val(data.PROPORCION);
    }) 
    
}







// function nueva caja 

function newBox() {
    let tipocaja=$("#select_cajaTipo").change().val();
    let archivo=$("#select_Archivo").change().val();
    let proporcion=$("#option_cajaTipo").data()

    console.log(proporcion);
    let cod_caja=$("#codigo").val();
    let observacion=$("#Observacion").val();
    let data={
        tipocaja:tipocaja,
        archivo:archivo,
        cod_caja:cod_caja,
        observacion:observacion
    }
    $.ajax({
        url:"../../ajax/controllerCaja.php?action=nuevacaja", ///home/fabio/src/archivo/ajax/controllerCaja.php
        method:"post",
        data:{data:data}
    }).done(function(res){        
        Swal.fire({
            title: res,   
            preConfirm: () => {
                location.reload();
            }
        })

        
        
        

    })

}

function list_cajas() {



    $.get("../../ajax/controllerCaja.php?action=listar_cajas", function (res, err) {

        let data= JSON.parse(res);        
        console.log(data);

        for (let i = 0; i < data.length; i++) {
            let element = data[i];            
            

            let row=`
            <tr id="rows_list" >
                <td taskId="${element.id}">${element.codigo}</td>
                <td id="tipo_caja_${element.id}"taskId="${element.id}">${element.tipo}</td>
                <td id="ruta_${element.id}" taskId="${element.id}">${element.ruta}</td>
                <td>
                    <div id="estado_${element.estado}"></div>
                </td>
                <td>
                <img src="../../../img/icono_borrar.png" Onclick="eliminar_caja(${element.id}, ${element.estado})"  title="Borrar"  alt="Borrar" width="15px">                
                </td>
                <td>                
                <button type="button" class="btn btn-success" data-toggle="modal" onclick="editar_caja(${element.id})">Editar</button>                                                   
                <button type="button" class="btn btn-primary" data-toggle="modal" onclick=mover_caja(${element.id})>></button>                                                   
                </td>
                <td width="3%">
                <img src="../../../img/history.png" Onclick="Historial(${element.id})"  title="Historial"  alt="Historial" width="15px">                
                </td>                 
            </tr>
            `                       

            $("#rows").append(row);
            
        }
    });
}

function getHeader() {
    tHead = `<th>Dependencia</th>
                <th>Usuario</th>
                <th>Fecha</th>
                <th>Cod. caja</th> 
                <th>Acción</th>
                <th>Comentario</th>
                <th>Ubicación</th>`;
        
        $("#head_history").append(tHead); 
}

function Historial(id){
    // $("#modalInfoTitulo").text($("#modalInfoTitulo").text());
    // $("#header_table").text("Ruta: '"+ $("#ruta_"+id).text()+"'");
    // console.log($("#header_table").text());
    console.log("Id caja: "+id);
    var rutaCaja=  $("#ruta_"+id).text();
    var tipoCaja = $("#tipo_caja_"+id).text();
    $.ajax({
        url:"../../ajax/ajaxObtenerCustodio.php", ///home/fabio/src/archivo/ajax/controllerCaja.php
        method:"post",
        data:{idArchivo:id},
        async: false
    }).done(function(res1){ 
        let data1= JSON.parse(res1);
        // let textDatos = ``;
        // document.getElementById("text_info").innerHTML = data1;
        for (x in data1) {
            textDatos = `
                        <b>Ubicación: </b>${rutaCaja}<br>
                        <b>Tipo caja: </b>${tipoCaja}<br>
                        <b>Custodio:  </b>${data1[x].USUA_NOMB}<br>
                        <b>Dependencia custodio: </b>${data1[x].DEPE_NOMB}<br><br>
                        `;
            document.getElementById("text_info").innerHTML = textDatos;
        }
    }); //

    $.ajax({
        url:"../../ajax/controllerCaja.php?action=historialCaja", ///home/fabio/src/archivo/ajax/controllerCaja.php
        method:"post",
        data:{data:id}
    }).done(function(res2){ 
        let data2= JSON.parse(res2);
        // console.log("Ingresa a Ajax");
        let deleteNivel=deleteDom_elements("rows_history", "#rows_list_history" );
        data2.forEach(element => {
            // console.log(element);
            let row=`
            <tr id=rows_list_history>
                
                <td>${element.DEPE_NOMB}</td>
                <td>${element.USUA_NOMB}</td>
                <td>${element.FECHA}</td>
                <td>${element.CODIGO}</td>     
                <td>${element.ACCION}</td>
                <td>${element.COMENTARIO}</td>
                <td>${element.UBICACION}</td>                                
            </tr>
            `
            // <td>${element.TIPO_OBJETO}</td>
            
            $("#rows_history").append(row); 
        });
        $("#ModalHistorico").modal("show");
        if(data2.length > 0){
            loadDataTableScripts(); 
            pageSetUp();   
        }
    });
}

function eliminar_caja(id, estado){ 
    if(estado===0){
        console.log(estado);
    $.ajax({
        url:"../../ajax/controllerCaja.php?action=eliminar_caja", 
        method:"GET",
        data:{data:id}
    }).done(function(res){
        Swal.fire({
            title: res,   
            preConfirm: () => {
                location.reload();
            }
        })
    })
    }Swal.fire({
        title: "no se puede eliminar esta caja esta activa",   
        preConfirm: () => {
            location.reload();
        }
    })
    
    
}


function Busqueda_Personalizada() 
{
    
    let Nodo=$("#select_nivel").change().val();
    let tipocaja=$("#selTipoCaja").change().val();
    
    //BUSCAR SOLO POR NODO 

    if(Nodo != "undefined" && tipocaja === "undefined"){
        let params={
            Nodo:Nodo 
        }  
        
        get_forParamenters(params);
    }

    // BUSCAR SOLO POR TIPO_CAJA 

    if(Nodo === "undefined" && tipocaja != "undefined"){
        let params={
            tipocaja:tipocaja 
        }        
        get_forParamenters(params);
    } 

    //BUSCAR POR TIPO CAJA Y NODO

    if(Nodo != "undefined" && tipocaja != "undefined"){
        let params={
            Nodo:Nodo, 
            tipocaja:tipocaja 
        }
        get_forParamenters(params);
    } 

    
    if(tipocaja === "undefined" && Nodo === "undefined"){
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'Selecciona Algun parametro de Busqueda'            
        })
    }
    


    function get_forParamenters(params) 
    {
        $.ajax({
            url:"../../ajax/controllerCaja.php?action=listar_parameter", 
            method:"GET",
            data:{data:params}
        }).done(function(res){
            let data= JSON.parse(res); 
            let deleteNivel=deleteDom_elements("rows", "#rows_list" );            
            data.forEach(element => {
                let row_list=`
                <tr id="rows_list" >
                <td taskId="${element.id}">${element.codigo}</td>
                <td taskId="${element.id}">${element.tipo}</td>
                <td taskId="${element.id}">${element.ruta}</td>
                <td>
                    <div id="estado_${element.estado}"></div>
                </td>
                <td>
                <img src="../../../img/icono_borrar.png" Onclick="eliminar_caja(${element.id}, ${element.estado})"  title="Borrar"  alt="Borrar" width="15px">                
                </td>
                <td>                
                <button type="button" class="btn btn-success" data-toggle="modal" onclick="editar_caja(${element.id})">Editar</button>                                                   
                <button type="button" class="btn btn-primary" data-toggle="modal" onclick=mover_caja(${element.id})>></button>                                                   
                </td>
                <td width="3%">
                <img src="../../../img/history.png" Onclick="Historial(${element.id})"  title="Historial"  alt="Historial" width="15px">                
                </td>                
                </tr>
                `                           
    
                $("#rows").append(row_list);
            });
            
        }) 
    }
}

function view_busqueda_codigo (par) {    
    
    if(par===0){

        $("#busqueda_caja").removeAttr("disabled");    
    }
    
    if(par===1){
        
    document.querySelector("#busqueda_caja").setAttribute("disabled", "disabled"); 

    }

}


function buscarCodigo() {
    let codigo=$("#stringCodigo").val();
    console.log(codigo);
    $.ajax({
        url:"../../ajax/controllerCaja.php?action=listar_cajas_id", 
        method:"GET",
        data:{data:codigo}
    }).done(function(res){
        let data= JSON.parse(res);  
        console.log(data);      
        let deleteNivel=deleteDom_elements("rows", "#rows_list" );            
        data.forEach(element => {
            let row_list=`
            <tr id="rows_list" >
            <td taskId="${element.id}">${element.codigo}</td>
            <td taskId="${element.id}">${element.tipo}</td>
            <td taskId="${element.id}">${element.ruta}</td>
            <td>
                <div id="estado_${element.estado}"></div>
            </td>
            <td>
            <img src="../../../img/icono_borrar.png" Onclick="eliminar_caja(${element.id}, ${element.estado})"  title="Borrar"  alt="Borrar" width="15px">                
            </td>
            <td>                
            <button type="button" class="btn btn-success" data-toggle="modal" onclick="editar_caja(${element.id})">Editar</button>                                                   
            <button type="button" class="btn btn-primary" data-toggle="modal" onclick=mover_caja(${element.id})>></button>                                                   
            </td>
            <td width="3%">
            <img src="../../../img/history.png" Onclick="Historial(${element.id})"  title="Historial"  alt="Historial" width="15px">                
            </td>                
            </tr>
            `       
        $("#rows").append(row_list);
    })
    })

}



async function selectnivel() 
    {
        let deleteNivel=deleteDom_elements("select_nivel", "#listNivel" );
        console.log(deleteNivel);
        let archivo=$("#selArchivo").val();        
        await $.ajax({
            url:"../../ajax/controllerCaja.php?action=listarArbol", 
            method:"GET",
            data:{data:archivo}
        }).done(function(res){
            
            let data= JSON.parse(res);
            console.log(data); 
            data.forEach(element => {
                let opciones=`                
                <option id=listNivel value="${element.id}">${element.id}--${element.nombre}</option>
                `

                $("#select_nivel").append(opciones);
                $("#select_nivel").removeAttr("hidden");                
                $("#b_busquedaAvan").removeAttr("disabled");
            });
        })

        
    }

function deleteDom_elements(n_principalString, n_internoString) {
    
    if(n_principalString!=undefined && n_internoString!=undefined){

        let nodosprincipal=document.getElementById(n_principalString);
        let nodosinterno=document.querySelectorAll(n_internoString);
    
        nodosinterno.forEach(element => {                    
            nodosprincipal.removeChild(element); 
            
        });
        return "se elimino";

    }else{
        return "no existen";
    } 


    

}

function mover_caja(id) {    
    window.open('editarCajas.php?id_caja='+id, 'nuevaVentana', 'top=360, width=560, height=440, left=240, scrollbars=yes')    
}

function editar_caja(id) {
    $('#editcaja_Modal').modal('show');;
    $('#hidden_val').val(id);
    console.log(id);
}