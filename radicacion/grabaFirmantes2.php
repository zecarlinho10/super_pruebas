<?php
/*************************************************************************************/
/* Sistema de Gestion Documental		    */
/*	    */
/* Nombre pagina: grabaFirmantes2.php                                                 */
/*   */
/*  Nombre Desarrollador   Correo     Fecha   Modificacion                           */
/*	Lucia Ojeda	Acosta					  5 Junio 2019								 */
/*************************************************************************************/

session_start();
$ruta_raiz = "..";
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

require_once("$ruta_raiz/include/db/ConnectionHandler.php");
include_once("$ruta_raiz/include/tx/roles.php");

$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

  $db->conn->debug  = true;

$roles = new Roles($db);
$nombusuario = $_SESSION['usua_nomb'];
$usua_nomb = $_SESSION['usua_nomb'];
$usua_doc = $_SESSION['usua_doc'];
$depe_nomb = $_SESSION['depe_nomb'];
$dependencia   = $_SESSION["dependencia"];

	$isql = "SELECT SGD_TRAD_DESCR FROM SGD_TRAD_TIPORAD WHERE sgd_trad_codigo = $tpradic";
      $rsT=$db->query($isql);
      $tipoRad= $rsT->fields["SGD_TRAD_DESCR"];
	  $mensajeTitulo = "Tipo de radicacion: " . $tipoRad;
	  
	


?>
<html>
<head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>

<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css"> -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">


	<style type="text/css">
	</style>
  <title>Buscar Firmantes</title>
  <?php include_once "../htmlheader.inc.php"; ?>

  <script>


function solicitarFirma () {
	marcados = 0;
	radicados = "";
	for(i=3;i<document.formFirmantes.elements.length;i++){
		if(document.formFirmantes.elements[i].checked==1)	{
			marcados++;
			if (radicados.length > 0)
				radicados = radicados + ",";
			radicados = radicados +  (document.formFirmantes.elements[i].value) ;
		}
	}
	if(marcados>=1)	{
		document.formFirmantes.radicados.value = radicados;
						//alert("selecciono firmante" + radicados);
		document.formFirmantes.submit();
	}else{
		alert("Debe seleccionar al menos un firmante");
	}
	window.opener.document.formulario.submit();
	//opener.window.close();  //funciona perfecta esta linea
	//window.close();
}
</script>

	<script type="text/javascript" >
    var i;
    function busNombre2(oCntrl) {
			var txtVal=document.formFirmantes.nombre.value;
      i=0;
			$.ajax({
        method: "POST",
        url: "../include/tx/json/getInfoUsuarios.php",
        data: { accion: "likeXusuario", nombUsuario: txtVal }
      })
          .done(function( res ) {
           var obj    = document.getElementById("selectDocUsuario");
           var option = document.createElement("option");
            $("#selectDocUsuario").empty();
            for(var k in res) {
                var text  = res[k]["depe_codi"] +" - " + res[k]["nombre"] + " - " + res[k]["login"];
                option.setAttribute("value", res[k]["usua_doc"]);
                obj.options[obj.options.length] = new Option(text, res[k]["usua_doc"]);
            }
          });
		}


	function busDependencia() {
		var txtVal=document.formFirmantes.dependencia.value;
     	i=0;
		$.ajax({
			method: "POST",
			url: "../include/tx/json/getInfoUsuariosDep.php",
			data: { id: txtVal }
      	})
		.done(function( res ) {
           	var obj    = document.getElementById("selectDocUsuario");
           	var option = document.createElement("option");
			console.log(res);
			res = JSON.parse(res);
            $("#selectDocUsuario").empty();
            for(var k in res) {
				let usua_codi = res[k]["USUA_CODI"];
				let jefe = '';
				if (usua_codi==1) {
					jefe = ' (JEFE)'
				}
                var text  = res[k]["USUA_LOGIN"] +" - " + res[k]["USUA_NOMB"] + jefe ;
                option.setAttribute("value", res[k]["USUA_DOC"]);
                obj.options[obj.options.length] = new Option(text, res[k]["USUA_DOC"]);
            }
		});
	}

	</script>
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons"
      rel="stylesheet">

</head>

