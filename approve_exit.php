<?php
session_start();
if (!isset($_SESSION['admin'])) exit;

$conn = mysqli_connect("localhost","root","","visitor_management_db");
$id = $_GET['id'];

mysqli_query($conn,"
UPDATE visitors SET
exit_status='Approved',
exit_approved_at=NOW(),
exit_action_by='{$_SESSION['admin_name']}'
WHERE visitor_id='$id'
");

header("Location: dashboard.php");
exit;
