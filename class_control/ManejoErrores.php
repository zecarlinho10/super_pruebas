<?php
/**
 * Clase para el manejo de los correos certificados por GSE
 */
error_reporting(E_ALL);

class ManejoErrores{
  private $db; // Instancia de base de datos.
  private $errOrigen; // Origen de la fuente del error, de preferencia usar:
                      // donde se incluye | donde se ejecuta
                      // basename( $_SERVER['SCRIPT_NAME'] ).' | '.basename( __FILE__ )
  private $rutaRaiz; // Ruta raiz de la aplicacion.

  /**
   * Constructor de la clase
   * @param [Object] $db        Instancia de base de datos.
   * @param [String] $errOrigen Origen de la fuente del error.
   * @param [String] $rutaRaiz  Ruta raiz de la aplicacion.
   */
  public function __construct($db, $errOrigen, $rutaRaiz){
    $this->db = $db;
    $this->errOrigen = $errOrigen;
    $this->rutaRaiz = $rutaRaiz;
  }

  /**
   * Funcion encargada de agregar un nuevo error en la tabla error_codigos
   * @param  [String] $tipo_alrt_sh   Abreviación del tipo de alerta.
   * @param  [String] $modulo_alrt    Abreviación del modulo al que pertenece.
   * @param  [String] $desc_corta_err Descrupción corta del error.
   * @param  [String] $desc_larga_err Descripción Larga del error.
   * @param  [bool]   $histo_alrt     Determina si se guarda o no en el ehistorico de errores
   * @return [Array]                  Valores del error creado.
   */
  function crearError ($tipo_alrt_sh, $modulo_alrt, $desc_corta_err, $desc_larga_err, $histo_alrt = 'false'){
    // $this->db->conn->debug = true;
    $cons_err = $this->consecutivoError($modulo_alrt);

    $codigo_error = "$tipo_alrt_sh-$modulo_alrt-$cons_err";

    switch ($tipo_alrt_sh) {
      case "Err":
        $tipo_alrt = 'danger';
        break;
      case "Adv":
        $tipo_alrt = 'warning';
        break;
      case "Inf":
        $tipo_alrt = 'info';
        break;
      case "TOK":
        $tipo_alrt = 'success';
    }

    $desc_corta_err = htmlspecialchars($desc_corta_err, ENT_QUOTES);
    $desc_larga_err = htmlspecialchars($desc_larga_err, ENT_QUOTES);

    $query = $this->db->conn->prepare(
      'insert into error_codigos (codigo_error, tipo_alrt, desc_corta_err, desc_larga_err, histo_alrt) values(?, ?, ?, ?, ?) returning codigo_error'
    );
    $resp = $this->db->conn->Execute(
        $query,
        array( $codigo_error,
               $tipo_alrt,
               $desc_corta_err,
               $desc_larga_err,
               $histo_alrt
        )
    );

    // $this->db->conn->debug = false;

    if(!empty($resp->fields)){
      return array( $codigo_error,
             $tipo_alrt,
             $desc_corta_err = htmlspecialchars_decode($desc_corta_err),
             $desc_larga_err = htmlspecialchars_decode($desc_larga_err)
      );
    }

    return array($this->db->conn->errorMsg());
  }

  /**
   * Funcion encargada de editar un error
   * @param  [String] $codigo_error   Codigo del error a editar
   * @param  [String] $desc_corta_err Descrupción corta del error.
   * @param  [String] $desc_larga_err Descripción Larga del error.
   * @param  [bool]   $histo_alrt     Determina si se guarda o no en el ehistorico de errores
   * @return [Array]                  Valores del error editado.
   */
  function editaError ($codigo_error, $desc_corta_err, $desc_larga_err, $histo_alrt){
    // $this->db->conn->debug = true;

    $desc_corta_err = htmlspecialchars($desc_corta_err, ENT_QUOTES);
    $desc_larga_err = htmlspecialchars($desc_larga_err, ENT_QUOTES);

    $query = $this->db->conn->prepare(
      'update error_codigos set desc_corta_err=?, desc_larga_err=?, histo_alrt=? where codigo_error=? returning codigo_error'
    );

    $resp = $this->db->conn->Execute(
        $query,
        array( $desc_corta_err,
               $desc_larga_err,
               $histo_alrt,
               $codigo_error
        )
    );

    // $this->db->conn->debug = false;

    if(!empty($resp->fields)){
      switch (substr($codigo_error,0,3)){
        case "Err":
          $tipo_alrt = 'danger';
          break;
        case "Adv":
          $tipo_alrt = 'warning';
          break;
        case "Inf":
          $tipo_alrt = 'info';
          break;
        case "TOK":
          $tipo_alrt = 'success';
      }

      return array( $codigo_error,
             $tipo_alrt,
             $desc_corta_err = htmlspecialchars_decode($desc_corta_err),
             $desc_larga_err = htmlspecialchars_decode($desc_larga_err)
      );
    }

    return array($this->db->conn->errorMsg());
  }

  /**
   * Función que busca el consecutivo del error.
   * @param  [String] $modulo_alrt Abreviación del modulo a buscar
   * @return [String]              Consecutivo a usar 3 digitos 000-999.
   */
  function consecutivoError ($modulo_alrt){
    // $this->db->conn->debug = true;
    $query = $this->db->conn->prepare('select codigo_error from error_codigos where codigo_error ~~* ? order by substring(codigo_error::text, 5) desc limit 1');
    $result = $this->db->conn->Execute($query, array('%-'.$modulo_alrt.'-%'));

    $lastInsert = $result->fields['CODIGO_ERROR'];
    $cons = end(explode("-", $lastInsert)) + 1;
    $cons = str_pad($cons, 3, "0", STR_PAD_LEFT);

    // $this->db->conn->debug = false;
    return $cons;
  }

