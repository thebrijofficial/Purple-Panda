<?php
class Router {
    protected $routes = [];

    public function add($route, $controller, $action) {
        $this->routes[$route] = ['controller' => $controller, 'action' => $action];
    }

    public function dispatch($url) {
        if (array_key_exists($url, $this->routes)) {
            $controllerName = $this->routes[$url]['controller'];
            $action = $this->routes[$url]['action'];

            $controller = new $controllerName();
            $controller->$action();
        } else {
            // Handle 404
            http_response_code(404);
            echo "404 Not Found";
        }
    }
}
