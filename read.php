<?php
header('Content-Type: application/json');
require_once 'config.php';

try {
    $id = isset($_GET['id']) ? intval($_GET['id']) : null;
    
    if ($id) {
        // Read single task
        $query = "SELECT * FROM tasks WHERE id = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
    } else {
        // Read all tasks
        $query = "SELECT * FROM tasks ORDER BY created_at DESC";
        $stmt = mysqli_prepare($conn, $query);
    }
    
    if (!$stmt) {
        throw new Exception('Error preparing statement: ' . mysqli_error($conn));
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $tasks = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $tasks[] = $row;
    }
    
    mysqli_stmt_close($stmt);
    
    echo json_encode([
        'success' => true,
        'data' => $tasks
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>