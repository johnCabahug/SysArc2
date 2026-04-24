<?php
error_reporting(0);
ini_set('display_errors', 0);
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit;
}

$sid     = $_SESSION['student_id'];
$purpose = trim($_POST['purpose'] ?? '');
$lab     = trim($_POST['lab']     ?? '');
$time_in = trim($_POST['time_in'] ?? '');
$date    = trim($_POST['date']    ?? '');

if (!$purpose || !$lab || !$time_in || !$date) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all reservation fields.']);
    exit;
}

$stmt = $conn->prepare(
    "INSERT INTO reservations (student_id, purpose, lab, time_in, date) VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param('issss', $sid, $purpose, $lab, $time_in, $date);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Reservation submitted successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to submit reservation.']);
}
$stmt->close();
$conn->close();
