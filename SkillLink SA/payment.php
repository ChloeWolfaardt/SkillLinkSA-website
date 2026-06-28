<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay'])) {
    $service_id = intval($_POST['service_id']);
    $payer_name = trim($_POST['payer_name']);
    $amount     = floatval($_POST['amount']);

    if ($service_id <= 0 || empty($payer_name) || $amount <= 0) {
        $error = "Please fill in all fields correctly.";
    } else {
        
        $stmt = $conn->prepare("INSERT INTO payments (service_id, payer_name, amount, status) VALUES (?, ?, ?, 'Pending')");
        $stmt->bind_param("isd", $service_id, $payer_name, $amount);

        if ($stmt->execute()) {
            $stmt->close();

            
            $approved = rand(0,1); 

            if ($approved) {
                
                $update = $conn->prepare("UPDATE payments SET status='Approved' WHERE service_id=? AND payer_name=?");
                $update->bind_param("is", $service_id, $payer_name);
                $update->execute();
                $update->close();

                $success = "Payment Successful. Funds will be released to the service provider after completion.";
            } else {
                
                $update = $conn->prepare("UPDATE payments SET status='Declined' WHERE service_id=? AND payer_name=?");
                $update->bind_param("is", $service_id, $payer_name);
                $update->execute();
                $update->close();

                $error = "Payment Failed. Please try again.";
            }
        } else {
            $error = "Error processing payment. Please try again.";
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payments - SkillLink SA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Escrow Payment (Demo)</h2>
<p style="color:red;"> Demo Only — This is a fake payment system for assignment purposes. No real transactions occur.</p>

<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
<?php if (!empty($success)): ?>
    <p class="success"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>

<form method="POST" action="">
    <input type="number" name="service_id" placeholder="Service ID" required>
    <input type="text" name="payer_name" placeholder="Your Name" required>
    <input type="number" name="amount" placeholder="Amount" step="0.01" min="1" required>
    <button type="submit" name="pay">Pay Securely</button>
</form>

</body>
</html>

