<?php
/*
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/
class FrontController
{
    static function main()
    {
          $directorio = '';
        /*
        if ($_GET['htacces'] == true ){
            $directorio = '';
        }else{
            $directorio = 'survey/';

        }
        */
        //echo "<br> aqdui estoy <br>";
        define('SMARTY_SYSPLUGINS_DIR', '../include/Smarty/libs/sysplugins/');


        //Incluimos algunas librerias:
        require $directorio.'libs/Config.php'; //de configuracion
        require $directorio.'libs/Adodb.php'; //PDO con singleton
        /*SMARTY*/
        require $directorio.'libs/View.php'; //Mini motor de plantillas

        require $directorio.'config.php'; //Archivo con configuraciones.

        //Incluimos algunas clases , interfaces y modelos
        self::require_all($config->get('interfaceFolder'));
        self::require_all($config->get('modelsFolder'));
        self::require_all($config->get('classFolder'));

        //Incluimos clases que no hacen partes del modulo
        require_once '../include/tx/classSanitize.php';



        //Iniciamos el motor de plantillas SMARTY
        require "../include/Smarty/libs/Smarty.class.php";

        #require "../libs/smarty/".$config->get('smartyVersion').'libs/Smarty.class.php';


        //Con el objetivo de no repetir nombre de clases, nuestros controladores
        //terminarán todos en Controller. Por ej, la clase controladora Items, será ItemsController

        //Formamos el nombre del Controlador o en su defecto, tomamos que es el IndexController
        if(! empty($_GET['controlador']))
              $controllerName = $_GET['controlador'] . 'Controller';
        else
              $controllerName = "IndexController";

        //Lo mismo sucede con las acciones, si no hay acción, tomamos index como acción
        if(! empty($_GET['accion']))
              $actionName = $_GET['accion'];
        else
              $actionName = "index";


        $controllerPath = '../'.$config->get('controllersFolder') . $controllerName . '.php';

        //Incluimos el fichero que contiene nuestra clase controladora solicitada
        if(is_file($controllerPath))
              require $controllerPath;
        else
              die('El controlador '.$controllerName.' no existe - 404 not found');

        //Si no existe la clase que buscamos y su acción, mostramos un error 404
        if (is_callable(array($controllerName, $actionName)) == false)
        {
            trigger_error ($controllerName . '->' . $actionName . '` no existe', E_USER_NOTICE);
            return false;
        }

        #require $config->get('controllersFolder').'MenuController.php';
        #$menuIzq = new MenuController();
        #$menuIzq->showMenu();

        #require '../header.template.php';
        //Si todo esta bien, creamos una instancia del controlador y llamamos a la acción
        $controller = new $controllerName();

        $controller->$actionName();
        #require '../footer.template.php';
    }

    /**
     * Scan the api path, recursively including all PHP files
     *
     * @param string  $dir
     * @param int     $depth (optional- PROFUNDIDAD)
     */
    protected function require_all($dir, $depth=0) {

        // require all php files
        $scan = glob("$dir/*");
        foreach ($scan as $path) {
            if (preg_match('/\.php$/', $path)) {
                require_once $path;
            }
            elseif (is_dir($path)) {
                self::require_all($path, $depth+1);
            }
        }
    }
}
?>
