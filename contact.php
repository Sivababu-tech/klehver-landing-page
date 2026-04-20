<?php
// Hostinger-Optimized Contact Form Handler
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input
    $name    = strip_tags(trim($_POST["name"] ?? ""));
    $phone   = strip_tags(trim($_POST["phone"] ?? ""));
    $email   = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
    $type    = strip_tags(trim($_POST["type"] ?? ""));
    $message = strip_tags(trim($_POST["message"] ?? ""));

    // Validation
    if (empty($name) || empty($phone) || empty($email) || empty($type)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Please fill in all required fields."]);
        exit;
    }

    // Recipients
    $to = "developer@tadglobal.in, kollusivababu2@gmail.com";

    // Subject
    $subject = "Klehver Inquiry: $name";

    // Professional HTML Email Body
    $email_body = "
    <html>
    <head><title>New Inquiry</title></head>
    <body style='font-family: sans-serif; line-height: 1.6; color: #333;'>
        <h2 style='color: #041c4f;'>New Project Inquiry</h2>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Category:</strong> $type</p>
        <p><strong>Message:</strong><br>$message</p>
        <hr>
        <p style='font-size: 11px; color: #999;'>Sent from Klehver Website Contact Form</p>
    </body>
    </html>
    ";

    // Headers for Hostinger (Using a generic From address to ensure delivery)
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Klehver Website <noreply@" . $_SERVER['HTTP_HOST'] . ">" . "\r\n";
    $headers .= "Reply-To: $email" . "\r\n";

    // Send the email
    if (mail($to, $subject, $email_body, $headers)) {
        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "Thank you! Your inquiry has been sent."]);
    } else {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Server failed to send. Please contact your host about the PHP mail() function."]);
    }

} else {
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Permission denied."]);
}
?>
