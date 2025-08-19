<?php
//ini_set("display_errors",1);
/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of sgdCloud-class
 *
 * @author Deimont
 */
include_once "modeloOwncloud.php";

class sgdCloud {

//put your code here
    private $rutaClou;
    private $ruta_raiz;
    private $modelo;
    private $userCloud;
    private $userLogin;

    public function getUserCloud() {
        return $this->userCloud;
    }

    public function setUserCloud($userCloud) {
        $this->userCloud = $userCloud;
    }

    public function getUserLogin() {
        return $this->userLogin;
    }

    public function setUserLogin($userLogin) {
        $this->userLogin = $userLogin;
    }

    public function getRutaClou() {
        return $this->rutaClou;
    }

    public function setRutaClou($rutaClou) {
        $this->rutaClou = $rutaClou;
    }

    public function __construct($ruta, $ruta_raiz) {
        $this->rutaClou = $ruta;
        $this->ruta_raiz = $ruta_raiz;
        $this->modelo = new modeloOwnCloud($ruta_raiz);
    }

    function dataUser() {
        $data = $this->modelo->consultar();
        return $data;
    }

    function clouduser() {
        exec("ls  " . $this->rutaClou, $data);
        for ($i = 0; $i < count($data); $i++) {
            if (substr($data[$i], 0, -1) == 'digitalizador' || $data[$i] == 'deimont')
                $option.="<option>" . $data[$i] . "</option>";
        }
        return "<select id='user'  name='user'>$option</select >";
    }

    function ListarImagenes($ruta_owonclod, $usA, $carpS, $user, $listaCombo) {
        $resp = '';
        for ($index = 0; $index < count($usA); $index++) {
            $data = '';
	          exec("ls -lh --full-time " . $ruta_owonclod . "/" . $usA[$index] . "/files/$carpS/ | awk '{ print $9,$5,$6,$7,$10,$11 }'", $data);
            if (count($data) > 0)
            $resp.= "<thead><tr style='background :#4682B4'><th colspan=10 align='center'><b>" . $usA[$index] . "<b></th></tr>"
                    . "<tr >".
                      '<th id="headerName" style="background :#B0C4DE">
                        <span class="name">Nombre</span>              </th>
                    <th id="headerSize" style="background :#B0C4DE">Tamaño</th>
                    <th id="headerDate" style="background :#B0C4DE"> <span id="modified">Fecha</span>	</th>
                    <th id="headerDate" style="background :#B0C4DE"> <span id="modified">Paginas</span>	</th>
                    <th id="headerDate" style="background :#B0C4DE"> <span id="modified">Descripci&oacute;n</span>	</th>
                    <th id="headerDate" style="background :#B0C4DE"> <span id="modified">Clasificaci&oacute;n Documental</span>  </th>
                    <th id="headerDate" style="background :#B0C4DE">  <span id="modified">Acci&oacute;n</span>	</th>
                </tr>
            </thead>
            <tbody id="fileList">  <script type="text/javascript">
                    var publicListView = false;</script>';
            for ($i = 1; $i < count($data); $i++) {
                $g = explode(' ', $data[$i]);
                $name = trim($g[0]." ".$g[4]." ".$g[5]);
                $ext = substr($name, -3);
                $size = $g[1];
                $size2 = (integer) $g[1];
                $fecha = $g[2];
                $result = '';
                if (($i % 2) == 0)
                        $styyle = 'background :#fff';
                    else
                        $styyle = 'background : rgb(228, 232, 247)';
                    $tppeso = substr($size, -1);
                    switch ($tppeso) {
                        case 'K':
                            $tamano = $size2;
                            break;
                        case 'M':
                            $tamano = $size2 * 1024;
                            break;
                        case 'G':

                            $tamano = $size2 * 2048;
                            break;
                    }
                    if ($ext == 'pdf' or $ext == 'PDF') {
                            $result = '';
                             $script = " pdfinfo $ruta_owonclod/" . $usA[$index] . "/files/$carpS/$name | grep Pages|awk '{print $2}'";
                             $script = " pdfinfo '$ruta_owonclod/$user/files/$carpS/$name' | grep Pages|awk '{print $2}'";
                            exec($script, $result);
                            $num_pag = $result[0]=='file'?1:$result[0];
                        } else {
                            $num_pag=1;
                        }

              $diatra = $this->diasTramite($fecha);
              $hora = substr($g[3], 0, 5);
              if ($listaCombo) {
                  $Combo = "<select id='tp$name' style='width: 170px;' name='tpdoc'><option value='-'>Seleccione TIPO DOC</option>
                <option value='0'>Indefinido</option>  $listaCombo</select>";

                  /*$Combo .= "<select id='comentario$name' style='width: 170px;' name='tpdoc'><option value='-'>Seleccione Comentario</option>
                  <option >Anexo al radicado.</option>
                  <option >Documento entregado.</option>
                  <option >Documento devuelto. (Devolución).</option>
                  <option >Acuse de recibo.(Guía del envió).</option>
                  </select>";*/
                //$jsfuntion = "subir2('div$name','$name',0,'" . $usA[$index] . "','$tamano','tp$name','comentario$name')";
                $jsfuntion = "subir2('div$name','$name',0,'" . $usA[$index] . "','$tamano','tp$name')";
              } else {
            $Combo = "";
						$k=$i-1;
                        $jsfuntion = "subir('div$name','$name',$num_pag,'" . $usA[$index] . "','$tamano','3','$k')";
                    }
                    $resp.="<tr data-id='$i' data-file='$name' data-type='file' data-mime='application/pdf' style='$styyle' data-size='$size' >
				<td class='filename svg ui-draggable ui-droppable'><img width='22' src='".$this->ruta_raiz."/img/icono_pdf.jpg'>
					<span class='nametext'> $name	</span>
				</td>

				<td class='filesize' style='text-align:center' title='$size' >$size</td>
				<td class='date' style='text-align:center'><span class='modified' title='$fecha, $hora' >$fecha  ($diatra días)</span></td>
        <td class='pag' style='text-align:center'> $num_pag  </td>
        <td class='pag' style='text-align:center'> <input type='text' name='desc' id='desc' value=''> </td>
        <td class='pag' style='text-align:center'> <input type='text' name='tDocumento' size='50' id='tpDesc_".str_replace(".","",$name)."' value='' ></td>
        <input type='hidden' name='tDocumento' size='5'  id='tpCodigo_".str_replace(".","",$name)."' value='' >
        <td > <div id='div$name'>";
              $resp.="$Combo<input type='button' class='btn btn-primary' value='Subir' onclick=\"$jsfuntion;\">";
              $resp.="</div> </td></tr>";
        }
        }
        echo $resp;
    }

