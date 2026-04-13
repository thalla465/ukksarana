<style>
    /* CSS Khusus Halaman Admin Dashboard */
    body {
        background-color: #f4f7f6;
        font-family: 'Poppins', sans-serif;
    }
    
    .custom-card {
        background: #ffffff;
        border-radius: 16px;
        border: none;
        box-shadow: 0 8px 24px rgba(149, 157, 165, 0.08);
        padding: 24px;
        margin-bottom: 24px;
    }
    
    .card-title {
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .card-title i {
        color: #667eea;
        font-size: 1.2rem;
    }
    
    .btn-custom-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s;
    }
    
    .btn-custom-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding: 10px 15px;
        background-color: #f8fafc;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
        background-color: #fff;
    }

    /* Tabel Modern (Floating Rows) */
    .custom-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 12px; /* Jarak antar baris */
    }
    
    .custom-table thead th {
        border: none;
        color: #718096;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 0 20px 10px;
        font-weight: 600;
    }
    
    .custom-table tbody tr {
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        transition: transform 0.2s;
    }
    
    .custom-table tbody tr:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    
    .custom-table td {
        padding: 20px;
        border-top: 1px solid #edf2f7;
        border-bottom: 1px solid #edf2f7;
        vertical-align: top;
    }
    
    .custom-table td:first-child {
        border-left: 1px solid #edf2f7;
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
    }
    
    .custom-table td:last-child {
        border-right: 1px solid #edf2f7;
        border-top-right-radius: 12px;
        border-bottom-right-radius: 12px;
    }
    
    .badge-date {
        background: #edf2f7;
        color: #4a5568;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .location-tag {
        color: #667eea;
        font-weight: 700;
        font-size: 1rem;
    }
    
    .feedback-box {
        background: #f8fafc;
        border-radius: 10px;
        padding: 15px;
        border: 1px solid #e2e8f0;
    }
</style>

