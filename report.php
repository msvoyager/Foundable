<?php
require_once "config/config.php";
require_once "config/cloudinary.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: report.html");
    exit;
}

// ── Collect & sanitise inputs ──
$student_id    = trim($_POST['student_id']    ?? '');
$item_name     = trim($_POST['item_name']     ?? '');
$report_type   = trim($_POST['report_type'] ?? '');
$item_location = trim($_POST['location'] ?? '');
$date = trim($_POST['date'] ?? '');
$time = trim($_POST['time'] ?? '');
$description = trim($_POST['description'] ?? '');


$errors = [];

if ($student_id === "") {
    $errors[] = "Student ID is required.";
}
if ($item_name === "") {
    $errors[] = "Item name is required.";
}
if (!in_array($report_type, ["lost", "found"], true)) {
    $errors[] = "Report type must be 'lost' or 'found' (received: '" . htmlspecialchars($report_type, ENT_QUOTES, 'UTF-8') . "').";
}
if ($item_location === "") {
    $errors[] = "Location is required.";
}
if ($date === "") {
    $errors[] = "Date is required.";
} else {
    $parsedDate = DateTime::createFromFormat('Y-m-d', $date);
    if (!$parsedDate || $parsedDate->format('Y-m-d') !== $date) {
        $errors[] = "Date must be a valid YYYY-MM-DD date.";
    }
}
if ($time === "") {
    $errors[] = "Approximate time is required.";
}
if ($description === "") {
    $errors[] = "Description & contact details are required.";
}

if (!empty($errors)) {
    exit("Validation failed: " . implode(" ", $errors));
}

// ── Check if student_id exists in users table ──
$userStmt = $conn->prepare("SELECT student_id FROM users WHERE student_id = ?");
$userStmt->bind_param("s", $student_id);
$userStmt->execute();
$userStmt->store_result();

if ($userStmt->num_rows === 0) {
    $userStmt->close();
    $conn->close();
    header("Location: report.html?error=no_account");
    exit;
}
$userStmt->close();

$prefix = ($report_type === "found") ? "F" : "L";
$itemCode = $prefix . strtoupper(bin2hex(random_bytes(3)));


//handling image upload

$imageUrl = null;

if (
    isset($_FILES["item_image"]) &&
    $_FILES["item_image"]["error"] !== UPLOAD_ERR_NO_FILE
) {
    if ($_FILES["item_image"]["error"] !== UPLOAD_ERR_OK) {
        exit("Image upload failed.");
    }

    if ($_FILES["item_image"]["size"] > 5 * 1024 * 1024) {
        exit("Image must be smaller than 5 MB.");
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES["item_image"]["tmp_name"]);

    $allowedTypes = [
        "image/jpeg",
        "image/png",
        "image/webp"
    ];

    if (!in_array($mime, $allowedTypes, true)) {
        exit("Only JPG, PNG and WebP images are allowed.");
    }

    //uploading to cloudinary
    $result = $cloudinary->uploadApi()->upload(
        $_FILES["item_image"]["tmp_name"],
        [
            "folder" => "foundable/items"
        ]
    );
    //getting the image url
    $imageUrl = $result["secure_url"];

}


$sql = "INSERT INTO items
(
    item_code,
    title,
    type,
    location,
    date,
    time,
    description,
    image,
    student_id,
    status

)
VALUES (?, ?, ?, ?, ?, ?, ?, ?,?, 'available')";

$stmt = $conn->prepare($sql);

$stmt->execute([
    $itemCode,
    $item_name,
    $report_type,
    $item_location,
    $date,
    $time,
    $description,
    $imageUrl,
    $student_id

]);


header("Location: index.html");

?>