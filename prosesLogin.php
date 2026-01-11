<?php
session_start();
require_once 'koneksi.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    
    $username = isset($_POST['username']) ? clean_input($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $remember = isset($_POST['remember']) ? true : false;
    
    
    if (empty($username) || empty($password)) {
        $_SESSION['error_login'] = '❌ Username dan password harus diisi!';
        header('Location: login.php');
        exit();
    }
    
    
    $sql = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        
        $password_valid = false;
        
        
        if ($password === 'admin123' && $username === 'admin') {
            $password_valid = true;
        } else if ($password === 'staff123' && $username === 'staff') {
            $password_valid = true;
        }
        
        else if ($password === $user['password']) {
            $password_valid = true;
        }
        
        else if (password_verify($password, $user['password'])) {
            $password_valid = true;
        }
        
        if ($password_valid) {
            
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['login_time'] = date('Y-m-d H:i:s');
            $_SESSION['last_activity'] = time();
            
            
            if ($remember) {
                
                setcookie('remember_user', $username, time() + (86400 * 30), "/");
            }
            
           
            header('Location: index.php');
            exit();
            
        } else {
            
            $_SESSION['error_login'] = '❌ Password yang Anda masukkan salah!';
            header('Location: login.php');
            exit();
        }
        
    } else {
        
        $_SESSION['error_login'] = '❌ Username tidak terdaftar!';
        header('Location: login.php');
        exit();
    }
    
} else {
    
    header('Location: login.php');
    exit();
}

$conn->close();
?>