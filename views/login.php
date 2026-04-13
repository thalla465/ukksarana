<style>
    /* Tambahan CSS sedikit untuk memastikan card tampil maksimal */
    body {
        background-color: #f4f7f6; /* Warna background abu-abu terang */
    }
    .login-card {
        border-radius: 16px;
        overflow: hidden; /* Mencegah warna tumpah keluar dari lengkungan radius */
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: none;
        max-width: 850px; /* Lebar maksimal card diperbesar */
        width: 100%;
    }
</style>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    
    <div class="card login-card">
        <div class="row g-0"> <div class="col-md-5 d-none d-md-flex justify-content-center align-items-center" style="background-color: #ffffff; border-right: 1px solid #edf2f7;">
                <img src="assets/logo-sekolah.png" alt="Logo Sekolah" class="img-fluid p-4" style="max-width: 220px; transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
            </div>

            <div class="col-md-7">
                
                <div class="text-center py-4 px-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h3 class="fw-bold text-white mb-1" style="letter-spacing: 1px;">4SPIRASI OP4T</h3>
                    <p class="mb-0 text-white fw-bold mt-2" style="font-size: 0.95rem; opacity: 0.9; letter-spacing: 0.5px;">Sistem Informasi Pengaduan Sarana Sekolah</p>
                </div>
                
                <div class="card-body p-4 p-md-5 bg-white">
                    <h4 class="text-center fw-bold mb-4" style="color: #2d3748;">LOGIN USER</h4>
                    
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Username / NIS</label>
                            <input type="text" name="username" class="form-control form-control-lg bg-light" placeholder="Masukkan Username atau NIS" style="font-size: 0.95rem; border-radius: 8px;" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg bg-light" placeholder="Masukkan Password" style="font-size: 0.95rem; border-radius: 8px;" required>
                        </div>
                        
                        <button name="login" type="submit" class="btn text-white w-100 py-2 mb-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; font-weight: 600; font-size: 1.05rem; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                            Login
                        </button>
                        
                        <div class="text-center mt-3">
                            <span class="text-muted small">Murid Baru? </span>
                            <a href="index.php?page=register" class="fw-bold text-decoration-none" style="color: #667eea;">Daftar Sekarang</a>
                        </div>
                    </form>
                </div>
                
            </div> </div>
    </div>
    
</div>