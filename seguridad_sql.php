<?php
function StringClean($valor){
    if(is_string ($valor)) {//Validar si es string
        //validar si es un JSON
        $result=json_decode($valor);
        $isJSON=false;
        if(json_last_error() === JSON_ERROR_NONE){
            $isJSON=true;
        }
        
        if(!$isJSON){
            $valor = strip_tags(trim(filter_var( $valor, FILTER_SANITIZE_FULL_SPECIAL_CHARS )));
            $string_clean = array( "INSERT", "UPDATE", "SELECT", "COPY", "DELETE", "DROP", "DUMP", "LIKE", "FROM", "%", "--", "[", "]", "^", "'\'", "#039;", "!", "?", "&" );
            $cambio = str_ireplace( $string_clean, '', $valor);
            $cambio = str_replace('aacute;',utf8_encode(chr(225)),$cambio);
            $cambio = str_replace('eacute;',utf8_encode(chr(233)),$cambio);
            $cambio = str_replace('iacute;',utf8_encode(chr(237)),$cambio);
            $cambio = str_replace('oacute;',utf8_encode(chr(243)),$cambio);
            $cambio = str_replace('uacute;',utf8_encode(chr(250)),$cambio);
            $cambio = str_replace('ntilde;',utf8_encode(chr(241)),$cambio);
            $cambio = str_replace('Aacute;',utf8_encode(chr(193)),$cambio);
            $cambio = str_replace('Eacute;',utf8_encode(chr(201)),$cambio);
            $cambio = str_replace('Iacute;',utf8_encode(chr(205)),$cambio);
            $cambio = str_replace('Oacute;',utf8_encode(chr(211)),$cambio);
            $cambio = str_replace('Uacute;',utf8_encode(chr(218)),$cambio);
            $cambio = str_replace('Ntilde;',utf8_encode(chr(209)),$cambio);
            $cambio = str_replace("'", utf8_encode(chr(39)), $cambio);
            $cambio = str_replace('uuml;',utf8_encode(chr(252)),$cambio);
            $cambio = str_replace('Uuml;',utf8_encode(chr(220)),$cambio);
            return $cambio;
        }else{
            return $valor;
        }
        
    } else {
        return $valor;
    }
}
