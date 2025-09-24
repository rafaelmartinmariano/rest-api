<?php 
namespace App\Controller;

use App\Model\Product;
use PDO;

class ProductController {
    private PDO $pdo;
    private $productModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->productModel = new Product($pdo);
    }

    // GET /products
    public function getProducts() {
        $products = $this->productModel->getAll();
        echo json_encode($products);
    }

    // POST /products
    public function createProduct($data) {
        $newProduct = $this->productModel->create($data['name'],$data['price']);

        echo json_encode($newProduct);
    }
}