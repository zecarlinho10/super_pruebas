<?php
  session_start();
/*
 * Lista Subseries documentales
 * @autor Jairo Losada SuperSOlidaria
 * @fecha 2009/06 Modificacion Variables Globales.
 */
if (!$_SESSION['dependencia']) {
    header("Location: $ruta_raiz/cerrar_session.php");
}
foreach ($_GET as $key => $valor) {
    ${$key} = $valor;
}
foreach ($_POST as $key => $valor) {
    ${$key} = $valor;
}
  $krd = $_SESSION["krd"];
  $dependencia = $_SESSION["dependencia"];
  $usua_doc = $_SESSION["usua_doc"];
  $codusuario = $_SESSION["codusuario"];
  $entidad = $_SESSION["entidad"];
  $inditrD = $_SESSION["inditrD"];
  $ruta_raiz = "..";
  include_once("$ruta_raiz/include/db/ConnectionHandler.php");

  $db = new ConnectionHandler("$ruta_raiz");
if (!defined('ADODB_FETCH_ASSOC')) {
    define('ADODB_FETCH_ASSOC', 2);
}
  $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
  $yy = 20;
  $date_r = Date('Y-m-d');
  $date_r = getdate(strtotime($date_r));
  $date_result = date("Y-m-d", mktime(($date_r["hours"] + 0), ($date_r["minutes"] + 0), ($date_r["seconds"] + 0), ($date_r["mon"] + 0), ($date_r["mday"] + 0), ($date_r["year"] + $yy)));
if (!$fecha_busq) {
    $fecha_busq = Date('Y-m-d');
}
if (!$fecha_busq2) {
    $fecha_busq2 = $date_result;
}
?>

<html>
<head>
  <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
  <!--<link rel="stylesheet" href="../estilos/orfeo.css">-->
</head>

<body bgcolor="#FFFFFF">
<div id="spiffycalendar" class="text"></div>
<link rel="stylesheet" type="text/css" href="../js/spiffyCal/spiffyCal_v2_1.css">
<script language="JavaScript" src="../js/spiffyCal/spiffyCal_v2_1.js"></script>
<script language="javascript">
  var dateAvailable  = new ctlSpiffyCalendarBox("dateAvailable", "adm_subserie", "fecha_busq","btnDate1","<?=$fecha_busq?>",scBTNMODE_CUSTOMBLUE);
  var dateAvailable2 = new ctlSpiffyCalendarBox("dateAvailable2", "adm_subserie", "fecha_busq2","btnDate2","<?=$fecha_busq2?>",scBTNMODE_CUSTOMBLUE);
</script>

