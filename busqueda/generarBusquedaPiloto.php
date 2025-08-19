<?
//error_reporting(E_ALL);
//ini_set('display_errors','1');
session_start();
$ruta_raiz = ".."; 
if (!$_SESSION['dependencia'])
	header ("Location: $ruta_raiz/cerrar_session.php");

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

include_once    ("$ruta_raiz/include/db/ConnectionHandler.php");
include_once ("$ruta_raiz/adodb/toexport.inc.php");
include_once "$ruta_raiz/tx/diasHabiles.php";

$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_NUM);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);



$Dha = new FechaHabil($db);
$sql="{$_POST["sql"]}";

//$db->conn->debug=true;
header("Content-Type: application/vnd.ms-excel;charset=utf-8");
header("Content-Disposition: attachment; filename=consultaClasica.xls");
$rs=$db->conn->GetArray($sql);
$xls = "<table>
	<thead>
  		<tr>
    			<th>Radicado</th>
    			<th>Fecha Radicacion</th>
    			<th>Expediente</th>
    			<th>Asunto</th>
    			<th>Cuenta Interna</th>
    			<th>Tipo De Documento</th>
    			<th>Tipo</th>
    			<th>Numero De Paginas</th>
    			<th>Direccion De Contacto</th>
    			<th>Telefono De Contacto</th>
    			<th>Mail De Contacto</th>
    			<th>No. de Folios</th>
    			<th>Dignatario</th>
    			<th>Nombre</th>
    			<th>Documento</th>
    			<th>Usuario Actual</th>
    			<th>Dependencia Actual</th>
    			<th>Usuario Anterior</th>
    			<th>Pais</th>
    			<th>Dias Restantes</th>
    			<th>Informacion Digitalizacion</th>
    			<th>Apoderado</th>
    			<th>Demandante</th>
  		</tr>
	</thead>
	<tbody>";
