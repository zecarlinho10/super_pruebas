list();



function list_subdepe() {
let cod_depe = $("#depe").val();
$.ajax({
    type: "POST",
    url: "./ajax.cronoTranferencias.php?action=listSubDepe",
    data: { cod_depe: cod_depe },
}).done(function (res) {
    let data = JSON.parse(res);
    let deleteNivel = deleteDom_elements("subDepe", "#list_subdepe");
    data.forEach((element) => {
    let list_subDepe = `
            <option id="list_subdepe" value="${element.DEPE_CODI}">${element.DEPE_CODI}-${element.DEPE_NOMB}</option>`;
    $("#subDepe").append(list_subDepe);
    });
});
}

function listsub1() {
let cod_subDepe = $("#subDepe").val();

$.ajax({
    type: "POST",
    url: "./ajax.cronoTranferencias.php?action=listSubDepe1",
    data: { cod_depe: cod_subDepe },
}).done(function (res) {
    let data = JSON.parse(res);
    if (data === "no") {
    let deleteNivel = deleteDom_elements("Subsec1", "#list_subdepe1");
    } else {
    let deleteNivel = deleteDom_elements("Subsec1", "#list_subdepe1");
    data.forEach((element) => {
        let list_subDepe = `
                <option id="list_subdepe1" value="${element.DEPE_CODI}">${element.DEPE_CODI}-${element.DEPE_NOMB}</option>`;

        $("#Subsec1").append(list_subDepe);
    });
    }
});
}



function days() {
    let deleteNivel = deleteDom_elements("day", "#days");        
    let mes=$("#mes").val();    
    let numero=parseInt(mes);    
    if(numero===1 || numero===3 || numero===5 || numero===7 || numero===8 || numero===10 || numero===12){
       //let <o ption value=01>Enero</option>
       
        let numberdays=31;
        for(var i=0; i<=numberdays; i++){
            let days=`
            <option id="days" value=${i}>${i}</option>        
        ` 
            $("#day").append(days);
        }
        
    }
    if(numero===4 || numero===6 || numero===9 || numero===11){
        let numberdays=30;
        for(var i=0; i<=numberdays; i++){
            let days=`
            <option id="days" value=${i}>${i}</option>        
        ` 
            $("#day").append(days);
        }
                                    
    }
    if(numero===2 ){
        //let <o ption value=01>Enero</option>
        let numberdays=28;
        for(var i=0; i<=numberdays; i++){
            let days=`
            <option id="days" value=${i}>${i}</option>        
        ` 
            $("#day").append(days);
        }
                                    
    }

    
}
//CRUD CRONOGRAMAS 
 
function newSchedule(){
    let depe=$("#depe").val();
    let subDep=$("#subDepe").val();
    let Subsec1=$("#Subsec1").val();
    let mes=$( "#mes").val();
    let day=$( "#day").val();
    

    let activity=$("#activity").val();
    let data={
        depe:depe,
        subDep:subDep,
        Subsec1:Subsec1,
        mes:mes,
        day:day,
        activity:activity
    }
    $.ajax({
        type: "POST",
        url: "./ajax.cronoTranferencias.php?action=newSchedule",
        data: { data: data }
    }).done(function (res) {
        Swal.fire({
            html: res,            
            
            preConfirm: () =>
            {				
                list ();
            }
        })
    })
    
}

function list () {
    let deleteNivel = deleteDom_elements("rows_tranfer", "#rows");        
    $.ajax({
        type: "GET",
        url: "ajax.cronoTranferencias.php?action=listSchedule",        
    }).done(function (res) {
        let data = JSON.parse(res);
        if(data=="error"){
            let row =`
            <tr id="rows">
                <td colspan="6" style:text-align:center >Sin Elementos</td>                
            </tr>
        `;    
        $("#rows_tranfer").append(row); 

        }else{
            
            data.forEach(element => {       
                let fecha=element.FECHA.split('-', 3);        
                let mes=fecha[1];
                let dia=fecha[2];
                let year=fecha[0];
                let alone_day=dia.split(' ', 3); 
                stringFinally=mes+"/"+alone_day[0]+"/"+year;        
                date=new Date(stringFinally);
                var options = { month: 'long', day: 'numeric' };  
                let fechaString= date.toLocaleDateString("es-ES", options)
                
                if( element.DEPENDENCIA===element.SUB  && element.DEPENDENCIA===element.SUB1){
                    let row=`
                        <tr id="rows">
                            <td>${element.DEPENDENCIA}</td>
                            <td></td>
                            <td></td>
                            <td>${fechaString}</td>
                            <td>${element.ACTIVIDAD}</td>
                            <td><img src="../../iconos/lapiz.png" Onclick="edit_transfer(${element.ID})"  title="Editar"  alt="Editar" width="25px"></td>
                            <td><img src="../../img/icono_borrar.png" Onclick="eliminar_transfer( ${element.ID})"  title="Borrar"  alt="Borrar" width="15px"> </td>                            
                        </tr>
                    `;            
                    $("#rows_tranfer").append(row);            
                
                }
                if(element.SUB===element.SUB1 && element.SUB!=element.DEPENDENCIA){
                    let row=`
                        <tr id="rows">
                            <td>${element.DEPENDENCIA}</td>
                            <td>${element.SUB}</td>
                            <td></td>
                            <td>${fechaString}</td>
                            <td>${element.ACTIVIDAD}</td>
                            <td><img src="../../iconos/lapiz.png" Onclick="edit_transfer(${element.ID})"  title="Editar"  alt="Editar" width="25px"></td>
                            <td><img src="../../img/icono_borrar.png" Onclick="eliminar_transfer( ${element.ID})"  title="Borrar"  alt="Borrar" width="15px"> </td>                            
                        </tr>
                    `;            
                    $("#rows_tranfer").append(row); 
                    
                }

                if(element.DEPENDENCIA!=element.SUB && element.SUB!=element.SUB1){
                    let row=`
                        <tr id="rows">
                            <td>${element.DEPENDENCIA}</td>
                            <td>${element.SUB}</td>
                            <td>${element.SUB1}</td>
                            <td>${fechaString}</td>
                            <td>${element.ACTIVIDAD}</td>
                            <td><img src="../../iconos/lapiz.png" Onclick="edit_transfer(${element.ID})"  title="Editar"  alt="Editar" width="25px"></td>
                            <td><img src="../../img/icono_borrar.png" Onclick="eliminar_transfer( ${element.ID})"  title="Borrar"  alt="Borrar" width="15px"> </td>                            
                        </tr>
                    `;            
                    $("#rows_tranfer").append(row);            
                   
                }
                
            });

        }

        
    
    })
}




