<div class="row mt-4 mb-5">
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
            <h5 class="fw-bold mb-4" style="color: #2d3748;">
                <i class="bi bi-person-plus text-primary me-2"></i>Tambah Siswa
            </h5>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">NIS Siswa</label>
                    <input type="text" name="nis" class="form-control bg-light" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">Kelas / Password</label>
                    <input type="text" name="kelas" class="form-control bg-light" required>
                </div>
                
                <button name="register" class="btn text-white w-100 py-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; font-weight: 600;">
                    Simpan Data
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
            <h5 class="fw-bold mb-4" style="color: #2d3748;">
                <i class="bi bi-people me-2" style="color: #667eea;"></i>Daftar Siswa Terdaftar
            </h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light text-muted" style="font-size: 0.85rem;">
                        <tr>
                            <th>Nomor Induk (NIS)</th>
                            <th>Kelas</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $q = q("SELECT * FROM siswa ORDER BY nis DESC"); 
                        while($r = mysqli_fetch_assoc($q)){ 
                        ?>
                        <tr>
                            <td class="fw-bold text-primary"><?= $r['nis'] ?></td>
                            <td><span class="badge bg-secondary bg-opacity-10 text-muted border text-truncate" style="max-width: 150px; display:inline-block;"><?= $r['kelas'] ?></span></td>
                            <td class="text-end">
                                <a href="?page=siswa&del_siswa=<?= $r['nis'] ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Hapus data siswa ini beserta riwayatnya?')">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>