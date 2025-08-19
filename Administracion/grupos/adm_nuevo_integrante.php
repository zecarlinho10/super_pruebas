<?php

session_start();
$ruta_raiz = "../../";
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

require_once("$ruta_raiz/include/db/ConnectionHandler.php");
include_once($ruta_raiz."/include/tx/Grupo.php");

$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

$db->conn->debug=true;

$nombusuario = $_SESSION['usua_nomb'];
$usua_nomb = $_SESSION['usua_nomb'];
$depe_nomb = $_SESSION['depe_nomb'];
$dependencia   = $_SESSION["dependencia"];

?>
<html>
<head>
<style type="text/css">	</style>
<title>Buscar Destinos</title>
<?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
<script type="text/javascript" >
    var i;
    function busNombre2(oCntrl) {
			var txtVal=document.formDestinos.nombre.value;
			var identifica=document.formDestinos.identificacion.value;
            var tipoUsua=document.formDestinos.tipo_usuario.value;
            var depen=document.formDestinos.dependencia.value;
            var acc = '7';

            i=0;

			if (txtVal.length >= 3 || identifica.length>=3 ){

				$.ajax({
	        method: "POST",
	        url: "../../include/tx/json/getInfoCiudadano.php",
	        data: { accion: acc, nombUsuario: txtVal, identificacion: identifica, dependencia:depen }
	      })
	          .done(function( res ) {
	           var obj    = document.getElementById("selectDocUsuario");
	           var option = document.createElement("option");
	            $("#selectDocUsuario").empty();
	            for(var k in res) {
	                var text  = res[k]["sgd_ciu_codigo"] +" - " + res[k]["nombre"] + " - " + res[k]["direccion"] + " - " + res[k]["municipio"] + " - " + res[k]["departamento"];
	                option.setAttribute("value", res[k]["sgd_ciu_codigo"]);
	                obj.options[obj.options.length] = new Option(text, res[k]["sgd_ciu_codigo"]);
	            }
	          });

			}

		}
</script>

</head>
<body>
<?php

$Grupo  = new Grupo($db);
switch($_POST['btn_accion']){

    case 'Agregar':
        $msg = $Grupo -> agregarIntegrante($_GET['depe'],$_GET['grup'],$_POST['selectDocUsuario']);
        break;
    }

  if($selectDocUsuario !== null) $listaDocs = $selectDocUsuario ;

  $titulo = "Agregar Integrante";

  $sql  = "SELECT  D.DEPE_NOMB as DEPE_NOMBRE, SGD_GRUP_NOMBRE as GRUP_NOMBRE, G.LIDER FROM DEPENDENCIA D JOIN SGD_GRUPOS G ON G.DEPENDENCIA_ID = D.DEPE_CODI WHERE D.DEPE_CODI=".$_GET['depe']." AND G.ID = ".$_GET['grup'];
  $rs = $db->query($sql);
  $dependencia = $rs->fields["DEPE_NOMBRE"];
  $grupo = $rs->fields["GRUP_NOMBRE"];
  $lider = $rs->fields['LIDER'];
