<style>
    /* CSS Khusus Halaman Auth */
    body {
        background-color: #f4f7f6; 
        font-family: 'Poppins', sans-serif;
    }
    
    .auth-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .auth-card {
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        border: none;
        overflow: hidden;
        background: #ffffff;
        width: 100%;
        max-width: 420px;
    }

    .auth-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 40px 20px;
        text-align: center;
    }

    .auth-header h3 {
        font-weight: 700;
        letter-spacing: 1px;
    }

    .form-control {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        background-color: #fcfcfc;
        width: 100%;
        box-sizing: border-box;
    }

    .form-control:focus {
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        border-color: #667eea;
        background-color: #ffffff;
        outline: none;
    }

    .btn-auth {
        background: #667eea;
        border: none;
        border-radius: 10px;
        padding: 14px;
        font-weight: 600;
        font-size: 1rem;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        width: 100%;
        cursor: pointer;
        display: block;
    }

    .btn-auth:hover {
        background: #5a6cd6;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }
</style>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h3 class="mb-1" style="margin:0;">4SPIRASI OP4T</h3>
            <p class="mb-0 text-white-50 small" style="margin-top:5px; opacity:0.8;">Pendaftaran Akun Siswa</p>
        </div>
        
        <div class="card-body p-4 p-md-5" style="padding: 30px;">
            <h5 class="text-center mb-4 fw-bold text-dark" style="text-align: center; margin-bottom: 20px;">Registrasi Siswa</h5>
            
            <form method="post" action="">
                <div class="mb-3" style="margin-bottom: 15px;">
                    <label class="form-label text-muted small fw-bold mb-2" style="display:block; margin-bottom:8px; font-size:14px; font-weight:bold; color:#6c757d;">Nomor Induk Siswa (NIS)</label>
                    <input type="text" name="nis" class="form-control" placeholder="Masukkan NIS Anda" required autofocus>
                </div>
                
                <div class="mb-4" style="margin-bottom: 25px;">
                    <label class="form-label text-muted small fw-bold mb-2" style="display:block; margin-bottom:8px; font-size:14px; font-weight:bold; color:#6c757d;">Kelas / Password Awal</label>
                    <input type="text" name="kelas" class="form-control" placeholder="Contoh: XII RPL 1" required>
                </div>
                
                <button type="submit" name="register" class="btn btn-auth text-white" style="color: white; margin-bottom: 20px;">
                    Buat Akun Sekarang
                </button>
            </form>
            
            <div class="text-center" style="text-align: center; margin-top: 15px;">
                <span class="text-muted small" style="font-size:14px; color:#6c757d;">Sudah punya akun?</span> 
                <a href="?page=login" style="text-decoration: none; font-weight: bold; color: #667eea; font-size:14px;">Login di sini</a>
            </div>
        </div>
    </div>
</div>