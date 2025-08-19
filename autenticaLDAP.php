<?php
function checkldapuser($username,$password,$ruta_raiz='.'){
  include "$ruta_raiz/config.php";
  //Cambiamos la versión del LDAP a la version 3 soportada por defecto por Microsoft
  // y soportar UTF8 en usuarios y contraseñas.	

  /*Si se tiene dos o más direcciones ldap se debe definir las variables 
   $ldapServer y $ldapPort como arrays, si no se cumple se conecta solo al
   servidor configurado*/
  $connect = false;
  if(is_array($ldapServer) && is_array($ldapPort)){
      for($i=0;$i<count($ldapServer);$i++){
          if(!$connect){
              ldap_set_option($ldapServer[$i], LDAP_OPT_PROTOCOL_VERSION, 3);
              if($connect=ldap_connect($ldapServer[$i], $ldapPort[$i])){
                  break;
              }
          }
      }
  }else{
      ldap_set_option($ldapServer, LDAP_OPT_PROTOCOL_VERSION, 3);
      $connect=ldap_connect($ldapServer, $ldapPort);
  }
  if($connect){ 
   if(isset($dominioLdap)){
      $username = "$username@$dominioLdap";
   }else{
      $username = "$username";
   }
   $ldapbind = ldap_bind($connect, $username, $password);
   if ($ldapbind) {
     return '1';
      
      } else {                                 
       $mensajeError = "No se ha podido Conectar al Servidor Ldap con el Usuario $username";
       return $mensajeError;
    }
  }else{
	 $mensajeError = "No se ha podido Conectar al Servidor Ldap ";
     return $mensajeError;
  }
  
	
}	

  

?>


