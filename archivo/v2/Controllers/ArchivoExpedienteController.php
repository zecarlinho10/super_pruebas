<?
session_start();
if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");

include_once "$ruta_raiz/include/counterPages.php";
include_once "$ruta_raiz/include/countTotalFolios.php";


class ArchivoExpedienteController {

    private $db;
    private $ruta_raiz;

    function __construct($db, $ruta_raiz){
        $this->db = $db;
        $this->ruta_raiz = $ruta_raiz;
    }

    function getDocumentsOfExpedient($numExpedient, $inJSON = false){
        $sql = "SELECT 
            row_number() over (order by fecha_documento),
            numero_documento,
            sgd_exp_fech,
            tipo_documento,
            fecha_documento,
            numero_folios,
            asunto 
        from(select
            r.radi_nume_radi::text as numero_documento,
            to_char(r.RADI_FECH_RADI, 'YYYY-MM-DD hh:mi:SS') as sgd_exp_fech,
            'Radicado' as tipo_documento,
            to_char(r.RADI_FECH_RADI, 'YYYY-MM-DD hh:mi:SS') as fecha_documento,
            r.radi_path as nombre_archivo,
            r.radi_nume_folio as tamano_archivo,
            r.radi_nume_folio as numero_folios,
            r.radi_nume_radi as numero,
            to_char(r.RADI_FECH_RADI, 'YYYY-MM-DD hh:mi:SS') as caracteres,
            r.ra_asun as asunto 
        from
            sgd_exp_expediente exp,
            radicado r,
            SGD_TPR_TPDCUMENTO t,
            dependencia d, 
            usuario u
        where
            exp.sgd_exp_numero= '$numExpedient'
            and d.depe_codi=r.radi_depe_actu
            and u.usua_codi=r.radi_usua_actu and u.depe_codi=r.radi_depe_actu 
            and exp.radi_nume_radi = r.radi_nume_radi
            and r.tdoc_codi=t.sgd_tpr_codigo  AND exp.sgd_exp_estado <>2 
            and r.radi_nume_radi::text not in (select sacd.id_documento from sgd_arch_carpeta_docs sacd)
            UNION
                select 
                    e.anex_codigo,
                    to_char(e.anex_fech_anex, 'YYYY-MM-DD hh:mi:SS') as anex_fech_anex,
                    'Anexo' as tipo_documento,
                    to_char(e.anex_fecha_documento, 'YYYY-MM-DD hh:mi:SS') as fecha_documento,
                    e.anex_nomb_archivo as nombre_archivo,
                    e.anex_tamano as tamano_archivo,
                    e.anex_cantidad_folios as numero_folios,
                    sss.depe_codi,
                    e.anex_nomb_archivo,
                    e.anex_asunto as asunto
                from anexos_expediente e
                left join usuario u on (u.usua_doc=e.anex_usudoc_creador) 
                left join sgd_sexp_secexpedientes sss on (sss.sgd_exp_numero = e.anex_exp_nume)
                left join dependencia d on (d.depe_codi = sss.depe_codi) 
                left join sgd_tpr_tpdcumento on (sgd_tpr_tpdcumento.sgd_tpr_codigo = e.anex_tipo_documental)
                where 
                    anex_exp_nume= '$numExpedient'
                    and e.anex_codigo not in (select sacd.id_documento from sgd_arch_carpeta_docs sacd) 
                    and anex_estado=0) as resultado";

        $result = $this->db->conn->GetArray($sql);

        if ($result){
            for ($i = 0; $i < count($result); $i++) { 
                if ($result[$i]["TIPO_DOCUMENTO"] == 'Radicado'){
                    $result[$i]["NUMERO_FOLIOS"] = get_total_folios($result[$i]["NUMERO_DOCUMENTO"], $this->ruta_raiz);
                }
            }
        }

        if ($inJSON){
            return json_encode($result);
        }

        return $result;
    }
}