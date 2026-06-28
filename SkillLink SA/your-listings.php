<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM services WHERE service_id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: your-listings.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_service'])) {
    $id = intval($_POST['service_id']);
    $name = trim($_POST['service_name']);
    $desc = trim($_POST['description']);

    $stmt = $conn->prepare("UPDATE services SET service_name=?, description=? WHERE service_id=? AND user_id=?");
    $stmt->bind_param("ssii", $name, $desc, $id, $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: your-listings.php");
    exit();
}


$listings = $conn->prepare("SELECT * FROM services WHERE user_id=? ORDER BY service_id DESC");
$listings->bind_param("i", $user_id);
$listings->execute();
$result = $listings->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Listings - SkillLink SA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Your Listings</h1>
    <nav>
        <a href="user_dashboard_process.php">Back to Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="hero">
    <h2>Manage Your Services</h2>
    <p>Here are the services you’ve posted. You can edit or delete them below.</p>
</section>

<section>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card">
            <p><strong><?php echo htmlspecialchars($row['service_name']); ?></strong></p>
            <p>Description: <?php echo htmlspecialchars($row['description']); ?></p>
            <p>Status: <?php echo htmlspecialchars($row['approved']); ?></p>

            
            <form method="POST" action="your-listings.php" style="margin-top:10px;">
                <input type="hidden" name="service_id" value="<?php echo $row['service_id']; ?>">
                <input type="text" name="service_name" value="<?php echo htmlspecialchars($row['service_name']); ?>" required>
                <textarea name="description" required><?php echo htmlspecialchars($row['description']); ?></textarea>
                <button type="submit" name="edit_service">Save Changes</button>
            </form>

            
            <a class="btn" href="your-listings.php?delete=<?php echo $row['service_id']; ?>" 
               onclick="return confirm('Are you sure you want to delete this service?');">
                Delete
            </a>
        </div>
    <?php endwhile; ?>
</section>

</body>
</html>
