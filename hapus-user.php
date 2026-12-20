<?php
require_once('function.php');
include_once('koneksi.php');

if (isset($_GET['id'])) {
    $id_user = $_GET['id'];

    if (hapus_user($id_user) > 0) {
        echo '<script>
                alert("Data user berhasil dihapus!");
                window.location.href = "users.php";
              </script>';
    } else {
        echo '<script>
                alert("Data user gagal dihapus!");
                window.location.href = "users.php";
              </script>';
    }
} else {
    echo '<script>window.location.href = "users.php";</script>';
}
?>