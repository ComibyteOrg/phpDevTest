<?php 
    declare(strict_types=1);

    require_once "Router.php";
    require_once "PageController.php";

    $router = new Router();

    $router->add("GET", "/", PageController::class, "home");

    $url = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH) ?? "/";
    $router->dispatch($url);