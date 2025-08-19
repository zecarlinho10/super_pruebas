<?php
/*************************************************************************************/
/* Sistema de Gestion Documental		                                                 */
/*	                                                                                 */
/* Nombre pagina: buscar_destinos.php                                                */
/*                                                                                   */
/*  Nombre Desarrollador   Correo     Fecha   Modificacion                           */
/*	Lucia Ojeda	Acosta					  14 Agosto 2019								                     */
/*************************************************************************************/

session_start();
$ruta_raiz = "..";
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

require_once("$ruta_raiz/include/db/ConnectionHandler.php");

$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

//$db->conn->debug=true;

$nombusuario = $_SESSION['usua_nomb'];
$usua_nomb = $_SESSION['usua_nomb'];
$depe_nomb = $_SESSION['depe_nomb'];
$dependencia   = $_SESSION["dependencia"];

?>
<html>
<head>
	<style type="text/css">	</style>
  <title>Buscar Destinos</title>
  <?php include_once "../htmlheader.inc.php"; ?>


	<script type="text/javascript" >
    var i;
    function busNombre2(oCntrl) {
			var txtVal=document.formDestinos.nombre.value;
			var identifica=document.formDestinos.identificacion.value;
      var tipoUsua=document.formDestinos.tipo_usuario.value;

      i=0;

			if (txtVal.length >= 3 || identifica.length>=3 ){

				$.ajax({
	        method: "POST",
	        url: "../include/tx/json/getInfoCiudadano.php",
	        data: { accion: tipoUsua, nombUsuario: txtVal, identificacion: identifica }
	      })
	          .done(function( res ) {
	           var obj    = document.getElementById("selectDocUsuario");
	           var option = document.createElement("option");
	            $("#selectDocUsuario").empty();
	            for(var k in res) {
	                var text  = res[k]["sgd_ciu_codigo"] +" - " + res[k]["nombre"] + " - " + res[k]["direccion"] + " - " + res[k]["municipio"] + " - " + res[k]["departamento"];
	                option.setAttribute("value", res[k]["sgd_ciu_codigo"]);
	                obj.options[obj.options.length] = new Option(text, res[k]["sgd_ciu_codigo"]);
	            }
	          });

			}

		}

	</script>

</head>

