var arrayArchivos = new Array();
var arrayNombres  = new Array();
var arrayPadres   = new Array();
var arrayTipo     = new Array();
var arrayRef1     = new Array();
var arrayRef2     = new Array();
var arrayLong     = new Array();
var arrayRuta     = new Array();

// $('#AccionCaliope').show();
function selNivel(nivelSel) {
    // console.log(nivelSel);
    // console.log(typeof(nivelSel.value));
    // console.log(nivelSel.value);
    // console.log(nivelSel.getAttribute('name'));
    var tbl = document.getElementById("tablaNiveles")
    var tblBody = document.getElementById("tabBodyNiveles");
    var nivelActual = nivelSel.getAttribute('data-nivel');
    var nivelSiguiente = String(Number(nivelActual)+1);
    if(nivelSel.value != "-1"){
        document.getElementById('text_cant'+nivelActual).disabled=false;
        if(document.getElementById("selNivel"+nivelSiguiente) == null && Number(nivelActual) < 6){
            // console.log("FilaNivel"+nivelSiguiente+" no existe, creando...");
            var fila = document.createElement("tr");
            fila.id = "filaNivel"+nivelSiguiente;
            for (let r = 0; r < 4; r++) {
                var columna = document.createElement("td");
                if(r == 0) {
                    var textNivel = "Nivel "+nivelSiguiente+": ";
                    columna.innerHTML = textNivel.bold();
                    columna.align = "right";
                }else if(r == 1) {
                    var col_cuerpo = document.createElement('select');
                    col_cuerpo.id = "selNivel"+nivelSiguiente;
                    col_cuerpo.name = "selNivel"+nivelSiguiente;
                    col_cuerpo.dataset.nivel = nivelSiguiente;
                    col_cuerpo.onchange = function() {selNivel(this);}
                    col_cuerpo.style = "width:230px";
                    // console.log(col_cuerpo);
                    col_cuerpo.appendChild(new Option("- Seleccione -","-1",true));
                    col_cuerpo.appendChild(new Option("Edificio","1"));
                    col_cuerpo.appendChild(new Option("Repositorio","2"));
                    col_cuerpo.appendChild(new Option("Piso","3"));
                    col_cuerpo.appendChild(new Option("Fila","4"));
                    col_cuerpo.appendChild(new Option("Entrepaño","5"));
                    col_cuerpo.appendChild(new Option("Cuerpo","6"));
                    col_cuerpo.appendChild(new Option("Estante","7"));
                    col_cuerpo.appendChild(new Option("Cara","8"));
                    col_cuerpo.appendChild(new Option("Bandeja","9"));
                    
                    columna.appendChild(col_cuerpo);
                }else if(r == 2) {
                    columna.innerHTML = "Cantidad: ".bold();
                    columna.align= "right";
                }else if(r == 3){
                    var col_cuerpo = document.createElement('input');
                    col_cuerpo.id = "text_cant"+nivelSiguiente;
                    col_cuerpo.disabled = true;
                    col_cuerpo.type = "number";
                    col_cuerpo.min = "1";
                    col_cuerpo.value="1";
                    col_cuerpo.size = "7";
                    // col_cuerpo.maxlength=""
                    columna.appendChild(col_cuerpo);
                }
                fila.appendChild(columna);
            }
            tblBody.appendChild(fila);
            tbl.appendChild(tblBody);
        }
        if((nivelSel.value == "5" || nivelSel.value == "9") && document.getElementById("num_long"+nivelActual) == null){
            var fila = document.getElementById("filaNivel"+nivelActual);

            var col = document.createElement("td");
            col.innerHTML = "Longitud: ".bold();
            col.id = "label_long"+nivelActual;
            col.width = "7%";
            col.align= "right";
            fila.appendChild(col);
            var col = document.createElement("td");
            col.id = "col_long"+nivelActual;
            col.width = "27%";
            var col_cuerpo = document.createElement('input');
            col_cuerpo.id = "num_long"+nivelActual;
            col_cuerpo.type = "number";
            col_cuerpo.size = "7";
            col_cuerpo.min = "1";
            col_cuerpo.value="1";
            col.appendChild(col_cuerpo);
            fila.appendChild(col);
        }else if((nivelSel.value != "5" && nivelSel.value != "9") && document.getElementById("num_long"+nivelActual) != null){
            var col = document.getElementById("label_long"+nivelActual);
            col.parentNode.removeChild(col);
            var numcol = document.getElementById("num_long"+nivelActual);
            numcol.parentNode.removeChild(numcol);
            var col = document.getElementById("col_long"+nivelActual);
            col.parentNode.removeChild(col);
        }  
    }else{
        document.getElementById('text_cant'+nivelActual).disabled=true;
        var filaSiguiente =document.getElementById("filaNivel"+nivelSiguiente);
        
        if(filaSiguiente) {
            // console.log("Nivel siguiente: "+nivelSiguiente)
            var row = filaSiguiente;
            row.parentNode.removeChild(row);
        }
        // console.log("filaNivel"+nivelSiguiente+" eliminado");
    }

    for (let i = Number(nivelActual)+1; i <= 6 ; i++) {
        var row = document.getElementById("filaNivel"+i);
        // console.log("selNivel"+i);
        if(document.getElementById("selNivel"+(i-1)) == null && document.getElementById("selNivel"+(i)) != null) {
            row.parentNode.removeChild(row);
        }
    }

    var nivel1 = document.getElementById('selNivel1');

    var first = nivel1.getAttribute('data-first');
    // console.log(first);
    if(first == "0"){
        if(nivel1.value != '-1') nivel1.style.border="";
        else nivel1.style.border="medium solid #CF5151";
    }else nivel1.setAttribute('data-first', 0);
}

