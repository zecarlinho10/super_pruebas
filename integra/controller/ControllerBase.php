<?php 


class ControllerBase{
    protected $smarty;
    protected $usuarioSession;
    protected $ruta_raiz;
    public  function __construct(){
        define ('SMARTY_DIR', realpath(dirname(__FILE__)."/../../") .'/include/Smarty/libs/');
	define ('SMARTY_LIBRARY', SMARTY_DIR . 'Smarty.class.php');
	include (realpath(dirname(__File__)."/../")."/config/config.php"); 
        include(SMARTY_DIR . 'Smarty.class.php');
        $this->smarty= new Smarty();
	$this->smarty->template_dir = realpath(dirname(__FILE__))."/../view/";
        $this->smarty->compile_dir = $bodega . '/tmp/';
        $this->smarty->config_dir = './configs/';
        $this->smarty->cache_dir = $bodega . '/tmp/';
        $this->smarty->left_delimiter = '<!--{';
	$this->smarty->right_delimiter = '}-->';
	if($ruta_raiz === "/"){
		$ruta_raiz = "../";//$_SERVER['REQUEST_URI'];
	}
        $this->smarty->assign("ruta_raiz",$ruta_raiz);

    }

    public function setUsuarioSession($usuario){
        $this->usuarioSession=$usuario;
    }
    public function getUsuarioSession($usuario){
        return $this->usuarioSession;
    }
}


?>
