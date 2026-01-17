<?php
$conn = new mysqli("localhost", "root", "", "smartslot");
if ($conn->connect_error) {
    die("DB Error");
}
?>
