<?php
require_once('../confiq/database.php');

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "INSERT INTO admin (username, password)
     VALUES (?, ?)"
);

try {
    $stmt->execute([$username, $password]);
    echo "Admin berhasil dibuat!";
} catch (PDOException $e) {
    echo "Admin mungkin sudah tersedia.";
}
?>