<body>
<?php
if(!$bfirm) {

    if($selectDocUsuario !== null) $listaDocs = $selectDocUsuario ;

	$titulo = "Adicionar firmante";
	$ubicImg = $ruta_raiz . "/iconos/mas.jpg";
  $_enable_1       = false;
  $_enable_2       = true;
  $_name_2         = "Entidades";
  $_name_6         = "Usuario";
  $isql = 'SELECT * FROM sgd_borr_borrador WHERE  borr_nume_borr =' . $codigo . '';
  $rsR=$db->query($isql);
  $tpradic = $rsR->fields["BORR_TIPO_RAD"];
?>
	
						
	<center>
	<div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">
	<header><h2>BUSQUEDA DESTINATARIOS BORRADOR <?=$codigo?></h2></header>
	</div>
	</center>

	<?php  echo "<h4>$mensajeTitulo</h4>"; ?>
	<form action="buscar_destinos.php?&krd=<?=$krd?>&codigo=<?=$codigo?>" method="post" name="formDestinos">
		<input type="hidden" value="<?=$radicados?>" name="radicados" />
		<input type="hidden" name="listaDocs" value="<?=$listaDocs?>"/>

		<div class="col col-12">

        <section  class="col col-2">
        <tr><td width="25%"><b>Tipo Usuario:</b>

          <label class="select">

          </label>
          </td>
          </tr>
        </section>
        </div>

		<TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
				<input type="hidden" name="codigo" value="<?=$codigo?>"/>
				<input type="hidden" name="bfirm" value="<?=$bfirm?>"/>
				<input type="hidden" name="accrad" value="<?=$accrad?>"/>

				<tr>
						<td>
              <select name="tipo_usuario" id="tipo_usuario" class="form-control input-sm">
              <option value='0' <?php echo $ciudadano_select?> >Ciudadano / Empresas </option>
              <?php if ($_enable_1 == true){ ?> <option value='1' <?php echo $esp_select?> >ESP </option> <?php } ?>
              <?php if ($_enable_2 == true){ ?> <option value='2' <?php echo $entidad_selected?> > <?=$_name_2?> </option><?php } ?>
              <?php if ($tpradic == 3){ ?>  <option selected value='6' <?php echo $usuario_selected?> ><?=$_name_6?></option>
              <?php }else{?>
                <option value='6' <?php echo $usuario_selected?>><?=$_name_6?></option>
                <?php } ?>
              ?>
              </select>
						</td>
				<tr>

				<tr>
          <td ><b>Buscar Documento: </b>
						<input class="tex_area" maxlength="20" name="identificacion" onKeyUp="busNombre2(document.formDestinos.USUA_DOC)" size="20" type="text" />
					</td>
          <td ><b>Buscar Nombre: </b>
						<input class="tex_area" maxlength="25" name="nombre" onKeyUp="busNombre2(document.formDestinos.USUA_DOC)" size="25" type="text" />
					</td>
					<td>
					<select class="select" name="selectDocUsuario" id="selectDocUsuario" style="width: 300px;"></select>
					</td>

					<td >
					<button name="accrad" type="submit" class="btn btn-success" title='<?=$titulo?>'>
					<img src='<?=$ubicImg?>' name='Image2' width='20' height='20' border=0 >
					</button>
					</td>
				</tr>
		</table>
		<table >
			<div style="height: 34px; background-color: rgba(158, 158, 158, 0.3);">
				<div class="jarviswidget jarviswidget-color-blue" id="wid-id-1" data-widget-editbutton="false" style="width: 300px; height: 34px; background-color: rgba(62, 69, 81, 0.7) ;">
					<header><h2>Destinatarios Seleccionados : </h2></header>
				</div>
			</div>
		</table>
	<?php
	}
	$bfirm = "seguir";
	if($bfirm) {   //echo "radicados " . $radicados;
		if($codigo and $radicados) {
		} else {
			if($listaDocs) {
				echo "$listaDocs";
				if($tipo_usuario == 0) {
          $wCondicion = " and u.sgd_ciu_codigo in($listaDocs) ";
          $isql = "SELECT sgd_ciu_codigo as CODIGO, sgd_ciu_nombre as USUA_NOMB, sgd_ciu_cedula as CEDULA, sgd_ciu_apell1 AS APELLIDOS, sgd_ciu_telefono as TELEFONO, sgd_ciu_direccion AS DIRECCION, sgd_ciu_email AS EMAIL, sgd_ciu_apell2 as CARGO
            , id_pais as PAIS, dpto_codi AS DEPARTAMENTO, muni_codi AS MUNICIPIO, id_cont as ID_CONT
            FROM sgd_ciu_ciudadano
            where  sgd_ciu_codigo is not null
            " . $wCondicion .
          " order by 2";
        }
        if($tipo_usuario == 2) {
          $wCondicion = " and u.sgd_oem_codigo in($listaDocs) ";
          $isql = "SELECT sgd_oem_codigo as CODIGO, sgd_oem_oempresa as USUA_NOMB, sgd_oem_nit as CEDULA, CONCAT(sgd_oem_sigla,sgd_oem_rep_legal) AS APELLIDOS, sgd_oem_telefono as TELEFONO, sgd_oem_direccion AS DIRECCION, sgd_oem_email AS EMAIL, '' as CARGO
            , id_pais as PAIS, dpto_codi AS DEPARTAMENTO, muni_codi AS MUNICIPIO, id_cont as ID_CONT
            FROM sgd_oem_oempresas
            where  sgd_oem_codigo is not null
            " . $wCondicion .
          " order by 2";
        }
        if($tipo_usuario == 6) {
          $wCondicion = " and u.usua_doc in('$listaDocs') ";
          $isql = "select u.usua_doc as CODIGO, u.usua_nomb as NOMBRE, u.usua_doc as CEDULA, '' as APELLIDOS, 
          u.usu_telefono1 as TELEFONO, d.depe_nomb as DIRECCION, u.usua_email AS EMAIL, '' as CARGO , 
          d.id_pais as PAIS, d.dpto_codi AS DEPARTAMENTO, d.muni_codi AS MUNICIPIO, d.id_cont as ID_CONT 
          from usuario u 
          inner join  dependencia d 
          on u.depe_codi = d.depe_codi ". $wCondicion ;

        }
        $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
				$rs=$db->query($isql);


        ?>
        <TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
          <thead>
                <tr  >
                <tH width='5%' align="center">Tipo Documento</tH>
                <tH width='5%' align="center">Documento</tH>
                <tH width='15%' align="center">Nombres</tH>
                <tH width='15%' align="center">Apellidos</tH>
                <tH width='15%' align="center">Telefono  </tH>
                <tH width='15%' align="center">Direccion</tH>
                <tH width='15%' align="center">Correo Electronico </tH>
                <tH width='15%' align="center">Persona Entidad </tH>
                <tH width='15%' align="center">Cargo</tH>
   	            <tH  width='10%' align="center">Pais</tH>
                <tH  width='25%' align="center">Departamento</tH>
                <tH  width='25%' align="center">Municipio</tH>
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
                $tdidCodi = $rs->fields['TDID_CODI'];
                $cedula = $rs->fields['CEDULA'];
                $apellidos = $rs->fields['APELLIDOS'];
                $telefono = $rs->fields['TELEFONO'];
                $direccion = $rs->fields['DIRECCION'];
                $email = $rs->fields['EMAIL'];
                $persEntidad = "";
                $cargo = $rs->fields['CARGO'];
                $pais = $rs->fields['PAIS'];
                $departamento = $rs->fields['DEPARTAMENTO'];
                $municipio = $rs->fields['MUNICIPIO'];
                $continente = $rs->fields['ID_CONT'];
                $documento_us1 = $rs->fields['CODIGO'];
                $usuadoc = $rs->fields['USUA_DOC'];
                $sgd_doc_fun = 0;
                $sgd_oem_codigo = 0;
                $sgd_ciu_codigo = 0;
                if ($tipo_usuario == 0) {
                    $sgdTrd = "1";
                    $sgd_ciu_codigo = $documento_us1;
                }
                if ($tipo_usuario == 2) {
                    $sgdTrd = "2";
                    $sgd_oem_codigo = $documento_us1;
                }
                if ($tipo_usuario == 6) {
                    $sgdTrd = "4";
                    $sgd_doc_fun = $documento_us1;
                }
                $muni_tmp1 = $municipio;
                $dpto_tmp1 = $departamento;
                $idpais1 = $pais;
                $idcont1 = $continente;
                $direccion_us1 = trim($direccion);
                $telefono_us1 = $telefono;
                $mail_us1 = trim($email);
								$cc_documento_us1 = $cedula;
								$nombres=$nombref;


								// -----------------------------------
								//	Se adicionan los nombres de:
								//	Pais, departamento y municipio
								// -----------------------------------
								$sqlNomb= "select m.muni_nomb as MUNICIPIO,
																		d.dpto_nomb AS DEPARTAMENTO,
																		p.nombre_pais AS PAIS
																				from municipio m
																				inner join departamento d
																				on d.id_pais=m.id_pais and d.dpto_codi=m.dpto_codi
																				inner join sgd_def_paises p
																				on d.id_pais=p.id_pais
																				where d.dpto_codi=$departamento and 
                                        m.muni_codi = $municipio and p.id_pais=$pais";


								$rsNomb=$db->query($sqlNomb);
								$nomb_pais = $rsNomb->fields['PAIS'];
								$nomb_departamento = $rsNomb->fields['DEPARTAMENTO'];
								$nomb_municipio = $rsNomb->fields['MUNICIPIO'];


                include("$ruta_raiz/borradores/insertaDireccion.php");
                ?>  <script> window.opener.document.formulario.submit();  </script>
                <tr >
                  <td class='<?=$leido ?>' width="5%" name="tdidCodi"> <span class='$leido'> <?=$tdidCodi ?></span> </td>
                  <td class='<?=$leido ?>' width="5%"> <?=$cedula ?> </td>
                  <td class='<?=$leido ?>' width="15%"> <?=$nombref ?> </td>
                  <td class='<?=$leido ?>' width="15%"> <?=$apellidos ?> </td>
                  <td class='<?=$leido ?>' width="15%"> <?=$telefono ?> </td>
                  <td class='<?=$leido ?>' width="15%"> <?=$direccion ?> </td>
                  <td class='<?=$leido ?>' width="15%"> <?=$email ?> </td>
                  <td class='<?=$leido ?>' width="15%"> <?=$persEntidad ?> </td>
                  <td class='<?=$leido ?>' width="15%"> <?=$cargo ?> </td>
                  <td class='<?=$leido ?>' width="13%"> <span class='$leido'> <?=$nomb_pais ?></span> </td>
                  <td class='<?=$leido ?>' width="25%"> <span class='$leido'> <?=$nomb_departamento ?></tdid_codispan> </td>
                  <td class='<?=$leido ?>' width="15%"> <?=$nomb_municipio ?> </td>
                </tr>
                <?php
                $rs->MoveNext();
              }
      }

	}
	?>
              </tbody>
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


			<input type="hidden" value="<?=$radicados?>" name="radicados" />
	 </form>
<?php

	}  ?>

</body>
</html>
