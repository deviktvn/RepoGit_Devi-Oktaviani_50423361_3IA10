<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'todolist';

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
  http_response_code(500);
  echo json_encode(['success' => false, 'error' => 'Koneksi database gagal: ' . mysqli_connect_error()]);
  exit;
}

// Set charset
mysqli_set_charset($conn, 'utf8mb4');
?>