function mostrarValidacion(mensaje, contenido, nodoDestino){
    let cuerpo='<div id=\'mensaje\'>\n\
                <center><h2><font color=\'#FF0000\'>"+mensaje+"</h2></font></center>\n\
                        <p>"+contenido+"</p>\n\
                </div>';
    
    let destino = $(nodoDestino);
    destino.html(mensaje);
}