    function ListarImagenesAvanzada($ruta_owonclod, $usA, $carpS, $user, $listaCombo,$carp_owonclod) {
        $resp = '';
        for ($index = 0; $index < count($usA); $index++) {
            $dataRadi = '';
            $comando = "ls -lh --full-time " . $ruta_owonclod . "/" . $usA[$index] . "/files/$user/$carpS/ | grep '-' | awk '{ print $9,$5,$6,$7 }'";
            $comando = "ls -lh --full-time " . $ruta_owonclod . "/".$usA[$index]."/files/$carpS/ | grep '-' | awk '{ print $9,$5,$6,$7 }'";
            exec($comando, $data);
//echo "*$comando*";
//var_dump($data);
            if ($data) {
                $resp.= "<thead><tr style='background :#4682B4' ><th colspan=4 align='center'><b>" . $usA[$index] . "<b></th>
                        </tr>"
                        . '<tr style="background :#B0C4DE" class="titulo1"><th id="headerName" style="width: 300px">
                            <span class="name">Nombre</span>              </th>
                        <th id="headerSize">Tamaño</th>
                        <th id="headerDate" style="width: 200px"> <span id="modified">Fecha</span>	</th>
                        <th id="headerDate" style="width: 100px"> <span id="modified">P&aacute;ginas</span>	</th>
                        <th id="headerDate">  <span id="modified">Acci&oacute;n</span>	</th>
                    </tr>
                </thead>
                <tbody id="fileList">  <script type="text/javascript">
                        var publicListView = false;</script>';
                $a = 1;
                $dataRadi = '';
                for ($i = 0; $i < count($data); $i++) {
                    $g = explode(' ', $data[$i]);
                    $daddd = explode('.', $g[0]);
                    $radi = $daddd[0];
                    $radi2[$i] = $daddd[0];

                    $name[$i] = $g[0];
                    $ext[$i] = $daddd[1]; //substr($name[$i], -3);
                    $size[$i] = $g[1];
                    $size2[$i] = (integer) $g[1];
                    $fecha[$i] = $g[2];
                    //    echo is_int($radi)." * ".$radi;
                    if ($radi > 0) {
                         if ( $carpS == 'ENTRADA' || $carpS != 'ENTRADA') {
                        if ($a == 1) {
                                $dataRadi.="'".$radi."'";
                            } else
                                $dataRadi.=',' . "'".$radi."'";
                            $a = 2;
                        }
                    }
                }
                $data = '';
                if ($dataRadi)
                    $dataRadIma = $this->modelo->consultarRadicados($dataRadi);


                for ($pp = 0; $pp < $i; $pp++) {
                    if ($ext[$pp] == 'pdf' or $ext[$pp] == 'PDF' or $ext[$pp] == 'TIF' or $ext[$pp] == 'tif' or $ext[$pp] == 'TIFF' or $ext[$pp] == 'tiff') {
                        if (($pp % 2) == 0)
                            $styyle = 'background :#fff';
                        else
                            $styyle = 'background : rgb(228, 232, 247)';
                        $tppeso = substr($size[$pp], -1);
                        switch ($tppeso) {
                            case 'K':
                                $tamano = $size2[$pp];
                                break;
                            case 'M':
                                $tamano = $size2[$pp] * 1024;
                                break;
                            case 'G':

                                $tamano = $size2[$pp] * 2048;
                                break;
                        }
                        if ($ext[$pp] == 'pdf' or $ext[$pp] == 'PDF') {
                            $result = '';
                            $script = " pdfinfo $ruta_owonclod/" . $usA[$index] . "/files/$user/$carpS/$name[$pp] | grep Pages|awk '{print $2}'";
                            $script = " pdfinfo $ruta_owonclod/".$usA[$index]."/files/$carpS/$name[$pp] | grep Pages -a |awk '{print $2}'";
                            exec($script, $result);
                            $num_pag = $result[0];
                        } else {
                            $num_pag = 1;
                        }
                        $diatra = $this->diasTramite($fecha[$pp]);
                        $hora = substr($g[3], 0, 5);
                        $Combo = "";

                        $resp.="<tr data-id='$pp' data-file='' data-type='file' data-mime='application/pdf' style='$styyle' data-size='{$size[$pp]}' >
				<td class='filename svg ui-draggable ui-droppable'><img src='".$this->ruta_raiz."/img/icono_pdf.jpg' width='22'>
          <span class='documento'  id='obj_{$pp}' nombrearchivo='{$name[$pp]}'>{$name[$pp]}</span>
          <div  class='documentox' id='img_obj_{$pp}' nombreItem='{$pp}'> </div>
        </td>
				<td class='filesize' style='text-align:center' title='{$size[$pp]}' >{$size[$pp]}</td>
				<td class='date' style='text-align:center'><span class='modified' title='{$fecha[$pp]}, $hora' >{$fecha[$pp]}  ($diatra días)</span></td>
                                <td class='pag' style='text-align:center'> $num_pag  </td>";
                          if ($num_pag > 0) {


                            if ($dataRadIma[$radi2[$pp]]['radi']) {
                                if ($dataRadIma[$radi2[$pp]]['path']) {
                                  $EXTdata = substr($dataRadIma[$radi2[$pp]]['path'], -3);
                                    if ($EXTdata == 'pdf' or $EXTdata == 'PDF' or $EXTdata == 'TIF' or $EXTdata == 'tif') {
                                        $accionX = 'Modificar';
                                        $clasbtn = 'class="btn btn-danger"';
                                        $aaX = 1;
                                        //$color = 'red';
                                        $color = '';
                                    } else {
                                        $accionX = 'Definitivo';
                                        $aaX = 2;
                                        $clasbtn = 'class="btn btn-info"';
                                        //$color = 'BLUE';
                                        $color = '';
                                    }
                                } else {
                                    $accionX = 'Subir';
                                    $aaX = 0;
                                    $color = '';
                                    $clasbtn = 'class="btn btn-primary "';
                                }
                                $jsfuntion = "subir('div{$name[$pp]}','{$name[$pp]}',$num_pag,'" . $usA[$index] . "','$tamano',{$aaX})";
				if($_SESSION['usua_perm_modifica'] ==false  && $_SESSION["usua_perm_nextcloud"] == false){
					$jsfuntion="alert('No cuenta con el permiso para modificar')";
				}
                                $resp.="<td bgcolor='$color' > <div id='div{$name[$pp]}'>$Combo<input type='button' $clasbtn value='{$accionX}' value='bt{$name[$pp]}' onclick=\"$jsfuntion;\"></div> </td>";
                                if ( $ext[$pp] == 'pdf' or $ext[$pp] == 'PDF') {
                                    $jsfuntion = "subirf('divf{$name[$pp]}','{$name[$pp]}',$num_pag,'" . $usA[$index] . "','$tamano',{$aaX})";
                                  }
                            } else {
                                $pathCompleto = $carp_owonclod.$usA[$index]."/files/ENTRADA/".$name[$pp];
                                $resp.="<td  > <div id='div{$name[$pp]}'> <a href='#modalPl' data-toggle='modal' data-target='#modalPl' class='btn btn-primary' onclick='mostrar(\"$pathCompleto\")'>Renombrar</a></div> </td>";
                                }
                        }

                        $resp.="</tr></tbody>";
                    }
                }
            }
        }
        echo $resp;
    }

