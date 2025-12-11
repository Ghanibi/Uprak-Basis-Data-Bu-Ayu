<?php
session_start();
include 'koneksi.php';

// Proteksi Role: Hanya Admin
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    die("Akses Ditolak! Hanya Administrator yang dapat menghapus data.");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $koneksi->prepare("DELETE FROM gadai WHERE id = ?");
    $stmt->bind_param("i", $id); 
    
    if ($stmt->execute()) {
        header("Location: index.php"); 
        exit;
    } else {
        echo "Error saat menghapus: " . $stmt->error;
    }
    $stmt->close();
    $koneksi->close();
} else {
    echo "ID tidak ditemukan.";
}
?>