<?php

namespace app\controllers;

use app\models\product;
use app\Router;


class productsController
{
    public function index(Router $router)
    {
        $Search = $_GET['search'] ?? '';
        $products = $router->db->getProducts($Search);
        $router->renderView('products/index', [
            'products' => $products,
            'Search' => $Search,
        ]);
    }

    public function create(Router $router)
    {
        $errors = [];
        $productData = [
            'title' => '',
            'price' => '',
            'description' => '',
            'image' => '',
        ];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productData['title'] = $_POST['title'];
            $productData['price'] = $_POST['price'];
            $productData['description'] = $_POST['description'];
            $productData['imageFile'] = $_FILES['image'] ?? null;

            $products = new product();
            $products->load($productData);
            $errors = $products->save();

            if (empty($errors)) {
                header('Location: /');
                exit;
            }
        }

        $router->renderView('products/create', [
            'products' => $productData,
            'errors' => $errors
        ]);
    }

    public function update(Router $router)
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /');
            exit;
        }
        $errors = [];
        $productData = $router->db->getProductById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productData['title'] = $_POST['title'];
            $productData['price'] = $_POST['price'];
            $productData['description'] = $_POST['description'];
            $productData['imageFile'] = $_FILES['image'] ?? null;

            $products = new product();
            $products->load($productData);
            $errors = $products->save();

            if (empty($errors)) {
                header('Location: /');
                exit;
            }
        }

        $router->renderView('products/update', [
            'products' => $productData,
            'errors' => $errors,
        ]);
    }

    public function delete(Router $router)
    {
        $id = $_POST['id'] ?? null;

        if (!$id) {
            header('Location: /');
            exit;
        }
        $router->db->deleteProduct($id);
        header('Location: /');
        exit;
    }
}
