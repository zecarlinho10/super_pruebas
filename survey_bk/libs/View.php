<?php
/**
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/
class View
{
    function __construct()
    {

    }

     public function render($name, $vars = array()) {
 
        //Traemos una instancia de nuestra clase de configuracion.
        $config = Config::singleton();

        $sm = new Smarty;
        $sm->template_dir='../'.$config->get('viewsFolder');
        $sm->compile_dir ='/tmp/';
        $sm->caching = false;
        $sm->force_compile = true;

        //$name es el nombre de nuestra plantilla, por ej, listado.html
        //$vars es el contenedor de nuestras variables, es un arreglo del tipo llave => valor, opcional.

        //Armamos la ruta a la plantilla
        $path = '../'.$config->get('viewsFolder') . $name.".view.html";


        //Si no existe el fichero en cuestion, mostramos un 404
        if (file_exists($path) == false)
        {
            trigger_error ('El Template `' . $path . '` No existe', E_USER_NOTICE);
            return false;
        }
        /*Obtenemos las variables y se las asignamos a Smarty*/
        foreach ($vars as $key => $value) {
            $sm->assign($key,$value);
        }
        $sm->display($name.".view.html");

    }

    public function show($name, $vars = array()) {

        //$name es el nombre de nuestra plantilla, por ej, listado.php
        //$vars es el contenedor de nuestras variables, es un arreglo del tipo llave => valor, opcional.

        //Traemos una instancia de nuestra clase de configuracion.
        $config = Config::singleton();

        //Armamos la ruta a la plantilla
        $path = $config->get('viewsFolder') . $name;

        //Si no existe el fichero en cuestion, mostramos un 404
        if (file_exists($path) == false)
        {
            trigger_error ('Template `' . $path . '` No existe', E_USER_NOTICE);
            return false;
        }

        //Si hay variables para asignar, las pasamos una a una.
        extract($vars, EXTR_PREFIX_SAME, "");


        //Finalmente, incluimos la plantilla.
        include($path);
    }
}
/*
 El uso es bastante sencillo:
 $vista = new View();
 $vista->show('listado.php', array("nombre" => "Juan"));
*/
?>
