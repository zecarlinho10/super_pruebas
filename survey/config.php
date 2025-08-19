<?php
#Configuraciones para el modulo
$config = Config::singleton();

$config->set('controllersFolder', 'survey/controller/');
$config->set('modelsFolder', 'survey/model/');
$config->set('viewsFolder', 'survey/view/');
$config->set('classFolder', 'survey/class/');
$config->set('interfaceFolder', 'survey/interface/');

#Configuraciones de libreria a utilizar para el modulo
#$config->set('smartyVersion', 'smarty-3.1.30/');
#$config->set('bootstrapVersion', 'bootstrap-3.3.7-dist/');
$config->set('formBuilderVersion', 'kevinchappell-formBuilder-ff97bf4/');
#$config->set('adodbVersion', 'adodb-4.53/');

?>
