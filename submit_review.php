<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Set JSON header for the response
header('Content-Type: application/json');

// --- Require PHPMailer and Database Connection ---
require __DIR__ . '/vendor/autoload.php';
require_once 'includes/db_connection.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// --- Configuration ---
$smtp_email = "makwanaprerak2003@gmail.com";
$smtp_password = "fvux olcr enag nroa"; // Your Google App Password

// Stop execution if not a POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// --- Get and Sanitize Form Data ---
$rating = filter_var(trim($_POST['rating'] ?? '0'), FILTER_VALIDATE_INT);
$reviewer_name = htmlspecialchars(trim($_POST['reviewer_name'] ?? ''));
$review_text = htmlspecialchars(trim($_POST['review_text'] ?? ''));
$ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';

// --- Validation ---
if (empty($reviewer_name) || empty($review_text) || $rating < 1 || $rating > 5) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields and provide a valid rating.']);
    exit;
}

// --- STEP 1: Insert into Database ---
try {
    $stmt = $pdo->prepare(
        "INSERT INTO reviews (rating, reviewer_name, review_text, ip_address) 
         VALUES (:rating, :reviewer_name, :review_text, :ip)"
    );

    $stmt->execute([
        ':rating'        => $rating,
        ':reviewer_name' => $reviewer_name,
        ':review_text'   => $review_text,
        ':ip'            => $ip
    ]);
    $insertId = $pdo->lastInsertId();
} catch (PDOException $e) {
    error_log("Database Error (Review): " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'A server error occurred while saving your review.']);
    exit;
}

// --- STEP 2: Send Notification Email to You ---
try {
    $mail_to_admin = new PHPMailer(true);
    $mail_to_admin->isSMTP();
    $mail_to_admin->Host       = 'smtp.gmail.com';
    $mail_to_admin->SMTPAuth   = true;
    $mail_to_admin->Username   = $smtp_email;
    $mail_to_admin->Password   = $smtp_password;
    $mail_to_admin->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail_to_admin->Port       = 587;

    $mail_to_admin->setFrom($smtp_email, 'Reliant Photography Review');
    $mail_to_admin->addAddress($smtp_email, 'Admin'); 

    $stars = str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);

    $mail_to_admin->isHTML(true);
    $mail_to_admin->Subject = "New {$rating}-Star Review Received!";
    $mail_to_admin->Body    = "
        <h2>New Website Review (ID: {$insertId})</h2>
        <p><strong>Name:</strong> {$reviewer_name}</p>
        <p><strong>Rating:</strong> {$stars} ({$rating}/5)</p>
        <p><strong>Review:</strong><br>" . nl2br($review_text) . "</p>
        <p><small>Submitted at: " . date('Y-m-d H:i:s') . " from IP: {$ip}</small></p>
    ";
    
    $mail_to_admin->send();
} catch (Exception $e) {
    // Log error but don't stop the process
    error_log("Admin Review Email Failed: " . $mail_to_admin->ErrorInfo);
}

// --- Final Success Response ---
echo json_encode([
    'success' => true,
    'message' => 'Thank you for your review!'
]);
?>