<?
/*************************************************************************************/
/* ORFEO GPL:Sistema de Gestion Documental		http://www.orfeogpl.org	     */
/*	Idea Original de la SUPERINTENDENCIA DE SERVICIOS PUBLICOS DOMICILIARIOS     */
/*				COLOMBIA TEL. (57) (1) 6913005  orfeogpl@gmail.com   */
/* ===========================                                                       */
/*                                                                                   */
/* Este programa es software libre. usted puede redistribuirlo y/o modificarlo       */
/* bajo los terminos de la licencia GNU General Public publicada por                 */
/* la "Free Software Foundation"; Licencia version 2. 			             */
/*                                                                                   */
/* Copyright (c) 2005 por :	  	  	                                     */
/* SSPD "Superintendencia de Servicios Publicos Domiciliarios"                       */
/*   Jairo Hernan Losada  jlosada@gmail.com                Desarrollador             */
/*   Sixto Angel Pinzón López --- angel.pinzon@gmail.com   Desarrollador             */
/* C.R.A.  "COMISION DE REGULACION DE AGUAS Y SANEAMIENTO AMBIENTAL"                 */
/*   Liliana Gomez        lgomezv@gmail.com                Desarrolladora            */
/*   Lucia Ojeda          lojedaster@gmail.com             Desarrolladora            */
/* D.N.P. "Departamento Nacional de Planeación"                                      */
/*   Hollman Ladino       hladino@gmail.com                Desarrollador             */
/*                                                                                   */
/* Colocar desde esta lInea las Modificaciones Realizadas Luego de la Version 3.5    */
/*  Nombre Desarrollador   Correo     Fecha   Modificacion                           */
/*************************************************************************************/
?>
<?
/** CONSULTA 029
	* Estadiscas de Expedientes segun su estado de abierto o cerrado.
	* @autor ERICK F FONSECA
	* @version ORFEO 0.1
	*
	*/
$coltp3Esp = '"'.$tip3Nombre[3][2].'"';
if(!$orno) $orno=2;
 /**
   * $db-driver Variable que trae el driver seleccionado en la conexion
   * @var string
   * @access public
   */
 /**
   * $fecha_ini Variable que trae la fecha de Inicio Seleccionada  viene en formato Y-m-d
   * @var string
   * @access public
   */
/**
   * $fecha_fin Variable que trae la fecha de Fin Seleccionada
   * @var string
   * @access public
   */
/**
   * $mrecCodi Variable que trae el medio de recepcion por el cual va a sacar el detalle de la Consulta.
   * @var string
   * @access public
   */


switch($db->driver)
{
	case 'mssql':
	case 'postgres':
	{
		if ($_GET["selEstadoExp"] == "0"){
			$whereEstado = "";
		}
		if ($_GET["selEstadoExp"] == "1"){
			$whereEstado = "s.sgd_cerrado = 1 and";
		}
		if ($_GET["selEstadoExp"] == "2"){
			$whereEstado = "(s.sgd_cerrado != 1 or s.sgd_cerrado is null) and";
		}
		$camposConcatenar = "concat(s.sgd_sexp_parexp1,' /',s.sgd_sexp_parexp2,' /',s.sgd_sexp_parexp3,' /',s.sgd_sexp_parexp4,' /',s.sgd_sexp_parexp5)";
          	$queryE= "	select 	e.RADI_NUME_RADI AS RADICADO
          				,s.sgd_exp_numero AS EXPEDIENTE
	          			, d.depe_nomb AS DEPENDENCIA
        	  			, E.SGD_EXP_FECH AS FECHA_INCLUSION
          				,$camposConcatenar as PARAMETRO
          				,concat(se.sgd_srd_name,' - ',su.sgd_sbrd_name) AS TIPIFICACION
          				,u.usua_nomb AS USUARIO
	          			,case when s.sgd_cerrado = 1 then 'Cerrado' else 'Abierto' end AS ESTADO
       		 		from 	SGD_SEXP_SECEXPEDIENTES S
				LEFT OUTER JOIN sgd_exp_expediente E  
					ON (E.sgd_exp_numero = S.sgd_exp_numero and e.sgd_exp_estado <> 2),
          				dependencia d,
	          			usuario u,
        	  			sgd_srd_seriesrd se,
					sgd_sbrd_subserierd su
				where	s.depe_codi = {$_GET["dependencia_busq"]} and
					se.id = {$_GET["codserie"]} and
					su.id = {$_GET["tsub"]} and
					$whereEstado
				        s.sgd_srd_codigo = se.sgd_srd_codigo and
        				s.sgd_sbrd_codigo = su.sgd_sbrd_codigo and
	        			s.sgd_srd_codigo  = su.sgd_srd_codigo and
	        			s.depe_codi = d.depe_codi and s.usua_doc_responsable = u.usua_doc";       

		}break;
	case 'oracle':
	case 'oci8':
	case 'oci805':
	case 'ocipo':
}
	$titulos=array("#","1#RADICADO","2#EXPEDIENTE","3#DEPENDENCIA","4#FECHA INCLUSION","5#PARAMETRO","6#TIPIFICACION","7#USUARIO","8#ESTADO");

