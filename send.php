<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

// Recipient Email
$to = "gauriw@innolytic.co";

// Form Data
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$subject = trim($_POST['subject']);
$message = trim($_POST['message']);

// Validation
if (
    empty($name) ||
    empty($email) ||
    empty($phone) ||
    empty($subject) ||
    empty($message)
) {
    die("Please fill all required fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}

// Email Subject
$mail_subject = "New Website Enquiry - " . $subject;

// Email Body
$mail_body = "
You have received a new enquiry from your website.

-----------------------------------------

Name    : $name

Email   : $email

Phone   : $phone

Subject : $subject

-----------------------------------------

Message:

$message

-----------------------------------------
";

// Headers
$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "From: Website Contact Form <$to>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Send Mail
if (mail($to, $mail_subject, $mail_body, $headers)) {

    echo "<script>
        alert('Thank you! Your enquiry has been sent successfully.');
        window.location='contact.php';
    </script>";

} else {

    echo "<script>
        alert('Sorry! Something went wrong. Please try again.');
        history.back();
    </script>";

}
?>