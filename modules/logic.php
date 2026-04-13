<?php
// logic.php - Menangani semua proses data (CRUD & Auth)

$msg = "";

// --- AUTHENTICATION ---

// Proses Register Siswa
if(isset($_POST['register'])){
    $nis = mysqli_real_escape_string($conn, $_POST['nis']); 
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);

    $c = q("SELECT * FROM siswa WHERE nis='$nis'");
    if(mysqli_num_rows($c) > 0) {
        $_SESSION['msg'] = "NIS sudah terdaftar!";
    } else {
        $insert = q("INSERT INTO siswa (nis, kelas) VALUES ('$nis', '$kelas')");
        if($insert) {
            $_SESSION['msg'] = "Data siswa berhasil ditambahkan.";
            if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
                header("Location: index.php?page=login"); 
                exit; 
            }
        } else {
            $_SESSION['msg'] = "Gagal menambah data: " . mysqli_error($conn);
        }
    }
}

// Proses Login
if(isset($_POST['login'])){
    $u = mysqli_real_escape_string($conn, $_POST['username']); 
    $p = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Cek Admin
    $a = q("SELECT * FROM admin WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($a) > 0){
        $_SESSION['role'] = "admin"; 
        $_SESSION['user'] = $u;
        header("Location: index.php?page=aspirasi"); 
        exit;
    }
    
    // Cek Siswa
    $s = q("SELECT * FROM siswa WHERE nis='$u' AND kelas='$p'");
    if(mysqli_num_rows($s) > 0){
        $_SESSION['role'] = "siswa"; 
        $_SESSION['user'] = $u;
        header("Location: index.php?page=form"); 
        exit;
    }
    $_SESSION['msg'] = "Login gagal! Periksa username/password.";
}

// --- ADMIN MODULES ---

// Tambah Admin
if(isset($_POST['add_admin'])){
    $u = $_POST['username']; $p = $_POST['password'];
    $cek = q("SELECT * FROM admin WHERE username='$u'");
    if(mysqli_num_rows($cek) > 0){
        $_SESSION['msg'] = "Username Admin sudah digunakan!";
    } else {
        q("INSERT INTO admin (username, password) VALUES ('$u', '$p')");
        $_SESSION['msg'] = "Admin baru berhasil ditambahkan!";
    }
    header("Location: index.php?page=user_admin"); exit;
}

// Edit Admin
if(isset($_POST['edit_admin'])) {
    q("UPDATE admin SET password='$_POST[password]' WHERE id_admin='$_POST[id_admin]'");
    $_SESSION['msg'] = "Password admin diperbarui!";
    header("Location: index.php?page=user_admin"); exit;
}

// Hapus Admin
if(isset($_GET['del_admin'])) {
    q("DELETE FROM admin WHERE id_admin='$_GET[del_admin]'");
    $_SESSION['msg'] = "Admin berhasil dihapus!";
    header("Location: index.php?page=user_admin"); exit;
}

