    <?
    session_start();
    /*
    * Lista Subseries documentales
    * @autor Jairo Losada
    * @fecha 2009/06 Modificacion Variables Globales.
    */
    foreach ($_GET as $key => $valor)   ${$key} = $valor;
    foreach ($_POST as $key => $valor)   ${$key} = $valor;
    $krd = $_SESSION["krd"];
    $dependencia = $_SESSION["dependencia"];
    $usua_doc = $_SESSION["usua_doc"];
    $codusuario = $_SESSION["codusuario"];
    /*************************************************************************************/
    /* ORFEO GPL:Sistema de Gestion Documental		http://www.orfeogpl.org	     */
    /*	Idea Original de la SUPERINTENDENCIA DE SERVICIOS PUBLICOS DOMICILIARIOS     */
    /*				COLOMBIA TEL. (57) (1) 6913005  orfeogpl@gmail.com   */
    /* ===========================                                                       */
    /*                                                                                   */
    /* Este programa es software libre. usted puede redistribuirlo y/o modificarlo       */
    /* bajo los terminos de la licencia GNU General Public publicada por                 */
    /* la "Free Software Foundation"; Licencia version 2. 			             */
    /*                                                                                   */
    /* Copyright (c) 2005 por :	  	  	                                     */
    /* SSPS "Superintendencia de Servicios Publicos Domiciliarios"                       */
    /*   Jairo Hernan Losada  jlosada@gmail.com                Desarrollador             */
    /*   Sixto Angel Pinz�n L�pez --- angel.pinzon@gmail.com   Desarrollador             */
    /* C.R.A.  "COMISION DE REGULACION DE AGUAS Y SANEAMIENTO AMBIENTAL"                 */ 
    /*   Liliana Gomez        lgomezv@gmail.com                Desarrolladora            */
    /*   Lucia Ojeda          lojedaster@gmail.com             Desarrolladora            */
    /* D.N.P. "Departamento Nacional de Planeaci�n"                                      */
    /*   Hollman Ladino       hollmanlp@gmail.com                Desarrollador             */
    /*                                                                                   */
    /* Colocar desde esta lInea las Modificaciones Realizadas Luego de la Version 3.5    */
    /*  Nombre Desarrollador   Correo     Fecha   Modificacion                           */
    /*************************************************************************************/
    error_reporting(7);
    $anoActual = date("Y");
    if(!$fecha_busq) $fecha_busq=date("Y-m-d");
    if(!$fecha_busq2) $fecha_busq2=date("Y-m-d");
    $ruta_raiz = "..";
    if (!$_SESSION['dependencia'] and !$_SESSION['depe_codi_territorial'])	include "../rec_session.php";
    $entidad = $_SESSION["entidad"];
    $indiTRD = $_SESSION["indiTRD"];
    #echo "indicador " . $indiTRD;
    include_once "$ruta_raiz/include/db/ConnectionHandler.php";
    $db = new ConnectionHandler("$ruta_raiz");
    //$db->conn->debug=true;
    if (!defined('ADODB_FETCH_ASSOC'))	define('ADODB_FETCH_ASSOC',2);
    $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
    $sql='select max(version) as vrs from sgd_vmrd_versionmrd';
    $rsVer = $db->query($sql);
    $version = $rsVer->fields['VRS'];
    if ($version==NULL){
        $version="1.0";
    }
    ?>

    <head>
        <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
        <!--<link rel="stylesheet" href="../estilos/orfeo.css">-->
    </head>

