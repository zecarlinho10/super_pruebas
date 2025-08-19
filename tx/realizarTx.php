<?php
  session_start();

  $ruta_raiz = "..";
  if (!$_SESSION['dependencia'])
    header ("Location: $ruta_raiz/cerrar_session.php");
  include "$ruta_raiz/include/tx/sanitize.php";
  foreach ($_GET  as $key => $valor)   ${$key} = $valor;
  foreach ($_POST as $key => $valor)  ${$key} = $valor; 

  if($_POST["usCodSelect"]) $usCodSelect = $_POST["usCodSelect"];

  $krd         = $_SESSION["krd"];
  $dependencia = $_SESSION["dependencia"];
  $depe_nomb   = $_SESSION["depe_nomb"];
  $usua_nomb   = $_SESSION["usua_nomb"];
  $usua_doc    = $_SESSION["usua_doc"];
  $codusuario  = $_SESSION["codusuario"];
  $fechaAgenda = $_POST["fechaAgenda"];


  /*  REALIZAR TRANSACCIONES
   *  Este archivo realiza las transacciones de radicados en Orfeo.
   */
?>

<html>
<head>
  <title>Realizar Transaccion - Orfeo </title>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
  <?php
    include_once $ruta_raiz."/htmlheader.inc.php";
  ?>
</head>

<?php
  /**
    * Inclusion de archivos para utiizar la libreria ADODB
    */
  include_once "$ruta_raiz/include/db/ConnectionHandler.php";
  include("$ruta_raiz/include/tx/Metadatos.php");
  $db = new ConnectionHandler($ruta_raiz);
  $metadatos = new Metadatos($db);
  // $db->conn->debug = true;
  /*
   * Genreamos el encabezado que envia las variable a la paginas siguientes.
   * Por problemas en las sesiones enviamos el usuario.
   * @$encabezado  Incluye las variables que deben enviarse a la singuiente pagina.
   * @$linkPagina  Link en caso de recarga de esta pagina.
   */
  $encabezado = "".session_name()."=".session_id()."&depeBuscada=$depeBuscada&filtroSelect=$filtroSelect&tpAnulacion=$tpAnulacion";

  if(!empty($checkValue)){
    $num = count($checkValue);
    $i = 0;
    while ($i < $num){
      $record_id = key($checkValue);
      $setFiltroSelect .= $record_id ;
      $radicadosSel[] = $record_id;

      if($i<=($num-2))
      $setFiltroSelect .= ",";

      next($checkValue);
      $i++;
    }
    if ($radicadosSel){
      $whereFiltro = " and b.radi_nume_radi in($setFiltroSelect)";
    }
  }

  if(empty($radicadosSel)){
    $whereFiltro = " and b.radi_nume_radi in($selectradicados)";
  }

  if($setFiltroSelect){
    $filtroSelect = $setFiltroSelect;
  }
?>

