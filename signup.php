<?php
require_once "config/config.php";

// Show an alert and return to the form (typed values are kept by the browser)
function fail($messages) {
    $text = implode("\n", (array)$messages);
    echo "<script>alert(" . json_encode($text) . "); window.history.back();</script>";
    exit;
}

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: signup_page.html");
    exit;
}

// Collect inputs
$student_id    = trim($_POST['student_id']    ?? '');
$student_email = trim($_POST['student_email'] ?? '');
$phone_number  = trim($_POST['phone']         ?? '');
$password      = $_POST['password']           ?? '';

// Validation
$errors = [];
if ($student_id === '') {
    $errors[] = "Student ID is required.";
}
if (!filter_var($student_email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "A valid email address is required.";
}
if ($phone_number === '') {
    $errors[] = "Phone number is required.";
}
if (strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters.";
}

// Duplicate check
if (empty($errors)) {
    $stmt = $conn->prepare("SELECT student_id FROM users WHERE student_id = ? OR student_email = ?");
    $stmt->bind_param("ss", $student_id, $student_email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = "An account with this Student ID or email already exists.";
    }
    $stmt->close();
}

if (!empty($errors)) {
    fail($errors);
}

// Hash password and insert
$password_hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO users (student_id, student_email, phone_number, password_hash)
     VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("ssss", $student_id, $student_email, $phone_number, $password_hash);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header("Location: signin.html");
    exit;
}

$stmt->close();
$conn->close();
fail("Registration failed. Please try again.");