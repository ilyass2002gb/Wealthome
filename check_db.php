<?php
require_once __DIR__ . '/config/db.php';
try {
    $db = db();
    $stmt = $db->query("SHOW TABLES LIKE 'client'");
    if ($stmt->fetch()) {
        echo "Table 'client' exists.\n";
        $columns = $db->query("DESCRIBE client")->fetchAll(PDO::FETCH_COLUMN);
        echo "Columns: " . implode(', ', $columns) . "\n";
    } else {
        echo "Table 'client' DOES NOT exist.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
