<?


class ArchivoController {

    private $db;
    private $ruta_raiz;
    private $dependencia;

    function __construct($db, $ruta_raiz){
        $this->db = $db;
        $this->ruta_raiz = $ruta_raiz;
    }

    function getDocumentsForFiling(){
        $result = $this->db->conn->GetArray($this->getMainSQL());
        return $result;
    }

    private function getDependencia($column){
        if (isset($this->dependencia) and !empty($this->dependencia) and $this->dependencia != "-1"){
            return " and $column = '{$this->dependencia}' ";
        }

        return '';
    }

    private function getMainSQL(){
        $sql = "SELECT
        tipo_documento,
        numero_documento,
        fecha_documento,
        expediente,
        sgd_exp_fech,
        sgd_tpr_name,
        acciones
        from(select
            'Radicado' as tipo_documento,
            r.radi_nume_radi::text as numero_documento,
            to_char(r.RADI_FECH_RADI, 'YYYY-MM-DD hh:mi:SS') as fecha_documento,
            exp.sgd_exp_numero as expediente, 
            to_char(exp.sgd_exp_fech, 'YYYY-MM-DD hh:mi:SS') as sgd_exp_fech,
            t.SGD_TPR_NAME,
            'Acciones' as acciones
        from
            sgd_exp_expediente exp,
            radicado r,
            SGD_TPR_TPDCUMENTO t,
            dependencia d, 
            usuario u
        where
            d.depe_codi=r.radi_depe_actu
            and u.usua_codi=r.radi_usua_actu and u.depe_codi=r.radi_depe_actu 
            and exp.radi_nume_radi = r.radi_nume_radi
            and r.tdoc_codi=t.sgd_tpr_codigo  AND exp.sgd_exp_estado <>2
            and r.radi_nume_radi::text not in (select sacd.id_documento from sgd_arch_carpeta_docs sacd)
            {$this->getDependencia("r.radi_depe_actu")}
            UNION
                select 
                    'Anexo' as tipo_documento,
                    e.anex_codigo,
                    to_char(e.anex_fecha_documento, 'YYYY-MM-DD hh:mi:SS') as fecha_documento,
                    e.anex_exp_nume, 
                    to_char(e.anex_fech_anex, 'YYYY-MM-DD hh:mi:SS') as anex_fech_anex,
                    sgd_tpr_tpdcumento.sgd_tpr_name,
                    'Acciones' as acciones
                from anexos_expediente e
                left join usuario u on (u.usua_doc=e.anex_usudoc_creador) 
                left join sgd_sexp_secexpedientes sss on (sss.sgd_exp_numero = e.anex_exp_nume)
                left join dependencia d on (d.depe_codi = sss.depe_codi) 
                left join sgd_tpr_tpdcumento on (sgd_tpr_tpdcumento.sgd_tpr_codigo = e.anex_tipo_documental)
                where 
                    anex_estado = 0 
                    {$this->getDependencia("d.depe_codi")} 
                    and e.anex_codigo not in (select sacd.id_documento from sgd_arch_carpeta_docs sacd)) as resultado ";

        return $sql;
    }

