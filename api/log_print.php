<?php
require_once 'config.php';

$data = json_decode(file_get_contents('php://input'), true);
$pin = $data['pin'] ?? '';

if (empty($pin)) {
    echo json_encode(['success' => false, 'message' => 'Authorization required']);
    exit;
}

try {
    // Start transaction
    $pdo->beginTransaction();

    // 1. Verify and lock the pin row
    $stmt = $pdo->prepare("SELECT id FROM auth_settings WHERE pin_code = ? FOR UPDATE");
    $stmt->execute([$pin]);
    $user = $stmt->fetch();

    if (!$user) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Unauthorized PIN']);
        exit;
    }

    // 2. Increment total print count
    $updateStmt = $pdo->prepare("UPDATE auth_settings SET print_count = print_count + 1 WHERE id = ?");
    $updateStmt->execute([$user['id']]);

    // 3. Log the individual print
    $logStmt = $pdo->prepare("INSERT INTO print_logs (pin_id) VALUES (?)");
    $logStmt->execute([$user['id']]);

    $pdo->commit();
    echo json_encode(['success' => true]);

} catch (\PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'message' => 'Logging failed: ' . $e->getMessage()]);
}
?>
