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

$row = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM visitors WHERE visitor_id='$id'")
);

mysqli_query($conn,"
UPDATE visitors SET
approval_status='Approved',
approval_time=NOW(),
entry_action_by='{$_SESSION['admin_name']}'
WHERE visitor_id='$id'
");

$baseUrl = "https://gawsy-pearly-gil.ngrok-free.dev";

$passLink = "$baseUrl/visitor_management/visitor/download_pass.php?id=$id&email={$row['email']}";
$exitLink = "$baseUrl/visitor_management/visitor/request_exit.php?id=$id&email={$row['email']}";

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
 $mail->Username = 'oluwabankes@gmail.com';
            $mail->Password = 'krpo vntq oisw dill';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;
$mail->setFrom('yourgmail@gmail.com','School Admin');
$mail->addAddress($row['email'],$row['full_name']);
$mail->isHTML(true);
$mail->Subject = 'Visit Approved';

$mail->Body = "
<p>Hello <b>{$row['full_name']}</b>,</p>
<p>Your visit has been <b>approved</b>.</p>
<p><a href='$passLink'>Download Visitor Pass</a></p>
<p><a href='$exitLink'>Request Exit</a></p>
";

$mail->send();
header("Location: dashboard.php");
exit;
