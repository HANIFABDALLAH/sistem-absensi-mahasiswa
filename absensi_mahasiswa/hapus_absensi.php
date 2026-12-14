<?php
require_once('includes/auth.php');
require_once('confiq/database.php');
$id = $_GET['id'] ?? '';
if (!empty($id)) {
    $stmt = $pdo->prepare("DELETE FROM absensi WHERE id = ?");
    $stmt->execute([$id]);
}
header("Location: absensi.php");
exit();