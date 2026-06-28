<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SkillLink SA Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>SkillLink SA</h1>
    <p class="tagline">Skill up, Link Up</p>
    <nav>
        <div class="dropdown">
            <button class="dropbtn">☰ Menu</button>
            <div class="dropdown-content">
                <a href="login.php">Login/Register</a>
                <a href="user-dashboard.php">Go to User Dashboard</a>
                <a href="training.php">Help ?</a>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="admin.php">Admin Panel</a>
                <?php endif; ?>
                <a href="payment.php">Payment</a> 
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </nav>
</header>

<section class="hero">
    <form method="GET" action="services.php" class="search-bar">
        <input type="text" name="search" placeholder="Search skills/services">
        <button type="submit">Search</button>
    </form>
</section>

<section class="banner">
    <div class="banner-text">
        <span>Welcome to SkillLink SA — Skill up, Link Up! Find trusted tutors, plumbers, cleaners, caterers, hair stylists and more. Post your service today and start earning!</span>
    </div>
</section>

<section class="featured">
    <h2>Featured Services, for you</h2>
    <div class="tiles">
        <a href="services.php?search=Hairdressing" class="tile hairdressing">Hairdressing</a>
        <a href="services.php?search=Plumbing" class="tile plumbing">Plumbing</a>
        <a href="services.php?search=Tutoring" class="tile tutoring">Tutoring</a>
        <a href="services.php?search=Gardening" class="tile gardening">Gardening</a>
        <a href="services.php?search=Cleaning" class="tile cleaning">Cleaning</a>
        <a href="services.php?search=Catering" class="tile catering">Catering</a>
    </div>
</section>

</body>
</html>







