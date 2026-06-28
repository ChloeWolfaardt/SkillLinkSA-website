<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$listings = 0;
$booked   = 0;


$stmt = $conn->prepare("SELECT COUNT(*) FROM services WHERE user_id = ?");
if (!$stmt) {
    die("Prepare failed (services): " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($listings);
$stmt->fetch();
$stmt->close();


$stmt = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
if (!$stmt) {
    die("Prepare failed (bookings): " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($booked);
$stmt->fetch();
$stmt->close();


$_SESSION['listings'] = $listings;
$_SESSION['booked']   = $booked;


header("Location: user-dashboard.php");
exit();
?>



