<div class="row justify-content-center mt-4 mb-5">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius: 16px;">
            <div class="text-center mb-4">
                <h4 class="fw-bold" style="color: #2d3748;">Formulir Pengaduan Sarana</h4>
                <p class="text-muted small">Silakan laporkan kerusakan fasilitas atau sarana sekolah di sini</p>
            </div>
            <form method="post">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Kategori Laporan</label>
                        <select name="id_kategori" class="form-select bg-light border-0" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php 
                            $qk = q("SELECT * FROM kategori"); 
                            while($rk = mysqli_fetch_assoc($qk)){ 
                                echo "<option value='$rk[id_kategori]'>$rk[ket_kategori]</option>"; 
                            } 
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Jenis Fasilitas</label>
                        <input type="text" name="lokasi" class="form-control bg-light border-0" placeholder="Contoh: Papan Tulis" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">Detail Kerusakan / Keluhan</label>
                    <textarea name="ket" class="form-control bg-light border-0" rows="5" placeholder="Jelaskan secara detail apa yang rusak atau perlu segera diperbaiki..." required></textarea>
                </div>
                
                <button name="kirim" class="btn text-white w-100 py-3 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; font-size: 1.1rem; font-weight: 600;">
                    <i class="bi bi-send-fill me-2"></i> Kirim Laporan Sekarang
                </button>
            </form>
        </div>
    </div>
</div>