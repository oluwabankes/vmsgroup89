<?php
$conn = mysqli_connect("localhost","root","","visitor_management_db");

$id = $_GET['id'] ?? '';
if (!$id) die("Invalid request.");

$result = mysqli_query($conn,"SELECT * FROM visitors WHERE visitor_id='$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) die("Visitor not found.");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Registration Successful</title>

<style>
body{
    margin:0;
    padding:0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background:#eef3ff;
}
.wrapper{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    padding:20px;
}
.card{
    width:440px;
    background:white;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
    overflow:hidden;
    text-align:center;
}
.header{
    background: linear-gradient(135deg, #0d6efd, #003b9c);
    padding:22px;
    color:white;
}
.header h2{
    margin:0;
    font-size:22px;
    letter-spacing:1px;
}
.header p{
    margin:8px 0 0;
    font-size:13px;
    opacity:0.9;
}
.body{
    padding:22px;
}
.check{
    font-size:55px;
    margin:10px 0;
}
.badge{
    display:inline-block;
    background:#fff3cd;
    color:#856404;
    padding:8px 14px;
    border-radius:999px;
    font-size:13px;
    font-weight:bold;
    margin-bottom:12px;
}
.info{
    text-align:left;
    margin-top:15px;
    border-top:1px solid #e5e9f2;
    padding-top:15px;
    font-size:14px;
}
.row{
    display:flex;
    justify-content:space-between;
    margin:10px 0;
}
.label{ color:#666; }
.value{ font-weight:600; color:#111; text-align:right; }

.footer{
    padding:18px;
    background:#f8fbff;
    border-top:1px dashed #c9d7ff;
    font-size:13px;
    color:#444;
}
.btn{
    display:inline-block;
    margin-top:12px;
    padding:10px 16px;
    border-radius:10px;
    background:#0d6efd;
    color:white;
    text-decoration:none;
    font-weight:bold;
}
</style>
</head>

<body>
<div class="wrapper">
<div class="card">

    <div class="header">
        <h2>REGISTRATION SUCCESSFUL</h2>
        <p>Visitor Management System</p>
    </div>

    <div class="body">
        <div class="check">✅</div>

        <div class="badge">⏳ Pending Approval</div>

        <p style="margin:0 0 10px;">
            Your request has been submitted successfully.
        </p>

        <p style="margin:0;">
            You will receive an email once an admin approves or declines your request.
        </p>

        <div class="info">
            <div class="row">
                <div class="label">Visitor Name</div>
                <div class="value"><?= htmlspecialchars($row['full_name']) ?></div>
            </div>

            <div class="row">
                <div class="label">Email</div>
                <div class="value"><?= htmlspecialchars($row['email']) ?></div>
            </div>

            <div class="row">
                <div class="label">Reason</div>
                <div class="value"><?= htmlspecialchars($row['reason']) ?></div>
            </div>

            <div class="row">
                <div class="label">Ticket ID</div>
                <div class="value">VMS-<?= $row['visitor_id'] ?></div>
            </div>

            <div class="row">
                <div class="label">Submitted At</div>
                <div class="value">
                    <?= date("d M Y, h:i A", strtotime($row['created_at'])) ?>
                </div>
            </div>
        </div>

      
    </div>

    <div class="footer">
        Please wait for approval before entering the school premises.
    </div>

</div>
</div>
</body>
</html>
