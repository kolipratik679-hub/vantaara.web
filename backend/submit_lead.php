<?php
/**
 * Vantaara — Lead Submission Handler
 * Receives form POST data, validates, and stores
 * 
 * Currently returns success response.
 * Uncomment DB sections when MySQL is connected.
 */

// Security headers
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// ============================================
// INPUT COLLECTION & SANITIZATION
// ============================================
$name           = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8') : '';
$phone          = isset($_POST['phone']) ? preg_replace('/[^0-9+]/', '', trim($_POST['phone'])) : '';
$email          = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
$configuration  = isset($_POST['configuration']) ? htmlspecialchars(trim($_POST['configuration']), ENT_QUOTES, 'UTF-8') : '2BHK';
$site_visit     = isset($_POST['site_visit']) ? htmlspecialchars(trim($_POST['site_visit']), ENT_QUOTES, 'UTF-8') : null;
$form_location  = isset($_POST['form_location']) ? htmlspecialchars(trim($_POST['form_location']), ENT_QUOTES, 'UTF-8') : 'main';

// ============================================
// VALIDATION
// ============================================
$errors = [];

if (empty($name) || strlen($name) < 2) {
    $errors[] = 'Valid name is required.';
}

if (empty($phone) || !preg_match('/^[6-9]\d{9}$/', preg_replace('/^\+91/', '', $phone))) {
    $errors[] = 'Valid 10-digit Indian phone number is required.';
}

if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Valid email address is required.';
}

$valid_configs = ['2BHK', '3BHK'];
if (!in_array($configuration, $valid_configs)) {
    $configuration = '2BHK';
}

if (!empty($site_visit)) {
    $visit_date = DateTime::createFromFormat('Y-m-d', $site_visit);
    if (!$visit_date || $visit_date->format('Y-m-d') !== $site_visit) {
        $site_visit = null;
    }
}

// Return errors if validation fails
if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Validation failed.',
        'errors'  => $errors
    ]);
    exit;
}

// ============================================
// DATABASE INSERT (Uncomment when ready)
// ============================================

/*
require_once __DIR__ . '/../includes/db.php';

try {
    $stmt = $pdo->prepare("
        INSERT INTO leads (name, phone, email, configuration, site_visit_date, form_location, ip_address, user_agent) 
        VALUES (:name, :phone, :email, :config, :visit, :form_loc, :ip, :ua)
    ");
    
    $stmt->execute([
        ':name'     => $name,
        ':phone'    => $phone,
        ':email'    => $email,
        ':config'   => $configuration,
        ':visit'    => $site_visit,
        ':form_loc' => $form_location,
        ':ip'       => $_SERVER['REMOTE_ADDR'] ?? '',
        ':ua'       => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
    ]);
    
    $lead_id = $pdo->lastInsertId();
    
} catch (PDOException $e) {
    error_log("Lead Insert Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Something went wrong. Please try again.']);
    exit;
}
*/

// ============================================
// SUCCESS RESPONSE
// ============================================
echo json_encode([
    'success' => true,
    'message' => 'Thank you for your interest! Our team will contact you shortly.',
    'data'    => [
        'name'          => $name,
        'phone'         => $phone,
        'configuration' => $configuration,
    ]
]);
exit;
?>