function listaUsuarios(boxDependencia){
    if(document.getElementById("depsel").value != "0") document.getElementById("depsel").style.border="";
    else document.getElementById("depsel").style.border="medium solid #CF5151";
    document.getElementById("sel_usua").style.border="";
    $.post( "../../include/tx/json/getInfoUsuariosDep.php", {id: boxDependencia.value})
     .done(function( data ){
        // console.log(boxDependencia.value);
        var boxUsua = document.getElementById("sel_usua");
        boxUsua.length = 0; 
        boxUsua.appendChild(new Option("- Seleccione -", "0",true));
        if(boxDependencia.value == '0') boxUsua.disabled = true;
        else boxUsua.disabled = false;

        var myObj = JSON.parse(data);
        // console.log(myObj);
        for (x in myObj) {
            var nombreUs = myObj[x].USUA_NOMB;
            boxUsua.appendChild(new Option(nombreUs, myObj[x].USUA_CODI));
        }
        
      });
}

function usuarioSeleccionado(boxUsuario){
    if(boxUsuario.value != "0") boxUsuario.style.border="";
    else boxUsuario.style.border="medium solid #CF5151";
}

function listaArchivo(){
    arrayArchivos = [];
    arrayNombres  = [];
    arrayPadres   = [];
    arrayTipo     = [];
    arrayRef1     = [];
    arrayRef2     = [];
    arrayLong     = [];
    codArch = document.getElementById('text_adm_codi').value;
    var nivelSel = document.getElementById("selNivel1");
    nivelSel.value = "-1";
    nivelSel.dataset.first = '1';
    // console.log(nivelSel);
    
    // selNivel(nivelSel);

    // console.log("Cod. salida: "+codArch);
    if (codArch){
        $.post( "../ajax/ajaxBuscarArchivo.php", {codigo: document.getElementById('text_adm_codi').value})
            .done(function( data ){
            var myObj = JSON.parse(data);
            // console.log(myObj);
            insertarTabla(myObj);
            });
    }else{
        buscarGeneral(); 
        // console.log("Vacio");
    }
    
}

function listaArchivoGenerado(codArch){
    arrayArchivos = [];
    arrayNombres  = [];
    arrayPadres   = [];
    arrayTipo     = [];
    arrayRef1     = [];
    arrayRef2     = [];
    arrayLong     = [];
    if (codArch){
        $.post( "../ajax/ajaxBuscarArchivo.php", {codigo: codArch})
        .done(function( data ){
        var myObj = JSON.parse(data);
        // console.log(myObj);
        insertarTabla(myObj);
        });
    }else{
        buscarGeneral(); 
        // console.log("No existe el archivo");
    }
}

