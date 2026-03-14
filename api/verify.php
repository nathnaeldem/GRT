<?php
require_once 'config.php';

$data = json_decode(file_get_contents('php://input'), true);
$pin = $data['pin'] ?? '';

if (empty($pin)) {
    echo json_encode(['success' => false, 'message' => 'PIN is required']);
    exit;
}

try {
    // 1. Ensure tables exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS auth_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        pin_code VARCHAR(10) NOT NULL,
        print_count INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS print_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        pin_id INT,
        timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (pin_id) REFERENCES auth_settings(id)
    )");

    // 2. Add default pin if empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM auth_settings");
    if ($stmt->fetchColumn() == 0) {
        $pdo->prepare("INSERT INTO auth_settings (pin_code) VALUES (?)")->execute(['1234']);
    }

    // 3. Verify PIN
    $stmt = $pdo->prepare("SELECT * FROM auth_settings WHERE pin_code = ? LIMIT 1");
    $stmt->execute([$pin]);
    $user = $stmt->fetch();

    if ($user) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid PIN']);
    }
} catch (\PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
