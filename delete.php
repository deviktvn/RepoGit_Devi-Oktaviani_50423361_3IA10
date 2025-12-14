<?php
header('Content-Type: application/json');
require_once 'config.php';

try {
    // Ambil data dari request
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || empty($input['id']) || !is_numeric($input['id'])) {
        throw new Exception('ID tugas tidak valid');
    }
    
    $id = intval($input['id']);
    
    // Mulai transaksi
    mysqli_begin_transaction($conn);
    
    // Delete query
    $query = "DELETE FROM tasks WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    
    if (!$stmt) {
        throw new Exception('Error preparing statement: ' . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            mysqli_commit($conn);
            echo json_encode([
                'success' => true,
                'message' => 'Tugas berhasil dihapus'
            ]);
        } else {
            mysqli_rollback($conn);
            throw new Exception('Tugas tidak ditemukan');
        }
    } else {
        mysqli_rollback($conn);
        throw new Exception('Gagal menghapus tugas: ' . mysqli_error($conn));
    }
    
    mysqli_stmt_close($stmt);
    
} catch (Exception $e) {
    if (isset($conn)) {
        mysqli_rollback($conn);
    }
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>