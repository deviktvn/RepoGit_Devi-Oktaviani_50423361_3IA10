<?php
header('Content-Type: application/json');
require_once 'config.php';

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || empty($input['id']) || !is_numeric($input['id'])) {
        throw new Exception('ID tugas tidak valid');
    }
    
    if (empty($input['title'])) {
        throw new Exception('Judul tugas wajib diisi');
    }
    
    $id = intval($input['id']);
    $title = mysqli_real_escape_string($conn, trim($input['title']));
    $description = isset($input['description']) ? mysqli_real_escape_string($conn, trim($input['description'])) : '';
    $priority = in_array($input['priority'], ['low', 'medium', 'high']) ? $input['priority'] : 'low';
    $status = in_array($input['status'], ['not_started', 'in_progress', 'completed']) ? $input['status'] : 'not_started';
    $due_date = !empty($input['due_date']) && $input['due_date'] !== '' ? $input['due_date'] : null;
    
    mysqli_begin_transaction($conn);
    
    // Dynamic query berdasarkan apakah ada due_date atau tidak
    if ($due_date) {
        $query = "UPDATE tasks SET title = ?, description = ?, priority = ?, status = ?, due_date = ?, updated_at = NOW() WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sssssi", $title, $description, $priority, $status, $due_date, $id);
    } else {
        $query = "UPDATE tasks SET title = ?, description = ?, priority = ?, status = ?, due_date = NULL, updated_at = NOW() WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssi", $title, $description, $priority, $status, $id);
    }
    
    if (!$stmt) {
        throw new Exception('Error preparing statement: ' . mysqli_error($conn));
    }
    
    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            mysqli_commit($conn);
            echo json_encode(['success' => true, 'message' => 'Tugas berhasil diperbarui']);
        } else {
            mysqli_rollback($conn);
            throw new Exception('Tugas tidak ditemukan');
        }
    } else {
        mysqli_rollback($conn);
        throw new Exception('Gagal update: ' . mysqli_stmt_error($stmt));
    }
    
    mysqli_stmt_close($stmt);
    
} catch (Exception $e) {
    if (isset($conn)) mysqli_rollback($conn);
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>