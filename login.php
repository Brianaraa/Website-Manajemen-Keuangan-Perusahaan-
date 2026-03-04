<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: muka.php");
    exit();
}

if (isset($_POST['simpan'])) {
    $tanggal = $_POST['tanggal'];
    $jenis = $_POST['jenis'];   
    $item = $_POST['item'];
    $catatan = $_POST['catatan'];
    $jumlah = $_POST['jumlah'];

     $sql = "INSERT INTO pengeluaran (tanggal_pengeluaran, jenis_pengeluaran, item_pengeluaran, catatan_pengeluaran, jumlah_pengeluaran) 
            VALUES ('$tanggal', '$jenis', '$item', '$catatan', '$jumlah')";

     if ($konek->query($sql)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='../pengeluaran.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $konek->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah pengeluaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body>
<div class="container mt-5">
    <h2>Tambah Data pengeluaran</h2>
    <form method="POST" action="">
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" required>
        </div>
        <div class="mb-3">
            <label for="jenis" class="form-label">Jenis</label>
            <select class="form-control" id="jenis" name="jenis" required>
            <option value="semua akun">Semua Akun</option>
            <option value="kegiatan">Kegiatan</option>
                <option value="operasional">Operasional</option>
                <option value="pengadaan">Pengadaan</option>
                
            </select>
        </div>
        <div class="mb-3">
            <label for="item" class="form-label">Item</label>
            <input type="text" class="form-control" id="item" name="item" required>
        </div>
        <div class="mb-3">
            <label for="catatan" class="form-label">Catatan</label>
            <textarea class="form-control" id="catatan" name="catatan" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah</label>
            <input type="number" class="form-control" id="jumlah" name="jumlah" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        <a href="pengeluaran.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
