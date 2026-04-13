<div class="row mt-4 mb-5">
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
            <h5 class="fw-bold mb-4" style="color: #2d3748;">
                <i class="bi bi-person-badge text-primary me-2"></i>Tambah Admin
            </h5>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Username</label>
                    <input type="text" name="username" class="form-control bg-light" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">Password Baru</label>
                    <input type="password" name="password" class="form-control bg-light" required>
                </div>
                <button name="add_admin" class="btn text-white w-100 py-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; font-weight: 600;">Daftarkan Admin</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
            <h5 class="fw-bold mb-4" style="color: #2d3748;">
                <i class="bi bi-shield-lock me-2" style="color: #667eea;"></i>Daftar Administrator
            </h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light text-muted" style="font-size: 0.85rem;">
                        <tr>
                            <th>Username</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $q = q("SELECT * FROM admin ORDER BY id_admin ASC"); 
                        // Tambahan penanganan jika data kosong
                        if(mysqli_num_rows($q) == 0) echo "<tr><td colspan='2' class='text-center text-muted py-4'>Belum ada data admin.</td></tr>";
                        while($r = mysqli_fetch_assoc($q)){ 
                        ?>
                        <tr>
                            <td class="fw-bold text-dark"><?= $r['username'] ?></td>
                            <td class="text-end">
                                <?php if($r['id_admin'] != 1): ?>
                                    <a href="?page=user_admin&del_admin=<?= $r['id_admin'] ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Cabut akses admin ini?')"><i class="bi bi-trash3"></i></a>
                                <?php else: ?>
                                    <span class="badge bg-primary">Master</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>