<?php
class Router
{
    public static function get($uri, $action)
    {
        $request = strtok($_SERVER['REQUEST_URI'], '?');

        if ($request == $uri) {
            list($controller, $method) = explode('@', $action);
            (new $controller())->$method();
            exit;
        }
    }
}