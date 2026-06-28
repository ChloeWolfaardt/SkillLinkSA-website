<?php
session_start();
include 'db_connect.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}


if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $stmt = $conn->prepare("UPDATE features SET status = IF(status='Enabled','Disabled','Enabled') WHERE feature_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}


if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM features WHERE feature_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['feature_name'])) {
    $name = trim($_POST['feature_name']);
    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO features (feature_name, status) VALUES (?, 'Enabled')");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $stmt->close();
    }
}


$features = $conn->query("SELECT * FROM features ORDER BY feature_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Features - SkillLink SA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Feature Management</h1>
    <nav>
        <a href="admin.php">Back to Admin Panel</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="hero">
    <h2>Website Features</h2>
    <p>Add, enable/disable, or remove features for SkillLink SA.</p>
</section>

<section class="features-section">
    <h2>Current Features</h2>
    <?php while ($row = $features->fetch_assoc()): ?>
        <div class="feature-card">
            <h3><?php echo htmlspecialchars($row['feature_name']); ?></h3>
            <p>Status: <?php echo htmlspecialchars($row['status']); ?></p>
            <a class="btn" href="features.php?toggle=<?php echo $row['feature_id']; ?>">
                <?php echo $row['status'] === 'Enabled' ? 'Disable' : 'Enable'; ?>
            </a>
            <a class="btn" href="features.php?delete=<?php echo $row['feature_id']; ?>" 
               onclick="return confirm('Are you sure you want to delete this feature?');">
                Delete
            </a>
        </div>
    <?php endwhile; ?>
</section>

<section class="features-section">
    <h2>Add New Feature</h2>
    <form method="POST" action="features.php">
        <input type="text" name="feature_name" placeholder="Enter feature name" required>
        <button type="submit">Add Feature</button>
    </form>
</section>

</body>
</html>