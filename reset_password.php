<?php
include 'koneksi.php';

// 1. Pastikan dulu kolom password cukup panjang (min 60, aman set 255)
mysqli_query($conn, "ALTER TABLE users MODIFY COLUMN password VARCHAR(255) NOT NULL");

// 2. Generate Hash baru secara resmi dari PHP server kamu
$username = 'admin';
$password_plain = 'admin123'; // Password yang ingin kamu pakai
$hash_baru = password_hash($password_plain, PASSWORD_BCRYPT);

// 3. Update atau Insert ke Database
$check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
if (mysqli_num_rows($check) > 0) {
    $sql = "UPDATE users SET password = '$hash_baru' WHERE username = '$username'";
} else {
    $sql = "INSERT INTO users (name, username, password) VALUES ('Super Admin', '$username', '$hash_baru')";
}

if (mysqli_query($conn, $sql)) {
    echo "<h2 style='color:green;'>BERHASIL!</h2>";
    echo "Password untuk username <b>$username</b> berhasil di-reset menjadi <b>$password_plain</b>.<br>";
    echo "Hash di database: <code>$hash_baru</code><br><br>";
    echo "<a href='login.php'>Klik di sini untuk Login</a>";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>