<body>
    <div id="spiffycalendar" class="text"></div>
    <link rel="stylesheet" type="text/css" href="../js/spiffyCal/spiffyCal_v2_1.css">
    <br>
    <table width="100%" class='borde_tab' cellspacing="5">
        <tr>
            <td height="30" valign="middle" class='titulos5' align="center">VERSIONAMIENTO TABLA DE RETENCI&Oacute;N
                DOCUMENTAL</td>
        </tr>
    </table>
    <br>
    <form name="inf_trd"
        action='../trd/version_trd.php?<?=session_name()."=".session_id()."&krd=$krd&fecha_h=$fechah"?>'
        method='post'>
        <table width="550" class='borde_tab' align="center">
            <!--DWLayoutTable-->
            <tr height='99%'>
                <td height="20%" class='titulos5'>Versi&oacute;n</td>
                <td height="20%" class='titulos5'>Acto administrativo de convalidaci&oacute;n</td>
                <td height="20%" class='titulos5'>Fecha de convalidaci&oacute;n</td>
                <td height="20%" class='titulos5'>Fecha de implemaentaci&oacute;n</td>
                <td height="20%" class='titulos5'>Resoluci&oacute;n de implementaci&oacute;n</td>
                <td height="20%" class='titulos5'>Observaciones</td>
            </tr>
            <tr>
                <td height="20%" class='titulos5'><input type='text' maxlength='3' value='<?=$version?>' id='versionName' name='nombre' readonly style='background-color: gray; color:white;' required></input></td>
                <td height="20%" class='titulos5'><input type='text' name='acto' required></td>
                <td height="20%" class='titulos5'><input type='date' name='f_acto' required></td>
                <td height="20%" class='titulos5'><input type='date' name='f_resolucion' required></td>
                <td height="20%" class='titulos5'><input type='text' name='resolucion' required ></td>
                <td height="20%" class='titulos5'><input type='text' name='observacion' required></td>
                <td valign="top">
                    <?php
                    $sqlVersiones='select VERSION from sgd_vmrd_versionmrd group by version order by version desc ';
                    $rsVer = $db->conn->Execute($sqlVersiones);
                    $selectVersion = $rsVer->GetMenu2("ver_sel",$ver_sel,':Seleccione una versión', false, 0,"id='ver_sel' onchange='this.form.submit()' class='select'");
                        ?>
                </td>
            </tr>
            <tr>
                <td height="20%" class='titulos5'></td>
                <td height="20%" class='titulos5'></td>
                <td height="20%" class='titulos5'></td>
                <td height="20%" class='titulos5'></td>
                <td height="20%">
                    <br>Versión de tipo: </br>
                    <br>
                    <select name="tipoVer" id="tipoVer"  >
                        <option value="local" selected>Local</option>
                        <option value="oficial">Oficial</option>
                    </select>
                      </br>
                </td>
                <td height="20%" colspan="2" valign="top" class='titulos5' align='rigth'>
                    <br></br>
                    <input type='submit' id='guardar' name='guardar' value='Guardar versi&oacute;n' class="btn btn-success">
                </td>
            </tr>
            <tr>
                <td>Versi&oacute;n a mostrar </td>
                <td><?=$selectVersion;?></td>
            </tr>
        </form>
        </table>
    </form>
    <?php
        if(($_POST['ver_sel'])==""){
            include "$ruta_raiz/include/query/trd/queryinforme_trd.php";
            $guion     = "' '";
            $order_isql = " order by m.depe_codi, m.sgd_srd_codigo,m.sgd_sbrd_codigo,m.sgd_tpr_codigo ";
            $query_t = $query . $where_depe . $order_isql ;
            $rs = $db->query($query_t);
            if(!isset($_POST['guardar'])){
            echo "<hr><br> <p  style='background-color: green;color:white;font-weight: bold;padding: 10px;'> Version Actual</p>";
            }
        }else{
            $query = "SELECT
              s.sgd_srd_name,
              d.depe_nomb,
              m.version,
              m.acto_convalidacion,
              m.resolucion,
              m.sgd_mrd_codigo_old,
              m.depe_codi,
              m.depe_codi_aplica,    
              m.sgd_srd_codigo,  
              m.sgd_sbrd_codigo,      
              m.sgd_tpr_codigo,              
              m.soporte,       
              m.sgd_mrd_fechini, 
              m.sgd_mrd_fechfin,
              m.sgd_mrd_esta,
              m.sgd_mrd_codigo,
              m.sgd_srd_id,
              m.sgd_sbrd_id,
              m.sgd_tpr_id,
              su.sgd_sbrd_name,
              t.sgd_tpr_name,
              (CASE WHEN m.sgd_mrd_esta = '1' THEN 'ACTIVA' ELSE 'INACTIVA' END) AS ESTADO,
              su.sgd_sbrd_tiemag,
              su.sgd_sbrd_tiemac,
              (CASE WHEN su.SGD_SBRD_DISPFIN = '1' THEN 'C. TOTAL' ELSE CASE WHEN su.SGD_SBRD_DISPFIN = '2' THEN 'ELIMINACION' ELSE CASE WHEN su.SGD_SBRD_DISPFIN = '3' THEN 'M.TECNICO' ELSE  'MUESTREO' END END END) AS DISPOSICION,
              su.sgd_sbrd_soporte,
              su.SGD_SBRD_PROCEDI
              FROM sgd_vmrd_versionmrd m,SGD_SRD_SERIESRD s,SGD_SBRD_SUBSERIERD su, SGD_TPR_TPDCUMENTO t, DEPENDENCIA d
              WHERE m.depe_codi = d.depe_codi
              AND m.version = '".$_POST['ver_sel']."'
              AND m.sgd_srd_codigo = s.sgd_srd_codigo
              AND m.sgd_sbrd_codigo = su.sgd_sbrd_codigo
              AND m.sgd_tpr_codigo = t.sgd_tpr_codigo
              AND s.sgd_srd_codigo = su.sgd_srd_codigo
             ";
             //$db->conn->debug=true;
            $guion     = "' '";
            $order_isql = " order by m.depe_codi, m.sgd_srd_codigo,m.sgd_sbrd_codigo,m.sgd_tpr_codigo ";
            $query_t = $query . $where_depe . $order_isql ;
            $rs = $db->query($query_t);
             echo "<hr><br><p style='background-color: green;color:white;font-weight: bold;padding: 10px;'> Version ".$_POST['ver_sel']."&nbsp;&nbsp;&nbsp;&nbsp;Acto:".$rs->fields['ACTO_CONVALIDACION']."&nbsp;&nbsp;&nbsp;&nbsp;Resolución:".$rs->fields['RESOLUCION']."</p>";
        }
        //$db->conn->debug=true;
        
        if(isset($_POST['guardar'])){
            while(!$rs->EOF and $rs)
            {   
                $SGD_MRD_CODIGO_OLD = ($rs->fields['SGD_MRD_CODIGO_OLD'])?$rs->fields['SGD_MRD_CODIGO_OLD']:0;
                $DEPE_CODI=($rs->fields['DEPE_CODI'])?$rs->fields['DEPE_CODI']:0;
                $SGD_SRD_CODIGO=($rs->fields['SGD_SRD_CODIGO'])?$rs->fields['SGD_SRD_CODIGO']:0;
                $SGD_SBRD_CODIGO=($rs->fields['SGD_SBRD_CODIGO'])?$rs->fields['SGD_SBRD_CODIGO']:0;
                $SGD_TPR_CODIGO=($rs->fields['SGD_TPR_CODIGO'])?$rs->fields['SGD_TPR_CODIGO']:0;
                $SGD_MRD_CODIGO=($rs->fields['SGD_MRD_CODIGO'])?$rs->fields['SGD_MRD_CODIGO']:0;
                $SGD_SRD_ID=($rs->fields['SGD_SRD_ID'])?$rs->fields['SGD_SRD_ID']:0;
                $SGD_SBRD_ID=($rs->fields['SGD_SBRD_ID'])?$rs->fields['SGD_SBRD_ID']:0;
                $SGD_TPR_ID=($rs->fields['SGD_TPR_ID'])?$rs->fields['SGD_TPR_ID']:0;
                $SGD_MRD_FECHINI=($rs->fields['SGD_MRD_FECHINI'])?$rs->fields['SGD_MRD_FECHINI']:'1954-12-12 05:00:01';
                $SGD_MRD_FECHFIN=($rs->fields['SGD_MRD_FECHFIN'])?$rs->fields['SGD_MRD_FECHFIN']:'1954-12-12 05:00:01';
                $sqli='insert into sgd_vmrd_versionmrd(	
                version,
                acto_convalidacion,
                fecha_convalidacion,
                fecha_implementacion,
                resolucion,
                observ,
                sgd_mrd_codigo_old,
                depe_codi,
                depe_codi_aplica,    
                sgd_srd_codigo,  
                sgd_sbrd_codigo,      
                sgd_tpr_codigo,              
                soporte,       
                sgd_mrd_fechini, 
                sgd_mrd_fechfin,
                sgd_mrd_esta,
                sgd_mrd_codigo,
                sgd_srd_id,
                sgd_sbrd_id,
                sgd_tpr_id 
                ) values ('
                    .$_POST['nombre'].","
                    ."'".$_POST['acto']."',"
                    ."'".$_POST['f_acto']."',"
                    ."'".$_POST['f_resolucion']."',"
                    ."'".$_POST['resolucion']."',"
                    ."'".$_POST['observacion']."',"
                    .$SGD_MRD_CODIGO_OLD.","
                    .$DEPE_CODI.","
                    ."'".$rs->fields['DEPE_CODI_APLICA']."',"
                    .$SGD_SRD_CODIGO.","
                    .$SGD_SBRD_CODIGO.","
                    .$SGD_TPR_CODIGO.","
                    ."'".$rs->fields['SOPORTE']."',"
                    ."'".$SGD_MRD_FECHINI."',"
                    ."'".$SGD_MRD_FECHFIN."',"
                    ."'".$rs->fields['SGD_MRD_ESTA']."',"
                    .$SGD_MRD_CODIGO.","
                    .$SGD_SRD_ID.","
                    .$SGD_SBRD_ID.","
                    .$SGD_TPR_ID.
                ")";
                 $sqlp=$db->query($sqli);
                 $rs->MoveNext();
                 //$db->conn->debug=true;
                 //var_dump($query);
            }
            echo "<hr><br><p style='background-color: green;color:white;font-weight: bold;padding: 10px;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Guardado <button onClick='window.location.href=window.location.href'>Volver</button>
            </p>";

        }else{

    ?>
    <table class="table table-hover">
        <?
            $nSRD_ant = "";
            $nSBRD_ant = "";
            $openTR = "";
        ?>
        <tr class=titulos>
            <td colspan="3" align="center">Codigo</td>
            <td align="center" rowspan="2">Series Y Tipos Documentales</td>
            <td colspan="2" align="center">Retencion<br> A&#241;os</td>
            <td colspan="4" align="center">Disposicion<br> Final</td>
            <? if($indiTRD != "SI") {?>
            <td colspan="3" align="center">Soporte</td>
            <td rowspan="2" align="center" width=30%>Procedimiento </td>
            <? } else {?>
            <td rowspan="2" align="center" width=50%>Procedimiento </td>
            <? } ?>
        </tr>
        <tr class=titulos5>
            <td Aign="center">D</td>
            <td Aign="center">S</td>
            <td Aign="center">Sb</td>
            <td align="center">AG</td>
            <td>AC</td>
            <td>CT</td>
            <td>S</td>
            <td>D/M</td>
            <td>E</td>
            <? if($indiTRD != "SI") {?>
            <td>P</td>
            <td>EL</td>
            <td>O</td>
            <? } ?>
        </tr>
        <?
    while (!$rs->EOF and $rs) {
            $nSRD = strtoupper($rs->fields['SGD_SRD_NAME']);    //Nombre Serie
            $depTDR = $rs->fields['DEPE_CODI'];                 //Dependencia
            $nSBRD = $rs->fields['SGD_SBRD_NAME'];          //Nombre SubSerie
            $cSRD = $rs->fields['SGD_SRD_CODIGO'];              //Codigo Serie
            $cSBRD = $rs->fields['SGD_SBRD_CODIGO'];            //Codigo Subserie
            $nTDoc = ucfirst($db->fullLower($rs->fields['SGD_TPR_NAME']));  //Nombre Tipo Documental
        if ($nSRD == $nSRD_ant) {
            $pSRD = "";
        } else {
            $pSRD = "$nSRD";
            if ($openTR == "Si") {
                echo "$colFinales";
            }
            echo "<tr class=listado5><td><font size=2 face='Arial'>$depTDR</font></td>
                          <td>&nbsp;<font size=2 face='Arial'>$cSRD</font></td>
                          <td>&nbsp;</td><td colspan=11><font size=2 face='Arial'>$pSRD</font></td>";
            echo "</tr><tr>";
            $openTR = "No";
        }
        if ($nSBRD == $nSBRD_ant) {
             $pSBRD = "&nbsp;&nbsp;&nbsp;- <font size=2 face='Arial'>$nTDoc</font><br>";
             echo "<font size=2 face='Arial'>$pSBRD</font>";
        } else {
            if ($openTR == "Si") {
                echo "<font size=2 face='Arial'>$colFinales</font>";
            }
            $conservCT = "&nbsp;";
            $conservS = "&nbsp;";
            $conservI = "&nbsp;";
            $conservE = "&nbsp;";
            if ($indiTRD != "SI") {
                $soporteP = "&nbsp;";
                $soporteEl = "&nbsp;";
                $soporteO = "&nbsp;";
            }
                $conserv = strtoupper(substr(trim($rs->fields['DISPOSICION']), 0, 1));
                $soporte = strtoupper(substr(trim($rs->fields['SGD_SBRD_SOPORTE']), 0, 1));
                $pSBRD = "<a href=#><font size=2 face='Arial'>$nSBRD</font></a><br>&nbsp;&nbsp;&nbsp;-
                                <font size=2 face='Arial'>$nTDoc</font>";
                echo "<tr valign=top class=leidos>
                                <td><font size=2 face='Arial'>$depTDR</font></td>
                                <td>&nbsp;<font size=2 face='Arial'>$cSRD</font></td>
                                <td>.<font size=2 face='Arial'>$cSBRD</font></td>
                                <td><font size=2 face='Arial'>$pSBRD</font><br>";
                $openTR = "Si";
            if ($conserv == "C") {
                $conservCT = "X";
            }
            if ($conserv == "M") {
                $conservS = "X";
            }
            if ($conserv == "I") {
                $conservI = "X";
            }
            if ($conserv == "E") {
                $conservE = "X";
            }
            if ($soporte == "P") {
                $soporteP = "X";
            }
            if ($soporte == "E") {
                $soporteEl = "X";
            }
            if ($soporte == "O") {
                $soporteO = "X";
            }
             $tiemag = $rs->fields['SGD_SBRD_TIEMAG'];
             $tiemac = $rs->fields['SGD_SBRD_TIEMAC'];
             $nObservacion = $rs->fields['SGD_SBRD_PROCEDI'];
                $conservacion = "<td><font size=2 face='Arial'><font size=2 face='Arial'>$conservCT</font></td>
                                <td><font size=2 face='Arial'>$conservS</td>
                                <td><font size=2 face='Arial'>$conservI</td>
                                <td><font size=2 face='Arial'>$conservE</font></td>";
            if ($indiTRD != "SI") {
                $soporte = "<td><font size=2 face='Arial'>$soporteP</td>
                                <td><font size=2 face='Arial'>$soporteEl</td><td>
                                <font size=2 face='Arial'>$soporteO</td>";
            }
                $colFinales = "<td><font size=2 face='Arial'>&nbsp;$tiemag</td>
                                <td>&nbsp;<font size=2 face='Arial'>$tiemac</font></td>
                                <font size=2 face='Arial'>$conservacion $soporte</font>
                                <td>&nbsp;<font size=2 face='Arial'>" . ($nObservacion) . "</font>
                                </td>";
        }
            $nSRD_ant = $nSRD;
            $nSBRD_ant = $nSBRD;
            $rs->MoveNext();
    }
/*
    */
    if($openTR=="Si")
    {
        echo "$colFinales";
    }
    ?>
    </table>
    <?}?>
</body>
<script>
    function modVersion(version) { 
        var type = document.getElementById("tipoVer").value;

        if (type=='local'){
            var num = version+0.1;
            document.getElementById("versionName").value=num.toFixed(1);;
        }else { 
            if (version==1.0){
                document.getElementById("versionName").value='1.0';
            }else{
                document.getElementById("versionName").value=Math.ceil(version)+'.0';
            }
        }
    }
    function dissbutt(version) { 
        if(document.getElementById("ver_sel").value!=""){
                document.getElementById("guardar").disabled = true; 
            }else{
                document.getElementById("guardar").disabled = false; 
            }
    }
    $(document).ready(function() { 
        dissbutt();
        $("#ver_sel").change(function(){
            dissbutt();    
        });
        var version =  parseFloat(document.getElementById("versionName").value);
        modVersion(version);
        $("#tipoVer").change(function(){
            modVersion(version);
        });
        
    });     
</script>
