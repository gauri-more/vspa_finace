<?php

// Buffer output and always redirect, even if something above prints/warns unexpectedly.
ob_start();

function redirect_to($url) {
    if (ob_get_length()) {
        ob_end_clean();
    }
    header("Location: " . $url, true, 303);
    exit;
}

// Catch any uncaught runtime error/exception and still send the user back with an error toast.
set_exception_handler(function () {
    redirect_to('contact.php?form=error');
});

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect_to('contact.php');
}

// Recipient Email
$to = "gauriwakchaure1122@gmail.com";

// Form Data
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validation
if (
    empty($name) ||
    empty($email) ||
    empty($phone) ||
    empty($subject) ||
    empty($message)
) {
    redirect_to('contact.php?form=error');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect_to('contact.php?form=error');
}

// Prevent header injection
$name    = str_replace(["\r", "\n"], '', $name);
$subject = str_replace(["\r", "\n"], '', $subject);
$email   = str_replace(["\r", "\n"], '', $email);

// Email Subject
$mail_subject = "New Website Enquiry - " . $subject;

// Email Body
$mail_body = "You have received a new enquiry from your website.\n\n";

$mail_body .= "-----------------------------------------\n\n";
$mail_body .= "Name    : " . $name . "\n";
$mail_body .= "Email   : " . $email . "\n";
$mail_body .= "Phone   : " . $phone . "\n";
$mail_body .= "Subject : " . $subject . "\n\n";
$mail_body .= "-----------------------------------------\n\n";
$mail_body .= "Message:\n\n";
$mail_body .= $message . "\n\n";
$mail_body .= "-----------------------------------------\n";

// IMPORTANT:
// Use an email address from your own website domain.
$from_email = "info@vspafinance.com";

// Headers
$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "From: VSPA Finance Website <" . $from_email . ">\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

// Suppress warnings (e.g. disabled mail()) so they can't break the redirect.
$sent = @mail($to, $mail_subject, $mail_body, $headers, '-f' . $from_email);

redirect_to('contact.php?form=' . ($sent ? 'success' : 'error'));

