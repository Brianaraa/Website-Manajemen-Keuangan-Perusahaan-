<?php
session_start();


if (!isset($_SESSION['username'])) {
    header("Location: muka.php");
    exit();
}
include 'koneksi.php';
// Mendapatkan data berdasarkan ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $konek->query("SELECT * FROM pemasukan WHERE id_pemasukan = $id");
    $data = $result->fetch_assoc();
}

// Mengambil daftar jenis untuk dropdown
$jenis_result = $konek->query("SELECT * FROM jenis");  
$jenis_options = "";
while ($jenis = $jenis_result->fetch_assoc()) {
    $jenis_options .= "<option value='" . $jenis['id_jenis'] . "'>" . $jenis['nama_jenis'] . "</option>";
}

// Menyimpan perubahan data
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $tanggal = $_POST['tanggal'];
    $jenis = $_POST['jenis'];
    $item = $_POST['item'];
    $catatan = $_POST['catatan'];
    $jumlah = $_POST['jumlah'];
    $jenis = $_POST['jenis'];  

    $sql = "UPDATE pemasukan 
            SET tanggal_pemasukan='$tanggal', jenis_pemasukan='$jenis', item_pemasukan='$item', catatan_pemasukan='$catatan', jumlah_pemasukan='$jumlah' 
            WHERE id_pemasukan='$id'";

    if ($konek->query($sql)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='../pemasukan.php';</script>";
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
    <title>Edit pemasukan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body>
<div class="container mt-5">
    <h2>Edit Data pemasukan</h2>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?= $data['id_pemasukan'] ?>">
        
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= $data['tanggal_pemasukan'] ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="jenis" class="form-label">Jenis</label>
            <select class="form-control" id="jenis" name="jenis" required>
            <option value="semua jenis" <?= $data['jenis_pemasukan'] == 'semua jenis' ? 'selected' : '' ?>>Semua jenis</option>
            <option value="kegiatan" <?= $data['jenis_pemasukan'] == 'kegiatan' ? 'selected' : '' ?>>Kegiatan</option>
                <option value="operasional" <?= $data['jenis_pemasukan'] == 'operasional' ? 'selected' : '' ?>>Operasional</option>
                <option value="pengadaan" <?= $data['jenis_pemasukan'] == 'pengadaan' ? 'selected' : '' ?>>Pengadaan</option>
                </select>
        </div>
        
        <div class="mb-3">
            <label for="item" class="form-label">Item</label>
            <input type="text" class="form-control" id="item" name="item" value="<?= $data['item_pemasukan'] ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="catatan" class="form-label">Catatan</label>
            <textarea class="form-control" id="catatan" name="catatan" rows="3"><?= $data['catatan_pemasukan'] ?></textarea>
        </div>
        
        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah</label>
            <input type="number" class="form-control" id="jumlah" name="jumlah" value="<?= $data['jumlah_pemasukan'] ?>" required>
        </div>
        
        

        <button type="submit" name="update" class="btn btn-primary">Simpan</button>
        <a href="../pemasukan.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
