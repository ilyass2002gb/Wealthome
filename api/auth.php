<?php
/**
 * api/auth.php
 * Handles admin login and logout.
 * POST  { username, password } → logs in, starts session
 * POST  { action: 'logout' }   → logs out
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
// Also accept regular form POST
if (empty($data)) {
    $data = $_POST;
}

$action = $data['action'] ?? 'login';

// ---- Logout ----
if ($action === 'logout') {
    logout_admin();
    // logout_admin() redirects, so we never reach here
}

// ---- Login ----
$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');

if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Username and password are required.']);
    exit;
}

try {
    $stmt = db()->prepare('SELECT id, username, password FROM admins WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id']       = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        echo json_encode(['success' => true, 'redirect' => '/ilyass-kh/admin_dashboard.php']);
    } else {
        http_response_code(401);
        echo json_encode(['success' => false, 'error' => 'Incorrect username or password.']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}
