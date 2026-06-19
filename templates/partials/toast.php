<?php
/**
 * SIMFONI — Toast container.
 *
 * Wadah notifikasi pojok kanan-atas. Toast individual disuntik secara dinamis
 * oleh assets/js/messaging.js (showToast) yang menambahkannya ke document.body
 * dengan posisi fixed; container ini menjadi titik berkumpul opsional dan
 * cadangan ARIA-live agar pembaca layar mengumumkan toast.
 */
?>
<div id="toast-container" class="toast-container position-fixed top-0 end-0 p-3"
     style="z-index: 9999;" aria-live="polite" aria-atomic="true"></div>
