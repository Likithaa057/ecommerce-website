<?php
$host = 'sql207.infinityfree.com';
$dbname = 'if0_42507236_ecommerce';
$user = 'if0_42507236';
$password = 'Tao2tah0Kqv';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>