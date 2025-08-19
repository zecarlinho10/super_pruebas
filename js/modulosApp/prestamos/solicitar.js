function mostrarMensaje(tipo,estado){
	var btnSolic=document.querySelector('#solicitar');
	
	if(typeof(estado)=='string' && estado.length<14){
		estado = parseInt(estado);
	}
	
	switch(estado){
		case -1:
			tipo_D = 'EXPEDIENTE';
			estado_D = 'SOLICITADO';
			break;
		case -2:
			tipo_D = 'EXPEDIENTE';
			estado_D = 'PRESTADO';
			break;
		case -10:
			tipo_D = 'RADICADO';
			estado_D = 'SOLICITADO';
			break;
		case -20:
			tipo_D = 'RADICADO';
			estado_D = 'PRESTADO';
			break;	
			default:
			tipo_D = 'DOCUMENTO';
			estado_D = 'OCUPADO';
			break;
				
	}
	
	
	if(tipo=='mensaje'){
		console.log('1');
		if(typeof(estado)=='string'){
			console.log('2');
			btnSolic.innerHTML='<b>EL EXPEDIENTE ESTA INCOMPLETO, NO SE PUEDEN PRESTAR LOS RADICADOS: </b>'+estado+'<br><input type="submit" class="btn btn-primary" value="Solicitar" name="solicitar" align=left>&nbsp;&nbsp;';
		}else{
			btnSolic.innerHTML='<b>EL '+tipo_D+' YA FUE '+estado_D+'</b>';
		}
	}else{
		btnSolic.innerHTML='<input type="submit" class="btn btn-primary" value="Solicitar" name="solicitar" align=left>&nbsp;&nbsp;';
	}
}
var tipoSolicitud = document.querySelector("select[name=s_PRES_REQUERIMIENTO]");
var btnSolicitar = document.querySelector("input[name=solicitar]");
//validar documento prestado

//control de eventos
tipoSolicitud.onchange = function() {
	if(this.value!=0){
		let radicado = document.querySelector("#radicado").value;
		let data = {rad:radicado};
		
		if(this.value=='4'){
			expediente = document.querySelector("#expediente").value;
			data = {exp:expediente};			
		}

		var jqxhr = $.post( "../peticionesAjax/prestamo/validarExpediente.php", data, function(request) {
			  
			})
			  .done(function(request) {
				  if(request==1){
					  mostrarMensaje('btn',0);  
				  }else{
					  mostrarMensaje('mensaje',request);
				  }
				  
			  })
			  .fail(function() {
			    alert( "error" );
			  })
			  .always(function(request) {
			    
			  });
	}else{
		mostrarMensaje('btn'); 
	}
	
}
//validar submit
btnSolicitar.onclick = function() {
	var retornar = false;
	let radicado = document.querySelector("#radicado").value;
	
	let data = {rad:radicado};
	var jqxhr = $.post( "../peticionesAjax/prestamo/validarExpediente.php", data, function(request) {
		  
		})
		  .done(function(request) {
			  if(request>0){
				  return true;
			  }else{
				  alert('El radicado ya esta solicitado o prestado');
				  return false;
			  }
			  
		  })
		  .fail(function() {
		    alert( "error" );
		  })
		  .always(function(request) {
		    
		  });
	//return retornar;
}
