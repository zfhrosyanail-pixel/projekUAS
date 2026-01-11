
function openModal(action) {
    const modal = document.getElementById('modal');
    modal.classList.add('show');
}

function closeModal() {
    const modal = document.getElementById('modal');
    modal.classList.remove('show');
    
    
    document.getElementById('name').value = '';
    document.getElementById('phone').value = '';
    document.getElementById('email').value = '';
    document.getElementById('treatment').value = '';
    document.getElementById('date').value = '';
    document.getElementById('time').value = '';
    document.getElementById('notes').value = '';
}


function viewDetail(id) {
    fetch(`get_detail.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data) {
                const months = [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];
                const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                
                const dateObj = new Date(data.date);
                const dayName = days[dateObj.getDay()];
                const day = dateObj.getDate();
                const month = months[dateObj.getMonth()];
                const year = dateObj.getFullYear();
                const formattedDate = `${dayName}, ${day} ${month} ${year}`;
                
                let detailHTML = `
                    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 700px; margin: 20px auto;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 20px; border-bottom: 2px solid #7b1fa2;">
                            <h2 style="color: #7b1fa2; margin: 0;">👁️ READ - Detail Reservasi</h2>
                            <button onclick="closeDetailModal()" style="background: none; border: none; font-size: 2rem; color: #999; cursor: pointer;">&times;</button>
                        </div>
                        <div style="background: #f3e5f5; border-radius: 8px; padding: 25px;">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                                <div>
                                    <label style="display: block; color: #666; margin-bottom: 5px; font-size: 0.9rem;">ID Reservasi</label>
                                    <p style="font-size: 1.2rem; font-weight: bold; color: #7b1fa2; margin: 0;">#${data.id}</p>
                                </div>
                                <div>
                                    <label style="display: block; color: #666; margin-bottom: 5px; font-size: 0.9rem;">Nama Lengkap</label>
                                    <p style="font-size: 1.2rem; font-weight: bold; color: #333; margin: 0;">${data.name}</p>
                                </div>
                                <div>
                                    <label style="display: block; color: #666; margin-bottom: 5px; font-size: 0.9rem;">Nomor Telepon</label>
                                    <p style="font-size: 1.2rem; font-weight: bold; color: #333; margin: 0;">${data.phone}</p>
                                </div>
                                <div>
                                    <label style="display: block; color: #666; margin-bottom: 5px; font-size: 0.9rem;">Email</label>
                                    <p style="font-size: 1.2rem; font-weight: bold; color: #333; margin: 0;">${data.email || '-'}</p>
                                </div>
                                <div>
                                    <label style="display: block; color: #666; margin-bottom: 5px; font-size: 0.9rem;">Treatment</label>
                                    <p style="font-size: 1.2rem; font-weight: bold; color: #7b1fa2; margin: 0;">${data.treatment}</p>
                                </div>
                                <div>
                                    <label style="display: block; color: #666; margin-bottom: 5px; font-size: 0.9rem;">Tanggal</label>
                                    <p style="font-size: 1.2rem; font-weight: bold; color: #333; margin: 0;">${formattedDate}</p>
                                </div>
                                <div>
                                    <label style="display: block; color: #666; margin-bottom: 5px; font-size: 0.9rem;">Waktu</label>
                                    <p style="font-size: 1.2rem; font-weight: bold; color: #333; margin: 0;">${data.time}</p>
                                </div>
                                <div>
                                    <label style="display: block; color: #666; margin-bottom: 5px; font-size: 0.9rem;">Dibuat</label>
                                    <p style="font-size: 1rem; color: #666; margin: 0;">${data.created_at}</p>
                                </div>
                                ${data.notes ? `
                                <div style="grid-column: 1 / -1;">
                                    <label style="display: block; color: #666; margin-bottom: 5px; font-size: 0.9rem;">Catatan</label>
                                    <p style="font-size: 1.1rem; color: #555; margin: 0; font-style: italic;">${data.notes}</p>
                                </div>
                                ` : ''}
                            </div>
                            <div style="display: flex; gap: 15px; margin-top: 25px; padding-top: 20px; border-top: 2px solid #e0e0e0;">
                                <button onclick="editReservation(${data.id}); closeDetailModal();" style="flex: 1; background: #ff9800; color: white; border: none; padding: 12px 20px; border-radius: 8px; cursor: pointer; font-size: 1rem; transition: background 0.3s;">
                                    <i class="fas fa-edit"></i> UPDATE - Edit Data
                                </button>
                                <button onclick="deleteReservation(${data.id});" style="flex: 1; background: #f44336; color: white; border: none; padding: 12px 20px; border-radius: 8px; cursor: pointer; font-size: 1rem; transition: background 0.3s;">
                                    <i class="fas fa-trash"></i> DELETE - Hapus Data
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                
                
                const detailModal = document.createElement('div');
                detailModal.id = 'detailModal';
                detailModal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; display: flex; align-items: center; justify-content: center; overflow-y: auto; padding: 20px;';
                detailModal.innerHTML = detailHTML;
                document.body.appendChild(detailModal);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('❌ Gagal mengambil data reservasi');
        });
}

