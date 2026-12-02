<?php

header("Content-Type: application/json");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . "/../vendor/autoload.php";
$mailConfig = require __DIR__ . "/../config/mail.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    echo json_encode([
        "message" => "Invalid request method."
    ]);

    exit;
}


// RECEIVE FORM DATA

$name = trim($_POST["name"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$email = trim($_POST["email"] ?? "");
$system = trim($_POST["system"] ?? "");
$date = trim($_POST["date"] ?? "");
$message = trim($_POST["message"] ?? "");


// VALIDATION

if ($name === "" || $phone === "" || $system === "") {

    http_response_code(422);

    echo json_encode([
        "message" => "Please fill in all required fields."
    ]);

    exit;
}

if (!preg_match("/^[0-9+\-\s()]{7,20}$/", $phone)) {

    http_response_code(422);

    echo json_encode([
        "message" => "Please enter a valid phone number."
    ]);

    exit;
}

if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {

    http_response_code(422);

    echo json_encode([
        "message" => "Please enter a valid email address."
    ]);

    exit;
}


// SEND EMAIL

$mail = new PHPMailer(true);

try {

    $mail->isSMTP();

    $mail->Host = $mailConfig["host"];
    $mail->SMTPAuth = true;

    $mail->Username = $mailConfig["username"];
    $mail->Password = $mailConfig["password"];

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom(
        $mailConfig["username"],
        "MAC GlamStudio Website"
    );

    $mail->addAddress($mailConfig["recipient"]);

    if ($email !== "") {
        $mail->addReplyTo($email, $name);
    }

    $mail->isHTML(true);

    $mail->Subject = "New Hair Consultation Request";

    $safeName = htmlspecialchars($name, ENT_QUOTES, "UTF-8");
    $safePhone = htmlspecialchars($phone, ENT_QUOTES, "UTF-8");
    $safeEmail = htmlspecialchars($email, ENT_QUOTES, "UTF-8");
    $safeSystem = htmlspecialchars($system, ENT_QUOTES, "UTF-8");
    $safeDate = htmlspecialchars($date, ENT_QUOTES, "UTF-8");
    $safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, "UTF-8"));

    $mail->Body = "
        <h2>New Consultation Request</h2>

        <p><strong>Name:</strong> {$safeName}</p>
        <p><strong>Phone:</strong> {$safePhone}</p>
        <p><strong>Email:</strong> {$safeEmail}</p>
        <p><strong>Hair System:</strong> {$safeSystem}</p>
        <p><strong>Preferred Date:</strong> {$safeDate}</p>
        <p><strong>Message:</strong><br>{$safeMessage}</p>
    ";

    $mail->AltBody =
        "Name: $name\n" .
        "Phone: $phone\n" .
        "Email: $email\n" .
        "Hair System: $system\n" .
        "Preferred Date: $date\n" .
        "Message: $message";

    $mail->send();

    echo json_encode([
        "success" => true,
        "message" => "Your consultation request has been sent successfully!"
    ]);

} catch (Exception $e) {

    error_log("Consultation email error: " . $mail->ErrorInfo);

    http_response_code(500);

    echo json_encode([
        "message" => "Unable to send your request right now. Please try again later."
    ]);

}

// C:\xampp\php\php.exe -S localhost:8000 -t public