function crearArchivo() {
    document.getElementById("depsel").style.border="";
    document.getElementById("sel_usua").style.border="";
    var arrayNiveles = new Array();
    var arrayCantidades = new Array();
    var arrayLongitudes = new Array();
    for (let i = 1; i < 7; i++) {
        var nivel    = document.getElementById('selNivel'+i);
        var cantidad = document.getElementById('text_cant'+i);
        var longitud = document.getElementById('num_long'+i);
        
        if(nivel && nivel.value != '-1') {
            arrayNiveles.push([nivel.value,nivel.options[nivel.value].text]);
            arrayCantidades.push(cantidad.value);
            if(longitud) arrayLongitudes.push(longitud.value);
            else arrayLongitudes.push('0');
            var ultimoNivel = String(i);
        }
    }
    // var codigo =  		  document.getElementById('text_adm_codi').value;
    var nom_archivo =     document.getElementById('text_adm_archivo').value;
    var usua_codi =       document.getElementById('sel_usua').value;
    var depe_codi =       document.getElementById('depsel').value;
    var tipo_gestion =       document.getElementById('sel_tipo_gestion').value;
    
    /* var capacidad =       document.getElementById(null).value;
    var ref_uno = 		  document.getElementById(null).value;
    var ref_dos = 		  document.getElementById(null).value;
    var json_capacidad =  document.getElementById(null).value;     */
    // console.log(ultimoNivel);
    // console.log(arrayNiveles);
    // console.log(arrayCantidades);
    // console.log(arrayLongitudes);
    // console.log(nom_archivo);
    // console.log(usua_codi);
    // console.log(depe_codi);
    if (tipo_gestion!="-1") {
        if(depe_codi != "0"){
            // document.getElementById('depsel').color="";
            if(usua_codi != "0"){
                // document.getElementById('sel_usua').color="";
                if(document.getElementById('selNivel1').value != '-1'){
                    document.getElementById("selNivel1").style.border="";
                    if(document.getElementById("text_adm_archivo").value != ""){
                        document.getElementById("text_adm_archivo").style.border="";
                        $.post("../ajax/ajaxCrearArchivo.php", {   //codigo: 		codigo,
                                                                    ult_nivel: 		ultimoNivel,
                                                                    nom_archivo:    nom_archivo,
                                                                    tipo_archivo: 		arrayNiveles,
                                                                    usua_codi: 		usua_codi,
                                                                    depe_codi: 		depe_codi,
                                                                    cantidades:     arrayCantidades,
                                                                    tipo_gestion: tipo_gestion,
                                                                    longitudes:     arrayLongitudes
                                                                    /* capacidad: 		capacidad,
                                                                    ref_uno: 		ref_uno,
                                                                    ref_dos: 		ref_dos,
                                                                    json_capacidad: json_capacidad*/})
                            .done(function( data ){
                                var myObj = JSON.parse(data);
                                // console.log(myObj);
                                var nivelSel1 = document.getElementById("selNivel1");
                                nivelSel1.dataset.first = '1';
                                // console.log(nivelSel);
                                nivelSel1.value = "-1";
                                selNivel(nivelSel1);
                                listaArchivoGenerado(myObj);
                            });
                        }else{
                            document.getElementById("text_adm_archivo").style.border="medium solid #CF5151";
                        }
                }else{
                    // console.log("No se ha seleccionado elemento en nivel 1");
                    document.getElementById("selNivel1").style.border="medium solid #CF5151";
                }
            }else {
                // document.getElementById("sel_usua").className = ' form-label form-label-border-color: red';
            //    console.log("No se ha seleccionado usuario");
               document.getElementById("sel_usua").style.border="medium solid #CF5151";
            }
        }else {
            // document.getElementById("depsel").className = ' form-label form-label-border-color: red';
            // console.log("No se ha seleccionado dependencia");
            document.getElementById("depsel").style.border="medium solid #CF5151";
        }
    }else{
        document.getElementById("sel_tipo_gestion").style.border="medium solid #CF5151";
    }
    
}

