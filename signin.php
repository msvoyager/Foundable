<?php
session_start();
require_once "config/config.php";

// Show an alert and return to the form (typed Student ID is kept by the browser)
function fail($message) {
    echo "<script>alert(" . json_encode($message) . "); window.history.back();</script>";
    exit;
}

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: signin.html");
    exit;
}

// Collect inputs
$student_id = trim($_POST['student_id'] ?? '');
$password   = $_POST['password']        ?? '';

// Validate
if ($student_id === '' || $password === '') {
    fail("Please enter both your Student ID and password.");
}

// Look up user
$stmt = $conn->prepare("SELECT student_id, password_hash FROM users WHERE student_id = ?");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    fail("Invalid Student ID or password.");
}

$row = $result->fetch_assoc();
$stmt->close();

// Verify password against hash
if (!password_verify($password, $row['password_hash'])) {
    fail("Invalid Student ID or password.");
}

// Success: store session and go to the home page
session_regenerate_id(true);
$_SESSION['logged_in']  = true;
$_SESSION['student_id'] = $row['student_id'];

$conn->close();
header("Location: index.html");
exit;
