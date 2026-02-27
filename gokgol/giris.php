<?php
session_start();
require 'db.php';

if ($_POST && isset($_SESSION['kullanici_id'])) {
    $yorum = $_POST['yorum'];
    $kullanici_id = $_SESSION['kullanici_id'];

    $stmt = $conn->prepare("INSERT INTO yorumlar (kullanici_id, yorum_metni) VALUES (?, ?)");
    $stmt->execute([$kullanici_id, $yorum]);

    header("Location: index.php");
}
?>
