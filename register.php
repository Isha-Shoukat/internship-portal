<?php
// register.php - Server-Side Registration Handler
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/validate.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit(json_encode(['success' => false, 'message' => 'Method not allowed.']));
}

$errors = [];
$student_id   = trim($_POST['student_id']   ?? '');
$full_name    = trim($_POST['full_name']    ?? '');
$email        = trim($_POST['email']        ?? '');
$password     = $_POST['password']          ?? '';
$confirm_pass = $_POST['confirm_password']  ?? '';
$cnic         = trim($_POST['cnic']         ?? '');
$phone        = trim($_POST['phone']        ?? '');
$cgpa         = trim($_POST['cgpa']         ?? '');
$dept_id      = trim($_POST['department']   ?? '');

// Re-validate ALL inputs server-side
if (!validate_student_id($student_id))
    $errors['student_id'] = 'Format must be FA21-BCS-001.';
if (empty($full_name) || strlen($full_name) < 3 || strlen($full_name) > 100)
    $errors['full_name'] = 'Full name must be 3-100 characters.';
if (!validate_email_addr($email))
    $errors['email'] = 'Enter a valid email address.';
if (!validate_password_strength($password))
    $errors['password'] = 'Password needs 8+ chars with uppercase, lowercase, digit, special char.';
if ($password !== $confirm_pass)
    $errors['confirm_password'] = 'Passwords do not match.';
if (!validate_cnic($cnic))
    $errors['cnic'] = 'Format must be 12345-1234567-1.';
if (!validate_phone($phone))
    $errors['phone'] = 'Format must be 03XXXXXXXXX.';
if (!validate_cgpa($cgpa))
    $errors['cgpa'] = 'CGPA must be between 0.00 and 4.00.';
if (!filter_var($dept_id, FILTER_VALIDATE_INT) || (int)$dept_id < 1)
    $errors['department'] = 'Select a valid department.';

// Resume upload
$resume_path = '';
if (!isset($_FILES['resume']) || $_FILES['resume']['error'] === UPLOAD_ERR_NO_FILE) {
    $errors['resume'] = 'Resume is required.';
} else {
    try {
        $resume_path = handle_resume_upload($_FILES['resume']);
    } catch (RuntimeException $e) {
        $errors['resume'] = $e->getMessage();
    }
}

if (!empty($errors)) {
    http_response_code(422);
    exit(json_encode(['success' => false, 'errors' => $errors]));
}

$db = get_db();
try {
    // Check duplicates
    $chk = $db->prepare(
        'SELECT id FROM students WHERE student_id=:sid OR email=:email OR cnic=:cnic LIMIT 1'
    );
    $chk->execute([':sid' => $student_id, ':email' => $email, ':cnic' => $cnic]);
    if ($chk->fetch()) {
        http_response_code(409);
        exit(json_encode(['success' => false, 'message' => 'Student ID, email, or CNIC already registered.']));
    }

    // Hash password with bcrypt cost 12
    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

    // Insert — all parameters bound, zero string interpolation
    $stmt = $db->prepare(
        'INSERT INTO students
           (student_id,full_name,email,password_hash,cnic,phone,cgpa,department_id,resume_path,ip_address)
         VALUES (:sid,:name,:email,:hash,:cnic,:phone,:cgpa,:dept,:resume,:ip)'
    );
    $stmt->execute([
        ':sid'    => $student_id,
        ':name'   => $full_name,
        ':email'  => $email,
        ':hash'   => $hash,
        ':cnic'   => $cnic,
        ':phone'  => $phone,
        ':cgpa'   => (float)$cgpa,
        ':dept'   => (int)$dept_id,
        ':resume' => $resume_path,
        ':ip'     => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);

    exit(json_encode(['success' => true, 'message' => 'Registration successful! Welcome aboard.']));

} catch (PDOException $e) {
    error_log('Registration error: ' . $e->getMessage());
    http_response_code(500);
    exit(json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']));
}