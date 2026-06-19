/**
 * SIMFONI - dashboard.js
 *
 * Jam real-time pada beranda (#current-time), format jam:menit:detik (id-ID).
 *
 * Diekstrak dari <script> inline updateClock() di page/beranda.php.
 */
(function () {
  'use strict';

  function updateClock() {
    var now = new Date();
    var timeString = now.toLocaleTimeString('id-ID', {
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit'
    });

    var clockElement = document.getElementById('current-time');
    if (clockElement) {
      clockElement.textContent = timeString;
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    if (document.getElementById('current-time')) {
      updateClock(); // Panggilan awal.
      setInterval(updateClock, 1000);
    }
  });
})();
