<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't show errors to the user
ini_set('log_errors', 1); // Log errors to a file

// Set JSON header for the response
header('Content-Type: application/json');

// --- Require PHPMailer ---
// Assumes you have a 'vendor' folder in your project root from Composer
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// --- Configuration ---
$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "pm"; // Your database name

// Your Gmail credentials for sending emails
$smtp_email = "makwanaprerak2003@gmail.com";
// IMPORTANT: Use a Google App Password here, not your regular password
$smtp_password = "fvux olcr enag nroa"; 

// Stop execution if not a POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// --- Get and Sanitize Form Data ---
$name = htmlspecialchars(trim($_POST['name'] ?? ''));
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
$service = htmlspecialchars(trim($_POST['service'] ?? ''));
$message = htmlspecialchars(trim($_POST['message'] ?? ''));
$ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';

// --- Validation ---
if (empty($name) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($service) || empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

// --- STEP 1: Insert into Database ---
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $db_username, $db_password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare(
        "INSERT INTO contact_submissions (name, email, phone, service, message, ip_address) 
         VALUES (:name, :email, :phone, :service, :message, :ip)"
    );

    $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':phone'   => $phone,
        ':service' => $service,
        ':message' => $message,
        ':ip'      => $ip
    ]);
    $insertId = $pdo->lastInsertId();
} catch (PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'A server error occurred. Please try again later.']);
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

    $mail_to_admin->setFrom($smtp_email, 'Reliant Photography Website');
    $mail_to_admin->addAddress($smtp_email, 'Admin'); // Send to yourself
    $mail_to_admin->addReplyTo($email, $name);

    $mail_to_admin->isHTML(true);
    $mail_to_admin->Subject = "New Inquiry for: $service";
    $mail_to_admin->Body    = "
        <h2>New Photography Inquiry (ID: {$insertId})</h2>
        <p><strong>Name:</strong> {$name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Phone:</strong> " . ($phone ?: 'Not provided') . "</p>
        <p><strong>Service:</strong> {$service}</p>
        <p><strong>Message:</strong><br>" . nl2br($message) . "</p>
        <p><small>Submitted at: " . date('Y-m-d H:i:s') . " from IP: {$ip}</small></p>
    ";
    
    $mail_to_admin->send();
} catch (Exception $e) {
    // Log error but don't stop the process, as data is already saved
    error_log("Admin Email Failed: " . $mail_to_admin->ErrorInfo);
}

// --- STEP 3: Send "Thank You" Email to User ---
try {
    $mail_to_user = new PHPMailer(true);
    $mail_to_user->isSMTP();
    $mail_to_user->Host       = 'smtp.gmail.com';
    $mail_to_user->SMTPAuth   = true;
    $mail_to_user->Username   = $smtp_email;
    $mail_to_user->Password   = $smtp_password;
    $mail_to_user->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail_to_user->Port       = 587;
    
    $mail_to_user->setFrom($smtp_email, 'The Reliant Photography');
    $mail_to_user->addAddress($email, $name); // Send to the user

    $mail_to_user->isHTML(true);
    $mail_to_user->Subject = 'Thank you for your inquiry!';
    $mail_to_user->Body    = "
        <h2>Thank You, {$name}!</h2>
        <p>We have received your message and appreciate you reaching out to The Reliant Photography.</p>
        <p>We're excited about the possibility of working with you to capture your special moments. We will review your request for a <strong>{$service}</strong> session and get back to you as soon as possible.</p>
        <p>Best Regards,<br>The Reliant Photography Team</p>
    ";

    $mail_to_user->send();
} catch (Exception $e) {
    // Log error if user email fails
    error_log("User Thank You Email Failed: " . $mail_to_user->ErrorInfo);
}

// --- Final Success Response ---
echo json_encode([
    'success' => true,
    'message' => 'Thank you! Your message has been sent successfully.'
]);
?>