<?php

session_start();
/** Orfeogpl
  * @autor Fundacion Correlibre.org
  * @licencia GPL V3+.
  * @fecha 2013/01/31
  *
  */
define('ADODB_ASSOC_CASE', 1);
$krd            = $_SESSION["krd"];
$dependencia    = $_SESSION["dependencia"];
$usua_doc       = $_SESSION["usua_doc"];
$codusuario     = $_SESSION["codusuario"];


if (!$ruta_raiz) $ruta_raiz= "..";    include_once("$ruta_raiz/include/db/ConnectionHandler.php");
	$db = new ConnectionHandler("$ruta_raiz");
  //$db->conn->debug = true
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
?>
<!-- Bootstrap core CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.min.js" integrity="sha384-w1Q4orYjBQndcko6MimVbzY0tgp4pWB4lZ7lr30WKz0vr/aWKhXdBNmNb5D92v7s" crossorigin="anonymous"></script>
<style>
.navbar-custom { 
    background-color: #072146; 
} 
</style>
<body bgcolor="#FFFFFF" topmargin="0">
<nav class="navbar navbar-custom">
  <span class="navbar-brand mb-0 h1" style='color:white'>Guias de usuario</span>
  <input type='button' value='   Cerrar   ' class='botones_largo' onclick='window.close();'>

</nav>
<br>

<div class="container">
		
		<?php
			$isql = "SELECT * FROM SGD_AYUDA ";
			if($_GET['inter']){
				$isql .= ' WHERE SGD_VIDEO_INTERFAZ='.$_GET['inter'];
			}
			$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
			$rs=$db->query($isql);
			$i = 0;
			while($rs&&!$rs->EOF)  {
				$id = $rs->fields['ID'];
				$nomb = $rs->fields['SGD_VIDEO_NOMBRE'];
				$desc = $rs->fields['SGD_VIDEO_DESCRIPCION'];
				$nombArchivo = utf8_encode(strtr($nomb, " ", "_"));
			if($i%3==0 || $i==0 ){
			echo "<div class='card-columns'>";
			}
		?>
		<div class="card ">
			<div class="card-header">
			<?echo substr($nomb, 0, -4);?>
			</div>
			<div class="card-body">
				<div class="container">
				<div class="embed-responsive embed-responsive-16by9 hoverable">
				<video class="embed-responsive-item" controls>
					<source src="<?echo "./videos/$nombArchivo";?>" type="video/mp4">
				</video>
				</div>
				</div>
			</div>
			<div class="card-footer text-muted">
				<?echo $desc;?>
			</div>
		</div>
	
		<?php
			$rs->MoveNext();
			$i++;
			if($i%3==0){
				echo "</div>";
				}
			
		 }
		

         ?>	
</div>
</body>
</html> 
