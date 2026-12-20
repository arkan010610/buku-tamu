<?php
require_once('function.php');
include_once('koneksi.php');
include_once('templates/header.php');

// Cek apakah ada id yang dikirim lewat URL
if (isset($_GET['id'])) {
    $id_user = mysqli_real_escape_string($koneksi, $_GET['id']);
    $result  = query("SELECT * FROM users WHERE id_user = '$id_user'");

    // Kalau id tidak ditemukan, kembali ke halaman user
    if (count($result) == 0) {
        echo '<script>window.location.href="users.php";</script>';
        exit;
    }
    $user = $result[0];
} else {
    echo '<script>window.location.href="users.php";</script>';
    exit;
}

// Cek apakah tombol simpan ditekan
if (isset($_POST['simpan'])) {
    if (ubah_user($_POST) > 0) {
        echo '<div class="alert alert-success" role="alert">Data berhasil diubah!</div>';
        echo '<script>setTimeout(function(){ window.location.href="users.php"; }, 1000);</script>';
    } else {
        echo '<div class="alert alert-danger" role="alert">Data gagal diubah!</div>';
    }
}
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Ubah Data User</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="post" action="">
                <input type="hidden" name="id_user" value="<?= $user['id_user']; ?>">

                <div class="form-group row">
                    <label for="username" class="col-sm-2 col-form-label">Username</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="username" name="username"
                               value="<?= $user['username']; ?>" required>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="user_role" class="col-sm-2 col-form-label">User Role</label>
                    <div class="col-sm-10">
                        <select class="form-control" id="user_role" name="user_role" required>
                            <option value="admin" <?= $user['user_role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                            <option value="operator" <?= $user['user_role'] == 'operator' ? 'selected' : ''; ?>>Operator</option>
                        </select>
                    </div>
                </div>

               <div class="form-group">
                    <label for="password">Password <small class="text-muted">(Kosongkan jika tidak ingin mengubah password)</small></label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>
                <a href="users.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<?php
include_once('templates/footer.php');
?>