<?php 
    declare(strict_types=1);

    class Router{
        private $routes = [];

        public function add(string $method, string $url, string $controller, string $action){
            // This is tellling us that the cuurent url is fetching from the controller and method inside the controller 
            $this->routes[$method][$url] = ["controller" => $controller, "action" => $action];
        }

        public function dispatch(string $url){
            // This is telling us that the cuurent method would be the method of the server or request of the server 
            $method = $_SERVER["REQUEST_METHOD"];
            // This tells us that if the url is in the array of the routes
            if(isset($this->routes[$method][$url])){
                // Then we would get the route and method from the array
                $route = $this->routes[$method][$url];

                // Check if the controller exist 
                if(class_exists($route['controller'])){
                    // We will also get the controller and action from the route
                    $controller = $route["controller"];
                    $action = $route["action"];
                    
                    // Check if the Method exist in the controller 
                    if(method_exists($controller, $action)){
                        // Then after that we would create new controller instances for the routes 
                        $controller = new $controller();
                        // Then map each comtroller to their action or method 
                        $controller->$action();
                    }else{
                        die('<h1> Method does not exist </h1>');
                    }
                }else{
                    die('<h1> Controller does not exist </h1>');
                }
            }else{
                http_response_code(404);
                echo "<h1> 404 - Not Found </h1>";
            }
        }
    }