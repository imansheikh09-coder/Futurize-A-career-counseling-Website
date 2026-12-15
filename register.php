<?php
include 'db.php';

function back_to_form($error) {
    header("Location: register.html?error=" . $error);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.html");
    exit();
}

$fname = trim($_POST['fname'] ?? '');
$lname = trim($_POST['lname'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['pass'] ?? '';
$username = $fname . " " . $lname;

// Check the input on the server too, not only in the browser
if ($fname === '' || $lname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) back_to_form("invalid");
if (strlen($password) < 6) back_to_form("short");

$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
if ($check->get_result()->num_rows > 0) back_to_form("exists");

$hashed = password_hash($password, PASSWORD_DEFAULT);
$insert = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$insert->bind_param("sss", $username, $email, $hashed);

try {
    $insert->execute();
} catch (mysqli_sql_exception $e) {
    // Log the real error for the developer; show the user only a simple message.
    error_log("Futurize register failed: " . $e->getMessage());
    back_to_form("failed");
}

header("Location: loginpage.html?registered=1");
exit();
?>