?>
<br><br>
<div id="spiffycalendar" class="text"></div>
  <div class="col-sm-12">
    <!-- widget grid -->
    <section id="widget-grid">
      <!-- row -->
      <div class="row">
        <!-- NEW WIDGET START -->
        <article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
          <!-- Widget ID (each widget will need unique ID)-->
          <div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">

            <header>
              <h2>
                Nuevo Integrante<br>
                <small><?=$tituloCrear ?></small>
              </h2>
            </header>
            <!-- widget div-->
            <div>
              <!-- widget content -->
              <div class="widget-body no-padding">
                <form action="adm_nuevo_integrante.php?&krd=<?echo $krd;?>&depe=<?echo $_GET['depe'];?>&grup=<?echo $_GET['grup'];?>" method="post" name="formDestinos">
                      <table width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
                            <input type="hidden" name="tipo_usuario" id="tipo_usuario" value='6'>
                            <tr>
                                <td ><b>Dependencia: </b>
                                    <? echo $dependencia ."<p><b> Código: </b>". $_GET['depe'].'</p>';?> 
                                </td>
                                <td ><b>Grupo: </b>
                                    <? echo $grupo ?>
                                </td>
                            </tr>
                            <tr>
                                <td ><b>Buscar Documento: </b>
                                    <input class="tex_area" maxlength="20" name="identificacion" onKeyUp="busNombre2(document.formDestinos.USUA_DOC)" size="20" type="text" />
                                    <input name="dependencia" value='<? echo $_GET['depe'];?>' size="20" type="hidden" />
                                </td>
                                <td ><b>Buscar Nombre: </b>
                                    <input class="tex_area" maxlength="25" name="nombre" onKeyUp="busNombre2(document.formDestinos.USUA_DOC)" size="25" type="text" />
                                </td>
                            </tr>
                            <tr  >
                                <td colspan="2" align="center">
                                    <select  width="100%" class="select" name="selectDocUsuario" id="selectDocUsuario" style="width: 80%;"></select>
                                </td>
                            </tr>
                            <tr >    
                                <td align="center" colspan="2">
                                    <button name="btn_accion" id="btn_accion" value='Agregar' type="submit" class='btn btn-success' title='<?=$titulo?>'>
                                        Agregar Integrante
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" align="center">
                                <?echo $msg?>
                                </td>
                            </tr>
                    </table>
                    <table >
                        <div style="height: 34px; background-color: rgba(158, 158, 158, 0.3);">
                            <div class="jarviswidget jarviswidget-color-blue" id="wid-id-1" data-widget-editbutton="false" style="width: 300px; height: 34px; background-color: rgba(62, 69, 81, 0.7) ;">
                                <header><h2>Integrantes del Grupo <?=$grupo?> : </h2></header>
                            </div>
                        </div>
                    </table>
                <?php

                    $isql = "SELECT U.ID, USUA_DOC as CODIGO, USUA_NOMB AS USUA_NOMB, USUA_DOC AS CEDULA, USUA_EMAIL AS USUA_EMAIL
                        FROM USUARIO u JOIN DEPENDENCIA d ON d.depe_codi = ".$_GET['depe']." JOIN SGD_GRUPOS g ON g.dependencia_id=d.depe_codi JOIN SGD_USUARIOS_GRUPOS ug ON ug.USUARIO_ID=u.id AND g.id=ug.grupo_id
                         where g.id = ".$_GET['grup']." order by 2";

                    $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
                    $rs=$db->query($isql);
                    ?>
                    <TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
                    <thead>
                            <tr  >
                            <tH width='5%' align="center">Documento</tH>
                            <tH width='15%' align="center">Nombres</tH>
                            <tH width='15%' align="center">Correo Electronico </tH>
                            <tH width='15%' align="center">Lider</tH>
                            </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        while($rs&&!$rs->EOF)  {
                            $swEsperaFirma =  false;
                            $userId = $rs->fields['ID'];
                            $nombref = $rs->fields['USUA_NOMB'];
                            $depnomb = $rs->fields['DEPE_NOMB'];
                            $usualogin = $rs->fields['USUA_LOGIN'];
                            $tdidCodi = $rs->fields['TDID_CODI'];
                            $cedula = $rs->fields['CEDULA'];
                            $email = $rs->fields['USUA_EMAIL'];
                            $persEntidad = "";;
                            $documento_us1 = $rs->fields['CODIGO'];
                            $usuadoc = $rs->fields['USUA_DOC'];
                            $sgd_doc_fun = 0;
                            $sgd_oem_codigo = 0;
                            $sgd_ciu_codigo = 0;
                            if ($tipo_usuario == 0) {
                                $sgdTrd = "1";
                                $sgd_ciu_codigo = $documento_us1;
                            }
                            if ($tipo_usuario == 2) {
                                $sgdTrd = "2";
                                $sgd_oem_codigo = $documento_us1;
                            }
                            if ($tipo_usuario == 6) {
                                $sgdTrd = "4";
                                $sgd_doc_fun = $documento_us1;
                            }
                            $muni_tmp1 = $municipio;
                            $dpto_tmp1 = $departamento;
                            $idpais1 = $pais;
                            $idcont1 = $continente;
                            $direccion_us1 = trim($direccion);
                            $telefono_us1 = $telefono;
                            $mail_us1 = trim($email);
                            $cc_documento_us1 = $cedula;
                            $nombres=$nombref;
                            ?> 
                            <tr >
                            <td class='<?=$leido ?>' width="5%"> <?=$cedula ?> </td>
                            <td class='<?=$leido ?>' width="15%"> <?=$nombref ?> </td>
                            <td class='<?=$leido ?>' width="15%"> <?=$email ?> </td>
                            <td class='<?=$leido ?>' width="15%"> <?if($lider==$userId){echo 'Si';}else{echo 'No';} ?> </td>
                            
                            </tr>
                            <?php
                            $rs->MoveNext();
                        }
            
                ?>
                        </tbody>
                        </table>
                    <br>
                    <table width="95%" border="0" cellspacing="1" cellpadding="0" align="center" class="t_bordeGris">
                        <tr align="center">
                            <td class="celdaGris" height="25"> <span class="etextomenu">
                                <?php
                                    echo "  $mensaje <input type='button' class='botones_mediano' value='Cerrar' onclick='opener.regresar(); window.close(); '> ";
                                ?>
                            </TD>
                        </TR>
                    </TABLE>
                </form>
                </div>
            </div>
          </div>
        </article>
      </div>
    </section>
  </div>
</body>
</html>


