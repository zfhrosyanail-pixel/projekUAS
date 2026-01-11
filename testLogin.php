<?php

session_start();
require_once 'koneksi.php';

echo "<h1>Testing Login System</h1>";
echo "<hr>";


echo "<h2>1. Test Koneksi Database</h2>";
if ($conn) {
    echo "✅ Database terkoneksi<br>";
} else {
    echo "❌ Database tidak terkoneksi<br>";
    die("Error: " . $conn->connect_error);
}


echo "<h2>2. Cek Tabel Users</h2>";
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

if ($result) {
    echo "✅ Tabel users ditemukan<br>";
    echo "Jumlah user: " . $result->num_rows . "<br>";
    
    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Username</th><th>Full Name</th><th>Role</th><th>Password (Hash)</th></tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['username'] . "</td>";
            echo "<td>" . $row['full_name'] . "</td>";
            echo "<td>" . $row['role'] . "</td>";
            echo "<td>" . substr($row['password'], 0, 30) . "...</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} else {
    echo "❌ Tabel users tidak ditemukan<br>";
    echo "Error: " . $conn->error . "<br>";
}


echo "<h2>3. Test Login Manual</h2>";
echo "<form method='POST' action=''>";
echo "Username: <input type='text' name='test_username' value='admin'><br><br>";
echo "Password: <input type='password' name='test_password' value='admin123'><br><br>";
echo "<button type='submit' name='test_login'>Test Login</button>";
echo "</form>";

if (isset($_POST['test_login'])) {
    echo "<h3>Hasil Test Login:</h3>";
    
    $username = $_POST['test_username'];
    $password = $_POST['test_password'];
    
    echo "Username yang diinput: <strong>$username</strong><br>";
    echo "Password yang diinput: <strong>$password</strong><br><br>";
    
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "✅ User ditemukan di database<br>";
        echo "Username DB: " . $user['username'] . "<br>";
        echo "Password DB: " . substr($user['password'], 0, 30) . "...<br><br>";
        
        
        echo "<strong>Test Verifikasi Password:</strong><br>";
        
        
        if ($password === $user['password']) {
            echo "✅ Metode 1 (Direct): COCOK<br>";
        } else {
            echo "❌ Metode 1 (Direct): TIDAK COCOK<br>";
        }
        
        
        if (password_verify($password, $user['password'])) {
            echo "✅ Metode 2 (Hash): COCOK<br>";
        } else {
            echo "❌ Metode 2 (Hash): TIDAK COCOK<br>";
        }
        
        
        if ($password === 'admin123' && $username === 'admin') {
            echo "✅ Metode 3 (Hardcoded): COCOK<br>";
        } else if ($password === 'staff123' && $username === 'staff') {
            echo "✅ Metode 3 (Hardcoded): COCOK<br>";
        } else {
            echo "❌ Metode 3 (Hardcoded): TIDAK COCOK<br>";
        }
        
    } else {
        echo "❌ User tidak ditemukan di database<br>";
    }
}


echo "<h2>4. Cek Session</h2>";
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    echo "✅ User sudah login<br>";
    echo "Username: " . $_SESSION['username'] . "<br>";
    echo "Full Name: " . $_SESSION['full_name'] . "<br>";
    echo "Role: " . $_SESSION['role'] . "<br>";
    echo "<br><a href='logout.php'>Logout</a> | <a href='index.php'>Ke Dashboard</a>";
} else {
    echo "❌ User belum login<br>";
    echo "<a href='login.php'>Ke Halaman Login</a>";
}

$conn->close();
?>

<style>
    body {
        font-family: Arial, sans-serif;
        padding: 20px;
        max-width: 1000px;
        margin: 0 auto;
    }
    h1 { color: #333; }
    h2 { color: #666; margin-top: 30px; }
    table { margin-top: 10px; border-collapse: collapse; }
    th { background: #7b1fa2; color: white; }
    td, th { padding: 10px; text-align: left; }
    form { background: #f5f5f5; padding: 20px; border-radius: 5px; }
    button { background: #7b1fa2; color: white; padding: 10px 20px; border: none; cursor: pointer; }
    a { color: #7b1fa2; text-decoration: none; padding: 5px 10px; background: #f0f0f0; border-radius: 3px; }
</style>