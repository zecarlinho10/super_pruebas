<?php
session_start();
if (!$_SESSION['dependencia']) header ("Location: ../../cerrar_session.php");

require_once'../mainAjax.php';

if(isset($exp)){
    $exp=trim($exp);
    $solicitado=0;
    $sqlExp="SELECT sgd_exp_numero,pres_estado FROM prestamo WHERE sgd_exp_numero='$exp' AND (pres_estado=1 OR pres_estado=2)";

    $rsexp = $db->conn->Execute($sqlExp);
    
    if($rsexp->EOF){
        //verificamos si el expediente tiene radicados prestados o solicitados
        $sql= "select e.radi_nume_radi from sgd_exp_expediente e, prestamo p 
                where 
                e.radi_nume_radi=p.radi_nume_radi
                and e.sgd_exp_numero='$exp' 
                and (p.pres_estado =1 OR p.pres_estado =2) 
                and (p.sgd_exp_numero is null OR p.sgd_exp_numero='') 
                ";
        $rsSql = $db->conn->Execute($sql);
        if($rsSql->EOF){
            $solicitado=1;
        }else{
            $radicados = array();
            while(!$rsSql->EOF){
                $radicados[]=$rsSql->fields['RADI_NUME_RADI'];
                $rsSql->moveNext();
            }
            $solicitado = implode(",", $radicados);
        }
        
    }else{
        $solicitado=$rsexp->fields['PRES_ESTADO']*(-1);
    }
    echo $solicitado;
    die();
}
if(isset($rad)){
    $exp=trim($exp);
    $solicitado=0;
    $sqlRad="SELECT radi_nume_radi,pres_estado FROM prestamo WHERE radi_nume_radi='$rad' AND (pres_estado=1 OR pres_estado=2)";
    
    $rsRad = $db->conn->Execute($sqlRad);
    
    if($rsRad->EOF){
        $solicitado=1;
    }else{
        $solicitado=$rsRad->fields['PRES_ESTADO']*(-10);
    }
    echo $solicitado;
    die();
}