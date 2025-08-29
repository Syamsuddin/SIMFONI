<?php
/**
 * SIMFONI - masterUserAssignment.php
 * 
 * Master data management - masterUserAssignment.
 * 
 * @filename    masterUserAssignment.php
 * @description Master data management - masterUserAssignment
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

session_start();
require_once __DIR__ . '/../../lib/config.php';
require_once __DIR__ . '/../../lib/role_auth.php';
require_once __DIR__ . '/../../lib/user_access_helper_new_assignment.php';

$auth = new RoleAuth($conn);

// Check if user is logged in and has admin access
if (!$auth->isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit();
}

$user_level = getUserLevel($conn, $_SESSION['user_id']);
if ($user_level !== 'admin') {
    header('Location: ../404.php');
    exit();
}

$current_tahun_id = getCurrentTahunId($conn);

// Get all years for dropdown
$years_query = "SELECT id, tahun, aktif FROM tahun ORDER BY tahun DESC";
$years_result = $conn->query($years_query);
$years = $years_result->fetchAll(PDO::FETCH_ASSOC);

// Get all users
$users_query = "SELECT u.id, u.username, u.nama_lengkap, l.nama_level 
                FROM users u 
                JOIN levels l ON u.level_id = l.id 
                WHERE u.status = 'aktif' 
                ORDER BY u.nama_lengkap";
$users_result = $conn->query($users_query);
$users = $users_result->fetchAll(PDO::FETCH_ASSOC);

// Get all OPDs
$opd_query = "SELECT id, nama_opd, singkatan FROM opd ORDER BY nama_opd";
$opd_result = $conn->query($opd_query);
$opds = $opd_result->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Assignment User - SIMFONI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../inc/css/simfoni.css">
    <style>
    /* Master Header Styling */
    .master-auditor-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
    }
    </style>
