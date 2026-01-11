<?php

session_start();


require_once 'koneksi.php';


if (isset($_POST['id']) || isset($_GET['id'])) {
    
    
    $id = isset($_POST['id']) ? $_POST['id'] : $_GET['id'];
    $id = clean_input($id);
    
    if (empty($id)) {
        $_SESSION['error'] = "❌ ID reservasi tidak valid";
        header('Location: index.php');
        exit();
    }
    
    
    $check_sql = "SELECT id, name FROM reservations WHERE id = '$id'";
    $check_result = $conn->query($check_sql);
    
    if ($check_result->num_rows == 0) {
        $_SESSION['error'] = "❌ Reservasi tidak ditemukan";
        header('Location: index.php');
        exit();
    }
    
    
    $reservation = $check_result->fetch_assoc();
    $name = $reservation['name'];
    
    
    $sql = "DELETE FROM reservations WHERE id = '$id'";
    
    if ($conn->query($sql) === TRUE) {
        
        $_SESSION['success'] = "✅ Reservasi atas nama <strong>$name</strong> berhasil dihapus! ID: #$id";
    } else {
        
        $_SESSION['error'] = "❌ Gagal menghapus reservasi: " . $conn->error;
    }
    
} else {
    $_SESSION['error'] = "❌ ID reservasi tidak ditemukan";
}


header('Location: index.php');
exit();


$conn->close();
?>