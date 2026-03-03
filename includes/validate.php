<?php
// ============================================================
//  includes/validate.php  -  Server-Side Validation Library
// ============================================================

function validate_student_id(string $v): bool {
    // FA21-BCS-001 format
    return (bool) preg_match('/^[A-Z]{2}\d{2}-[A-Z]{3}-\d{3}$/', $v);
}

function validate_email_addr(string $v): bool {
    return filter_var($v, FILTER_VALIDATE_EMAIL) !== false
        && strlen($v) <= 191;
}

function validate_password_strength(string $v): bool {
    return strlen($v) >= 8
        && preg_match('/[A-Z]/', $v)
        && preg_match('/[a-z]/', $v)
        && preg_match('/\d/',    $v)
        && preg_match('/[\W_]/', $v);
}

function validate_cnic(string $v): bool {
    return (bool) preg_match('/^\d{5}-\d{7}-\d$/', $v);
}

function validate_phone(string $v): bool {
    return (bool) preg_match('/^03\d{9}$/', $v);
}

function validate_cgpa(string $v): bool {
    if (!is_numeric($v)) return false;
    $f = (float) $v;
    return $f >= 0.00 && $f <= 4.00;
}

/**
 * Validates and moves an uploaded resume.
 * Returns the relative storage path on success,
 * or throws RuntimeException with a safe message.
 */
function handle_resume_upload(array $file): string {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('File upload failed. Please try again.');
    }
    if ($file['size'] > MAX_FILE_SIZE) {
        throw new RuntimeException('Resume must be smaller than 2 MB.');
    }
    $ext = strtolower(pathinfo(basename($file['name']), PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_EXT, true)) {
        throw new RuntimeException('Only PDF files are accepted.');
    }
    // finfo reads actual magic bytes - catches renamed .php files
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    if (!in_array($mime, ALLOWED_MIME, true)) {
        throw new RuntimeException('Invalid file type. Only genuine PDF files are accepted.');
    }
    // Confirm PDF magic header
    $handle = fopen($file['tmp_name'], 'rb');
    $magic  = fread($handle, 5);
    fclose($handle);
    if ($magic !== '%PDF-') {
        throw new RuntimeException('File does not appear to be a valid PDF.');
    }
    // Random non-guessable filename - never use user-supplied name
    $safe_name = bin2hex(random_bytes(16)) . '.pdf';
    $dest      = UPLOAD_DIR . $safe_name;
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0750, true);
    }
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Could not save the uploaded file.');
    }
    return 'uploads/' . $safe_name;
}