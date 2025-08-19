<?php
  $ruta_raiz="../..";
  $rutaBarcode128 = $ruta_raiz."/include/barcode/EAN128/";
  include_once($rutaBarcode128."EAN128-4php.php");
  $entidad = $_SESSION["entidad"];
  // echo "$empresa";
?>
<html>
<head>
<title>..:: ArgoPhp . . . Sticker . . ::.. </title>
<link rel="stylesheet" href="estilo_imprimir.css" TYPE="text/css" MEDIA="print">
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
    font-size:   12px;
    line-height: 12px;
    clear:       both;
}
span2{
    font-size:   12px;
    line-height: 10px;
    clear:       both;

    width: 170px;
    display:block;

}

h3,p{
    margin: 0px;
}
td{
    width:auto;
}
small {
    font-size: 8px;
    font-family: verdana;
}
.texto {
    padding-left:15px;
}

</style>
</head>
<?php
  $barcode=$nurad;
  if(strlen($barcode)%2!=0){$barcode="0".$barcode;}

$nuradFormato = substr($nurad, 0,4)."-".substr($nurad, 4,$digitosDependencia)."-".substr($nurad,4+$digitosDependencia,7)."-".substr($nurad, -1);
//$nuradFormato = substr($nurad, 0,4)."-".substr($nurad, 4,4)."-".substr($nurad,8,7)."-".substr($nurad, -1);
?>
<body topmargin="155px" leftmargin="0"  onload="window.print()">
	<table  cellpadding="0" cellspacing="0" WIDTH="450px">
   		<tr>
			<td></td>
		</tr>
		<tr>
	        	<td>
				<img src="<?=$ruta_raiz?>/img/<?=$entidad?>.sticker.jpg" width="200px"/>
			</td>
			<td>
                		<img src="<?=$rutaBarcode128?>EAN128-4php.php?barcode=<?=$barcode?>" width="200px"/>
			</td>
		</tr>
		<tr>
			<td style="font-size:12px" class='texto'>
				Al contestar cite esté número:
			</td>
			<td style="font-size:20px" class='texto'>
                		<strong><?=$nuradFormato?></strong>
			</td>
		</tr>
		<tr>
			<td style="font-size:12px" class='texto'>
				Fecha: <?=substr($radi_fech_radi,0,17)?>
			</td>
			<td style="font-size:12px" class='texto'>
				Usr. Rad: <?=$usua_login?> 
			</td>
		</tr>
		<tr>
			<td style="font-size:12px" class='texto'>
				Anexos: <?=$anexDesc?>
			</td>
			<td style="font-size:12px" class='texto'>
				No. Folios: <?=$folios?>
			</td>
		</tr>
		<tr>
			<td colspan="2" style="font-size:12px" class='texto'>
				Remitente: <?=$remitente?>
			</td>
		</tr>
    </table>
</body>
</html>