function buscarGeneral(){
        arrayArchivos = [];
        arrayNombres  = [];
        arrayPadres   = [];
        arrayTipo     = [];
        arrayRef1     = [];
        arrayRef2     = [];
        arrayLong     = [];
        arrayRuta     = [];
    $.post( "../ajax/ajaxArchivosGenerales.php")
     .done(function( data ){
        var myObj = JSON.parse(data);
        // console.log(myObj);
        insertarTabla(myObj);
        var nivelSel = document.getElementById("selNivel1");
        // console.log(nivelSel);
        nivelSel.value = "-1";
        selNivel(nivelSel);
      });
}

function borrarArchivo(){
    $("#modalConfirmarB").modal("hide");
    var arrayInfoBorrado = new Array();
    for (let i = 0; i < arrayArchivos.length; i++) {
        codArch = arrayArchivos[i];
        // console.log(codArch);
        
        if (codArch){
            // $.post( "../ajax/ajaxBorradoArchivo.php", {codigo: codArch})

            $.ajax({
                url: "../ajax/ajaxBorradoArchivo.php",
                type: 'POST',
                data: {codigo: codArch},
                async: false,
                success: function( data ){
                    
                    var myObj = JSON.parse(data);
                    arrayInfoBorrado.push([myObj.ID,myObj.NOM_ARCHIVO.replace(/Ã±/g,"\u00f1"), myObj.MENSAJE]);
                }});
        }else{
            // console.log("Error, seleccione un archivo");
        }     
    } 
    // console.log("Array de novedades: "+arrayInfoBorrado)
    confirmarBorrado(arrayInfoBorrado);
}

function markAll(){
    if(document.form1.elements.checkAll.checked) {
      for(i=2;i<document.form1.elements.length;i++)
        document.form1.elements[i].checked=1;
    } else {
      for(i=2;i<document.form1.elements.length;i++)
        document.form1.elements[i].checked=0;
    }
    clicTx();
}


function clicTx(){
    sw=0;
    // console.log("IDS seleccionados: ");
    $('input[name^="checkValue"]').each(function(index){
        if($(this).prop('checked') && $(this) != undefined) {
            // rads += $(this).attr('id')+",";
            // arrayArchivos = [];
            var idArchivo = $(this).attr('id');
            var nom_archivo = $(this).attr('data-nom-archivo');
            if ($(this).attr('data-id-padre') == "null") var id_padre = "0";
            else var id_padre = $(this).attr('data-id-padre');
            var id_tipo_arch = $(this).attr('data-cod-tipo');
            // console.log(idArchivo);
            if(!arrayArchivos.includes(idArchivo)){
                arrayArchivos.push(idArchivo);
                arrayNombres.push(nom_archivo);
                arrayPadres.push(id_padre);
                arrayTipo.push(id_tipo_arch);
            }
        }
        else{
            var idArchivo = arrayArchivos.indexOf($(this).attr('id'));
            // console.log(idArchivo);
            if(idArchivo !=-1){
                arrayArchivos.splice(idArchivo);
                arrayNombres.splice(idArchivo);
                arrayPadres.splice(idArchivo);
                arrayTipo.splice(idArchivo);
            }
            // console.log(arrayArchivos);
        }
    });
    if(arrayArchivos.length == 0) $('#selectorAccion').hide();
    else {
        $('#selectorAccion').show();
        $('#AccionCaliope').val("0");
    }
    // console.log("Cod archivos "+arrayArchivos);
    // console.log("Nombre archivos "+arrayNombres);
    // console.log("Cod padres "+arrayPadres);
}

function accionSeleccion(){
    codAccion= $('#AccionCaliope').val();
    
    // console.log("Array: "+arrayArchivos);
    if(codAccion == "1"){
        // console.log("Accion seleccionada: "+codAccion);
        ventanaModificar();
    }
    else if(codAccion == "2"){
        // console.log("Accion seleccionada: "+codAccion);
        $("#modalConfirmarB").modal();
    }
}

