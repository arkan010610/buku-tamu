<?php
session_start();

// Hanya operator yang boleh membuka halaman ini
if (($_SESSION['user_role'] ?? '') !== 'operator') {
    header("Location: index.php");
    exit;
}

require_once('function.php');
include_once('koneksi.php');
include_once('templates/header.php');

// 1. Mengambil data tamu terakhir berdasarkan urutan id_tamu
$query = mysqli_query($koneksi, "SELECT id_tamu FROM bukutamu ORDER BY id_tamu DESC LIMIT 1");
$data = mysqli_fetch_array($query);

if ($data) {
    $kodeTerbesar = $data['id_tamu'];
    // Ambil angka dari kode terbesar (misal: TM003 atau zt004 -> ambil angka 3 atau 4)
    $urutan = (int) preg_replace('/[^0-9]/', '', $kodeTerbesar);
    $urutan++;
} else {
    $urutan = 1;
}

// 2. Membuat kode tamu baru dengan awalan 'TM' secara konsisten
$huruf = "TM";
$kodeTamu = $huruf . sprintf("%03s", $urutan);
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Buku Tamu</h1>

    <?php
    // Menampilkan Notifikasi Simpan Data
    if (isset($_POST['simpan'])) {
        if (tambah_tamu($_POST) > 0) {
            echo '<div class="alert alert-success" role="alert">Data berhasil disimpan!</div>';
            // Redirect/refresh otomatis agar form tidak terkirim ulang saat dipicu reload
            echo '<script>window.location.href="buku-tamu.php";</script>';
        } else {
            echo '<div class="alert alert-danger" role="alert">Data gagal disimpan!</div>';
        }
    }
    ?>

    <!-- DataTables Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <button type="button" class="btn btn-primary btn-icon-split" data-toggle="modal" data-target="#tambahModal">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Data Tamu</span>
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Tamu</th>
                            <th>Alamat</th>
                            <th>No. Telp/HP</th>
                            <th>Bertemu Dengan</th>
                            <th>Kepentingan</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $buku_tamu = query("SELECT * FROM bukutamu");
                        foreach ($buku_tamu as $tamu) :
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $tamu['tanggal']; ?></td>
                            <td><?= $tamu['nama_tamu']; ?></td>
                            <td><?= $tamu['alamat']; ?></td>
                            <td><?= $tamu['no_hp']; ?></td>
                            <td><?= $tamu['bertemu']; ?></td>
                            <td><?= $tamu['kepentingan']; ?></td>
                            <td class="text-center">
                                <img src="assets/upload_gambar/<?= !empty($tamu['gambar']) ? $tamu['gambar'] : 'default.png'; ?>" width="60">
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center">
                                    <a class="btn btn-success btn-sm mr-1" href="edit-tamu.php?id=<?= $tamu['id_tamu']; ?>">Ubah</a>
                                    <a onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')" class="btn btn-danger btn-sm" href="hapus-tamu.php?id=<?= $tamu['id_tamu']; ?>">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<!-- Modal Tambah Data -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahModalLabel">Tambah Data Tamu</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form method="post" action="" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="id_tamu" id="id_tamu" value="<?= $kodeTamu; ?>">

                    <div class="form-group row">
                        <label for="nama_tamu" class="col-sm-4 col-form-label">Nama Tamu</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nama_tamu" name="nama_tamu" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="alamat" class="col-sm-4 col-form-label">Alamat</label>
                        <div class="col-sm-8">
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="no_hp" class="col-sm-4 col-form-label">No. Telepon</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="no_hp" name="no_hp" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="bertemu" class="col-sm-4 col-form-label">Bertemu dg.</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="bertemu" name="bertemu" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="kepentingan" class="col-sm-4 col-form-label">Kepentingan</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="kepentingan" name="kepentingan" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="gambar" class="col-sm-4 col-form-label">Unggah Foto</label>
                        <div class="custom-file col-sm-8">
                            <input type="file" class="custom-file-input" id="gambar" name="gambar">
                            <label class="custom-file-label" for="gambar">Choose file</label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include_once('templates/footer.php');
?>