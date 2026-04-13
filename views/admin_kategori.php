<div class="row mt-4 mb-5">
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
            <h5 class="fw-bold mb-4" style="color: #2d3748;">
                <i class="bi bi-plus-square-dotted text-primary me-2"></i>Tambah Kategori
            </h5>
            <form method="post">
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">Nama Kategori Baru</label>
                    <input type="text" name="nama" class="form-control bg-light" placeholder="Contoh: Fasilitas Olahraga" required>
                </div>
                <button name="add_kat" class="btn text-white w-100 py-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; font-weight: 600;">
                    Simpan Kategori
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
            <h5 class="fw-bold mb-4" style="color: #2d3748;">
                <i class="bi bi-tags me-2" style="color: #667eea;"></i>Daftar Kategori
            </h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light text-muted" style="font-size: 0.85rem;">
                        <tr>
                            <th>Nama Kategori</th>
                            <th class="text-end" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $q = q("SELECT * FROM kategori ORDER BY id_kategori DESC"); 
                        // Colspan diubah dari 3 menjadi 2 karena sekarang hanya ada 2 kolom
                        if(mysqli_num_rows($q) == 0) echo "<tr><td colspan='2' class='text-center text-muted py-4'>Belum ada data kategori.</td></tr>";
                        while($r = mysqli_fetch_assoc($q)){ 
                        ?>
                        <tr>
                            <td class="fw-bold text-dark"><?= $r['ket_kategori'] ?></td>
                            <td class="text-end">
                                <a href="?page=kategori&del_kat=<?= $r['id_kategori'] ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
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