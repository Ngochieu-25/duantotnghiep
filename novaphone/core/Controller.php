<?php
class Controller
{
    public function view($path, $data = [])
    {
        extract($data);
        $content = "../app/views/" . str_replace('.', '/', $path) . ".php";
        require "../app/views/layouts/main.php";
    }
}