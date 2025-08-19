<?php

session_start();

$ruta_raiz = "../../";
if (!$_SESSION['dependencia'])
    header ("Location: $ruta_raiz/cerrar_session.php");

include_once    ("$ruta_raiz/include/db/ConnectionHandler.php");
require_once    ("$ruta_raiz/class_control/Mensaje.php");

$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

//$db->conn->debug = true;
switch($_POST['btn_accion']){

  case 'Crear':
    $nombre = $_FILES['uploadedFile']['name']; 
    $nombre_archivo = utf8_encode(strtr($nombre, " ", "_"));
    $ruta_destino = "$ruta_raiz/tutoriales/videos/";
    move_uploaded_file($_FILES['uploadedFile']['tmp_name'], $ruta_destino . $nombre_archivo);
    chmod($ruta_destino . $nombre_archivo, 0666);
    $sql = "INSERT into SGD_AYUDA (SGD_VIDEO_NOMBRE,SGD_VIDEO_DESCRIPCION,SGD_VIDEO_INTERFAZ) ";
    $sql .= ' values ('."'".$nombre."','".$_POST[desc]."','".$_POST[inter]."')";
    $rs =  $db->conn->Execute($sql); 

  break;
  case 'Eliminar':
    $isql = "SELECT * FROM SGD_AYUDA WHERE ID=".$_POST[id];
    $r=$db->query($isql);
    $nombArchivo =utf8_encode(strtr($r->fields['SGD_VIDEO_NOMBRE'], " ", "_"));
    unlink("$ruta_raiz/tutoriales/videos/$nombArchivo");
    $sql = "DELETE FROM SGD_AYUDA WHERE ID=".$_POST[id];
    $rs =  $db->conn->Execute($sql);

  break;
}


?>

<html>
<head>
<?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>

<script language="Javascript">
   function nuevoVid(){
      if(document.getElementById("desc").value == ''){
          alert('La descripción no puede ser vacia.');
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

  function eliminar($id){
    document.getElementById("btn_accion").value = "Eliminar"; 
    document.getElementById("id").value = $id;
    document.getElementById('formSeleccion').submit();
      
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
                Administraci&oacute;n de videos ayuda usuarios<br>
                <small><?=$tituloCrear ?></small>
              </h2>
            </header>

            <!-- widget div-->
            <div>
              <!-- widget content -->
              <div class="widget-body no-padding">

              <form name="formSeleccion" id="formSeleccion"   action='<?"?".session_name().'='.session_id()?>' method="post" enctype="multipart/form-data">


                <input type='hidden' name='<?=session_name()?>' value='<?=session_id()?>'> 
                <table class="table table-bordered table-striped">
                  <tr border="1">
                        <td height="26" class='titulos5'>Nombre del video (con extension)</td>
                        <td height="26" class='titulos5'>
                        <div>
                          <span>Upload a File:</span>
                          <input type="file" name="uploadedFile" />
                        </div>
                        </td>
                    </tr>
                    <tr>
                      <td height="26" class='titulos5'>Numero de interfaz</td>
                      <td height="26" >
                          <input type="number" id="inter" name='inter' ></input>
                       </td>
                    </tr>
                    <tr>
                      <td height="26" class='titulos5'>Descripción</td>
                      <td height="26" >
                          <textarea type="text" id="desc" name='desc' ></textarea>
                       </td>
                       <td height="26" align="center"  >
                       <button  value='Crear' class='btn btn-success' onClick="nuevoVid();">Crear</button>
                       <input name="btn_accion" id="btn_accion" type="hidden" >
                       </td>
                    </tr>
                    <tr border="1">
                        <td height="26" class='titulos5'>Lista de videos
                        <input name="id" id="id" type="hidden" >
                        </td>
                        <td height="26" class='titulos5'>
                            <?php

                                $isql = "SELECT * FROM SGD_AYUDA ";

                                $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
                                $rs=$db->query($isql);
                                ?>
                                <TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
                                <thead>
                                        <tr  >
                                        <th width='5%' align="center">Nombre del video</tH>
                                        <th width='15%' align="center">Descripción</tH>
                                        <th width='5%' align="center">Interfaz</tH>
                                        <th width='10%' align="center">Eliminar</tH>
                                        </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    while($rs&&!$rs->EOF)  {
                                        $id = $rs->fields['ID'];
                                        $nomb = $rs->fields['SGD_VIDEO_NOMBRE'];
                                        $desc = $rs->fields['SGD_VIDEO_DESCRIPCION'];
                                        $inter = $rs->fields['SGD_VIDEO_INTERFAZ'];
                                        ?> 
                                        <tr >
                                        <td class='<?=$leido ?>' width="15%"> <?=$nomb?> </td>
                                        <td class='<?=$leido ?>' width="15%"> <?=$desc?> </td>
                                        <td class='<?=$leido ?>' width="15%"> <?=$inter?> </td>
                                        <td class='<?=$leido ?>' width="15%"> <a onClick='<? echo "eliminar($id)"; ?>'>Eliminar</a></td>
                                        </tr>
                                        <?php
                                        $rs->MoveNext();
                                    }

                                ?>
                              </tbody>
                              </table>
                        </td>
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
