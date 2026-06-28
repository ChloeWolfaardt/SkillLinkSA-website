<?php
session_start();
include 'db_connect.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review'])) {
    $service_id    = intval($_POST['service_id']);
    $reviewer_name = trim($_POST['reviewer_name']);
    $rating        = intval($_POST['rating']);
    $comment       = trim($_POST['comment']);

    
    if ($service_id <= 0 || empty($reviewer_name) || $rating < 1 || $rating > 5 || empty($comment)) {
        $error = "Please fill in all fields correctly.";
    } else {
        
        $stmt = $conn->prepare("INSERT INTO reviews (service_id, reviewer_name, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isis", $service_id, $reviewer_name, $rating, $comment);

        if ($stmt->execute()) {
            $success = "Review submitted successfully!";
        } else {
            $error = "Error submitting review. Please try again.";
        }
        $stmt->close();
    }
}


$result = $conn->query("SELECT * FROM reviews ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Service Reviews - SkillLink SA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Leave a Review</h2>

<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
<?php if (!empty($success)): ?>
    <p class="success"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>

<form method="POST" action="">
    <input type="number" name="service_id" placeholder="Service ID" required>
    <input type="text" name="reviewer_name" placeholder="Your Name" required>
    <input type="number" name="rating" min="1" max="5" required>
    <textarea name="comment" placeholder="Write your review..." required></textarea>
    <button type="submit" name="review">Submit Review</button>
</form>

<h2>All