<body>
<?php
  $txSql = "";

  $tomarNivel = ($chkNivel and $codusuario==1)? 'si' : 'no';

  include "$ruta_raiz/include/tx/Tx.php";

  $rs = new Tx($db);

  foreach($radicadosSel as $rad){
    $radicadosSelText .= $rad. ", ";
    $rutaImagen     = substr($rad,0,4)."/".substr($rad,4,3)."/".$rad.".tif";
    $linkImagenes  .= "<a href='*SERVIDOR_IMAGEN*".$rutaImagen."'>$rad</a> - ";
  }

  include_once("$ruta_raiz/class_control/Param_admin.php");
  $param = Param_admin::getObject($db,'%','ALERT_FUNCTION');

  switch ($codTx){
    case 7:
      $nombTx = "Borrar Informados";
      $observa = "($krd) Tramite conjunto: $observa";
      $radicadosSel = $rs->borrarInformado( $radicadosSel, $krd,$_SESSION['dependencia'],$_SESSION['dependencia'],$_SESSION['codusuario'], $codusuario,$observa,$infConjunto);
      break;
    case 8:
      {
        echo "> $chkConjunto";
        if(is_array($_POST['usCodSelect']))
          while (list(,$var)=each($_POST['usCodSelect'])){
            $depsel8 = split('-',$var);
            $usCodSelect = $depsel8[1];
            $depsel8 = $depsel8[0];
            $nombTx = "Informar Documentos";
            if($_POST["chkConjunto"]=="Si") $infConjunto="1"; else $infConjunto="0";
            echo ">> $infConjunto ";
            $usCodDestino .= $rs->informar( $radicadosSel, $krd,$depsel8,$dependencia,$usCodSelect, $codusuario,$observa,$_SESSION['usua_doc'],'',$infConjunto).", ";
          }
        $usCodDestino = substr($usCodDestino,0,strlen(trim($usCodDestino))-1);
      }
      break;
    case 9:
      $depsel = explode('-',$usCodSelect);
      $usCodSelect = $depsel[1];
      $depsel = $depsel[0];
      $sql = "SELECT COUNT(*) FROM USUARIO u JOIN autm_membresias a on a.autu_id=u.USUA_CODI WHERE	a.autg_id=37 AND USUA_CODI=".$usCodSelect;
      $sqlR = $db->query($sql);
      if($EnviaraV=="VoBo"){
        $codTx=16;
        $carp_codi=11;
        if($param->PARAM_VALOR=="1"){ // COMPRUEBO SI LA FUNCION DE ALERTAS ESTA ACTIVA
          foreach($radicadosSel as $rad){
            $rs->registrarNovedad('NOV_VOBO', $usCodSelect,$rad, $ruta_raiz);
            if($sqlR->fields["COUNT"]!='0'){  // Si el usuario tiene el rol defensor del consumidor se cambian de estado los anexos
                $rs->estadoEnviado($rad);
            } 
          }
        }
      } else {     
        if($sqlR->fields["COUNT"]!='0'){  // Si el usuario tiene el rol defensor del consumidor se cambian de estado los anexos
          foreach($radicadosSel as $rad){
            $rs->estadoEnviado($rad);
          }
        } 
        $codTx=9;
        $carp_codi=0;
	$errorFechVcmt = 0;
	$mensajeErrorFechVcmt = "";
        foreach($radicadosSel as $rad){
	   $carpeta_codigo_tmp = $metadatos->getCarpetaByRadicado($rad);
	   if($carpeta_codigo_tmp!==false){
               $carpeta_codigo=$carpeta_codigo_tmp;
	   }	   
		$sqlValFech = "select count(*) numero from radicado where radi_nume_radi = $rad and fech_vcmto >= now();";
      		$numero = $db->conn->query($sqlValFech)->fields["NUMERO"];
		if ($numero == 0){
			$sqlFech = "Select fech_vcmto vencimiento from radicado where radi_nume_radi = $rad";
			$vencimiento = $db->conn->query($sqlFech)->fields["VENCIMIENTO"];
			if($vencimiento){
				$errorFechVcmt = 1;
				$mensajeErrorFechVcmt .= "No se ha podido reasigar pues el radicado $rad esta vencido<br>";
			}
		}
	}
        if(!is_null($carpeta_codigo)){
    	      $carp_codi=$carpeta_codigo;
        }

      }
      
      if($fechaAgenda){
        $nombTx = "Agendar Documentos, ";
        $txSql = $rs->agendar( $radicadosSel, $krd,$dependencia,$codusuario,$observa, $fechaAgenda,$depsel,$usCodSelect);
      }
      $nombTx .= "Reasignar Documentos ";
	if($errorFechVcmt == 0){
		if(empty($radicadosSel)){
        		$radicadosSel = explode(',',$selectradicados);
      		}

     	 	$usCodDestino = $rs->reasignar( $radicadosSel, $krd,$depsel,$dependencia,$usCodSelect, $codusuario,$tomarNivel, $observa,$codTx,$carp_codi);
	
      		// Seleccion del id de destinatario para este caso
      		$usql = "select id
               			from usuario
               		where depe_codi=$depsel and usua_codi=$usCodSelect";
      		$usIdDest = $db->conn->query($usql)->fields["ID"];
	}
      break;
    case 10:
      $nombTx = "Movimiento a Carpeta $carpetaNombre";
      $okTx = $rs->cambioCarpeta( $radicadosSel, $krd,$carpetaCodigo,$carpetaTipo,$tomarNivel, $observa);
      $depSel = $dependencia;
      $usCodSelect = $codusuario;
      $usCodDestino = $usua_nomb;
      break;
    case 12:
      $nombTx = "Devolucion de Documentos";
      $usCodDestino = $rs->devolver( $radicadosSel, $krd,$dependencia, $codusuario,$tomarNivel, $observa);
	$usCodMail=$usCodDestino['cod_destino'];
	$depeMail=$usCodDestino['depe_destino'];
	$usCodDestino=$usCodDestino['retorno'];
      break;
    case 13:
      $nombTx = "Archivo de Documentos";
      $txSql = $rs->archivar( $radicadosSel, $krd,$dependencia,$codusuario,$observa);
      break;
    case 14:
      $nombTx = "Agendar Documentos";
      $txSql = $rs->agendar( $radicadosSel, $krd,$dependencia,$codusuario,$observa, $fechaAgenda);
      break;
    case 15:
      $nombTx = "Sacar de 'Agendar Documentos'";
      $txSql = $rs->noAgendar( $radicadosSel, $krd,$dependencia,$codusuario,$observa);
      break;
    case 16:
      $nombTx = "Radicados NRR";
      $txSql = $rs->nrr( $radicadosSel, $krd,$dependencia,$codusuario,$observa);
      break;
    case 17:
      $nombTx = "Archivados en Fisico";
      $txSql = $rs->archifisico( $radicadosSel, $krd,$dependencia,$codusuario,$observa);
      break;
    case 18:
      $nombTx = "Cierre por Vencimiento";
      $txSql = $rs->cierre_exp( $expedienteSel, $krd,$dependencia,$codusuario,$observa);
      break;
    case 19:
      $nombTx = "Cierre por asunto Particular";
      $txSql = $rs->cierre_exp( $expedienteSel, $krd,$dependencia,$codusuario,$observa);
      break;
    case 20:
      $nombTx = "Exluir en Fisico";
      $txSql = $rs->excluirfisico( $radicadosSel, $krd,$dependencia,$codusuario,$observa);
      break;

    // Hecho Juan carlos Villalba Villalba 16/03/2013
    // case 62:
    //   $nombTx = "Abrir por asunto Particular";
    //   $txSql = $rs->abrir_exp( $expedienteSel, $krd,$dependencia,$codusuario,$observa);
    //   break;
  }
  if($okTx== -1)  $okTxDesc = " No ";


  // Parte de codigo donde se realiza el cambio de estado automatico al enviar.//
  if ($usIdDest){
    $usql = "select id from usuario where usua_doc='$usua_doc'";
    $usuaInf = $db->conn->query($usql);
    $usuaOriID = $usuaInf->fields["ID"];
    $usql = "select id from usuario where id='$usIdDest'";
    $usuaInf = $db->conn->query($usql);
    $usuaDesID = $usuaInf->fields["ID"];

    $radis = array_keys($checkValue);
    foreach ($radis as $clave => $valor){
      $numrad = $valor;
      $tradRad = substr($numrad,-1);

      include_once "$ruta_raiz/include/tx/Expediente.php";
      $trdExp = new Expediente($db);
      $numExpediente = $trdExp->consulta_exp("$numrad");
      $mrdCodigo     = $trdExp->consultaTipoExpediente("$numExpediente");
      $texp          = $trdExp->codigoTipoExp;
      $codigoFldExp  = $trdExp->codigoFldExp;

      // $texp no viene de ningun lado
      if (!empty($texp)){
        include_once ("$ruta_raiz/include/tx/Flujo.php");
        $objFlujo = new Flujo($db, $texp, $usua_doc);

        $deSql = "select
                    uori.id as usua_id_ori, udes.id,
                    sff.sgd_fars_automatico, sff.sgd_fars_codigo,
                    sff.sgd_trad_codigo,
                    sfex.sgd_fexp_codigo, sfex.sgd_fexp_descrip
                  from
                    sgd_fars_faristas sff
                  inner join sgd_fexp_flujoexpedientes sfex on
                    sff.sgd_fexp_codigofin = sfex.sgd_fexp_codigo
                  inner join autm_membresias amori on
                    sff.autg_grps_ori = amori.autg_id
                  inner join autm_membresias amdes on
                    sff.autg_grps_des = amdes.autg_id
                  inner join usuario udes on
                    amdes.autu_id = udes.id
                  inner join usuario uori on
                    amori.autu_id = uori.id
                  where sff.sgd_fexp_codigoini = $codigoFldExp and uori.id = $usuaOriID";
        $desLst = $db->conn->Execute($deSql);

        while(!$desLst->EOF){
          $arOriId = $desLst->fields["USUA_ID_ORI"];
          $arDesId = $desLst->fields["ID"];
          $autom = $desLst->fields["SGD_FARS_AUTOMATICO"];
          $tradAri = $desLst->fields["SGD_TRAD_CODIGO"];
          $etapa = $desLst->fields["SGD_FEXP_DESCRIP"];
          $nodoSig = $desLst->fields["SGD_FEXP_CODIGO"];
          $aristaUsa = $desLst->fields["SGD_FARS_CODIGO"];

          if($autom == 1 && $arOriId == $usuaOriID && $arDesId == $usuaDesID){
            $modificado = $objFlujo->cambioNodoExpediente($numExpediente, $numrad, $nodoSig, $aristaUsa, 1,"Cambio de Estado Automatico (por cambio de rol).", $texp, $_SESSION['digitosDependencia']);

            $mensaje = "El expediente << $numExpediente >>
                        asociado al radicado: < $valor ><br>
                        se cambio a la etapa: << $etapa >><br>
                        $modificado";

            echo "<hr><div align='center' style='color:red;'><b>$mensaje</b></div><hr>";
          }

          $desLst->MoveNext ();
        }
      }
    }
}
?>

