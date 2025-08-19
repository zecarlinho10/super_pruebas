

async function selectnivel() 
    {
        let deleteNivel=deleteDom_elemens("select_nivel", "#listNivel" );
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

async function vistaRuta() 
{
    deleteDom_elemens( "nuevaruta" , "#rutaString" );

    let nivel=$("#select_nivel").val();


    await $.ajax({
            url:"../../ajax/controllerCaja.php?action=ver_ruta", 
            method:"GET",
            data:{data:nivel}
        }).done(function(res){            
            let data= JSON.parse(res);
            
            let ruta=`

            <h3 id="rutaString">${data.ruta}</h3>
            `

            $("#nuevaruta").append(ruta)            
        })

        
}

async function mover_caja(id_caja){
    
    
        let nodo=$("#select_nivel").val();
        let observacion=$("#Observacion").val();
        data={
            id_caja:id_caja,
            nodo:nodo,
            observacion:observacion
        }
        await $.ajax({
            url:"../../ajax/controllerCaja.php?action=moverCaja", 
            method:"GET",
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



function deleteDom_elemens(n_principalString, n_internoString) {
    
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