foreach($rs as $k => $v){
	$fldRADI_NUME_RADI         = $v['RADI_NUME_RADI'];
        $fldRADI_FECH_RADI         = $v['RADI_FECH_RADI'];
        $fldsSGD_EXP_SUBEXPEDIENTE = $v['SGD_EXP_NUMERO'];
        $fldASUNTO           = $v['RA_ASUN'];
        $fldTIPO_DOC         = $v['SGD_TPR_NAME'];
        $fldNUME_HOJAS       = $v['RADI_NUME_HOJA'];
        $fldRADI_PATH        = $v['RADI_PATH'];
        $fldDIRECCION_C      = $v['SGD_DIR_DIRECCION'];
        $fldDIGNATARIO       = $v['SGD_DIR_NOMBRE'];
        $fldAPELLIDO         = $v['SGD_DIR_APELLIDO'];
        $fldTELEFONO_C       = $v['SGD_DIR_TELEFONO'];
        $fldMAIL_C           = $v['SGD_DIR_MAIL'];
        $fldNOMBRE           = $v['SGD_DIR_NOMREMDES'];
        $fldCEDULA           = $v['SGD_DIR_DOC'];
        $fldCUENTAINTERNA    = $v['RADI_CUENTAI'];
        $aRADI_DEPE_ACTU     = $v['RADI_DEPE_ACTU'];
        $aRADI_USUA_ACTU     = $v['RADI_USUA_ACTU'];
        $fldUSUA_ANTE        = $v['RADI_USU_ANTE'];
        $fldNUM_FOLIOS       = $v['RADI_NUME_FOLIO'];
        $fldINFO_DIGI        = $v['INFO_DIGITALIZADA'];
        $fldPAIS             = $v['RADI_PAIS'];
        $FECHA_VCMTO         = $v['FECHA_VCMTO'];
        $tipoReg             = $v['SGD_TRD_CODIGO'];
        $nivelRadicado       = $v['CODI_NIVEL'];
        $seguridadRadicado   = $v['SGD_SPUB_CODIGO'];
        $seguridadExpediente = $v['SGD_EXP_PRIVADO'];
        $fldDato001          = $v['RADI_DATO_001'];
        $fldDato002          = $v['RADI_DATO_002'];

        if ($tipoReg == 1) {
            $tipoRegDesc = "Ciudadano";
        }
        if ($tipoReg == 2) {
            $tipoRegDesc = "Empresa";
        }
        if ($tipoReg == 3) {
            $tipoRegDesc = "Entidad";
        }
        if ($tipoReg == 4) {
            $tipoRegDesc = "Funcionario";
        }
//-------------------------------
// Busquedas Anidadas
//-------------------------------
        $queryDep = "select DEPE_NOMB from dependencia where DEPE_CODI=$aRADI_DEPE_ACTU";
	$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
        $rs2 = $db->query($queryDep);
        $fldDEPE_ACTU = $rs2->fields['DEPE_NOMB'];
        $queryUs = "select USUA_NOMB from USUARIO where DEPE_CODI=$aRADI_DEPE_ACTU and USUA_CODI=$aRADI_USUA_ACTU ";
        $rs3 = $db->query($queryUs);
        $fldUSUA_ACTU  = $rs3->fields['USUA_NOMB'];
        $db->conn->SetFetchMode(ADODB_FETCH_NUM);
        if (strlen($ps_SGD_EXP_SUBEXPEDIENTE) == 0) {
        	$consultaExpediente = "SELECT exp.SGD_EXP_NUMERO, sexp.sgd_exp_privado  , u.usua_doc DOC_RESPONSABLE, u.DEPE_CODI DEPE_RESPONSABLE
                     FROM SGD_EXP_EXPEDIENTE exp,
                        sgd_sexp_secexpedientes sexp left join usuario u
                           on sexp.usua_doc_responsable=u.usua_doc
                     WHERE
          		exp.sgd_exp_estado != 2 and
                      exp.radi_nume_radi= $fldRADI_NUME_RADI
                      AND exp.sgd_exp_numero=sexp.sgd_exp_numero
                      AND exp.sgd_exp_fech=(SELECT MIN(exp2.SGD_EXP_FECH) as minFech from sgd_exp_expediente exp2 where exp2.radi_nume_radi= $fldRADI_NUME_RADI)";
            	$rsE = $db->query($consultaExpediente);
	        $fldsSGD_EXP_SUBEXPEDIENTE = $rsE->fields["SGD_EXP_NUMERO"];
        	$fldsSGD_EXP_PRIVADO = $rsE->fields["SGD_EXP_PRIVADO"];
            	$depeResponsable = $rsE->fields["DEPE_RESPONSABLE"];
            	$docResponsable = $rsE->fields["DOC_RESPONSABLE"];
              	$imgExp = "";
	}
	$xls .= "<td>$fldRADI_NUME_RADI</td>
  		<td>$fldRADI_FECH_RADI</td>
    		<td>$fldsSGD_EXP_SUBEXPEDIENTE</td>
    		<td>$fldASUNTO</td>
    		<td>$fldCUENTAINTERNA</td>
    		<td>$fldTIPO_DOC</td>
    		<td>$tipoRegDesc</td>
    		<td>$fldNUME_HOJAS</td>
    		<td>$fldDIRECCION_C</td>
    		<td>$fldTELEFONO_C</td>
    		<td>$fldMAIL_C</td>
    		<td>$fldNUM_FOLIOS</td>
    		<td>$fldDIGNATARIO</td>
    		<td>$fldNOMBRE</td>
    		<td>$fldCEDULA</td>
    		<td>$fldUSUA_ACTU</td>
    		<td>$fldDEPE_ACTU</td>
    		<td>$fldUSUA_ANTE</td>
        	<td>$fldPAIS</td>";
	$diasrestantes =  $Dha->getDiasRestantes($fldRADI_NUME_RADI, $FECHA_VCMTO, $fldTIPO_DOC);
    	$xls .= "<td>$diasrestantes</td>
     		<td>$fldINFO_DIGI</td>
      		<td>$fldDato001</td>
        	<td>$fldDato002</td>
    	</tr>";
 
}


$xls .= "	</tbody>
	</table>";
echo "<pre>$xls";
?>
