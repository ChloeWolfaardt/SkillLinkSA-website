<?php
session_start();
include 'db_connect.php';

$search = "";
$sql = "SELECT * FROM services WHERE approved = 'Approved'";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = trim($_GET['search']);
    $sql = "SELECT * FROM services 
            WHERE (service_name LIKE ? OR category LIKE ?) 
            AND approved = 'Approved'";
    $stmt = $conn->prepare($sql);
    $like = "%" . $search . "%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Services - SkillLink SA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <form method="GET" action="">
        <input type="text" name="search" placeholder="Search skills/services" value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>
</nav>

<h1>Available Services</h1>

<?php if ($result && $result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($row['service_name']); ?></h3>
            <p><strong>Category:</strong> <?php echo htmlspecialchars($row['category']); ?></p>
            <p><?php echo htmlspecialchars($row['description']); ?></p>
            <p><strong>Price:</strong> R<?php echo number_format($row['price'], 2); ?></p>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No services found.</p>
<?php endif; ?>

</body>
</html>