    function ListarRadSinImagenes($depe, $fechI, $fechF) {
        $data = $this->modelo->radSinIma($depe, $fechI, $fechF);
        $resp.="<table class='table table-bordered' ><tr >
            <th style='width:3px'>#</th>
            <th style='width:10px'>Radicado</th>
            <th style='width:10px;white-space: nowrap'>Radi fecha</th>
            <th>Asunto</th><th style='width:10px'>Radicador</th><th style='width:10px'>Depe. Actu</th></tr>";

        for ($i = 0; $i < count($data); $i++) {
            if (($i % 2) == 0)
                $styyle = 'background :';
            else
                $styyle = 'background :';
            $a = $i + 1;
            $resp.="<tr  style='$styyle' >
                          <td class='leidos' style='border:1px'>{$a}</td>
                          <td  class='leidos' style='border:1px'>{$data[$i]['radi']}</td>
                          <td class='leidos' style='border:1px'>{$data[$i]['fech']}</td>
                          <td class='leidos' style='border:1px solid white;white-space: pre-line'>{$data[$i]['asun']}</td>
                          <td class='leidos' style='border:1px'>{$data[$i]['login']}</td>
                          <td class='leidos' style='border:1px'>{$data[$i]['depeA']}</td></tr>";
        }
        echo $resp . "</table>";
    }

