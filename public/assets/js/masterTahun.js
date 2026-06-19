/**
 * SIMFONI - masterTahun.js
 * 
 * JavaScript untuk Master Tahun management di SIMFONI.
 * Handles DataTable initialization, CRUD operations, dan form validation.
 * 
 * @filename    masterTahun.js
 * @description Master Tahun management dengan jQuery dan DataTables + SweetAlert2
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

$(document).ready(function() {
    // SweetAlert2 Toast Configuration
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

    // Initialize DataTable
    $('#tabelTahun').DataTable({
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        },
        ordering: false,
        lengthChange: false,
        pageLength: 10
    });

    // Restrict input to numbers only
    $('#tahunInput').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 4) {
            this.value = this.value.slice(0, 4);
        }
    });

    // Tambah Tahun
    $(document).on('click', '#btnTambahTahun', function() {
        $('#modalTahunTitle').text('Tambah Tahun');
        $('#tahunId').val('');
        $('#tahunInput').val('').prop('readonly', false);
        $('#modalTahun').modal('show');
    });

    // Edit Tahun
    $(document).on('click', '.btnEdit', function() {
        $('#modalTahunTitle').text('Edit Tahun');
        $('#tahunId').val($(this).data('id'));
        $('#tahunInput').val($(this).data('nama_tahun')).prop('readonly', false);
        $('#modalTahun').modal('show');
    });

    // Reset form on modal close
    $('#modalTahun').on('hidden.bs.modal', function() {
        $('#formTahun')[0].reset();
        $('#modalTahunTitle').text('Tambah Tahun');
        $('#tahunInput').prop('readonly', false);
        $('#btnSimpanTahun').prop('disabled', false);
        $('#loadingSpinner').addClass('d-none');
    });

    // Submit Form Tambah/Edit
    $('#formTahun').on('submit', function(e) {
        e.preventDefault();
        let nama_tahun = $('#tahunInput').val();
        if (!/^\d{4}$/.test(nama_tahun)) {
            Swal.fire({
                icon: 'error',
                title: 'Format Tahun Salah!',
                text: 'Tahun harus berupa 4 digit angka.',
                confirmButtonColor: '#dc3545'
            });
            return;
        }
        $('#btnSimpanTahun').prop('disabled', true);
        $('#loadingSpinner').removeClass('d-none');
        let formData = $(this).serialize() + '&action=save';
        $.post('page/master/masterTahun.php', formData, function(res) {
            $('#btnSimpanTahun').prop('disabled', false);
            $('#loadingSpinner').addClass('d-none');
            if (res.success) {
                $('#modalTahun').modal('hide');
                Toast.fire({
                    icon: 'success',
                    title: 'Data tahun berhasil disimpan!'
                });
                setTimeout(() => location.reload(), 1500);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Menyimpan!',
                    text: res.msg,
                    confirmButtonColor: '#dc3545'
                });
            }
        }, 'json').fail(function(jqXHR, textStatus, errorThrown) {
            $('#btnSimpanTahun').prop('disabled', false);
            $('#loadingSpinner').addClass('d-none');
            Swal.fire({
                icon: 'error',
                title: 'Request Failed!',
                text: 'Request failed: ' + textStatus + ', ' + errorThrown,
                confirmButtonColor: '#dc3545'
            });
        });
    });

    // Hapus Tahun
    $(document).on('click', '.btnDelete', function() {
        let id = $(this).data('id');
        
        Swal.fire({
            title: 'Hapus Tahun?',
            text: 'Yakin hapus tahun ini? Data yang terhapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            focusCancel: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('page/master/masterTahun.php', {action: 'delete', id: id}, function(res) {
                    if (res.success) {
                        Toast.fire({
                            icon: 'success',
                            title: 'Tahun berhasil dihapus!'
                        });
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Menghapus!',
                            text: res.msg,
                            confirmButtonColor: '#dc3545'
                        });
                    }
                }, 'json').fail(function(jqXHR, textStatus, errorThrown) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Request Failed!',
                        text: 'Request failed: ' + textStatus + ', ' + errorThrown,
                        confirmButtonColor: '#dc3545'
                    });
                });
            }
        });
    });

    // Aktifkan Tahun
    $(document).on('click', '.btnAktifkan', function() {
        let id = $(this).data('id');
        
        Swal.fire({
            title: 'Aktifkan Tahun?',
            html: `
                <div style="text-align: left; line-height: 1.6;">
                    Aktifkan tahun ini?
                    <br><br>
                    <span style="color: #ffc107; font-weight: bold;">⚠️ PERHATIAN:</span>
                    <ul class="text-left mt-2" style="display: inline-block;">
                        <li>Tahun aktif lain akan otomatis dinonaktifkan</li>
                        <li>Jadwal evaluasi tahun sebelumnya akan dinonaktifkan</li>
                        <li>Sebaiknya dilakukan saat pergantian tahun</li>
                    </ul>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Aktifkan!',
            cancelButtonText: 'Batal',
            focusCancel: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('page/master/masterTahun.php', {action: 'aktifkan', id: id}, function(res) {
                    if (res.success) {
                        Toast.fire({
                            icon: 'success',
                            title: 'Tahun berhasil diaktifkan!'
                        });
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Mengaktifkan!',
                            text: res.msg,
                            confirmButtonColor: '#dc3545'
                        });
                    }
                }, 'json').fail(function(jqXHR, textStatus, errorThrown) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Request Failed!',
                        text: 'Request failed: ' + textStatus + ', ' + errorThrown,
                        confirmButtonColor: '#dc3545'
                    });
                });
            }
        });
    });
});
