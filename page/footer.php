<?php
/**
 * Footer for SIMFONI with Role-Based Authentication
 * 
 * Author: SIMFONI Development Team
 * Version: 2.0 (Enhanced with Auth System)
 */
?>
        </div> <!-- Close container-fluid from header -->
        
        <!-- Footer -->
        <footer class="bg-dark text-white text-center py-3 mt-auto">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 text-md-start">
                        <p class="mb-0">
                            <strong>SIMFONI</strong> - Sistem Informasi Manajemen File Organisasi & Arsip Nasional Indonesia
                        </p>
                        <small class="text-muted">Versi 2.0 - Role-Based Authentication System</small>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <small class="text-muted">
                            © <?= date('Y') ?> - Badan Arsip Daerah<br>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                Login: <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'User') ?> 
                                (<?= htmlspecialchars($user_context['role'] ?? 'Unknown') ?>)
                            <?php endif; ?>
                        </small>
                    </div>
                </div>
            </div>
        </footer>
    </div> <!-- Close wrapper -->
    
    <!-- Additional JavaScript untuk functionality -->
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
        
        // DataTable default configuration
        if (typeof $.fn.DataTable !== 'undefined') {
            $.extend(true, $.fn.dataTable.defaults, {
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
                },
                "responsive": true,
                "pageLength": 25,
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                       '<"row"<"col-sm-12"tr>>' +
                       '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                "processing": true,
                "searchDelay": 300
            });
        }
        
        // Form validation helper
        function validateForm(formId) {
            const form = document.getElementById(formId);
            if (!form) return false;
            
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            return isValid;
        }
        
        // AJAX helper function
        function ajaxRequest(url, data, successCallback, errorCallback) {
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (successCallback) successCallback(data);
                } else {
                    if (errorCallback) errorCallback(data);
                }
            })
            .catch(error => {
                console.error('AJAX Error:', error);
                if (errorCallback) errorCallback({message: 'Terjadi kesalahan koneksi'});
            });
        }
        
        // Permission check helper
        function hasPermission(permission) {
            // This will be populated from server-side context
            const userPermissions = window.SIMFONI?.user?.permissions || {};
            return userPermissions[permission] || false;
        }
        
        // OPD scope check
        function isCurrentOPD(opd_id) {
            return window.SIMFONI?.user?.opd_id == opd_id;
        }
    </script>
</body>
</html>