function pintarEstadistica($fila,$indice,$numColumna)
{
	global $ruta_raiz,$_POST,$_GET,$krd;
    	$salida="";
	switch ($numColumna)
	{
		case  0:
			$salida=$indice;
			break;
		case 1:
			$salida=$fila['RADICADO'];
			break;
		case 2:
			$salida=$fila['EXPEDIENTE'];
			break;
		case 3:
			$salida=$fila['DEPENDENCIA'];
			break;
		case 4:
			$salida=$fila['FECHA_INCLUSION'];
			break;
		case 5:
			$salida=$fila['PARAMETRO'];
			break;
		case 6:
			$salida=$fila['TIPIFICACION'];
			break;
		case 7:
			$salida=$fila['USUARIO'];
			break;
		case 8:
			$salida=$fila['ESTADO'];
			break;
		default: $salida=false;
	}
	return $salida;
}

function pintarEstadisticaDetalle($fila,$indice,$numColumna){
	global $ruta_raiz,$db,$encabezado,$krd;
	//$verImg=($fila['SGD_SPUB_CODIGO']==1)?($fila['USUARIO']!=$_SESSION['usua_nomb']?false:true):($fila['USUA_NIVEL']>$_SESSION['nivelus']?false:true);
        include_once "$ruta_raiz/js/funtionImage.php";
        include_once "$ruta_raiz/tx/verLinkArchivo.php";
        $verLinkArchivo = new verLinkArchivo($db);
	$numRadicado=$fila['RADICADO'];
	switch ($numColumna){
		case 0:
			$salida=$indice;
			break;
		case 1:
			 if(!is_null($fila['HID_RADI_PATH']) && $fila['HID_RADI_PATH'] != '')
                          {
                           $radi = $fila['RADICADO'];
                           $resulVali = $verLinkArchivo->valPermisoRadi($radi);
                           $valImg = $resulVali['verImg'];
                           if($valImg == "SI")
                            $salida="<center><a class=\"vinculos\" href=\"#2\" onclick=\"funlinkArchivo('$radi','$ruta_raiz');\">".$fila['RADICADO']."</a></center>";
                           else
		            $salida="<center><a class=vinculos href=javascript:noPermiso()>".$fila['RADICADO']."</a></center>";
                           } else
                          $salida="<center class=\"leidos\">{$numRadicado}</center>";
			break;
		case 2:
		      $salida="<center class=\"leidos\">".$fila['TIPO_DOCUMENTO']."</center>";
		      break;
		case 3:
		      $salida="<center class=\"leidos\">".$fila['USUARIO_DIGITALIZADOR']."</center>";
		      break;
		case 4:
		      $salida="<center class=\"leidos\">".$fila['OBSERVACIONES']."</center>";
		      break;

		case 5:
			$radi = $fila['RADICADO'];
                        $resulVali = $verLinkArchivo->valPermisoRadi($radi);
                        $valImg = $resulVali['verImg'];
			if($valImg == "SI")
		           $salida="<a class=\"vinculos\" href=\"{$ruta_raiz}verradicado.php?verrad=".$fila['RADICADO']."&amp;".session_name()."=".session_id()."&amp;krd=".$_GET['krd']."&amp;carpeta=8&amp;nomcarpeta=Busquedas&amp;tipo_carp=0 \" >".$fila['FECHA_RADICACION']."</a>";
		   	else
                            $salida="<a class=vinculos href=javascript:noPermiso()>".$fila['FECHA_RADICACION']."</a>";
			break;
		case 6:
		      $salida="<center class=\"leidos\">".$fila['FECHA_DIGITALIZACION']."</center>";
		      break;
		case 7:
		      $salida="<center class=\"leidos\">".$fila['MEDIO_RECEPCION_ENVIO']."</center>";
		      break;
	}
	return $salida;
}
?>
