const API_BASE = './';

// Fungsi untuk menampilkan pesan notifikasi
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
        ${message}
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}

// Tambahkan CSS untuk notification di script
const style = document.createElement('style');
style.textContent = `
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 16px 24px;
        border-radius: 10px;
        color: white;
        font-weight: 600;
        z-index: 10000;
        transform: translateX(400px);
        opacity: 0;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        display: flex;
        align-items: center;
        gap: 12px;
        font-family: 'Poppins', sans-serif;
    }
    .notification.show { transform: translateX(0); opacity: 1; }
    .notification-success { background: linear-gradient(135deg, #17c964, #10b759); }
    .notification-error { background: linear-gradient(135deg, #f31260, #ef4444); }
    .notification-warning { background: linear-gradient(135deg, #f5a524, #f59e0b); }
`;
document.head.appendChild(style);

// Load tasks saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    loadTasks();
    
    // Event listeners
    document.getElementById('taskForm').addEventListener('submit', handleCreate);
    document.getElementById('resetBtn').addEventListener('click', resetForm);
    document.getElementById('editTaskForm').addEventListener('submit', handleUpdate);
    document.getElementById('filterStatus').addEventListener('change', applyFilters);
    document.getElementById('filterPriority').addEventListener('change', applyFilters);
    
    // Modal events
    document.querySelectorAll('.close-modal').forEach(btn => {
        btn.addEventListener('click', closeEditModal);
    });
    
    document.getElementById('cancelDelete').addEventListener('click', closeDeleteModal);
    document.getElementById('confirmDelete').addEventListener('click', handleDelete);
    
    // Close modal on outside click
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) closeEditModal();
    });
    
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });
});

// Load tasks dari server
async function loadTasks() {
    try {
        const response = await fetch(API_BASE + 'read.php');
        const result = await response.json();
        
        if (result.success) {
            displayTasks(result.data);
            updateStats(result.data);
            document.body.dataset.tasks = JSON.stringify(result.data);
        } else {
            console.error('Error loading tasks:', result.error);
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Gagal memuat tugas', 'error');
    }
}

// Tampilkan tasks di UI
function displayTasks(tasks) {
    const container = document.querySelector('.tasks-container');
    let html = '<h2><i class="fas fa-list-check"></i>Daftar Tugas</h2>';
    
    if (tasks.length === 0) {
        html += '<p style="text-align: center; color: #64748b; font-style: italic;">Belum ada tugas. Tambahkan tugas pertama Anda!</p>';
    } else {
        tasks.forEach(task => {
            html += createTaskHTML(task);
        });
    }
    
    container.innerHTML = html;
    
    // Attach event listeners ke tombol edit/delete yang baru dibuat
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', () => openEditModal(btn.dataset.id));
    });
    
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', () => openDeleteModal(btn.dataset.id, btn.dataset.title));
    });
}

