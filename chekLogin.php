<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    
    $_SESSION['error_login'] = '⚠️ Silakan login terlebih dahulu untuk mengakses halaman ini!';
    header('Location: login.php');
    exit();
}


$timeout_duration = 1800; 

if (isset($_SESSION['last_activity'])) {
    $elapsed_time = time() - $_SESSION['last_activity'];
    
    if ($elapsed_time > $timeout_duration) {
        
        session_unset();
        session_destroy();
        session_start();
        $_SESSION['error_login'] = '⚠️ Session Anda telah berakhir. Silakan login kembali!';
        header('Location: login.php');
        exit();
    }
}


$_SESSION['last_activity'] = time();


if (!function_exists('check_role')) {
    function check_role($required_role) {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== $required_role) {
            $_SESSION['error'] = '❌ Anda tidak memiliki akses ke halaman ini!';
            header('Location: index.php');
            exit();
        }
    }
}

if (!function_exists('get_current_user')) {
    function get_current_user() {
        return [
            'id' => $_SESSION['user_id'] ?? null,
            'username' => $_SESSION['username'] ?? null,
            'full_name' => $_SESSION['full_name'] ?? null,
            'role' => $_SESSION['role'] ?? null,
            'login_time' => $_SESSION['login_time'] ?? null
        ];
    }
}
?>