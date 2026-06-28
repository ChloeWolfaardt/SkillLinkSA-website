<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$bookings = $conn->prepare("SELECT b.*, s.service_name, s.description 
                            FROM bookings b 
                            JOIN services s ON b.service_id = s.service_id 
                            WHERE b.user_id=? ORDER BY b.booking_id DESC");
$bookings->bind_param("i", $user_id);
$bookings->execute();
$result = $bookings->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booked Listings - SkillLink SA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Booked Listings</h1>
    <nav>
        <a href="user-dashboard.php">Back to Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="hero">
    <h2>Your Booked Services</h2>
    <p>Here are the services you’ve booked.</p>
</section>

<section>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card">
            <p><strong><?php echo htmlspecialchars($row['service_name']); ?></strong></p>
            <p>Description: <?php echo htmlspecialchars($row['description']); ?></p>
            <p>Booking Date: <?php echo htmlspecialchars($row['booking_date']); ?></p>
            <p>Status: <?php echo htmlspecialchars($row['status']); ?></p>
        </div>
    <?php endwhile; ?>
</section>

</body>
</html>