function confirmarBorrado(arrayInfoBorrado) {
    // console.log("Confirmada la eliminacion con array:"+arrayInfoBorrado);
    var textInfo = new String("Se realizaron las siguientes operaciones: <br><br>");
    for (let i = 0; i < arrayInfoBorrado.length; i++) {
        textInfo += ("* "+arrayInfoBorrado[i][1]+" ["+ arrayInfoBorrado[i][0]+"]: ").bold() +arrayInfoBorrado[i][2]+"<br>";
    }
    document.getElementById("modalInfoTitulo").innerHTML = "Borrado";
    document.getElementById("modalInfoText").innerHTML = textInfo;
    $("#modalInfo").modal();
    listaArchivoGenerado(null);
    arrayArchivos=[];
    arrayNombres=[];
    arrayPadres=[];
    arrayTipo=[];
    $('#selectorAccion').hide();
    // $("#modalInfo").modal('hide');
    // $('#modalConfirmarB').modal('hide');
}

function ventanaModificar(nom_archivo){
    arrayLong = [];
    arrayRef1 = [];
    arrayRef2 = [];
    arrayRuta = [];

    // var codTipo = new Array();
    if(nom_archivo) {
        // console.log("Nombre: " + nom_archivo.text);
        // console.log("Id:" + nom_archivo.dataset.idArchivo);
        // console.log("Id Padre: " + nom_archivo.dataset.idPadre);
        // console.log("Id Tipo: " + nom_archivo.dataset.codTipo);
        // // console.log("Ruta: "+ nom_archivo.dataset.ruta);
        // codTipo.push(nom_archivo.dataset.codTipo);
        for(i=2;i<document.form1.elements.length;i++) document.form1.elements[i].checked=0;
        clicTx();
    }

    // }else codTipo = arrayTipo;

    // console.log("Imprimir arrayArchivo: "+arrayArchivos.length);
    
    var tablaMod     = document.getElementById("tabla_mod");
    var tablaModBody = document.getElementById("tabla_mod_body");
    tablaMod.removeChild(tablaModBody);
    var tablaModBody = document.createElement("tbody");
    tablaModBody.id = "tabla_mod_body";
    tablaMod.appendChild(tablaModBody);
    if(arrayArchivos.length > 0 ) var n = arrayArchivos.length;
    else var n=1;

    for (let i = 0; i < n; i++){

        if(nom_archivo) var ids = nom_archivo.dataset.idArchivo;
        else            var ids = arrayArchivos[i];
        $.ajax({
            url: "../ajax/ajaxObtenerInfoArchivo.php",
            type: 'POST',
            data: {codigo: ids},
            async: false,
            success: function( data ){
                
                var myObj = JSON.parse(data);
                // console.log(myObj);
                for (x in myObj) {
                    // myObj.indexOf(myObj[x].REF_UNO):

                    arrayRef1.push(myObj[x].REF_UNO);
                    arrayRef2.push(myObj[x].REF_DOS);
                    arrayLong.push(myObj[x].LONGITUD);
                    arrayRuta.push(myObj[x].RUTA);
                    if(nom_archivo){
                        arrayArchivos=[];
                        arrayNombres=[];
                        arrayPadres=[];
                        arrayTipo=[];
                        arrayArchivos.push(myObj[x].ID);
                        arrayNombres.push(myObj[x].NOM_ARCHIVO);
                        arrayPadres.push(myObj[x].ID_PADRE);
                        arrayTipo.push(myObj[x].ID_TIPO_ARCH);
                    }
                }
            }
        });

        // console.log("Nombre: " + arrayNombres[i]);
        // console.log("Id:" + arrayArchivos[i]);
        // console.log("Id Padre: " + arrayPadres[i]);
        // console.log("Id Tipo: " + arrayTipo[i]);
        // console.log("Ruta: "+ arrayRuta[i]);

        // console.log(i);
        var fila = document.createElement("tr");
        var col  = document.createElement("td");
        col.style="width: 100%; text-align: center;";
        col.colSpan = 4;
        col.innerHTML = ("Archivo "+arrayArchivos[i]+": "+arrayNombres[i] + " (Ruta: "+arrayRuta[i]+")").bold();
        // else col.innerHTML = ("Archivo "+nom_archivo.dataset.idArchivo+": "+nom_archivo.text + " (Ruta: "+arrayRuta[i]+")").bold();
        fila.appendChild(col);
        tablaModBody.appendChild(fila);
        
        col  = document.createElement("td");
        col.style="width: 25%; text-align: right;";
        col.innerHTML = "Nuevo código padre: ";
        fila  = document.createElement("tr");
        fila.appendChild(col);
        tablaModBody.appendChild(fila);
        
        var input  = document.createElement("input");
        input.name="text_cambio_padre"+arrayArchivos[i];
        input.id="text_cambio_padre"+arrayArchivos[i];
        input.type = "number";
        input.size = 30;
        input.className = "text_input";
            // if(nom_archivo) {
            //     if((nom_archivo.dataset.idPadre) == "null"){
            //         input.placeholder =  "No tiene cód. padre";
            //         input.disabled=true;
            //     }
            //     else input.placeholder = "Cód. padre anterior: " + nom_archivo.dataset.idPadre;
            // }
            // else {
                if(arrayPadres[i] == "0" || arrayPadres[i] == null){
                    input.placeholder = "No tiene cód. padre";
                    input.disabled=true;
                }else {
                    input.placeholder = "Cód. padre anterior: " + arrayPadres[i];
                    input.defaultValue = arrayPadres[i];
                 }
        col = document.createElement("td");
        col.style="width: 25%; text-align: left;";
        col.appendChild(input);
        fila.appendChild(col);
        tablaModBody.appendChild(fila);
        
        col  = document.createElement("td");
        col.style="width: 25%; text-align: right;";
        col.innerHTML = "Nuevo nombre de archivo: ";
        // fila  = document.createElement("tr");
        fila.appendChild(col);
        tablaModBody.appendChild(fila);

        input  = document.createElement("input");
        input.name="text_cambio_nombre"+arrayArchivos[i];
        input.id="text_cambio_nombre"+arrayArchivos[i];
        input.type = "text";
        input.size = 30;
        input.className = "text_input";
        // if(nom_archivo) {
        //     input.defaultValue = nom_archivo.text.substring(2,nom_archivo.text.length - 1);
        // }
        // else {
            input.defaultValue = arrayNombres[i];
        // }
        col = document.createElement("td");
        col.style="width: 25%; text-align: left;";
        col.appendChild(input);
        fila.appendChild(col);
        tablaModBody.appendChild(fila);

        if(arrayTipo[i] == "1"){
            // Referencia 1
            col  = document.createElement("td");
            col.style="width: 25%; text-align: right;";
            col.innerHTML = "Nombre / Referencia 1: ";
            fila  = document.createElement("tr");
            fila.appendChild(col);
            tablaModBody.appendChild(fila);

            input  = document.createElement("input");
            input.name="text_cambio_ref1_"+arrayArchivos[i];
            input.id="text_cambio_ref1_"+arrayArchivos[i];
            input.type = "text";
            input.size = 30;
            input.className = "text_input";
            input.defaultValue = arrayRef1[i];
            col = document.createElement("td");
            col.style="width: 25%; text-align: left;";
            col.appendChild(input);
            fila.appendChild(col);
            tablaModBody.appendChild(fila);

            // Referencia 2
            col  = document.createElement("td");
            col.style="width: 25%; text-align: right;";
            col.innerHTML = "Nombre / Referencia 2: ";
            // fila  = document.createElement("tr");
            fila.appendChild(col);
            tablaModBody.appendChild(fila);

            input  = document.createElement("input");
            input.name="text_cambio_ref2_"+arrayArchivos[i];
            input.id="text_cambio_ref2_"+arrayArchivos[i];
            input.type = "text";
            input.size = 30;
            input.className = "text_input";
            input.defaultValue = arrayRef2[i];
            col = document.createElement("td");
            col.style="width: 25%; text-align: left;";
            col.appendChild(input);
            fila.appendChild(col);
            tablaModBody.appendChild(fila);
        }
        if(arrayTipo[i] == "5" || arrayTipo[i] == "9"){
            // Longitud
            col  = document.createElement("td");
            col.colSpan = 2;
            col.style="width: 50%; text-align: right;";
            col.innerHTML = "Longitud: ";
            fila  = document.createElement("tr");
            fila.appendChild(col);
            tablaModBody.appendChild(fila);

            input  = document.createElement("input");
            input.name="text_cambio_long_"+arrayArchivos[i];
            input.id="text_cambio_long_"+arrayArchivos[i];
            input.type = "text";
            input.size = 30;
            input.className = "text_input";
            input.defaultValue = arrayLong[i];
            col = document.createElement("td");
            col.colSpan = 2;
            col.style="width: 50%; text-align: left;";
            col.appendChild(input);
            fila.appendChild(col);
            tablaModBody.appendChild(fila);
            fila = document.createElement("td");
            tablaModBody.appendChild(fila);
        }
    }
    $("#modalConfirmarM").modal();
}

