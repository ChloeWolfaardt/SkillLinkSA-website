<?php
session_start();
include 'db_connect.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


$stmt = $conn->prepare("SELECT full_name, email, phone, skills, profile_photo FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $name   = trim($_POST['full_name']);
    $phone  = trim($_POST['phone']);
    $skills = trim($_POST['skills']);

    
    if (!empty($_FILES['profile_photo']['name'])) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['profile_photo']['type'], $allowed_types)) {
            $photo = uniqid() . "_" . basename($_FILES['profile_photo']['name']);
            $target = "uploads/" . $photo;
            move_uploaded_file($_FILES['profile_photo']['tmp_name'], $target);
        } else {
            $error = "Invalid file type. Only JPG, PNG, GIF allowed.";
        }
    } else {
        $photo = $user['profile_photo']; 
    }

    if (empty($error)) {
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, skills = ?, profile_photo = ? WHERE user_id = ?");
        $stmt->bind_param("ssssi", $name, $phone, $skills, $photo, $user_id);
        if ($stmt->execute()) {
            $success = "Profile updated successfully!";
            
            $user['full_name'] = $name;
            $user['phone'] = $phone;
            $user['skills'] = $skills;
            $user['profile_photo'] = $photo;
        } else {
            $error = "Error updating profile. Please try again.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile - SkillLink SA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Your Profile</h2>

<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
<?php if (!empty($success)): ?>
    <p class="success"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
    <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
    <input type="text" name="skills" value="<?php echo htmlspecialchars($user['skills']); ?>">
    <img src="uploads/<?php echo htmlspecialchars($user['profile_photo']); ?>" width="120" alt="Profile Photo">
    <input type="file" name="profile_photo" accept="image/*">
    <button type="submit" name="update">Update Profile</button>
</form>

</body>
</html>
