<?php
header('Content-Type: application/json');

// Configuration
$to_email = "ziwaxglobal2@yahoo.com"; // Primary email
$cc_email = "ziwaxglobalventures@gmail.com"; // Backup email
$subject_prefix = "[ZIWAX Website Inquiry]";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Sanitize and Validate Input
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $company = filter_var($_POST['company'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
    $service = filter_var($_POST['service'], FILTER_SANITIZE_STRING);
    $location = filter_var($_POST['location'], FILTER_SANITIZE_STRING);
    $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);

    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(["success" => false, "message" => "Please fill in all required fields."]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["success" => false, "message" => "Invalid email format."]);
        exit;
    }

    // 2. Construct Email Body (HTML)
    $subject = "$subject_prefix New Inquiry from $name";
    
    $email_content = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; border: 1px solid #ddd; padding: 20px; border-radius: 5px; }
            .header { background-color: #00cc66; color: white; padding: 10px; text-align: center; border-radius: 5px 5px 0 0; }
            .row { margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
            .label { font-weight: bold; color: #0a192f; width: 150px; display: inline-block; }
            .footer { margin-top: 20px; font-size: 12px; color: #777; text-align: center; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>New Website Inquiry</h2>
            </div>
            <div class='content'>
                <p>You have received a new message from the Ziwax Global website contact form.</p>
                
                <div class='row'>
                    <span class='label'>Full Name:</span> $name
                </div>
                <div class='row'>
                    <span class='label'>Company Name:</span> " . ($company ? $company : 'N/A') . "
                </div>
                <div class='row'>
                    <span class='label'>Email:</span> <a href='mailto:$email'>$email</a>
                </div>
                <div class='row'>
                    <span class='label'>Phone Number:</span> " . ($phone ? $phone : 'N/A') . "
                </div>
                <div class='row'>
                    <span class='label'>Service Interest:</span> $service
                </div>
                <div class='row'>
                    <span class='label'>Project Location:</span> " . ($location ? $location : 'N/A') . "
                </div>
                
                <div class='row' style='border:none;'>
                    <span class='label' style='display:block; margin-bottom:5px;'>Message:</span>
                    <div style='background: #f9f9f9; padding: 10px; border-radius: 4px;'>
                        " . nl2br($message) . "
                    </div>
                </div>
            </div>
            <div class='footer'>
                <p>This email was sent from the Ziwax Global Resources Ltd. website.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    // 3. Headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Ziwax Website <no-reply@ziwaxglobal.com>" . "\r\n"; // Use a domain email if possible
    $headers .= "Reply-To: $email" . "\r\n";
    $headers .= "Cc: $cc_email" . "\r\n";

    // 4. Send Email
    if (mail($to_email, $subject, $email_content, $headers)) {
        echo json_encode(["success" => true, "message" => "Thank you! Your message has been sent successfully."]);
    } else {
        echo json_encode(["success" => false, "message" => "Oops! Something went wrong and we couldn't send your message."]);
    }

} else {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
}
?>