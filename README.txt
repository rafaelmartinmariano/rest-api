#Features
1. GET /products - Returns all products (id,name,price)
2. POST /products - Accept JSON input (name,price) and add some validation then create new product
3. Organized file structure

#Setup Instruction
1. Clone the Repository
 - git clone https://github.com/rafaelmartinmariano/rest-api.git
 - cd rest-api

2. Install Dependency using composer
 - composer install

3. Database configuration
 - in config/Database.php update this variables unto your mysql config
    private string $host = "127.0.0.1";
    private string $db = "product_catalog";
    private string $user = "root";
    private string $pass = "";

4. Run Database Schema
 - in mysql create a new database "product_catalog"
   - CREATE DATABASE product_catalog;
 - inside product_catalog database run this sql query
   CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL
   );

5. Configure Apache (httpd.conf)
  - Change the DocumentRoot to "C:\xampp\htdocs\rest-api\public"
  - Change the Directory to C:\xampp\htdocs\rest-api\public"

6. Run the XAMPP server with Apache and MySQL

#USAGE
1. GET /products
    Input:
    in your browser type http://localhost/products

    Example Response:
    [
        { "id": 1, "name": "Americano", "price": 200 }
    ]

2. POST /products
    Input: 
    in cmd type
    curl -X POST http://localhost/products ^
    -H "Content-Type: application/json" ^
    -d "{\"name\":\"Americano\",\"price\":200}"

    or you can use postman
     - in postman create new request
     - change method to POST
     - in url type http://localhost/products
     - in Header Key=Content-Type, Value=application/json
     - in Body use raw and JSON
     - sample input {
        "name": "Americano",
        "price": 200
       }

    Example Response:
    {"message":"Product created","id":"1"}


