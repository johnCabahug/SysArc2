<?php
ob_start();
error_reporting(0);
ini_set('display_errors', 0);
require_once __DIR__ . '/db.php';
ob_clean();

header('Content-Type: application/json; charset=utf-8');

$email    = trim($_POST['email']    ?? '');
$password = $_POST['password']      ?? '';

if (!$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'Please enter your email and password.']);
    exit;
}

// Admin hardcoded login
if ($email === 'admin@ccs.com' && $password === 'admin123') {
    $_SESSION['role']       = 'admin';
    $_SESSION['email']      = $email;
    $_SESSION['name']       = 'CCS Admin';
    $_SESSION['flash']      = 'Welcome back, CCS Admin!';
    $_SESSION['flash_type'] = 'success';
    echo json_encode(['success' => true, 'role' => 'admin']);
    exit;
}

// Student login
$stmt = $conn->prepare("SELECT id, id_number, first_name, last_name, password FROM students WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
    exit;
}

$user = $result->fetch_assoc();
if (!password_verify($password, $user['password'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
    exit;
}

$_SESSION['role']       = 'student';
$_SESSION['student_id'] = $user['id'];
$_SESSION['id_number']  = $user['id_number'];
$_SESSION['name']       = $user['first_name'] . ' ' . $user['last_name'];
$_SESSION['email']      = $email;
$_SESSION['flash']      = 'Welcome back, ' . $user['first_name'] . '!';
$_SESSION['flash_type'] = 'success';

echo json_encode(['success' => true, 'role' => 'student']);
$stmt->close();
$conn->close();
