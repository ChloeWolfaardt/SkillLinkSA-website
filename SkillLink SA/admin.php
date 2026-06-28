<?php
session_start();
include 'db_connect.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}


if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $stmt = $conn->prepare("UPDATE services SET approved='Approved' WHERE service_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}


$services = $conn->query("SELECT * FROM services ORDER BY service_id DESC");
$users    = $conn->query("SELECT user_id, full_name, email, phone, role FROM users ORDER BY user_id DESC");
$payments = $conn->query("SELECT * FROM payments ORDER BY payment_id DESC");
$reviews  = $conn->query("SELECT * FROM reviews ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - SkillLink SA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Admin Dashboard</h1>
    <nav>
        <a href="index.php">Back to Main Site</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="hero">
    <h2>Site Management Console</h2>
    <p>Approve services, manage users, monitor payments, oversee reviews, and manage features.</p>
</section>

<section class="dashboard-links">
    <a href="#services">Manage Services</a>
    <a href="#users">Manage Users</a>
    <a href="#payments">View Payments</a>
    <a href="#reviews">View Reviews</a>
    <a href="features.php" class="btn-admin">Manage Features</a>
</section>

<section id="services">
    <h2>Approve Services</h2>
    <?php while ($row = $services->fetch_assoc()): ?>
        <div class="card">
            <p><strong><?php echo htmlspecialchars($row['service_name']); ?></strong></p>
            <p>Status: <?php echo htmlspecialchars($row['approved']); ?></p>
            <?php if ($row['approved'] !== 'Approved'): ?>
                <a class="btn" href="admin.php?approve=<?php echo $row['service_id']; ?>"
                   onclick="return confirm('Approve this service?');">Approve</a>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</section>

<section id="users">
    <h2>Registered Users</h2>
    <?php while ($row = $users->fetch_assoc()): ?>
        <div class="card">
            <p><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></p>
            <p>Email: <?php echo htmlspecialchars($row['email']); ?></p>
            <p>Phone: <?php echo htmlspecialchars($row['phone']); ?></p>
            <p>Role: <?php echo htmlspecialchars($row['role']); ?></p>
        </div>
    <?php endwhile; ?>
</section>

<section id="payments">
    <h2>Payments</h2>
    <?php while ($row = $payments->fetch_assoc()): ?>
        <div class="card">
            <p>Service ID: <?php echo htmlspecialchars($row['service_id']); ?></p>
            <p>Payer: <?php echo htmlspecialchars($row['payer_name']); ?></p>
            <p>Amount: R<?php echo number_format($row['amount'], 2); ?></p>
            <p>Status: <?php echo htmlspecialchars($row['status']); ?></p>
        </div>
    <?php endwhile; ?>
</section>

<section id="reviews">
    <h2>Reviews</h2>
    <?php 
    if ($reviews && $reviews->num_rows > 0): 
        while ($row = $reviews->fetch_assoc()): ?>
            <div class="card">
                <p><strong><?php echo htmlspecialchars($row['reviewer_name']); ?></strong></p>
                <p>Service ID: <?php echo htmlspecialchars($row['service_id']); ?></p>
                <p>Rating: <?php echo intval($row['rating']); ?>/5</p>
                <p><?php echo htmlspecialchars($row['comment']); ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No reviews yet.</p>
    <?php endif; ?>
</section>


</body>
</html>
