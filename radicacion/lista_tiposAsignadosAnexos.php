<?php
session_start();
if (!$ruta_raiz) $ruta_raiz= "..";
$sqlFechaDocto =  $db->conn->SQLDate("Y-m-D H:i:s A","mf.sgd_rdf_fech");
$sqlSubstDescS =  $db->conn->substr."(s.sgd_srd_descrip, 0, 30)";
$sqlSubstDescSu = $db->conn->substr."(su.sgd_sbrd_descrip, 0, 30)";
$sqlSubstDescT =  $db->conn->substr."(t.sgd_tpr_descrip, 0, 260)";
$sqlSubstDescD =  $db->conn->substr."(d.depe_nomb, 0, 30)";

include "$ruta_raiz/include/query/trd/querylista_tiposAsignados.php"; 
$isqlC = "	select	a.anex_codigo codigo,
			a.sgd_tpr_codigo codigo_trd,
			tpr.sgd_tpr_descrip tipo_documento,
			d.depe_nomb dependencia
		from	anexos a
		inner join sgd_tpr_tpdcumento tpr
			on (tpr.sgd_tpr_codigo = a.sgd_tpr_codigo)
		inner join dependencia d
			on (d.depe_codi = a.anex_depe_creador)
		where 	a.anex_codigo= '$nurad'";
     error_reporting(7);
?>
	<TABLE class="table table-bordered"><tr><td>
   <small>CLASIFICACION DEL ANEXO No. <?=$nurad ?></small></td></tr></table>
	<br>
	<table class="table table-bordered" width="100%" cellpadding="0" cellspacing="5">
  	<tr  align="center">
    	<th width="10%"><small>CODIGO</small></th>
 		<th width="20%"><small>TIPO DE 
				DOCUMENTO</small></td>
    	<th width="20%"><small>DEPENDENCIA</small></th>
   	   	<th width="20%"><small>ACCION</small></th>
  		</tr>
  	<?php
	 	$rsC=$db->query($isqlC);
   		while(!$rsC->EOF)
			{
      			$coddocu  =$rsC->fields["CODIGO"];
				$dtipodo  =$rsC->fields["TIPO_DOCUMENTO"];
                                $ddepend  =$rsC->fields["DEPENDENCIA"];
				$codiTRDEli  =$rsC->fields["CODIGO_TRD"];
				$codiTRDModi =$codiTRDEli;
				
		?> 
				<td class="listado5"> <small><?=$coddocu?></small> </td>
				<td class="listado5"> <small><?=$dtipodo?></small> </td>
				<td class="listado5"> <small><?=$ddepend?></small> </td>
	 			<td  <? if (!$rsC->fields["CODIGO"]) echo " class='celdaGris ' "; else echo " class='e_tablas ' "; ?>  > <font size=2>
		<?php 
	      		echo "<a href=javascript:borrarArchivo('$codiTRDEli','si')><span class='botones_largo'>Borrar</a> ";
			/*if($coddocu && $rsC->fields["USUARIO"]==$codusua && $rsC->fields["DEPE"] == $coddepe)
				{
					echo "<a href=javascript:borrarArchivo('$codiTRDEli','si')><span class='botones_largo'>Borrar</a> ";
		  		} */
		  ?> 
		 
	</td>
	</tr>
	<?
				$rsC->MoveNext();
  		}
		//<font face="Arial, Helvetica, sans-serif" class="etextomenu">
		 ?>
   </table>
