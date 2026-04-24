<?php
ob_start();
error_reporting(0);
ini_set('display_errors', 0);
require_once __DIR__ . '/db.php';
ob_clean();

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'get_students') {
    $res  = $conn->query("SELECT id, id_number, CONCAT(first_name,' ',last_name) AS name, year_level, course, remaining_session FROM students ORDER BY id_number");
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    echo json_encode(['success' => true, 'data' => $rows]); exit;
}

if ($action === 'add_student') {
    $id_number  = trim($_POST['id_number']   ?? '');
    $last_name  = trim($_POST['last_name']   ?? '');
    $first_name = trim($_POST['first_name']  ?? '');
    $mid        = trim($_POST['middle_name'] ?? '');
    $year       = intval($_POST['year_level']?? 0);
    $course     = trim($_POST['course']      ?? '');
    $address    = trim($_POST['address']     ?? '');
    $email      = trim($_POST['email']       ?? '');
    $pw         = $_POST['password']         ?? 'password123';

    if (!$id_number||!$last_name||!$first_name||!$year||!$course||!$email) {
        echo json_encode(['success'=>false,'message'=>'Fill in all required fields.']); exit;
    }
    $chk = $conn->prepare("SELECT id FROM students WHERE email=? OR id_number=?");
    $chk->bind_param('ss',$email,$id_number); $chk->execute(); $chk->store_result();
    if ($chk->num_rows > 0) { echo json_encode(['success'=>false,'message'=>'Email or ID already exists.']); exit; }
    $chk->close();

    $hashed = password_hash($pw ?: 'password123', PASSWORD_DEFAULT);
    $stmt   = $conn->prepare("INSERT INTO students (id_number,last_name,first_name,middle_name,year_level,course,address,email,password) VALUES (?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param('ssssissss',$id_number,$last_name,$first_name,$mid,$year,$course,$address,$email,$hashed);
    echo $stmt->execute()
        ? json_encode(['success'=>true,'message'=>'Student added successfully.'])
        : json_encode(['success'=>false,'message'=>'Failed to add student.']);
    $stmt->close(); exit;
}

if ($action === 'get_student') {
    $id   = intval($_GET['id'] ?? $_POST['id'] ?? 0);
    $stmt = $conn->prepare("SELECT id,id_number,last_name,first_name,middle_name,year_level,course,address,email,remaining_session FROM students WHERE id=?");
    $stmt->bind_param('i',$id); $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc(); $stmt->close();
    echo json_encode(['success'=>true,'data'=>$row]); exit;
}

if ($action === 'edit_student') {
    $id   = intval($_POST['id'] ?? 0);
    $idn  = trim($_POST['id_number']   ?? '');
    $ln   = trim($_POST['last_name']   ?? '');
    $fn   = trim($_POST['first_name']  ?? '');
    $mn   = trim($_POST['middle_name'] ?? '');
    $yr   = intval($_POST['year_level']?? 0);
    $co   = trim($_POST['course']      ?? '');
    $ad   = trim($_POST['address']     ?? '');
    $em   = trim($_POST['email']       ?? '');
    $sess = intval($_POST['remaining_session'] ?? 30);

    $stmt = $conn->prepare("UPDATE students SET id_number=?,last_name=?,first_name=?,middle_name=?,year_level=?,course=?,address=?,email=?,remaining_session=? WHERE id=?");
    $stmt->bind_param('ssssisssii',$idn,$ln,$fn,$mn,$yr,$co,$ad,$em,$sess,$id);
    echo $stmt->execute()
        ? json_encode(['success'=>true,'message'=>'Student updated.'])
        : json_encode(['success'=>false,'message'=>'Update failed.']);
    $stmt->close(); exit;
}

if ($action === 'delete_student') {
    $id   = intval($_POST['id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param('i',$id);
    echo $stmt->execute()
        ? json_encode(['success'=>true,'message'=>'Student deleted.'])
        : json_encode(['success'=>false,'message'=>'Delete failed.']);
    $stmt->close(); exit;
}

if ($action === 'reset_sessions') {
    $conn->query("UPDATE students SET remaining_session = 30");
    echo json_encode(['success'=>true,'message'=>'All sessions reset to 30.']); exit;
}

if ($action === 'post_announcement') {
    $msg = trim($_POST['message'] ?? '');
    if (!$msg) { echo json_encode(['success'=>false,'message'=>'Announcement cannot be empty.']); exit; }
    $stmt = $conn->prepare("INSERT INTO announcements (message) VALUES (?)");
    $stmt->bind_param('s',$msg);
    echo $stmt->execute()
        ? json_encode(['success'=>true,'message'=>'Announcement posted.'])
        : json_encode(['success'=>false,'message'=>'Failed to post.']);
    $stmt->close(); exit;
}

if ($action === 'sitin') {
    $id_number = trim($_POST['id_number'] ?? '');
    $purpose   = trim($_POST['purpose']   ?? '');
    $lab       = trim($_POST['lab']       ?? '');
    if (!$id_number||!$purpose||!$lab) { echo json_encode(['success'=>false,'message'=>'Fill in all fields.']); exit; }

    $s = $conn->prepare("SELECT id, remaining_session FROM students WHERE id_number=?");
    $s->bind_param('s',$id_number); $s->execute();
    $stu = $s->get_result()->fetch_assoc(); $s->close();

    if (!$stu) { echo json_encode(['success'=>false,'message'=>'Student not found.']); exit; }
    if ($stu['remaining_session'] <= 0) { echo json_encode(['success'=>false,'message'=>'No remaining sessions.']); exit; }

    $chk = $conn->prepare("SELECT id FROM sitin_records WHERE student_id=? AND status='active'");
    $chk->bind_param('i',$stu['id']); $chk->execute(); $chk->store_result();
    if ($chk->num_rows > 0) { echo json_encode(['success'=>false,'message'=>'Student is already sitting in.']); exit; }
    $chk->close();

    $stmt = $conn->prepare("INSERT INTO sitin_records (student_id,purpose,lab,login_time,date,status) VALUES (?,?,?,NOW(),CURDATE(),'active')");
    $stmt->bind_param('iss',$stu['id'],$purpose,$lab);
    if ($stmt->execute()) {
        $conn->query("UPDATE students SET remaining_session = remaining_session - 1 WHERE id = ".intval($stu['id']));
        echo json_encode(['success'=>true,'message'=>'Student sat in successfully.']);
    } else {
        echo json_encode(['success'=>false,'message'=>'Sit-in failed.']);
    }
    $stmt->close(); exit;
}

if ($action === 'search_student') {
    $q    = '%'.trim($_POST['query'] ?? '').'%';
    $stmt = $conn->prepare("SELECT id,id_number,CONCAT(first_name,' ',last_name) AS name,course,year_level,remaining_session FROM students WHERE id_number LIKE ? OR first_name LIKE ? OR last_name LIKE ? LIMIT 10");
    $stmt->bind_param('sss',$q,$q,$q); $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); $stmt->close();
    echo json_encode(['success'=>true,'data'=>$rows]); exit;
}

if ($action === 'timeout') {
    $id   = intval($_POST['sitin_id'] ?? 0);
    $stmt = $conn->prepare("UPDATE sitin_records SET logout_time=NOW(), status='done' WHERE id=?");
    $stmt->bind_param('i',$id);
    echo $stmt->execute()
        ? json_encode(['success'=>true,'message'=>'Timed out successfully.'])
        : json_encode(['success'=>false,'message'=>'Timeout failed.']);
    $stmt->close(); exit;
}

if ($action === 'get_sitin_records') {
    $res  = $conn->query("SELECT sr.id,s.id_number,CONCAT(s.first_name,' ',s.last_name) AS name,sr.purpose,sr.lab,sr.login_time,sr.logout_time,sr.date,sr.status FROM sitin_records sr JOIN students s ON s.id=sr.student_id ORDER BY sr.date DESC,sr.login_time DESC");
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    echo json_encode(['success'=>true,'data'=>$rows]); exit;
}

if ($action === 'get_stats') {
    $total  = $conn->query("SELECT COUNT(*) AS c FROM students")->fetch_assoc()['c'];
    $active = $conn->query("SELECT COUNT(*) AS c FROM sitin_records WHERE status='active'")->fetch_assoc()['c'];
    $ttl    = $conn->query("SELECT COUNT(*) AS c FROM sitin_records")->fetch_assoc()['c'];
    $res    = $conn->query("SELECT purpose,COUNT(*) AS cnt FROM sitin_records GROUP BY purpose");
    $brkdn  = [];
    while ($r = $res->fetch_assoc()) $brkdn[] = $r;
    echo json_encode(['success'=>true,'total_students'=>$total,'currently_sitin'=>$active,'total_sitin'=>$ttl,'breakdown'=>$brkdn]); exit;
}

echo json_encode(['success'=>false,'message'=>'Unknown action.']);
$conn->close();
