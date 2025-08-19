<?
session_start();
if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");

$ruta_raiz = "../..";
$action = $_GET["action"];

include_once "$ruta_raiz/include/db/ConnectionHandler.php";
include_once "./Controllers/ArchivoController.php";

$db = new ConnectionHandler("$ruta_raiz");

// Controllers
$archivoController = new ArchivoController($db, $ruta_raiz);


switch ($action) {
    case 'forFiling':
        $draw = $_REQUEST["draw"];

        $dependencia = $_GET["dependencia"];
        $archivoController->setDependencia($dependencia);

        $documentsForFiling = $archivoController->getDocumentsForFiling();
        $recordsTotal = count($documentsForFiling);

        $search = $_REQUEST["search"]["value"];
        $documentsForFiling = $archivoController->filterDocumentsForFiling($search);
        $recordsFiltered = count($documentsForFiling);

        if ($_REQUEST["order"][0]["column"] == 7){
			$column = $_REQUEST["order"][0]["column"];
		}else{
			$column = $_REQUEST["order"][0]["column"] + 1;
		}

        $dir = $_REQUEST["order"][0]["dir"];
		$order_by = " order by $column $dir";
        $start = $_REQUEST["start"];
		$length = $_REQUEST["length"];
		$limit = " limit $length offset $start";

        $documentsForFiling = $archivoController->orderByDocumentsForFiling($order_by, $search, $limit);

        if (!empty($documentsForFiling)){
            foreach ($documentsForFiling as $key => $document) {

                $numDocumento = $document["NUMERO_DOCUMENTO"];
    
                if ($document["TIPO_DOCUMENTO"] == 'Radicado'){
                    $document["FECHA_DOCUMENTO"] = "<a href='$ruta_raiz/verradicado.php?verrad=".$document["NUMERO_DOCUMENTO"]."'>".$document["FECHA_DOCUMENTO"]."</a>";
                    $document["NUMERO_DOCUMENTO"] = "<a href='javascript:void(0)' onclick='funlinkArchivo(\"".$document["NUMERO_DOCUMENTO"]."\",\"../..\");'>".$document["NUMERO_DOCUMENTO"]."</a>";
                }
    
                $document["ACCIONES"] = "<a href='./archivoExpediente.php?numExpediente={$document["EXPEDIENTE"]}&numDocument=$numDocumento&typeDoc={$document["TIPO_DOCUMENTO"]}' class='btn btn-primary'><span class='glyphicon glyphicon-folder-open'></span></a>";
    
                $data["data"][$key] = array_values($document);
            }
    
            echo "{".'"draw":'.$draw.',"recordsTotal":'.$recordsTotal.',"recordsFiltered": '.$recordsFiltered.','.substr(str_replace("}","]",str_replace("{","[",json_encode($data))),1,-1)."}";
        } else {
            echo '{"data":[[null, null, null, null, null, null, null]]}';
        }

        return; break;

    case 'getDocsFiling':
        $draw = $_REQUEST["draw"];

        $dependencia = $_GET["dependencia"];
        $archivoController->setDependencia($dependencia);

        $documentsFiling = $archivoController->getDocumentsFiling();
        $recordsTotal = count($documentsFiling);

        $search = $_REQUEST["search"]["value"];
        $documentsFiling = $archivoController->filterDocumentsFiling($search);
        $recordsFiltered = count($documentsFiling);

        if ($_REQUEST["order"][0]["column"] == 7){
			$column = $_REQUEST["order"][0]["column"];
		}else{
			$column = $_REQUEST["order"][0]["column"] + 1;
		}

        $dir = $_REQUEST["order"][0]["dir"];
		$order_by = " order by $column $dir";
        $start = $_REQUEST["start"];
		$length = $_REQUEST["length"];
		$limit = " limit $length offset $start";

        $documentsFiling = $archivoController->orderByDocumentsFiling($order_by, $search, $limit);

        if (!empty($documentsFiling)){
            foreach ($documentsFiling as $key => $document) {

                $numDocumento = $document["NUMERO_DOCUMENTO"];
    
                if ($document["TIPO_DOCUMENTO"] == 'Radicado'){
                    $document["FECHA_DOCUMENTO"] = "<a href='$ruta_raiz/verradicado.php?verrad=".$document["NUMERO_DOCUMENTO"]."'>".$document["FECHA_DOCUMENTO"]."</a>";
                    $document["NUMERO_DOCUMENTO"] = "<a href='javascript:void(0)' onclick='funlinkArchivo(\"".$document["NUMERO_DOCUMENTO"]."\",\"../..\");'>".$document["NUMERO_DOCUMENTO"]."</a>";
                }
    
                $data["data"][$key] = array_values($document);
            }

            echo "{".'"draw":'.$draw.',"recordsTotal":'.$recordsTotal.',"recordsFiltered": '.$recordsFiltered.','.substr(str_replace("}","]",str_replace("{","[",json_encode($data))),1,-1)."}";
        } else {
            echo '{"data":[[null, null, null, null, null, null, null]]}';
        }

        return; break;
    
    default:
        # code...
        break;
}

$dependencias = $archivoController->getDependencias();


include_once "./Views/archivoDocumentsView.php";