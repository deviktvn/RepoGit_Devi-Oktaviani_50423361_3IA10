<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My To-Do List</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1><i class="fas fa-tasks"></i>My To-Do List</h1>
            <p class="subtitle">Kelola tugas harianmu dengan mudah</p>
        </header>

        <!-- Form Tambah Tugas -->
        <div class="add-task-form">
            <h1><i class="fas fa-plus-circle"></i>Tambah Tugas Baru</h1>
            <form id="taskForm">
                <div class="form-group">
                    <label for="title">Judul Tugas</label>
                    <input type="text" id="title" name="title" required maxlength="255" placeholder="Masukkan judul tugas">
                </div>
                <div class="form-group">
                    <label for="description">Deskripsi (Opsional)</label>
                    <textarea name="description" id="description" rows="3" placeholder="Masukkan deskripsi tugas"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="priority">Prioritas</label>
                        <select name="priority" id="priority">
                            <option value="low">Rendah</option>
                            <option value="medium">Medium</option>
                            <option value="high">Tinggi</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status">
                            <option value="not_started">Belum Dimulai</option>
                            <option value="in_progress">Sedang Dikerjakan</option>
                            <option value="completed">Selesai</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="due_date">Tanggal Jatuh Tempo</label>
                        <input type="date" id="due_date" name="due_date">
                        <small class="form-text">Opsional</small>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus"></i>Tambah Tugas
                    </button>
                    <button type="button" id="resetBtn" class="btn btn-secondary">
                        <i class="fas fa-redo"></i>Reset
                    </button>
                </div>
            </form>
        </div>

        <!-- Filter dan Statistik -->
        <div class="task-controls">
            <div class="stats">
                <div class="stat-card total">
                    <h3>Total</h3>
                    <p id="totalTasks">0</p>
                </div>
                <div class="stat-card not-started">
                    <h3>Belum Dimulai</h3>
                    <p id="notStartedTasks">0</p>
                </div>
                <div class="stat-card in-progress">
                    <h3>Sedang Dikerjakan</h3>
                    <p id="inProgressTasks">0</p>
                </div>
                <div class="stat-card completed">
                    <h3>Selesai</h3>
                    <p id="completedTasks">0</p>
                </div>
            </div>

            <div class="filters">
                <!-- Filter Berdasarkan Status -->
                <label for="filterStatus">Filter Berdasarkan Status:</label>
                <select id="filterStatus">
                    <option value="all">Semua</option>
                    <option value="not_started">Belum Selesai</option>
                    <option value="in_progress">Sedang Dikerjakan</option>
                    <option value="completed">Selesai</option>
                </select>

                <!-- Filter Berdasarkan Prioritas -->
                <label for="filterPriority">Filter Berdasarkan Prioritas:</label>
                <select id="filterPriority">
                    <option value="all">Semua</option>
                    <option value="low">Rendah</option>
                    <option value="medium">Medium</option>
                    <option value="high">Tinggi</option>
                </select>
            </div>
        </div>

        <!-- Daftar Tugas -->
        <div class="tasks-container">
            <h2><i class="fas fa-list-check"></i>Daftar Tugas</h2>
        </div>

        <!-- Modal Edit Tugas -->
        <div class="modal" id="editModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2><i class="fas fa-edit"></i>Edit Tugas</h2>
                    <span class="close-modal">&times;</span>
                </div>
                <form id="editTaskForm">
                    <input type="hidden" id="editTaskId" name="id">
                    <div class="form-group">
                        <label for="editTitle">Judul Tugas</label>
                        <input type="text" id="editTitle" name="title" required maxlength="255">
                    </div>
                    <div class="form-group">
                        <label for="editDescription">Deskripsi</label>
                        <textarea name="description" id="editDescription" rows="3"></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="editStatus">Status</label>
                            <select name="status" id="editStatus">
                                <option value="not_started">Belum Dimulai</option>
                                <option value="in_progress">Sedang Dikerjakan</option>
                                <option value="completed">Selesai</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="editPriority">Prioritas</label>
                            <select name="priority" id="editPriority">
                                <option value="low">Rendah</option>
                                <option value="medium">Medium</option>
                                <option value="high">Tinggi</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="editDueDate">Tanggal Jatuh Tempo</label>
                            <input type="date" id="editDueDate">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>Simpan Perubahan
                        </button>
                        <button type="button" class="btn btn-secondary close-modal">
                            <i class="fas fa-times"></i>Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Konfirmasi Hapus Tugas -->
        <div class="modal" id="deleteModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2><i class="fas fa-exclamation-triangle"></i>Konfirmasi Hapus</h2>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="deleteTaskId" value="">  <!-- ⭐ TAMBAHAN INI -->
                    <p>Apakah Anda yakin ingin menghapus tugas ini?</p>
                    <p id="deleteTaskTitle" class="task-title-to-delete"></p>
                </div>
                <div class="modal-footer">
                    <button id="confirmDelete" class="btn btn-danger">Hapus</button>
                    <button id="cancelDelete" class="btn btn-secondary">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>