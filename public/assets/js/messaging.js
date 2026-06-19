/**
 * SIMFONI - messaging.js
 *
 * Sistem pesan & notifikasi (dropdown navbar + modal). Diekstrak dari
 * <script> inline page/header.php dan diperketat:
 *  - Semua render innerHTML melewati escapeHtml() (hindari XSS).
 *  - Semua fetch POST mengirim header 'X-CSRF-Token': window.SIMFONI.csrf.
 *  - Semua endpoint memakai window.SIMFONI.baseUrl + '/api/messaging/...'.
 *
 * Pemetaan endpoint lama -> baru:
 *   get_notifications          -> GET  /api/messaging/notifications
 *   get_messages               -> GET  /api/messaging/messages
 *   get_notification_count     -> GET  /api/messaging/counts  (data.notifications)
 *   get_message_count          -> GET  /api/messaging/counts  (data.messages)
 *   get_users                  -> GET  /api/messaging/users
 *   send_message               -> POST /api/messaging/send
 *   mark_message_read          -> POST /api/messaging/mark-message
 *   mark_notification_read     -> POST /api/messaging/mark-notification
 *   mark_all_notifications_read-> POST /api/messaging/mark-all-notifications
 */
(function () {
  'use strict';

  var S = window.SIMFONI || (window.SIMFONI = {});

  /** Bangun URL endpoint API dari baseUrl. */
  function apiUrl(path) {
    var base = (S.baseUrl || '').replace(/\/+$/, '');
    return base + path;
  }

  /** Fungsi untuk escape HTML agar aman ditampilkan di innerHTML. */
  function escapeHtml(text) {
    if (text === null || text === undefined || text === '') { return ''; }
    var map = {
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;'
    };
    return String(text).replace(/[&<>"']/g, function (m) { return map[m]; });
  }
  // Ekspos helper agar tetap tersedia secara global (kontrak: keep escapeHtml()).
  window.escapeHtml = escapeHtml;

  /** Decode HTML entities (untuk mengisi form balas). */
  function decodeHtmlEntities(str) {
    if (!str) { return ''; }
    var textArea = document.createElement('textarea');
    textArea.innerHTML = str;
    return textArea.value;
  }

  /** GET JSON helper. */
  function getJson(path) {
    return fetch(apiUrl(path), {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      credentials: 'same-origin'
    }).then(function (response) { return response.json(); });
  }

  /** POST JSON helper dengan header CSRF. */
  function postForm(path, formData) {
    return fetch(apiUrl(path), {
      method: 'POST',
      headers: {
        'X-CSRF-Token': S.csrf || '',
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      credentials: 'same-origin',
      body: formData
    }).then(function (response) { return response.json(); });
  }

  /** URL foto profil pengguna melalui endpoint terkontrol (tanpa path hardcoded). */
  function photoUrl(file) {
    var base = (S.baseUrl || '').replace(/\/+$/, '');
    return base + '/uploads/profile_photos/' + encodeURIComponent(file);
  }

  // ---------------------------------------------------------------------------
  // Notifikasi
  // ---------------------------------------------------------------------------
  function loadNotifications() {
    if (!S.isAuth) { return; }
    getJson('/api/messaging/notifications')
      .then(function (data) {
        if (data.success) { updateNotificationsList(data.data); }
      })
      .catch(function (error) { console.error('Error loading notifications:', error); });
  }

  function updateNotificationsList(notifications) {
    var container = document.getElementById('notifications-list');
    if (!container) { return; }

    if (!notifications || notifications.length === 0) {
      container.innerHTML = '<li><span class="dropdown-item-text text-muted">Tidak ada notifikasi</span></li>';
      return;
    }

    container.innerHTML = notifications.map(function (notif) {
      var id = parseInt(notif.id, 10) || 0;
      return ''
        + '<li class="notification-item ' + (!notif.is_read ? 'unread' : '') + '" onclick="markNotificationRead(' + id + ')">'
        + '<div class="notification-title">' + escapeHtml(notif.title) + '</div>'
        + '<div class="notification-content">' + escapeHtml(notif.content || '') + '</div>'
        + '<div class="notification-time">' + escapeHtml(formatTime(notif.created_at)) + '</div>'
        + '</li>';
    }).join('');
  }

  function markNotificationRead(id) {
    var formData = new FormData();
    formData.append('notification_id', id);

    postForm('/api/messaging/mark-notification', formData)
      .then(function (data) {
        if (data.success) {
          loadNotifications();
          updateCounts();
        }
      })
      .catch(function (error) { console.error('Error marking notification read:', error); });
  }

  function markAllNotificationsRead() {
    if (!S.isAuth) { return; }
    postForm('/api/messaging/mark-all-notifications', new FormData())
      .then(function (data) {
        if (data.success) {
          loadNotifications();
          updateCounts();
          showToast('Semua notifikasi telah ditandai sebagai dibaca', 'success');
        }
      })
      .catch(function (error) { console.error('Error marking all notifications read:', error); });
  }

  // ---------------------------------------------------------------------------
  // Pesan (dropdown)
  // ---------------------------------------------------------------------------
  function loadMessages() {
    if (!S.isAuth) { return; }
    getJson('/api/messaging/messages')
      .then(function (data) {
        if (data.success) { updateMessagesList(data.data); }
      })
      .catch(function (error) { console.error('Error loading messages:', error); });
  }

  function updateMessagesList(messages) {
    var container = document.getElementById('messages-list');
    if (!container) { return; }

    if (!messages || messages.length === 0) {
      container.innerHTML = '<li><span class="dropdown-item-text text-muted">Tidak ada pesan</span></li>';
      return;
    }

    container.innerHTML = messages.map(function (msg) {
      var id = parseInt(msg.id, 10) || 0;
      var senderName = escapeHtml(msg.sender_name);
      var subject = escapeHtml(msg.subject);
      var avatarHtml = msg.sender_photo
        ? '<img src="' + escapeHtml(photoUrl(msg.sender_photo)) + '" class="message-sender-avatar user-avatar user-avatar-small" alt="' + senderName + '">'
        : '<div class="message-sender-avatar user-avatar user-avatar-small user-avatar-placeholder">' + escapeHtml(String(msg.sender_name || '?').charAt(0).toUpperCase()) + '</div>';

      return ''
        + '<li class="message-item ' + (!msg.is_read ? 'unread' : '') + '" onclick="markMessageRead(' + id + '); showQuickReply(' + id + ', \'' + jsString(msg.sender_name) + '\', \'' + jsString(msg.subject) + '\')">'
        + avatarHtml
        + '<div class="message-item-content">'
        + '<div class="message-subject">' + subject + '</div>'
        + '<div class="d-flex justify-content-between align-items-center">'
        + '<small class="text-muted">' + senderName + '</small>'
        + '<small class="message-time text-muted">' + escapeHtml(formatTime(msg.created_at)) + '</small>'
        + '</div>'
        + (!msg.is_read ? '<span class="badge bg-primary badge-sm mt-1">Baru</span>' : '')
        + '</div>'
        + '</li>';
    }).join('');
  }

  /** Escape untuk dipakai di dalam string JS literal pada atribut onclick. */
  function jsString(value) {
    return String(value === null || value === undefined ? '' : value)
      .replace(/\\/g, '\\\\')
      .replace(/'/g, "\\'")
      .replace(/"/g, '&quot;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/\r?\n/g, ' ');
  }

  function markMessageRead(id) {
    var formData = new FormData();
    formData.append('message_id', id);

    postForm('/api/messaging/mark-message', formData)
      .then(function (data) {
        if (data.success) {
          loadMessages();
          updateCounts();
        }
      })
      .catch(function (error) { console.error('Error marking message read:', error); });
  }

  // Quick reply dari dropdown
  function showQuickReply(messageId, senderName, subject) {
    var dropdownEl = document.getElementById('messagesDropdown');
    if (dropdownEl && window.bootstrap && window.bootstrap.Dropdown) {
      var dropdown = window.bootstrap.Dropdown.getInstance(dropdownEl);
      if (dropdown) { dropdown.hide(); }
    }

    setTimeout(function () {
      showMessagesModal();
      setTimeout(function () {
        replyToMessage(messageId, senderName, subject);
      }, 500);
    }, 300);
  }

  // ---------------------------------------------------------------------------
  // Counts (badge)
  // ---------------------------------------------------------------------------
  function updateCounts() {
    if (!S.isAuth) { return; }
    getJson('/api/messaging/counts')
      .then(function (data) {
        if (!data.success) { return; }
        applyBadge('notification-count', data.notifications);
        applyBadge('message-count', data.messages);
      })
      .catch(function (error) { console.error('Error loading counts:', error); });
  }

  function applyBadge(badgeId, count) {
    var badge = document.getElementById(badgeId);
    if (!badge) { return; }
    var n = parseInt(count, 10) || 0;
    if (n > 0) {
      badge.textContent = n;
      badge.style.display = 'inline';
      badge.classList.add('badge-pulse');
    } else {
      badge.style.display = 'none';
      badge.classList.remove('badge-pulse');
    }
  }

  // ---------------------------------------------------------------------------
  // Modal pesan
  // ---------------------------------------------------------------------------
  function showMessagesModal() {
    var modalEl = document.getElementById('messagesModal');
    if (!modalEl || !window.bootstrap) { return; }
    var modal = new window.bootstrap.Modal(modalEl);
    modal.show();

    loadFullMessages();
    loadUsersList();
  }

  function loadFullMessages() {
    if (!S.isAuth) { return; }
    getJson('/api/messaging/messages')
      .then(function (data) {
        if (data.success) { updateFullMessagesList(data.data); }
      })
      .catch(function (error) { console.error('Error loading full messages:', error); });
  }

  function loadUsersList() {
    if (!S.isAuth) { return Promise.resolve([]); }
    return new Promise(function (resolve) {
      getJson('/api/messaging/users')
        .then(function (data) {
          if (data.success) {
            updateUsersDropdown(data.data);
            resolve(data.data);
          } else {
            console.error('Error loading users:', data.error);
            updateUsersDropdown({});
            resolve({});
          }
        })
        .catch(function (error) {
          console.error('Network error loading users:', error);
          updateUsersDropdown({});
          resolve({});
        });
    });
  }

  function updateFullMessagesList(messages) {
    var container = document.getElementById('inbox-messages');
    if (!container) { return; }

    if (!messages || messages.length === 0) {
      container.innerHTML = ''
        + '<div class="text-center py-4">'
        + '<i class="material-icons text-muted" style="font-size: 48px;">mail_outline</i>'
        + '<p class="text-muted mt-2">Belum ada pesan</p>'
        + '</div>';
      return;
    }

    container.innerHTML = messages.map(function (msg) {
      var id = parseInt(msg.id, 10) || 0;
      var senderId = (msg.sender_id === null || msg.sender_id === undefined) ? 'null' : (parseInt(msg.sender_id, 10) || 'null');
      var subject = escapeHtml(msg.subject);
      var senderName = escapeHtml(msg.sender_name);
      var content = escapeHtml(msg.content);

      return ''
        + '<div class="card mb-2 ' + (!msg.is_read ? 'border-primary' : '') + '" id="message-' + id + '">'
        + '<div class="card-body">'
        + '<div class="d-flex justify-content-between align-items-start">'
        + '<div class="flex-grow-1">'
        + '<h6 class="card-title ' + (!msg.is_read ? 'fw-bold' : '') + '">' + subject + '</h6>'
        + '<p class="card-text small text-muted">'
        + '<i class="material-icons align-middle me-1" style="font-size: 14px;">person</i>'
        + 'Dari: ' + senderName
        + '</p>'
        + '<div class="message-content" style="max-height: 100px; overflow: hidden;" id="content-' + id + '">'
        + '<p class="card-text">' + content + '</p>'
        + '</div>'
        + '<small class="text-muted">'
        + '<i class="material-icons align-middle me-1" style="font-size: 12px;">schedule</i> '
        + escapeHtml(formatTime(msg.created_at))
        + '</small>'
        + '</div>'
        + '<div class="ms-2">'
        + (!msg.is_read ? '<span class="badge bg-primary">Baru</span>' : '')
        + '</div>'
        + '</div>'
        + '<div class="mt-3 d-flex gap-2 flex-wrap">'
        + (!msg.is_read
            ? '<button class="btn btn-sm btn-outline-primary" onclick="markMessageRead(' + id + ')"><i class="material-icons align-middle me-1" style="font-size: 14px;">done</i>Tandai Dibaca</button>'
            : '')
        + '<button class="btn btn-sm btn-outline-success" onclick="showFullMessage(' + id + ')"><i class="material-icons align-middle me-1" style="font-size: 14px;">visibility</i>Lihat Lengkap</button>'
        + '<button class="btn btn-sm btn-success" onclick="replyToMessageDirect(' + id + ', ' + senderId + ', \'' + jsString(msg.sender_name) + '\', \'' + jsString(msg.subject) + '\', \'' + jsString(msg.content) + '\', \'' + jsString(msg.created_at) + '\')"><i class="material-icons align-middle me-1" style="font-size: 14px;">reply</i>Balas</button>'
        + '</div>'
        + '<div class="collapse mt-3" id="fullMessage-' + id + '">'
        + '<div class="border-top pt-3">'
        + '<h6>Isi Pesan Lengkap:</h6>'
        + '<div class="p-3 bg-light rounded">'
        + '<p class="mb-0">' + content + '</p>'
        + '</div>'
        + '</div>'
        + '</div>'
        + '</div>'
        + '</div>';
    }).join('');
  }

  function updateUsersDropdown(users) {
    var select = document.getElementById('recipientSelect');
    if (!select) { return; }

    window.simfoniUsers = users;

    function optgroup(label) {
      return '<optgroup label="' + escapeHtml(label) + '">';
    }
    function option(value, label) {
      return '<option value="' + escapeHtml(value) + '">' + escapeHtml(label) + '</option>';
    }

    var html = option('', 'Pilih penerima...');

    if (!users || Object.keys(users).length === 0) {
      html += option('1', 'Admin Sistem');
      html += option('2', 'Penanggung Jawab UK');
      html += option('3', 'Auditor');
      select.innerHTML = html;
      return;
    }

    var totalUsers = 0;

    // Pesan Personal (semua user)
    if (users.personal && users.personal.length > 0) {
      html += optgroup('💌 Pesan Personal (Semua User)');
      users.personal.forEach(function (user) {
        html += option(user.id, '📤 ' + user.nama_lengkap + ' (' + (user.role_name || user.username) + ')');
        totalUsers++;
      });
      html += '</optgroup>';
    }

    // Pesan berdasarkan role
    if (users.role_based) {
      html += optgroup('👥 Pesan Berdasarkan Role');
      var rb = users.role_based;

      if (rb.admins && rb.admins.length > 0) {
        html += optgroup('🔧 Admin');
        rb.admins.forEach(function (user) {
          html += option(user.id, '🔧 ' + user.nama_lengkap + ' (' + user.username + ')');
          totalUsers++;
        });
        html += '</optgroup>';
      }

      if (rb.auditors && rb.auditors.length > 0) {
        html += optgroup('🔍 Auditor');
        rb.auditors.forEach(function (user) {
          html += option(user.id, '🔍 ' + user.nama_lengkap + ' (' + user.username + ')');
          totalUsers++;
        });
        html += '</optgroup>';
      }

      if (rb.pj_uk && rb.pj_uk.length > 0) {
        html += optgroup('📁 Penanggungjawab UK');
        rb.pj_uk.forEach(function (user) {
          html += option(user.id, '📁 ' + user.nama_lengkap + ' (' + user.username + ')');
          totalUsers++;
        });
        html += '</optgroup>';
      }

      if (rb.pj_up && rb.pj_up.length > 0) {
        html += optgroup('📋 Penanggungjawab UP');
        rb.pj_up.forEach(function (user) {
          html += option(user.id, '📋 ' + user.nama_lengkap + ' (' + user.username + ')');
          totalUsers++;
        });
        html += '</optgroup>';
      }

      if (rb.opd_staff && rb.opd_staff.length > 0) {
        html += optgroup('🏢 Staff OPD Tugas');
        rb.opd_staff.forEach(function (user) {
          var icon = user.role_category === 'PJ UK' ? '📁' : '📋';
          html += option(user.id, icon + ' ' + user.nama_lengkap + ' (' + user.nama_opd + ')');
          totalUsers++;
        });
        html += '</optgroup>';
      }

      if (rb.pj_up_same_opd && rb.pj_up_same_opd.length > 0) {
        html += optgroup('📋 PJ UP - OPD Yang Sama');
        rb.pj_up_same_opd.forEach(function (user) {
          html += option(user.id, '📋 ' + user.nama_lengkap + ' (' + user.nama_opd + ')');
          totalUsers++;
        });
        html += '</optgroup>';
      }

      if (rb.pj_uk_same_opd && rb.pj_uk_same_opd.length > 0) {
        html += optgroup('📁 PJ UK - OPD Yang Sama');
        rb.pj_uk_same_opd.forEach(function (user) {
          html += option(user.id, '📁 ' + user.nama_lengkap + ' (' + user.nama_opd + ')');
          totalUsers++;
        });
        html += '</optgroup>';
      }

      html += '</optgroup>';
    }

    select.innerHTML = html;
    console.log('Users dropdown updated with ' + totalUsers + ' recipients organized by category');
  }

  // ---------------------------------------------------------------------------
  // Format waktu relatif ("x menit lalu")
  // ---------------------------------------------------------------------------
  function formatTime(timestamp) {
    var date = new Date(timestamp);
    var now = new Date();
    var diff = now - date;
    var minutes = Math.floor(diff / 60000);

    if (minutes < 1) { return 'Baru saja'; }
    if (minutes < 60) { return minutes + ' menit lalu'; }
    if (minutes < 1440) { return Math.floor(minutes / 60) + ' jam lalu'; }
    return date.toLocaleDateString('id-ID');
  }

  // ---------------------------------------------------------------------------
  // Form tulis pesan & balas
  // ---------------------------------------------------------------------------
  function setupMessageForm() {
    var form = document.getElementById('composeMessageForm');
    if (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        sendMessage();
      });
    }

    var inboxTab = document.getElementById('inbox-tab');
    var composeTab = document.getElementById('compose-tab');

    if (inboxTab) {
      inboxTab.addEventListener('click', function () {
        if (!document.getElementById('reply-indicator')) { return; }
        setTimeout(function () { clearReplyMode(); }, 100);
      });
    }

    if (composeTab) {
      composeTab.addEventListener('click', function () {
        loadUsersList();
      });
    }
  }

  function showFullMessage(messageId) {
    var fullMessageDiv = document.getElementById('fullMessage-' + messageId);
    if (fullMessageDiv && window.bootstrap) {
      // eslint-disable-next-line no-new
      new window.bootstrap.Collapse(fullMessageDiv, { toggle: true });
    }
  }

  function replyToMessageDirect(messageId, senderId, senderName, originalSubject, originalContent, createdAt) {
    var composeTab = document.getElementById('compose-tab');
    if (composeTab) { composeTab.click(); }

    loadUsersList().then(function () {
      var decodedSenderName = decodeHtmlEntities(senderName);
      var decodedSubject = decodeHtmlEntities(originalSubject);
      var decodedContent = decodeHtmlEntities(originalContent);

      var messageData = {
        id: messageId,
        sender_id: senderId,
        subject: decodedSubject,
        content: decodedContent,
        created_at: createdAt
      };

      fillReplyForm(messageData, decodedSenderName, decodedSubject);
    }).catch(function (error) {
      console.error('Error loading users for reply:', error);
      var messageData = {
        id: messageId,
        sender_id: senderId,
        subject: decodeHtmlEntities(originalSubject),
        content: decodeHtmlEntities(originalContent),
        created_at: createdAt
      };
      fillReplyForm(messageData, decodeHtmlEntities(senderName), decodeHtmlEntities(originalSubject));
    });
  }

  function replyToMessage(messageId, senderName, originalSubject) {
    var composeTab = document.getElementById('compose-tab');
    if (composeTab) { composeTab.click(); }

    // Muat daftar user lalu cari detail pesan dari daftar pesan (tanpa endpoint terpisah).
    loadUsersList().then(function () {
      getJson('/api/messaging/messages')
        .then(function (data) {
          var found = null;
          if (data.success && data.data) {
            for (var i = 0; i < data.data.length; i++) {
              if (parseInt(data.data[i].id, 10) === parseInt(messageId, 10)) {
                found = data.data[i];
                break;
              }
            }
          }
          if (found) {
            fillReplyForm({
              id: found.id,
              sender_id: found.sender_id,
              subject: decodeHtmlEntities(found.subject),
              content: decodeHtmlEntities(found.content),
              created_at: found.created_at
            }, decodeHtmlEntities(found.sender_name || senderName), decodeHtmlEntities(originalSubject));
          } else {
            fillReplyFormWithSenderSearch(senderName, originalSubject);
          }
        })
        .catch(function (error) {
          console.error('Error getting message details:', error);
          fillReplyFormWithSenderSearch(senderName, originalSubject);
        });
    });
  }

  function fillReplyForm(messageData, senderName, originalSubject) {
    var composeContainer = document.getElementById('compose');
    if (composeContainer) { composeContainer.classList.add('compose-reply-mode'); }

    var recipientSelect = document.getElementById('recipientSelect');
    if (recipientSelect && messageData.sender_id) {
      var senderOption = recipientSelect.querySelector('option[value="' + messageData.sender_id + '"]');
      if (senderOption) {
        recipientSelect.value = messageData.sender_id;
      } else {
        var newOption = document.createElement('option');
        newOption.value = messageData.sender_id;
        // textContent aman dari XSS (bukan innerHTML).
        newOption.textContent = '💌 ' + senderName + ' (Reply)';
        newOption.selected = true;
        if (recipientSelect.children.length > 0) {
          recipientSelect.insertBefore(newOption, recipientSelect.children[1] || null);
        } else {
          recipientSelect.appendChild(newOption);
        }
      }
    }

    var subjectField = document.getElementById('messageSubject');
    if (subjectField) {
      var decodedSubject = decodeHtmlEntities(originalSubject);
      subjectField.value = decodedSubject.indexOf('Re: ') === 0 ? decodedSubject : 'Re: ' + decodedSubject;
    }

    var contentField = document.getElementById('messageContent');
    if (contentField) {
      var decodedContent = decodeHtmlEntities(messageData.content);
      contentField.value = '\n\n\n--- Pesan Asli ---\n'
        + 'Dari: ' + senderName + '\n'
        + 'Subjek: ' + decodeHtmlEntities(originalSubject) + '\n'
        + 'Tanggal: ' + formatTime(messageData.created_at) + '\n\n'
        + decodedContent;
      contentField.focus();
      contentField.setSelectionRange(0, 0);
    }

    addReplyIndicator(senderName, originalSubject);
    showToast('💬 Membalas pesan dari ' + senderName, 'info');
  }

  function fillReplyFormWithSenderSearch(senderName, originalSubject) {
    var composeContainer = document.getElementById('compose');
    if (composeContainer) { composeContainer.classList.add('compose-reply-mode'); }

    var recipientSelect = document.getElementById('recipientSelect');
    if (recipientSelect) {
      var options = recipientSelect.querySelectorAll('option');
      var foundSender = false;
      for (var i = 0; i < options.length; i++) {
        if (options[i].textContent.indexOf(senderName) !== -1) {
          options[i].selected = true;
          foundSender = true;
          break;
        }
      }
      if (!foundSender) {
        var newOption = document.createElement('option');
        newOption.value = 'unknown';
        newOption.textContent = senderName + ' (Manual Selection Required)';
        newOption.selected = true;
        recipientSelect.appendChild(newOption);
        showToast('⚠️ Mohon pilih ' + senderName + ' dari dropdown penerima', 'warning');
      }
    }

    var subjectField = document.getElementById('messageSubject');
    if (subjectField) {
      subjectField.value = originalSubject.indexOf('Re: ') === 0 ? originalSubject : 'Re: ' + originalSubject;
    }

    var contentField = document.getElementById('messageContent');
    if (contentField) {
      contentField.value = '\n\n\n--- Membalas pesan dari ' + senderName + ' ---\n'
        + 'Subjek: ' + originalSubject + '\n\n';
      contentField.focus();
      contentField.setSelectionRange(0, 0);
    }

    addReplyIndicator(senderName, originalSubject);
    showToast('💬 Membalas pesan dari ' + senderName, 'info');
  }

  function addReplyIndicator(senderName, originalSubject) {
    var existingIndicator = document.getElementById('reply-indicator');
    if (existingIndicator) { existingIndicator.remove(); }

    var composeTab = document.getElementById('compose');
    if (composeTab) {
      var indicator = document.createElement('div');
      indicator.id = 'reply-indicator';
      indicator.className = 'alert alert-info alert-dismissible fade show mb-3';
      indicator.innerHTML = ''
        + '<i class="material-icons align-middle me-2">reply</i>'
        + '<strong>Mode Balas:</strong> Membalas pesan dari <strong>' + escapeHtml(senderName) + '</strong>'
        + '<br><small>Subjek: ' + escapeHtml(originalSubject) + '</small>'
        + '<button type="button" class="btn-close" onclick="clearReplyMode()"></button>';
      composeTab.insertBefore(indicator, composeTab.firstChild);
    }
  }

  function clearReplyMode() {
    var composeContainer = document.getElementById('compose');
    if (composeContainer) { composeContainer.classList.remove('compose-reply-mode'); }

    var indicator = document.getElementById('reply-indicator');
    if (indicator) { indicator.remove(); }

    var form = document.getElementById('composeMessageForm');
    if (form) { form.reset(); }
  }

  function sendMessage() {
    var recipient = document.getElementById('recipientSelect').value;
    var subject = document.getElementById('messageSubject').value;
    var content = document.getElementById('messageContent').value;

    if (!recipient || !subject || !content) {
      showToast('Mohon lengkapi semua field', 'warning');
      return;
    }

    var submitBtn = document.querySelector('#composeMessageForm button[type="submit"]');
    var originalText = submitBtn ? submitBtn.innerHTML : '';
    if (submitBtn) {
      submitBtn.innerHTML = '<i class="material-icons align-middle me-1">hourglass_empty</i>Mengirim...';
      submitBtn.disabled = true;
    }

    var formData = new FormData();
    formData.append('recipient_id', recipient);
    formData.append('subject', subject);
    formData.append('content', content);

    postForm('/api/messaging/send', formData)
      .then(function (data) {
        if (data.success) {
          showToast('✅ Pesan berhasil dikirim', 'success');
          clearReplyMode();
          var inboxTab = document.getElementById('inbox-tab');
          if (inboxTab) { inboxTab.click(); }
          loadMessages();
          loadFullMessages();
          updateCounts();
        } else {
          showToast('❌ Gagal mengirim pesan: ' + (data.error || 'Unknown error'), 'danger');
        }
      })
      .catch(function (error) {
        console.error('Error sending message:', error);
        showToast('❌ Terjadi kesalahan saat mengirim pesan', 'danger');
      })
      .finally(function () {
        if (submitBtn) {
          submitBtn.innerHTML = originalText;
          submitBtn.disabled = false;
        }
      });
  }

  // ---------------------------------------------------------------------------
  // Toast sederhana
  // ---------------------------------------------------------------------------
  function showToast(message, type) {
    type = type || 'info';
    var toast = document.createElement('div');
    toast.className = 'alert alert-' + (type === 'error' ? 'danger' : type) + ' alert-dismissible fade show';
    toast.style.position = 'fixed';
    toast.style.top = '20px';
    toast.style.right = '20px';
    toast.style.zIndex = '9999';
    toast.style.minWidth = '300px';
    // message hanya berasal dari pesan sistem internal; escape demi keamanan.
    toast.innerHTML = escapeHtml(message)
      + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';

    document.body.appendChild(toast);

    setTimeout(function () {
      if (toast.parentNode) { toast.remove(); }
    }, 5000);
  }

  // ---------------------------------------------------------------------------
  // Ekspos fungsi yang dipanggil dari atribut onclick di markup.
  // ---------------------------------------------------------------------------
  window.loadNotifications = loadNotifications;
  window.loadMessages = loadMessages;
  window.markNotificationRead = markNotificationRead;
  window.markAllNotificationsRead = markAllNotificationsRead;
  window.markMessageRead = markMessageRead;
  window.showQuickReply = showQuickReply;
  window.showMessagesModal = showMessagesModal;
  window.showFullMessage = showFullMessage;
  window.replyToMessage = replyToMessage;
  window.replyToMessageDirect = replyToMessageDirect;
  window.clearReplyMode = clearReplyMode;
  window.sendMessage = sendMessage;
  window.showToast = showToast;
  window.updateCounts = updateCounts;
  window.formatTime = formatTime;

  // ---------------------------------------------------------------------------
  // Inisialisasi
  // ---------------------------------------------------------------------------
  document.addEventListener('DOMContentLoaded', function () {
    if (!S.isAuth) { return; }

    setupMessageForm();

    loadNotifications();
    loadMessages();
    updateCounts();

    // Pembaruan berkala.
    setInterval(function () {
      loadNotifications();
      loadMessages();
      updateCounts();
    }, 30000);

    setInterval(updateCounts, 15000);
  });
})();
