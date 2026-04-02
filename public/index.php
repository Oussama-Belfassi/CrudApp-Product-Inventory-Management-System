<?php

// this file handle requests and return the responses
// _____________________________________________________

require_once __DIR__.'/../vendor/autoload.php';

use app\Router;
use app\controllers\productsController;

$router = new Router();

$router->get('/', [new productsController() ,'index']);
$router->get('/products', [new productsController() ,'index']);
$router->get('/products/create', [new productsController() ,'create']);
$router->post('/products/create', [new productsController() ,'create']);
$router->get('/products/update', [new productsController() ,'update']);
$router->post('/products/update', [new productsController() ,'update']);
$router->post('/products/delete', [new productsController() ,'delete']);


$router->resolve();