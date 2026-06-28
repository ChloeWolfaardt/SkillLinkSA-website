<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$full_name = $_SESSION['full_name'] ?? "User";
$listings  = $_SESSION['listings'] ?? 0;
$booked    = $_SESSION['booked'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard - SkillLink SA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Your SkillLink</h1>
    <p>Hello, <?php echo htmlspecialchars($full_name); ?>!</p>
</header>

<div class="stats">
    <div><p>Your Listings</p><h2><?php echo $listings; ?></h2></div>
    <div><p>Booked Listings</p><h2><?php echo $booked; ?></h2></div>
</div>

<div class="dashboard-buttons">
    <a href="post-service.php">➕ Add New Service</a>
    <a href="your-listings.php">📋 Your Listings (<?php echo $listings; ?>)</a>
    <a href="booked-listings.php">📅 Booked Listings (<?php echo $booked; ?>)</a>
    
    <a href="logout.php">🚪 Logout</a>
</div>

<footer>
    <p>© 2026 SkillLink SA. All rights reserved.</p>
</footer>

</body>
</html>



