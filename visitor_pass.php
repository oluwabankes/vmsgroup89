<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect("localhost","root","","visitor_management_db");
$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM visitors WHERE visitor_id=$id");
$row = mysqli_fetch_assoc($result);

header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=visitor_pass_{$id}.html");
?>

<!DOCTYPE html>
<html>
<head>
<title>Visitor Pass</title>
<style>
body { font-family: Arial; background:#f4f6f8; }
.pass {
    width: 400px;
    margin: 40px auto;
    border: 2px solid #007bff;
    padding: 20px;
    border-radius: 10px;
    background: white;
}
h2 { text-align:center; color:#007bff; }
.info { margin:10px 0; }
</style>
</head>

<body>
<div class="pass">
    <h2>VISITOR PASS</h2>
    <div class="info"><b>Name:</b> <?= $row['full_name'] ?></div>
    <div class="info"><b>Email:</b> <?= $row['email'] ?></div>
    <div class="info"><b>Purpose:</b> <?= $row['reason'] ?></div>
    <div class="info"><b>Status:</b> <?= $row['approval_status'] ?></div>
    <div class="info"><b>Date:</b> <?= date("d M Y, h:i A", strtotime($row['approval_time'])) ?></div>

    <p style="text-align:center;margin-top:20px;">
        Approved by School Administration
    </p>
</div>
</body>
</html>
