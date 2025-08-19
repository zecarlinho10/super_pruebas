<?php
/**
 * @author Erick Fonseca   >erickfonsecasemante@gmail.com>
 * @license  GNU AFFERO GENERAL PUBLIC LICENSE
 * @copyright

SIIM2 Models are the data definition of SIIM2 Information System
Copyright (C) 2013 Infometrika Ltda.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU Affero General Public License as published by
the Free Software Foundation, either version 3 of the License, or
any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU Affero General Public License for more details.

You should have received a copy of the GNU Affero General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */
error_reporting("E_ALL");
ini_set('display_error','1');
$ruta_raiz = "..";
include_once("$ruta_raiz/include/db/ConnectionHandler.php");
$db       = new ConnectionHandler("$ruta_raiz");
$action = $_POST['action'];
switch ($action) {
	case "selSerie":
		$sql = "select 	srd.sgd_srd_codigo codigo,
				upper(srd.sgd_srd_name) nombre
			from	sgd_mrd_matrird mrd
			inner join sgd_srd_seriesrd srd
				on (mrd.sgd_srd_codigo = srd.sgd_srd_codigo)
			where	mrd.depe_codi = {$_POST["dependencia"]}
			group by srd.sgd_srd_codigo,srd.sgd_srd_name";	
		$rs = $db->conn->query($sql);
		$series = "<option value ='0'>--Seleccione una Serie--</option>";
		while (!$rs->EOF and !empty($rs)){
			$series .= "<option value='{$rs->fields["CODIGO"]}'>{$rs->fields["NOMBRE"]}</option>";
			$rs->MoveNext();
		}
		echo $series;
	break;
	case "selSubSerie":
		$sql = "select 	sbrd.sgd_sbrd_codigo codigo,
				upper(sbrd.sgd_sbrd_name) nombre
			from	sgd_sbrd_subserierd sbrd
			where	sbrd.sgd_srd_codigo = {$_POST["serie"]}
			group by sbrd.sgd_sbrd_codigo,sbrd.sgd_sbrd_name";	
		$rs = $db->conn->query($sql);
		$subseries = "<option value ='0'>--Seleccione una Sub Serie--</option>";
		while (!$rs->EOF and !empty($rs)){
			$subseries .= "<option value='{$rs->fields["CODIGO"]}'>{$rs->fields["NOMBRE"]}</option>";
			$rs->MoveNext();
		}
		echo $subseries;
	break;
}