function closeDetailModal() {
    const detailModal = document.getElementById('detailModal');
    if (detailModal) {
        detailModal.remove();
    }
}


function editReservation(id) {
    fetch(`get_detail.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data) {
                
                const modal = document.getElementById('modal');
                const modalTitle = document.getElementById('modalTitle');
                const formContainer = document.getElementById('formContainer');
                
                modalTitle.innerHTML = '🔄 UPDATE - Edit Reservasi';
                
                formContainer.innerHTML = `
                    <div style="padding: 25px;">
                        <input type="hidden" id="edit_id" value="${data.id}">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Nama Lengkap *</label>
                                <input type="text" id="edit_name" value="${data.name}" required>
                            </div>
                            <div class="form-group">
                                <label>Nomor Telepon *</label>
                                <input type="tel" id="edit_phone" value="${data.phone}" required>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" id="edit_email" value="${data.email || ''}">
                            </div>
                            <div class="form-group">
                                <label>Treatment *</label>
                                <select id="edit_treatment" required>
                                    <option value="">Pilih Treatment</option>
                                    <option value="Facial Treatment" ${data.treatment === 'Facial Treatment' ? 'selected' : ''}>Facial Treatment</option>
                                    <option value="Chemical Peeling" ${data.treatment === 'Chemical Peeling' ? 'selected' : ''}>Chemical Peeling</option>
                                    <option value="Laser Hair Removal" ${data.treatment === 'Laser Hair Removal' ? 'selected' : ''}>Laser Hair Removal</option>
                                    <option value="Botox Treatment" ${data.treatment === 'Botox Treatment' ? 'selected' : ''}>Botox Treatment</option>
                                    <option value="Filler Injection" ${data.treatment === 'Filler Injection' ? 'selected' : ''}>Filler Injection</option>
                                    <option value="Acne Treatment" ${data.treatment === 'Acne Treatment' ? 'selected' : ''}>Acne Treatment</option>
                                    <option value="Whitening Treatment" ${data.treatment === 'Whitening Treatment' ? 'selected' : ''}>Whitening Treatment</option>
                                    <option value="Hair Care Treatment" ${data.treatment === 'Hair Care Treatment' ? 'selected' : ''}>Hair Care Treatment</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Tanggal *</label>
                                <input type="date" id="edit_date" value="${data.date}" required>
                            </div>
                            <div class="form-group">
                                <label>Waktu *</label>
                                <input type="time" id="edit_time" value="${data.time}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Catatan</label>
                            <textarea id="edit_notes" rows="3">${data.notes || ''}</textarea>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn btn-save" style="background: #ff9800;" onclick="updateReservation()">
                                <i class="fas fa-save"></i> UPDATE - Simpan Perubahan
                            </button>
                            <button type="button" class="btn btn-cancel" onclick="closeModal(); location.reload();">
                                <i class="fas fa-times"></i> Batal
                            </button>
                        </div>
                    </div>
                `;
                
                modal.classList.add('show');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('❌ Gagal mengambil data reservasi');
        });
}


function updateReservation() {
    const id = document.getElementById('edit_id').value;
    const name = document.getElementById('edit_name').value.trim();
    const phone = document.getElementById('edit_phone').value.trim();
    const email = document.getElementById('edit_email').value.trim();
    const treatment = document.getElementById('edit_treatment').value;
    const date = document.getElementById('edit_date').value;
    const time = document.getElementById('edit_time').value;
    const notes = document.getElementById('edit_notes').value.trim();
    
    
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
    form.action = 'update.php';
    
    const fields = {id, name, phone, email, treatment, date, time, notes};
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
        
        setTimeout(() => {
            card.style.border = '2px solid #e0e0e0';
            card.style.boxShadow = '';
        }, 2000);
    });
    
   
    alert('📝 UPDATE: Klik tombol "UPDATE" pada card data yang ingin Anda edit!');
}

 dihapus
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
        
        setTimeout(() => {
            card.style.border = '2px solid #e0e0e0';
            card.style.boxShadow = '';
        }, 2000);
    });
    
    
    alert('🗑️ DELETE: Klik tombol "DELETE" pada card data yang ingin Anda hapus!');
}


function deleteReservation(id) {
    if (confirm('⚠️ Apakah Anda yakin ingin menghapus reservasi ini?\n\nData yang sudah dihapus tidak dapat dikembalikan!')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'hapus.php';
        
        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'id';
        idInput.value = id;
        
        form.appendChild(idInput);
        document.body.appendChild(form);
        form.submit();
    }
}


window.onclick = function(event) {
    const modal = document.getElementById('modal');
    if (event.target === modal) {
        closeModal();
        location.reload();
    }
    
    const detailModal = document.getElementById('detailModal');
    if (event.target === detailModal) {
        closeDetailModal();
    }
}


window.onload = function() {
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.opacity = '0';
            setTimeout(() => alert.style.display = 'none', 300);
        });
    }, 5000);
}