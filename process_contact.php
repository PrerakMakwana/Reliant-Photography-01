<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Set JSON header FIRST
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// Include PHPMailer
require '/opt/lampp/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

error_log("=== NEW FORM SUBMISSION ===");
error_log("Time: " . date('Y-m-d H:i:s'));

// Configuration
$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "pm";

$smtp_email = "makwanaprerak2003@gmail.com";
$smtp_password = "fvux olcr enag nroa";

// Check request method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    error_log("❌ Invalid request method");
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

error_log("POST Data: " . print_r($_POST, true));

// Get form data
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$service = $_POST['service'] ?? '';
$message = $_POST['message'] ?? '';

// Sanitize
$name = htmlspecialchars(trim($name));
$email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
$phone = htmlspecialchars(trim($phone));
$service = htmlspecialchars(trim($service));
$message = htmlspecialchars(trim($message));
$ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';

error_log("Sanitized - Name: '$name', Email: '$email', Service: '$service'");

// Validation
$errors = [];
if (empty($name)) $errors[] = "Name is required";
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Valid email is required";
}
if (empty($service)) $errors[] = "Service is required";
if (empty($message)) $errors[] = "Message is required";

if (!empty($errors)) {
    error_log("❌ Validation failed: " . implode(', ', $errors));
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => implode(', ', $errors),
        'errors' => $errors
    ]);
    exit;
}

error_log("✅ Validation passed");

// STEP 1: INSERT INTO DATABASE FIRST
try {
    error_log("💾 STEP 1: Connecting to database...");
    $pdo = new PDO(
        "mysql:host=$servername;dbname=$dbname;charset=utf8mb4",
        $db_username,
        $db_password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    error_log("✅ Database connected");

    // Insert data
    $stmt = $pdo->prepare("
        INSERT INTO contact_submissions 
        (name, email, phone, service, message, ip_address) 
        VALUES (:name, :email, :phone, :service, :message, :ip)
    ");

    error_log("Executing INSERT...");
    
    $result = $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':phone'   => $phone,
        ':service' => $service,
        ':message' => $message,
        ':ip'      => $ip
    ]);

    $insertId = $pdo->lastInsertId();
    
    error_log("✅✅✅ DATABASE INSERT SUCCESS! Record ID: $insertId");

} catch (PDOException $e) {
    error_log("❌❌❌ DATABASE ERROR: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
    exit;
}

// STEP 2: SEND EMAIL (only if database insert was successful)
$emailStatus = 'not_sent';
$emailError = '';

try {
    error_log("📧 STEP 2: Sending email notification...");
    
    $mail = new PHPMailer(true);
    
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtp_email;
    $mail->Password   = $smtp_password;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->SMTPDebug  = 0; // Disable debug output for JSON response
    
    $mail->setFrom($smtp_email, 'Photography Website');
    $mail->addAddress($smtp_email);
    $mail->addReplyTo($email, $name);
    
    $mail->isHTML(true);
    $mail->Subject = "New Photography Inquiry: $service";
    $mail->Body    = "
        <h2>New Photography Inquiry</h2>
        <p><strong>Name:</strong> {$name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Phone:</strong> " . ($phone ?: 'Not provided') . "</p>
        <p><strong>Service:</strong> {$service}</p>
        <p><strong>Message:</strong><br>" . nl2br($message) . "</p>
        <p><strong>Submitted at:</strong> " . date('Y-m-d H:i:s') . "</p>
        <p><strong>IP Address:</strong> {$ip}</p>
        <p><strong>Database ID:</strong> {$insertId}</p>
    ";
    $mail->AltBody = "New Inquiry\nName: $name\nEmail: $email\nPhone: " . ($phone ?: 'Not provided') . "\nService: $service\nMessage:\n$message";
    
    $mail->send();
    
    error_log("✅ Email sent successfully!");
    $emailStatus = 'sent';
    
} catch (Exception $e) {
    error_log("⚠️ Email failed: " . $e->getMessage());
    error_log("⚠️ PHPMailer Error: " . $mail->ErrorInfo);
    $emailStatus = 'failed';
    $emailError = $e->getMessage();
}

error_log("=== SUBMISSION COMPLETE ===\n");

// Return success response (database saved, email status included)
echo json_encode([
    'success' => true,
    'message' => 'Contact saved successfully',
    'id' => (int)$insertId,
    'email_status' => $emailStatus,
    'email_error' => $emailError,
    'data' => [
        'name' => $name,
        'email' => $email,
        'service' => $service,
        'timestamp' => date('Y-m-d H:i:s')
    ]
]);
?>