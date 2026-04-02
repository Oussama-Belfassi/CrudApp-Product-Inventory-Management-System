<?php

namespace app;


class Router
{
    public array $getRoutes = [];
    public array $postRoutes = [];
    public Database $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function get($url, $f)
    {
        $this->getRoutes[$url] = $f;
    }

    public function post($url, $f)
    {
        $this->postRoutes[$url] = $f;
    }

    public function resolve()
    {
        $currentUrl = $_SERVER['PATH_INFO'] ?? '/';
        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === 'GET') {
            $f = $this->getRoutes[$currentUrl] ?? null;
        } else {
            $f = $this->postRoutes[$currentUrl] ?? null;
        }

        if ($f) {
            call_user_func($f, $this);
        } else {
            echo '<h1>404 Page Not Found</h1>';
        }
    }

    public function renderView($view, $params = [])
    {

        foreach ($params as $key => $value) {
            $$key = $value;
        }

        ob_start();
        include_once __DIR__ . "/views/$view.php";
        $content = ob_get_clean();
        include_once __DIR__ . '/views/_layout.php';
    }
}