<form name="adm_subserie" id='adm_subserie' method='post' action='admin_subseries.php?<?=session_name() . "=" . session_id() . "&krd=$krd&tiem_ac=$tiem_ac&tiem_ag=$tiem_ag&fecha_busq=$fecha_busq&fecha_busq2=$fecha_busq2&codserie=$codserie&tsub=$tsub&nombsub=$nombsub&detasub=$detasub&asu=$asu&id_serie=$id_serie"?>'>
  <br>

  <table class=borde_tab width='100%' cellspacing="5">
    <tr>
      <td class=titulos2>
        <center>SUBSERIES DOCUMENTALES</center>
      </td>
    </tr>
  </table>
  <br>

  <table><tr><td></td></tr></table>
  <center>
  <table class="borde_tab" cellspacing="5" cellpadding="5">
    <tr>
      <td height="21" class='titulos2'>C&oacute;digo Serie</td>
      <td colspan="2" class="listado5">
        <?php
        if (!$codserie) {
            $codserie = 0;
        }
        if (!$id_serie) {
            $id_serie = 0;
        }

          //$db->conn->debug = true;

        if ($codserie != 0 and $id_serie == 0) {
            $queryIDSerie = "select id
                             from sgd_srd_seriesrd
                             where
                              sgd_srd_estado = '1' and
                              sgd_srd_codigo = $codserie";
            $rsID = $db->conn->query($queryIDSerie);
            $id_serie = $rsID->fields["ID"];
        }

          $fechah = date("dmy") . " " . time("h_m_s");
          $fecha_hoy = Date("Y-m-d");
          $sqlFechaHoy = $db->conn->DBDate($fecha_hoy);
          $check = 1;
          $fechaf = date("dmy") . "_" . time("hms");
          $num_car = 4;
          $nomb_varc = "sgd_srd_codigo";
          $nomb_varde = "sgd_srd_name";
          include "$ruta_raiz/include/query/trd/queryCodiDetalle.php";
          $querySerie = "select distinct ($sqlConcat) as detalle, sgd_srd_codigo
                         from sgd_srd_seriesrd
                         where sgd_srd_estado = '1'
                         order by detalle";
          $rsD = $db->conn->query($querySerie);
          $comentarioDev = "Muestra las Series Docuementales";
          include "$ruta_raiz/include/tx/ComentarioTx.php";
          print $rsD->GetMenu2("codserie", $codserie, "0:-- Seleccione --", false, "", "onChange='submit()' class='select'");
        ?>
        <input name="idserie" type="text" size="5" class="tex_area" value="<?=$id_serie?>">
      </td>
      <?php
        if ($_POST['actua_subserie']) {
            ?>
      <td height="21">
        <input type=submit name=modi_subserie Value='Grabar Modificacion' class=botones_largo >
      </td>
            <?php
        }
        ?>
    </tr>
    <tr>
      <td height="21"  class='titulos2'>C&oacute;digo Subserie</td>
      <td valign="top" align="left" class='listado2'>
        <input name="tsub" type="text" size="20" class="tex_area" value="<?=$tsub?>">
      </td>
      <td height="21" class='titulos2'>Nombre</td>
      <td valign="top" align="left" class='listado2'>
        <input name="nombsub" type="text" size="33" class="tex_area" value="<?=$nombsub?>">
      </td>
    </tr>
    <tr>
      <td height="21" class='titulos2'>Descripci&oacute;n</td>
      <td colspan="3" valign="top" align="left" class='listado2'>
        <textarea name="detasub" cols="74" class="tex_area" rows="2" maxlength="500" ><?=$detasub?></textarea>
      </td>
    </tr>
    <tr>
      <td height="26" class='titulos2'>Fecha desde</td>
      <td valign="top" class='listado2'>
        <script language="javascript">
          dateAvailable.dateFormat="yyyy-MM-dd";
          dateAvailable.date ="<?=$fecha_busq?>";
          dateAvailable.writeControl();
        </script>
      </td>
      <td height="26" class='titulos2'>Fecha Hasta<br></td>
      <td valign="top" class='listado2'>
        <script language="javascript">
          dateAvailable2.dateFormat="yyyy-MM-dd";
          dateAvailable2.date ="<?=$fecha_busq2?>";
          dateAvailable2.writeControl();
        </script>
      </td>
    </tr>
    <tr>
      <td height="21" class='titulos2'>
        Tiempo <br>Archivo de Gesti&oacute;n
      </td>
      <td valign="top" align="left" class='listado2'>
        <input name="tiem_ag" type="text" size="20" class="tex_area" value="<?=$tiem_ag?>">
      </td>
      <td height="21" class='titulos2'>
        Tiempo <br>Archivo Central
      </td>
      <td valign="top" align="left" class='listado2'>
        <input name="tiem_ac" type="text" size="20" class="tex_area" value="<?=$tiem_ac?>">
      </td>
    </tr>
    <tr>
      <td height="21"  class='titulos2'>Soporte</td>
      <td valign="top" align="left" class='listado2'>
        <select  name='soporte'  class='select'>
        <?php
        if ($soporte == 1) {
            $datosel = " selected ";
        } else {
            $datosel = " ";
        }
          echo "<option value='1' $datosel><font>1. PAPEL </font></option>";
        if ($soporte == 2) {
            $datosel = " selected ";
        } else {
            $datosel = " ";
        }
          echo "<option value='2' $datosel><font>2. MAGNETICO </font></option>";
        if ($soporte == 3) {
            $datosel = " selected ";
        } else {
            $datosel = " ";
        }
          echo "<option value='3' $datosel><font>3.PAPEL / MAGNETICO </font></option>";
        ?>
        </select>
      </td>
      <td width="125" height="21" class='titulos2'>Disposici&oacute;n Final 1</td>
					<td valign="top" align="left" class='listado2'>
						<select name='med1' class='select'>
							<?php
              if ($med1 == 1) {
								$datosel = " selected ";
							} else {
								$datosel = " ";
							}
							echo "<option value='1' $datosel><font>CONSERVACION TOTAL</font></option>";
							if ($med1 == 4) {
								$datosel = " selected ";
							} else {
								$datosel = " ";
							}
							echo "<option value='4' $datosel><font>SELECCION O MUESTREO</font></option>";
							if ($med1 == 3) {
								$datosel = " selected ";
							} else {
								$datosel = " ";
							}
							echo "<option value='3' $datosel><font>DIGITALIZACION / MICROFILMACION</font></option>";
							if ($med1 == 2) {
								$datosel = " selected ";
							} else {
								$datosel = " ";
							}
							echo "<option value='2' $datosel><font>ELIMINACION</font></option>";
							?>
						</select>
					</td>
				</tr>
				<tr>
					<td width="125" height="21" class='titulos2'></td>
					<td valign="top" align="left" class='listado2'></td>
					<td width="125" height="21" class='titulos2'>Disposici&oacute;n Final 2</td>
					<td valign="top" align="left" class='listado2'>
						<select name='med2' class='select'>
							<?php
              if ($med2 == 1) {
								$datosel = " selected ";
							} else {
								$datosel = " ";
							}
							echo "<option value='1' $datosel><font>CONSERVACION TOTAL</font></option>";
							if ($med2 == 4) {
								$datosel = " selected ";
							} else {
								$datosel = " ";
							}
							echo "<option value='4' $datosel><font>SELECCION O MUESTREO</font></option>";
							if ($med2 == 3) {
								$datosel = " selected ";
							} else {
								$datosel = " ";
							}
							echo "<option value='3' $datosel><font>DIGITALIZACION / MICROFILMACION</font></option>";
							if ($med2 == 2) {
								$datosel = " selected ";
							} else {
								$datosel = " ";
							}
							echo "<option value='2' $datosel><font>ELIMINACION</font></option>";
							?>
						</select>
					</td>
				</tr>
				
    <tr>
      <td class="titulos5" align="left" >
        <font color="" face="Arial, Helvetica, sans-serif" class="etextomenu">
          Observaciones
        </font>
      </td>
      <td class="listado5" colspan="3">
        <textarea name="asu" cols="74" class="tex_area" rows="2" ><?=trim($asu)?></textarea>
      </td>
    </tr>
    <tr>
      <td height="26" colspan="4" valign="top" class='titulos2'>
        <center><br>
        <input type=submit name=buscar_subserie Value='Buscar' class="btn btn-primary">
        <input type=submit name=insertar_subserie Value='Insertar' class="btn btn-success">
        <input type=submit name=actua_subserie Value='Modificar' class="btn btn-info" >
        <input type="reset"  name=aceptar id=envia22  value='Cancelar' class="btn btn-danger">
      </td>
    </tr>
  </table>

  <?PHP
    if ($tiem_ag == '') {
        $tiem_ag = 0;
    }
    if ($tiem_ac == '') {
        $tiem_ac = 0;
    }
    $tiem_ag = (int) $tiem_ag;
    $tiem_ac = (int) $tiem_ac;

    if ($tiem_ag < 0) {
        $tiem_ag = 0;
    }
    if ($tiem_ac < 0) {
        $tiem_ac = 0;
    }
    if ($inditrD == "SI") {
        $nombsub = strtolower(trim($nombsub));
        $nombsub = ucfirst(trim($nombsub));
    } else {
        $nombsub = strtoupper(trim($nombsub));
    }

    $sqlFechaD = $db->conn->DBDate($fecha_busq);
    $sqlFechaH = $db->conn->DBDate($fecha_busq2);
    // Buscar detalle subserie
    if ($buscar_subserie && $nombsub != '') {
        if ($codserie != 0) {
            $nombsub = strtoupper(trim($nombsub));
            $whereBusqueda = " and sgd_sbrd_name like '%$nombsub%'";
        } else {
            echo "<script>alert('Debe seleccionar la Serie');</script>";
        }
    }

    if ($insertar_subserie) {
        if ($tsub != 0 && $codserie != 0 && $nombsub != '') {// if codigos para saber si se guarda
            $isqlA = "select id, sgd_srd_id, sgd_sbrd_estado
                  from sgd_sbrd_subserierd
                  where sgd_sbrd_codigo = '$tsub'
                  and sgd_srd_id = '$id_serie'";
            $rsA = $db->query($isqlA); # Executa la busqueda y obtiene el registro a actualizar.
            $estado_subserie = $rsA->fields["SGD_SBRD_ESTADO"];

            if ($estado_subserie == 1) {
            // hay una subserie activa con ese numero
                $mensaje_err = "<HR><center><B><FONT COLOR=RED>EXISTE UNA SUBSERIE ACTIVA CON ESTE CODIGO < $tsub > <BR>  VERIFIQUE LA INFORMACION E INTENTE DE NUEVO</FONT></B></center><HR>";
            } else { //else , si existe una subserie activa
              // BUSCO LOS IDS DE LA  SUBSERIE
                $isqlA = "select id, sgd_srd_id, sgd_srd_codigo
                    from sgd_sbrd_subserierd
                    where sgd_srd_id = '$id_serie'
                    and sgd_sbrd_codigo = '$tsub' ";

                $rsA = $db->query($isqlA); # Executa la busqueda y obtiene el registro a actualizar.
                $id_subserie = $rsA->fields["ID"];
                $codigo_serie = $rsA->fields["SGD_SRD_CODIGO"];

                if ($id_subserie != 0) {
                    $mensaje_err = "<HR><center><B><FONT COLOR=RED>EXISTE UNA SUBSERIE CON ESTE CODIGO < $tsub >  y Con el ID < $id_serie > relacional de la serie < $codigo_serie > <BR>  VERIFIQUE LA INFORMACION E INTENTE DE NUEVO</FONT></B></center><HR>";
                } else { // else  Si existe una subserie que combina con la llave de id de serie
                    $isqlB = "select *
                      from sgd_sbrd_subserierd
                      where sgd_srd_codigo = '$codserie'
                      and sgd_sbrd_name = '$nombsub'
                      and sgd_sbrd_estado = '1'";
                    $rs = $db->query($isqlB); # Executa la busqueda y obtiene el registro a actualizar.
                    $radiNumero = $rs->fields["SGD_SRD_CODIGO"];
                    if ($radiNumero != '') { //if Si existe una subserie con el mismo codigo la misma desciripcion y que este activa
                        $mensaje_err = "<HR><center><B><FONT COLOR=RED>LA SERIE < $nombsub > YA EXISTE Y SE ENCUENtrA ACTIVA. <BR>  VERIFIQUE LA INFORMACION E INTENTE DE NUEVO</FONT></B></center><HR>";
                    } else { //else Si existe una subserie con el mismo codigo la misma desciripcion y que este activa
                      $query = "insert into SGD_SBRD_SUBSERIERD
                                  (SGD_SRD_CODIGO, SGD_SBRD_CODIGO, SGD_SBRD_NAME,
                                   SGD_SBRD_DESCRIP, SGD_SBRD_FECHINI, SGD_SBRD_FECHFIN,
                                   SGD_SBRD_TIEMAG, SGD_SBRD_TIEMAC, SGD_SBRD_DISPFIN,
                                   SGD_SBRD_DISPFIN2, SGD_SBRD_SOPORTE, SGD_SBRD_PROCEDI,
                                   sgd_sbrd_estado, sgd_srd_id)
                                  VALUES ($codserie, $tsub, '$nombsub',
                                   '$detasub', " . $sqlFechaD . ", " . $sqlFechaH . "," .
                                    $tiem_ag .",". $tiem_ac .", '$med1',
                                    '$med2', '$soporte', '$asu', 1, '$id_serie')";
                        $rsIN = $db->conn->query($query);
                        $tsub = '' ;
                        $nombsub = '';
                        $detasub = '';
                        $tiem_ag = '';
                        $tiem_ac = '';
                        if (!$rsIN) {
                            $mensaje_err = " <HR><center><B><FONT COLOR=RED> Verifique todos los datos</FONT></B></center><HR>";
                        } else {
                            $mensaje_err = " <HR><center><B><FONT COLOR=GREEN> SUBSERIE GUARDADA CORRECTAMENTE</FONT></B></center><HR>";
                        }
                        ?>

  <script language="javascript">
    document.adm_subserie.elements['nombsub'].value= '';
    document.adm_subserie.elements['detasub'].value= '';
    document.adm_subserie.elements['tsub'].value= '';
    document.adm_subserie.elements['asu'].value= '';
    document.adm_subserie.elements['tiem_ag'].value= '';
    document.adm_subserie.elements['tiem_ac'].value= '';
  </script>

                        <?php
                    }// fin if Si existe una subserie con el mismo codigo la misma desciripcion y que este activa
                } // fin if, Si existe una subserie que combina con la llave de id de serie
            }//fin if, si existe una subserie activa
        } else { //else if codigos para saber si se guarda
            echo "<script>alert('Los campos Serie, Subserie y Nombre son OBLIGATORIOS');</script>";
        }//fin if codigos para saber si se guarda
    }//if inserta subserie

    if ($_POST['actua_subserie']) {
        if ($codserie != 0 && $tsub != 0) {
            $isqlB = "select *
                  from sgd_sbrd_subserierd
                  where sgd_srd_codigo = $codserie
                  and sgd_sbrd_codigo = $tsub";
          # Selecciona el registro a actualizar
		$rs = $db->query($isqlB); # Executa la busqueda y obtiene el registro a actualizar.
            $radiNumero = $rs->fields["SGD_SRD_CODIGO"];

            if ($radiNumero == '') {
                $mensaje_err = "<HR><center><B><FONT COLOR=RED>EL CODIGO < $codserie >< $tsub > NO EXISTE. <BR>  VERIFIQUE LA INFORMACION E INTENTE DE NUEVO</FONT></B></center><HR>";
            } else {
              // Carga Valores actuales
                $nombsub   = $rs->fields["SGD_SBRD_NAME"];
                $detasub   = $rs->fields["SGD_SBRD_DESCRIP"];
                $sqlFechaD = $rs->fields["SGD_SBRD_FECHINI"];
                $sqlFechaH = $rs->fields["SGD_SBRD_FECHFIN"];
                $tiem_ag   = $rs->fields["SGD_SBRD_TIEMAG"];
                $tiem_ac   = $rs->fields["SGD_SBRD_TIEMAC"];
                $med1       = $rs->fields["SGD_SBRD_DISPFIN"];
                $med2       = $rs->fields["SGD_SBRD_DISPFIN2"];
                $soporte   = $rs->fields["SGD_SBRD_SOPORTE"];
                $asu       = str_replace(PHP_EOL,' ',$rs->fields["SGD_SBRD_PROCEDI"]);
                $fecha_busq = $sqlFechaD;
                $fecha_busq2 = $sqlFechaH;
                $varFechaD = $fecha_busq;
                ?>

  <script language="javascript">
    document.adm_subserie.elements['nombsub'].value= "<?=$nombsub?>";
    document.adm_subserie.elements['detasub'].value= "<?=$detasub?>";
    document.adm_subserie.elements['tsub'].value= "<?=$tsub?>";
    document.adm_subserie.elements['asu'].value= "<?=$asu?>";
    document.adm_subserie.elements['tiem_ag'].value= "<?=$tiem_ag?>";
    document.adm_subserie.elements['tiem_ac'].value= "<?=$tiem_ac?>";
    document.adm_subserie.elements['soporte'].value= "<?=$soporte?>";
    document.adm_subserie.elements['med1'].value= "<?=$med1?>";
    document.adm_subserie.elements['med2'].value= "<?=$med2?>";
    document.adm_subserie.elements['fecha_busq'].value= "<?=$fecha_busq?>";
    document.adm_subserie.elements['fecha_busq2'].value= "<?=$fecha_busq2?>";
  </script>

                <?php
            }
        } else {
            echo "<script>alert('Debe seleccionar la Serie y la Subserie');</script>";
        }
    } else {
        ?>

  <script language="javascript">
    document.adm_subserie.elements['nombsub'].value= '';
    document.adm_subserie.elements['detasub'].value= '';
    document.adm_subserie.elements['tsub'].value= '';
    document.adm_subserie.elements['asu'].value= '';
    document.adm_subserie.elements['tiem_ag'].value= '';
    document.adm_subserie.elements['tiem_ac'].value= '';
  </script>

        <?php
    }
    // Selecciono Grabar Cambios
    if ($_POST['modi_subserie']) {
        if ($codserie != 0 && $tsub != 0 && $nombsub != '') {
            $isqlB = "select *
                  from sgd_sbrd_subserierd
                  where sgd_srd_codigo = $codserie
                  and sgd_sbrd_name = '$nombsub'
                  and sgd_sbrd_codigo != $tsub";
            $rs = $db->query($isqlB); # Executa la busqueda y obtiene el registro a actualizar.
            $radiNumero = $rs->fields["SGD_SRD_CODIGO"];
            if ($radiNumero != '') {
                $mensaje_err = "<HR><center><B><FONT COLOR=RED>LA SUBSERIE < $nombsub > YA EXISTE. <BR>  VERIFIQUE LA INFORMACION E INTENTE DE NUEVO</FONT></B></center><HR>";
            } else {
              if($med1 == $med2){
                $med2 = "";
              }
                $isqlUp = "update sgd_sbrd_subserierd
                     set SGD_SBRD_NAME = '$nombsub'
                      ,SGD_SBRD_DESCRIP = '$detasub'
                      ,SGD_SBRD_FECHINI = $sqlFechaD
                      ,SGD_SBRD_FECHFIN = $sqlFechaH
                      ,SGD_SBRD_TIEMAG = $tiem_ag
                      ,SGD_SBRD_TIEMAC = $tiem_ac
                      ,SGD_SBRD_DISPFIN = '$med1'
									    ,SGD_SBRD_DISPFIN2 = '$med2'
                      ,SGD_SBRD_SOPORTE = '$soporte'
                      ,SGD_SBRD_PROCEDI = '$asu'
                     where sgd_srd_codigo = $codserie
                     and sgd_sbrd_codigo = $tsub";
                     $rsUp = $db->query($isqlUp);
                $tsub = '' ;
                $nombsub = '';
                $detasub = '';
                $tiem_ag = '';
                $tiem_ac = '';
                $mensaje_err = "<HR><center><B><FONT COLOR=RED>SE MODIFICO LA SUBSERIE</FONT></B></center><HR>";
                ?>

  <script language="javascript">
    document.adm_subserie.elements['nombsub'].value= '';
    document.adm_subserie.elements['detasub'].value= '';
    document.adm_subserie.elements['tsub'].value= '';
    document.adm_subserie.elements['asu'].value= '';
    document.adm_subserie.elements['tiem_ag'].value= '';
    document.adm_subserie.elements['tiem_ac'].value= '';
  </script>

                <?php
            }
        } else {
            echo "<script>alert('La Serie, la Subserie y el Nombre son OBLIGATORIOS');</script>";
        }
    }
    ?>

<p>
  <?=$mensaje_err?>
</p>

<?php
  include_once "$ruta_raiz/trd/lista_subseries.php";
?>

</form>
</body>
</html>
