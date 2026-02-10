<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect("localhost","root","","visitor_management_db");

$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$query = "SELECT * FROM visitors WHERE 1";

if ($search) {
    $query .= " AND (full_name LIKE '%$search%' OR email LIKE '%$search%')";
}

if ($status) {
    $query .= " AND approval_status='$status'";
}

$query .= " ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
body {
    font-family: Segoe UI, Arial, sans-serif;
  background: linear-gradient(to right, white, skyblue);
    padding: 30px;
}

h2 {
    margin-bottom: 5px;
}

.logged-in {
    margin-bottom: 15px;
    font-size: 14px;
}

.top-bar {
    margin-bottom: 15px;
}

.top-bar a {
    margin-left: 10px;
    text-decoration: none;
    font-weight: bold;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    font-size: 12px;
}

th {
    background: #007bff;
    color: white;
    padding: 8px;
}

td {
    padding: 6px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

img {
    border-radius: 5px;
    border: 1px solid #ccc;
}

.badge-approved { color: green; font-weight: bold; }
.badge-pending  { color: orange; font-weight: bold; }
.badge-declined { color: red; font-weight: bold; }

.action a {
    font-weight: bold;
    text-decoration: none;
    margin: 0 4px;
}
</style>
</head>

<body>

<h2 style="color: blue; text-align: center;"> Visitor Management Dashboard</h2>

<p class="logged-in">
    Logged in as: <b style="color: blue;"><?= htmlspecialchars($_SESSION['admin_name']) ?></b>
</p>

<div class="top-bar">
<form method="GET" style="display:inline;">
    <input type="text" name="search" placeholder="Search name or email"
           value="<?= htmlspecialchars($search) ?>">
    <select name="status">
        <option value="">All</option>
        <option value="Approved">Approved</option>
        <option value="Pending">Pending</option>
        <option value="Declined">Declined</option>
    </select>
    <button type="submit">Filter</button>
</form>

<a href="export_csv.php">Export CSV</a> |
<a href="logout.php">Logout</a>

</div>

<table>
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>ID</th>
    <th>Face</th>
    <th>Submitted</th>
    <th>Entry Approved</th>
    <th>Entry Status</th>
    <th>Entry Action By</th>
    <th>Exit Requested</th>
    <th>Exit Approved</th>
    <th>Exit Status</th>
    <th>Exit Action By</th>
    <th>Actions</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>

<td><?= htmlspecialchars($row['full_name']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>

<td>
<?php if (!empty($row['id_image'])) { ?>
    <a href="../assets/uploads/<?= $row['id_image'] ?>" target="_blank">
        <img src="../assets/uploads/<?= $row['id_image'] ?>" width="35">
    </a>
<?php } else echo "—"; ?>
</td>

<td>
<?php if (!empty($row['face_image'])) { ?>
    <a href="../assets/uploads/<?= $row['face_image'] ?>" target="_blank">
        <img src="../assets/uploads/<?= $row['face_image'] ?>" width="35">
    </a>
<?php } else echo "—"; ?>
</td>


<td><?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></td>

<td>
<?= $row['approval_time']
    ? date("d M Y, h:i A", strtotime($row['approval_time']))
    : "—" ?>
</td>

<td>
<?php
if ($row['approval_status'] === 'Approved')
    echo "<span class='badge-approved'>Approved</span>";
elseif ($row['approval_status'] === 'Declined')
    echo "<span class='badge-declined'>Declined</span>";
else
    echo "<span class='badge-pending'>Pending</span>";
?>
</td>

<td><?= $row['entry_action_by'] ?? "—" ?></td>

<td>
<?= $row['exit_requested_at']
    ? date("d M Y, h:i A", strtotime($row['exit_requested_at']))
    : "—" ?>
</td>

<td>
<?= $row['exit_approved_at']
    ? date("d M Y, h:i A", strtotime($row['exit_approved_at']))
    : "—" ?>
</td>

<td>
<?php
if ($row['exit_status'] === 'Approved')
    echo "<span class='badge-approved'>Approved</span>";
elseif ($row['exit_status'] === 'Declined')
    echo "<span class='badge-declined'>Declined</span>";
elseif ($row['exit_status'] === 'Pending')
    echo "<span class='badge-pending'>Pending</span>";
else
    echo "—";
?>
</td>

<td><?= $row['exit_action_by'] ?? "—" ?></td>

<td class="action">
<?php if ($row['approval_status'] === 'Pending') { ?>
    <a href="approve.php?id=<?= $row['visitor_id'] ?>">Approve Entry</a> |
    <a href="decline.php?id=<?= $row['visitor_id'] ?>">Decline</a>

<?php } elseif ($row['exit_status'] === 'Pending') { ?>
    <a href="approve_exit.php?id=<?= $row['visitor_id'] ?>">Approve Exit</a> |
    <a href="decline_exit.php?id=<?= $row['visitor_id'] ?>">Decline Exit</a>

<?php } else { echo "—"; } ?>
</td>

</tr>
<?php } ?>
</table>

</body>
</html>
