<?php
session_start();
require "db.php";

$name = $_POST['name'];
$date = $_POST['date'];
$time = $_POST['time'];
$id   = $_SESSION['id'];

// Check if slot is already booked
$check = $conn->query("SELECT id FROM bookings WHERE booking_date='$date' AND booking_time='$time'");
if ($check->num_rows > 0) {
    $_SESSION['booking_error'] = "This time slot is already booked. Please select another time.";
    header("Location: booking.php");
    exit;
}

$conn->query("INSERT INTO bookings (user_id,name,booking_date,booking_time)
VALUES ($id,'$name','$date','$time')");

$_SESSION['booking_success'] = "Booking confirmed successfully!";
header("Location: booking.php");