    private function getMainSQLDocsFiling(){
        $sql = "SELECT
        tipo_documento,
        numero_documento,
        fecha_documento,
        expediente,
        sgd_exp_fech,
        sgd_tpr_name,
        fecha_archivo
        from(select
            'Radicado' as tipo_documento,
            r.radi_nume_radi::text as numero_documento,
            to_char(r.RADI_FECH_RADI, 'YYYY-MM-DD hh:mi:SS') as fecha_documento,
            exp.sgd_exp_numero as expediente, 
            to_char(exp.sgd_exp_fech, 'YYYY-MM-DD hh:mi:SS') as sgd_exp_fech,
            t.SGD_TPR_NAME,
            sacd3.fecha_inclusion as fecha_archivo
        from
            sgd_exp_expediente exp,
            radicado r,
            SGD_TPR_TPDCUMENTO t,
            dependencia d, 
            usuario u,
            sgd_arch_carpeta_docs sacd3 
        where
            d.depe_codi=r.radi_depe_actu
            and u.usua_codi=r.radi_usua_actu and u.depe_codi=r.radi_depe_actu 
            and exp.radi_nume_radi = r.radi_nume_radi
            and r.tdoc_codi=t.sgd_tpr_codigo  AND exp.sgd_exp_estado <>2
            and sacd3.id_documento = r.radi_nume_radi::text 
            {$this->getDependencia("r.radi_depe_actu")}
            UNION
                select 
                    'Anexo' as tipo_documento,
                    e.anex_codigo,
                    to_char(e.anex_fecha_documento, 'YYYY-MM-DD hh:mi:SS') as fecha_documento,
                    e.anex_exp_nume, 
                    to_char(e.anex_fech_anex, 'YYYY-MM-DD hh:mi:SS') as anex_fech_anex,
                    sgd_tpr_tpdcumento.sgd_tpr_name,
                    sacd2.fecha_inclusion as fecha_archivo
                from anexos_expediente e
                inner join sgd_arch_carpeta_docs sacd2 on (sacd2.id_documento = e.anex_codigo)
                left join usuario u on (u.usua_doc=e.anex_usudoc_creador) 
                left join sgd_sexp_secexpedientes sss on (sss.sgd_exp_numero = e.anex_exp_nume)
                left join dependencia d on (d.depe_codi = sss.depe_codi) 
                left join sgd_tpr_tpdcumento on (sgd_tpr_tpdcumento.sgd_tpr_codigo = e.anex_tipo_documental)
                where 
                    anex_estado = 0 
                    {$this->getDependencia("d.depe_codi")} ) as resultado ";

        return $sql;
    }

    function getWhereSQL($search){
        $sql = $this->getMainSQL();

        $sql .= " WHERE (tipo_documento ilike '%$search%' 
        or cast(sgd_exp_fech as text) ilike '%$search%' 
        or SGD_TPR_NAME ilike '%$search%' 
        or numero_documento ilike '%$search%'  
        or expediente ilike '%$search%')";

        return $sql;
    }

    private function getWhereSQLFiling($search){
        $sql = $this->getMainSQLDocsFiling();

        $sql .= " WHERE (tipo_documento ilike '%$search%' 
        or cast(sgd_exp_fech as text) ilike '%$search%' 
        or SGD_TPR_NAME ilike '%$search%' 
        or numero_documento ilike '%$search%'  
        or expediente ilike '%$search%')";

        return $sql;
    }

    function filterDocumentsForFiling($search){
        $result = $this->db->conn->GetArray($this->getWhereSQL($search));
        return $result;
    }

    function orderByDocumentsForFiling($orderBy, $search, $limit){
        $sql = $this->getWhereSQL($search) . " $orderBy" . " $limit";
        $result = $this->db->conn->GetArray($sql);
        return $result;
    }


    function getDocumentsFiling(){
        $result = $this->db->conn->GetArray($this->getMainSQLDocsFiling());
        return $result;
    }

    function filterDocumentsFiling($search){
        $result = $this->db->conn->GetArray($this->getWhereSQLFiling($search));
        return $result;
    }

    function orderByDocumentsFiling($orderBy, $search, $limit){
        $sql = $this->getWhereSQLFiling($search) . " $orderBy" . " $limit";
        $result = $this->db->conn->GetArray($sql);
        return $result;
    }

    function getDependencias($inJSON = false){
        $sql = "SELECT d.depe_codi as codigo, d.depe_nomb as nombre from dependencia d order by nombre";
        $result = $this->db->conn->GetArray($sql);

        if ($inJSON){
            return json_encode($result);
        }

        return $result;
    }

    function setDependencia($dependencia){
        $this->dependencia = $dependencia;
    }
}