/**
 * SIMFONI - clock.js
 *
 * Jam & tanggal real-time WITA (UTC+8) untuk navbar.
 * Memperbarui #tanggal-jam-indo setiap detik.
 *
 * Diekstrak dari fungsi updateTanggalJamIndo() di page/header.php.
 */
(function () {
  'use strict';

  function updateTanggalJamIndo() {
    var hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    var bulan = [
      'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    var now = new Date();
    // WITA = UTC+8
    var utc = now.getTime() + (now.getTimezoneOffset() * 60000);
    var wita = new Date(utc + (8 * 3600000));
    var h = hari[wita.getDay()];
    var t = wita.getDate();
    var b = bulan[wita.getMonth()];
    var y = wita.getFullYear();
    var jam = wita.toLocaleTimeString('id-ID', { hour12: false });

    var el = document.getElementById('tanggal-jam-indo');
    if (el) {
      el.textContent = h + ', ' + t + ' ' + b + ' ' + y + ' - ' + jam + ' WITA';
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    updateTanggalJamIndo();
    setInterval(updateTanggalJamIndo, 1000);
  });
})();
