<?php
$ruta_raiz="..";
include_once("$ruta_raiz/include/db/ConnectionHandler.php");
$dirLogo=$ruta_raiz.'/img/'.$entidad.'.jpg';
$dirLogo=file_exists($dirLogo)?$dirLogo:$ruta_raiz.'/img/default.jpg';
include ("$ruta_raiz/Administracion/crear_editarExt.php");
include ("$ruta_raiz/Administracion/tiposAnexo.php");
?>


<html>
<head>
<title>Archivos Electronicos</title>
<link rel="stylesheet" href="../estilos/bootstrap.min.css">
<script src="../js/jquery.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
<style type="text/css">

body {
    margin-bottom:0;
    margin-left:0;
    margin-right:0;
    margin-top:0;
    padding-bottom:0;
    padding-left:0;
    padding-right:0;
    padding-top:0
    font-family: Arial, Helvetica, sans-serif;
}

span{
    font-size:   15px;
    line-height: 15px;
    clear:       both;
}
h3,p{
    margin: 0px;
}
td{
    width:auto;
}
div {
  display: block;
}

div#general{
	margin: auto;
	margin-top: 25px;
	margin-bottom: 25px;
	width: 1200px;
	background-color:#ffffff;
	text-align: center;
}

table.paleBlueRows {
 
  font:13px/1.231 arial,helvetica,clean,sans-serif;  
  border: 1px solid #FFFFFF;
  width: 350px;
  height: 100px;
  text-align: center;
  border-collapse: collapse;
}
table.paleBlueRows td, table.paleBlueRows th {
  border: 1px solid #FFFFFF;
  padding: 3px 2px;
}
table.paleBlueRows tbody td {
  font-size: 13px/1.231;
}
table.paleBlueRows tr:nth-child(even) {
  background: #D0E4F5;
}
table.paleBlueRows thead {
  background: #0B6FA4;
  border-bottom: 5px solid #FFFFFF;
}
table.paleBlueRows thead th {
  font:18px/1.231 arial,helvetica,clean,sans-serif;
  color: #FFFFFF;
  text-align: center;
  border-left: 2px solid #FFFFFF;
}
table.paleBlueRows thead th:first-child {
  border-left: none;
}

table.paleBlueRows tfoot {
  font-size: 14px;
  font-weight: bold;
  color: #333333;
  background: #D0E4F5;
  border-top: 3px solid #444444;
}
table.paleBlueRows tfoot td {
  font-size: 14px;
}

div.multiple_select_checkbox {
    text-align:left;
    width: 180px;
    height: 110px;
    overflow-x: hidden;
    overflow-y: auto;
    border: 1px solid #CCCCCC;
    margin: 0 auto;
}


</style>

</head>
<script>

function modificar(index){
	 $.ajax({
	     
	     url: "borrarExt.php?funcion=modificar&id="+index,
		method:"GET",
		async:false,	
	     	//data: {funcion:"borrar",id:index},
	     	datType: "json",
	     	success:function(respuesta){
			//alert(respuesta);
			editar(respuesta);	
		}
});
	

}

function editar(respuesta){
	
	var jsonObj = JSON.parse(respuesta);	
	document.getElementById("opcion").value = "editar";
	//document.getElementById("codigo").setAttribute('disabled', 'disabled');
	document.getElementById("codigo").value = jsonObj.cod;
	document.getElementById("tipo").value = jsonObj.ext;
	document.getElementById("descripcion").value = jsonObj.des;
}



function borrar(index){
	//alert("BORRANDO"+index);
	     
	     $.ajax({
	     
	     url: "borrarExt.php?funcion=borrar&id="+index,
		method:"GET",
		async:false,	
	     	//data: {funcion:"borrar",id:index},
	     	datType: "json",
	     	success:function(respuesta){
	     		alert("Borrado");
		}
							                                 });

}

function insertar(){
	//alert("Insertado"+index);
	     
	     $.ajax({
	     
	     url: "crear_editarExt.php",
		method:"POST",
		async:false,	
	     	datType: "json",
	     	success:function(respuesta){
	     		alert("Insertado");
		}
							                                 });

}

</script>


<?php
$db = new ConnectionHandler("$ruta_raiz");
$db->conn->debug=true;
//var_dump($tiposAnexo);
	
$indice=0;
foreach($tiposAnexo as $reg){
	$n=0;
	$trtd='<tr>';
	foreach($reg as $campo){
		$n++;
		if($n==1){
			$ncod=$campo;	
		}
		//$trtd.='<td>'.$campo.'</td>';		
		
		if($campo == "t"){

			$trtd.='<td><img src="../iconos/revOk.jpg" width="20">  			</td>';
			//$trtd.='<td>Permitido</td>';
		}elseif($campo == "f"){
		
			$trtd.='<td><img src="../iconos/revMal.jpg" width="20">  			</td>';
			//$trtd.='<td>No Permitido</td>';
		}else{
			$trtd.='<td>'.$campo.'</td>';
		}


	}

	$trtd.='<td><img src="../img/icono_modificar.png" width="20" onclick="modificar('.$ncod.')" style="cursor:pointer;" ></td>';

	$trtd.='<td><img src="../img/icono_borrar.png" width="20" onclick="borrar('.$ncod.')" style="cursor:pointer;" ></td>';

	$trtd.='</tr>';
	$htmlReg[]=$trtd;
	$indice+=1;
	$ncod=0;
	//echo $htmlReg[$indice].'<br>*<br>';
}
//	$htmlReg[]=$trtd;
//var_dump($htmlReg);

?>

<body marginheight="0" marginwidth="0">

<div id="general" class="panel panel-default">

<div style="float:center; font:24px/1.231 arial,helvetica,clean,sans-serif; " class="panel-heading">Tipos De Archivo Electrónico</div>


</br>
</br>

<table class="paleBlueRows" align="center"  >
<thead>
<tr>
<th>Código</th>
<th>Tipo De Extensión</th>
<th>Descripción</th>
<th>PQRWEB</th>
<th>RadiMail</th>
<th>Ventanilla</th>
<th>Entidad</th>


</tr>
</thead>

<tbody>

<?
foreach($htmlReg as $tr){
	echo $tr;
}
?>

<form method="POST">

<tr>

<input type="hidden" id="opcion" name="opcion" value="new"><br><br>

<td>

<input type="text" id="codigo" name="codigo"><br><br>

</td>

<td>

<input type="text" id="tipo" name="tipo"i><br><br>

</td>

<td>

<input type="text" id="descripcion" name="des"><br><br>

</td>

<td>

<select name="pqr" id="pqr">
  <option value="yes">Permitido</option>
  <option value="no">No Permitdo</option>
</select>

</td>

<td>

<select name="radimail" id="radimail">
  <option value="yes">Permitido</option>
  <option value="no">No Permitdo</option>
</select>

</td>

<td>

<select name="ventanilla" id="ventanilla">
  <option value="yes">Permitido</option>
  <option value="no">No Permitdo</option>
</select>

</td>

<td>

<select name="entidad" id="entidad">
  <option value="yes">Permitido</option>
  <option value="no">No Permitdo</option>
</select>

</td>




</tr>

</tbody>

</table>

</br>

<div >


<button type="submit" name="submit" class="btn btn-primary" style="margin:auto;" >Guardar</button>

</form>

</div>

</div>

</body>
</html>

