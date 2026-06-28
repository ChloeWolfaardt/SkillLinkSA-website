<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name     = trim($_POST['full_name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $skills   = trim($_POST['skills']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = "user"; 
    $photo    = "default-avatar.png"; 

    
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $error = "Email already registered.";
    }
    $stmt->close();

    
    if (empty($error) && !empty($_FILES['profile_photo']['name'])) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['profile_photo']['type'], $allowed_types)) {
            $photo = uniqid() . "_" . basename($_FILES['profile_photo']['name']);
            $target = "uploads/" . $photo;
            if (!move_uploaded_file($_FILES['profile_photo']['tmp_name'], $target)) {
                $error = "Error uploading photo.";
            }
        } else {
            $error = "Invalid file type. Only JPG, PNG, GIF allowed.";
        }
    }

    
    if (empty($error)) {
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password, profile_photo, skills, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $name, $email, $phone, $password, $photo, $skills, $role);

        if ($stmt->execute()) {
            header("Location: login.php?registered=1");
            exit();
        } else {
            $error = "Registration failed. Please try again.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - SkillLink SA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Create Account</h2>

<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone" placeholder="Phone Number">
    <input type="text" name="skills" placeholder="Skills (e.g. Hairdressing, Plumbing)">
    <input type="file" name="profile_photo" accept="image/*">
    <input type="password" name="password" placeholder="Password" required>
    
    <button type="submit" name="register">Register</button>
</form>

</body>
</html>
