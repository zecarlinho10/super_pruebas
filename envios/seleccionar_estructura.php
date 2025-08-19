<?
$paramsTRD=$phpsession."&krd=$krd&codiEst=$codiEst&dependencia=$dependencia&usua_nomb=$usua_nomb&"
				."depe_nomb=$depe_nomb&usua_doc=$usua_doc&codusuario=$codusuario";
?>
<form name = formaTRD action="uploadPlanos.php?<?=$paramsTRD?>" method="post">
		<div class="jarviswidget jarviswidget-color-blue dark" id="wid-id-0" data-widget-editbutton="false">
					<header>
						<span class="widget-icon"> <i class="fa fa-cloud-upload" style="font-size:24px" ></i> </span>
						<h4>&nbsp;&nbsp;CARGUE RESULTADO ENVIOS </h4>
					</header>
				</div>
					<div class="panel-heading panel-primary bg-primary">SELECCI&Oacute;N ESTRUCTURA</div>
					<div style="padding-top:30px" class="panel-body">
					  <label for="inputEstructura" class="col-sm-2 control-label">EMPRESA</label>
				    <div class="col-sm-10">
							<?
							//echo "<hr>$tipoRad";
							$coddepe=$_SESSION['dependencia'];
							if($codEmp!=0)
							{	$queryTRD = "select distinct sgd_tidm_codi AS CODIESTR from sgd_cob_campobliga
											where sgd_tidm_codi = '$codEmp'";
								$rsTRD=$db->conn->query($queryTRD);
								if($rsTRD)
							   	{	$codiEst = $rsTRD->fields['CODIESTR'];	}
							}

							//$coddepe=$dependencia;
							$num_car = 4;
							$queryEst = "select distinct sgd_cob_desc AS EMPRESA, sgd_tidm_codi from sgd_cob_campobliga
											where sgd_tidm_codi > 2
										 order by sgd_cob_desc";
							$rsD=$db->conn->query($queryEst);
							$comentarioDev = "Despliega las Posibles Estructuras";
							include "$ruta_raiz/include/tx/ComentarioTx.php";
							print $rsD->GetMenu2("codEmp", $codEmp, "0:-- Seleccione --", false,"","onChange='submit()' class='form-control input-sm' style='width:450px'" );
							?>
		    </div>
		  </div>
</form>
