<?php
ob_start();
error_reporting(0);
ini_set('display_errors', 0);
require_once __DIR__ . '/db.php';
ob_clean();

header('Content-Type: application/json; charset=utf-8');

$id_number   = trim($_POST['id_number']   ?? '');
$last_name   = trim($_POST['last_name']   ?? '');
$first_name  = trim($_POST['first_name']  ?? '');
$middle_name = trim($_POST['middle_name'] ?? '');
$year_level  = intval($_POST['year_level'] ?? 0);
$course      = trim($_POST['course']      ?? '');
$address     = trim($_POST['address']     ?? '');
$email       = trim($_POST['email']       ?? '');
$password    = $_POST['password']         ?? '';
$confirm     = $_POST['confirm_password'] ?? '';

if (!$id_number || !$last_name || !$first_name || !$year_level || !$course || !$address || !$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}
if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters.']);
    exit;
}
if ($password !== $confirm) {
    echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
    exit;
}

$chk = $conn->prepare("SELECT id FROM students WHERE email = ? OR id_number = ?");
$chk->bind_param('ss', $email, $id_number);
$chk->execute();
$chk->store_result();
if ($chk->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Email or ID Number is already registered.']);
    exit;
}
$chk->close();

$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt   = $conn->prepare(
    "INSERT INTO students (id_number, last_name, first_name, middle_name, year_level, course, address, email, password)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param('ssssissss', $id_number, $last_name, $first_name, $middle_name, $year_level, $course, $address, $email, $hashed);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Registration successful! Redirecting to login...']);
} else {
    echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
}
$stmt->close();
$conn->close();
