<?php
/**
* @module Grupos
*


SIIM2 Models are the data definition of SIIM2 Information System
Copyright (C) 2013 Infometrika Ltda.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU Affero General Public License as published by
the Free Software Foundation, either version 3 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU Affero General Public License for more details.

You should have received a copy of the GNU Affero General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
*/
session_start();

$ruta_raiz = "../../";
if (!$_SESSION['dependencia'])
    header ("Location: $ruta_raiz/cerrar_session.php");

include_once    ("$ruta_raiz/include/db/ConnectionHandler.php");
require_once    ("$ruta_raiz/class_control/Mensaje.php");
include_once($ruta_raiz."/include/tx/Grupo.php");

$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

$Grupo  = new Grupo($db);
$txtIdDep = $_POST['dependencia'];
$txtIdGrup = $_POST['grupo'];
//Listar las dependencias
$sql_cont   = "SELECT DEPE_NOMB as ver, DEPE_CODI as ID, DEPE_NOMB as NOMBRE FROM DEPENDENCIA ORDER BY DEPE_NOMB"; 
$rs = $db->conn->Execute($sql_cont); 
$dependencias = $rs->GetMenu2('dependencia',$txtIdDep,':Seleccione una dependencia',false,false,'Class="select" onchange="this.form.submit()" name="dependencia" id="dependencia" required');
switch($_POST['btn_accion']){

  case 'Crear':
    $msg = $Grupo->nuevo($_POST[nombre],$_POST[dependencia]);
    $sql = "SELECT SGD_GRUP_NOMBRE as ver, ID as ID, SGD_GRUP_NOMBRE as NOMBRE, ACTIVO AS ESTADO FROM SGD_GRUPOS WHERE DEPENDENCIA_ID = ".$_POST['dependencia'];
    $rs =  $db->conn->Execute($sql); 
    $grupos = $rs->GetMenu2('grupo',$txtIdGrup,': -- Seleccione un grupo --',false,false,'Class="select" onchange="this.form.submit()" name="grupo" id="grupo"');
  break;
  case 'Estado':
    $msg = $Grupo->cabiarEstado($_POST[grupo]);
  break;
  case 'AsignarLider':
    $msg = $Grupo->asignarLider($_POST[grupo],$_POST[usuario]);
  break;
  case 'EliminarIntegrante':
    $msg = $Grupo->eliminarIntegrante($_POST[grupo],$_POST[usuario]);
  break;
}
if($_POST['dependencia']>0 ){	
    $sql = "SELECT SGD_GRUP_NOMBRE as ver, ID as ID, SGD_GRUP_NOMBRE as NOMBRE, ACTIVO AS ESTADO FROM SGD_GRUPOS WHERE DEPENDENCIA_ID = ".$_POST['dependencia'];
    $rs =  $db->conn->Execute($sql); 
    $grupos = $rs->GetMenu2('grupo',$txtIdGrup,': -- Seleccione un grupo --',false,false,'Class="select" onchange="this.form.submit()" name="grupo" id="grupo"');
  }

if($_POST['grupo']>0 ){	
    $sql = "SELECT SGD_GRUP_NOMBRE as ver, ID as ID, SGD_GRUP_NOMBRE as NOMBRE, ACTIVO AS ESTADO, LIDER FROM SGD_GRUPOS WHERE DEPENDENCIA_ID = ".$_POST['dependencia']. "and ID=".$_POST['grupo'];
    $rs =  $db->conn->Execute($sql); 
    $estado = $rs->fields["ESTADO"];
    $lider = $rs->fields['LIDER'];
  }

?>

<html>
<head>
<?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>

<script language="Javascript">
   function nuevoGrupo(){
      if(document.getElementById("nombre").value == ''){
          alert('El nombre del grupo no puede ser vacio.');
      }else{
          document.getElementById("btn_accion").value = "Crear"; 
          document.getElementById('formSeleccion').submit();
      }
  }
  function regresar() {   //window.history.go(0);
    //window.location.href = window.location.href+;
    window.location.reload();
  //window.location.href='<a href="#" ></a>'
  }
  function asignarLider($userId){
    document.getElementById("btn_accion").value = "AsignarLider"; 
    document.getElementById("usuario").value = $userId;
    document.getElementById('formSeleccion').submit();
      
  }
  function esLider(){
    alert('El lider del grupo no puede ser eliminado, asigne otro lider para poder eliminarlo.');
  }
  function eliminarIntegrante($userId){
    document.getElementById("btn_accion").value = "EliminarIntegrante"; 
    document.getElementById("usuario").value = $userId;
    document.getElementById('formSeleccion').submit();
      
  }
  function estadoGrupo(){
          document.getElementById("btn_accion").value = "Estado"; 
          document.getElementById('formSeleccion').submit();
      }
  function agregarIntegrante()
  {
      window.open('adm_nuevo_integrante.php?<?=session_name()."=".session_id()?>&depe='+document.getElementById("dependencia").value+'&grup='+document.getElementById("grupo").value,'', 'scrollbars=yes,menubar=no,height=600,width=1000,resizable=yes,toolbar=no,location=no,status=no');
  }
  