// Buat HTML untuk satu task
function createTaskHTML(task) {
    const statusClass = `status-${task.status}`;
    const priorityClass = `priority-${task.priority}`;
    const dueDate = task.due_date ? new Date(task.due_date).toLocaleDateString('id-ID') : '';
    
    return `
        <div class="task-item" data-id="${task.id}">
            <div class="task-info">
                <div class="task-title">
                    <i class="fas fa-${task.status === 'completed' ? 'check-circle' : 'circle'}"></i>
                    ${escapeHtml(task.title)}
                </div>
                ${task.description ? `<p class="task-description">${escapeHtml(task.description)}</p>` : ''}
                <div class="task-meta">
                    <span class="badge ${statusClass}">
                        <i class="fas fa-${task.status === 'not_started' ? 'pause-circle' : task.status === 'in_progress' ? 'play-circle' : 'check-circle'}"></i>
                        ${getStatusText(task.status)}
                    </span>
                    <span class="badge ${priorityClass}">
                        <i class="fas fa-${task.priority === 'low' ? 'arrow-down' : task.priority === 'medium' ? 'minus' : 'exclamation-triangle'}"></i>
                        ${getPriorityText(task.priority)}
                    </span>
                    ${dueDate ? `<span class="date-badge"><i class="fas fa-calendar-alt"></i>${dueDate}</span>` : ''}
                </div>
            </div>
            <div class="task-actions">
                <button class="edit-btn" data-id="${task.id}" title="Edit">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="delete-btn" data-id="${task.id}" data-title="${escapeHtml(task.title)}" title="Hapus">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
}

// Handler untuk create task
async function handleCreate(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    
    try {
        const response = await fetch(API_BASE + 'create.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Tugas berhasil ditambahkan!');
            e.target.reset();
            document.getElementById('priority').value = 'low';
            document.getElementById('status').value = 'not_started';
            loadTasks();
        } else {
            showNotification(result.error || 'Gagal menambahkan tugas', 'error');
        }
    } catch (error) {
        showNotification('Terjadi kesalahan', 'error');
        console.error('Error:', error);
    }
}

// Reset form
function resetForm() {
    document.getElementById('taskForm').reset();
    document.getElementById('priority').value = 'low';
    document.getElementById('status').value = 'not_started';
}

// Update task
async function handleUpdate(e) {
    e.preventDefault();
    
    // Ambil nilai dari form
    const taskId = document.getElementById('editTaskId').value;
    const title = document.getElementById('editTitle').value;
    const description = document.getElementById('editDescription').value;
    const status = document.getElementById('editStatus').value;
    const priority = document.getElementById('editPriority').value;
    const dueDate = document.getElementById('editDueDate').value;
    
    // Data yang akan dikirim
    const data = {
        id: taskId,
        title: title,
        description: description,
        status: status,
        priority: priority,
        due_date: dueDate || ''
    };
    
    try {
        const response = await fetch(API_BASE + 'update.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Tugas berhasil diperbarui!');
            closeEditModal();
            loadTasks();
        } else {
            showNotification(result.error || 'Gagal memperbarui tugas', 'error');
        }
    } catch (error) {
        showNotification('Terjadi kesalahan', 'error');
        console.error('Error:', error);
    }
}

// Helper function untuk validasi tanggal
function isValidDate(dateString) {
    const date = new Date(dateString + 'T00:00:00');
    return date instanceof Date && !isNaN(date);
}

// Delete task
async function handleDelete() {
    const taskId = document.getElementById('deleteTaskId').value;
    
    try {
        const response = await fetch(API_BASE + 'delete.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: taskId })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Tugas berhasil dihapus!');
            closeDeleteModal();
            loadTasks();
        } else {
            showNotification(result.error || 'Gagal menghapus tugas', 'error');
        }
    } catch (error) {
        showNotification('Terjadi kesalahan', 'error');
        console.error('Error:', error);
    }
}

// Buka modal edit
function openEditModal(taskId) {
    fetch(API_BASE + 'read.php?id=' + taskId)
        .then(response => response.json())
        .then(result => {
            if (result.success && result.data.length > 0) {
                const task = result.data[0];
                document.getElementById('editTaskId').value = task.id;
                document.getElementById('editTitle').value = task.title;
                document.getElementById('editDescription').value = task.description || '';
                document.getElementById('editStatus').value = task.status;
                document.getElementById('editPriority').value = task.priority;
                
                // Format tanggal untuk input type="date" (YYYY-MM-DD)
                if (task.due_date) {
                    const dueDate = new Date(task.due_date);
                    // Konversi ke format YYYY-MM-DD
                    const formattedDate = dueDate.toISOString().split('T')[0];
                    document.getElementById('editDueDate').value = formattedDate;
                } else {
                    document.getElementById('editDueDate').value = '';
                }
                
                document.getElementById('editModal').classList.add('show');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Gagal memuat data tugas', 'error');
        });
}

// Tutup modal edit
function closeEditModal() {
    document.getElementById('editModal').classList.remove('show');
    document.getElementById('editTaskForm').reset();
}

// Buka modal delete
function openDeleteModal(taskId, taskTitle) {
    document.getElementById('deleteTaskId').value = taskId;
    document.getElementById('deleteTaskTitle').textContent = taskTitle;
    document.getElementById('deleteModal').classList.add('show');
}

// Tutup modal delete
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('show');
}

// Update statistik
function updateStats(tasks) {
    const stats = {
        total: tasks.length,
        notStarted: tasks.filter(t => t.status === 'not_started').length,
        inProgress: tasks.filter(t => t.status === 'in_progress').length,
        completed: tasks.filter(t => t.status === 'completed').length
    };
    
    document.getElementById('totalTasks').textContent = stats.total;
    document.getElementById('notStartedTasks').textContent = stats.notStarted;
    document.getElementById('inProgressTasks').textContent = stats.inProgress;
    document.getElementById('completedTasks').textContent = stats.completed;
}

// Apply filters
function applyFilters() {
    const filterStatus = document.getElementById('filterStatus').value;
    const filterPriority = document.getElementById('filterPriority').value;
    
    // Ambil tasks asli dari dataset
    const allTasks = JSON.parse(document.body.dataset.tasks || '[]');
    
    let filteredTasks = allTasks;
    
    if (filterStatus !== 'all') {
        filteredTasks = filteredTasks.filter(task => task.status === filterStatus);
    }
    
    if (filterPriority !== 'all') {
        filteredTasks = filteredTasks.filter(task => task.priority === filterPriority);
    }
    
    displayTasks(filteredTasks);
    updateStats(filteredTasks);
}

// Simpan tasks asli setelah load
document.addEventListener('DOMContentLoaded', function() {
    // Override loadTasks untuk menyimpan data asli
    const originalLoadTasks = loadTasks;
    loadTasks = async function() {
        await originalLoadTasks();
        const tasks = await (await fetch(API_BASE + 'read.php')).json();
        if (tasks.success) {
            document.body.dataset.tasks = JSON.stringify(tasks.data);
        }
    };
});

// Helper functions
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

function getStatusText(status) {
    const texts = {
        'not_started': 'Belum Dimulai',
        'in_progress': 'Sedang Dikerjakan',
        'completed': 'Selesai'
    };
    return texts[status] || status;
}

function getPriorityText(priority) {
    const texts = {
        'low': 'Rendah',
        'medium': 'Medium',
        'high': 'Tinggi'
    };
    return texts[priority] || priority;
}