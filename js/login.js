$(document).ready(function(){
// +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++	

$("#contenbotton").html("Ingresar");
$('#user, #psw').keypress(function (e) {
  if (e.which == 13) {
     $("#btn-in").click(); 
    return false;    //<---- Add this line
  }
});

$('#btn-in').on('click',function(){
	heightbutton = $("#contenbotton").height();

	var cd = $('#user').val();
	var pd = $('#psw').val();
	if(cd !='' && pd!='')
	{	
				$("#contenbotton").html("<i class='fa fa-refresh fa-spin'></i>");
				$("#contenbotton").height(heightbutton);
				$("#btn-in").attr('disabled','disabled');
				$("#user").attr('disabled','disabled');
		   		$("#psw").attr('disabled','disabled');

		$.post('pst.php',{'crd':cd,'pwd':pd})
		.done(function(data){


			//console.log(data);
			dt = data;
			//alert(data);
			data = $.parseJSON(data);
			if(data['rp']=='0')
			{
				$("#contenbotton").html("Ingresar");
	   			$("#btn-in").removeAttr('disabled');
	   			$("#user").removeAttr('disabled');
	   			$("#psw").removeAttr('disabled');
	   			$("#user").focus();

				console.log(data['rp']+' ingreso NO');	
				alert('identificación no válida!!');
			}else
			{
				$("#contenbotton").html("<i class='fa fa-check'></i>");
				console.log(data['cd']+' ingreso SI!');
				// $('#start').slideUp(20);
				// $('#carg').slideDown(200);
				location.reload();
			}
			// showError(dt);
		}).fail(function(data){

				$("#contenbotton").html("Ingresar");
	   			$("#btn-in").removeAttr('disabled');
	   			$("#user").removeAttr('disabled');
	   			$("#psw").removeAttr('disabled');
	   			$("#user").focus();
	   			
			alert('No se puede Conectar con el servidor, verifique la conexión a internet!');
			});
	}else
	{
		alert('Ingrese una identificación por favor');
	}
});
// ===================================================
$('#cerrar').on('click',function(){
	location.href='out.php';
});
// ======================================================================
$('.enlace').click(function(){
	location.href=$(this).attr('link');
});
// ======================================================================
// +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++	
});