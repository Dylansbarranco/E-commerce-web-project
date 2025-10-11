    <?php

$host = 'localhost' ;
$dbname = 'setupsprint_ecommerce_website';
$username = 'root';
$password = '';

try {
    // si MySQL está ejecutándose en el puerto 3307, elimina port="3306"

    $connect = new PDO(
        "mysql:host=$host;
        port=3306; 
        dbname=$dbname",
        $username, 
        $password
    );
    
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