function modificarArchivo(){
    // console.log("Archivos a modificar: "+arrayArchivos);
    var arrayInfoModificacion = new Array();

    for (let i = 0; i < arrayArchivos.length; i++) {
        var newCodPadre  = document.getElementById("text_cambio_padre"+arrayArchivos[i]).value;
        var newNombre    = document.getElementById("text_cambio_nombre"+arrayArchivos[i]).value;
        if(document.getElementById("text_cambio_ref1_"+arrayArchivos[i])) var newRef1      = document.getElementById("text_cambio_ref1_"+arrayArchivos[i]).value;
        if(document.getElementById("text_cambio_ref2_"+arrayArchivos[i])) var newRef2      = document.getElementById("text_cambio_ref2_"+arrayArchivos[i]).value;
        if(document.getElementById("text_cambio_long_"+arrayArchivos[i])) var newLongitud  = document.getElementById("text_cambio_long_"+arrayArchivos[i]).value;

        // console.log("newCodPadre: " + newCodPadre);
        // console.log("newNombre: " + newNombre);
        // console.log("newRef1: " + newRef1);
        // console.log("newRef2: " + newRef2);
        // console.log("newLongitud: " + newLongitud);
        $.ajax({
            url: "../ajax/ajaxModificarArchivo.php",
            type: 'POST',
            data: {codigo       :  arrayArchivos[i],
                   newCodPadre  :  newCodPadre,
                   newNombre    :  newNombre,
                   newRef1      :  newRef1,
                   newRef2      :  newRef2,
                   newLongitud  :  newLongitud,
                   tipoArchivo  :  arrayTipo[i]
            },
            async: false,
            success: function( data ){
                
                var myObj = JSON.parse(data);
                arrayInfoModificacion.push(myObj);
                // console.log(myObj);
            }
        });
    } 

    $("#modalConfirmarM").modal('hide');
    
    confimarModificacion(arrayInfoModificacion);
}

