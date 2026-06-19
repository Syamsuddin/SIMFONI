/**
 * SIMFONI - app.js
 *
 * Inisialisasi umum aplikasi. Mengonsumsi konfigurasi global
 * window.SIMFONI = { baseUrl, csrf, isAuth, sessionRemaining } yang
 * didefinisikan inline oleh layout (templates/layouts/app.php).
 *
 * Jika layout belum menyetel window.SIMFONI, sediakan default aman
 * agar modul lain (clock/session/messaging/dashboard) tidak error.
 */
(function () {
  'use strict';

  // Default aman bila layout belum mendefinisikan konfigurasi.
  window.SIMFONI = window.SIMFONI || {};
  var S = window.SIMFONI;

  if (typeof S.baseUrl !== 'string') { S.baseUrl = ''; }
  // Buang trailing slash agar penggabungan endpoint konsisten.
  S.baseUrl = S.baseUrl.replace(/\/+$/, '');
  if (typeof S.csrf !== 'string') { S.csrf = ''; }
  if (typeof S.isAuth !== 'boolean') { S.isAuth = false; }
  if (typeof S.sessionRemaining !== 'number') { S.sessionRemaining = 0; }

  /**
   * Bangun URL endpoint API messaging dari baseUrl.
   * @param {string} path mis. '/api/messaging/notifications'
   * @returns {string}
   */
  S.url = function (path) {
    if (!path) { return S.baseUrl; }
    return S.baseUrl + (path.charAt(0) === '/' ? path : '/' + path);
  };

  document.addEventListener('DOMContentLoaded', function () {
    // Aktifkan tooltip Bootstrap bila tersedia.
    if (window.bootstrap && typeof window.bootstrap.Tooltip === 'function') {
      var tooltipEls = document.querySelectorAll('[data-bs-toggle="tooltip"]');
      Array.prototype.forEach.call(tooltipEls, function (el) {
        // eslint-disable-next-line no-new
        new window.bootstrap.Tooltip(el);
      });
    }
  });
})();
