<?php
$conn = mysqli_connect("localhost","root","","visitor_management_db");

$id = $_GET['id'] ?? '';
$email = $_GET['email'] ?? '';

if (!$id || !$email) {
    die("Invalid request.");
}

$result = mysqli_query($conn,"
    SELECT * FROM visitors
    WHERE visitor_id='$id'
    AND email='$email'
    AND approval_status='Approved'
");

$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Unauthorized request.");
}

// If exit already requested
if ($row['exit_status'] === 'Pending' || $row['exit_status'] === 'Approved') {
    $alreadyRequested = true;
} else {
    $alreadyRequested = false;

    // Save exit request
    mysqli_query($conn,"
        UPDATE visitors
        SET exit_requested_at=NOW(), exit_status='Pending'
        WHERE visitor_id='$id'
    ");

    // Refresh data
    $result = mysqli_query($conn,"
        SELECT * FROM visitors
        WHERE visitor_id='$id'
    ");
    $row = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Exit Request</title>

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
    width:420px;
    background:white;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
    overflow:hidden;
}

.header{
    background: linear-gradient(135deg, #0d6efd, #003b9c);
    padding:22px;
    color:white;
    text-align:center;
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
    text-align:center;
}

.badge{
    display:inline-block;
    padding:8px 14px;
    border-radius:999px;
    font-size:13px;
    font-weight:bold;
    margin-bottom:15px;
}

.pending{ background:#fff3cd; color:#856404; }
.approved{ background:#d4edda; color:#155724; }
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
.value{ font-weight:600; color:#111; }

.footer{
    padding:18px;
    background:#f8fbff;
    border-top:1px dashed #c9d7ff;
    text-align:center;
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
        <h2>EXIT REQUEST</h2>
        <p>Visitor Exit Authorization System</p>
    </div>

    <div class="body">

        <?php if ($row['exit_status'] === 'Approved') { ?>
            <div class="badge approved">✅ Exit Approved</div>
            <p>You have been approved to leave the school.</p>

        <?php } else { ?>
            <div class="badge pending">⏳ Exit Request Sent</div>

            <?php if ($alreadyRequested) { ?>
                <p>Your exit request is already pending.</p>
            <?php } else { ?>
                <p>Your exit request has been successfully submitted.</p>
            <?php } ?>

            <p><b>Please wait for admin approval before leaving.</b></p>
        <?php } ?>

        <div class="info">
            <div class="row">
                <div class="label">Visitor Name</div>
                <div class="value"><?= htmlspecialchars($row['full_name']) ?></div>
            </div>

            <div class="row">
                <div class="label">Ticket ID</div>
                <div class="value">VMS-<?= $row['visitor_id'] ?></div>
            </div>

            <div class="row">
                <div class="label">Exit Requested</div>
                <div class="value">
                    <?= $row['exit_requested_at']
                        ? date("d M Y, h:i A", strtotime($row['exit_requested_at']))
                        : "—"
                    ?>
                </div>
            </div>
        </div>

    </div>

    <div class="footer">
        <div>If you need help, contact the school office.</div>
        <a class="btn" href="javascript:window.close()">Close</a>
    </div>

</div>

</div>
</body>
</html>
