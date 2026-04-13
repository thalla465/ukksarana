<div class="mt-4 mb-5">
    <h4 class="fw-bold mb-4" style="color: #2d3748;">
        <i class="bi bi-clock-history me-2" style="color: #667eea;"></i>Histori Laporan Saya
    </h4>
    
    <div class="row g-4">
        <?php 
        $nis = $_SESSION['user'];
        // PERUBAHAN DI SINI: Tambah JOIN tabel kategori
        $h = q("SELECT ia.*, ap.status, ap.feedback, ap.waktu_update, k.ket_kategori
                FROM input_aspirasi ia 
                LEFT JOIN aspirasi ap ON ia.id_pelaporan=ap.id_pelaporan 
                LEFT JOIN kategori k ON ia.id_kategori=k.id_kategori 
                WHERE ia.nis='$nis' ORDER BY ia.id_pelaporan DESC");
        
        if(mysqli_num_rows($h) == 0) {
            echo "<div class='col-12'><div class='alert bg-white shadow-sm border-0 text-center py-5 text-muted' style='border-radius: 16px;'><i class='bi bi-inbox fs-1 d-block mb-3'></i>Anda belum pernah mengirim laporan.</div></div>";
        }

        while($r = mysqli_fetch_assoc($h)){ 
            // Penentuan Warna Badge Status
            $badge_color = ($r['status'] == 'Selesai') ? 'bg-success' : (($r['status'] == 'Proses') ? 'bg-primary' : 'bg-warning text-dark');
            $status_text = !empty($r['status']) ? $r['status'] : 'Menunggu';
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-secondary bg-opacity-10 text-muted border"><i class="bi bi-calendar-event me-1"></i> <?= $r['waktu'] ?></span>
                        <span class="badge <?= $badge_color ?> px-3 py-2 rounded-pill shadow-sm"><?= $status_text ?></span>
                    </div>
                    
                    <div class="mb-2">
                        <span class="badge" style="background-color: #e0e7ff; color: #4f46e5; border: 1px solid #c7d2fe;">
                            <i class="bi bi-tags-fill me-1"></i> <?= $r['ket_kategori'] ?>
                        </span>
                    </div>

                    <h5 class="fw-bold text-dark mb-2">📍 <?= strtoupper($r['lokasi']) ?></h5>
                    <p class="text-secondary small mb-4" style="line-height: 1.6;"><?= $r['ket'] ?></p>
                    
                    <div class="p-3 mt-auto" style="background-color: #f8fafc; border-radius: 12px; border-left: 4px solid #667eea;">
                        <span class="d-block small fw-bold text-muted mb-1"><i class="bi bi-reply-fill me-1"></i>Tanggapan Pihak Sarana:</span>
                        <span class="text-dark" style="font-size: 0.9rem;">
                            <?= !empty($r['feedback']) ? $r['feedback'] : '<i class="text-muted">Sedang menunggu respon...</i>' ?>
                        </span>
                        
                        <?php if(!empty($r['waktu_update'])): ?>
                            <hr class="my-2" style="border-color: #cbd5e1; opacity: 0.5;">
                            <div class="text-end text-muted fw-bold" style="font-size: 0.75rem;">
                                <i class="bi bi-clock-history me-1"></i> Tanggapan Diperbarui Pada: <?= $r['waktu_update'] ?>
                            </div>
                        <?php endif; ?>
                        
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>