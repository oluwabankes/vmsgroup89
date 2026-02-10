<?php
session_start();
if (!isset($_SESSION['admin'])) exit;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../assets/phpmailer/src/Exception.php';
require __DIR__ . '/../assets/phpmailer/src/PHPMailer.php';
require __DIR__ . '/../assets/phpmailer/src/SMTP.php';

$conn = mysqli_connect("localhost","root","","visitor_management_db");
$id = $_GET['id'];

// get visitor info
$result = mysqli_query($conn,"SELECT full_name,email FROM visitors WHERE visitor_id='$id'");
$row = mysqli_fetch_assoc($result);

// update status
mysqli_query($conn,"
UPDATE visitors SET
approval_status='Declined',
approval_time=NOW(),
entry_action_by='{$_SESSION['admin_name']}'
WHERE visitor_id='$id'
");

// SEND DECLINE EMAIL
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    // 🔴 PUT YOUR DETAILS HERE
     $mail->Username = 'oluwabankes@gmail.com';
            $mail->Password = 'krpo vntq oisw dill';

    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('yourgmail@gmail.com', 'School Administration');
    $mail->addAddress($row['email'], $row['full_name']);

    $mail->Subject = 'Visitor Request Declined';
    $mail->Body =
        "Hello {$row['full_name']},\n\n" .
        "Your visit request has been declined.\n\n" .
        "For further information, please contact the school office.\n\n" .
        "Thank you.";

    $mail->send();

} catch (Exception $e) {
    // silent fail
}

header("Location: dashboard.php");
exit;
