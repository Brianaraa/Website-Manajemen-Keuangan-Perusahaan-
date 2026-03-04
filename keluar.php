<?php
session_start();
include 'koneksi.php';

 if (!isset($_SESSION['username'])) {
    header("Location: muka.php");
    exit();
}


if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM pemasukan WHERE id_pemasukan = $id";

    if ($konek->query($sql)) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='../pemasukan.php';</script>";
    } else {
        echo "Error: " . $konek->error;
    }
}
?>
