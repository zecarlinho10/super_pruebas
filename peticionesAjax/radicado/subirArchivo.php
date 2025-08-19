<?php
session_start();
if (!$_SESSION['dependencia']) header ("Location: ../../cerrar_session.php");

$ruta_raiz='../..';
//Esto carga los datos para realizar la conexion a db
include_once '../mainAjax.php';
function return_bytes($val)
{	$val = trim($val);
	$ultimo = strtolower($val{strlen($val)-1});
	switch($ultimo)
	{	// El modificador 'G' se encuentra disponible desde PHP 5.1.0
		case 'g':	$val *= 1000;
		case 'm':	$val *= 1000;
		case 'k':	$val *= 1000;
	}
	return $val;
}
if(isset($_SESSION['usua_filesize_unlimited']) && $_SESSION['usua_filesize_unlimited'] > 0){
    $maximo_tamano = number_format((return_bytes(ini_get('upload_max_filesize')))/1000000,2);
}else{
    require "$ruta_raiz/config.php";
    $maximo_tamano = $generalUploadMaxFileSize;// Variable establecida en el config.
    if(!isset($maximo_tamano))$maximo_tamano = 5;// Si no se establece la variable dejamos un valor por defecto.
}

$tamanoEnMegas = ($sizeFile)? ($sizeFile/1000000) : 0;
//esto es para validar cargue de archivo en anexos
include_once    ("$ruta_raiz/include/db/ConnectionHandler.php");

$db = new ConnectionHandler($ruta_raiz);
if(isset($sizeFile) && $tamanoEnMegas <= $maximo_tamano){
    if(isset($extFile)){
        $sqlMime="SELECT ANEX_TIPO_EXT FROM ANEXOS_TIPO WHERE ANEX_TIPO_EXT IS NOT NULL AND LEN(ANEX_TIPO_EXT)>0 AND (ANEX_TIPO_EXT IN('$extFile'))";

        $rsTipo=$db->conn->Execute($sqlMime);

        if($rsTipo->EOF){
            echo utf8_encode('El tipo de archivo no est� parametrizado, por favor comun�quese con el administrador.');
        }else{
            echo '1';
        }
    }else{
        echo utf8_encode('El tipo de archivo no est� parametrizado, por favor comun�quese con el administrador.');
    }
    die();
}else{
    echo utf8_encode("Solo se permiten archivos con un tama�o superior a 0kb e inferior al l�mite permitido.");
    die();
}