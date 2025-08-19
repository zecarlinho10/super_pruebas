<?php
/** OrfeoGPL 3.8.2 
 * Es una Version que mantiene Correlibre 
 * @licencia gnu/agpl v 3.0 
 *          Encontrara una copia de la misma en el directorio Instalacion o acceda a ella en : http://www.gnu.org/licenses/agpl-3.0.html
 *
 * ---- NOTA ----
 * La pagina login.php posee un iframe al final que conecta con Correlibre.org
 * y envia informacion para poseer estadisticas de sitios en los cuales es instalado
 * si ud desea informacion Adicional puede enviar un correo a yoapoyo@orfeogpl.org
 * No se envian contraseñas de sus servicios.
 * 
 **
**/

//Nombre de la base de datos de ORFEO
$servicio = "";
//Usuario de conexion con permisos de modificacion y creacion de objetos en la Base de datos.
$usuario = "ARGOGPL";
$contrasena= "FkC9xy3E18."; 
$servidor ="(DESCRIPTION =
    (ADDRESS_LIST =
      (ADDRESS = (PROTOCOL = TCP)(HOST = spt-ora-scan.supertransporte.local)(PORT = 1521))
    )
    (CONNECT_DATA =
      (SERVICE_NAME= VIGIAPRO.supertransporte.local )
    )
  )
";
$db = "VIGIAPRO";
//Tipo de Base de datos. Los valores validos son: postgres, oci8, mssql.
$driver = "oci8po";
 //Variable que indica el ambiente de trabajo, sus valores pueden ser  desarrollo,prueba,orfeo
$ambiente = "desarrollo";


$entidad= "SSPD";
$entidad_largo= 'EMPRESA ANONIMA USUARIA DE ORFEO';	//Variable usada generalmente para los t�tulos en informes.
//Telefono o PBX de la empresa.
$entidad_tel = 123456785 ;
//Direccion de la Empresa.
//Guarda el codigo de la dependencia de salida por defecto al radicar dcto de salida
// 0 = Carpeta salida del radicador	>0 = Redirecciona a la dependencia especificada
//
$esquemaDatabase="VIGIA";
$ruta_raiz="/";
$bodega ="/var/www/html/argogpl/bodega";

?>