</head>
<body>
    <div class="container-fluid mt-3">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- Header Section -->
                    <div class="master-auditor-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h3 class="mb-2">
                                    <i class="bi bi-person-workspace me-2"></i>
                                    Master Assignment User
                                </h3>
                                <p class="mb-0">Kelola dan pantau penugasan user untuk evaluasi dalam sistem SIMFONI</p>
                            </div>
                            <div class="text-end">
                                <div class="badge bg-light text-dark fs-6 px-3 py-2">
                                    <select id="filterTahun" class="form-select form-select-sm d-inline-block me-2" style="width: auto;">
                                        <?php foreach ($years as $year): ?>
                                            <option value="<?= $year['id'] ?>" <?= $year['id'] == $current_tahun_id ? 'selected' : '' ?>>
                                                <?= $year['tahun'] ?> <?= $year['aktif'] ? '(Aktif)' : '' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addAssignmentModal">
                                        <i class="fas fa-plus"></i> Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="assignmentTable" class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Level</th>
                                        <th>OPD</th>
                                        <th>Role di OPD</th>
                                        <th>Unit UP</th>
                                        <th>Tahun</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data akan diload via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Add/Edit Assignment -->
    <div class="modal fade" id="addAssignmentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="assignmentForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Assignment User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="assignmentId" name="assignmentId">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="userId" class="form-label">User</label>
                                    <select id="userId" name="userId" class="form-select" required>
                                        <option value="">Pilih User</option>
                                        <?php foreach ($users as $user): ?>
                                            <option value="<?= $user['id'] ?>" data-level="<?= $user['nama_level'] ?>">
                                                <?= htmlspecialchars($user['nama_lengkap']) ?> (<?= $user['username'] ?>) - <?= $user['nama_level'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tahunId" class="form-label">Tahun</label>
                                    <select id="tahunId" name="tahunId" class="form-select" required>
                                        <?php foreach ($years as $year): ?>
                                            <option value="<?= $year['id'] ?>" <?= $year['id'] == $current_tahun_id ? 'selected' : '' ?>>
                                                Tahun <?= $year['tahun'] ?> <?= $year['aktif'] ? '(Aktif)' : '' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="opdId" class="form-label">OPD</label>
                                    <select id="opdId" name="opdId" class="form-select" required>
                                        <option value="">Pilih OPD</option>
                                        <?php foreach ($opds as $opd): ?>
                                            <option value="<?= $opd['id'] ?>">
                                                <?= htmlspecialchars($opd['nama_opd']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="roleInOpd" class="form-label">Role di OPD</label>
                                    <select id="roleInOpd" name="roleInOpd" class="form-select" required>
                                        <option value="">Pilih Role</option>
                                        <option value="auditor">Auditor</option>
                                        <option value="penanggungjawab_uk">Penanggungjawab UK</option>
                                        <option value="penanggungjawab_up">Penanggungjawab UP</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="upSelectionRow" style="display: none;">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="upId" class="form-label">Unit Pengolah</label>
                                    <select id="upId" name="upId" class="form-select">
                                        <option value="">Pilih Unit Pengolah</option>
                                    </select>
                                    <div class="form-text">Wajib dipilih untuk role Penanggungjawab UP</div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <strong>Catatan:</strong>
                            <ul class="mb-0">
                                <li>Admin tidak perlu assignment, akses otomatis ke semua unit</li>
                                <li>Auditor bisa di-assign ke multiple OPD</li>
                                <li>Penanggungjawab UK: 1 user = 1 UK per tahun</li>
                                <li>Penanggungjawab UP: 1 user = 1 UP per tahun</li>
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            const table = $('#assignmentTable').DataTable({
                ajax: {
                    url: 'ajax_user_assignments.php',
                    type: 'POST',
                    data: function(d) {
                        d.action = 'load';
                        d.tahun_id = $('#filterTahun').val();
                    }
                },
                columns: [
                    { data: 'id' },
                    { data: 'nama_lengkap' },
                    { data: 'nama_level' },
                    { data: 'nama_opd' },
                    { data: 'role_in_opd' },
                    { data: 'nama_up' },
                    { data: 'tahun' },
                    { 
                        data: null,
                        render: function(data, type, row) {
                            return `
                                <button class="btn btn-sm btn-warning edit-btn" data-id="${row.id}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger delete-btn" data-id="${row.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            `;
                        }
                    }
                ],
                order: [[1, 'asc']],
                pageLength: 25
            });

            // Filter by year
            $('#filterTahun').change(function() {
                table.ajax.reload();
            });

            // Handle role selection change
            $('#roleInOpd').change(function() {
                const role = $(this).val();
                if (role === 'penanggungjawab_up') {
                    $('#upSelectionRow').show();
                    $('#upId').prop('required', true);
                    loadUPOptions();
                } else {
                    $('#upSelectionRow').hide();
                    $('#upId').prop('required', false);
                }
            });

            // Handle OPD selection change (for UP loading)
            $('#opdId').change(function() {
                if ($('#roleInOpd').val() === 'penanggungjawab_up') {
                    loadUPOptions();
                }
            });

            // Load UP options based on selected OPD
            function loadUPOptions() {
                const opdId = $('#opdId').val();
                if (!opdId) return;

                $.post('ajax_user_assignments.php', {
                    action: 'get_ups_by_opd',
                    opd_id: opdId
                }, function(response) {
                    if (response.success) {
                        let options = '<option value="">Pilih Unit Pengolah</option>';
                        response.data.forEach(function(up) {
                            options += `<option value="${up.id}">${up.nama_unit}</option>`;
                        });
                        $('#upId').html(options);
                    }
                }, 'json');
            }

            // Handle form submission
            $('#assignmentForm').submit(function(e) {
                e.preventDefault();
                
                const formData = {
                    action: 'save',
                    id: $('#assignmentId').val(),
                    user_id: $('#userId').val(),
                    opd_id: $('#opdId').val(),
                    role_in_opd: $('#roleInOpd').val(),
                    up_id: $('#upId').val() || null,
                    tahun_id: $('#tahunId').val()
                };

                $.post('ajax_user_assignments.php', formData, function(response) {
                    if (response.success) {
                        $('#addAssignmentModal').modal('hide');
                        table.ajax.reload();
                        alert('Assignment berhasil disimpan!');
                    } else {
                        alert('Error: ' + response.message);
                    }
                }, 'json');
            });

            // Handle delete
            $(document).on('click', '.delete-btn', function() {
                const id = $(this).data('id');
                if (confirm('Yakin ingin menghapus assignment ini?')) {
                    $.post('ajax_user_assignments.php', {
                        action: 'delete',
                        id: id
                    }, function(response) {
                        if (response.success) {
                            table.ajax.reload();
                            alert('Assignment berhasil dihapus!');
                        } else {
                            alert('Error: ' + response.message);
                        }
                    }, 'json');
                }
            });

            // Reset form when modal is closed
            $('#addAssignmentModal').on('hidden.bs.modal', function() {
                $('#assignmentForm')[0].reset();
                $('#upSelectionRow').hide();
                $('#upId').prop('required', false);
                $('.modal-title').text('Tambah Assignment User');
            });
        });
    </script>
</body>
</html>
