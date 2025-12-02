<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h5>PROGRAM SEDEKAH</h5>
                    <p>Sistem Matahari - Unlimited Titik | Bonus Harian Otomatis</p>
                    <p>&copy; <?= date('Y') ?> Program Sedekah. Hak Cipta Dilindungi.</p>
                </div>
            </div>
        </div>
    </footer>

<!-- jQuery -->
<script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?>"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?= base_url('assets/plugins/jquery-ui/jquery-ui.min.js') ?>"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="<?= base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<!-- SweetAlert2 -->
<script src="<?= base_url('assets/plugins/sweetalert2/sweetalert2.min.js') ?>"></script>
<!-- DataTables  & Plugins -->
<script src="<?= base_url('assets/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/jszip/jszip.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/pdfmake/pdfmake.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/pdfmake/vfs_fonts.js') ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/buttons.html5.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/buttons.print.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/buttons.colVis.min.js') ?>"></script>
<!-- AdminLTE App -->
<script src="<?= base_url('assets/dist/js/adminlte.js') ?>"></script>
<!-- Custom JS -->
<script src="<?= base_url('assets/dist/js/custom.js') ?>"></script>

<script>
    $(function() {
        // Tampilkan notifikasi jika ada
        <?php if ($this->session->flashdata('success')): ?>
            showNotification('success', 'Sukses', '<?= $this->session->flashdata('success') ?>');
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            showNotification('error', 'Error', '<?= $this->session->flashdata('error') ?>');
        <?php endif; ?>
        <?php if ($this->session->flashdata('alert')): 
            $alert = $this->session->flashdata('alert');
        ?>
            showNotification('<?= $alert['type'] ?>', '<?= $alert['title'] ?>', '<?= $alert['message'] ?>');
        <?php endif; ?>
	});
</script>
<script>
        $(document).ready(function() {
            // Efek animasi saat halaman dimuat
            $('.card-section').css('opacity', '0').animate({opacity: 1}, 500);
            
            // Set active tab berdasarkan URL
            const path = window.location.pathname;
            if (path.includes('dashboard')) {
                $('.nav-link').removeClass('active');
                $('a[href$="dashboard"]').addClass('active');
            } else if (path.includes('network')) {
                $('.nav-link').removeClass('active');
                $('a[href$="network"]').addClass('active');
            } else if (path.includes('commission')) {
                $('.nav-link').removeClass('active');
                $('a[href$="commission"]').addClass('active');
            } else if (path.includes('member/members')) {
                $('.nav-link').removeClass('active');
                $('a[href$="members"]').addClass('active');
            } else if (path.includes('withdraw')) {
                $('.nav-link').removeClass('active');
                $('a[href$="withdraw"]').addClass('active');
            }
            
            // Efek hover pada statistik card
            $('.stat-card').hover(
                function() {
                    $(this).css('transform', 'translateY(-5px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );
            
            // Tampilkan notifikasi jika ada
            <?php if ($this->session->flashdata('success')): ?>
                alert('<?= $this->session->flashdata('success') ?>');
            <?php endif; ?>
            
            <?php if ($this->session->flashdata('error')): ?>
                alert('<?= $this->session->flashdata('error') ?>');
            <?php endif; ?>
        });
    </script>
</body>
</html>
