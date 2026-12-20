<?php
require_once('function.php');
include_once('koneksi.php');
include_once('templates/header.php');

// Ambil data laporan: kalau filter tanggal diisi, tampilkan sesuai rentang, kalau tidak tampilkan semua
if (isset($_GET['tgl_awal']) && isset($_GET['tgl_akhir']) && $_GET['tgl_awal'] != '' && $_GET['tgl_akhir'] != '') {
    $tgl_awal  = mysqli_real_escape_string($koneksi, $_GET['tgl_awal']);
    $tgl_akhir = mysqli_real_escape_string($koneksi, $_GET['tgl_akhir']);
    $laporan = query("SELECT * FROM bukutamu WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY tanggal ASC");
} else {
    $laporan = query("SELECT * FROM bukutamu ORDER BY tanggal ASC");
}
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Laporan Tamu</h1>

    <!-- Filter tanggal -->
    <form method="get" action="" class="form-inline justify-content-center mb-4">
        <label for="tgl_awal" class="mr-2">Dari</label>
        <input type="date" class="form-control mr-3" id="tgl_awal" name="tgl_awal"
               value="<?= $_GET['tgl_awal'] ?? ''; ?>">

        <label for="tgl_akhir" class="mr-2">Sampai</label>
        <input type="date" class="form-control mr-3" id="tgl_akhir" name="tgl_akhir"
               value="<?= $_GET['tgl_akhir'] ?? ''; ?>">

        <button type="submit" class="btn btn-primary mr-2">Tampilkan</button>
        <a href="laporan.php" class="btn btn-secondary">Reset</a>
    </form>

    <!-- Tabel laporan -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
    <a href="export-laporan.php?tgl_awal=<?= $_GET['tgl_awal'] ?? ''; ?>&tgl_akhir=<?= $_GET['tgl_akhir'] ?? ''; ?>"
       class="btn btn-success btn-icon-split">
        <span class="icon text-white-50">
            <i class="fas fa-file-excel"></i>
        </span>
        <span class="text">Export Excel</span>
    </a>
</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Tamu</th>
                            <th>Alamat</th>
                            <th>No. HP</th>
                            <th>Bertemu</th>
                            <th>Kepentingan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($laporan as $row) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['tanggal']; ?></td>
                                <td><?= $row['nama_tamu']; ?></td>
                                <td><?= $row['alamat']; ?></td>
                                <td><?= $row['no_hp']; ?></td>
                                <td><?= $row['bertemu']; ?></td>
                                <td><?= $row['kepentingan']; ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (count($laporan) == 0) : ?>
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<?php
include_once('templates/footer.php');
?>