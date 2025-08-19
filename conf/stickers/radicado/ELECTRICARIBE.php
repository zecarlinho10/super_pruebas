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

</style>
</head>
<?php
  $barcode=$nurad;
  if(strlen($barcode)%2!=0){$barcode="0".$barcode;}

$nuradFormato = substr($nurad, 0,4)."-".substr($nurad, 4,$digitosDependencia)."-".substr($nurad,4+$digitosDependencia,6)."-".substr($nurad, -1);
?>
<body topmargin="155px" leftmargin="0"  onload="window.print()">
 <table  cellpadding="2" cellspacing="1" WIDTH="450px">
   <tr><td></td></tr>
	<tr>
	        <td  width="100%" align="center">
                <?php if($empresa=="ELECTRICARIBE"){  ?>
                  <img src="<?=$ruta_raiz?>/img/<?=$entidad?>.sticker.png" width="100px" height="18px" />
                  <?php }else{  ?>
                    <p><span2 ><?=$empresa?></span2></p>
                  <?php  } ?>
                <img src="<?=$rutaBarcode128?>EAN128-4php.php?barcode=<?=$barcode?>" />
                <p><span><b><?=$nuradFormato?></b></span></p>
                <p><small>Fecha: <?=substr($radi_fech_radi,0,17)?> &nbsp Dest: <?=$depe_destino?> </small></p>
                <p><small>Recibido, No implica aceptación. </small></p>

            </td>
            <td  width="100%" align="CENTER">
              <?php if($empresa=="ELECTRICARIBE"){  ?>
                <img src="<?=$ruta_raiz?>/img/<?=$entidad?>.sticker.png" width="100px" height="18px" />
                <?php }else{  ?>
                  <p><span2 ><?=$empresa?></span2></p>
                <?php  } ?>
                  <img src="<?=$rutaBarcode128?>EAN128-4php.php?barcode=<?=$barcode?>" />
                  <p><span><b><?=$nuradFormato?></b></span></p>
                  <p><small>Fecha: <?=substr($radi_fech_radi,0,17)?> &nbsp Dest: <?=$depe_destino?> </small></p>
                  <p><small>Recibido, No implica aceptación. </b></small></p>

              </td>
        </tr>
    </table>
</body>
</html>
