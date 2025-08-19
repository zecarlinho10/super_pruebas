<?php
  session_start();
  /**
   * Modulo de consulta Web para atencion a Ciudadanos.
   * @autor Sebastian Ortiz
   * @fecha 2012/06
   *
   */
  $ruta_raiz = "..";
  include ("$ruta_raiz/config.php");
  $lonVerificacion = 5;
  foreach ($_GET as $key => $valor)   ${$key} = $valor;
  foreach ($_POST as $key => $valor)   ${$key} = $valor;

  define('ADODB_ASSOC_CASE', 1);

  $ADODB_COUNTRECS = false;
  require_once("$ruta_raiz/include/db/ConnectionHandler.php");
  $db = new ConnectionHandler($ruta_raiz);
  $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

  //Revisar si se envio el formulario
  if(isset($numeroRadicado) && isset($codigoverificacion)){
    $fechah = date("dmy") . "_" . time("hms");
    $usua_nuevo=3;
    if ($numeroRadicado)
    {
      $numeroRadicado = str_replace("-","",$numeroRadicado);
      $numeroRadicado = str_replace("_","",$numeroRadicado);
      $numeroRadicado = str_replace(".","",$numeroRadicado);
      $numeroRadicado = str_replace(",","",$numeroRadicado);
      $numeroRadicado = str_replace(" ","",$numeroRadicado);

      include "$ruta_raiz/include/tx/ConsultaRad.php";
      $ConsultaRad = new ConsultaRad($db);
      $idWeb = $ConsultaRad->idRadicadoConCodigoVerificacion($numeroRadicado, $codigoverificacion);
      echo $idWeb;
      if($numeroRadicado==$idWeb and substr($numeroRadicado,-1)=='2' && $_POST["captcha_valido"] == "formVentanilla")
      {
        $ValidacionWeb="Si";
        $idRadicado = $idWeb;
        $krd = "usWeb";
        $datosEnvio = "$fechah";
        $ulrPrincipal = "Location: principal.php?fechah=$datosEnvio&pasar=no&verdatos=no&idRadicado=$numeroRadicado&estadosTot=".md5(date('Ymd'));
        header($ulrPrincipal);
      }
      else
      {
        $ValidacionWeb="No";
        $mensaje = '<div class="alert alert-danger alert-dismissible" id="alertError">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <strong>No se puede enviar solicitud, faltan estos campos:</strong><br>
        <div>
          <ol id="mensaje_validacion">
          <li>El numero de radicado digitado no existe, el codigo de verificacion no corresponde o esta mal escrito o la imagen de verificacion no fue bien digitada.  Por favor corrijalo e intente de nuevo.</li>
          </ol>
        </div>
        </div>';
      }
    }
  }
?>

<!DOCTYPE html>
<!--[if IE 8]> <html class="no-js lt-ie9" lang="en" > <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js" lang="en"><!--<![endif]-->
<head>
  <meta http-equiv="content-type" content="text/html; charset=UTF-8">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="SIIM2">
  <meta name="keywords" content="">
  <?php $icono = $entidad."."; ?>
  <link rel="shortcut icon" href="<?=$ruta_raiz?>/img/<?=$icono?>favicon.png">

  <title>..:: <?=$entidad?> ::..</title>
  <!-- Bootstrap core CSS -->
  <link href="<?=$ruta_raiz?>/estilos/bootstrap.css" rel="stylesheet">

  <!-- CSS -->
  <link rel="stylesheet" href="css/structure2.css" type="text/css" />
  <link rel="stylesheet" href="css/form.css" type="text/css" />

  <!-- Custom styles for this template -->
  <link href="<?=$ruta_raiz?>/estilos/CRA.login.css" rel="stylesheet">
  <!-- JavaScript -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

  <!--funciones-->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/1000hz-bootstrap-validator/0.11.5/validator.min.js"></script>

  <!-- Google reCAPTCHA v3 -->

  <script src="https://www.google.com/recaptcha/api.js?render=<?=$reCAPTCHA_site_key?>"></script>

  <script>
    let reCAPTCHA_site_key = <?php echo json_encode($reCAPTCHA_site_key); ?>;
  </script>
  <script type="text/javascript" src="js/orfeo.js"></script>

  <style>
    img {
      margin: 1em;
      padding: 1em;
    }
    .logo {
      width: 300px;
    }
    .referencia {
      width: 178px;
    }

    .recuadro {
      background-image: linear-gradient(#<?=$colorFondo?>, white 23%);
      background-color: #FFFFFF;
      background-repeat: no-repeat;
      background-size: auto 700px;
    }
  </style>
</head>

<body>
  <?php
    if (isset($mensaje)) {
      echo $mensaje;
      return $mensaje;
    }
  ?>
  <!-- start Login box -->
  <div class="container" id="login-block2">
    <div class="row">
      <div class="col-sm-6 col-md-4 col-sm-offset-3 col-md-offset-4 col-lg-12">
        <div class="login-box clearfix animated flipInY recuadro">
          <img class="logo" src="<?=$ruta_raiz?>/img/logo_<?=$entidad?>.png">

          <div class="login-form">
            <div class="alert alert-error hide">
              <button type="button" class="close" data-dismiss="alert">×</button>
              <h4>Error!</h4>
              Los datos suministrados no son correctos.
            </div>

            <form id="consultaweb" action= "<?=$_SERVER['PHP_SELF']?>"
              name="consultaweb" enctype="multipart/form-data"
              method="post" autocomplete="on"
            >
              <input id="numeroRadicado"
                placeholder="N&uacute;mero de Radicado (s&oacute;lo n&uacute;meros)"
                required="" name="numeroRadicado" type="text"
                class="field text small" value="<?=$idRadicado?>"
                maxlength="<?=$lonRadicado?>" tabindex="1"
                onkeypress="return alpha(event,numbers)"
              />

              <input id="codigoverificacion"
                placeholder="C&oacute;digo verificaci&oacute;n radicado"
                required="" name="codigoverificacion" type="text"
                class="field text small" value="<?=$idToken?>"
                maxlength="<?=$lonVerificacion?>" tabindex="2"
                onkeypress="return alpha(event,numbers+letters)"
              />

              <input type="hidden" id="g-recaptcha-response" name="g-recaptcha-response">
              <input type="hidden" id="captcha_valido" name="captcha_valido">

              <button id="saveForm" type="submit" class="btn btn-login"
                onclick="return validar_formulario();"
              > Entrar
              </button>
            </form>
          </div>

          <div>
            <img class="referencia" src="<?=$ruta_raiz?>/imagenes/ForWebRad.png">
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer class="container">
    <p id="footer-text"><small></small></p>
  </footer>
</body>
</html>
