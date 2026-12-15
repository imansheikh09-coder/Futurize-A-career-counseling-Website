<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: loginpage.html");
    exit();
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$next = $_POST['next'] ?? '';

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();

// Same message for wrong email or wrong password, so nobody can find out which emails are registered.
if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['username'] = $user['username'];
    // Only allow known pages here, never a URL typed by the user
    header("Location: " . ($next === 'quiz' ? "quiz.php" : "dashboard.php"));
    exit();
}

$back = "loginpage.html?error=invalid" . ($next === 'quiz' ? "&next=quiz" : "");
header("Location: $back");
exit();
?>
