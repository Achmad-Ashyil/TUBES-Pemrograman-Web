<?php
// includes/footer.php — Penutup wrapper + script global
// Di-include di bagian paling bawah setiap halaman
?>
        </div><!-- /.halaman-konten -->
    </div><!-- /.konten-wrapper -->
</div><!-- /.wrapper -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery (untuk kemudahan manipulasi DOM) -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script>
// =============================================
// Script global — toggle sidebar di mobile
// =============================================
function bukaSidebar() {
    document.getElementById('sidebar').classList.add('terbuka');
    document.getElementById('sidebarOverlay').classList.add('aktif');
    document.body.style.overflow = 'hidden';
}

function tutupSidebar() {
    document.getElementById('sidebar').classList.remove('terbuka');
    document.getElementById('sidebarOverlay').classList.remove('aktif');
    document.body.style.overflow = '';
}

// Tutup sidebar saat layar diperbesar ke desktop
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        tutupSidebar();
    }
});
</script>
</body>
</html>
