<?php

session_start();


require_once 'koneksi.php';
require_once 'fungsi.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    
    $name = isset($_POST['name']) ? clean_input($_POST['name']) : '';
    $phone = isset($_POST['phone']) ? clean_input($_POST['phone']) : '';
    $email = isset($_POST['email']) ? clean_input($_POST['email']) : '';
    $treatment = isset($_POST['treatment']) ? clean_input($_POST['treatment']) : '';
    $date = isset($_POST['date']) ? clean_input($_POST['date']) : '';
    $time = isset($_POST['time']) ? clean_input($_POST['time']) : '';
    $notes = isset($_POST['notes']) ? clean_input($_POST['notes']) : '';
    
    
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Nama lengkap harus diisi";
    }
    
    if (empty($phone)) {
        $errors[] = "Nomor telepon harus diisi";
    } elseif (!preg_match('/^[0-9]{10,13}$/', $phone)) {
        $errors[] = "Nomor telepon harus berisi 10-13 digit angka";
    }
    
    if (empty($treatment)) {
        $errors[] = "Treatment harus dipilih";
    }
    
    if (empty($date)) {
        $errors[] = "Tanggal reservasi harus diisi";
    } else {
        
        $today = date('Y-m-d');
        if ($date < $today) {
            $errors[] = "Tanggal reservasi tidak boleh kurang dari hari ini";
        }
    }
    
    if (empty($time)) {
        $errors[] = "Waktu reservasi harus diisi";
    }
    
    
    if (!empty($errors)) {
        $_SESSION['error'] = implode('<br>', $errors);
        header('Location: index.php');
        exit();
    }
    
    
    $check_sql = "SELECT id FROM reservations 
                  WHERE date = '$date' 
                  AND time = '$time' 
                  LIMIT 1";
    $check_result = $conn->query($check_sql);
    
    if ($check_result->num_rows > 0) {
        $_SESSION['error'] = "⚠️ Maaf, jadwal pada tanggal " . format_tanggal($date) . " pukul $time sudah terisi. Silakan pilih waktu lain.";
        header('Location: index.php');
        exit();
    }
    
    
    $sql = "INSERT INTO reservations (name, phone, email, treatment, date, time, notes, created_at) 
            VALUES ('$name', '$phone', '$email', '$treatment', '$date', '$time', '$notes', NOW())";
    
    if ($conn->query($sql) === TRUE) {
        
        $last_id = $conn->insert_id;
        $_SESSION['success'] = "✅ Reservasi berhasil ditambahkan! ID Reservasi: #$last_id";
        $_SESSION['last_reservation'] = [
            'id' => $last_id,
            'name' => $name,
            'treatment' => $treatment,
            'date' => $date,
            'time' => $time
        ];
    } else {
        
        $_SESSION['error'] = "❌ Gagal menyimpan reservasi: " . $conn->error;
    }
    
    
    header('Location: index.php');
    exit();
    
} else {
    
    header('Location: index.php');
    exit();
}


$conn->close();
?>