<?php
//echo "subi firmas"; exit;
$lim_tam = "1024000";
$lim_width="250";
$lim_height="150";
$image_firma_name = $_FILES['file1']['name'];
$image_firma_size = $_FILES['file1']['size'];
$image_firma_type = $_FILES['file1']['type'];
$iimage_firma_upload = $_FILES['file1']['tmp_name'];
list($width,$height) = getimagesize($iimage_firma_upload);
$p12_firma_name = $_FILES['file2']['name'];
$p12_firma_size = $_FILES['file2']['size'];
$p12_firma_type = $_FILES['file2']['type'];
$p12_firma_upload = $_FILES['file2']['tmp_name'];


if($_FILES['file1']['error']==1){
print "
<script>
alert('El Archivo supera el límite de tamaño, por favor seleccione un archivo diferente.')

</script>
";
}else if($file1_size>$lim_tam){
print "
<script>
alert('El Archivo supera el límite de tamaño, por favor seleccione un archivo diferente.')

</script>
";
/*}else if($width!=$lim_width && $height!=$lim_height){
  print "
<script>
alert('El Archivo de la firma debe tener 250px de ancho y 150px de alto.')

</script>
";*/
}else {
  if($_FILES['file1']['tmp_name']) {
    if (strlen($clavefm) > 4) {
        /*Encriptar nombre archivo firma mecanica*/
          function encrypt($data,$key)
        {
            $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
            $encrypted=openssl_encrypt($data, "aes-256-cbc", $key, 0, $iv);
            // return the encrypted string with $iv joined
            return base64_encode($encrypted."::".$iv);
        }
        $key = $clavefm;
        $string= trim($usua_doc) .'.png';
        do {
          $encryptado=encrypt($string,$key);
          $pos = strpos($encryptado, '/');
        } while ($pos);


      // Nótese el uso de ===. Puesto que == simple no funcionará como se espera
      // porque la posición de '/' está en el 1° (primer) caracter.
        $bodega_firmas2=$ruta_raiz.'/bodega/datos/firmas/';
        $uriFile1=$bodega_firmas2.$encryptado;

        /*Fin Encriptar nombre archivo firma mecanica*/
      // $db->conn->debug=true;


        $nextval = $db->nextId("usuf_firma_id_seq");
        if ($nextval==-1) {
          echo "<span class='etextomenu'>No se encontro la secuencia usuf_firma_id_seq ";
        } else {
          $record[0]=$nextval;
          if (move_uploaded_file($_FILES['file1']['tmp_name'],$uriFile1)) {
            $record[1]= "'" . $encryptado . "'";

            echo "El archivo para firma mecánica es válido y fue cargado exitosamente.\n";
          } else {
            $record[1]="''";
            echo "No se cargó el archivo de firma mecánica.\n";
          }
        }

      }else {
        ?> <script>
          alert("Debe digitar clave para cargar archivo de firma mecanica; ella debe tener de 5 a 15 caracteres");
          </script>
        <?php
      }
  }
  $cargo="'".$_POST['usua_cargo']."'";
  $bodega_firmas=$ruta_raiz.'/bodega/firmas/';
  $uriFile2=$bodega_firmas.$usua_doc.'.p12';
  if (move_uploaded_file($_FILES['file2']['tmp_name'],$uriFile2)) {
    $record[2]="'" . $uriFile2 . "'";
      echo "El archivo es válido y fue cargado exitosamente.\n";
  } else {
    $record[2]="''";
  }
//*******Falta definir la capa de persistencia********//
          $isql = "select * from usuf_firma where usua_login='$krd'";
          $rsu=$db->query($isql);
          if (!$rsu->EOF) {
              /* borrar archivo anterior */
              $usuf_archivofirma = $rsu->fields["USUF_ARCHIVOFIRMA"] ;
              $uriFileAnt=$bodega_firmas2.$usuf_archivofirma;
              if (file_exists($uriFileAnt)) {
                unlink($uriFileAnt);  //borra archivo
              }
              /* fin borrar archivo anterior */
              $record3["USUA_LOGIN"]="'".$krd."'";
              $record4["USUF_ARCHIVOP12"]=$record[2];
              $record4["USUF_ARCHIVOFIRMA"]=$record[1];
              $record4["USUA_CARGO"]=$cargo;
              $db->update("USUF_FIRMA", $record4, $record3);
              $sgd_ush_modcod = 102;
          } else {
            $isql="insert into usuf_firma  (id,usua_login,usuf_archivop12,usuf_archivofirma,usua_cargo) values ($record[0],'$krd',$record[2],$record[1],$cargo)";
            $db->query($isql);
            $sgd_ush_modcod = 101;
          }
          /* insertar en el historico de administración de usuarios */
          $sgd_ush_admcod = $usua_codi;
          $sgd_ush_admdep = $dependencia;
          $sgd_ush_admdoc = trim($usua_doc);
          $sgd_ush_usucod = $usua_codi;
          $sgd_ush_usudep = $dependencia;
          $sgd_ush_usudoc = trim($usua_doc);
          $sgd_ush_fechevento = "now()";
          $sgd_ush_usulogin = $krd;
          $isql = "insert into sgd_ush_usuhistorico values($sgd_ush_admcod,$sgd_ush_admdep,'$sgd_ush_admdoc',$sgd_ush_usucod,$sgd_ush_usudep,'$sgd_ush_usudoc',$sgd_ush_modcod,$sgd_ush_fechevento,'$sgd_ush_usulogin')";
          $db->query($isql);

//****************************************************//
}
?>
