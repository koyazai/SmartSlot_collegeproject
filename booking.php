<?php
session_start();
require "db.php";
if ($_SESSION['role'] != "user") header("Location:index.php");

$booked = [];
$res = $conn->query("SELECT booking_date, booking_time FROM bookings");
while($r = $res->fetch_assoc()){
    $booked[] = $r['booking_date']." ".$r['booking_time'];
}

// Generate 15-minute intervals from 9:00 AM to 5:00 PM
$timeSlots = [];
for($h = 9; $h <= 17; $h++) {
    for($m = 0; $m < 60; $m += 15) {
        if($h == 17 && $m > 0) break; // Stop after 5:00 PM
        $timeSlots[] = sprintf("%02d:%02d:00", $h, $m);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3">
<span class="navbar-brand">SmartSlot</span>
<a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
</nav>

<div class="container mt-4">
<?php if (isset($_SESSION['booking_success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($_SESSION['booking_success']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['booking_success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['booking_error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= htmlspecialchars($_SESSION['booking_error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['booking_error']); ?>
<?php endif; ?>

<div class="card p-4 shadow">
<h2>Book Slot (9AM – 5PM)</h2>
<form action="book.php" method="post">
<input class="form-control mb-2" name="name" value="<?= $_SESSION['name'] ?>" readonly>
<input type="date" name="date" class="form-control mb-2" id="bookingDate" required min="<?= date('Y-m-d') ?>">

<select name="time" class="form-control mb-3" id="timeSelect">
<option value="">Select a date first</option>
</select>

<button class="btn btn-success w-100">Book</button>
</form>
</div>
</div>

<script>
const bookedSlots = <?= json_encode($booked) ?>;
const timeSlots = <?= json_encode($timeSlots) ?>;
const bookingDate = document.getElementById('bookingDate');
const timeSelect = document.getElementById('timeSelect');

function updateTimeSlots() {
    const selectedDate = bookingDate.value;
    timeSelect.innerHTML = '<option value="">Select time</option>';
    
    if (!selectedDate) {
        timeSelect.innerHTML = '<option value="">Select a date first</option>';
        return;
    }
    
    timeSlots.forEach(function(slot) {
        const slotKey = selectedDate + " " + slot;
        const isBooked = bookedSlots.includes(slotKey);
        const displayTime = new Date('2000-01-01 ' + slot).toLocaleTimeString('en-US', {hour: 'numeric', minute: '2-digit', hour12: true});
        const disabled = isBooked ? 'disabled' : '';
        timeSelect.innerHTML += '<option value="' + slot + '" ' + disabled + '>' + displayTime + (isBooked ? ' (Booked)' : '') + '</option>';
    });
}

bookingDate.addEventListener('change', updateTimeSlots);
</script>
</body>
</html>

