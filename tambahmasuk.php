<?php
session_start();

if (empty($_SESSION['username'])) {
    $_SESSION['pesan'] = "You must login to access the dashboard page";
    $_SESSION['pesan_tipe'] = "warning";
    header("Location: muka.php");
    exit();
}

include 'php/koneksi.php';


// Query untuk mendapatkan pemasukan keseluruhan
$keseluruhan_query = "SELECT SUM(jumlah_pemasukan) AS total_pemasukan FROM pemasukan";
$keseluruhan_result = $konek->query($keseluruhan_query);
$keseluruhan_row = $keseluruhan_result->fetch_assoc();
$keseluruhan = $keseluruhan_row['total_pemasukan'];

// Query untuk pemasukan bulan ini
$bulan_query = "SELECT SUM(jumlah_pemasukan) AS total_bulan FROM pemasukan WHERE MONTH(tanggal_pemasukan) = MONTH(CURRENT_DATE()) AND YEAR(tanggal_pemasukan) = YEAR(CURRENT_DATE())";
$bulan_result = $konek->query($bulan_query);
$bulan_row = $bulan_result->fetch_assoc();
$bulan = $bulan_row['total_bulan'];

// Query untuk pemasukan minggu ini
$minggu_query = "SELECT SUM(jumlah_pemasukan) AS total_minggu FROM pemasukan WHERE YEARWEEK(tanggal_pemasukan, 1) = YEARWEEK(CURRENT_DATE(), 1)";
$minggu_result = $konek->query($minggu_query);
$minggu_row = $minggu_result->fetch_assoc();
$minggu = $minggu_row['total_minggu'];

// Query untuk pemasukan hari ini
$hari_query = "SELECT SUM(jumlah_pemasukan) AS total_hari FROM pemasukan WHERE DATE(tanggal_pemasukan) = CURRENT_DATE()";
$hari_result = $konek->query($hari_query);
$hari_row = $hari_result->fetch_assoc();
$hari = $hari_row['total_hari'];

// Query untuk daftar pemasukan
$result = $konek->query("SELECT * FROM pemasukan ORDER BY tanggal_pemasukan DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemasukan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/pemasukanstyle.css">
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
                <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"> <i class="fas fa-folder-open"></i> Laporan</button>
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
                <p class="mx-2"><i class="fas fa-arrow-circle-down"></i> Pemasukan</p>
            </div>

            <div class="container-fluid mt-4">
                <div class="row">
                    <!-- Pemasukan Keseluruhan -->
                    <div class="col-md-3">
                        <div class="card tahun text-white mb-3">
                            <div class="card-body">
                                <h5 class="card-title">TAHUN INI</h5>
                                <hr>
                                <p class="card-text">Rp. <?= number_format($keseluruhan, 2, ',', '.') ?></p>
                                <p class="card-text"><?= date("Y") ?></p>
                            </div>
                        </div>
                    </div>
                    <!-- Pemasukan Bulan Ini -->
                    <div class="col-md-3">
                        <div class="card bulan text-white mb-3">
                            <div class="card-body">
                                <h5 class="card-title">BULAN INI</h5>
                                <hr>
                                <p class="card-text">Rp. <?= number_format($bulan, 2, ',', '.') ?></p>
                                <p class="card-text"><?= date("M") ?></p>
                            </div>
                        </div>
                    </div>
                    <!-- Pemasukan Minggu Ini -->
                    <div class="col-md-3">
                        <div class="card minggu text-white mb-3">
                            <div class="card-body">
                                <h5 class="card-title">MINGGU INI</h5>
                                <hr>
                                <p class="card-text">Rp. <?= number_format($minggu, 2, ',', '.') ?></p>
                                <p class="card-text">Total Mingguan</p>
                                <p class="card-text"><?= date("D, N, M, Y") ?></p>

                            </div>
                        </div>
                    </div>
                    <!-- Pemasukan Hari Ini -->
                    <div class="col-md-3">
                        <div class="card hari text-white mb-3">
                            <div class="card-body">
                                <h5 class="card-title">HARI INI</h5>
                                <hr>
                                <p class="card-text">Rp. <?= number_format($hari, 2, ',', '.') ?></p>
                                <p class="card-text"><?= date("d M Y") ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-table"></i> <b>List Data Pemasukan</b>
                        <button class="btn btn-info btn-sm float-end">
                            <a href="php/tambah.php" class="text-white"><i class="fas fa-plus"></i> Tambah</a>
                        </button>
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
                                        <th><center>AKSI</center></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($result->num_rows > 0): ?>
                                        <?php $no = 1; ?>
                                        <?php while ($row = $result->fetch_assoc()): ?>
                                            <tr>
                                                <td><center></center><?= $no++ ?></td>
                                                <td><?= date("d/m/Y", strtotime($row['tanggal_pemasukan'])) ?></td>
                                                <td><?= $row['jenis_pemasukan'] ?></td>
                                                <td><?= $row['item_pemasukan'] ?></td>
                                                <td><?= $row['catatan_pemasukan'] ?></td>
                                                <td style="text-align:right">Rp. <?= number_format($row['jumlah_pemasukan'], 2, ',', '.') ?></td>
                                                <td>
                                                    <a href="php/edit_pemasukan.php?id=<?= $row['id_pemasukan'] ?>" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a href="php/hapus_pemasukan.php?id=<?= $row['id_pemasukan'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Tidak ada data pemasukan</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer">
                <p>Copyright © 123230195 & 123230237</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
</body>

</html>