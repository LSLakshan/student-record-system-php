<?php
// delete.php - Delete a student record (expects POST)
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    $_SESSION['error'] = 'Invalid student ID.';
    header('Location: index.php');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM students WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $_SESSION['success'] = 'Student deleted successfully.';
} catch (PDOException $e) {
    $_SESSION['error'] = 'Failed to delete student.';
}

header('Location: index.php');
exit;