function confimarModificacion(arrayInfoModificacion){
    var textInfo = new String("Se realizaron las siguientes operaciones: <br><br>");
    for (let i = 0; i < arrayInfoModificacion.length; i++) {
        if(arrayInfoModificacion[i].EOF == true) textInfo += "* "+ arrayNombres[i] +" ["+arrayArchivos[i]+"]: ¡La modificación del archivo fue exitosa! <br>";
        else                                       textInfo += "* "+ arrayNombres[i] +" ["+arrayArchivos[i]+"]: ERROR - No fue posible realizar la modificación. <br>";
        // textInfo += ("* "+arrayInfoBorrado[i][1]+" ["+ arrayInfoBorrado[i][0]+"]: ").bold() +arrayInfoBorrado[i][2]+"<br>";
        // console.log(arrayInfoModificacion[i].EOF);
    }
    document.getElementById("modalInfoTitulo").innerHTML = "Modificación";
    document.getElementById("modalInfoText").innerHTML = textInfo;
    
    $("#modalInfo").modal();

    var nivelSel1 = document.getElementById("selNivel1");
    nivelSel1.dataset.first = '1';

    listaArchivoGenerado(null);
    arrayArchivos = [];
    arrayArchivos=[];
    arrayNombres=[];
    arrayPadres=[];
    arrayTipo=[];
    $('#selectorAccion').hide();
}

function buscarArchivoID(archivo){
    // console.log("ID de archivo: "+archivo.dataset.idArchivo);
    document.getElementById('text_adm_codi').value = archivo.dataset.idArchivo;
    listaArchivo();
}

