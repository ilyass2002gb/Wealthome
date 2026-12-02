<?php
/**
 * api/inquiries.php — واجهة برمجة الاستفسارات
 *
 * POST (JSON)      → إنشاء استفسار جديد (متاح للعموم)
 * GET              → عرض قائمة الاستفسارات (للمسؤول فقط)
 * PATCH ?id=N      → تحديد استفسار كمقروء (للمسؤول فقط)
 * DELETE ?id=N     → حذف استفسار (للمسؤول فقط)
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

// ---- POST: إنشاء استفسار جديد (متاح للعموم) ----
// يعمل فقط إذا لم يُحدَّد أي إجراء خاص
if ($method === 'POST' && !isset($_GET['action'])) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // إذا لم يكن JSON، نجرب POST العادي (للمرونة)
    if (!$input) $input = $_POST;

    $name    = trim($input['name']    ?? '');
    $email   = trim($input['email']   ?? '');
    $phone   = trim($input['phone']   ?? '');
    $message = trim($input['message'] ?? '');
    $subject = trim($input['subject'] ?? 'Property Inquiry');
    $prop_id = isset($input['property_id']) ? (int)$input['property_id'] : null;

    if (!$name || !$email || !$message) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'الاسم والبريد الإلكتروني والرسالة مطلوبة.']);
        exit;
    }

    try {
        $stmt = db()->prepare(
            'INSERT INTO `client` (property_id, Nom, email, Tel, message, subject, status)
             VALUES (?, ?, ?, ?, ?, ?, "new")'
        );
        $stmt->execute([$prop_id, $name, $email, $phone, $message, $subject]);
        echo json_encode(['success' => true, 'id' => db()->lastInsertId()]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ---- إجراءات المسؤول فقط ----
require_admin();

// ---- GET: عرض جميع الاستفسارات ----
if ($method === 'GET') {
    try {
        $stmt = db()->query(
            'SELECT c.ID_Client as id, c.Nom as client_name, c.email as client_email, c.Tel as client_phone, c.message, c.subject, c.status, c.created_at, c.property_id, l.title as property_title 
             FROM client c 
             LEFT JOIN `local` l ON c.property_id = l.ID_Local 
             ORDER BY c.created_at DESC'
        );
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ---- PATCH / POST (تحديد كمقروء) ----
if ($method === 'PATCH' || ($method === 'POST' && isset($_GET['action']) && $_GET['action'] === 'mark_read')) {
    $id = (int)($_GET['id'] ?? 0);
    if (!$id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'معرّف الاستفسار مفقود.']);
        exit;
    }

    try {
        $stmt = db()->prepare('UPDATE client SET status = "read" WHERE ID_Client = ?');
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ---- DELETE: حذف استفسار ----
if ($method === 'DELETE') {
    $id = (int)($_GET['id'] ?? 0);
    if (!$id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'معرّف الاستفسار مفقود.']);
        exit;
    }

    try {
        $stmt = db()->prepare('DELETE FROM client WHERE ID_Client = ?');
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

http_response_code(405);
echo json_encode(['success' => false, 'error' => 'الطريقة غير مسموح بها.']);
