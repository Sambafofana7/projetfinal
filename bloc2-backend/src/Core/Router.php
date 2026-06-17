<?php

// routeur simple
class Router {
    private $routes = [];

    public function get($path, $handler) {
        $this->routes['GET'][$path] = $handler;
    }

    public function post($path, $handler) {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = preg_replace('#^/wakdo-back#', '', $uri);

        if (isset($this->routes[$method][$uri])) {
            $handler = $this->routes[$method][$uri];

            // closure -> appel direct
            if (is_callable($handler) && !is_array($handler)) {
                $handler();
            } else {
                [$controller, $action] = $handler;
                $ctrl = new $controller();
                $ctrl->$action();
            }
            return;
        }

        http_response_code(404);
        echo 'Page introuvable';
    }
}
