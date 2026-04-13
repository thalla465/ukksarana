<footer class="text-center py-4 text-muted mt-auto" style="border-top: 1px solid #e2e8f0;">
        <div class="container">
            <small>&copy; <?= date('Y') ?> - Aplikasi Pengaduan Sarana Sekolah</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        setTimeout(function() {
            let alert = document.querySelector('.alert');
            if(alert) {
                let bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 3000);
    </script>
</body>
</html>