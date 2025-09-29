 <?php

$host = 'localhost';
$dbname = 'ecommerce_site';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    
   

} catch(PDOException $e) {
    error_log('Database error: ' . $e->getMessage());
    die('Une erreur de connexion est survenue');
}
?>