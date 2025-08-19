<?php
/*
* Controlador solo para mostrar el Menu de la Izquierda
*/
class MenuController
{
    function __construct()
    {
        //Creamos una instancia de nuestro mini motor de plantillas
        $this->view = new View();

    }
     /**
    *showMenu::Mostramos la lista de las encuestas
    *@author Cesar Buelvas
    */
     public function showMenu()
    {
        //Creamos una instancia de nuestro "modelo"
        $menu = new Menu();
        $menuActivo = $menu->getMenuActive();

                
        //Pasamos a la vista toda la información que se desea representar
        $respuesta['menuactivo'] = $menuActivo;
 
        #funcion RENDER para SMARTY
        //Finalmente presentamos nuestra plantilla
        $this->view->render("MenuIzq", $respuesta);
    }
 
    public function add()
    {
        echo 'Aquí incluiremos nuestro formulario para insertar survey';
    }
}

?>