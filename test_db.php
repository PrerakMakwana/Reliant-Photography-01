<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Testing Database Connection</h2>";

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pm";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connected to database successfully!<br>";
    
    // Test insert
    $stmt = $pdo->prepare("INSERT INTO contact_submissions (name, email, phone, service, message, ip_address) VALUES (?, ?, ?, ?, ?, ?)");
    $result = $stmt->execute(['Test Name', 'test@example.com', '1234567890', 'Wedding', 'Test message', '127.0.0.1']);
    
    if ($result) {
        echo "✅ Test record inserted! ID: " . $pdo->lastInsertId() . "<br>";
        echo "✅ Everything is working!";
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>