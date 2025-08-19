<?
/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
*/
session_start();
$ruta_raiz = ".."; 
if (!$_SESSION['dependencia'])
	header ("Location: $ruta_raiz/cerrar_session.php");

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

include_once    ("$ruta_raiz/include/db/ConnectionHandler.php");
include_once ("$ruta_raiz/adodb/toexport.inc.php");

$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_NUM);

$exps="'{$_GET["numExpe"]}'";
/*
$sql="select count(e.radi_nume_radi)  as Total_Radicados_Entrada
from sgd_exp_expediente e
where e.sgd_exp_numero = $exps and CAST(e.radi_nume_radi AS TEXT) LIKE '%2'";
*/
$sql = "select r.RADI_NUME_RADI, r.RADI_PATH , r.radi_fech_radi
		from radicado r 
		where r.radi_nume_radi in (select e.radi_nume_radi  
								   from sgd_exp_expediente e
								   where e.sgd_exp_numero = $exps and sgd_exp_estado=0) and 
	  	(sgd_eanu_codigo is null or r.sgd_eanu_codigo = '9') and r.RADI_PATH <> 'null'
	  	order by r.radi_fech_radi";
//$db->conn->debug=true;
$rs=$db->conn->Execute($sql);
//echo "sql:" . $sql;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario Expediente</title>
    <style>
        table {
            width: 50%;
            border-collapse: collapse;
            margin: 25px 0;
            font-size: 18px;
            text-align: left;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>


<h2>Inventario expediente <?=$exps?></h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nombre</th>
                <th>Archivo</th>
                <th>Fecha</th>
                <th>Tamaño</th>
                <th>Imagen/Anexo</th>
            </tr>
        </thead>
        <tbody>
            
<?
$n=0;
$tt=0;
while (!$rs->EOF){
	
	$radicado=$rs->fields[0];
	$path=$rs->fields[1];
	$archivo = $ruta_raiz . "/bodega/" . $path;
	$fecha=$rs->fields[2];
	
	if (file_exists($archivo)) {
		$n++;
		$tamano = filesize($archivo);
		$tt+=$tamano;
	    echo "<tr><td>" . $n . "</td><td>" . $radicado . "</td><td>" . $path . "</td><td>" . $fecha . "</td><td>" . $tamano . "</td><td>Imagen</td></tr>";
	    
	    //echo "El tamaño del archivo es: $tamano bytes.";
	} else {
	    //echo "El archivo no existe.";
	}
	

	$sql1="select anex_radi_nume , anex_nomb_archivo , anex_fech_anex , anex_tamano
		   from anexos a
		   where a.anex_radi_nume = '$radicado' and anex_borrado <> 'S' and anex_tamano is not null and 
	  	   (anex_salida <> 1 and anex_nomb_archivo not like '%.docx') ";
	$rs1=$db->conn->Execute($sql1);
	while (!$rs1->EOF){
		$n++;
		$tt+=$rs1->fields[3];
		echo "<tr><td>" . $n . "</td><td>" . $rs1->fields[0] . "</td><td>" . $rs1->fields[1] . "</td><td>" . $rs1->fields[2] . "</td><td>" . $rs1->fields[3] . "</td><td>Anexo</td></tr>";
		//$tt+=$rs->fields[3];
		$rs1->MoveNext();
	}

	$rs->MoveNext();
	
}
?>

        </tbody>
    </table>

 <?

 	echo("<br>Total Archivos:" . $n);
 	echo("<br>Total tamaño expediente:" . $tt/1024/1024 ." Mb");

 ?>
</body>
