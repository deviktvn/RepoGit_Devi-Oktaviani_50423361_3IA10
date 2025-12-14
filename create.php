<?php
header('Content-Type: application/json');
require_once 'config.php';

try {
    // Ambil data dari request
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Data tidak valid');
    }
    
    // Validasi required fields
    if (empty($input['title'])) {
        throw new Exception('Judul tugas wajib diisi');
    }
    
    // Sanitasi data
    $title = mysqli_real_escape_string($conn, trim($input['title']));
    $description = isset($input['description']) ? mysqli_real_escape_string($conn, trim($input['description'])) : '';
    $priority = in_array($input['priority'], ['low', 'medium', 'high']) ? $input['priority'] : 'low';
    $status = in_array($input['status'], ['not_started', 'in_progress', 'completed']) ? $input['status'] : 'not_started';
    $due_date = !empty($input['due_date']) ? $input['due_date'] : null;
    
    // Mulai transaksi
    mysqli_begin_transaction($conn);
    
    // Insert query
    $query = "INSERT INTO tasks (title, description, priority, status, due_date, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
    $stmt = mysqli_prepare($conn, $query);
    
    if (!$stmt) {
        throw new Exception('Error preparing statement: ' . mysqli_error($conn));
    }
    
    $due_date_param = $due_date ?: null;
    mysqli_stmt_bind_param($stmt, "sssss", $title, $description, $priority, $status, $due_date_param);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_commit($conn);
        echo json_encode([
            'success' => true,
            'message' => 'Tugas berhasil ditambahkan',
            'id' => mysqli_insert_id($conn)
        ]);
    } else {
        mysqli_rollback($conn);
        throw new Exception('Gagal menambahkan tugas: ' . mysqli_error($conn));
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