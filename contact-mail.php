<?php
/*************************************************
 * CONTACT FORM EMAIL HANDLER
 * Secure • Professional • PHPMailer + reCAPTCHA
 *************************************************/

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* =====================================
   USE PHPMailer
===================================== */
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/phpmailer/phpmailer/src/Exception.php';
require __DIR__ . '/vendor/phpmailer/phpmailer/src/PHPMailer.php';
require __DIR__ . '/vendor/phpmailer/phpmailer/src/SMTP.php';

/* =====================================
   CONFIGURATION
===================================== */

// Admin email (where enquiries go)
$adminEmail = 'snegaammu123@gmail.com';

// Google reCAPTCHA Secret Key
$recaptchaSecret = '6Le9y0AsAAAAAFr_93dG7OLwSAlYjY6hFPUGs22y';

// SMTP Settings (Zoho / Gmail / etc.)
$smtpHost = 'smtp.gmail.com';
$smtpUser = 'support@bonsouth.com';
$smtpPass = 'swhxrnipkpyrrgjn';
$smtpPort = 587;

/* =====================================
   ALLOW ONLY POST REQUEST
===================================== */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['message'] = "❌ Invalid request.";
    header("Location: response-message.php");
    exit;
}

/* =====================================
   VERIFY reCAPTCHA
===================================== */
$recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

if (empty($recaptchaResponse)) {
    $_SESSION['message'] = "❌ Please verify reCAPTCHA.";
    header("Location: response-message.php");
    exit;
}

$verifyResponse = file_get_contents(
    "https://www.google.com/recaptcha/api/siteverify?secret={$recaptchaSecret}&response={$recaptchaResponse}"
);

$captchaResult = json_decode($verifyResponse, true);

if (!$captchaResult['success']) {
    $_SESSION['message'] = "❌ reCAPTCHA verification failed.";
    header("Location: response-message.php");
    exit;
}

/* =====================================
   SANITIZE INPUT FUNCTION
===================================== */
function clean($data)
{
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/* =====================================
   GET & VALIDATE FORM DATA
===================================== */
$name = clean($_POST['name_data'] ?? '');
$email = filter_var($_POST['email_data'] ?? '', FILTER_VALIDATE_EMAIL);
$phone = clean($_POST['phone'] ?? '');
$message = clean($_POST['message_data'] ?? '');

if (empty($name) || !$email || empty($message)) {
    $_SESSION['message'] = "❌ Please fill all required fields.";
    header("Location: response-message.php");
    exit;
}

/* =====================================
   EMAIL HTML TEMPLATE
===================================== */
$emailBody = "
<!DOCTYPE html>
<html lang='en'>
<head>
<meta charset='UTF-8'>
<title>New Website Enquiry</title>
</head>

<body style='margin:0;padding:0;background:#f4f6f8;font-family:Arial,sans-serif;'>

<table width='100%' cellpadding='0' cellspacing='0'>
<tr>
<td align='center' style='padding:30px;'>

<table width='600' cellpadding='0' cellspacing='0'
style='background:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 4px 10px rgba(0,0,0,0.05);'>

<!-- HEADER -->
<tr>
<td style='background:#0b132b;padding:25px;text-align:center;'>
<h2 style='color:#ffffff;margin:0;font-weight:600;'>New Contact Enquiry</h2>
</td>
</tr>

<!-- BODY -->
<tr>
<td style='padding:30px;color:#333;'>

<p style='font-size:15px;'>You have received a new enquiry from your website.</p>

<table width='100%' cellpadding='10' cellspacing='0'
style='background:#f9fafb;border-radius:6px;'>

<tr>
<td width='30%'><strong>Name</strong></td>
<td>{$name}</td>
</tr>

<tr>
<td><strong>Email</strong></td>
<td>{$email}</td>
</tr>

<tr>
<td><strong>Phone</strong></td>
<td>{$phone}</td>
</tr>

<tr>
<td><strong>Message</strong></td>
<td>{$message}</td>
</tr>

</table>

<div style='text-align:center;margin-top:30px;'>
<a href='mailto:{$email}'
style='display:inline-block;background:#eece00;color:#000;
padding:14px 32px;border-radius:30px;
text-decoration:none;font-weight:bold;'>
Reply to Customer
</a>
</div>

</td>
</tr>

<!-- FOOTER -->
<tr>
<td style='background:#f1f1f1;text-align:center;padding:15px;font-size:12px;color:#666;'>
© " . date('Y') . " Your Company Name<br>
Your Address Here
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>
";

/* =====================================
   SEND EMAIL USING PHPMailer
===================================== */
$mail = new PHPMailer(true);

try {

    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUser;
    $mail->Password = $smtpPass; // APP PASSWORD
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $smtpPort;
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ];
    $mail->CharSet = 'UTF-8';

    $mail->setFrom($smtpUser, 'Website Enquiry');
    $mail->addAddress($adminEmail);

    $mail->isHTML(true);
    $mail->Subject = 'New Website Contact Enquiry';
    $mail->Body = $emailBody;
    $mail->AltBody = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nMessage: {$message}";

    $mail->send();

    $_SESSION['message'] = "✅ Your enquiry has been sent successfully.";
    header("Location: response-message.php");
    exit;

} catch (Exception $e) {

    $_SESSION['message'] = "❌ Email could not be sent. Please try again later.";
    header("Location: response-message.php");
    exit;
}
