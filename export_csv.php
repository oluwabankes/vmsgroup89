<?php
session_start();

// Protect export
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "visitor_management_db");
if (!$conn) {
    die("Database connection failed");
}

/* ---------- CSV HEADERS ---------- */
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=visitor_records.csv');

/* ---------- OPEN OUTPUT STREAM ---------- */
$output = fopen('php://output', 'w');

/* ---------- COLUMN HEADERS ---------- */
fputcsv($output, [
    'Visitor ID',
    'Full Name',
    'Email',
    'Visitor Type',
    'Reason',
    'Approval Status',
    'Auto Approval',
    'Submitted At',
    'Approved At'
]);

/* ---------- FETCH DATA ---------- */
$query = "
    SELECT 
        visitor_id,
        full_name,
        email,
        visitor_status,
        reason,
        approval_status,
        auto_approval,
        created_at,
        approval_time
    FROM visitors
    ORDER BY created_at DESC
";

$result = mysqli_query($conn, $query);

/* ---------- WRITE ROWS ---------- */
while ($row = mysqli_fetch_assoc($result)) {

    fputcsv($output, [
        $row['visitor_id'],
        $row['full_name'],
        $row['email'],
        $row['visitor_status'],
        $row['reason'],
        $row['approval_status'],
        $row['auto_approval'] ? 'Yes' : 'No',
        $row['created_at'],
        $row['approval_time'] ?? ''
    ]);
}

fclose($output);
exit;
