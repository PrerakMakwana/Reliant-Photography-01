<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pm";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SELECT * FROM contact_submissions ORDER BY submission_date DESC");
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Stored Submissions:</h2>";
    if (empty($results)) {
        echo "No submissions found.";
    } else {
        foreach ($results as $row) {
            echo "<p><strong>Name:</strong> {$row['name']} | <strong>Email:</strong> {$row['email']} | <strong>Service:</strong> {$row['service']} | <strong>Date:</strong> {$row['submission_date']}</p>";
        }
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>