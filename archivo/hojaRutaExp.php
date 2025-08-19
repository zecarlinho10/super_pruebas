<?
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
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

$exps="'{$_GET["numExpe"]}'";

$sqlExp = "	select 	s.sgd_exp_numero numero,
			s.sgd_sbrd_codigo || '-' || sr.sgd_srd_descrip || ' / ' || s.sgd_sbrd_codigo || '-' || sbr.sgd_sbrd_descrip tipoExp,
			s.depe_codi || '-' || d.depe_nomb dependencia,
			upper(s.sgd_sexp_parexp1) titulo 
		from 	sgd_sexp_secexpedientes s 
		inner join sgd_srd_seriesrd sr
			on (sr.sgd_srd_codigo = s.sgd_srd_codigo)
		inner join sgd_sbrd_subserierd sbr
			on (sbr.sgd_srd_codigo = s.sgd_srd_codigo
			and sbr.sgd_sbrd_codigo = s.sgd_sbrd_codigo)
		inner join dependencia d 
			on (d.depe_codi = s.depe_codi)
	where 	s.sgd_exp_numero = $exps;";
$rsExp=$db->conn->GetArray($sqlExp);

$sticker="<img src='$ruta_raiz/img/SUPERTRANSPORTE.sticker.png'/>";

$sql="	select	s.sgd_exp_numero as numExpediente, 
  		e.radi_nume_radi as numRadicado, 
  		to_char(r.radi_fech_radi,'DD-MM-YYYY HH12:MI:SS') as fechaRadicado,
		dir.sgd_dir_nomremdes remitente,
  		to_char(e.sgd_exp_fech, 'DD-MM-YYYY HH12:MI:SS') as fechaInclusion,
  		r.ra_asun as asuRadicado,
  		a.anex_desc as descAnexos,
  		r.radi_nume_folio as numFolios
	from  	sgd_sexp_secexpedientes s 
	inner join sgd_exp_expediente e 
		on (s.sgd_exp_numero=e.sgd_exp_numero)
	left join radicado r 
		on (e.radi_nume_radi=r.radi_nume_radi)
	left join anexos a 
		on (e.radi_nume_radi=a.anex_radi_nume 
			and anex_borrado='N')
	left join sgd_tpr_tpdcumento tp 
		on (tp.sgd_tpr_codigo=r.tdoc_codi)
	left join sgd_tpr_tpdcumento tpa 
		on (tpa.sgd_tpr_codigo=a.sgd_tpr_codigo)
	left join sgd_dir_drecciones dir
		on (dir.radi_nume_radi = e.radi_nume_radi)
	where s.sgd_exp_numero in ($exps)
	order by r.radi_fech_radi;";
//$db->conn->debug=true;
$rs=$db->conn->Execute($sql);
//header("Content-Type: text/xlsx");
//header("Content-Disposition: attachment; filename=indice.xlsx");
header("Content-Type: application/vnd.ms-excel;charset=utf-8");
header("Content-Disposition: attachment; filename=hojaRuta.xls");
//echo "<pre>$sql</pre>";
$rs=$db->conn->GetArray($sql);
$xls = "<style type='text/css'>
		.tg  {border-collapse:collapse;border-spacing:0;}
		.tg td	{border-color:black;border-style:solid;border-width:1px;font-family:Arial, sans-serif;font-size:14px;
  			overflow:hidden;padding:10px 5px;word-break:normal;}
			.tg th{border-color:black;border-style:solid;border-width:1px;font-family:Arial, sans-serif;font-size:14px;
  			font-weight:normal;overflow:hidden;padding:10px 5px;word-break:normal;}
		.tg .tg-8y88{background-color:#96fffb;border-color:#000000;font-family:Arial, Helvetica, sans-serif !important;;font-size:14px;
  			font-weight:bold;text-align:center;vertical-align:top}
		.tg .tg-8jgo{border-color:#ffffff;text-align:center;vertical-align:top}
		.tg .tg-5q1u{border-color:#ffffff;font-family:Arial, Helvetica, sans-serif !important;;font-size:14px;font-weight:bold;
  			text-align:left;vertical-align:top}
		.tg .tg-hjjn{border-color:#ffffff;font-family:Arial, Helvetica, sans-serif !important;;font-size:14px;text-align:left;
  			vertical-align:top}
		.tg .tg-73kr{border-color:#ffffff;font-family:Arial, Helvetica, sans-serif !important;;font-size:14px;text-align:center;
  			vertical-align:top}
		.tg .tg-ixsr{border-color:#000000;font-family:Arial, Helvetica, sans-serif !important;;font-size:14px;text-align:center;
  			vertical-align:top}
		.tg .tg-bnbk{background-color:#96fffb;border-color:inherit;font-family:Arial, Helvetica, sans-serif !important;;font-size:14px;
  			font-weight:bold;text-align:center;vertical-align:top}
	</style>
	<table class='tg'>
	<thead>
  		<tr>
    			<th class='tg-8jgo' colspan='9'></th>
  		</tr>
	</thead>
	<tbody>
  		<tr>
    			<td class='tg-73kr' colspan='2' rowspan='4'>$sticker</td>
    			<td class='tg-73kr' colspan='7'><span style='font-weight:bold;font-style:italic'>HOJA DE RUTA</span></td>
  		</tr>
  		<tr>
    			<td class='tg-5q1u'>DEPENDENCIA:</td>
    			<td class='tg-hjjn' colspan='6'>{$rsExp['0']["DEPENDENCIA"]}</td>
  		</tr>
  		<tr>
    			<td class='tg-5q1u'>NOMBRE EXPEDIENTE:</td>
    			<td class='tg-hjjn' colspan='6'>{$rsExp['0']["TITULO"]}</td>
  		</tr>
  		<tr>
    			<td class='tg-5q1u'>SERIE O SUBSERUE:</td>
    			<td class='tg-hjjn' colspan='6'>{$rsExp['0']["TIPOEXP"]}</td>
  		</tr>
  		<tr>
    			<td class='tg-ixsr' colspan='9'></td>
  		</tr>
  		<tr>
    			<td class='tg-8y88' rowspan='2'>N°</td>
    			<td class='tg-8y88' rowspan='2'>Radicado No.</td>
		    	<td class='tg-8y88' rowspan='2'>Fecha de Radicación</td>
    			<td class='tg-8y88' rowspan='2'>Remitente/Destinatario</td>
    			<td class='tg-8y88' rowspan='2'>Fecha de Inclusión</td>
    			<td class='tg-8y88' rowspan='2'>Concepto o Asunto</td>
    			<td class='tg-8y88' rowspan='2'>Descripción Anexos</td>
    			<td class='tg-8y88' colspan='2'>No. Folios</td>
  		</tr>
  		<tr>
    			<td class='tg-8y88'>Doc insertado</td>
    			<td class='tg-bnbk'>Total</td>
  		</tr>";
$folTotal = 0;
foreach($rs as $k => $v){
	$folTotal += $v["NUMFOLIOS"];
	$indice = $k+1;
	$xls .= "<tr>
			<td >$indice</td>
                        <td >{$v["NUMRADICADO"]}</td>
                        <td >{$v["FECHARADICADO"]}</td>
                        <td >{$v["REMITENTE"]}</td>
                        <td >{$v["FECHAINCLUSION"]}</td>
                        <td >{$v["ASURADICADO"]}</td>
                        <td >{$v["DESCANEXOS"]}</td>
                        <td >{$v["NUMFOLIOS"]}</td>
                        <td >$folTotal</td>
		</tr>";
}


$xls .= "	</tbody>
	</table>";

echo "<pre>$xls";
?>
