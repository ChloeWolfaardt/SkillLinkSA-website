<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post'])) {
    $user_id      = $_SESSION['user_id'];
    $service_name = trim($_POST['service_name']);
    $category     = trim($_POST['category']);
    $description  = trim($_POST['description']);
    $price        = floatval($_POST['price']);
    $photo        = "";

    
    if (empty($service_name) || empty($category) || empty($description) || $price <= 0) {
        $error = "Please fill in all fields correctly.";
    } else {
        
        if (!empty($_FILES['photo']['name'])) {
            $allowed_types = ['image/jpeg','image/png','image/gif'];
            if (in_array($_FILES['photo']['type'], $allowed_types)) {
                $photo = uniqid() . "_" . basename($_FILES['photo']['name']);
                $target = "uploads/" . $photo;
                move_uploaded_file($_FILES['photo']['tmp_name'], $target);
            } else {
                $error = "Invalid file type. Only JPG, PNG, GIF allowed.";
            }
        }

        if (empty($error)) {
    $stmt = $conn->prepare("INSERT INTO services (user_id, service_name, category, description, price, approved) 
                            VALUES (?, ?, ?, ?, ?, 'Pending')");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("isssd", $user_id, $service_name, $category, $description, $price);

    if ($stmt->execute()) {
        $success = "Service submitted successfully! Awaiting admin approval.";
    } else {
        $error = "Error posting service: " . $stmt->error;
    }
    $stmt->close();
}

    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post Service - SkillLink SA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Post New Service</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="hero">
    <h2>Add Your Service</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <p class="success"><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">
        <input type="text" name="service_name" placeholder="Service Name" required>
        
        <select name="category" required>
            <option value="">Select Category</option>
            <option value="Tutoring">Tutoring</option>
            <option value="Cleaning">Cleaning</option>
            <option value="Repairs">Repairs</option>
            <option value="Plumbing">Plumbing</option>
            <option value="Hairdressing">Hairdressing</option>
            <option value="Catering">Catering</option>
            <option value="Gardening">Gardening</option>
            <option value="Other">Other</option>
        </select>
        
        <textarea name="description" placeholder="Describe your service" required></textarea>
        <input type="number" name="price" placeholder="Rate per hour (R)" step="0.01" min="1" required>
        
        <label>Upload Profile Photo:</label>
        <input type="file" name="photo" accept="image/*">

        <button type="submit" name="post">Submit Service</button>
    </form>
</section>

</body>
</html>

