<?php 

require_once(realpath(dirname(__FILE__))."/ControllerBase.php");
require_once(realpath(dirname(__FILE__)."/../")."/model/EstructuraOrganizacional.php");
require_once(realpath(dirname(__FILE__)."/../")."/model/HistoricoRadicados.php");
require_once(realpath(dirname(__FILE__)."/../")."/model/TipoEstado.php");
require_once(realpath(dirname(__FILE__)."/../")."/model/TipoOrigenRadicado.php");
require_once(realpath(dirname(__FILE__)."/../")."/model/TipoRadicado.php");

class ConsultaController extends ControllerBase{
    protected $estructura;
    protected $historico;
    protected $tipoEstado;
    protected $tipoRadicado;
    protected $tipoOrigen;
    
    protected  $constant=array("maestro"=>"CONS_MAESTRO_RADICACION","radicado"=>"NUMERO_RADICADO",
                                "remitente_id"=>"ID_REMITENTE_O_SOLICITANTE","origen"=>"NOMBRE_ORIGEN_RADICADO",
                                 "fechai"=>"FECHA_RADICACION >","fechaf"=>"FECHA_RADICACION <","tipor"=>"TIPO_RADICADO_O_PQR",
                                 "estado"=>"TIPO_RADICADO_O_PQR","asunto"=>"ASUNTO");
         
    public  function __construct(){
        parent::__construct();
        $this->estructura = new EstructuraOrganizacional() ;
        $this->historico = new HistoricoRadicados();
        $this->tipoEstado = new TipoEstado();
        $this->tipoRadicado = new TipoRadicado();
        $this->tipoOrigen = new TipoOrigenRadicado();
    }
    
    public function index(){
	    $this->smarty->assign("krd",$this->usuarioSession);
	//    $this->smarty->assign("ruta_raiz",$this->ruta_raiz);
	$this->smarty->display('inicio.tpl');
        
     }
     public function search($parametros){
         
         if ($this->usuarioSession == "ADMON" || empty($this->usuarioSession)) {
             $usuario = 'alvarogalvez';
         }else{
             $usuario =$this->usuarioSession;
         }
         
         $inicio=(empty($parametros["start"]))?0:(int)($parametros["start"]);
         $longitud=(empty($parametros["length"]))?20:(int)($parametros["length"]);
        
         foreach ($parametros["filter"] as $key =>$value ){
             if(!empty($value)){
                $params[$this->constant[$key]] =trim($value);
             }
         }
         if(empty($params)){         
            $res = $this->historico->listRadicadosUsuario($this->usuarioSession, $inicio,$longitud);
            $total = $this->historico->totalRegistrosUsuario(array("usuario_actual"=>$usuario));
         
         }else{
             $res = $this->historico->listRadicadosBusqueda($params,$this->usuarioSession, $inicio,$longitud);
             $total = $this->historico->totalRegistrosUsuario($params);
         }
        
         $total = $this->historico->totalRegistrosUsuario($params); 
         
         $resul=0;
         
         if(!empty($res->_numOfRows)){
             $resul = (int)$res->_numOfRows ; 
             $tot =$total->fields["TOTAL"];
         }
         $salida["draw"]=time();
         $salida["data"]=(empty($res->_array))?[]:$res->_array;
         $salida["recordsTotal"]= $tot;
         $salida["recordsFiltered"]= $tot;
         $salida["inicio"]=$inicio;
	 $salida["longitud"]=$longitud;
         return $salida;
         
     }
    
}
?>
