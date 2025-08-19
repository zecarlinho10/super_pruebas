<?php
/*
  Esta clase Transforma los xml de las facturas en arboles
  de los que se puede sacar la información de terceros, valor de la factura
  y el numero o identificador de la factura
*/
class ParserXmlFactura{
    private $ruta;
    private $contenido;
    private $parser;
    private $tree = array();
    private $tags = array();
    private $dict = array();
    public function content($parser,$data) {
      #  echo "\nlevel:".$this->level."\n";
        $key = $this->addKeys();
        if(!in_array($key,$this->dict)){
        $this->dict[$key]=$data;
    }else{
        $this->dict[$key]=array($this->dict[$key],$data);
    }
    }
    public function start_tag($parser, $name)
    {
        $tag  = explode(':',$name);
        $this->tags[]=end($tag);
    }
       
    public function end_tag($parser,$name) {
        $tag  = explode(':',$name);
        if(end($tag) == end($this->tags)){
            array_pop($this->tags);
        }
    }
    private function setParser(){
        xml_set_element_handler($this->parser,
                                array(&$this,"start_tag"),
                                array(&$this,"end_tag")); 
        xml_set_character_data_handler($this->parser,
                                       array(&$this,"content"));
    }
    function __construct() {
        $this->parser =  xml_parser_create_ns();
        $this->setParser();
    }
    function getInfo($url){
        $this->ruta = $url;
        $this->contenido = file_get_contents($this->ruta);
        xml_parse($this->parser,$this->contenido);
        $this->extractData();
    }
    public function getDict(){
        return $this->dict;
    }
    public function showDict(){
        var_dump($this->dict);
    }
    public function addKeys(){
        $key = "";
        foreach($this->tags as $element){
        $key .= '.'.$element;
        }
        return $key;
    }
    public function getTree(){
        return $this->tree;
    }
    public function extractData(){
        $tercero = array();
        $monto = array();
        $factura = array();
	$nota = array();
        foreach($this->dict as $key => $value){
          $existe = strpos($key,"ACCOUNTINGSUPPLIERPARTY");
          if(is_numeric($existe)){
              $tercero[$key]=$value;
          }
          $existT = strpos($key,".LEGALMONETARYTOTAL");
          $existM = strpos($key,"DOCUMENTCURRENCYCODE");
          if(is_numeric($existT) || is_numeric($existM)){
              $keyval = explode('.',$key);
              $monto[end($keyval)]=$value;
          }
          $existD = strpos($key,"DOCUMENTCONSECUTIVE");
          $existI = strpos($key,".INVOICE.ID");
          if(is_numeric($existD) || is_numeric($existI) ){
              $keyval = explode('.',$key);
              $factura[end($keyval)]=$value;
	  }
	  $existN = strpos($key,'NOTE');
	  if(is_numeric($existN)){
		  $keyval = explode('.',$key);
		  $nota[end($keyval)]=$value;
	  }
      }
        
          $this->tree['tercero']=$tercero;
          $this->tree['valores']=$monto;
          $this->tree['factura']=$factura;
	  $this->tree['nota']=$nota;
    }
    public function extractTercero(){
	    $tarcero = array();
	    foreach($this->tree['tercero'] as $key => $value){
		    $existId = strpos($key,'IDENTIFICATION.ID');
		    if(is_numeric($existId) ){
			$tercero['id']=$value;
		    }
		    $existNombre = strpos($key,'PARTYNAME.NAME');
		    if(is_numeric($existNombre)){
			    $tercero['name']=$value;
		    }
	    }    
	    return $tercero;
    }
    public function getFacturaId(){
	    $facturaID ="";
	    foreach($this->tree['factura'] as $key =>$value){
          	$existD = strpos($key,"DOCUMENTCONSECUTIVE");
	    	if(is_numeric($existD)  ){
			$facturaID = $value;
			return $facturaID;
		}else{
              		$facturaID=$value;
          	}	    	
	    }
	    return $facturaID;
    }
    public function getValor(){
	    $valorTotal = "";
	    foreach($this->tree['valores'] as $key => $val){
		    if($key==='LINEEXTENSIONAMOUNT'){
			    return $val;
		    }else{
			if($key==='PAYABLEAMOUNT')
				$valorTotal = $val;

			}		    
	    }
	    return $valorTotal;
    }
    public function getMoneda(){
	    $moneda = "COP";
	    foreach($this->tree['valores'] as $key =>$val){
		if($key ==='DOCUMENTCURRENCYCODE'){
			return $val;
		}
	    }
	    return $moneda;
    }
}
/*
Ejemplo de funcionamiento:
$ruta = './170-2.xml';
$parse = new ParserXmlFactura();
$parse->getInfo($url);
$arbol  = $parse->getTree();

*/
?>