<div class="container mt-4 mb-5">
    
    <div class="custom-card">
        <h5 class="card-title"><i class="bi bi-funnel"></i> Filter Laporan</h5>
        <form method="get" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="aspirasi">
            
            <div class="col-md-2">
                <input type="date" name="tgl" class="form-control" value="<?= @$_GET['tgl'] ?>">
            </div>
            
            <div class="col-md-3">
                <select name="kat_cari" class="form-select">
                    <option value="">Semua Kategori</option>
                    <?php 
                    $kc=q("SELECT * FROM kategori"); 
                    while($rk=mysqli_fetch_assoc($kc)) {
                        $selected = (@$_GET['kat_cari']==$rk['id_kategori']) ? 'selected' : '';
                        echo "<option value='$rk[id_kategori]' $selected>$rk[ket_kategori]</option>"; 
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-2">
                <input type="text" name="nis_cari" class="form-control" placeholder="Cari NIS Siswa" value="<?= @$_GET['nis_cari'] ?>">
            </div>

            <div class="col-md-3">
                <select name="kelas_cari" class="form-select">
                    <option value="">Semua Kelas</option>
                    <?php 
                    // Menggunakan DISTINCT agar nama kelas yang sama tidak tercetak berulang-ulang
                    $k_kelas=q("SELECT DISTINCT kelas FROM siswa ORDER BY kelas ASC"); 
                    while($rk=mysqli_fetch_assoc($k_kelas)) {
                        $selected = (@$_GET['kelas_cari']==$rk['kelas']) ? 'selected' : '';
                        echo "<option value='$rk[kelas]' $selected>$rk[kelas]</option>"; 
                    }
                    ?>
                </select>
            </div>
            
            <div class="col-md-2">
                <button type="submit" class="btn btn-custom-primary w-100 py-2">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>
        </form>
    </div>

    <div class="custom-card">
        <h4 class="card-title mb-4"><i class="bi bi-inbox"></i> Daftar Pengaduan Masuk</h4>
        
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th style="width: 20%;">Waktu & Pengirim</th>
                        <th style="width: 40%;">Detail Laporan</th>
                        <th style="width: 40%;">Panel Tanggapan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $where = " WHERE ia.hapus_admin = 0 ";
                    
                    if(!empty($_GET['tgl'])) $where .= " AND DATE(ia.waktu) = '$_GET[tgl]' ";
                    if(!empty($_GET['kat_cari'])) $where .= " AND ia.id_kategori = '$_GET[kat_cari]' ";
                    if(!empty($_GET['nis_cari'])) $where .= " AND ia.nis = '$_GET[nis_cari]' ";
                    if(!empty($_GET['kelas_cari'])) $where .= " AND s.kelas = '$_GET[kelas_cari]' ";
                    
                    // PERHATIKAN BARIS INI: Pastikan ada tulisan "LEFT JOIN siswa s ON ia.nis = s.nis"
                    $h_admin = q("SELECT ia.*, ap.status, ap.feedback, ap.waktu_update, k.ket_kategori, s.kelas 
                                  FROM input_aspirasi ia 
                                  LEFT JOIN aspirasi ap ON ia.id_pelaporan = ap.id_pelaporan 
                                  LEFT JOIN kategori k ON ia.id_kategori = k.id_kategori 
                                  LEFT JOIN siswa s ON ia.nis = s.nis 
                                  $where ORDER BY ia.id_pelaporan DESC");

                                  
                    
                    if(mysqli_num_rows($h_admin) == 0) {
                        echo '<tr><td colspan="3" class="text-center py-4 text-muted">Belum ada laporan yang sesuai dengan filter.</td></tr>';
                    }

                    while($rh = mysqli_fetch_assoc($h_admin)){ ?>
                    <tr>
                        <td>
                            <div class="badge-date mb-2"><i class="bi bi-calendar3 me-1"></i> <?= $rh['waktu'] ?></div>
                            
                            <?php if(!empty($rh['waktu_update'])): ?>
                                <div class="badge bg-info text-dark border mb-2 px-2 py-1 mt-1" style="font-size: 0.7rem; border-radius: 6px;"><i class="bi bi-clock-history"></i> Tanggapan Diperbarui Pada: <?= $rh['waktu_update'] ?></div>
                            <?php endif; ?>

                            <div class="text-dark fw-bold mt-2">
                                <i class="bi bi-person-badge text-muted me-1"></i> NIS: <?= $rh['nis'] ?>
                            </div>
                            <div class="text-muted small mt-1">
                                <i class="bi bi-mortarboard me-1"></i> Kelas: <?= $rh['kelas'] ?>
                            </div>
                        </td>
                        
                        <td>
                            <div class="mb-2 d-flex align-items-center gap-2 flex-wrap">
                                <span class="badge" style="background-color: #e0e7ff; color: #4f46e5; border: 1px solid #c7d2fe;">
                                    <i class="bi bi-geo-alt-fill me-1"></i> <?= $rh['ket_kategori'] ?>
                                </span>
                                <span class="location-tag" style="font-size: 0.9rem;">
                                    <i class="bi bi-tags-fill me-1"></i> <?= $rh['lokasi'] ?>
                                </span>
                            </div>
                            <p class="mb-0 text-secondary" style="font-size: 0.95rem; line-height: 1.6;">
                                <?= $rh['ket'] ?>
                            </p>
                        </td>
                        
                        <td>
                            <form method="post" class="feedback-box">
                                <input type="hidden" name="id_pelaporan" value="<?= $rh['id_pelaporan'] ?>">
                                
                                <label class="small fw-bold text-muted mb-1">Umpan Balik Aspirasi Admin:</label>
                                <input name="feedback" class="form-control form-control-sm mb-2" value="<?= $rh['feedback'] ?>" placeholder="Ketik balasan untuk siswa...">
                                
                                <div class="row g-2">
                                    <div class="col-8">
                                        <select name="status" class="form-select form-select-sm">
                                            <option value="Menunggu" <?= ($rh['status']=='Menunggu')?'selected':'' ?>>⏳ Menunggu</option>
                                            <option value="Proses" <?= ($rh['status']=='Proses')?'selected':'' ?>>🛠️ Proses</option>
                                            <option value="Selesai" <?= ($rh['status']=='Selesai')?'selected':'' ?>>✅ Selesai</option>
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <button name="proses" class="btn btn-sm btn-custom-primary w-100">Update</button>
                                    </div>
                                </div>
                            </form>

                            <?php if($rh['status'] == 'Selesai'): ?>
                                <a href="?page=aspirasi&del_aspirasi=<?= $rh['id_pelaporan'] ?>" 
                                   class="btn btn-sm btn-outline-danger w-100 mt-2" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini dari tampilan admin?')">
                                     Arsip Laporan
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>