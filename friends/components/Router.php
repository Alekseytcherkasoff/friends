<?php

class Router
{

    private $routes;  // массив, где будут храниться маршуты

    public function __construct()
    {
        $routesPath = ROOT.'/config/routes.php';
        $this->routes = include($routesPath);
    }

    private function getURI()
    {
        // Возвращает строку запроса
        if (!empty($_SERVER['REQUEST_URI'])){
            return trim($_SERVER['REQUEST_URI'], '/');
        }
    }


    public function run()  // принимает управление от фронтконтроллера
    {
        // Получить строку запроса
        $uri = $this->getURI();

        // Проверить наличие такого запроса в routes.php
        foreach ($this->routes as $uriPattern => $path)
        {
            // Сравним $uriPattern и $uri
            // ~^$uriPattern$~
            // ~^$uriPattern$~
            if (preg_match("~$uriPattern~", $uri)){
                
                // Получаем внутренний путь из внешнего согласно правилу
                $internalRoute = preg_replace("~$uriPattern~", $path, $uri);

                // Определить контроллер
                // Определить экшен для обработки

                $segments = explode('/', $internalRoute);
                //$segments = explode('/', $path);
                $controllerName = array_shift($segments).'Controller';
                $controllerName = ucfirst($controllerName);
                $actionName = 'action'.ucfirst(array_shift($segments));
                
                $parameters = $segments;



                // Подключить файл класса-контроллера
                $controllerFile = ROOT.'/controllers/'. $controllerName.'.php';
                if (file_exists($controllerFile)){
                    include_once($controllerFile);
                }
                
                // Создать объект, вызвать метод (т.е. экшен)
                $controllerObject = new $controllerName;
                
                // старый вариант $result = $controllerObject->$actionName($parametrs);
                $result = call_user_func_array(array($controllerObject, $actionName), $parameters);

                if ($result != null) {
                    break;
                }

            }
        }


    }


}



?>