    function diasTramite($fech) {
        $fec = explode(' ', $fech);
        $fec2 = explode('-', $fec[0]);
        $ano1 = $fec2['0'];
        $mes1 = $fec2['1'];
        $dia1 = $fec2['2'];
        $ano2 = date('Y');
        $mes2 = date('m');
        $dia2 = date('d');
        $timestamp1 = mktime(0, 0, 0, $mes1, $dia1, $ano1);
        $timestamp2 = mktime(4, 12, 0, $mes2, $dia2, $ano2);
        $segundos_diferencia = $timestamp1 - $timestamp2;
        $dias_diferencia = $segundos_diferencia / (60 * 60 * 24);
//obtengo el valor absoulto de los días (quito el posible signo negativo)
        $dias_diferencia = abs($dias_diferencia);

//quito los decimales a los días de diferencia
        $dias_diferencia = floor($dias_diferencia);

        return $dias_diferencia;
    }

    function subir($rutaArch, $arch, $dependencia, $codusuario, $id_rol, $pages, $obs) {
        $rad = current(explode('.',$arch));
        $r = "";
        if($_POST["r"]) $r = $_POST["r"];
        if(empty($r) || $r=="undefined"){
            $obs = "Asociar Imagen a Radicado.";
            $codTx = 22;
         }else{
             $obs =  "Imagen Modificada: ".$r;
             $codTx = 23;
          }
            $this->modelo->actualizar($rutaArch, $rad, $arch, $id_rol, $codusuario, $dependencia, $pages, $obs, $codTx  );
            return "Actualizado con &eacute;xito";
    }

