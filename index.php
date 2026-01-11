<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


session_start();


if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    $_SESSION['error_login'] = '⚠️ Silakan login terlebih dahulu!';
    header('Location: login.php');
    exit();
}


require_once 'koneksi.php';
require_once 'fungsi.php';


$current_user = [
    'id' => $_SESSION['user_id'] ?? 0,
    'username' => $_SESSION['username'] ?? 'User',
    'full_name' => $_SESSION['full_name'] ?? 'User',
    'role' => $_SESSION['role'] ?? 'staff',
    'login_time' => $_SESSION['login_time'] ?? date('Y-m-d H:i:s')
];


$reservations = [];
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $reservations = search_reservations($_GET['search']);
} else {
    $reservations = get_all_reservations();
}


$stats = get_statistics();


$treatments = get_all_treatments();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Klinik Oceaa</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <div class="container">
       
        <div class="user-info-bar">
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($current_user['full_name'], 0, 1)); ?>
                </div>
                <div class="user-details">
                    <h3>
                        <?php echo htmlspecialchars($current_user['full_name']); ?>
                        <span class="user-role role-<?php echo $current_user['role']; ?>">
                            <?php echo strtoupper($current_user['role']); ?>
                        </span>
                    </h3>
                    <p>
                        <i class="fas fa-user"></i> @<?php echo htmlspecialchars($current_user['username']); ?> | 
                        <i class="fas fa-clock"></i> Login: <?php echo date('d/m/Y H:i', strtotime($current_user['login_time'])); ?>
                    </p>
                </div>
            </div>
            <button class="btn-logout" onclick="confirmLogout()">
                <i class="fas fa-sign-out-alt"></i>
                <span>LOGOUT</span>
            </button>
        </div>

        
        <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <span><?php echo $_SESSION['success']; ?></span>
            <span class="alert-close" onclick="this.parentElement.style.display='none'">&times;</span>
        </div>
        <?php unset($_SESSION['success']); endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <span><?php echo $_SESSION['error']; ?></span>
            <span class="alert-close" onclick="this.parentElement.style.display='none'">&times;</span>
        </div>
        <?php unset($_SESSION['error']); endif; ?>

        
        <div class="header">
            <h1><i class="fas fa-clinic-medical"></i> Reservasi Klinik Oceaa</h1>
            <p>Healty skin Heaalty life</p>
        </div>

        
        <div class="statistics">
            <div class="stat-card">
                <i class="fas fa-calendar-check"></i>
                <div>
                    <h3><?php echo $stats['total']; ?></h3>
                    <p>Total Reservasi</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-day"></i>
                <div>
                    <h3><?php echo $stats['today']; ?></h3>
                    <p>Hari Ini</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-alt"></i>
                <div>
                    <h3><?php echo $stats['this_month']; ?></h3>
                    <p>Bulan Ini</p>
                </div>
            </div>
        </div>

        
        <div class="crud-buttons">
            <h2>Operasi CRUD</h2>
            <div class="button-grid">
                <button class="btn btn-create" onclick="openModal('create')">
                    <i class="fas fa-plus"></i>
                    <div>
                        <strong>CREATE</strong>
                        <span>Tambah Data</span>
                    </div>
                </button>
                <button class="btn btn-read" onclick="location.href='index.php'">
                    <i class="fas fa-eye"></i>
                    <div>
                        <strong>READ</strong>
                        <span>Lihat Data</span>
                    </div>
                </button>
                <button class="btn btn-update" onclick="showUpdateList()">
                    <i class="fas fa-edit"></i>
                    <div>
                        <strong>UPDATE</strong>
                        <span>Edit Data</span>
                    </div>
                </button>
                <button class="btn btn-delete" onclick="showDeleteList()">
                    <i class="fas fa-trash"></i>
                    <div>
                        <strong>DELETE</strong>
                        <span>Hapus Data</span>
                    </div>
                </button>
            </div>
            <p class="info-text">
                💡 <strong>CREATE:</strong> Klik untuk menambah reservasi baru | 
                <strong>READ:</strong> Lihat daftar reservasi | 
                <strong>UPDATE:</strong> Pilih data untuk edit | 
                <strong>DELETE:</strong> Pilih data untuk hapus
            </p>
        </div>

        
        <div class="search-section">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="🔍 Cari berdasarkan nama, treatment, atau nomor telepon..." 
                       value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                       onkeyup="searchReservation()">
                <?php if (isset($_GET['search'])): ?>
                    <a href="index.php" class="clear-search"><i class="fas fa-times"></i></a>
                <?php endif; ?>
            </div>
        </div>

       
        <div class="reservations-section">
            <h2>📋 READ - Daftar Reservasi (<?php echo count($reservations); ?>)</h2>
            
            <?php if (empty($reservations)): ?>
                <div class="empty-state">
                    <i class="fas fa-calendar"></i>
                    <p>Belum ada reservasi</p>
                </div>
            <?php else: ?>
                <div class="cards-grid">
                    <?php foreach ($reservations as $reservation): ?>
                        <div class="reservation-card">
                            <div class="card-header">
                                <h3><?php echo htmlspecialchars($reservation['name']); ?></h3>
                            </div>
                            <div class="card-body">
                                <div class="info-item">
                                    <i class="fas fa-phone"></i>
                                    <span><?php echo htmlspecialchars($reservation['phone']); ?></span>
                                </div>
                                <?php if (!empty($reservation['email'])): ?>
                                <div class="info-item">
                                    <i class="fas fa-envelope"></i>
                                    <span><?php echo htmlspecialchars($reservation['email']); ?></span>
                                </div>
                                <?php endif; ?>
                                <div class="info-item">
                                    <i class="fas fa-user-md"></i>
                                    <span class="treatment"><?php echo htmlspecialchars($reservation['treatment']); ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-calendar"></i>
                                    <span><?php echo format_tanggal($reservation['date']); ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-clock"></i>
                                    <span><?php echo date('H:i', strtotime($reservation['time'])); ?></span>
                                </div>
                                <?php if (!empty($reservation['notes'])): ?>
                                <div class="notes">
                                    <small><em><?php echo htmlspecialchars($reservation['notes']); ?></em></small>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-actions">
                                <button class="btn-action btn-read-detail" onclick="viewDetail(<?php echo $reservation['id']; ?>)">
                                    <i class="fas fa-eye"></i> READ
                                </button>
                                <button class="btn-action btn-update" onclick="editReservation(<?php echo $reservation['id']; ?>)">
                                    <i class="fas fa-edit"></i> UPDATE
                                </button>
                                <button class="btn-action btn-delete" onclick="deleteReservation(<?php echo $reservation['id']; ?>)">
                                    <i class="fas fa-trash"></i> DELETE
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div id="modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">➕ CREATE - Tambah Reservasi Baru</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <div id="formContainer">
                <div style="padding: 25px;">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nama Lengkap *</label>
                            <input type="text" id="name" required placeholder="Masukkan nama lengkap">
                        </div>
                        <div class="form-group">
                            <label>Nomor Telepon *</label>
                            <input type="tel" id="phone" required placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" id="email" placeholder="email@example.com">
                        </div>
                        <div class="form-group">
                            <label>Treatment *</label>
                            <select id="treatment" required>
                                <option value="">Pilih Treatment</option>
                                <?php foreach ($treatments as $treatment): ?>
                                    <option value="<?php echo htmlspecialchars($treatment['treatment_name']); ?>">
                                        <?php echo htmlspecialchars($treatment['treatment_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal *</label>
                            <input type="date" id="date" required min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Waktu *</label>
                            <input type="time" id="time" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Catatan</label>
                        <textarea id="notes" rows="3" placeholder="Catatan khusus (opsional)"></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-save" onclick="saveReservation()">
                            <i class="fas fa-save"></i> CREATE - Simpan Reservasi
                        </button>
                        <button type="button" class="btn btn-cancel" onclick="closeModal()">
                            <i class="fas fa-times"></i> Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        function confirmLogout() {
            if (confirm('🚪 Apakah Anda yakin ingin logout?')) {
                window.location.href = 'logout.php';
            }
        }

        function saveReservation() {
            const name = document.getElementById('name').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const email = document.getElementById('email').value.trim();
            const treatment = document.getElementById('treatment').value;
            const date = document.getElementById('date').value;
            const time = document.getElementById('time').value;
            const notes = document.getElementById('notes').value.trim();
            
            if (!name || !phone || !treatment || !date || !time) {
                alert('❌ Mohon lengkapi semua field yang wajib diisi!');
                return;
            }
            
            if (!/^[0-9]{10,13}$/.test(phone)) {
                alert('❌ Nomor telepon harus berisi 10-13 digit angka!');
                return;
            }
            
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'simpan.php';
            
            const fields = {name, phone, email, treatment, date, time, notes};
            for (const [key, value] of Object.entries(fields)) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = value;
                form.appendChild(input);
            }
            
            document.body.appendChild(form);
            form.submit();
        }
        
        function searchReservation() {
            const keyword = document.getElementById('searchInput').value;
            if (keyword.length > 2) {
                window.location.href = 'index.php?search=' + encodeURIComponent(keyword);
            } else if (keyword.length === 0) {
                window.location.href = 'index.php';
            }
        }
        

        function showUpdateList() {
            const updateCards = document.querySelectorAll('.reservation-card');
            
            if (updateCards.length === 0) {
                alert('📋 Belum ada data reservasi untuk diupdate!');
                return;
            }
            
            
            document.querySelector('.reservations-section').scrollIntoView({ 
                behavior: 'smooth',
                block: 'start'
            });
            
            
            updateCards.forEach(card => {
                card.style.border = '3px solid #ff9800';
                card.style.boxShadow = '0 0 20px rgba(255, 152, 0, 0.5)';
                card.style.transition = 'all 0.3s';
                
                setTimeout(() => {
                    card.style.border = '2px solid #e0e0e0';
                    card.style.boxShadow = '';
                }, 2000);
            });
            
            
            const notification = document.createElement('div');
            notification.innerHTML = `
                <div style="position: fixed; top: 20px; right: 20px; background: #ff9800; color: white; padding: 20px 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.3); z-index: 9999; animation: slideIn 0.3s;">
                    <strong>📝 UPDATE MODE</strong><br>
                    <small>Klik tombol "UPDATE" pada card data yang ingin Anda edit!</small>
                </div>
            `;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
        
        
        function showDeleteList() {
            const deleteCards = document.querySelectorAll('.reservation-card');
            
            if (deleteCards.length === 0) {
                alert('📋 Belum ada data reservasi untuk dihapus!');
                return;
            }
            
            
            document.querySelector('.reservations-section').scrollIntoView({ 
                behavior: 'smooth',
                block: 'start'
            });
            
            
            deleteCards.forEach(card => {
                card.style.border = '3px solid #f44336';
                card.style.boxShadow = '0 0 20px rgba(244, 67, 54, 0.5)';
                card.style.transition = 'all 0.3s';
                
                setTimeout(() => {
                    card.style.border = '2px solid #e0e0e0';
                    card.style.boxShadow = '';
                }, 2000);
            });
            
            
            const notification = document.createElement('div');
            notification.innerHTML = `
                <div style="position: fixed; top: 20px; right: 20px; background: #f44336; color: white; padding: 20px 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.3); z-index: 9999; animation: slideIn 0.3s;">
                    <strong>🗑️ DELETE MODE</strong><br>
                    <small>Klik tombol "DELETE" pada card data yang ingin Anda hapus!</small>
                </div>
            `;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
        
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.display = 'none';
            });
        }, 5000);
    </script>
</body>
</html>