  /**
   * Función encargada de generar un Html para presenatr el error al usuario
   * almacena el error reportado en la tabla histo_errores, para llevar el historico
   *
   * @param  [String]  $cod_err               Código del error en la tabla error_codigos
   * @param  [String]  $error_info_adicional  Información adicional para el error
   * @return [String]                         Html con el div para presentar el error
   */
  function errorFormateado($cod_err, $error_info_adicional = null){
    // $this->db->conn->debug = true;
    // Determina si se reproduce el sonido al cargar la alerta.
    $playAlertSound = (isset($_SESSION["usua_play_sound"])) ? $_SESSION["usua_play_sound"] : 't';

    // Determina el sonido a reproducir en la alerta.
    $nameAlertSound = (isset($_SESSION["usua_sound"])) ? $_SESSION["usua_sound"] : "service-bell_daniel_simion.mp3";

    $query = $this->db->conn->prepare('select * from error_codigos where codigo_error ~~* ?');
    $result = $this->db->conn->Execute($query, array($cod_err));
    $histo_alrt = false;

    // Genera el HTML para reproducir la alerta sonora
    if ($playAlertSound == 't') {
      $soundPath = "$this->rutaRaiz/assets/sounds/$nameAlertSound";
      $alertSound = "<audio autoplay src=\"$soundPath\" type=\"audio/ogg\"></audio>";
    } else {
      $alertSound = ' ';
    }

    if (!$result->EOF) { // El código del error esta en la tabla error_codigos
      $codigo_error = $result->fields['CODIGO_ERROR'];
      $tipo_alrt = $result->fields['TIPO_ALRT'];
      $desc_corta_err = htmlspecialchars_decode($result->fields['DESC_CORTA_ERR']);
      $desc_larga_err = htmlspecialchars_decode($result->fields['DESC_LARGA_ERR']);
      $histo_alrt = $result->fields['HISTO_ALRT'];

      // Se genera el mensaje para el usuario
      $mensaje_error = "
        <div class=\"alert alert-$tipo_alrt alert-dismissible\" role=\"alert\">
          $alertSound
          <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"Close\"><span aria-hidden=\"true\">&times;</span></button>
          <h4 class=\"alert-heading\">$codigo_error!</h4>
          <p>$desc_corta_err</p>
          <p>$desc_larga_err</p>
      ";
    } else { // El código del error no esta en la tabla error_codigos
      $mensaje_error = "
        <div class=\"alert alert-danger alert-dismissible\" role=\"alert\">
          $alertSound
          <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"Close\"><span aria-hidden=\"true\">&times;</span></button>
          <h4 class=\"alert-heading\">$cod_err!</h4>
          <p>El error: <b>$cod_err</b>, no es identificado en el sistema.</p>
      ";
    }

    // Si existe información adicional para agregar al error.
    $mensaje_error .= $error_info_adicional ? "
        <p class=\"text-right\">
          <button data-toggle=\"collapse\" data-target=\"#errgen\" type=\"button\" class=\"btn btn-$tipo_alrt\">
            <i class=\"fa fa-info-circle\"></i>
          </button>
        </p>
        <div id=\"errgen\" class=\"collapse\">
          <hr>
          $error_info_adicional
        </div>
      </div>
    " : '</div>';

    if ($histo_alrt == 't') {
      // Datos de interes del servidor y la sesión.
      $http_user_agent = htmlspecialchars($_SERVER["HTTP_USER_AGENT"], ENT_QUOTES);
      $remote_addr = empty($_SERVER["REMOTE_ADDR"]) ? "Desconocida" : htmlspecialchars($_SERVER["REMOTE_ADDR"], ENT_QUOTES);
      $krd = htmlspecialchars($_SESSION["krd"], ENT_QUOTES);
      $dependencia = htmlspecialchars($_SESSION["dependencia"], ENT_QUOTES);
      $usua_doc = htmlspecialchars($_SESSION["usua_doc"], ENT_QUOTES);
      $codusuario = htmlspecialchars($_SESSION["codusuario"], ENT_QUOTES);
      $nombUser = htmlspecialchars($_SESSION["usua_nomb"], ENT_QUOTES);
      $data = [
        "http_user_agent" => $http_user_agent,
        "remote_addr" => $remote_addr,
        "krd" => $krd,
        "dependencia" => $dependencia,
        "usua_doc" => $usua_doc,
        "codusuario" => $codusuario,
        "nombUser" => $nombUser
      ];

      $jsonMetadatos = json_encode($data);

      $error_info_adicional = htmlspecialchars($error_info_adicional, ENT_QUOTES);
      $mensaje_error = htmlspecialchars($mensaje_error, ENT_QUOTES);

      // Se guarda el error en el historico
      $query = $this->db->conn->prepare(
        'insert into histo_errores (codigo_error, fecha_error, origen_error, error_info_adicional, metadatos, mensaje_error) values(?, now(), ?, ?, ?, ?)'
      );
      $this->db->conn->Execute(
          $query,
          array( $cod_err,
                 $this->errOrigen,
                 $error_info_adicional,
                 $jsonMetadatos,
                 $mensaje_error
          )
      );
      $mensaje_error = htmlspecialchars_decode($mensaje_error);
    }
    // $this->db->conn->debug = false;
    return $mensaje_error;
  }

  /**
   * Función para obtener el listado de los errores
   * @param  [String] $codigo_error Codigo de error para filtrar
   * @return [Object]               Objeto con los errores
   */
  function obtenerErrores ($codigo_error = null){
    $query = $this->db->conn->prepare(
      'select * from error_codigos order by substring(codigo_error::text, 5)'
    );
    $resp = $this->db->conn->Execute($query);

    return $resp;
  }
}
?>
