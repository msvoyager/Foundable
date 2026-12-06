<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Method not allowed.',
    ]);
    exit;
}

require_once 'config/config.php';
$conn->set_charset('utf8mb4');

$rawBody = file_get_contents('php://input');
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
$payload = [];

if (stripos($contentType, 'application/json') !== false && $rawBody !== '') {
    $decoded = json_decode($rawBody, true);
    if (is_array($decoded)) {
        $payload = $decoded;
    }
} else {
    $payload = $_POST;
}

$itemCode = trim((string)($payload['item_code'] ?? ''));
$studentId = trim((string)($payload['student_id'] ?? ''));
$phoneNumber = trim((string)($payload['phone_number'] ?? ''));
$note = trim((string)($payload['note'] ?? ''));

if ($itemCode === '' || $studentId === '' || $phoneNumber === '' || $note === '') {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Please complete all required fields.',
    ]);
    exit;
}

if (mb_strlen($itemCode) > 20) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Item code must be 20 characters or fewer.',
    ]);
    exit;
}

if (mb_strlen($studentId) > 30) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Student ID must be 30 characters or fewer.',
    ]);
    exit;
}

if (mb_strlen($phoneNumber) > 20) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Contact number must be 20 characters or fewer.',
    ]);
    exit;
}

try {
    $itemStmt = $conn->prepare("SELECT item_code FROM items WHERE item_code = ? AND status = 'available' LIMIT 1");
    if (!$itemStmt) {
        throw new RuntimeException('Failed to prepare item lookup.');
    }

    $itemStmt->bind_param('s', $itemCode);
    $itemStmt->execute();
    $itemStmt->store_result();

    if ($itemStmt->num_rows === 0) {
        $itemStmt->close();
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'error' => 'This item is no longer available.',
        ]);
        exit;
    }
    $itemStmt->close();

    $insertStmt = $conn->prepare(
        'INSERT INTO claims (student_id, item_code, phone_number, note) VALUES (?, ?, ?, ?)'
    );
    if (!$insertStmt) {
        throw new RuntimeException('Failed to prepare claim insert.');
    }

    $insertStmt->bind_param('ssss', $studentId, $itemCode, $phoneNumber, $note);
    $insertStmt->execute();
    $claimId = $insertStmt->insert_id;
    $insertStmt->close();

    http_response_code(201);
    echo json_encode([
        'success' => true,
        'claim_id' => $claimId,
        'message' => 'Your claim has been submitted.',
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Unable to submit claim right now. Please try again.',
    ]);
}