<body>
<?php
if(!$bfirm) {
    if($listaDocs) {
      $listaDocs = $listaDocs . ",'" . $selectDocUsuario . "'";
      $listaSel = $listaSel . ",'" . $selectDocUsuario . "'";
    } else {
      $listaDocs = "'" . $selectDocUsuario . "'";
      $listaSel = "'" . $selectDocUsuario . "'";
    }
  $titulo = "Adicionar firmante";
	$ubicImg = $ruta_raiz . "/iconos/mas.jpg";
  ?>	<center>
	<div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">
	<header><h2>BUSQUEDA DE FIRMANTES BORRADOR <?=$codigo?></h2></header>
	</div>
	</center>

	<?php  echo "<h4>$mensajeTitulo</h4>"; ?>
	<form action="grabaFirmantes2.php?&krd=<?=$krd?>&codigo=<?=$codigo?>'>" method="post" name="formFirmantes">
		<input type="hidden" value="<?=$radicados?>" name="radicados" />
		<input type="hidden" name="listaDocs" value="<?=$listaDocs?>"/>

		<TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">

			<input type="hidden" name="listaDocs" value="<?=$listaDocs?>"/>
			<input type="hidden" name="tpradic" value="<?=$tpradic?>"/>
			<input type="hidden" name="codigo" value="<?=$codigo?>"/>
			<input type="hidden" name="listaSel" value="<?=$listaSel?>"/>
			<input type="hidden" name="bfirm" value="<?=$bfirm?>"/>
			<input type="hidden" name="accrad" value="<?=$accrad?>"/>

			<tr>
				<td>
					<div class="container">	
						<div class="row justify-content-start">
							<div class="col-4">
								<b>Buscar por Dependencia: </b><br>
								<select name="dependencia"  class="form-select"  id="dependencia" maxlength="25" onchange="busDependencia()">
									<option selected>Escoja una dependencia:</option>
									<?php

										$isql = "SELECT depe_codi, depe_nomb 
										from dependencia d2 
										where depe_codi not in (999)
										order by depe_codi";
										$rsDep=$db->query($isql);
										while(!$rsDep->EOF) {
											$depe_codi = $rsDep->fields["DEPE_CODI"];
											// echo $depe_codi;
											$depe_nom = $rsDep->fields["DEPE_NOMB"];
											echo "<option value=$depe_codi>$depe_codi - $depe_nom</option>";
											$rsDep->MoveNext();
										}
									
									?>
								
								</select>
							</div>
							<div class="col-2">
							
							</div>
							<div class="col-4">
								<b>Buscar por Nombre: </b><br>
								<input class="form-input" maxlength="25" name="nombre" onKeyUp="busNombre2(document.formFirmantes.USUA_DOC)"  type="text" />
							</div>
						</div>
					</div>
				</td>
			</tr>
			<tr>

				<td>
					<b>Usuario: </b>
					<div class="container">	
						<div class="row justify-content-start">
							<select class="select   offset-3 col-4" name="selectDocUsuario" id="selectDocUsuario"></select>
							<button name="accrad" type="submit" value = "Adicionar" class="btn btn-success col-1" title='<?=$titulo?>'>
								<img src='<?=$ubicImg?>' name='Image2' width='20' height='20' border=0 >
							</button>
						</div>
					</div>
				</td>
			</tr>
					
				
		</table>
		<table >
			<div style="height: 34px; background-color: rgba(158, 158, 158, 0.3);">
				<div class="jarviswidget jarviswidget-color-blue" id="wid-id-1" data-widget-editbutton="false" style="width: 300px; height: 34px; background-color: rgba(62, 69, 81, 0.7) ;">
					<header><h2>Firmantes Seleccionados : </h2></header>
				</div>
			</div>
		</table>
	<?php
	}
	$bfirm = "seguir";
	if($bfirm) {
		if($codigo and $radicados) {
      $isql = "SELECT ORDEN_REVIS FROM SGD_FIRM_FIRMANTES WHERE ANEX_CODIGO = '$codigo' ORDER BY ORDEN_REVIS DESC";
			$rs=$db->query($isql);
			if($rs->fields["ORDEN_REVIS"]) $ordenMax = $rs->fields["ORDEN_REVIS"]; else $ordenMax = 0;
			$isql = "SELECT BORR_ASUN_BORR FROM SGD_BORR_BORRADOR WHERE BORR_NUME_BORR = $codigo";
			$rs=$db->query($isql);
			$asunto = trim($rs->fields["BORR_ASUN_BORR"]);
			$codigo = (string) $codigo;
			$cedulas = explode(",", $radicados);
			$numCed = count($cedulas,0);
			for ($i = 0; $i < $numCed; $i++) {
				$numCedula = $cedulas[$i];
				$cedulaf = explode("-", $numCedula);
				$tipoSolicitud = $cedulaf[1];
				$isql = "SELECT * FROM SGD_FIRM_FIRMANTES WHERE ANEX_CODIGO = '$codigo' AND USUA_DOC = '$cedulaf[0]'";
				$rs=$db->query($isql);
				if(!$rs->EOF) {
					$isql = "UPDATE SGD_FIRM_FIRMANTES SET TIPO_SOLICITUD = $cedulaf[1]
						WHERE ANEX_CODIGO = '$codigo' AND USUA_DOC = '$cedulaf[0]'";
					$db->query($isql);
				}else {
				  $ordenMax++;
					$isql = "INSERT INTO SGD_FIRM_FIRMANTES (ANEX_CODIGO, USUA_DOC,TIPO_SOLICITUD, ORDEN_REVIS) VALUES($codigo,$cedulaf[0],$cedulaf[1], $ordenMax)";
					$db->query($isql);
					//echo $isql;
				}
				/*  inserta o actualiza registro tabla de solicitudes de firma */
				// $db->conn->debug = true;
        echo "<br>tipo solicitud<br><br>";
        var_dump($tipoSolicitud);
				if($tipoSolicitud > 1) {
          $isql = "SELECT * FROM SGD_FIRRAD_FIRMARADS WHERE BORR_NUME_BORR = '$codigo' AND USUA_DOC = '$cedulaf[0]'";
          $rs=$db->query($isql);

          if(!$rs->EOF) {

          $isql = "UPDATE SGD_FIRRAD_FIRMARADS SET /* CAMPO A ACTUALIZAR */
              WHERE BORR_NUME_BORR = '$codigo' AND USUA_DOC = '$cedulaf[0]'";
          }else {
            echo "<br>no hay nada<br><br>";
            $sql = "select max(SGD_FIRRAD_ID) as MAX  from SGD_FIRRAD_FIRMARADS ";
            $rs=$db->query($sql);
            if  ($rs && !$rs->EOF){
                $maxValue = $rs->fields['MAX'];
            }else 	$maxValue = 1;
            $maxValue++;

            $doctoFirma = $cedulaf[0];

            $isql = "SELECT USUA_NOMB, USUA_PERM_FIRMA, depe_codi, usua_email, usua_login
                FROM USUARIO
				WHERE usua_doc like '$doctoFirma'";
				

            $rsu=$db->query($isql);
			$usua_nomb_compl = $rsu->fields["USUA_NOMB"];
			$depe_codi_sol = $rsu->fields["DEPE_CODI"] ;
			$usua_login_firmante= $rsu->fields["USUA_LOGIN"] ;



			$roles_firmante = new Roles($db);
			
			$roles_firma= $roles_firmante->traerPermisos($usua_login_firmante);
			

			$permisos_firmante= $roles_firmante->permisosUsuario;
			// var_dump($permisos_firmante);
			if (array_key_exists('PERM_FIRMA_DIGITAL', $permisos_firmante)) {
				echo " es firmante digital";
				$firma_digital=1;
			}else{
				$firma_digital=0;
			}
			
			

            $db->conn->StartTrans();
            $values["USUA_DOC"] = "'$doctoFirma'";
            $values["SGD_FIRRAD_DOCSOLIC"] = "'$usua_doc'";
            $values["SGD_FIRRAD_FECHSOLIC"] = "now()";
            $values["DEPE_CODI"] = $depe_codi_sol;
            $values["SGD_FIRRAD_ID"] = $maxValue;
			$values["BORR_NUME_BORR"] = $codigo;
			$values["FIRMA_DIGITAL"] = $firma_digital;
			//$db->conn->debug=true;
			echo "<br>el hecho:aaaaaaaaaaaaaaaaa<br>";
            if (!$db->insert("SGD_FIRRAD_FIRMARADS",$values)) {
                $db->conn->RollbackTrans();
                echo "No pudo insertar en tabla firmas SGD_FIRRAD_FIRMARADS";
            }
            $db->conn->CompleteTrans();
          }
        }
			}
			?>
			<script>
			// opener.window.actualizar();
			// window.opener.document.formulario.submit();
      //para cerrar una vez hayan enviado la peticion de grabar firmantes
			 window.close();
			</script>
		<?php
			return;
		} else {
			if($listaDocs) {
				$wCondicion = " and u.usua_doc in($listaDocs) ";
			//else $wCondicion = "";
			$isql = "SELECT usua_doc, usua_nomb, usua_codi, depe_nomb, usua_login
				 FROM USUARIO u, dependencia d
				 where  usua_esta = '1'
					and u.depe_codi = d.depe_codi " . $wCondicion .
				 " order by 2";
			$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
			$rs=$db->query($isql);

			?>
			<TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
			<thead>
                <tr  >
                <th width='30%' align="center">
                  	    Nombre Firmante
   	            </th>
                <th  width='10%' align="center">
                  		Tipo Usuario
                </th>
                <th  width='25%' align="center">
                  		Dependencia
                </th>
                <th  width='12%' align="center"> Seleccion</tH>
                </tr>
			</thead>
			<tbody>
                <?php

				$i = 1;
			while($rs&&!$rs->EOF)  {
				$swEsperaFirma =  false;
				$nombref = $rs->fields['USUA_NOMB'];
				$depnomb = $rs->fields['DEPE_NOMB'];
				$usualogin = $rs->fields['USUA_LOGIN'];
				unset($permFirmarDocs);

				// $roless2= $roles->retornarUsuarios($usualogin);
				// var_dump($roless2);//-
				// echo "rolesbbb";

				$roless= $roles->traerPermisos($usualogin);
				// var_dump($roless);//->listadoDePermisosPorUsuario($usualogin));
		
				// echo "<pre>";
				// var_dump($roles);
				// echo "</pre>";
				if(array_key_exists("PERM_FIRMARDOCS_TP".$tpradic, $roles->permisosUsuario)) {
					$permFirmarDocs = $roles->permisosUsuario["PERM_FIRMARDOCS_TP".$tpradic]['crud'];
				    // echo "permiso ". $permFirmarDocs. ">> PERM_FIRMARDOCS_TP".$tpradic;
				}


				if ($rs->fields['USUA_CODI'] == 1) $tipous = "Jefe"; else $tipous = "Normal";
				$usuadoc = $rs->fields['USUA_DOC'];
				if($data =="") $data = "NULL";
				error_reporting(7);
				if($i==1){
					$formato ="listado2";
					$i=2;
				}else{
					$formato ="listado1";
					$i=1;
				}
				?>
				<tr class='<?=$formato?>'>
				  <td class='<?=$leido ?>' width="30%"> <?=$nombref ?> </td>
				  <td class='<?=$leido ?>' width="13%"> <span class='$leido'> <?=$tipous ?></span> </td>
				  <td class='<?=$leido ?>' width="25%"> <span class='$leido'> <?=$depnomb ?></span> </td>
				  <input type=hidden name=tpradic value=<?=$tpradic ?>>
				<td align='center' class='<?=$leido ?>' width="30%">
				<?php

					// echo "permiso".$permFirmarDocs;
					// var_dump($permFirmarDocs);
					$limite = 0;
					$permFirmante[1] = "Revisión";
					$permFirmante[2] = "Firma";
					$permFirmante[3] = "Ambos";
/*
					echo "permFirmarDocs " . $permFirmarDocs;
						switch($permFirmarDocs) {
					case 0: $limite = 1; break;
					case 1: 			 // puede firmar salidas y memos
						switch ($tpradic) {
							case 1: $limite = 3; break;
							case 3: $limite = 3; break;
							default: $limite = 1; break;
						}
						break;
					case 2:              // puede firmar solo salidas
						switch ($tpradic) {
							case 1: $limite = 3; break;
							default: $limite = 1; break;
						}
						break;
					case 3:             // puede firmar solo memos
						switch ($tpradic) {
							case 3:	$limite = 3; break;
							default: $limite = 1; break;
						}
						break;
					case 4:				// puede firmar salidas memos y resoluciones
						switch ($tpradic) {
							case 1: $limite = 3; break;
							case 3:	$limite = 3; break;
							case 5:	$limite = 3; break;
							case 6:	$limite = 3; break;

						}
						break;
					case 5:				// puede firmar resoluciones
						switch ($tpradic) {
							case 5:	$limite = 3; break;
							default: $limite = 1; break;
						}
						break;
					}  */
					$contador = 1;
					if($permFirmarDocs == 1) $limite = 3; else $limite = 1;
					while($contador <= $limite) {
						$valtipof = $usuadoc . '-' . $contador ;
						echo "<input name='tipof[<?=$usuadoc?>]' type='radio' value=$valtipof ";
						if ($tipof[$usuadoc] == $contador) echo "checked"; else echo "";
						echo " >".$permFirmante[$contador]."<br>";
						$contador = $contador + 1;
					}
				?>
				</td>
				</tr>
             <?php
				$rs->MoveNext();
			}
		}

	}
	?>
              </tbody>
			  </table>
              		<TABLE width="53%" align="center" cellspacing="0" cellpadding="0">
			<tr>
			<td  align="right">
				<input type="button"  class="btn btn-success" align="right" name="grabarFirmante" value="Grabar Firmantes"   onclick="solicitarFirma();" ></td>
			</tr>
		</table>


		<table width="95%" border="0" cellspacing="1" cellpadding="0" align="center" class="t_bordeGris">
			<tr align="center">
				<td class="celdaGris" height="25"> <span class="etextomenu">
					<?php
						echo "  $mensaje <input type='button' class='btn btn-primary' value='Cerrar' onclick='window.close();'> ";
					?>
				</TD>
			</TR>
		</TABLE>




	 </form>
<?php

	}  ?>

</body>
</html>
