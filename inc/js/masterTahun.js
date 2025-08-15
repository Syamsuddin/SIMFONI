/**
 * SIMFONI - masterTahun.js
 * 
 * JavaScript untuk Master Tahun management di SIMFONI.
 * Handles DataTable initialization, CRUD operations, dan form validation.
 * 
 * @filename    masterTahun.js
 * @description Master Tahun management dengan jQuery dan DataTables
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

$(document).ready(function() {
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
            alert('Tahun harus berupa 4 digit angka.');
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
                setTimeout(() => location.reload(), 500);
            } else {
                alert(res.msg);
            }
        }, 'json').fail(function(jqXHR, textStatus, errorThrown) {
            $('#btnSimpanTahun').prop('disabled', false);
            $('#loadingSpinner').addClass('d-none');
            alert('Request failed: ' + textStatus + ', ' + errorThrown);
        });
    });

    // Hapus Tahun
    $(document).on('click', '.btnDelete', function() {
        let id = $(this).data('id');
        $('#confirmModalTitle').text('Konfirmasi Hapus');
        $('#confirmModalMessage').text('Yakin hapus tahun ini?');
        $('#btnConfirmAction').off('click').on('click', function() {
            $.post('page/master/masterTahun.php', {action: 'delete', id: id}, function(res) {
                if (res.success) {
                    $('#confirmModal').modal('hide');
                    location.reload();
                } else {
                    alert(res.msg);
                }
            }, 'json').fail(function(jqXHR, textStatus, errorThrown) {
                alert('Request failed: ' + textStatus + ', ' + errorThrown);
            });
        });
        $('#confirmModal').modal('show');
    });

    // Aktifkan Tahun
    $(document).on('click', '.btnAktifkan', function() {
        let id = $(this).data('id');
        $('#confirmModalTitle').text('Konfirmasi Aktifkan');
        $('#confirmModalMessage').html('Aktifkan tahun ini? Tahun aktif lain otomatis nonaktif!<br/>Mengubah tahun aktif sebaiknya jika pergantian tahun <br/>karena akan menonaktifkan jawdal pada tahun ybs!');
        $('#btnConfirmAction').off('click').on('click', function() {
            $.post('page/master/masterTahun.php', {action: 'aktifkan', id: id}, function(res) {
                if (res.success) {
                    $('#confirmModal').modal('hide');
                    location.reload();
                } else {
                    alert(res.msg);
                }
            }, 'json').fail(function(jqXHR, textStatus, errorThrown) {
                alert('Request failed: ' + textStatus + ', ' + errorThrown);
            });
        });
        $('#confirmModal').modal('show');
    });
});
