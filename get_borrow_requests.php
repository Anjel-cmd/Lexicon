<?php
require_once 'db-connect.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT * FROM borrow_requests");
    $borrowRequests = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($borrowRequests)) {
        echo json_encode(['message' => 'No borrow requests found']);
    } else {
        echo json_encode($borrowRequests);
    }
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    echo json_encode(['error' => 'An error occurred while fetching borrow requests. Please try again later.']);
}
?>