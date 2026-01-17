<?php
require "db.php";
$conn->query("DELETE FROM bookings WHERE id=".$_GET['id']);
header("Location: admin.php");
