<?php
    session_start();
    ob_start();
    foreach($_GET as $index=>$values){
       ${$index}=$values;
    }


?>

