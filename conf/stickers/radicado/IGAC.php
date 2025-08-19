<?$ruta_raiz="../.."?>
<html>
<head>
<title>Sticker web</title>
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

</style>
</head>

<body marginheight="0" marginwidth="0">
<table align="left" height="60" border="0">
<tr>
<td valign="center"><img width="80" src="<?=$dirLogo?>"></td>
<td></td>
<td align="rigth" >
<?=$noRadBarras?>
<br>
<FONT FACE="Arial" size="2">Radicado:  <?=$noRad?> <?=substr($radi_fech_radi,0,16)?><br></font>
<FONT FACE="Arial" size="1">Origen : <?=substr($remitente,0,35)?><br>
<FONT FACE="Arial" size="1">Destino: <?=$depe_destino?> - <?=substr($depeNomb,0,40)?><br>
<FONT FACE="Arial" size="1">Asunto: <?=substr($asunto,0,40)?><br>
<FONT FACE="Arial" size="1">Anexos: <?=$anexos?> No.Folios: <?=$folios?> <br>
</td>
</tr>
<tr>
  <td></td>
  <td></td>
  <td valign="center">
    <FONT FACE="Arial" size="1">Consulte el estado de su tr&aacute;mite en nuestra página www.igac.gov.co</font><br>
    <FONT FACE="Arial" size="1">C&oacute;digo de verificaci&oacute;n  <?=$sgd_rad_codigoverificacion?></font>
    </td>
</tr>
</table>
</body>
</html>