function insertarTabla(objArchivo){
    var tblArch     = document.getElementById("dt_basic")
    // $("#tbl_arch_body").remove(); 
    var tblArchBody = document.getElementById("tbl_arch_body");
    tblArch.removeChild(tblArchBody);
    var tblArchBody = document.createElement("tbody");
    tblArchBody.id = "tbl_arch_body";
    tblArchBody.style =  "width: 100%";
    tblArch.appendChild(tblArchBody);
    // tblArchBody.className = "table-condensed";
    var arrayObj = new Array();
    for (x in objArchivo) {
        var fila = document.createElement("tr");
        fila.className = "unread";
        arrayObj = [];
        if(objArchivo[x].ID_TIPO_ARCH == 5) nom_archivo = objArchivo[x].NOM_ARCHIVO.replace(/ÃÂ±/g,"\u00f1");
        else                            nom_archivo = objArchivo[x].NOM_ARCHIVO;
        arrayObj.push(objArchivo[x].ID_PADRE);
        arrayObj.push(objArchivo[x].RUTA);
        arrayObj.push(objArchivo[x].ID);
        arrayObj.push(objArchivo[x].NIVEL);
        arrayObj.push(nom_archivo);
        // arrayObj.push(objArchivo[x].DEPE_CODI);
        // arrayObj.push(objArchivo[x].USUA_CODI);
        arrayObj.push(objArchivo[x].DEPE_NOMB);
        arrayObj.push(objArchivo[x].USUA_NOMB);
        // arrayObj.push(objArchivo[x].ID_TIPO_ARCH);
        arrayObj.push(objArchivo[x].CAPACIDAD);
        // arrayObj.push(objArchivo[x].REF_UNO);
        // arrayObj.push(objArchivo[x].REF_DOS);
        // arrayObj.push(objArchivo[x].JSON_CAPACIDAD);
        // arrayObj.push(objArchivo[x].LONGITUD);
        // fila.appendChild(document.createElement("td"));
        var colChk = document.createElement("td");
        colChk.className = "inbox-table-icon sorting_1";
        var divChk = document.createElement("div");
        var labelChk = document.createElement("label");
        labelChk.className = "checkbox";
        var inputChk = document.createElement("input");
        inputChk.onchange = function() {clicTx();};
        inputChk.value="chkArchivo"; 
        inputChk.type="checkbox";
        inputChk.name = "checkValue["+objArchivo[x].ID+"]";
        inputChk.id = objArchivo[x].ID;
        inputChk.value="chkArchivo";
        inputChk.dataset.idPadre = objArchivo[x].ID_PADRE; 
        inputChk.dataset.nomArchivo = nom_archivo;
        inputChk.dataset.codTipo = objArchivo[x].ID_TIPO_ARCH;
        labelChk.appendChild(inputChk);
        labelChk.appendChild(document.createElement("i"));
        divChk.appendChild(labelChk);
        colChk.appendChild(divChk);
        fila.appendChild(colChk);
        for (y in arrayObj){
            // console.log(arrayObj[y]);
            var col = document.createElement("td");
            // col.className = "inbox-data-from";
            col.style='column-width: auto';
            var divCol = document.createElement("div");
            var smallCol = document.createElement("small");
            if      (y == 2) smallCol.innerHTML = "<a href='javascript:void(0);' onclick=buscarArchivoID(this) title='Ver archivo' data-id-archivo="+objArchivo[x].ID+" id=archivo_"+objArchivo[x].ID+">"+arrayObj[y]+"</a>"; 
            else if (y == 4) smallCol.innerHTML = "<a href='javascript:void(0);' onclick=ventanaModificar(this) title='Modificar archivo' data-id-archivo="+objArchivo[x].ID+" data-id-padre="+objArchivo[x].ID_PADRE+" data-cod-tipo="+objArchivo[x].ID_TIPO_ARCH+" id=nom_archivo"+objArchivo[x].ID+"><img src='../../iconos/lapiz.png' name='Image7' width='20' height='20' border=0 alt='Modificar'>  "+arrayObj[y]+" </a>"; 
            else if (y == 7) smallCol.innerHTML = arrayObj[y] + " %";
            else smallCol.innerHTML = arrayObj[y];
            divCol.appendChild(smallCol);
            col.appendChild(divCol);
            fila.appendChild(col);
        }
        // console.log(fila);
        
        tblArchBody.appendChild(fila);
    }
    pageSetUp();

    loadDataTableScripts();
}