// Kategori (Tambah & Hapus)
if(isset($_POST['add_kat'])) {
    q("INSERT INTO kategori VALUES(NULL,'$_POST[nama]')");
    $_SESSION['msg'] = "Kategori ditambahkan!";
    header("Location: index.php?page=kategori"); exit;
}
if(isset($_GET['del_kat'])) {
    $id_kat = mysqli_real_escape_string($conn, $_GET['del_kat']);

    // 1. Cek apakah kategori ini masih memiliki aspirasi yang BELUM 'Selesai'
    $cek_status = q("SELECT ia.id_pelaporan, ap.status 
                     FROM input_aspirasi ia 
                     LEFT JOIN aspirasi ap ON ia.id_pelaporan = ap.id_pelaporan 
                     WHERE ia.id_kategori = '$id_kat' 
                     AND (ap.status IS NULL OR ap.status != 'Selesai')");

    if(mysqli_num_rows($cek_status) > 0) {
        // Jika ada laporan di kategori ini yang statusnya masih Menunggu atau Proses
        $_SESSION['msg'] = "Gagal! Kategori ini masih memiliki laporan aktif yang belum terselesaikan.";
    } else {
        // 2. Jika semua laporan di kategori ini sudah 'Selesai', 
        // kita bersihkan dulu datanya agar tidak error Foreign Key
        q("DELETE FROM aspirasi WHERE id_kategori = '$id_kat'");
        q("DELETE FROM input_aspirasi WHERE id_kategori = '$id_kat'");

        // 3. Baru hapus kategorinya
        $hapus = q("DELETE FROM kategori WHERE id_kategori = '$id_kat'");
        
        if($hapus) {
            $_SESSION['msg'] = "Kategori berhasil dihapus beserta seluruh riwayatnya.";
        } else {
            $_SESSION['msg'] = "Terjadi kesalahan sistem saat menghapus kategori.";
        }
    }

    header("Location: index.php?page=kategori"); 
    exit;
}

// Siswa (Edit & Hapus)
if(isset($_POST['edit_siswa'])) {
    q("UPDATE siswa SET kelas='$_POST[kelas]' WHERE nis='$_POST[nis]'");
    $_SESSION['msg'] = "Data siswa diupdate!";
    header("Location: index.php?page=siswa"); exit;
}
if(isset($_GET['del_siswa'])) {
    $nis = mysqli_real_escape_string($conn, $_GET['del_siswa']);

    // 1. Cek apakah siswa ini punya aspirasi yang BELUM 'Selesai'
    // Kita LEFT JOIN dengan tabel aspirasi untuk melihat statusnya
    $cek_aspirasi = q("SELECT ia.id_pelaporan, ap.status 
                       FROM input_aspirasi ia 
                       LEFT JOIN aspirasi ap ON ia.id_pelaporan = ap.id_pelaporan 
                       WHERE ia.nis = '$nis' 
                       AND (ap.status IS NULL OR ap.status != 'Selesai')");

    if(mysqli_num_rows($cek_aspirasi) > 0) {
        // Jika ada aspirasi yang masih 'Menunggu' atau 'Proses'
        $_SESSION['msg'] = "Gagal! Siswa ini masih memiliki aspirasi yang belum terselesaikan.";
    } else {
        // 2. Jika tidak ada aspirasi aktif, cek apakah ada aspirasi yang sudah 'Selesai'
        // Jika ada yang sudah selesai, kita hapus dulu histori aspirasinya agar tidak error Foreign Key
        q("DELETE FROM aspirasi WHERE id_pelaporan IN (SELECT id_pelaporan FROM input_aspirasi WHERE nis='$nis')");
        q("DELETE FROM input_aspirasi WHERE nis='$nis'");

        // 3. Baru hapus data siswanya
        $hapus = q("DELETE FROM siswa WHERE nis='$nis'");
        
        if($hapus) {
            $_SESSION['msg'] = "Data siswa berhasil dihapus.";
        } else {
            $_SESSION['msg'] = "Terjadi kesalahan saat menghapus data.";
        }
    }

    header("Location: index.php?page=siswa"); 
    exit;
}

// --- PENGADUAN / ASPIRASI ---

// Kirim Aspirasi (Siswa)
if(isset($_POST['kirim'])){
    $tgl_skrg = date("Y-m-d H:i:s");
    q("INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket, waktu) VALUES ('$_SESSION[user]', '$_POST[id_kategori]', '$_POST[lokasi]', '$_POST[ket]', '$tgl_skrg')");
    $_SESSION['msg'] = "Aspirasi berhasil dikirim!";
    header("Location: index.php?page=histori"); exit;
}

// Tanggapi Aspirasi (Admin)
if(isset($_POST['proses'])){
    $id = $_POST['id_pelaporan']; 
    $st = $_POST['status']; 
    $fb = $_POST['feedback'];
    
    // TAMBAHAN BARU: Tangkap waktu saat tombol ditekan
    $tgl_update = date("Y-m-d H:i:s"); 
    
    $c = q("SELECT * FROM aspirasi WHERE id_pelaporan='$id'");
    if(mysqli_num_rows($c) > 0) {
        // PERUBAHAN: Tambahkan waktu_update='$tgl_update'
        q("UPDATE aspirasi SET status='$st', feedback='$fb', waktu_update='$tgl_update' WHERE id_pelaporan='$id'");
    } else {
        $res_ia = q("SELECT id_kategori FROM input_aspirasi WHERE id_pelaporan='$id'");
        $data_ia = mysqli_fetch_assoc($res_ia);
        $kat = $data_ia['id_kategori'];
        // PERUBAHAN: Masukkan juga kolom waktu_update
        q("INSERT INTO aspirasi (id_pelaporan, id_kategori, status, feedback, waktu_update) VALUES ('$id', '$kat', '$st', '$fb', '$tgl_update')");
    }
    $_SESSION['msg'] = "Tanggapan diperbarui!";
    header("Location: index.php?page=aspirasi"); exit;
}

if(isset($_GET['del_aspirasi'])) {
    $id = mysqli_real_escape_string($conn, $_GET['del_aspirasi']);

    // Cek apakah status sudah Selesai
    $cek = q("SELECT status FROM aspirasi WHERE id_pelaporan = '$id'");
    $d = mysqli_fetch_assoc($cek);

    if($d['status'] == 'Selesai') {
        // JANGAN DIHAPUS, tapi tandai saja (soft delete untuk admin)
        q("UPDATE input_aspirasi SET hapus_admin = 1 WHERE id_pelaporan = '$id'");
        $_SESSION['msg'] = "Laporan dipindahkan ke arsip (dihapus dari daftar admin).";
    } else {
        $_SESSION['msg'] = "Hanya laporan 'Selesai' yang bisa diarsipkan!";
    }
    header("Location: index.php?page=aspirasi");
    exit;
}