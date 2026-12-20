<?php
session_start();

// Hanya operator yang boleh membuka halaman ini
if (($_SESSION['user_role'] ?? '') !== 'operator') {
    header("Location: index.php");
    exit;
}

require_once('function.php');

// jika tidak ada id di URL, kembali ke daftar tamu
if (!isset($_GET['id'])) {
    header("Location: buku-tamu.php");
    exit;
}

$id_tamu = htmlspecialchars($_GET['id']);

// proses simpan dulu, sebelum data diambil
$status = null;
if (isset($_POST['simpan'])) {
    $status = ubah_tamu($_POST) > 0;
}

// ambil data tamu SESUDAH update, supaya form menampilkan data terbaru
$data = query("SELECT * FROM bukutamu WHERE id_tamu = '$id_tamu'")[0];

include_once('templates/header.php');
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Ubah Data Tamu</h1>

    <?php if ($status === true) : ?>
        <div class="alert alert-success" role="alert">
            Data berhasil diubah!
        </div>
    <?php elseif ($status === false) : ?>
        <div class="alert alert-danger" role="alert">
            Data gagal diubah!
        </div>
    <?php endif; ?>

    <!-- Konten Edit Data Tamu -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6>Data Tamu</h6>
        </div>
        <div class="card-body">
            <!-- enctype wajib ada agar file bisa terkirim -->
            <form method="post" action="" enctype="multipart/form-data">
                <input type="hidden" name="id_tamu" id="id_tamu" value="<?= $id_tamu ?>">
                <!-- menyimpan nama gambar lama -->
                <input type="hidden" name="gambarLama" value="<?= htmlspecialchars($data['gambar'] ?? '') ?>">

                <div class="form-group row">
                    <label for="nama_tamu" class="col-sm-3 col-form-label">Nama Tamu</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="nama_tamu" name="nama_tamu" value="<?= htmlspecialchars($data['nama_tamu']) ?>">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="alamat" class="col-sm-3 col-form-label">Alamat</label>
                    <div class="col-sm-8">
                        <textarea class="form-control" id="alamat" name="alamat"><?= htmlspecialchars($data['alamat']) ?></textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="no_hp" class="col-sm-3 col-form-label">No. Telepon</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= htmlspecialchars($data['no_hp']) ?>">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="bertemu" class="col-sm-3 col-form-label">Bertemu dg.</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="bertemu" name="bertemu" value="<?= htmlspecialchars($data['bertemu']) ?>">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="kepentingan" class="col-sm-3 col-form-label">Kepentingan</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="kepentingan" name="kepentingan" value="<?= htmlspecialchars($data['kepentingan']) ?>">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="gambar" class="col-sm-3 col-form-label">Unggah Foto</label>
                    <div class="col-sm-8">
                        <?php if (!empty($data['gambar'])) : ?>
                            <img src="assets/upload_gambar/<?= htmlspecialchars($data['gambar']) ?>" width="100" class="mb-2 d-block">
                        <?php endif; ?>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="gambar" name="gambar">
                            <label class="custom-file-label" for="gambar">Choose file</label>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="" class="col-sm-3 col-form-label"></label>
                    <div class="col-sm-8 d-flex justify-content-end">
                        <a type="button" class="btn btn-danger btn-icon-split" href="buku-tamu.php">
                            <span class="icon text-white-50">
                                <i class="fas fa-chevron-left"></i>
                            </span>
                            <span class="text">Kembali</span>
                        </a>
                        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<?php
include_once('templates/footer.php');
?>