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

//$nuradFormato = substr($nurad, 0,4)."-".substr($nurad, 4,$digitosDependencia)."-".substr($nurad,4+$digitosDependencia,7)."-".substr($nurad, -1);
//$nuradFormato = substr($nurad, 0,4)."-".substr($nurad, 4,4)."-".substr($nurad,8,7)."-".substr($nurad, -1);
?>
<body topmargin="155px" leftmargin="0"  onload="window.print()">
	<table  cellpadding="0" cellspacing="0" WIDTH="500px">
		<tr>
	        	<td align='center'>
				<img src="<?=$ruta_raiz?>/img/<?=$entidad?>_BN.sticker.png" width="90px" height="63px"/>
			</td>
			<td align='center'>
                		<img src="<?=$rutaBarcode128?>EAN128-4php.php?barcode=<?=$barcode?>" width="250px" height="33px"/>
				<br><?=$nurad?>
			</td>
		</tr>
		<tr>
			<td style="font-size:14px" class='texto' colspan="2">
                                Asunto: <?=$asunto?>
                        </td>
		</tr>
		<tr>
			<td style="font-size:14px" class='texto' width="400px">
				Fecha Rad: <?=substr($radi_fech_radi,0,17)?>
			</td>
			<td style="font-size:14px" class='texto'>
				Radicador: <?=$usua_login?> 
			</td>
		</tr>
		<tr>
			<td colspan="2" style="font-size:14px" class='texto'>
				Destino: <?=$depe_destino."-".$depeNomb?>
			</td>
		</tr>
		<tr>
                        <td colspan="2" style="font-size:14px" class='texto'>
                                Remitente: <?=$remitente?>
                        </td>
                </tr>
		<tr>
			<td colspan="2" style="font-size:14px" class='texto'>
                        	www.supertransporte.gov.co diagonal 25G No.95A - 85 edificio Buró25
                        </td>	
		</tr>
    </table>
</body>
</html>