function edit_transfer(id){
    $.ajax({
        type: "GET",
        url: "ajax.cronoTranferencias.php?action=searchById", 
        data:{id:id}       
    }).done(function (res) {
        let data = JSON.parse(res);
        let fecha=data[0].FECHA.split('-', 3);        
        let mes=fecha[1];
        let dia=fecha[2];
        let year=fecha[0];
        let alone_day=dia.split(' ', 3); 
        stringFinally=mes+"/"+alone_day[0]+"/"+year;        
        date=new Date(stringFinally);
        var options = { month: 'long', day: 'numeric' };  
        let fechaString= date.toLocaleDateString("es-ES", options)
        Swal.fire({
            html:`<h1>Desea editar la transferencia con actividad: ${data[0].ACTIVIDAD} <br> con fecha ${fechaString}</h1>
                <div id="formModal"> 
                        <div>
                                <label for="mes">Mes</label><br>
                                <select name="mes" id="mes" onchange="days()">
                                    <option selected>...</option>
                                    <option value=1>Enero</option>
                                    <option value=2>Febrero</option>
                                    <option value=3>Marzo</option>
                                    <option value=4>Abril</option>
                                    <option value=5>Mayo</option>
                                    <option value=6>Junio</option>
                                    <option value=7>Julio</option>
                                    <option value=8>Agosto</option>
                                    <option value=9>Septiembre</option>
                                    <option value=10>Octubre</option>
                                    <option value=11>Noviembre</option>
                                    <option value=12>Diciembre</option>
                                </select>
                        </div>

                        <div>
                                <label for="dia">Dia</label><br>
                                <input type="number" name="dia" id="dia">
                        </div>
                        
                        <div>
                                <label for="activity">Actividad</label> <br>                                
                                <select name="activity" id="activity">
                                        <option value="" selected>...</option>
                                        <option value="Acompañamiento inicial GGISC">Acompañamiento inicial GGISC</option>
                                        <option value="Entrega y validación de FUID">Entrega y validación de FUID</option>
                                        <option value="Envío Transferencia" >Envío Transferencia</option>                                        
                                </select>
                        </div>
            `,
            width: 600,
            confirmButtonText: `Editar`,
            showDenyButton: true,
            denyButtonText: `Cancelar`,
            preConfirm: () =>
            {				
                let  mes = Swal.getPopup().querySelector('#mes').value
                let  dia = Swal.getPopup().querySelector('#dia').value
                let  actividad = Swal.getPopup().querySelector('#activity').value
                let data={
                    mes:mes,
                    dia:dia,
                    actividad:actividad,
                    id:id
                }
                $.ajax({
                    type: "POST",
                    url: "ajax.cronoTranferencias.php?action=Edit", 
                    data:data
                }).done(function (res) {
                    Swal.fire({
                        html:res,
                        preConfirm: () =>
                        {				
                            list ();
                        }
                    })
                })
                //list ();
            }
        })
    })    

}

function eliminar_transfer(id){
    
    Swal.fire({
        html: `<h1>Esta seguro que desea eliminar esta transferencia</h1><br>`,                    
        confirmButtonText: `Eliminar`,
        showDenyButton: true,
        denyButtonText: `Cancelar`,
        preConfirm: () =>
        {				
            $.ajax({
                type: "GET",
                url: "ajax.cronoTranferencias.php?action=delete", 
                data:{id:id}       
            }).done(function (res) {
                Swal.fire({
                    html:res,
                    preConfirm: () =>
                    {				
                        list ();
                    }
                })
            })
        }
    })
}

function deleteDom_elements(n_principalString, n_internoString) {
    if (n_principalString != undefined && n_internoString != undefined) {
    let nodosprincipal = document.getElementById(n_principalString);
    let nodosinterno = document.querySelectorAll(n_internoString);

    nodosinterno.forEach((element) => {
        nodosprincipal.removeChild(element);
    });
        return "se elimino";
        } else {
        return "no existen";
        }
}