</script>


</head>
<body>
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
                Administraci&oacute;n de Grupos<br>
                <small><?=$tituloCrear ?></small>
              </h2>
            </header>

            <!-- widget div-->
            <div>
              <!-- widget content -->
              <div class="widget-body no-padding">

              <form name="formSeleccion" id="formSeleccion"   action='<?"?".session_name().'='.session_id()?>' method="post">


                <input type='hidden' name='<?=session_name()?>' value='<?=session_id()?>'> 
                <table class="table table-bordered table-striped">
                  <tr border="1">
                        <td height="26" class='titulos5'>Dependencias</td>
                        <td height="26" class='titulos5'>
                          <?echo $dependencias?>
                        </td>
                    </tr>
                    <tr>
                      <td height="26" class='titulos5'>Crear grupo </td>
                      <td height="26" >
                          <label class="input"> Nombre del grupo:</label>
                          <input type="text" id="nombre" name='nombre' >
                       </td>
                       <td height="26" align="center"  >
                       <button  value='Crear' class='btn btn-success' onClick="nuevoGrupo();">Crear</button>
                       <input name="btn_accion" id="btn_accion" type="hidden" >
                       </td>
                    </tr>
                    <tr>
                        <td height="26" class='titulos5'>Grupos</td>
                        <td height="26" class='titulos5'>
                          <?echo $grupos?>
                        </td>
                        <td class='titulos5'><?if($estado){ if($estado && $estado == 't'){ echo '<b>Estado: </b>Activo';}else{ echo '<b>Estado: </b>Inactivo'; }?> <a onClick="estadoGrupo();">Cambiar</a><?}?></td>
                        
                    </tr>
                    <tr border="1">
                        <td height="26" class='titulos5'>Integrantes
                        <input name="usuario" id="usuario" type="hidden" >
                        </td>
                        <td height="26" class='titulos5'>
                          <?if($_POST['grupo']>0){	?>
                            <?php

                                $isql = "SELECT U.ID, USUA_DOC as CODIGO, USUA_NOMB AS USUA_NOMB, USUA_DOC AS CEDULA, USUA_EMAIL AS USUA_EMAIL
                                    FROM USUARIO u JOIN DEPENDENCIA d ON d.depe_codi = ".$_POST['dependencia']." JOIN SGD_GRUPOS g ON g.dependencia_id=d.depe_codi and d.depe_codi=u.depe_codi JOIN SGD_USUARIOS_GRUPOS ug ON ug.USUARIO_ID=u.id AND g.id=ug.grupo_id
                                    where g.id = ".$_POST['grupo']." order by 2";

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
                                        <tH width='15%' align="center">Eliminar</tH>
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
                                        <td class='<?=$leido ?>' width="5%"> <?=$cedula ?> 
                                        </td>
                                        <td class='<?=$leido ?>' width="15%"> <?=$nombref ?> </td>
                                        <td class='<?=$leido ?>' width="15%"> <?=$email ?> </td>
                                        <td class='<?=$leido ?>' width="15%"> <?if($lider==$userId){echo 'Si';}else{echo "<a  onClick='asignarLider(".$userId.")'>Asignar</a>";} ?> </td>
                                        <td class='<?=$leido ?>' width="15%"> <?if($lider==$userId){echo "<a onClick='esLider()'>Eliminar</a>";}else{echo "<a id='btnLider' onClick='eliminarIntegrante(".$userId.")'>Eliminar</a>";} ?> </td>
                                        </tr>
                                        <?php
                                        $rs->MoveNext();
                                    }

                                ?>
                              </tbody>
                              </table>
                            <?}	?>
                        </td>
                        <?if($_POST['grupo']>0){	?>
                        <td width="20%" align="center">
                        <?if($estado){ if($estado && $estado == 't'){ ?><input name="btn_accion" type="submit" class="botones btn-success" id="btn_accion" value="Agregar Integrante" onClick="agregarIntegrante();" accesskey="A">
                        <?}else{ echo '<b>Grupo Inactivo</b>'; }}?>
                        </td>
                        <?}	?>
                      </tr>

                    <tr>
                        <td colspan="3" align="center">
                        <?echo $msg?>
                        </td>
                    </tr>
                  </table>
                  </form>
              </div>
            </div>
          </div>
        </article>
      </div>
    </section>
  </div>
  </body>
<style>
  a{cursor:pointer;}
</style>
  </html>
