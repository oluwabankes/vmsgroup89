<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../assets/phpmailer/src/Exception.php';
require __DIR__ . '/../assets/phpmailer/src/PHPMailer.php';
require __DIR__ . '/../assets/phpmailer/src/SMTP.php';

$conn = mysqli_connect("localhost", "root", "", "visitor_management_db");
if (!$conn) die("Database connection failed");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name   = $_POST['full_name'];
    $email  = $_POST['email'];
    $reason = $_POST['reason'];
    $visitorStatus = $_POST['visitor_status'];

    // Upload ID
    $id_image = $_FILES['id_image']['name'];
    move_uploaded_file($_FILES['id_image']['tmp_name'], "../assets/uploads/$id_image");

    // Face capture
    $autoApproval = isset($_POST['auto_approval']) ? 1 : 0;
    $faceImage = null;

    if (!empty($_POST['face_data'])) {
        $faceImage = "face_" . time() . ".png";
        file_put_contents(
            "../assets/uploads/$faceImage",
            base64_decode(str_replace('data:image/png;base64,','',$_POST['face_data']))
        );
    }

    // Approval logic
    $approvalStatus = ($autoApproval && $faceImage) ? "Approved" : "Pending";
    $approvalTime   = ($approvalStatus === "Approved") ? date("Y-m-d H:i:s") : null;

    // Save visitor
    mysqli_query($conn, "
        INSERT INTO visitors
        (full_name,email,reason,visitor_status,id_image,face_image,auto_approval,approval_status,approval_time)
        VALUES
        ('$name','$email','$reason','$visitorStatus','$id_image','$faceImage','$autoApproval','$approvalStatus','$approvalTime')
    ");
    $last_id = mysqli_insert_id($conn);
header("Location: success.php?id=$last_id");
exit;


    // Get inserted ID (IMPORTANT)
    $visitorId = mysqli_insert_id($conn);

    // 🔐 NGROK / HTTPS BASE URL (CHANGE THIS)
    $baseUrl = "https://gawsy-pearly-gil.ngrok-free.dev";

    // Send email if auto-approved
    if ($approvalStatus === "Approved") {

        $passLink = "$baseUrl/visitor_management/visitor/download_pass.php"
                  . "?id=$visitorId&email=" . urlencode($email);

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;

            $mail->Username = 'oluwabankes@gmail.com';
            $mail->Password = 'krpo vntq oisw dill';

            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('yourgmail@gmail.com', 'School Administration');
            $mail->addAddress($email, $name);

            $mail->Subject = 'Visitor Approved & Pass';

            $mail->Body =
                "Hello $name,\n\n" .
                "Your visit request has been APPROVED automatically.\n\n" .
                "Download your visitor pass using the link below:\n" .
                "$passLink\n\n" .
                "Please present this pass at the school gate.\n\n" .
                "Thank you.";

            $mail->send();

        } catch (Exception $e) {
            // silent fail
        }
    }

    header("Location: success.html");
    exit;
}
?>