    function subirf($rutaArch, $arch, $dependencia, $codusuario, $id_rol, $pages) {
        $rad = substr($arch, 0, 14);
        /*         * * validacion ** */
        if ($this->validar($rad) == 'no') {
            $this->modelo->actualizarf($rutaArch, $rad, $arch, $id_rol, $codusuario, $dependencia, $pages, 'Asociar Imagen a Radicado 3');
            return "Actualizado con &eacute;xito";
        } else {
            return "Elradicado ya tiene imagen";
        }
    }

    function subirR($rutaArch, $arch, $dependencia, $codusuario, $id_rol, $pages, $peso, $obs) {
			$radi = substr($arch, 0, 14);
			/*         * * validacion ** */
			if (!$obs) {
					$observacion = 'Asociar Imagen a Radicado';
			} else {
					$observacion = 'Modificar imagen Radicado ' . $obs;
			}
			if ($this->validar($radi)) {
				$a = $this->modelo->actualizar($rutaArch, $radi, $arch, $id_rol, $codusuario, $dependencia, $pages, $observacion, $observacion);
				//anexos
				if ($a == 'error')
						return "No se pudo realizar la operacion con  El radicado";
				$tipo = substr($radi, -1);
				$resp2 = $this->modelo->consultarNumAnex($radi);
				$anex_codi = $resp2['code'];
				$status = $resp2['status'];
				$ext = 'pdf';
				$auxsololect = "S";
				$anexDesc = $desc . 'Imagen del radicado ' . $radi;
				$anex = $this->modelo->anex_tipo_ext($ext);
				$auxnumero = substr($anex_codi, -5);
				$codigoExtension = $anex['codi'];
				$ext = strtolower($ext);

				$archivo = trim($radi . '_' . $auxnumero . '.' . $ext);
				$archivoconversion = $arch; //trim('1') . trim(trim($radi) . '_' . $auxnumero . '.' . trim($ext));
				$peso = 0;
				if ($status == 'Nuevo' && substr($radi, -1)!= '2')
						$anex = $this->modelo->grabarAnexo($radi, $anex_codi, $codigoExtension, $peso, $auxsololect, $_SESSION['krd'], $anexDesc, $auxnumero, $archivoconversion, $dependencia, $rutaArch, $arch, 0, $radi, 3, 1, 0, 1);
				elseif (substr($radi,-1)!='2')
						$this->modelo->actualizar3chulo($radi);
			} else {
					return "<font color=green >Elradicado ya tiene imagen</FONT>";
			}
			return "<font color=green >Actualizado con &eacute;xito</FONT>";
    }

    function subirA($rutaArch, $arch, $dependencia, $codusuario, $id_rol, $peso, $tpDoc,$pages, $comentario) {
			$radi = current(explode('_',$arch));
      $validar = $this->modelo->validarRad($radi);
			$auxnumero = '';
			$anex = '';
			if ($validar == 1) {
				//consultar consecutivo
				$anex_codi = $this->modelo->consultarNumAnex2($radi);
				$daddd = explode('.', $arch);
				$ext = end($daddd);
				$auxsololect = "S";
				$anexDesc = $desc . $comentario ;
				$anex = $this->modelo->anex_tipo_ext($ext);
	    if(!is_array($anex))
			 return $anex;
            $auxnumero = substr($anex_codi, -5);
           $codigoExtension = $anex['codi'];
           $ext = strtolower($ext);
            $archivo = trim($radi . '_' . $auxnumero . '.' . $ext);
            $archivoconversion = trim('1') . trim(trim($radi) . '_' . $auxnumero . '.' . trim($ext));
            $anex = $this->modelo->grabarAnexo($radi, $anex_codi, $codigoExtension, $peso, $auxsololect, $_SESSION['krd'], $anexDesc, $auxnumero, $archivoconversion, $dependencia, $rutaArch, $arch, $tpDoc);
            $validarAnex = $this->modelo->validarAnex($anex);
            if ($validarAnex == 1){
                return "<font color='green' >Anexo Cargado Correctamente.</font> ($anex)";
            }else {
                return '<font color="red" >No se puede anexar </FONT>';
            }
        } else {
            return '<font color="red">No es un número valido de radicado</FONT>';
      }
    }

    function validar($radi) {

        /*         * * validacion ** */
        $num = $this->modelo->validarImagen($radi);
        if ($num['path'] == NULL)
            $var = 'no';
        elseif ($num['path'] == "null")
            $var = 'no';
        else
            $var = 'si';
        return $var;
    }

}
?>
