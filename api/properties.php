<?php
/**
 * api/properties.php — uses `local` table (projetw database)
 *
 * GET               → all available properties (public)
 * POST multipart    → add new property with file upload (admin only)
 * DELETE ?id=N      → delete property (admin only)
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

// ---- GET: جلب جميع العقارات ----
if ($method === 'GET') {
    try {
        $stmt = db()->query(
            'SELECT l.*, p.Nom_P AS owner_nom, p.Prenom_P AS owner_prenom, p.Tel_P AS owner_tel
             FROM `local` l
             LEFT JOIN `proprietaire` p ON p.ID_pro = l.ID_pro
             ORDER BY l.number ASC, l.ID_Local ASC'
        );
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ---- POST: إضافة عقار جديد (للمسؤول فقط) ----
if ($method === 'POST') {
    require_admin();

    $title   = trim($_POST['title']   ?? 'New Property');
    $type    = trim($_POST['type']    ?? 'house');
    $price   = floatval($_POST['price']   ?? 0);
    $address = trim($_POST['address'] ?? '');
    $beds    = (int)($_POST['beds']   ?? 0);
    $baths   = (int)($_POST['baths']  ?? 0);
    $sqft    = (int)($_POST['sqft']   ?? 0);
    $badge   = trim($_POST['badge']   ?? 'New');
    $desc    = trim($_POST['description'] ?? '');
    $id_pro  = (int)($_POST['id_pro'] ?? 1);

    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $photo = null;

    if ($id > 0) {
        $oldProp = db()->prepare('SELECT Photo FROM `local` WHERE ID_Local = ?');
        $oldProp->execute([$id]);
        $old = $oldProp->fetch();
        if ($old) $photo = $old['Photo'];
    }

    if (!empty($_FILES['photo']['name'])) {
        $uploadDir = __DIR__ . '/../assets/images/uploads/';
        
        // التأكد من وجود المجلد وإمكانية الكتابة فيه
        if (!is_dir($uploadDir)) {
            if (!@mkdir($uploadDir, 0755, true)) {
                http_response_code(500);
                echo json_encode(['success' => false, 'error' => 'Impossible de créer le répertoire de téléchargement.']);
                exit;
            }
        }
        if (!is_writable($uploadDir)) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Le répertoire de téléchargement n\'est pas accessible en écriture.']);
            exit;
        }

        $ext     = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp','gif'];
        if (!in_array($ext, $allowed)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Type d\'image invalide (jpg, png, webp, gif autorisés).']);
            exit;
        }

        $filename = 'prop_' . time() . '_' . uniqid() . '.' . $ext;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $filename)) {
            // حذف الصورة القديمة إذا كانت موجودة
            if ($photo && strpos($photo, 'uploads/') === 0) {
                $oldPath = __DIR__ . '/../assets/images/' . $photo;
                if (file_exists($oldPath)) @unlink($oldPath);
            }
            $photo = 'uploads/' . $filename;
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Échec du transfert du fichier vers le serveur.']);
            exit;
        }
    }

    if (!$photo) $photo = 'property-1.jpg';

    try {
        if ($id > 0) {
            $stmt = db()->prepare(
                'UPDATE `local` SET ID_pro=?, title=?, Type=?, Prix=?, Description=?, address=?, Photo=?, beds=?, baths=?, sqft=?, badge=?
                 WHERE ID_Local = ?'
            );
            $stmt->execute([$id_pro, $title, $type, $price, $desc, $address, $photo, $beds, $baths, $sqft, $badge, $id]);
            echo json_encode(['success' => true, 'id' => $id, 'photo' => $photo, 'action' => 'update']);
        } else {
            $stmt = db()->prepare(
                'INSERT INTO `local` (ID_pro, title, Type, Prix, Description, address, Photo, beds, baths, sqft, badge)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?)'
            );
            $stmt->execute([$id_pro, $title, $type, $price, $desc, $address, $photo, $beds, $baths, $sqft, $badge]);
            echo json_encode(['success' => true, 'id' => db()->lastInsertId(), 'photo' => $photo, 'action' => 'insert']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ---- DELETE: حذف عقار (للمسؤول فقط) ----
if ($method === 'DELETE') {
    require_admin();
    $id = (int)($_GET['id'] ?? 0);
    if (!$id) { http_response_code(400); echo json_encode(['success'=>false,'error'=>'Missing id.']); exit; }
    try {
        $row = db()->prepare('SELECT Photo FROM `local` WHERE ID_Local = ?');
        $row->execute([$id]);
        $r = $row->fetch();
        if ($r && strpos($r['Photo'], 'uploads/') === 0) {
            $fp = __DIR__ . '/../assets/images/' . $r['Photo'];
            if (file_exists($fp)) unlink($fp);
        }
        db()->prepare('DELETE FROM `local` WHERE ID_Local = ?')->execute([$id]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ---- PATCH: تحديث حقول معينة (للمسؤول فقط) ----
if ($method === 'PATCH') {
    require_admin();
    $id = (int)($_GET['id'] ?? 0);
    if (!$id) { http_response_code(400); echo json_encode(['success'=>false,'error'=>'Missing id.']); exit; }
    
    $input = json_decode(file_get_contents('php://input'), true); // قراءة البيانات المُرسلة
    if (!$input) { http_response_code(400); echo json_encode(['success'=>false,'error'=>'Invalid JSON input.']); exit; }

    if (isset($input['status'])) {
        try {
            $stmt = db()->prepare('UPDATE `local` SET status = ? WHERE ID_Local = ?');
            $stmt->execute([$input['status'], $id]);
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }
}

http_response_code(405);
echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
