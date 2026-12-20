<?php
require_once('koneksi.php');

function query($query) {
    global $koneksi;
    $result = mysqli_query($koneksi, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function tambah_tamu($data) {
    global $koneksi;

    $id_tamu     = mysqli_real_escape_string($koneksi, $data['id_tamu']);
    $tanggal     = date('Y-m-d');
    $nama_tamu   = mysqli_real_escape_string($koneksi, $data['nama_tamu']);
    $alamat      = mysqli_real_escape_string($koneksi, $data['alamat']);
    $no_hp       = mysqli_real_escape_string($koneksi, $data['no_hp']);
    $bertemu     = mysqli_real_escape_string($koneksi, $data['bertemu']);
    $kepentingan = mysqli_real_escape_string($koneksi, $data['kepentingan']);

    // Upload gambar, kalau gagal batalkan penyimpanan
    $gambar = uploadGambar();
    if (!$gambar) {
        return false;
    }

    $sql = "INSERT INTO bukutamu (id_tamu, tanggal, nama_tamu, alamat, no_hp, bertemu, kepentingan, gambar)
            VALUES ('$id_tamu', '$tanggal', '$nama_tamu', '$alamat', '$no_hp', '$bertemu', '$kepentingan', '$gambar')";

    mysqli_query($koneksi, $sql);
    return mysqli_affected_rows($koneksi);
}

function ubah_tamu($data)
{
    global $koneksi;

    $id          = mysqli_real_escape_string($koneksi, $data["id_tamu"]);
    $nama_tamu   = mysqli_real_escape_string($koneksi, $data["nama_tamu"]);
    $alamat      = mysqli_real_escape_string($koneksi, $data["alamat"]);
    $no_hp       = mysqli_real_escape_string($koneksi, $data["no_hp"]);
    $bertemu     = mysqli_real_escape_string($koneksi, $data["bertemu"]);
    $kepentingan = mysqli_real_escape_string($koneksi, $data["kepentingan"]);
    $gambarLama  = mysqli_real_escape_string($koneksi, $data["gambarLama"]);

    // error 4 = user tidak memilih file baru, pakai gambar lama
    // (cek di sini karena uploadGambar() akan mengembalikan default.png kalau kosong)
    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = uploadGambar();
        if (!$gambar) {
            return false; // upload gagal, batalkan perubahan
        }

        // hapus gambar lama dari folder, kecuali gambar default
        if ($gambarLama != '' && $gambarLama != 'default.png'
            && file_exists('assets/upload_gambar/' . $gambarLama)) {
            unlink('assets/upload_gambar/' . $gambarLama);
        }
    }

    $query = "UPDATE bukutamu SET
                nama_tamu    = '$nama_tamu',
                alamat       = '$alamat',
                no_hp        = '$no_hp',
                bertemu      = '$bertemu',
                kepentingan  = '$kepentingan',
                gambar       = '$gambar'
              WHERE id_tamu = '$id'";

    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}

function hapus_tamu($id)
{
    global $koneksi;

    $query = "DELETE FROM bukutamu WHERE id_tamu = '$id'";

    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}

function tambah_user($data) {
    global $koneksi;

    $id_user   = mysqli_real_escape_string($koneksi, $data['id_user']);
    $username  = mysqli_real_escape_string($koneksi, $data['username']);
    $password  = password_hash($data['password'], PASSWORD_DEFAULT);
    $user_role = mysqli_real_escape_string($koneksi, $data['user_role']);

    $sql = "INSERT INTO users (id_user, username, password, user_role)
            VALUES ('$id_user', '$username', '$password', '$user_role')";

    mysqli_query($koneksi, $sql);
    return mysqli_affected_rows($koneksi);
}

function ubah_user($data) {
    global $koneksi;

    $id_user   = mysqli_real_escape_string($koneksi, $data['id_user']);
    $username  = mysqli_real_escape_string($koneksi, $data['username']);
    $user_role = mysqli_real_escape_string($koneksi, $data['user_role']);

    if (!empty($data['password'])) {
        // Cek panjang password minimal 6 karakter
        if (strlen($data['password']) < 6) {
            echo "<script>
                    alert('Password minimal harus 6 karakter!');
                  </script>";
            return false;
        }

        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $query = "UPDATE users SET
                    username = '$username',
                    password = '$password',
                    user_role = '$user_role'
                  WHERE id_user = '$id_user'";
    } else {
        $query = "UPDATE users SET
                    username = '$username',
                    user_role = '$user_role'
                  WHERE id_user = '$id_user'";
    }

    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}




function hapus_user($id_user) {
    global $koneksi;

    $id_user = mysqli_real_escape_string($koneksi, $id_user);
    mysqli_query($koneksi, "DELETE FROM users WHERE id_user = '$id_user'");
    return mysqli_affected_rows($koneksi);
}

function ubah_password($data) {
    global $koneksi;

    $id_user      = mysqli_real_escape_string($koneksi, $data['id_user']);
    $passwordBaru = password_hash($data['password'], PASSWORD_DEFAULT);

    $sql = "UPDATE users SET
                password = '$passwordBaru'
            WHERE id_user = '$id_user'";

    mysqli_query($koneksi, $sql);
    return mysqli_affected_rows($koneksi);
}

function uploadGambar() {
    $namaFile   = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error      = $_FILES['gambar']['error'];
    $tmpName    = $_FILES['gambar']['tmp_name'];

    // Tidak ada gambar yang diupload, pakai gambar default
    if ($error === 4) {
        return 'default.png';
    }

    // Cek ekstensi
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($ekstensi, $ekstensiValid)) {
        echo "<script>alert('Yang anda upload bukan gambar!');</script>";
        return false;
    }

    // Cek ukuran (maksimal 2 MB)
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar terlalu besar!');</script>";
        return false;
    }

    // Nama baru supaya tidak bentrok dengan file lain
    $namaBaru = uniqid() . '.' . $ekstensi;
    move_uploaded_file($tmpName, 'assets/upload_gambar/' . $namaBaru);

    return $namaBaru;
}