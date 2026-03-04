<?php
session_start();

if (empty($_SESSION['username'])) {
    $_SESSION['pesan'] = "You must login to access the dashboard page";
    $_SESSION['pesan_tipe'] = "warning";
    header("Location: muka.php");
    exit();
}

include 'php/koneksi.php';

// Variabel untuk filter
$startDate = $_GET['startDate'] ?? '';
$endDate = $_GET['endDate'] ?? '';
$JENIS = $_GET['JENIS'] ?? '';
$item = $_GET['item'] ?? '';

// Query dasar
$query = "SELECT * FROM pemasukan WHERE 1=1";

// Tambahkan filter tanggal
if (!empty($startDate)) {
    $query .= " AND tanggal_pemasukan >= '$startDate'";
}
if (!empty($endDate)) {
    $query .= " AND tanggal_pemasukan <= '$endDate'";
}

// Tambahkan filter JENIS
if (!empty($JENIS) && $JENIS !== '-- Semua JENIS --') {
    $query .= " AND jenis_pemasukan = '$JENIS'";
}

// Tambahkan filter item
if (!empty($item) && $item !== '-- Semua Item --') {
    $query .= " AND item_pemasukan = '$item'";
}

// Eksekusi query
$result = $konek->query($query);
$totalPemasukan = 0;
$data = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
        $totalPemasukan += $row['jumlah_pemasukan'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pemasukan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/lpemasukanstyle.css">
</head>

<body>
    <div class="d-flex">
        <div class="sidebar col-md-2">
            <div class="header mb-3">
                <p>RIVERA</p>
            </div>
            <div class="text-center mb-3">
                <img alt="User profile picture" class="rounded-circle" height="100" src="https://storage.googleapis.com/a1aa/image/EnDnnAaMinpkA5swjsAvTQ2tUFjVheVGHd9UhnkfmzmYAStTA.jpg" width="100" />
                <h4 class="mt-1">Hay, <?php echo $_SESSION['username']; ?> !</h4>
                <p class="text-success">Online</p>
            </div>
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="pemasukan.php"><i class="fas fa-arrow-circle-down"></i> Pemasukan</a>
            <a href="pengeluaran.php"><i class="fas fa-arrow-circle-up"></i> Pengeluaran</a>
            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-folder-open"></i> Laporan
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="lpemasukan.php"><i class="fas fa-arrow-circle-down"></i> Laporan Pemasukan</a></li>
                    <li><a class="dropdown-item" href="lpengeluaran.php"><i class="fas fa-arrow-circle-up"></i> Laporan Pengeluaran</a></li>
                    <li><a class="dropdown-item" href="lbulanan.php"><i class="fas fa-calendar"></i> Laporan Bulanan</a></li>
                </ul>
            </div>
        </div>

        <div class="content col-md-10">
            <nav class="navbar navbar-expand-lg navbar-dark mb-3">
                <div class="container-fluid">
                    <i class="far fa-list-alt"></i>
                    <div class="collapse navbar-collapse">
                        <ul class="navbar-nav ms-auto">
                            <li><a class="nav-link" href=""><i class="fas fa-calendar-alt"></i> <?= date("l, d/m/Y") ?></a></li>
                            <li><a class="nav-link" href="muka.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </nav>
            <div class="header2 mx-2 mb-3">
                <p class="mx-2"><i class="fas fa-arrow-circle-down"></i> Laporan Pemasukan Periode</p>
            </div>
            <div class="header3 mx-2">
                <h2 class="my-1">DEPARTEMEN KEUANGAN</h2>
                <hr>
            </div>
            <div class="container-fluid mt-4">
                <div class="card mb-3">
                    <form class="d-flex align-items-center" method="GET">
                        <div class="col mb-3">
                            <label class="form-label" for="startDate">Dari</label>
                            <input class="form-control" id="startDate" name="startDate" type="date" value="<?= $startDate ?>" />
                        </div>
                        <div class="col mb-3">
                            <label class="form-label" for="endDate">Sampai</label>
                            <input class="form-control" id="endDate" name="endDate" type="date" value="<?= $endDate ?>" />
                        </div>
                        <div class="col mb-3">
                            <label class="form-label">JENIS</label>
                            <select class="form-select" name="JENIS">
                                <option>-- Semua JENIS --</option>
                                <option <?= $JENIS === 'KEGIATAN' ? 'selected' : '' ?>>KEGIATAN</option>
                                <option <?= $JENIS === 'OPERASIONAL' ? 'selected' : '' ?>>OPERASIONAL</option>
                                <option <?= $JENIS === 'PENGADAAN' ? 'selected' : '' ?>>PENGADAAN</option>
                            </select>
                        </div>
                        <div class="col mb-3">
                            <label class="form-label">Item</label>
                            <select class="form-select" name="item">
                                <option>-- Semua Item --</option>
                                <?php
                                $items = $konek->query("SELECT DISTINCT item_pemasukan FROM pemasukan");
                                while ($row = $items->fetch_assoc()): ?>
                                    <option <?= $item === $row['item_pemasukan'] ? 'selected' : '' ?>>
                                        <?= $row['item_pemasukan'] ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col mt-3">
                            <button type="submit" class="btn btn-success">Lihat</button>
                        </div>
                    </form>
                </div>
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-table"></i> <b>Laporan Pemasukan</b>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th><center>NO</center></th>
                                        <th><center>TANGGAL</center></th>
                                        <th><center>JENIS</center></th>
                                        <th><center>ITEM</center></th>
                                        <th><center>CATATAN</center></th>
                                        <th><center>JUMLAH</center></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($data) > 0): ?>
                                        <?php $no = 1; ?>
                                        <?php foreach ($data as $row): ?>
                                            <tr>
                                                <td><center></center><?= $no++ ?></td>
                                                <td><?= date("d/m/Y", strtotime($row['tanggal_pemasukan'])) ?></td>
                                                <td><?= $row['jenis_pemasukan'] ?></td>
                                                <td><?= $row['item_pemasukan'] ?></td>
                                                <td><?= $row['catatan_pemasukan'] ?></td>
                                                <td style="text-align: right;">Rp. <?= number_format($row['jumlah_pemasukan'], 2, ',', '.') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <tr>
                                            <td colspan="5"><b>Total Pemasukan</b></td>
                                            <td style="text-align: right;">Rp. <?= number_format($totalPemasukan, 2, ',', '.') ?></td>
                                        </tr>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center">Tidak ada data pemasukan</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer">
            <p>Copyright © 123230195 & 123230237</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
</body>

</html>