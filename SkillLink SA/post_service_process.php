<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id      = $_SESSION['user_id'];
    $service_name = trim($_POST['service_name']);
    $category     = trim($_POST['category']);
    $description  = trim($_POST['description']);
    $price        = floatval($_POST['price']);
    $photo        = "";

    
    if (empty($service_name) || empty($category) || empty($description) || $price <= 0) {
        $_SESSION['error'] = "Please fill in all fields correctly.";
        header("Location: ../post-service.php");
        exit();
    }

    
    if (!empty($_FILES['photo']['name'])) {
        $allowed_types = ['image/jpeg','image/png','image/gif'];
        if (in_array($_FILES['photo']['type'], $allowed_types)) {
            $photo = uniqid() . "_" . basename($_FILES['photo']['name']);
            $target = "../uploads/" . $photo;
            if (!move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
                $_SESSION['error'] = "Error uploading photo.";
                header("Location: ../post-service.php");
                exit();
            }
        } else {
            $_SESSION['error'] = "Invalid file type. Only JPG, PNG, GIF allowed.";
            header("Location: ../post-service.php");
            exit();
        }
    }

    
    $stmt = $conn->prepare("INSERT INTO services (user_id, service_name, category, description, price, profile_photo, approved) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("isssds", $user_id, $service_name, $category, $description, $price, $photo);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Service submitted successfully! Awaiting admin approval.";
        header("Location: ../services.php");
        exit();
    } else {
        $_SESSION['error'] = "Error posting service. Please try again.";
        header("Location: ../post-service.php");
        exit();
    }

    $stmt->close();
} else {
    header("Location: ../post-service.php");
    exit();
}
?>

