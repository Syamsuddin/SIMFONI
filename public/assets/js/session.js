/**
 * SIMFONI - session.js
 *
 * Hitung mundur sisa sesi pengguna. Nilai awal diambil dari
 * window.SIMFONI.sessionRemaining (detik). Menampilkan ke #session-countdown,
 * memberi peringatan saat tersisa 5 menit, dan mengarahkan ke /login saat habis.
 *
 * Diekstrak dari blok updateSessionCountdown() di page/header.php.
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var S = window.SIMFONI || {};
    if (!S.isAuth) { return; }

    var sessionTimeRemaining = typeof S.sessionRemaining === 'number' ? S.sessionRemaining : 0;
    var warningShown = false;

    function loginUrl() {
      var base = (S.baseUrl || '').replace(/\/+$/, '');
      return base + '/login?error=session_expired';
    }

    function updateSessionCountdown() {
      if (sessionTimeRemaining <= 0) {
        // Sesi berakhir, arahkan ke halaman login.
        alert('Sesi Anda telah berakhir. Silakan login kembali.');
        window.location.href = loginUrl();
        return;
      }

      // Peringatan ketika tersisa 5 menit.
      if (sessionTimeRemaining <= 300 && !warningShown) {
        warningShown = true;
        if (confirm('Sesi Anda akan berakhir dalam 5 menit. Klik OK untuk memperpanjang sesi.')) {
          // Muat ulang halaman untuk memperpanjang sesi.
          window.location.reload();
        }
      }

      // Perbarui tampilan hitung mundur.
      var minutes = Math.floor(sessionTimeRemaining / 60);
      var seconds = sessionTimeRemaining % 60;
      var countdownElement = document.getElementById('session-countdown');

      if (countdownElement) {
        var text = minutes + ':' + (seconds < 10 ? '0' + seconds : String(seconds));
        if (sessionTimeRemaining <= 300) {
          // Warna kuning saat hampir habis.
          countdownElement.innerHTML = '<span class="text-warning">' + text + '</span>';
        } else {
          countdownElement.textContent = text;
        }
      }

      sessionTimeRemaining--;
    }

    updateSessionCountdown();
    setInterval(updateSessionCountdown, 1000);
  });
})();
