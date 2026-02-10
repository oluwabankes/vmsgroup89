<?php
$conn = mysqli_connect("localhost","root","","visitor_management_db");

$id = $_GET['id'] ?? '';
$email = $_GET['email'] ?? '';

$result = mysqli_query($conn,
    "SELECT * FROM visitors
     WHERE visitor_id='$id'
     AND email='$email'
     AND approval_status='Approved'"
);

$row = mysqli_fetch_assoc($result);
if (!$row) die("Invalid or unauthorized access.");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Visitor Pass Ticket</title>

<style>
body{
    margin:0;
    padding:0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #eef3ff;
}

/* CENTER */
.wrapper{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    padding:20px;
}

/* TICKET */
.ticket{
    width: 420px;
    background: white;
    border-radius: 18px;
    overflow:hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    position: relative;
}

/* TOP BLUE AREA */
.ticket-header{
    background: linear-gradient(135deg, #0d6efd, #003b9c);
    color: white;
    padding: 22px;
}

.ticket-header h2{
    margin:0;
    font-size: 22px;
    letter-spacing: 1px;
}

.ticket-header p{
    margin: 6px 0 0;
    font-size: 13px;
    opacity: 0.9;
}

/* CUT OUT CIRCLES */
.ticket:before, .ticket:after{
    content:"";
    position:absolute;
    width: 34px;
    height: 34px;
    background:#eef3ff;
    border-radius: 50%;
    top: 165px;
    z-index: 5;
}

.ticket:before{ left:-17px; }
.ticket:after{ right:-17px; }

/* BODY */
.ticket-body{
    padding: 20px;
}

.info{
    display:flex;
    justify-content:space-between;
    margin: 12px 0;
    padding-bottom: 10px;
    border-bottom: 1px solid #e5e9f2;
}

.label{
    font-size: 12px;
    color:#666;
}

.value{
    font-size: 13px;
    font-weight: 600;
    color:#111;
    text-align:right;
}

/* STATUS BADGE */
.badge{
    display:inline-block;
    background:#e7f1ff;
    color:#0d6efd;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
}

/* BARCODE STYLE */
.barcode{
    margin-top: 18px;
    height: 50px;
    background: repeating-linear-gradient(
        90deg,
        #000,
        #000 3px,
        #fff 3px,
        #fff 6px
    );
    border-radius: 6px;
}

/* FOOTER */
.ticket-footer{
    padding: 18px;
    background: #f8fbff;
    border-top: 1px dashed #c9d7ff;
    text-align:center;
}

.btn{
    display:inline-block;
    background:#0d6efd;
    color:white;
    padding: 10px 16px;
    border-radius: 10px;
    text-decoration:none;
    font-weight:bold;
    margin-top: 10px;
    cursor:pointer;
}

.small{
    font-size: 12px;
    color:#555;
    margin-top: 8px;
}

/* PRINT CLEAN */
@media print {
    body{ background:white; }
    .btn, .small{ display:none; }
    .wrapper{ padding:0; }
}
</style>

</head>

<body>
<div class="wrapper">

<div class="ticket">

    <div class="ticket-header">
        <h2>VISITOR PASS</h2>
        <p>Official School Entry Ticket</p>
    </div>

    <div class="ticket-body">

        <div style="text-align:center;margin-bottom:15px;">
            <span class="badge">APPROVED</span>
        </div>

        <div class="info">
            <div class="label">Visitor Name</div>
            <div class="value"><?= htmlspecialchars($row['full_name']) ?></div>
        </div>

        <div class="info">
            <div class="label">Email</div>
            <div class="value"><?= htmlspecialchars($row['email']) ?></div>
        </div>

        <div class="info">
            <div class="label">Reason</div>
            <div class="value"><?= htmlspecialchars($row['reason']) ?></div>
        </div>

        <div class="info">
            <div class="label">Visitor Status</div>
            <div class="value"><?= htmlspecialchars($row['visitor_status']) ?></div>
        </div>

        <div class="info">
            <div class="label">Approved At</div>
            <div class="value">
                <?= date("d M Y, h:i A", strtotime($row['approval_time'])) ?>
            </div>
        </div>

        <div class="info">
            <div class="label">Ticket ID</div>
            <div class="value">VMS-<?= $row['visitor_id'] ?></div>
        </div>

        <div class="barcode"></div>
    </div>

    <div class="ticket-footer">
        <div><b>Present this ticket at the school gate</b></div>

        <a class="btn" onclick="window.print()">Download / Print Ticket</a>

        <div class="small">
            This pass is valid for today only.
        </div>
    </div>

</div>

</div>
</body>
</html>
