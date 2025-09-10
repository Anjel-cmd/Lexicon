<?php
require_once 'db-connect.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    try {
        $pdo->beginTransaction();

        // Update users (example)
        foreach ($data['users'] as $user) {
            if (isset($user['id'])) {
                $stmt = $pdo->prepare("UPDATE users SET username = ?, password = ?, phone = ?, role = ? WHERE id = ?");
                $stmt->execute([$user['username'], $user['password'], $user['phone'], $user['role'], $user['id']]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (username, password, phone, role) VALUES (?, ?, ?, ?)");
                $stmt->execute([$user['username'], $user['password'], $user['phone'], $user['role']]);
            }
        }

        // Update books (similar logic)
        // Update borrow_requests (similar logic)

        $pdo->commit();
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo json_encode(['error' => 'Update failed: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'No data provided']);
}
?>