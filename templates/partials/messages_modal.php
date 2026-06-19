<?php
/**
 * SIMFONI — Modal Sistem Pesan (tab Kotak Masuk / Tulis Pesan).
 *
 * Markup identik dengan page/header.php lama. Konten inbox & dropdown penerima
 * diisi secara dinamis oleh assets/js/messaging.js (semua innerHTML melewati
 * escapeHtml; fetch POST mengirim X-CSRF-Token). Hanya dirender saat auth().
 *
 * Form compose di sini tidak men-submit melalui POST HTML konvensional
 * (messaging.js mencegah default dan mengirim via fetch ber-CSRF), sehingga
 * tidak memerlukan csrf_field().
 */
?>
<div class="modal fade" id="messagesModal" tabindex="-1" aria-labelledby="messagesModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="messagesModalLabel">
          <i class="material-icons align-middle me-2">mail</i>Sistem Pesan
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Message Tabs -->
        <ul class="nav nav-tabs" id="messageTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="inbox-tab" data-bs-toggle="tab" data-bs-target="#inbox" type="button" role="tab">
              <i class="material-icons align-middle me-1">inbox</i>Kotak Masuk
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="compose-tab" data-bs-toggle="tab" data-bs-target="#compose" type="button" role="tab">
              <i class="material-icons align-middle me-1">edit</i>Tulis Pesan
            </button>
          </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content mt-3" id="messageTabContent">
          <!-- Inbox Tab -->
          <div class="tab-pane fade show active" id="inbox" role="tabpanel">
            <div id="inbox-messages" style="max-height: 400px; overflow-y: auto;">
              <div class="text-center py-3">
                <div class="spinner-border text-primary" role="status">
                  <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Memuat pesan...</p>
              </div>
            </div>
          </div>

          <!-- Compose Tab -->
          <div class="tab-pane fade" id="compose" role="tabpanel">
            <!-- Role Info Banner -->
            <div class="alert alert-info border-0 mb-3">
              <div class="d-flex align-items-start">
                <i class="material-icons me-2">info</i>
                <div class="small">
                  <strong>&#128236; Aturan Pengiriman Pesan:</strong>
                  <ul class="mb-0 mt-1">
                    <li><strong>&#128140; Personal:</strong> Semua user dapat saling mengirim pesan personal</li>
                    <li><strong>&#128101; Role:</strong> Pengiriman berdasarkan hierarki dan assignment OPD</li>
                  </ul>
                </div>
              </div>
            </div>

            <form id="composeMessageForm">
              <div class="mb-3">
                <label for="recipientSelect" class="form-label">Penerima</label>
                <select class="form-select" id="recipientSelect" required>
                  <option value="">Pilih penerima...</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="messageSubject" class="form-label">Subjek</label>
                <input type="text" class="form-control" id="messageSubject" maxlength="255" required>
              </div>
              <div class="mb-3">
                <label for="messageContent" class="form-label">Isi Pesan</label>
                <textarea class="form-control" id="messageContent" rows="6" required></textarea>
              </div>
              <button type="submit" class="btn btn-primary">
                <i class="material-icons align-middle me-1">send</i>Kirim Pesan
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
