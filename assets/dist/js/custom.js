// Custom JavaScript for Program Sedekah

// Show notification using SweetAlert2
function showNotification(type, title, message) {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });
    
    Toast.fire({
        icon: type,
        title: title,
        text: message
    });
}

// Show confirmation dialog
function showConfirmation(title, text, confirmText, cancelText, callback) {
    Swal.fire({
        title: title,
        text: text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e67e22',
        cancelButtonColor: '#d35400',
        confirmButtonText: confirmText,
        cancelButtonText: cancelText
    }).then((result) => {
        if (result.isConfirmed) {
            callback();
        }
    });
}

// Soft delete handler
function handleSoftDelete(url, itemName, successMessage) {
    showConfirmation(
        'Konfirmasi Hapus',
        'Apakah Anda yakin ingin menghapus ' + itemName + '? Data akan diarsipkan dan tidak dapat dikembalikan.',
        'Ya, Hapus',
        'Batal',
        function() {
            $.ajax({
                url: url,
                type: 'POST',
                success: function(response) {
                    if (response.success) {
                        showNotification('success', 'Berhasil', successMessage);
                        // Refresh the page or update the UI
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else {
                        showNotification('error', 'Gagal', response.message || 'Terjadi kesalahan saat menghapus data');
                    }
                },
                error: function() {
                    showNotification('error', 'Error', 'Terjadi kesalahan koneksi. Silakan coba lagi.');
                }
            });
        }
    );
}

// Format currency
function formatCurrency(amount) {
    return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Document ready
$(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Initialize popovers
    $('[data-toggle="popover"]').popover();
    
    // Handle form submissions with AJAX
    $('form.ajax-form').submit(function(e) {
        e.preventDefault();
        
        var form = $(this);
        var submitBtn = form.find('button[type="submit"]');
        var originalText = submitBtn.html();
        
        submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
        submitBtn.prop('disabled', true);
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            success: function(response) {
                if (response.success) {
                    showNotification('success', 'Berhasil', response.message);
                    
                    // Reset form or redirect
                    if (response.redirect) {
                        setTimeout(function() {
                            window.location.href = response.redirect;
                        }, 1500);
                    } else {
                        form.trigger('reset');
                    }
                } else {
                    showNotification('error', 'Gagal', response.message || 'Terjadi kesalahan saat memproses data');
                }
                
                submitBtn.html(originalText);
                submitBtn.prop('disabled', false);
            },
            error: function() {
                showNotification('error', 'Error', 'Terjadi kesalahan koneksi. Silakan coba lagi.');
                submitBtn.html(originalText);
                submitBtn.prop('disabled', false);
            }
        });
    });
});
