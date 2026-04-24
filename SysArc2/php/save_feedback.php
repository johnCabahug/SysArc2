<?php
error_reporting(0);
ini_set('display_errors', 0);
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit;
}

$sitin_id   = intval($_POST['sitin_id'] ?? 0);
$rating     = intval($_POST['rating']   ?? 0);
$comments   = trim($_POST['comments']   ?? '');
$student_id = $_SESSION['student_id'];

if ($rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Please select a rating (1–5 stars).']);
    exit;
}

$stmt = $conn->prepare(
    "INSERT INTO feedback (student_id, sitin_id, rating, comments) VALUES (?, ?, ?, ?)"
);
$stmt->bind_param('iiis', $student_id, $sitin_id, $rating, $comments);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Feedback submitted! Thank you.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to submit feedback.']);
}
$stmt->close();
$conn->close();
