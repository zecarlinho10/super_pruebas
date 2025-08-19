<?php


class WSSoapClient extends SoapClient
{
    
    private $OASIS = 'http://docs.oasis-open.org/wss/2004/01';
    private $username;
    private $password;
    private $passwordType;
    


    ### Set WS-Security credentials
    public function __setUsernameToken($username, $password, $passwordType)
    {
        $this->username = $username;
        $this->password = $password;
        $this->passwordType = $passwordType;
    }
    


    ### Overwrites the original method adding the security header.
    ### As you can see, if you want to add more headers, the method needs to be modified
    public function __call($function_name, $arguments)
    {
        $this->__setSoapHeaders($this->generateWSSecurityHeader());
        return parent::__call($function_name, $arguments);
    }
        
    
    


    ### Generate password digest
    ### Using the password directly may work also, but it's not secure to transmit it without encryption.
    ### And anyway, at least with axis+wss4j, the nonce and timestamp are mandatory anyway.
    ### @return string   base64 encoded password digest4
    private function generatePasswordDigest()
    {
        $this->nonce = mt_rand();
        $this->timestamp = gmdate('Y-m-d\TH:i:s\Z');
        
        $packedNonce = pack('H*', $this->nonce);
        $packedTimestamp = pack('a*', $this->timestamp);
        $packedPassword = pack('a*', $this->password);
        
        $hash = sha1($packedNonce . $packedTimestamp . $packedPassword);
        $packedHash = pack('H*', $hash);
        
        return base64_encode($packedHash);
    }
    




    ### Generates WS-Security headers
    ### @return SoapHeader
    private function generateWSSecurityHeader()
    {
        

        if ($this->passwordType === 'PasswordDigest')
        {
            //$password = $this->generatePasswordDigest();
            //echo "<br>Linea 82 password: ".$password;
            $nonce = sha1($this->nonce);
        }
        elseif ($this->passwordType === 'PasswordText')
        {
            $password = $this->password;
            $nonce = sha1(mt_rand());
        }
        else
        {
            return '';
        }
        

        $password = sha1($this->password);
        
        //$nonce = sha1(mt_rand());
        $this->timestamp = gmdate('Y-m-d\TH:i:s\Z');
        echo "<br>Linea 86 Password: ".$password;



    $nonce = "xyGf8zV0jY/ubRveaD0Rbg==";

        $xml = '<wsse:Security SOAP-ENV:mustUnderstand="1" xmlns:wsse="' . $this->OASIS . '/oasis-200401-wss-wssecurity-secext-1.0.xsd">
                    <wsse:UsernameToken>
                        <wsse:Username>' . $this->username . '</wsse:Username>
                        <wsse:Password Type="' . $this->OASIS . '/oasis-200401-wss-username-token-profile-1.0#' . $this->passwordType . '">' . $password . '
                        </wsse:Password>
                        <wsse:Nonce EncodingType="' . $this->OASIS . '/oasis-200401-wss-soap-message-security-1.0#Base64Binary">
                            xyGf8zV0jY/ubRveaD0Rbg==
                        </wsse:Nonce>';
        
        //echo "<br><br>valor del XML 1: ".$xml;


        if ($this->passwordType === 'PasswordDigest')
        {
            $xml .= "\n\t" . '<wsu:Created xmlns:wsu="' . $this->OASIS . '/oasis-200401-wss-wssecurity-utility-1.0.xsd">' . $this->timestamp . '</wsu:Created>';
        }
       
        $xml .= ' </wsse:UsernameToken> </wsse:Security>';
        
        //echo "<br><br>valor del XML 2: ".$xml;

        return new SoapHeader($this->OASIS . '/oasis-200401-wss-wssecurity-secext-1.0.xsd','Security', new SoapVar($xml, XSD_ANYXML),false);
    }
}


?>

