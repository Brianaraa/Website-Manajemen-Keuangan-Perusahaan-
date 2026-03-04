<?php

session_start();

if (empty($_SESSION['username'])) {
    $_SESSION['pesan'] = "You must login to access the dashboard page";
    $_SESSION['pesan_tipe'] = "warning";
    header("Location: muka.php");
    exit();
}

include 'php/koneksi.php';

// Menghitung total pemasukan
$total_pemasukan = $konek->query("SELECT SUM(jumlah_pemasukan) AS total FROM pemasukan")->fetch_assoc()['total'] ?? 0;

// Menghitung total pengeluaran
$total_pengeluaran = $konek->query("SELECT SUM(jumlah_pengeluaran) AS total FROM pengeluaran")->fetch_assoc()['total'] ?? 0;

// Menghitung saldo saat ini
$sisa_saldo = $total_pemasukan - $total_pengeluaran;

// Mengambil data filter dari form pencarian
$periode = isset($_POST['periode']) ? $_POST['periode'] : '';
$tahun = isset($_POST['tahun']) ? $_POST['tahun'] : '';
$jenis = isset($_POST['jenis']) ? $_POST['jenis'] : '';
$item = isset($_POST['item']) ? $_POST['item'] : '';

// Menyusun query berdasarkan filter yang dipilih
$whereClauses = [];
if ($periode) {
    $whereClauses[] = "MONTH(tanggal_pengeluaran) = '$periode'";
}
if ($tahun) {
    $whereClauses[] = "YEAR(tanggal_pengeluaran) = '$tahun'";
}
if ($jenis && $jenis != '-- Semua Jenis --') {
    $whereClauses[] = "jenis_pengeluaran = '$jenis'";
}
if ($item && $item != '-- Semua Item --') {
    $whereClauses[] = "item_pengeluaran = '$item'";
}

// Menyusun query untuk pengeluaran
$whereSql = count($whereClauses) > 0 ? 'WHERE ' . implode(' AND ', $whereClauses) : '';
$sql_pengeluaran = "SELECT * FROM pengeluaran $whereSql";
$result_pengeluaran = $konek->query($sql_pengeluaran);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Company</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/lbulananstyle.css">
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
                <p class="mx-2"><i class="fas fa-calendar"></i> Laporan Bulanan</p>
            </div>
            <div class="header3 mx-2">
                <h2 class="my-1">DEPARTEMEN KEUANGAN</h2>
                <hr>
            </div>
            <div class="container-fluid mt-4">
                <div class="card mb-3">
                    <div class="row d-flex justify-content-between align-items-center mb-3">
                        <form class="d-flex align-items-center" method="POST" action="">
                            <div class="col">
                                <label class="form-label">Periode</label>
                                <select class="form-control" name="periode">
                                    <option>-- Pilih Bulan --</option>
                                    <option value="1" <?= $periode == '1' ? 'selected' : '' ?>>Januari</option>
                                    <option value="2" <?= $periode == '2' ? 'selected' : '' ?>>Februari</option>
                                    <option value="3" <?= $periode == '3' ? 'selected' : '' ?>>Maret</option>
                                    <option value="4" <?= $periode == '4' ? 'selected' : '' ?>>April</option>
                                    <option value="5" <?= $periode == '5' ? 'selected' : '' ?>>Mei</option>
                                    <option value="6" <?= $periode == '6' ? 'selected' : '' ?>>Juni</option>
                                    <option value="7" <?= $periode == '7' ? 'selected' : '' ?>>Juli</option>
                                    <option value="8" <?= $periode == '8' ? 'selected' : '' ?>>Agustus</option>
                                    <option value="9" <?= $periode == '9' ? 'selected' : '' ?>>September</option>
                                    <option value="10" <?= $periode == '10' ? 'selected' : '' ?>>Oktober</option>
                                    <option value="11" <?= $periode == '11' ? 'selected' : '' ?>>November</option>
                                    <option value="12" <?= $periode == '12' ? 'selected' : '' ?>>Desember</option>
                                </select>
                            </div>
                            <div class="col">
                                <label class="form-label" for="year">Tahun</label>
                                <input class="form-control" id="year" type="number" name="tahun" value="<?= $tahun ?>" />
                            </div>
                            <div class="col mt-4">
                                <button class="btn btn-success">Lihat</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table"></i> <b>Laporan Bulanan</b>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <td><b>Sisa Saldo Periode Sebelumnya</b></td>
                                    <td style="text-align: right;"></td>
                                </tr>
                                <tr>
                                    <td>Total Pemasukan</td>
                                    <td style="text-align: right;">Rp <?= number_format($total_pemasukan, 2, ',', '.') ?></td>
                                </tr>
                                <tr>
                                    <td>Total Pengeluaran</td>
                                    <td style="text-align: right;">Rp <?= number_format($total_pengeluaran, 2, ',', '.') ?></td>
                                </tr>
                                <tr>
                                    <td><b>Sisa Saldo</b></td>
                                    <td style="text-align: right;">Rp <?= number_format($sisa_saldo, 2, ',', '.') ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-table"></i> <b>Riwayat Transaksi Bulanan</b>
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
                                        <th><center>JUMLAH</center></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result_pengeluaran->num_rows > 0) {
                                        $no = 1;
                                        while ($row = $result_pengeluaran->fetch_assoc()) {
                                            echo "<tr>
                                                <td><center>$no</center></td>
                                                <td>" . $row['tanggal_pengeluaran'] . "</td>
                                                <td>" . $row['jenis_pengeluaran'] . "</td>
                                                <td>" . $row['item_pengeluaran'] . "</td>
                                                <td style='text-align: right;'>Rp " . number_format($row['jumlah_pengeluaran'], 2, ',', '.') . "</td>
                                            </tr>";
                                            $no++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='6'>Data tidak ditemukan</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
</body>

</html>