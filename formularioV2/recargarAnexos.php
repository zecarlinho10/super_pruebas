<?php
define('ADODB_ASSOC_CASE', 1);

$ruta_raiz = "..";
$ADODB_COUNTRECS = false;
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once("$ruta_raiz/include/db/ConnectionHandler.php");
include "$ruta_raiz/config.php";
$db   = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
//$db->conn->debug = true;

$ano_radicados = trim($_GET['year']);
$carpeta_carga = "$ruta_raiz/bodega/" . $ano_radicados . "/" . $depeRadicaFormularioWeb . "/docs/";

if (!is_dir($carpeta_carga)) {
    echo "No existe el directorio $carpeta_carga ";
    exit;
}

$directorio = "../bodega/tmp/";
$directorio_escaneo = opendir($directorio);
   
while ($file = readdir($directorio_escaneo)) {
    if ($file != '..' && $file != '.' && !is_dir($directorio_escaneo.'/'.$file) 
        && substr( $file, 0, 5 ) == "anex_")
    {
        $info_archivo = array(
            "nombre_archivo" => $file,
            "hash" => sha1_file($directorio.'/'.$file),
        );
        $archivos_cargados[] = $info_archivo;
    }
}

$sql = " select anex_radi_nume, anex_codigo, anex_nomb_archivo, anex_hash
        from anexos 
        where anex_radi_nume::text like '".$ano_radicados."".$depeRadicaFormularioWeb."%' 
        and anex_radi_nume::text like '%2' order by 1 desc";

$dt_anexos = $db->conn->query($sql);

while (!$dt_anexos->EOF) {

    if (!file_exists($carpeta_carga . $dt_anexos->fields["ANEX_NOMB_ARCHIVO"])) {
        $anexos_sin_imagen[] = $dt_anexos->fields;
        $busqueda_archivos_tmp = array_search($dt_anexos->fields["ANEX_HASH"], array_column($archivos_cargados, 'hash'));
        if ( $busqueda_archivos_tmp !== false) {
            if(rename($directorio . $archivos_cargados[$busqueda_archivos_tmp]["nombre_archivo"],
                $carpeta_carga . $dt_anexos->fields["ANEX_NOMB_ARCHIVO"])) {
                echo "<div class='alert alert-success' role='alert'>
                Archivo ". $dt_anexos->fields["ANEX_NOMB_ARCHIVO"] . " del Radicado " . $dt_anexos->fields["ANEX_RADI_NUME"] . " Recuperado con Exito
              </div>";
            } else {
                echo "<div class='alert alert-danger' role='alert'>
                Archivo ". $dt_anexos->fields["ANEX_NOMB_ARCHIVO"] . " del Radicado " . $dt_anexos->fields["ANEX_RADI_NUME"] . " No se ha recuperado con exito
              </div>";
            }
        }
    }

    $dt_anexos->MoveNext();
}


echo '
<html>
<head>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>
<body>

<h3>Radicados con anexos para recuperar</h3>';
echo '<table class="table">
<thead>
  <tr>
    <th scope="col">Radicado Padre</th>
    <th scope="col">Codigo Anexo</th>
    <th scope="col">Nombre Archivo Orfeo</th>
    <th scope="col">Hash Anexo</th>
  </tr>
</thead>
<tbody>';

foreach ($anexos_sin_imagen as $var=>$val) {
 echo "<tr>
      <th scope='row'>".$val["ANEX_RADI_NUME"]."</th>
      <td>".$val["ANEX_CODIGO"]."</td>
      <td>".$val["ANEX_NOMB_ARCHIVO"]."</td>
      <td>".$val["ANEX_HASH"]."</td>
    </tr>";
}

echo '</tbody>
</table>
</body>
</html>';


?>