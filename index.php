<?php
// Memanggil koneksi database dan fungsi q()
require_once 'config/database.php';

// Memanggil logika proses (Insert, Update, Delete)
require_once 'modules/logic.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'login';

// 1. Panggil Header UI Modern yang sudah kita buat
include 'includes/header.php';
?>

<div class="container pb-5">
    <?php 
    // 2. Logika Routing Halaman
    if(!isset($_SESSION['role'])){
        // Jika Belum Login
        if($page == "register") {
            include 'views/register.php';
        } else {
            include 'views/login.php';
        }
    } else {
        // Jika Sudah Login
        if($_SESSION['role'] == "siswa") {
            // Halaman untuk Siswa
            switch($page) {
                case 'form':    include 'views/siswa_form.php'; break;
                case 'histori': include 'views/siswa_histori.php'; break;
                case 'logout':  session_destroy(); echo "<script>window.location='index.php';</script>"; break;
                default:        include 'views/siswa_form.php';
            }
        } else {
            // Halaman untuk Admin
            switch($page) {
                case 'aspirasi':   include 'views/admin_aspirasi.php'; break;
                case 'kategori':   include 'views/admin_kategori.php'; break;
                case 'siswa':      include 'views/admin_siswa.php'; break;
                case 'user_admin': include 'views/admin_user.php'; break;
                case 'logout':     session_destroy(); echo "<script>window.location='index.php';</script>"; break;
                default:           include 'views/admin_aspirasi.php';
            }
        }
    }
    ?>
</div>

<?php 
// 3. Panggil Footer
include 'includes/footer.php'; 
?>