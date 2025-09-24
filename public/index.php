<?php
require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/../Config/Database.php";
require_once __DIR__ . "/../Controller/ProductController.php";

use App\Config\Database;
use App\Controller\ProductController;

//Database Connection
$db = new Database();
$pdo = $db->connect();

//Initialize Controllers
$controller = new ProductController($pdo);

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

//Route Handling
if ($path === '/products' || $path === '/products/') {
    if ($method === 'GET') {
        $controller->getProducts();
    } elseif ($method === 'POST') {
        $input = json_decode(file_get_contents("php://input"), true);
        $controller->createProduct($input);
    } else {
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
    }

}else{
    http_response_code(404);
    echo json_encode(["error" => "Not found"]);
}