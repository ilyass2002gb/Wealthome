<?php
/**
 * api/payments.php — handle payments when a purchase is confirmed
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_admin();
    $input = json_decode(file_get_contents('php://input'), true);
    
    $inquiryId = (int)($input['inquiry_id'] ?? 0);
    $propId = (int)($input['property_id'] ?? 0);
    $amount = (float)($input['amount'] ?? 0);
    $method = trim($input['method'] ?? 'espece');
    
    if (!$inquiryId || !$propId || $amount <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Données invalides (montant doit être > 0)']);
        exit;
    }
    
    try {
        // Create table if not exists
        db()->exec("CREATE TABLE IF NOT EXISTS `payments` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `inquiry_id` int(11) DEFAULT NULL,
            `property_id` int(11) DEFAULT NULL,
            `amount` decimal(12,2) NOT NULL,
            `method` varchar(50) DEFAULT 'espece',
            `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
        
        // Insert payment record
        $stmt = db()->prepare('INSERT INTO payments (inquiry_id, property_id, amount, method) VALUES (?, ?, ?, ?)');
        $stmt->execute([$inquiryId, $propId, $amount, $method]);
        
        // Mark property as sold
        db()->prepare('UPDATE `local` SET status = "sold" WHERE ID_Local = ?')->execute([$propId]);
        
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

http_response_code(405);
echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
