<?php

namespace app;

use app\models\product;
use PDO;

class Database
{
    private PDO $pdo;
    public static Database $db;


    private string $host   = 'localhost';
    private string $user   = 'root';
    private string $pass   = '';
    private string $dbname = 'products_crud';

    public function __construct()
    {
        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->dbname;

        $this->pdo = new PDO($dsn, $this->user, $this->pass);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        self::$db = $this;
    }

    public function getProducts($Search = '')
    {
        if ($Search) {
            $stmt = $this->pdo->prepare('SELECT * FROM products WHERE title LIKE :title');
            $stmt->bindValue(':title', "%$Search%");
            $stmt->execute();
        } else {
            $stmt = $this->pdo->query('SELECT * FROM products');
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createProduct(product $product)
    {

        $sql = "INSERT INTO products (image, title, description , price , create_date) VALUES (:image, :title, :description, :price , :date)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':image', $product->imagePath);
        $stmt->bindValue(':title',  $product->title);
        $stmt->bindValue(':description', $product->description);
        $stmt->bindValue(':price',  $product->price);
        $stmt->bindValue(':date',  date('y-m-d H.i:s'));
        $stmt->execute();
    }

    public function getProductById($id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProduct(product $product)
    {
        $sql = "UPDATE products 
        SET image = :image, title = :title, price = :price, description =  :description, create_date = :date
        WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':image', $product->imagePath);
        $stmt->bindValue(':title', $product->title);
        $stmt->bindValue(':description', $product->description);
        $stmt->bindValue(':price', $product->price);
        $stmt->bindValue(':date', date('y-m-d H.i:s'));
        $stmt->bindValue(':id', $product->id);
        $stmt->execute();
    }

    public function deleteProduct($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->bindValue(':id', $id);
        $stmt->execute();
    }
}
