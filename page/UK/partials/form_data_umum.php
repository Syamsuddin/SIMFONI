<?php
/**
 * SIMFONI - form_data_umum.php
 * 
 * Unit Kearsipan module - form_data_umum.
 * 
 * @filename    form_data_umum.php
 * @description Unit Kearsipan module - form_data_umum
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.0
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

?>

<main class="d-flex align-items-center justify-content-center py-2 px-4">
    <section class="w-100" style="max-width: 1000px;">
        <div class="bg-white p-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-1">
                        <i class="material-icons align-middle text-primary">folder_special</i> Data Umum Unit Kearsipan
                        <?php if ($isAdmin): ?>
                            <span class="badge bg-warning text-dark ms-2">Mode Administrator</span>
                        <?php endif; ?>
                    </h3>
                    <p class="text-muted mb-0"><?= htmlspecialchars($namaOPD) ?> - Tahun <?= htmlspecialchars($namaTahun) ?></p>
                    <?php if ($isAdmin && !$unit_kearsipan_id): ?>
                        <small class="text-info">
                            <i class="material-icons align-middle" style="font-size: 16px;">info</i>
                            Unit Kearsipan akan dibuat otomatis untuk OPD ini saat menyimpan data.
                        </small>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="post" id="formDataUK">
                        <input type="hidden" name="action" value="save">
                        <?php if ($isAdmin): ?>
                            <input type="hidden" name="admin_opd_id" value="<?= $opd_id ?>">
                        <?php endif; ?>
                        
                        <!-- Informasi Unit -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">Informasi Unit</h5>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Nama Unit Kearsipan</td>
                                        <td><input type="text" class="form-control" name="nama_unit" value="<?= htmlspecialchars($dataUK['nama_unit'] ?? '') ?>" required></td>
                                    </tr>
                                    <tr>
                                        <td>Alamat Unit</td>
                                        <td><textarea class="form-control" name="alamat_unit" rows="2"><?= htmlspecialchars($dataUK['alamat_unit'] ?? '') ?></textarea></td>
                                    </tr>
                                    <tr>
                                        <td>Penanggung Jawab</td>
                                        <td><input type="text" class="form-control" name="nama_penanggung_jawab" value="<?= htmlspecialchars($dataUK['nama_penanggung_jawab'] ?? '') ?>"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Data SDM -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">Data Sumber Daya Manusia</h5>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Jumlah Arsiparis</td>
                                        <td><input type="number" class="form-control" name="jumlah_arsiparis" min="0" value="<?= $dataUK['jumlah_arsiparis'] ?? 0 ?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Pengelola Arsip</td>
                                        <td><input type="number" class="form-control" name="jumlah_pengelola_arsip" min="0" value="<?= $dataUK['jumlah_pengelola_arsip'] ?? 0 ?>"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Data Arsip -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">Data Arsip</h5>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Volume Arsip Inaktif</td>
                                        <td><input type="number" class="form-control" name="volume_arsip_inaktif" min="0" value="<?= $dataUK['volume_arsip_inaktif'] ?? 0 ?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Arsip Inaktif Terdaftar</td>
                                        <td><input type="number" class="form-control" name="jumlah_arsip_inaktif_terdaftar" min="0" value="<?= $dataUK['jumlah_arsip_inaktif_terdaftar'] ?? 0 ?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Pengguna Arsip</td>
                                        <td><input type="number" class="form-control" name="jumlah_pengguna_arsip" min="0" value="<?= $dataUK['jumlah_pengguna_arsip'] ?? 0 ?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Tahun Arsip Inaktif Tertua</td>
                                        <td><input type="text" class="form-control" name="tahun_arsip_inaktif_tertua" maxlength="4" placeholder="YYYY" value="<?= htmlspecialchars($dataUK['tahun_arsip_inaktif_tertua'] ?? '') ?>"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Kontak -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">Kontak</h5>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Nama Narahubung</td>
                                        <td><input type="text" class="form-control" name="nama_narahubung" value="<?= htmlspecialchars($dataUK['nama_narahubung'] ?? '') ?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Nomor HP</td>
                                        <td><input type="text" class="form-control" name="nomor_hp" value="<?= htmlspecialchars($dataUK['nomor_hp'] ?? '') ?>"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Informasi Tambahan -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">Informasi Tambahan</h5>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Arsip Permanen</td>
                                        <td><textarea class="form-control" name="arsip_permanen" rows="3" placeholder="Deskripsi arsip permanen"><?= htmlspecialchars($dataUK['arsip_permanen'] ?? '') ?></textarea></td>
                                    </tr>
                                    <tr>
                                        <td>Arsip Non Teks</td>
                                        <td><textarea class="form-control" name="arsip_non_teks" rows="3" placeholder="Deskripsi arsip non teks"><?= htmlspecialchars($dataUK['arsip_non_teks'] ?? '') ?></textarea></td>
                                    </tr>
                                    <tr>
                                        <td>Kebijakan Pemda</td>
                                        <td><textarea class="form-control" name="kebijakan_pemda" rows="3" placeholder="Kebijakan terkait kearsipan"><?= htmlspecialchars($dataUK['kebijakan_pemda'] ?? '') ?></textarea></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-lg" id="btnSimpan">
                                <i class="material-icons align-middle">save</i> <?= $dataUK ? 'Update Data' : 'Simpan Data' ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Modal Sukses -->
<div class="modal fade" id="modalSukses" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-3">
            <div class="my-3">
                <div style="display:inline-block; background:#e8f5e9; border-radius:50%; width:64px; height:64px;">
                    <span style="color:#43a047;font-size:40px;line-height:64px;display:inline-block;">&#10003;</span>
                </div>
            </div>
            <h4 class="fw-bold mt-3 mb-2">Berhasil!</h4>
            <div class="mb-3 text-muted">Data Unit Kearsipan telah disimpan.</div>
            <div class="d-flex justify-content-center gap-2 mb-2">
                <button type="button" class="btn btn-success px-4" id="btnOkeSukses">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle redirect setelah berhasil simpan
    <?php if (isset($needRedirect) && $needRedirect): ?>
        // Redirect ke halaman yang sama dengan parameter success menggunakan routing SIMFONI
        var redirectUrl = '?page=q4c8a1vn&success=1';
        <?php if ($forceAdmin): ?>
            redirectUrl += '&force_admin=1';
        <?php endif; ?>
        <?php if ($testAdminMode): ?>
            redirectUrl += '&test_admin=1';
        <?php endif; ?>
        <?php if ($isAdmin && $opd_id): ?>
            redirectUrl += '&opd_id=<?= $opd_id ?>';
        <?php endif; ?>
        window.location.href = redirectUrl;
        return;
    <?php endif; ?>
    
    // Form submit handler
    document.getElementById('formDataUK').addEventListener('submit', function(e) {
        let btnSimpan = document.getElementById('btnSimpan');
        let originalText = btnSimpan.innerHTML;
        btnSimpan.disabled = true;
        btnSimpan.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';
        
        // Form akan submit secara normal
    });
    
    // Modal sukses jika berhasil
    <?php if ($isSuccess): ?>
        var modalSukses = new bootstrap.Modal(document.getElementById('modalSukses'));
        modalSukses.show();

        document.getElementById('btnOkeSukses').onclick = function() {
            modalSukses.hide();
            // Redirect ke halaman yang sama tanpa parameter success menggunakan routing SIMFONI
            var redirectUrl = '?page=q4c8a1vn';
            <?php if ($forceAdmin): ?>
                redirectUrl += '&force_admin=1';
            <?php endif; ?>
            <?php if ($testAdminMode): ?>
                redirectUrl += '&test_admin=1';
            <?php endif; ?>
            <?php if ($isAdmin && $opd_id): ?>
                redirectUrl += '&opd_id=<?= $opd_id ?>';
            <?php endif; ?>
            window.location.href = redirectUrl;
        }
    <?php endif; ?>
});
</script>
