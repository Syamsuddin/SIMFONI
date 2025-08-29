<?php
/**
 * SIMFONI - masterUP.php
 * 
 * Master data management - masterUP.
 * 
 * @filename    masterUP.php
 * @description Master data management - masterUP
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

require_once __DIR__ . '/../../lib/config.php';

// ===== tahun filter =====
$tahunAktif = $conn->query("SELECT id FROM tahun WHERE aktif = 1 LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$tahun_id = $_GET['tahun_id'] ?? ($_POST['tahun_id'] ?? ($tahunAktif['id'] ?? null));

// ===== ambil data instrumen =====
$rows = [];
if ($tahun_id !== null) {
    $stmt = $conn->prepare("SELECT * FROM instrumen WHERE tipe = 'up' AND tahun_id = ?");
    $stmt->execute([$tahun_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Pilihan jawaban per instrumen
$pjw = [];
if ($rows) {
    $ids = array_column($rows, 'id');
    if ($ids) {
        $qs = implode(',', array_fill(0, count($ids), '?'));
        $pj_stmt = $conn->prepare("SELECT * FROM pilihan_jawaban WHERE instrumen_id IN ($qs) ORDER BY instrumen_id, label");
        $pj_stmt->execute($ids);
        while ($p = $pj_stmt->fetch(PDO::FETCH_ASSOC)) {
            $pjw[$p['instrumen_id']][] = $p;
        }
    }
}

?>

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

<div class="container py-4">
    <!-- Header Section -->
    <div class="master-auditor-header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h3 class="mb-2">
                    <i class="bi bi-clipboard-data-fill me-2"></i>
                    Master Instrumen Unit Pengolah
                </h3>
                <p class="mb-0">Kelola dan pantau instrumen evaluasi Unit Pengolah Arsip dalam sistem SIMFONI</p>
            </div>
            <div class="text-end">
                <div class="badge bg-light text-dark fs-6 px-3 py-2">
                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="fas fa-plus"></i> Tambah Instrumen
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table id="tableUK" class="table table-bordered table-striped align-middle">
            <thead class="table-primary">
                <tr>
                    <th width="2%">No</th>
                    <th width="5%">Kode</th>
                    <th width="10%">Aspek</th>
                    <th width="10%">Sub Aspek</th>
                    <th width="20%">Pernyataan</th>
                    <th>Pilihan Jawaban (a-e)</th>
                    <th width="">Definisi Operasional</th>
                    <th width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($rows as $r): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($r['kode']) ?></td>
                    <td><?= htmlspecialchars($r['aspek']) ?></td>
                    <td><?= htmlspecialchars($r['sub_aspek']) ?></td>
                    <td><?= nl2br(htmlspecialchars($r['pernyataan'])) ?></td>
                    <td style="min-width:120px">
                        <?php
                        $pjwMap = [];
                        if (!empty($pjw[$r['id']])) {
                            foreach ($pjw[$r['id']] as $pj) {
                                $pjwMap[$pj['label']] = $pj;
                            }
                            foreach (['a','b','c','d','e'] as $lbl) {
                                if (isset($pjwMap[$lbl])) {
                                    $p = $pjwMap[$lbl];
                                    echo "<b>".htmlspecialchars($p['label']).".</b> ".htmlspecialchars($p['deskripsi'])." <small class='text-secondary'>(Nilai: ".htmlspecialchars($p['nilai']).")</small><br>";
                                }
                            }
                        } else {
                            echo '<i class="text-muted">-</i>';
                        }
                        ?>
                    </td>
                    <td>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalDefinisi<?= $r['id'] ?>">Lihat</button>
                        <!-- Modal Definisi -->
                        <div class="modal fade" id="modalDefinisi<?= $r['id'] ?>" tabindex="-1" aria-labelledby="modalDefinisiLabel<?= $r['id'] ?>" aria-hidden="true">
                          <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                              <div class="modal-header bg-info text-white">
                                <h5 class="modal-title" id="modalDefinisiLabel<?= $r['id'] ?>">Definisi Operasional: <?= htmlspecialchars($r['kode']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                              </div>
                              <div class="modal-body text-left">
                                <?= $r['definisi'] ? $r['definisi'] : '<i class=\'text-muted\'>Belum ada definisi</i>' ?>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                              </div>
                            </div>
                          </div>
                        </div>
                    </td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-primary btn-sm" 
                                    onclick="editInstrumen(<?= $r['id'] ?>)" 
                                    title="Ubah instrumen">
                                <i class="fas fa-edit"></i> Ubah
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                    onclick="hapusInstrumen(<?= $r['id'] ?>, '<?= htmlspecialchars($r['kode'], ENT_QUOTES) ?>')" 
                                    title="Hapus instrumen">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formTambah">
                <input type="hidden" name="tahun_id" id="formTambahTahunId">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Instrumen UP</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <!-- Form utama instrumen -->
                    <div class="mb-2">
                        <label>Kode <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="kode" required maxlength="10" autocomplete="off">
                    </div>
                    <div class="mb-2">
                        <label>Aspek <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="aspek" required maxlength="100" autocomplete="off">
                    </div>
                    <div class="mb-2">
                        <label>Sub Aspek</label>
                        <input type="text" class="form-control" name="sub_aspek" maxlength="100" autocomplete="off">
                    </div>
                    <div class="mb-2">
                        <label>Pernyataan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="pernyataan" required maxlength="255"></textarea>
                    </div>
                    <div class="mb-2">
                        <label>Definisi Operasional <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="definisi" required rows="4" placeholder="Masukkan definisi operasional untuk instrumen ini..."></textarea>
                        <small class="text-muted">Berisi penjelasan detail tentang cara penilaian dan indikator untuk setiap pilihan jawaban.</small>
                    </div>
                    <hr>
                    <label class="fw-bold">Pilihan Jawaban (a–e):</label>
                    <?php foreach(['a'=>1,'b'=>2,'c'=>3,'d'=>4,'e'=>5] as $label=>$nilai): ?>
                        <div class="row mb-2">
                            <div class="col-2 text-center">
                                <input type="text" class="form-control text-center" name="pjw[<?= $label ?>][label]" value="<?= $label ?>" readonly>
                            </div>
                            <div class="col-2">
                                <input type="number" class="form-control text-center" name="pjw[<?= $label ?>][nilai]" value="<?= $nilai ?>" min="1" max="5" required>
                            </div>
                            <div class="col-8">
                                <input type="text" class="form-control" name="pjw[<?= $label ?>][deskripsi]" placeholder="Deskripsi jawaban <?= $label ?>" required maxlength="255">
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEdit">
                <input type="hidden" name="id" id="formEditId">
                <input type="hidden" name="tahun_id" id="formEditTahunId">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="modalEditLabel">Ubah Instrumen UP</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <!-- Form utama instrumen -->
                    <div class="mb-2">
                        <label>Kode <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="kode" id="editKode" required maxlength="10" autocomplete="off">
                    </div>
                    <div class="mb-2">
                        <label>Aspek <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="aspek" id="editAspek" required maxlength="100" autocomplete="off">
                    </div>
                    <div class="mb-2">
                        <label>Sub Aspek</label>
                        <input type="text" class="form-control" name="sub_aspek" id="editSubAspek" maxlength="100" autocomplete="off">
                    </div>
                    <div class="mb-2">
                        <label>Pernyataan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="pernyataan" id="editPernyataan" required maxlength="255"></textarea>
                    </div>
                    <div class="mb-2">
                        <label>Definisi Operasional <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="definisi" id="editDefinisi" required rows="4" placeholder="Masukkan definisi operasional untuk instrumen ini..."></textarea>
                        <small class="text-muted">Berisi penjelasan detail tentang cara penilaian dan indikator untuk setiap pilihan jawaban.</small>
                    </div>
                    <hr>
                    <label class="fw-bold">Pilihan Jawaban (a–e):</label>
                    <?php foreach(['a'=>1,'b'=>2,'c'=>3,'d'=>4,'e'=>5] as $label=>$nilai): ?>
                        <div class="row mb-2">
                            <div class="col-2 text-center">
                                <input type="text" class="form-control text-center" name="pjw[<?= $label ?>][label]" value="<?= $label ?>" readonly>
                            </div>
                            <div class="col-2">
                                <input type="number" class="form-control text-center" name="pjw[<?= $label ?>][nilai]" id="editNilai<?= strtoupper($label) ?>" value="<?= $nilai ?>" min="1" max="5" required>
                            </div>
                            <div class="col-8">
                                <input type="text" class="form-control" name="pjw[<?= $label ?>][deskripsi]" id="editDeskripsi<?= strtoupper($label) ?>" placeholder="Deskripsi jawaban <?= $label ?>" required maxlength="255">
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Load SweetAlert2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.min.css" rel="stylesheet">
<!-- Load SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.all.min.js"></script>

<script>
// ========== SweetAlert2 Toast Configuration ==========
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

// ========== Fungsi Ubah Instrumen ==========
function editInstrumen(id) {
    // Tampilkan loading
    Swal.fire({
        title: 'Memuat Data...',
        html: 'Sedang mengambil data instrumen',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Reset form
    document.getElementById('formEdit').reset();
    
    // Ambil data instrumen dari server
    fetch('/simfoni/page/ajax_instrumenUP.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        credentials: 'same-origin',
        body: 'aksi=get&id=' + id
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.text(); // Gunakan text() dulu untuk debug
    })
    .then(text => {
        console.log('Raw response text:', text);
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            console.error('JSON parse error:', e);
            throw new Error('Invalid JSON response: ' + text.substring(0, 200));
        }
        console.log('Parsed response data:', data);
        Swal.close(); // Tutup loading
        
        if (data.success) {
            // Isi form dengan data instrumen
            document.getElementById('formEditId').value = data.instrumen.id;
            document.getElementById('formEditTahunId').value = data.instrumen.tahun_id;
            document.getElementById('editKode').value = data.instrumen.kode;
            document.getElementById('editAspek').value = data.instrumen.aspek;
            document.getElementById('editSubAspek').value = data.instrumen.sub_aspek || '';
            document.getElementById('editPernyataan').value = data.instrumen.pernyataan;
            document.getElementById('editDefinisi').value = data.instrumen.definisi || '';
            
            console.log('Form populated with:', {
                id: data.instrumen.id,
                tahun_id: data.instrumen.tahun_id,
                kode: data.instrumen.kode
            });
            
            // Isi pilihan jawaban
            if (data.pilihan_jawaban) {
                data.pilihan_jawaban.forEach(pj => {
                    const label = pj.label.toUpperCase();
                    const nilaiField = document.getElementById('editNilai' + label);
                    const deskripsiField = document.getElementById('editDeskripsi' + label);
                    
                    if (nilaiField) nilaiField.value = pj.nilai;
                    if (deskripsiField) deskripsiField.value = pj.deskripsi;
                });
            }
            
            // Tampilkan modal
            new bootstrap.Modal(document.getElementById('modalEdit')).show();
            
            // Toast success
            Toast.fire({
                icon: 'info',
                title: 'Data berhasil dimuat'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: data.msg,
                confirmButtonColor: '#d33'
            });
        }
    })
    .catch(error => {
        Swal.close();
        console.error('Fetch error details:', {
            name: error.name,
            message: error.message,
            stack: error.stack
        });
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            html: `Terjadi kesalahan saat mengambil data instrumen:<br>
                   <small><code>${error.message}</code></small>`,
            confirmButtonColor: '#d33'
        });
    });
}

// Handle submit form edit
document.getElementById('formEdit').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Tampilkan loading
    Swal.fire({
        title: 'Menyimpan Perubahan...',
        html: 'Sedang memproses data',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    const formData = new FormData(this);
    formData.append('aksi', 'edit');
    
    fetch('/simfoni/page/ajax_instrumenUP.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Edit response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Edit response data:', data);
        Swal.close();
        
        if (data.success) {
            Toast.fire({
                icon: 'success',
                title: 'Instrumen berhasil diubah!'
            });
            
            // Tutup modal dan refresh
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('modalEdit')).hide();
                location.reload();
            }, 1500);
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: data.msg,
                confirmButtonColor: '#d33'
            });
        }
    })
    .catch(error => {
        Swal.close();
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan saat menyimpan data',
            confirmButtonColor: '#d33'
        });
    });
});

// ========== Fungsi Hapus Instrumen ==========
function hapusInstrumen(id, kode) {
    // Konfirmasi penghapusan dengan SweetAlert2
    Swal.fire({
        title: 'Hapus Instrumen?',
        html: `Apakah Anda yakin ingin menghapus instrumen <strong>"${kode}"</strong>?<br><br>
               <small class="text-danger">Data yang terhapus tidak dapat dikembalikan!</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        focusCancel: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Konfirmasi kedua untuk keamanan
            Swal.fire({
                title: 'PERHATIAN!',
                html: `Menghapus instrumen akan menghapus:<br>
                       <ul class="text-left mt-2" style="display: inline-block;">
                           <li>Data instrumen</li>
                           <li>Semua pilihan jawaban terkait</li>
                           <li>Kemungkinan data evaluasi yang sudah terisi</li>
                       </ul><br>
                       <strong>Yakin ingin melanjutkan?</strong>`,
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus Permanen!',
                cancelButtonText: 'Batal',
                focusCancel: true,
                reverseButtons: true
            }).then((finalResult) => {
                if (finalResult.isConfirmed) {
                    // Tampilkan loading
                    Swal.fire({
                        title: 'Menghapus...',
                        html: 'Sedang menghapus data instrumen',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Eksekusi penghapusan
                    fetch('/simfoni/page/ajax_instrumenUP.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'aksi=hapus&id=' + id
                    })
                    .then(response => {
                        console.log('Delete response status:', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Delete response data:', data);
                        Swal.close();
                        
                        if (data.success) {
                            Toast.fire({
                                icon: 'success',
                                title: 'Instrumen berhasil dihapus!'
                            });
                            
                            // Refresh halaman setelah toast
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        } else {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Tidak Dapat Menghapus!',
                                html: data.msg,
                                confirmButtonColor: '#ffc107',
                                confirmButtonText: 'Mengerti'
                            });
                        }
                    })
                    .catch(error => {
                        Swal.close();
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan saat menghapus data',
                            confirmButtonColor: '#d33'
                        });
                    });
                }
            });
        }
    });
}

// ========== Fungsi Tambah Instrumen ==========
// Set tahun_id saat modal tambah dibuka
document.getElementById('modalTambah').addEventListener('show.bs.modal', function () {
    const tahunId = <?= json_encode($tahun_id) ?>;
    document.getElementById('formTambahTahunId').value = tahunId;
});

// Handle submit form tambah
document.getElementById('formTambah').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Tampilkan loading
    Swal.fire({
        title: 'Menyimpan Data...',
        html: 'Sedang memproses instrumen baru',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    const formData = new FormData(this);
    formData.append('aksi', 'tambah');
    
    fetch('/simfoni/page/ajax_instrumenUP.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Add response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Add response data:', data);
        Swal.close();
        
        if (data.success) {
            Toast.fire({
                icon: 'success',
                title: 'Instrumen baru berhasil ditambahkan!'
            });
            
            // Tutup modal dan refresh
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('modalTambah')).hide();
                location.reload();
            }, 1500);
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: data.msg,
                confirmButtonColor: '#d33'
            });
        }
    })
    .catch(error => {
        Swal.close();
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan saat menyimpan data',
            confirmButtonColor: '#d33'
        });
    });
});
</script>


