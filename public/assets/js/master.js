/**
 * SIMFONI - master.js
 *
 * Helper CRUD generik untuk modul Master/Admin (dipakai semua modul F4).
 * Tanpa jQuery. Aman: tidak memakai innerHTML untuk data dinamis.
 *
 * Pola:
 *  - Modal form ber-kelas `.crud-modal` berisi satu <form>.
 *  - Tombol pemicu (Tambah/Edit) memakai data-bs-toggle="modal":
 *      data-action  : URL action form (store untuk Tambah, update/{id} untuk Edit)
 *      data-title   : judul modal
 *      data-fields  : JSON {namaInput: nilai} untuk mengisi field (kosong = mode Tambah)
 *  - Form hapus memakai atribut data-confirm="pesan konfirmasi".
 */
(function () {
  'use strict';

  /** Isi modal dari tombol pemicu. */
  function fillModal(modal, btn) {
    var form = modal.querySelector('form');
    if (!form) { return; }

    // Reset dulu agar mode Tambah selalu bersih.
    form.reset();

    if (btn && btn.dataset.action) {
      form.setAttribute('action', btn.dataset.action);
    }

    var titleEl = modal.querySelector('[data-crud-title]');
    if (titleEl && btn && btn.dataset.title) {
      titleEl.textContent = btn.dataset.title;
    }

    var fields = {};
    if (btn && btn.dataset.fields) {
      try { fields = JSON.parse(btn.dataset.fields); } catch (e) { fields = {}; }
    }

    Object.keys(fields).forEach(function (name) {
      var el = form.elements.namedItem(name);
      if (!el) { return; }
      var val = fields[name];
      if (el.type === 'checkbox') {
        el.checked = !!val && val !== '0';
      } else if (el.tagName === 'SELECT' || el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
        el.value = val === null || val === undefined ? '' : String(val);
      }
    });

    // Fokuskan input pertama yang bisa diedit.
    var first = form.querySelector('input:not([type=hidden]):not([disabled]), select, textarea');
    if (first) { setTimeout(function () { first.focus(); }, 250); }
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.crud-modal').forEach(function (modal) {
      modal.addEventListener('show.bs.modal', function (event) {
        fillModal(modal, event.relatedTarget);
      });
    });

    // Konfirmasi sebelum submit (hapus / aksi berisiko).
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        if (!window.confirm(form.getAttribute('data-confirm'))) {
          e.preventDefault();
        }
      });
    });
  });
})();
