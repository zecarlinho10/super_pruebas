function getDataAsignation(selectedValue){
	if(selectedValue != 0){
	  $.ajax({
		  method: "POST",
		  url: './ajax_getAsignationData.php',
		  data:{numProceso: selectedValue},
		  success: function(data){
			var data=data;
			pintarAsignacion(data);
			
	  }});
	}else{
		cleanAsignation();
	}
}
function pintarAsignacion(data){
	if(data.dependencias.length == 0 && data.usuarios.length == 0 && data.roles.length ==0){
		//console.log("no llego nada ó solo reglas con td(no sirve de nada para asignar) >");
		//console.log("Selecciona dependencia ->"+data.depeCodiAsigna);
		cleanAsignation();
                if(data.tds.length >0){
		    console.log('TDS only');
                    console.log(data.tds);
                    options='';
		    pintadas=[];
                    data.tds.forEach(function(td){
			if(!pintadas.includes(td.codigo)){
				if(pintadas.length == 0){
					s=" selected";
				}else{
					s="";
				}
				options+="<option value='"+td.codigo+"'"+s+">"+td.codigo+" - "+td.nombre+"</option>";
				pintadas.push(td.codigo);
			}
		});
		$('select[name=tdoc]').html(options);
		if(pintadas.length > 1){
			$('select[name=tdoc]').change(function(){
				changeDepBySelected(data);
				changeUsersByDependenceSelected(data);
			});
		}
	}

		return 0;
	}else{
		cleanAsignation();
		//$('#asignacion').prepend("<section id='sectmp' class='col col-6'></section><h2>Asignación</h2>");
	}
	//si vienen reglas por rol
	if(data.roles.length >0){
		selrol=$("<select id=\"rol\" name=\"rol\" class=\"\" />");
		options="";
		pintadas=[];
		selected=false;
		data.roles.forEach(function(rol){
			if(!pintadas.includes(rol.id) && !selected){
				s=" selected";
				selected=true;
			}else{
				s="";
			}				
			if(!pintadas.includes(rol.id)){
				options+="<option value='"+rol.id+"'"+s+">"+rol.id+" - "+rol.nombre+"</option>";
			}
			pintadas.push(rol.id);

		});
		selrol.html(options);
		console.log(selrol);
		secrol=$('<section class=\"col col-9 rol\">').prepend('<section class=\"label\">Rol**</section>');
		secrol.append($('<section class=\"select rol\">').append(selrol));
		$('#asignacion').prepend(secrol);
		$('#asignacion').prepend("<section id='sectmp' class='col col-6'><h2>Asignación</h2></section>");
		if(pintadas.length > 1){
			$('select[name=rol]').change(function(){
				changeDepBySelected(data);
				changeUsersByDependenceSelected(data);
			});
		}
		changeDepBySelected(data);
		changeUsersByDependenceSelected(data);
	}
	// si vienen tipos documentales
	else if(data.tds.length >0){

		$('#asignacion').prepend("<section id='sectmp' class='col col-9'><h2>Asignación</h2></section>");
		options="<option value='0'>--No tener en cuenta--</option>";
		pintadas=[]
		data.tds.forEach(function(td){
			if(!pintadas.includes(td.codigo)){
				if(pintadas.length == 0){
					s=" selected";
				}else{
					s="";
				}
				options+="<option value='"+td.codigo+"'"+s+">"+td.codigo+" - "+td.nombre+"</option>";
				pintadas.push(td.codigo);
			}
		});
		$('select[name=tdoc]').html(options);
		if(pintadas.length > 1){
			$('select[name=tdoc]').change(function(){
				changeDepBySelected(data);
				changeUsersByDependenceSelected(data);
			});
		}
		changeDepBySelected(data);
		changeUsersByDependenceSelected(data);
	}
	else if(data.dependencias.length > 0  && data.roles.length ==0 && data.tds.length ==0){
		//Cuando  viene dependencias y no tipos documentales ni roles
		$('#asignacion').prepend("<section id='sectmp' class='col col-9'><h2>Asignación</h2></section>");
		changeDepBySelected(data);
		changeUsersByDependenceSelected(data);
	}
}
function changeDepBySelected(data){
	tdsel=0;
	depsPosibles=[];
	if($('select[name=rol]').val() > 0 && data.roles.length > 0){
		rolsel=	$('select[name=tdoc]').val();
		data.roles.forEach(function(rol){
			if(rol.id==rolsel){
				depsPosibles.push(rol.dependencia);
			}
		});
		
	}
	else if($('select[name=tdoc]').val() > 0 && data.tds.length > 0){
		tdsel=	$('select[name=tdoc]').val();
		data.tds.forEach(function(td){
			if(td.codigo==tdsel){
				depsPosibles.push(td.depe_id);
			}
		});
	}
		options="<option value=0>-- Seleccione una Dependencia --</option>";
		options="";
		data.dependencias.forEach(function(depe){
			if(depsPosibles.includes(depe.id) || tdsel == 0){
				options+="<option  value='"+depe.codigo+"' >"+depe.codigo+" - "+depe.nombre+"</option>";
			}
		});
		$('.select[name=coddepe]').html(options);
		$('.select[name=coddepe]').selectedIndex=0;
}
function changeUsersByDependenceSelected(data){
users=data.usuarios;
	$('#usersSelect').remove();
	if(users.length > 0){
		activo=false;
		ds=$('.select[name=coddepe]').val();
		selectUsers="<section id='usersSelect' class='col col-6'><label class='label'>Usuario</label> <label class='select'><select class='select' name='usuarioSel'>";
			users.forEach(function(us){
				if(us.dependencia==ds){
					selectUsers+="<option value='"+us.id+"'>"+us.nombre+"</option>";
					activo=true;
				}
			});
		if(activo){
			$('#asignacion').append(selectUsers);
			$('.select[name=coddepe]').change(function(){
				changeUsersByDependenceSelected(data);
			});
		}
	}
		
}	
function cleanAsignation(){
$('.select[name=coddepe] option').remove();
$('.select[name=coddepe]').append(opcionesIniDepe);
$('select[name=tdoc] option').remove();
$('select[name=tdoc]').append(opcionesIniTdoc);
		$('#asignacion h2').remove();
		$('#sectmp').remove();
		$('.rol').remove();
		$('#usersSelect').remove();
}
