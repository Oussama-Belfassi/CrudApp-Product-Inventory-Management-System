<?php

namespace app\models;

use app\Database;
use app\helpers\UtilHelpers;

class product
{
    public ?int $id = null;
    public ?string $title = null;
    public ?float $price = null;
    public ?String $description = null;
    public ?string $imagePath = null;
    public ?array $imageFile = null;

    public function load($data)
    {
        $this->id = $data['id'] ?? null;
        $this->title = $data['title'];
        $this->price = (float)$data['price'];
        $this->description = $data['description'] ?? '';
        $this->imagePath = $data['image'] ?? null;
        $this->imageFile = $data['imageFile'] ?? null;
    }

    public function save()
    {
        $errors = [];
        $required = ['title', 'description', 'price'];

        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $errors[] = "The field '$field' is required.";
            }
        }

        if (empty($errors)) {
            if ($this->imageFile && $this->imageFile['tmp_name']) {
                if (!empty($this->imagePath) && file_exists($this->imagePath)) {
                    UtilHelpers::deleteImageAndFolder(__DIR__ . '/../public/' . $this->imagePath);
                }
                $this->imagePath = 'images/' . UtilHelpers::randomString(8) . '/' . $this->imageFile['name'];
                mkdir(dirname(__DIR__ . '/../public/' . $this->imagePath));
                move_uploaded_file($this->imageFile['tmp_name'], __DIR__ . '/../public/' . $this->imagePath);
            }

            $db = Database::$db;

            if ($this->id) {
                $db->updateProduct($this);
            } else {
                $db->createProduct($this);
            }
        }

        return $errors;
    }
}
