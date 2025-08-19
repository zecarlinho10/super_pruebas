<?php
  foreach ($_GET as $key => $valor)
    ${$key} = $valor;

  foreach ($_POST as $key => $valor)
    ${$key} = $valor;

  /** CONSULTA WEB A CIUDADANOS
    *@autor JAIRO LOSADA - SUPERINTENDENCIA DE SERVICIOS PUBLICOS DOMICILIATIOS - COLOMBIA
    *@version 3.2
    *@fecha 21/10/2005
    *@licencia GPL
    */
  $ruta_raiz = "..";
  $verradicado = $idRadicado;
  $dependencia = 900;
  $codusuario = 300;
  $verrad = $idRadicado;
  $ent = substr($idRadicado,-1);
  error_reporting(7);
  $iTpRad = 10;
  include "$ruta_raiz/ver_datosrad.php";
  include "$ruta_raiz/config.php";
  include "sessionWeb.php";
  /** encriptacion de pagina para inactivar en una Hora
    */

  $llave = date("YmdH") . "$verrad";
  $password =md5($llave);
  $fechah=date("YmdHis");
  // Finaliza Historicos

  $sql_path_img_principal = " select radi_path from radicado where radi_nume_radi=".$verradicado;
  $info_radicado = $db->conn->query($sql_path_img_principal);

  $contenido_archivo_principal = file_get_contents($ruta_raiz.'/bodega/' . $info_radicado->fields["RADI_PATH"] , true);
?>