<div id="content" style="opacity: 1; width=80%;">
<div class="well well-sm well-light" style="opacity: 1; width=80%;">
<div class="widget-body" style="opacity: 1; width=80%;">
<div id="wid-id-0" class="jarviswidget jarviswidget-color-orange jarviswidget-sortable" data-widget-editbutton="false" role="widget" style="opacity: 1; width=80%;">
  <header role="heading" style="opacity: 1; width=80%;">
    <span class="widget-icon">
      <h2>Transacciones</h2>
    <span class="jarviswidget-loader">
  </header>

  <form action='enviardatos.php' method=post name=formulario>
    <input type='hidden' name='<?=session_name()?>' value='<?=session_id()?>'>
    <br>
    <table WIDTH=50% class="table table-striped table-bordered table-hover dataTable" id=tb_general align="center">
      <tr>
	<?if($errorFechVcmt == 0){?>
        <td colspan="2" >
          ACCION REQUERIDA <?=$accionCompletada?> <?=$okTxDesc?> COMPLETADA <?=$causaAccion ?>
          <?if ($_POST["codTx"]==17){?>
            <div align="right">
              <a class="btn" href="../CRA.cuerpoarch.php">Continuar</a>
            </div>
          <?}?>
        </td>
	<?}else{?>
	<td colspan="2" style="background-color:red;" align="center"><strong>
          ACCION REQUERIDA <?=$accionCompletada?> <?=$okTxDesc?> INCOMPLETADA <br> <?=$mensajeErrorFechVcmt?></strong>
        </td>
	<?}?>
      </tr>
      <tr>
        <td align="right" height="25" >ACCION REQUERIDA :</td>
        <td width="65%" height="25" ><?=$nombTx?></td>
      </tr>
      <tr>
        <td align="right" height="25" class="titulos2">
          RADICADOS INVOLUCRADOS :
        </td>
        <td width="65%" height="25" class="listado2_no_identa">
          <?=join("<BR> ",$radicadosSel)?>
        </td>
      </tr>
      <tr>
        <td align="right"height="25" >USUARIO DESTINO :</td>
        <td width="65%" height="25" ><?=$usCodDestino?></td>
      </tr>
      <tr>
        <td align="right" height="25" >FECHA Y HORA :</td>
        <td width="65%" height="25" >
          <?=date("m-d-Y  H:i:s")?>
        </td>
      </tr>
      <tr>
        <td align="right" height="25" class="titulos2">USUARIO ORIGEN:</td>
        <td width="65%" height="25" class="listado2_no_identa">
          <?=$usua_nomb?>
        </td>
      </tr>
      <tr>
        <td align="right"  height="25" class="titulos2">DEPENDENCIA ORIGEN:</td>
        <td width="65%" height="25" class="listado2_no_identa">
          <?=$depe_nomb?>
        </td>
      </tr>
      <tr>
        <td class="listado2_no_identa" colspan=2>
          <?php
            $_SESSION["enviarMailMovimientos"];
            if($_SESSION["enviarMailMovimientos"]==1){
              if($codTx==9 || $codTx==8 ){
                if (is_array($_POST['usCodSelect'])){
                  foreach($_POST['usCodSelect'] as $value){
                    $depsel8 = explode('-',$value);
                    $usuaCodiMail = $depsel8[1];
                    $depeCodiMail = $depsel8[0];
                    include "$ruta_raiz/include/mail/mailInformar.php";
                  }
                /*} elseif($codTx==12) {
                    $usuaCodiMail = $usCodMail;
                    $depeCodiMail = $depeMail;
                    include "$ruta_raiz/include/mail/mailInformar.php";
*/
		} 
		else {
                  $depsel8 = explode('-',$_POST['usCodSelect']);
                  $usuaCodiMail = $depsel8[1];
                  $depeCodiMail = $depsel8[0];
                  include "$ruta_raiz/include/mail/mailInformar.php";
                }
              }
            }
          ?>
        </td>
      </tr>
    </table>
  </form>
</div>
</div>
</div>
</div>
</body>
</html>
