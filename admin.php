<?php
session_start();
require "db.php";
if ($_SESSION['role'] != "admin") header("Location:index.php");

$q = $conn->query("
SELECT b.id,u.username,b.booking_date,b.booking_time 
FROM bookings b JOIN users u ON b.user_id=u.id
");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3">
<span class="navbar-brand">Admin Panel</span>
<a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
</nav>

<div class="container mt-4">
<div class="table-responsive">
<table class="table table-striped">
<tr><th>User</th><th>Date</th><th>Time</th><th>Action</th></tr>
<?php while($r=$q->fetch_assoc()): ?>
<tr>
<td><?= $r['username'] ?></td>
<td><?= $r['booking_date'] ?></td>
<td><?= $r['booking_time'] ?></td>
<td><a href="delete.php?id=<?= $r['id'] ?>" class="btn btn-danger btn-sm">Delete</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</div>
</body>
</html>