<html>
<head>
  <title>..:: <?=$entidad_largo ?> - SGDEA - CUIDADANOS ::..</title>
  <meta http-equiv="Content-Type" content="text/html;">

  <script>
    // Muestra las imagenes de los radicados
    function funlinkArchivo(numrad, rutaRaiz){
      var nombreventana = "linkVistArch";
      var url           = rutaRaiz + "/linkArchivo.php?" . session_name() . "=" . session_id() . "&numrad=" . $verrad;
      var ventana       = window.open(url,nombreventana,'scrollbars=1,height=50,width=250');
      //setTimeout(nombreventana.close, 70);
      return;
    }
  </script>

  <script language="JavaScript" type="text/JavaScript">
    function MM_preloadImages() { //v3.0
      var d=document;
      if(d.images) {
        if(!d.MM_p) d.MM_p=new Array();
        var i,j=d.MM_p.length,a=MM_preloadImages.arguments;

        for(i=0; i<a.length; i++) {
          if (a[i].indexOf("#")!=0) {
            d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];
          }
        }
      }
    }

    function Start(URL, WIDTH, HEIGHT) {
      windowprops = "top=0,left=0,location=no,status=no, menubar=no,scrollbars=yes, resizable=yes,width=1020,height=500";
      preview = window.open(URL , "preview", windowprops);
    }
  </script>

  <script src="<?=$ruta_raiz?>/js/jquery.min.js"></script>
  <script src="<?=$ruta_raiz?>/js/hideURL.js"></script>
  <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>

  <style>
    body {
      background-image: linear-gradient(#<?=$colorFondo?>, white 23%);
      background-color: #FFFFFF;
      background-repeat: no-repeat;
      background-attachment: scroll;
      background-size: auto 700px;
    }

    img.logo {
      width: 300px;
      margin: 1em;
      padding: 1em;
    }
  </style>
</head>

<body>
  <form name="form_cerrar"
    action="index_web.php?<?=session_name()."=".session_id()."&fechah=$fechah"?>"
    method="post"
  ></form>

  <?
    include "cabez.php";
  ?>

  <div class="col-sm-12">
    <div class="row">
      <article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
        <table class="table table-bordered smart-form" width="100%" border="0" cellspacing="5" cellpadding="0">
          <tr>
            <td class="titulos2" ALIGN=CENTER >
              INFORMACION DEL DOCUMENTO CON NUMERO DE RADICADO <?=$verrad?>
              <a href='<?php echo "data:application/octect-stream;base64," . trim(base64_encode($contenido_archivo_principal));?>'
                target="blank" style="cursor:pointer"
                download="<?php echo $verradicado.".pdf";?>"
              >
                (Ver Imagen del documento)
              </a>
            </td>
          </tr>
        </table>

        <div class="alert alert-danger alert-dismissible" id="alertError" style="display:none;">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>No se puede conusltar la solicitud, faltan estos campos:</strong><br>
          <div>
            <ol id="mensaje_validacion"></ol>
          </div>
        </div>

        <table class="table table-bordered smart-form" width="100%" border="0" cellspacing="5" cellpadding="0">
          <tr>
            <td>
              <table class="table table-bordered smart-form" width="100%" border="0" cellpadding="0" cellspacing="0" class="borde_tab">
                <tr>
                  <td>
                    <table class="table table-bordered smart-form" width="100%" border="0" cellspacing="5" cellpadding="0">
                      <tr>
                        <td width="40%" class="titulos2">TIPO DOCUMENTO</td>
                        <td class="listado2">
                          <?
                            $isql = "
                                select SGD_TPR_NAME
                                from SGD_TPR_TPDCUMENTO
                                where sgd_tpr_codigo = '$tdoc'
                              ";
                            $rs=$db->query($isql);
                            if  (!$rs->EOF){
                              $tpdoc_nombre = $rs->fields["SGD_TPR_NAME"];
                            }
                          ?>
                          <?=$tpdoc_nombre ?>
                        </td>
                      </tr>
                      <tr>
                        <td width="40%" class="titulos2">FECHA RADICADO</td>
                        <td class="listado2"><?=$radi_fech_radi ?></td>
                      </tr>
                      <tr>
                        <td width="40%" class="titulos2">ASUNTO</td>
                        <td class="listado2"><?=$ra_asun ?></td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td>
             
            <td>
              <table class="table table-bordered smart-form" width="100%" border="0" cellpadding="0" cellspacing="0" class="borde_tab">
                <tr>
                  <td>
                    <table class="table table-bordered smart-form" width="100%" border="0" cellspacing="5" cellpadding="0">
                      <tr>
                        <td width="40%" class="titulos2"><?=$tip3Nombre[1][$ent]?></td>
                        <td class="listado2"><?=$nombret_us1 ?></td>
                      </tr>
                      <tr>
                        <td width="40%" class="titulos2">DIRECCI&Oacute;N </td>
                        <td class="listado2"><?=$direccion_us1 ?></td>
                      </tr>
                      <tr>
                        <td width="40%" class="titulos2">MUN/DPTO</td>
                        <td class="listado2"><?=$muni_nombre_us1."/".$dpto_nombre_us1 ?></td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td>

          </tr>
          <!--
          <tr>
            <td>
              <table class="table table-bordered smart-form" width="100%" border="0" cellpadding="0" cellspacing="0" class="borde_tab">
                <tr>
                  <td>
                    <table class="table table-bordered smart-form" width="100%" border="0" cellspacing="5" cellpadding="0">
                      <tr>
                        <td width="40%" class="titulos2"><?=$tip3Nombre[2][$ent]?></td>
                        <td class="listado2"><?=$nombret_us2 ?></td>
                      </tr>
                      <tr>
                        <td width="40%" class="titulos2">DIRECCI&Oacute;N</td>
                        <td class="listado2"><?=$direccion_us2 ?></td>
                      </tr>
                      <tr>
                        <td width="40%" class="titulos2">MUN/DPTO</td>
                        <td class="listado2"><?=$muni_nombre_us2."/".$dpto_nombre_us2 ?></td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td>
            <td>
              <table class="table table-bordered smart-form" width="100%" border="0" cellpadding="0" cellspacing="0" class="borde_tab">
                <tr>
                  <td>
                    <table class="table table-bordered smart-form" width="100%" border="0" cellspacing="5" cellpadding="0">
                      <tr>
                        <td width="40%" class="titulos2"><?=$tip3Nombre[3][$ent]?></td>
                        <td class="listado2"><?=$nombret_us3 ?></td>
                      </tr>
                      <tr>
                        <td width="40%" class="titulos2">DIRECCI&Oacute;N</td>
                        <td class="listado2"><?=$direccion_us3 ?></td>
                      </tr>
                      <tr>
                        <td width="40%" class="titulos2">MUN/DPTO</td>
                        <td class="listado2"><?=$muni_nombre_us3."/".$dpto_nombre_us3 ?></td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          -->
          <tr>
           <!-- <td>
              <table class="table table-bordered smart-form" width="100%" border="0" cellpadding="0" cellspacing="0" class="borde_tab">
                <tr>
                  <td>
                    <table class="table table-bordered smart-form" width="100%" border="0" cellspacing="5" cellpadding="0">
                      <tr>
                        <td width="40%" class="titulos2">REF/OFICIO/CUENTA INT</td>
                        <td class="listado2"><?=$cuentai?>-</td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td>
            <td>
             --> 
              <table class="table table-bordered smart-form" width="100%" border="0" cellpadding="0" cellspacing="0" class="borde_tab">
                <tr>
                  <td>
                    <table class="table table-bordered smart-form" width="100%" border="0" cellspacing="5" cellpadding="0">
                      <tr>
                        <td width="48%" class="titulo3">ESTADO ACTUAL</td>
                        <?




                        $isql = "
                          select RADI_NUME_SALIDA
                          from anexos a inner join radicado rh on rh.radi_nume_radi=a.radi_nume_salida and 
                          rh.radi_nume_deri = $verrad
                        ";
                      $rsAnexos = $db->query($isql);
                      $radicado_d= "";

                      while(!$rsAnexos->EOF) {
                        $valor = $rsAnexos->fields["RADI_NUME_SALIDA"];
                        if(trim($valor)) {
                          $radicado_d .= trim($valor) .", ";
                        }
                        $rsAnexos->MoveNext();
                      }
                     
                     $radicado_d=substr($radicado_d,0,strlen($radicado_d)-2);
           $isql = "
                  select
                    a.SGD_RENV_FECH,
                    a.DEPE_CODI,
                    a.USUA_DOC,
                    a.RADI_NUME_SAL,
                    a.SGD_RENV_NOMBRE,
                    a.SGD_RENV_DIR,
                    a.SGD_RENV_MPIO,
                    a.SGD_RENV_DEPTO,
                    a.SGD_RENV_PLANILLA,
                    b.DEPE_NOMB,
                    c.SGD_FENV_DESCRIP,
                    a.SGD_RENV_OBSERVA,
                    a.SGD_DEVE_CODIGO,
                    r.RADI_PATH
		  from
                     dependencia b,
                     radicado r,
                     sgd_renv_regenvio a
                     left join sgd_fenv_frmenvio c on a.sgd_fenv_codigo=c.sgd_fenv_codigo 
                    where
                    a.radi_nume_sal in($radicado_d)
                    and a.depe_codi = b.depe_codi
                    and (a.radi_nume_sal = r.radi_nume_radi)
                  order by
                    a.SGD_RENV_FECH desc
                ";
		      $rsEnvio = $db->query($isql);
		     // var_dump($rsEnvio->fields);
                     if($rsEnvio->fields!=null && $rsEnvio->fields!="" && $rsEnvio->fields!=false){
                       $state_notify=true;
                  }

                          if(!$flujo_nombre and $radi_depe_actu==999 && $state_notify) {
                            $flujo_nombre = "Finalizado y Notificado";
                            $flujo=2;
                          }else if($radi_depe_actu==999){
                            $flujo_nombre= "Finalizado";
                            $flujo=2;
                          }else if($state_notify==true){
                              $flujo_nombre="Notificado";
                               $flujo=2;
                          }else if(strlen($radicado_d)>0){ 
                            $flujo_nombre= "En Tramite con Respuesta";
                            $flujo=1;
                          }else {
                            if(!$flujo_nombre)
                              $flujo_nombre = "En Tramite";
                            $flujo=0;
                          }
                        ?>
                        <td class="listado2">
                          <?
                           /*
                            $isql = "
                                select
                                  a.SGD_FLD_CODIGO,
                                  a.SGD_FLD_DESC ,
                                  b.SGD_TPR_TERMINO ,
                                  a.SGD_FLD_IMAGEN ,
                                  a.SGD_FLD_GRUPOWEB
                                from
                                  SGD_FLD_FLUJODOC a,
                                  SGD_TPR_TPDCUMENTO B
                                where
                                  a.sgd_tpr_codigo = b.SGD_TPR_CODIGO
                                  and a.sgd_tpr_codigo = '$tdoc'
                                  and a.sgd_fld_codigo = a.sgd_fld_grupoweb
                                order by
                                  a.SGD_FLD_CODIGO
                              ";
                            $rs=$db->query($isql);
                            $iFld = 0;

                            if(!$rs->EOF) {
                              $flujo = $rs->fields["SGD_TPR_TERMINO"];
                              //$flujo_nombre = $rs->fields["SGD_FLD_DESC"];
                            }
                             */
                            echo $flujo_nombre
                          ?> 
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td colspan="2">
              <table class="table table-bordered smart-form" width="99%" border="0" cellpadding="0" cellspacing="0" class="borde_tab">
                <tr>
                  <td>
                    <?
                       
                     $state_hist=false;
                     $flujo_state=$flujo;
                      include "$ruta_raiz/flujo/flujoGrafico.php";
                     // Finaliza Historicos
                    ?>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td colspan="2">
              <tr>
                <td></td>
              </tr>
            <!-- </table> FIXME: cierre inesperado -->
            </td>
          </tr>
        </table>

        <?
          /*
          $isql = "
              select a.RADI_NUME_SALIDA
              from anexos a
              where a.anex_radi_nume = '$verrad'
            ";
          $rs = $db->query($isql);
          $radicado_d= "";
          while(!$rs->EOF) {
            $valor = $rs->fields["RADI_NUME_SALIDA"];
            if(trim($valor)) {
              $radicado_d .= trim($valor) .", ";
            }
            $rs->MoveNext();
          }
          $radicado_d .= "$verrad";
         */
        ?>
        <!-- </table> FIXME: cierre inesperado -->

        <?
             $isql = "
              select
                r.RA_ASUN,
                r.RADI_FECH_RADI,
                r.RADI_NUME_RADI,
                r.RADI_PATH
              from
                radicado r
              where
                r.radi_nume_radi in($radicado_d)
            ";
          $rs = $db->query($isql);
          $i=1;
          if(!$rs->EOF && $rs!=null){
        ?>
        <!-- <table class="table table-bordered smart-form" >
          <tr><td><p></p></td></tr>
        </table> -->

        <table class="table table-bordered smart-form" width="99%" class="borde_tab" align="center">
          <tr>
            <td height="25" class="titulo1" align="center">DOCUMENTOS ANEXOS</td>
          </tr>
        </table>

        <CENTER> <!-- FIXME: No soportado en HTML5 -->
        <table class="table table-bordered smart-form" width="99%" align="center">
          <tr class="titulo1" align="center">
            <td width=10% height="24">TIPO</td>
            <td width=10% height="24">RADICADO</td>
            <td width=15% height="24">FECHA</td>
            <td width=15% height="24">ASUNTO</td>
            <td width=15% height="24"></td>
          </tr>
          <?
            while(!$rs->EOF) {
              $radEnviado = $rs->fields["RADI_NUME_RADI"];
              switch(substr($radEnviado,-1)) {
                case 1;
                  $tipoDocumentoAnexo = "Salida";
                  break;
                case 2;
                  $tipoDocumentoAnexo = "Entrada";
                  break;
                case 5:
                  $tipoDocumentoAnexo = "Resolucion";
                  break;
              }
              $verImagen = "";
              $radEnviado = $rs->fields["RADI_NUME_RADI"];
              $radFecha = $rs->fields["RADI_FECH_RADI"];
              $radiPath = trim($rs->fields["RADI_PATH"]);
              $ra_asun = $rs->fields["RA_ASUN"];
              $pathImagen = $ruta_raiz."/bodega/$radiPath";
              $pathImagen = str_replace("//","/",$pathImagen);
              $pathImagen = str_replace("\\","/",$pathImagen);
              if(strtoupper(substr($radiPath,-3))=="TIF" || strtoupper(substr($radiPath,-3))=="PDF") {
                $verImagen = "<a href='data:application/octect-stream;base64,".trim(base64_encode($contenido_respuesta_archivo))."' Target='ImagenOrfeo_$radEnviado' download='" .$radEnviado.".pdf'>Ver Imagen</a>";
              }
              $pathImagen = "";
              if($radDev) {
                $imgRadDev = "<img src='$ruta_raiz/imagenes/devueltos.gif' alt='Documento Devuelto por empresa de Mensajeria' title='Documento Devuelto por empresa de Mensajeria'>";
              } else {
                $imgRadDev = "";
              }
              // if($i==1) {  // FIXME: Esto no tiene un cambio de estado siempre es true.
          ?>
          <tr class='listado2'>
            <?
              //   $i=1;
              // }
            ?>
            <td><?=$tipoDocumentoAnexo?></td>
            <td>
              <?=$imgRadDev?>
              <?=$radEnviado?>
            </td>
            <td><?=$rs->fields["RADI_FECH_RADI"]?></td>
            <td><?=$rs->fields["RA_ASUN"] ?></td>
            <td><?=$verImagen?></td>
          </tr>
          <?
                $rs->MoveNext();
              }
            }
          ?>
          </table>  
          <!-- </table> FIXME: cierre inesperado -->
          <tr align="center">
            <td class=borde_tab align="center">
            <?
              $i=1;
              if($rsEnvio!=null && !$rsEnvio->EOF) {
            ?>
                <!-- <table class="table table-bordered smart-form" >
                  <tr><td><br></td></tr>
                </table> -->

                <table class="table table-bordered smart-form" width="99%" class="borde_tab">
                  <tr>
                    <td height="25" class="titulo1" align="center">DATOS DE ENVIOS REALIZADOS</td>
                  </tr>
                </table>

                <table class="table table-bordered smart-form" width="99%" class="borde_tab" align="center">
                  <tr class='titulo1' align="center">
                    <td width=10% height="24">RADICADO</td>
                    <td width=15% height="24">FECHA</td>
                    <td width=15% height="24">DESTINATARIO</td>
                    <td width=15% height="24">DIRECCION</td>
                    <td width=15% height="24">DEPARTAMENTO </td>
                    <td width=15% height="24">MUNICIPIO</td>
                    <td width=15% height="24">TIPO DE ENVIO</td>
                    <td width=5% height="24">No. PLANILLA</td>
                    <td width=15% height="24">OBSERVACIONES</td>
                  </tr>
                  <?
                    while($rsEnvio!=null && !$rsEnvio->EOF) {
                      $radDev = $rsEnvio->fields["SGD_DEVE_CODIGO"];
                      $radEnviado = $rsEnvio->fields["RADI_NUME_SAL"];
                      $radiPath = $rsEnvio->fields["RADI_PATH"];
                      $pathImagen = $ruta_raiz."/bodega/$radiPath";
                      str_replace("//","/",$pathImagen);
                      str_replace("\\","/",$pathImagen);
                      $pathImagen = "";
                      if($radDev) {
                        $imgRadDev = "<img src='$ruta_raiz/imagenes/devueltos.gif' alt='Documento Devuelto por empresa de Mensajeria' title='Documento Devuelto por empresa de Mensajeria'>";
                      } else {
                        $imgRadDev = "";
                      }
                      // if($i==1) {  // FIXME: Esto no tiene un cambio de estado siempre es true.
                  ?>
                  <tr class='listado2'>
                    <?
                      //   $i=1;
                      // }
                    ?>
                    <td>
                      <?=$imgRadDev?>
                      <?=$radEnviado?>
                    </td>
                    <td><?=$rsEnvio->fields["SGD_RENV_FECH"]?></td>
                    <td><?=$rsEnvio->fields["SGD_RENV_NOMBRE"]?></td>
                    <td><?=$rsEnvio->fields["SGD_RENV_DIR"]?></td>
                    <td><?=$rsEnvio->fields["SGD_RENV_DEPTO"]?></td>
                    <td><?=$rsEnvio->fields["SGD_RENV_MPIO"]?></td>
                    <td><?=$rsEnvio->fields["SGD_FENV_DESCRIP"]?></td>
                    <td><?=$rsEnvio->fields["SGD_RENV_PLANILLA"]?></td>
                    <td><?=$rsEnvio->fields["SGD_RENV_OBSERVA"]?></td>
                  </tr>
                  <?
                      $rsEnvio->MoveNext();
                    }
                  ?>
                  <!-- FIXME: Este contenido se quito, dejando el tr vacio -->
                  <!-- <tr class='listado1'>
                    <td TD class="borde_tab" colspan=3>
                      <img src='<?=$ruta_raiz?>/imagenes/devueltos.gif'>
                      Documento Devuelto por empresa de Mensajeria
                    </td>
                  </tr> -->
              <?
                } else {
              ?>
                  <tr>
                    <td colspan="10"></td>
                  </tr>
              <?
                }
              ?>
                </table>
            </td>
          </tr>
        </table>
        </CENTER>
      </article>
    </div>
  </div>

  <!--script>
    let reCAPTCHA_site_key = <?php echo json_encode($reCAPTCHA_site_key); ?>;
  </script>
  <script src="https://www.google.com/recaptcha/api.js?render=<?=$reCAPTCHA_site_key?>"></script>
  <script>
    grecaptcha.ready(function() {
      grecaptcha.execute(reCAPTCHA_site_key, {
        action: 'formVentanilla'
      })
      .then(function(token) {
        $('#g-recaptcha-response').val(token);
        $.post( "./validarRecaptcha.php", { grecaptcharesponse: token})
         .done(function( data ) {
            data = $.parseJSON(data);
            //console.log(data);
            if (data.success) {
                $('#captcha_valido').val(data.action);
            } else {
              mensajeError("<li>El captcha es incorrecto</li>");
            }
          })
         .fail(function() {
            mensajeError("<li>El captcha es incorrecto</li>");
          });
      });
    });
  </script-->
</body>
</html>
