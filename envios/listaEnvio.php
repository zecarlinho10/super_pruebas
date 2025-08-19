<?
if($mostrarTable)
{
?>
<table class="table table-bordered">
<?
}
?>
<?
if (!$k)  {
?> 
	<tr >
	<td height="21" align="center" > <?=$verrad_sal?></td>
	<td height="21" align="center" > <?=$verrad_padre?></td>
<?
} else {
?>
	<tr >
	<td ><?=$verrad_sal?></td>
	<td ><?=$verrad_padre?></td>
<?
}
?>
	</tr><tr>
	<td colspan=5  >
	<?
	if($cantidadDestinos>=1){
		$nombreDestinos = "destino$cantidadDestinos";
		$nombreDireccion = "direccion$cantidadDestinos";
		$nombreMunicipio = "municipio$cantidadDestinos";
		$nombreDepartamento = "departamento$cantidadDestinos";
		$nombrePais = "pais$cantidadDestinos";
		$nombreAsunto = "asunto$cantidadDestinos";
		$nombreObservaciones = "observaciones$cantidadDestinos";
		$nombrenGuia = "nGuia$cantidadDestinos";
	}else{
		$nombreDestinos = "destino";
		$nombreDireccion = "direccion";
		$nombreMunicipio = "municipio";
		$nombreDepartamento = "departamento";
		$nombrePais = "pais";
		$nombreAsunto = "asunto";
		$nombreObservaciones = "observaciones";
		$nombrenGuia = "nGuia";
	}
	
	?>
	
	Destinatario<label class=input><input type=text name=<?echo $nombreDestinos?> id=nombre_us value='<?=$nombre_us?>' size=20 maxlength="110" ></label>
	Direccion<label class=input><input type=text name=<?echo $nombreDireccion?> id=direccion_us value='<?=$direccion_us?>' class=e_cajas size=15 ></label> 
	Municipio<label class=input><input type=text name=<?echo $nombreMunicipio?> value='<?=strtoupper($destino)?>' size=20 ></label>
	Deptartamento<label class=input><input type=text name=<?echo $nombreDepartamento?> id='departamento_us' value='<?=strtoupper($departamento_us)?>' size=10 ></label>
	Pais<label class=input><input type=text name=<?echo $nombrePais?> id='pais_us' value='<?=$pais_us?>' size=10  ></label>
	<input type=hidden name=<?echo "dir_codigo".$verrad_sal."_".$sgd_dir_tipo?> id=dir_codigo value='<?=$dir_codigo?>' size=5 >
	</td>
</tr>

<?
if (!$k)  {
?>
	<tr  >
	<td height="21" colspan="5" >Asunto
	<label class=input><input type=text disabled name=<?echo $nombreAsunto?> value='<?=$raAsun?>'  size=120  >
	</td>
</tr>
<tr  >
	<td height="21" colspan="5">Número de guía
	<label class=input><input type=text name=<?echo $nombrenGuia?> value='<?=$nGuia?>' size=50 >
</TD></TR>
<tr  >
	<td height="21" colspan="5">Observaciones
	<label class=input><input type=text name=<?echo $nombreObservaciones?> value='<?=$observaciones?>' size=50 >
</TD></TR>
<?
}
?>
<?
if($mostrarTable)
{
?>
</table>
<?
}
?>
