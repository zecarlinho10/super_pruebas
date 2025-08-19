<!-- NEW WIDGET START -->
<article class="col-sm-12 col-md-12" align=left>
<!--widget content -->
<div class="widget-body" >
<div class="tree smart-form fa-folder-open">
    <ul>
        <li>
        <span class="alert-success"  ><i class="fa fa-folder-open" ></i> <?="Anexos expediente $numExpediente"?></span>
        <ul>
        <?php
        error_reporting(1);
        $datosExp = $arrAnexExpedientes;
        foreach ($datosExp as $key2 => $value) {
            ?>
            <li>
            <span>
            <?php
            $digitos_dependencia =  $_SESSION["digitosDependencia"];
            $anexCodigo = $value["CODIGO"];
            $depe_dir = ltrim(substr($numExpediente, 4, $digitos_dependencia), '0');
            $anex_path = './bodega/' . substr($numExpediente, 0, 4) . '/' . $depe_dir . '/exp/' . $value["NOMBRE"];
            $anex_tamano = $value["TAMANO"];
            $anex_depe = $value["DEPENDENCIA"];
            $anex_usua = $value["USUARIO"];
            $anex_descript = $value["DESCRIPCION"];
            $anex_tp = $value["TIPODOCUMENTAL"];
            $anex_fech = $value["FECHA"];
            echo "<i class='fa fa-folder-open'></i>
                                <TABLE  WIDTH='1050'>
                                        <TR>
                                                <TD WIDTH=30> </TD>
                                                <TD width=0 align=left></td>
                                                <TD align=left>
                                                        <b><a href='$anex_path'> $anexCodigo</a></b>
                                                </TD>
                                                <TD>$anex_fech </TD>
                                                <TD >$anex_tp</TD>
                                                <TD >$anex_descript</TD>
                                                <TD >$anex_depe</TD>
                                                <TD >$anex_usua</TD>
                                        </TR>
                                </TABLE>";
            ?>
            </span>
            </li>
            <?php
        }
        ?>
        </ul>
    </div>
</div>
        <!-- end widget content -->
</article>
    <!-- WIDGET END -->
