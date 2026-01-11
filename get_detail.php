<?php
require_once 'koneksi.php';

// Set header untuk JSON response
header('Content-Type: application/json');

// Cek apakah ada parameter ID
if (isset($_GET['id'])) {
    $id = clean_input($_GET['id']);
    
    // Query untuk mengambil data reservasi
    $sql = "SELECT * FROM reservations WHERE id = '$id'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $reservation = $result->fetch_assoc();
        
        // Format tanggal dan waktu untuk tampilan
        $reservation['time'] = date('H:i', strtotime($reservation['time']));
        $reservation['created_at'] = date('d/m/Y H:i', strtotime($reservation['created_at']));
        
        // Return data dalam format JSON
        echo json_encode($reservation);
    } else {
        // Jika data tidak ditemukan
        echo json_encode(['error' => 'Reservasi tidak ditemukan']);
    }
} else {
    // Jika parameter ID tidak ada
    echo json_encode(['error' => 'ID tidak ditemukan']);
}

// Tutup koneksi
$conn->close();
?>