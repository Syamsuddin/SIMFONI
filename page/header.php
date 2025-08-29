<?php
/**
 * SIMFONI - header.php
 * 
 * Head section point untuk aplikasi SIMFONI ARSIP.
 * Handles HTML head, navigation, authentication check, dan responsive layout.
 * 
 * @filename    header.php
 * @description Head section point untuk SIMFONI ARSIP application
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

  require_once __DIR__ . '/../lib/lib.php';
  require_once __DIR__ . '/../lib/config.php'; // Include database connection
  require_once __DIR__ . '/../lib/role_auth.php';
  require_once __DIR__ . '/../lib/user_photo_helper.php'; // Include photo helper

  // Initialize auth system only if database is available
  $auth = null;
  $is_authenticated = false;
  
  if ($db !== null) {
    $auth = new RoleBasedAuth($db);
    $is_authenticated = $auth->isAuthenticated();
    
    // Update activity if user is authenticated (extends session)
    if ($is_authenticated) {
      $auth->updateActivity();
    }
  }
  
  // Check if this is a public page
  $current_page = basename($_SERVER['PHP_SELF']);
  $public_pages = ['login.php'];
  $is_public_page = in_array($current_page, $public_pages);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="Sistem Informasi Monitoring dan Evaluasi Kearsipan - Kabupaten HSS"/>
  <meta name="author" content="Diskominfo HSS"/>
  <title>SIMFONI ARSIP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous"/>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
  <!-- <link rel="icon" href="./img/favicon.ico" type="image/x-icon"/> -->
  <link href="./inc/css/simfoni.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <!-- Messaging System Styles -->
  <style>
    .notification-item, .message-item {
      border-bottom: 1px solid #eee;
      padding: 8px 12px;
      cursor: pointer;
      transition: background-color 0.2s;
    }
    .notification-item:hover, .message-item:hover {
      background-color: #f8f9fa;
    }
    .notification-item.unread, .message-item.unread {
      background-color: #e3f2fd;
      font-weight: 500;
      border-left: 3px solid #2196f3;
    }
    .notification-time, .message-time {
      font-size: 11px;
      color: #666;
    }
    .notification-title, .message-subject {
      font-size: 13px;
      font-weight: 500;
      margin-bottom: 2px;
    }
    .notification-content, .message-preview {
      font-size: 12px;
      color: #666;
      margin-bottom: 4px;
    }
    .badge-pulse {
      animation: pulse 2s infinite;
    }
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.1); }
      100% { transform: scale(1); }
    }
    
    /* Message card improvements */
    .message-content {
      line-height: 1.4;
    }
    .card.border-primary {
      border-left-width: 4px !important;
    }
    
    /* Reply form highlighting */
    .compose-reply-mode {
      background-color: #f0f8ff;
      border: 1px solid #b3d9ff;
      border-radius: 8px;
      padding: 15px;
    }
    
    /* Avatar and Profile Photo Styling for Messages */
    .user-avatar {
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .user-avatar-small {
      width: 32px;
      height: 32px;
      flex-shrink: 0;
    }
    
    .user-avatar-medium {
      width: 40px;
      height: 40px;
      flex-shrink: 0;
    }
    
    .user-avatar-placeholder {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      font-size: 14px;
    }
    
    .message-sender-avatar {
      margin-right: 8px;
    }
    
    /* Message item layout improvements */
    .message-item {
      display: flex;
      align-items: flex-start;
      gap: 8px;
      padding: 10px 12px;
    }
    
    .message-item-content {
      flex: 1;
      min-width: 0;
    }
    
    /* Ensure dropdown stays properly sized */
    .dropdown-menu {
      max-width: 320px;
    }
    
    /* Message subject truncation for small spaces */
    .message-subject {
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
      max-width: 100%;
    }
    
    /* Action buttons */
    .btn-sm .material-icons {
      font-size: 14px !important;
      vertical-align: middle;
    }
    
    /* Modal improvements */
    .modal-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }
    .modal-header .btn-close {
      filter: invert(1);
    }
    
    /* Tab styling */
    .nav-tabs .nav-link {
      border: none;
      color: #666;
    }
    .nav-tabs .nav-link.active {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border-radius: 5px;
    }
    .nav-tabs .nav-link:hover {
      border: none;
      background-color: #f8f9fa;
    }
  </style>

</head>
<body>
  <div class="wrapper">
    <header>
      <div class="bg-white shadow-sm">
        <img src="./img/header.jpg" class="header-image img-fluid" alt="Header SIMFONI ARSIP"/>
      </div>

      <!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <!-- MENU DINAMIS BERDASARKAN STATUS AUTHENTICATION -->
      <ul class="navbar-nav me-auto">
        <?php echo renderMenu($db, 'left', 1, $is_authenticated); ?>
      </ul>
      <ul class="navbar-nav ms-auto">
        <?php if ($is_authenticated): ?>
          <!-- Messages Icon -->
          <li class="nav-item dropdown me-2">
            <a class="nav-link position-relative" href="#" id="messagesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Pesan" onclick="loadMessages()">
              <i class="material-icons text-warning" style="font-size: 20px;">mail</i>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="message-count" style="font-size: 10px; display: none;">
                0
              </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="messagesDropdown" style="width: 320px; max-height: 400px;">
              <li><h6 class="dropdown-header">Pesan Terbaru</h6></li>
              <li><hr class="dropdown-divider"></li>
              <div id="messages-list" style="max-height: 300px; overflow-y: auto;">
                <li><span class="dropdown-item-text text-muted">Loading...</span></li>
              </div>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-center small" href="#" onclick="showMessagesModal(); return false;">Lihat Semua Pesan</a></li>
            </ul>
          </li>

          <!-- Notifications Icon -->
          <li class="nav-item dropdown me-2">
            <a class="nav-link position-relative" href="#" id="notificationsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi" onclick="loadNotifications()">
              <i class="material-icons text-info" style="font-size: 20px;">notifications</i>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="notification-count" style="font-size: 10px; display: none;">
                0
              </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown" style="width: 320px; max-height: 400px;">
              <li><h6 class="dropdown-header">Notifikasi Terbaru</h6></li>
              <li><hr class="dropdown-divider"></li>
              <div id="notifications-list" style="max-height: 300px; overflow-y: auto;">
                <li><span class="dropdown-item-text text-muted">Loading...</span></li>
              </div>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-center small" href="#" onclick="markAllNotificationsRead(); return false;">Tandai Semua Dibaca</a></li>
            </ul>
          </li>
        <?php endif; ?>
        
        <?php echo renderMenu($db, 'right', 1, $is_authenticated); ?>
      </ul>
      <span class="navbar-text text-white ms-3 d-none d-lg-block" style="font-size: 0.97rem;">
        <?php if ($is_authenticated && $auth): ?>
          <?php 
          $user_context = $auth->getCurrentUserContext(); 
          $nama_lengkap = $user_context['nama_lengkap'] ?? 'Unknown';
          $nama_display = strlen($nama_lengkap) > 24 ? substr($nama_lengkap, 0, 24) . '...' : $nama_lengkap;
          
          // Get user photo
          $photo_profile = null;
          try {
            if ($db !== null) {
              $stmt = $db->prepare("SELECT photo_profile FROM users WHERE username = ?");
              $stmt->execute([$_SESSION['username']]);
              $user_photo = $stmt->fetch(PDO::FETCH_ASSOC);
              $photo_profile = $user_photo['photo_profile'] ?? null;
            }
          } catch (Exception $e) {
            // If error, just use default icon
          }
          ?>
          <?php if ($photo_profile && file_exists(__DIR__ . '/../uploads/profile_photos/' . $photo_profile)): ?>
            <img src="uploads/profile_photos/<?= htmlspecialchars($photo_profile) ?>" 
                 style="width: 24px; height: 24px; border-radius: 50%; object-fit: cover; margin-right: 8px; border: 2px solid #fff;" 
                 alt="Profile">
          <?php else: ?>
            <i class="bi bi-person-circle me-1"></i>
          <?php endif; ?>
          User: <?= htmlspecialchars($nama_display) ?> | 
          <span id="session-info" class="me-2">
            <i class="bi bi-clock me-1"></i>
            <span id="session-countdown"></span>
          </span> |
        <?php else: ?>
          <i class="bi bi-person me-1"></i>User: - | 
        <?php endif; ?>
        <span id="tanggal-jam-indo"></span>
      </span>
    </div>
  </div>
</nav>


    </header>
    <!-- END HEADER -->

    <!-- Messages Modal -->
    <?php if ($is_authenticated): ?>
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
                    <p class="mt-2">Loading messages...</p>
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
                      <strong>📬 Aturan Pengiriman Pesan:</strong>
                      <ul class="mb-0 mt-1">
                        <li><strong>💌 Personal:</strong> Semua user dapat saling mengirim pesan personal</li>
                        <li><strong>👥 Role:</strong> Pengiriman berdasarkan hierarki dan assignment OPD</li>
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
                    <input type="text" class="form-control" id="messageSubject" required>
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
    <?php endif; ?>

<script>
function updateTanggalJamIndo() {
    const hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const bulan = [
        'Januari','Februari','Maret','April','Mei','Juni',
        'Juli','Agustus','September','Oktober','November','Desember'
    ];
    const now = new Date();
    // WITA = UTC+8
    let utc = now.getTime() + (now.getTimezoneOffset() * 60000);
    let wita = new Date(utc + (8 * 3600000));
    const h = hari[wita.getDay()];
    const t = wita.getDate();
    const b = bulan[wita.getMonth()];
    const y = wita.getFullYear();
    const jam = wita.toLocaleTimeString('id-ID', { hour12: false });
    document.getElementById('tanggal-jam-indo').textContent =
        `${h}, ${t} ${b} ${y} - ${jam} WITA`;
}

// SIMFONI Messaging System JavaScript
function loadNotifications() {
    <?php if ($is_authenticated): ?>
    fetch('/simfoni/lib/messaging_api.php?action=get_notifications')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateNotificationsList(data.data);
            }
        })
        .catch(error => console.error('Error loading notifications:', error));
    <?php endif; ?>
}

function loadMessages() {
    <?php if ($is_authenticated): ?>
    fetch('/simfoni/lib/messaging_api.php?action=get_messages')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateMessagesList(data.data);
            }
        })
        .catch(error => console.error('Error loading messages:', error));
    <?php endif; ?>
}

function updateNotificationsList(notifications) {
    const container = document.getElementById('notifications-list');
    if (!container) return;
    
    if (notifications.length === 0) {
        container.innerHTML = '<li><span class="dropdown-item-text text-muted">Tidak ada notifikasi</span></li>';
        return;
    }
    
    container.innerHTML = notifications.map(notif => `
        <li class="notification-item ${!notif.is_read ? 'unread' : ''}" onclick="markNotificationRead(${notif.id})">
            <div class="notification-title">${notif.title}</div>
            <div class="notification-content">${notif.content || ''}</div>
            <div class="notification-time">${formatTime(notif.created_at)}</div>
        </li>
    `).join('');
}

function updateMessagesList(messages) {
    const container = document.getElementById('messages-list');
    if (!container) return;
    
    if (messages.length === 0) {
        container.innerHTML = '<li><span class="dropdown-item-text text-muted">Tidak ada pesan</span></li>';
        return;
    }
    
    container.innerHTML = messages.map(msg => {
        const avatarHtml = msg.sender_photo 
            ? `<img src="uploads/profile_photos/${msg.sender_photo}" class="message-sender-avatar user-avatar user-avatar-small" alt="${msg.sender_name}">`
            : `<div class="message-sender-avatar user-avatar user-avatar-small user-avatar-placeholder">${msg.sender_name.charAt(0).toUpperCase()}</div>`;
            
        return `
            <li class="message-item ${!msg.is_read ? 'unread' : ''}" onclick="markMessageRead(${msg.id}); showQuickReply(${msg.id}, '${msg.sender_name}', '${msg.subject}')">
                ${avatarHtml}
                <div class="message-item-content">
                    <div class="message-subject">${msg.subject}</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">${msg.sender_name}</small>
                        <small class="message-time text-muted">${formatTime(msg.created_at)}</small>
                    </div>
                    ${!msg.is_read ? '<span class="badge bg-primary badge-sm mt-1">Baru</span>' : ''}
                </div>
            </li>
        `;
    }).join('');
}

// Quick reply from dropdown
function showQuickReply(messageId, senderName, subject) {
    // Close dropdown
    const dropdown = bootstrap.Dropdown.getInstance(document.getElementById('messagesDropdown'));
    if (dropdown) {
        dropdown.hide();
    }
    
    // Show modal and setup reply
    setTimeout(() => {
        showMessagesModal();
        setTimeout(() => {
            replyToMessage(messageId, senderName, subject);
        }, 500);
    }, 300);
}

function updateCounts() {
    <?php if ($is_authenticated): ?>
    // Update notification count
    fetch('/simfoni/lib/messaging_api.php?action=get_notification_count')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const badge = document.getElementById('notification-count');
                if (badge) {
                    if (data.count > 0) {
                        badge.textContent = data.count;
                        badge.style.display = 'inline';
                        badge.classList.add('badge-pulse');
                    } else {
                        badge.style.display = 'none';
                        badge.classList.remove('badge-pulse');
                    }
                }
            }
        });

    // Update message count
    fetch('/simfoni/lib/messaging_api.php?action=get_message_count')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const badge = document.getElementById('message-count');
                if (badge) {
                    if (data.count > 0) {
                        badge.textContent = data.count;
                        badge.style.display = 'inline';
                        badge.classList.add('badge-pulse');
                    } else {
                        badge.style.display = 'none';
                        badge.classList.remove('badge-pulse');
                    }
                }
            }
        });
    <?php endif; ?>
}

function markNotificationRead(id) {
    const formData = new FormData();
    formData.append('action', 'mark_notification_read');
    formData.append('notification_id', id);
    
    fetch('/simfoni/lib/messaging_api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadNotifications();
            updateCounts();
        }
    });
}

function markMessageRead(id) {
    const formData = new FormData();
    formData.append('action', 'mark_message_read');
    formData.append('message_id', id);
    
    fetch('/simfoni/lib/messaging_api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadMessages();
            updateCounts();
        }
    });
}

function showMessagesModal() {
    const modal = new bootstrap.Modal(document.getElementById('messagesModal'));
    modal.show();
    
    // Load full messages for modal
    loadFullMessages();
    loadUsersList();
}

function loadFullMessages() {
    <?php if ($is_authenticated): ?>
    fetch('/simfoni/lib/messaging_api.php?action=get_messages')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateFullMessagesList(data.data);
            }
        })
        .catch(error => console.error('Error loading full messages:', error));
    <?php endif; ?>
}

function loadUsersList() {
    <?php if ($is_authenticated): ?>
    return new Promise((resolve, reject) => {
        // Load users for recipient dropdown with role-based filtering
        fetch('/simfoni/lib/messaging_api.php?action=get_users')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('📊 Role-based users loaded:', data.data);
                    updateUsersDropdown(data.data);
                    resolve(data.data);
                } else {
                    console.error('❌ Error loading users:', data.error);
                    // Fallback - populate with empty structure
                    updateUsersDropdown({});
                    resolve({});
                }
            })
            .catch(error => {
                console.error('❌ Network error loading users:', error);
                // Fallback - populate with empty structure
                updateUsersDropdown({});
                resolve({});
            });
    });
    <?php else: ?>
    return Promise.resolve([]);
    <?php endif; ?>
}

function updateFullMessagesList(messages) {
    const container = document.getElementById('inbox-messages');
    if (!container) return;
    
    if (messages.length === 0) {
        container.innerHTML = `
            <div class="text-center py-4">
                <i class="material-icons text-muted" style="font-size: 48px;">mail_outline</i>
                <p class="text-muted mt-2">Belum ada pesan</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = messages.map(msg => `
        <div class="card mb-2 ${!msg.is_read ? 'border-primary' : ''}" id="message-${msg.id}">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <h6 class="card-title ${!msg.is_read ? 'fw-bold' : ''}">${msg.subject}</h6>
                        <p class="card-text small text-muted">
                            <i class="material-icons align-middle me-1" style="font-size: 14px;">person</i>
                            Dari: ${msg.sender_name}
                        </p>
                        <div class="message-content" style="max-height: 100px; overflow: hidden;" id="content-${msg.id}">
                            <p class="card-text">${msg.content}</p>
                        </div>
                        <small class="text-muted">
                            <i class="material-icons align-middle me-1" style="font-size: 12px;">schedule</i>
                            ${formatTime(msg.created_at)}
                        </small>
                    </div>
                    <div class="ms-2">
                        ${!msg.is_read ? '<span class="badge bg-primary">Baru</span>' : ''}
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="mt-3 d-flex gap-2 flex-wrap">
                    ${!msg.is_read ? `<button class="btn btn-sm btn-outline-primary" onclick="markMessageRead(${msg.id})">
                        <i class="material-icons align-middle me-1" style="font-size: 14px;">done</i>Tandai Dibaca
                    </button>` : ''}
                    
                    <button class="btn btn-sm btn-outline-success" onclick="showFullMessage(${msg.id})">
                        <i class="material-icons align-middle me-1" style="font-size: 14px;">visibility</i>Lihat Lengkap
                    </button>
                    
                    <button class="btn btn-sm btn-success" onclick="replyToMessageDirect(${msg.id}, ${msg.sender_id || 'null'}, '${escapeHtml(msg.sender_name)}', '${escapeHtml(msg.subject)}', '${escapeHtml(msg.content)}', '${msg.created_at}')">
                        <i class="material-icons align-middle me-1" style="font-size: 14px;">reply</i>Balas
                    </button>>
                        <i class="material-icons align-middle me-1" style="font-size: 14px;">reply</i>Balas
                    </button>
                </div>
                
                <!-- Full Message View (Initially Hidden) -->
                <div class="collapse mt-3" id="fullMessage-${msg.id}">
                    <div class="border-top pt-3">
                        <h6>Isi Pesan Lengkap:</h6>
                        <div class="p-3 bg-light rounded">
                            <p class="mb-0">${msg.content}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

function updateUsersDropdown(users) {
    const select = document.getElementById('recipientSelect');
    if (!select) return;
    
    // Store users data globally for reference
    window.simfoniUsers = users;
    
    // Clear existing options except the first one
    select.innerHTML = '<option value="">Pilih penerima...</option>';
    
    if (!users || Object.keys(users).length === 0) {
        // Fallback options
        select.innerHTML += `
            <option value="1">Admin Sistem</option>
            <option value="2">Penanggung Jawab UK</option>
            <option value="3">Auditor</option>
        `;
        return;
    }
    
    let totalUsers = 0;
    
    // Add Personal Messaging Section
    if (users.personal && users.personal.length > 0) {
        select.innerHTML += '<optgroup label="💌 Pesan Personal (Semua User)">';
        users.personal.forEach(user => {
            select.innerHTML += `<option value="${user.id}">📤 ${user.nama_lengkap} (${user.role_name || user.username})</option>`;
            totalUsers++;
        });
        select.innerHTML += '</optgroup>';
    }
    
    // Add Role-Based Messaging Section
    if (users.role_based) {
        select.innerHTML += '<optgroup label="👥 Pesan Berdasarkan Role">';
        
        // Admin recipients
        if (users.role_based.admins && users.role_based.admins.length > 0) {
            select.innerHTML += '<optgroup label="🔧 Admin">';
            users.role_based.admins.forEach(user => {
                select.innerHTML += `<option value="${user.id}">🔧 ${user.nama_lengkap} (${user.username})</option>`;
                totalUsers++;
            });
            select.innerHTML += '</optgroup>';
        }
        
        // Auditor recipients
        if (users.role_based.auditors && users.role_based.auditors.length > 0) {
            select.innerHTML += '<optgroup label="🔍 Auditor">';
            users.role_based.auditors.forEach(user => {
                select.innerHTML += `<option value="${user.id}">🔍 ${user.nama_lengkap} (${user.username})</option>`;
                totalUsers++;
            });
            select.innerHTML += '</optgroup>';
        }
        
        // PJ UK recipients
        if (users.role_based.pj_uk && users.role_based.pj_uk.length > 0) {
            select.innerHTML += '<optgroup label="📁 Penanggungjawab UK">';
            users.role_based.pj_uk.forEach(user => {
                select.innerHTML += `<option value="${user.id}">📁 ${user.nama_lengkap} (${user.username})</option>`;
                totalUsers++;
            });
            select.innerHTML += '</optgroup>';
        }
        
        // PJ UP recipients
        if (users.role_based.pj_up && users.role_based.pj_up.length > 0) {
            select.innerHTML += '<optgroup label="📋 Penanggungjawab UP">';
            users.role_based.pj_up.forEach(user => {
                select.innerHTML += `<option value="${user.id}">📋 ${user.nama_lengkap} (${user.username})</option>`;
                totalUsers++;
            });
            select.innerHTML += '</optgroup>';
        }
        
        // OPD Staff (for Auditors)
        if (users.role_based.opd_staff && users.role_based.opd_staff.length > 0) {
            select.innerHTML += '<optgroup label="🏢 Staff OPD Tugas">';
            users.role_based.opd_staff.forEach(user => {
                const icon = user.role_category === 'PJ UK' ? '📁' : '📋';
                select.innerHTML += `<option value="${user.id}">${icon} ${user.nama_lengkap} (${user.nama_opd})</option>`;
                totalUsers++;
            });
            select.innerHTML += '</optgroup>';
        }
        
        // Same OPD Staff (for PJ UK/UP)
        if (users.role_based.pj_up_same_opd && users.role_based.pj_up_same_opd.length > 0) {
            select.innerHTML += '<optgroup label="📋 PJ UP - OPD Yang Sama">';
            users.role_based.pj_up_same_opd.forEach(user => {
                select.innerHTML += `<option value="${user.id}">📋 ${user.nama_lengkap} (${user.nama_opd})</option>`;
                totalUsers++;
            });
            select.innerHTML += '</optgroup>';
        }
        
        if (users.role_based.pj_uk_same_opd && users.role_based.pj_uk_same_opd.length > 0) {
            select.innerHTML += '<optgroup label="📁 PJ UK - OPD Yang Sama">';
            users.role_based.pj_uk_same_opd.forEach(user => {
                select.innerHTML += `<option value="${user.id}">📁 ${user.nama_lengkap} (${user.nama_opd})</option>`;
                totalUsers++;
            });
            select.innerHTML += '</optgroup>';
        }
        
        select.innerHTML += '</optgroup>';
    }
    
    console.log(`📋 Users dropdown updated with ${totalUsers} recipients organized by category`);
}

function markAllNotificationsRead() {
    <?php if ($is_authenticated): ?>
    fetch('/simfoni/lib/messaging_api.php', {
        method: 'POST',
        body: new URLSearchParams({
            'action': 'mark_all_notifications_read'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadNotifications();
            updateCounts();
            // Show success message
            showToast('Semua notifikasi telah ditandai sebagai dibaca', 'success');
        }
    })
    .catch(error => console.error('Error marking all notifications read:', error));
    <?php endif; ?>
}

function formatTime(timestamp) {
    const date = new Date(timestamp);
    const now = new Date();
    const diff = now - date;
    const minutes = Math.floor(diff / 60000);
    
    if (minutes < 1) return 'Baru saja';
    if (minutes < 60) return `${minutes} menit lalu`;
    if (minutes < 1440) return `${Math.floor(minutes/60)} jam lalu`;
    return date.toLocaleDateString('id-ID');
}

// Form handling for compose message
function setupMessageForm() {
    const form = document.getElementById('composeMessageForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            sendMessage();
        });
    }
    
    // Setup tab switching handlers
    const inboxTab = document.getElementById('inbox-tab');
    const composeTab = document.getElementById('compose-tab');
    
    if (inboxTab) {
        inboxTab.addEventListener('click', function() {
            // Clear reply mode when switching to inbox
            if (!document.getElementById('reply-indicator')) return;
            setTimeout(() => clearReplyMode(), 100);
        });
    }
    
    if (composeTab) {
        composeTab.addEventListener('click', function() {
            // Load users list when switching to compose tab
            loadUsersList().then(() => {
                console.log('✅ Users loaded for compose tab');
            });
        });
    }
}

// Show full message content
function showFullMessage(messageId) {
    const fullMessageDiv = document.getElementById(`fullMessage-${messageId}`);
    if (fullMessageDiv) {
        const bsCollapse = new bootstrap.Collapse(fullMessageDiv, {
            toggle: true
        });
    }
}

// Reply to message function with direct data
function replyToMessageDirect(messageId, senderId, senderName, originalSubject, originalContent, createdAt) {
    console.log('🔄 Replying directly to message:', {messageId, senderId, senderName, originalSubject});
    
    // Switch to compose tab
    const composeTab = document.getElementById('compose-tab');
    if (composeTab) {
        composeTab.click();
    }
    
    // Load users list first, then fill form directly
    loadUsersList().then(() => {
        // Decode parameters that might contain HTML entities
        const decodedSenderName = decodeHtmlEntities(senderName);
        const decodedSubject = decodeHtmlEntities(originalSubject);
        const decodedContent = decodeHtmlEntities(originalContent);
        
        const messageData = {
            id: messageId,
            sender_id: senderId,
            subject: decodedSubject,
            content: decodedContent,
            created_at: createdAt
        };
        
        // Use direct fill with decoded data
        fillReplyForm(messageData, decodedSenderName, decodedSubject);
    }).catch(error => {
        console.error('Error loading users for reply:', error);
        // Fallback without user loading
        const messageData = {
            id: messageId,
            sender_id: senderId,
            subject: decodeHtmlEntities(originalSubject),
            content: decodeHtmlEntities(originalContent),
            created_at: createdAt
        };
        fillReplyForm(messageData, decodeHtmlEntities(senderName), decodeHtmlEntities(originalSubject));
    });
}

// Reply to message function (fallback method)
function replyToMessage(messageId, senderName, originalSubject) {
    // Switch to compose tab
    const composeTab = document.getElementById('compose-tab');
    if (composeTab) {
        composeTab.click();
    }
    
    // Load users list first, then get message details and fill form
    loadUsersList().then(() => {
        // Get sender ID from original message data
        fetch(`/simfoni/lib/messaging_api.php?action=get_message_details&message_id=${messageId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    fillReplyForm(data.data, senderName, originalSubject);
                } else {
                    // Fallback - try to find sender by name or use basic form
                    fillReplyFormWithSenderSearch(senderName, originalSubject);
                }
            })
            .catch(error => {
                console.error('Error getting message details:', error);
                fillReplyFormWithSenderSearch(senderName, originalSubject);
            });
    });
}

// Function to decode HTML entities
function decodeHtmlEntities(str) {
    if (!str) return '';
    const textArea = document.createElement('textarea');
    textArea.innerHTML = str;
    return textArea.value;
}

// Function to escape HTML for safe display
function escapeHtml(text) {
    if (!text) return '';
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, function(m) { return map[m]; });
}

function fillReplyForm(messageData, senderName, originalSubject) {
    // Add reply mode styling
    const composeContainer = document.getElementById('compose');
    if (composeContainer) {
        composeContainer.classList.add('compose-reply-mode');
    }
    
    // Set recipient - ENSURE sender_id is set as recipient
    const recipientSelect = document.getElementById('recipientSelect');
    if (recipientSelect && messageData.sender_id) {
        // Try to set the sender as recipient in the existing dropdown
        const senderOption = recipientSelect.querySelector(`option[value="${messageData.sender_id}"]`);
        if (senderOption) {
            recipientSelect.value = messageData.sender_id;
            console.log(`✅ Recipient set to: ${senderName} (ID: ${messageData.sender_id})`);
        } else {
            // If option doesn't exist, add it manually as personal message
            const newOption = document.createElement('option');
            newOption.value = messageData.sender_id;
            newOption.textContent = `💌 ${senderName} (Reply)`;
            newOption.selected = true;
            
            // Insert after "Pilih penerima..." option
            if (recipientSelect.children.length > 0) {
                recipientSelect.insertBefore(newOption, recipientSelect.children[1] || null);
            } else {
                recipientSelect.appendChild(newOption);
            }
            console.log(`✅ Added and selected recipient: ${senderName} (ID: ${messageData.sender_id})`);
        }
    }
    
    // Set subject with "Re: " prefix
    const subjectField = document.getElementById('messageSubject');
    if (subjectField) {
        const decodedSubject = decodeHtmlEntities(originalSubject);
        const replySubject = decodedSubject.startsWith('Re: ') ? decodedSubject : `Re: ${decodedSubject}`;
        subjectField.value = replySubject;
    }
    
    // Set content with quote
    const contentField = document.getElementById('messageContent');
    if (contentField) {
        const decodedContent = decodeHtmlEntities(messageData.content);
        const quotedContent = `



--- Pesan Asli ---
Dari: ${senderName}
Subjek: ${decodeHtmlEntities(originalSubject)}
Tanggal: ${formatTime(messageData.created_at)}

${decodedContent}`;
        contentField.value = quotedContent;
        // Focus at the beginning for user to type reply
        contentField.focus();
        contentField.setSelectionRange(0, 0);
    }
    
    // Add reply indicator
    addReplyIndicator(senderName, originalSubject);
    
    // Show success message
    showToast(`💬 Membalas pesan dari ${senderName}`, 'info');
}

function fillReplyFormWithSenderSearch(senderName, originalSubject) {
    // Add reply mode styling
    const composeContainer = document.getElementById('compose');
    if (composeContainer) {
        composeContainer.classList.add('compose-reply-mode');
    }
    
    // Try to find sender in dropdown by name
    const recipientSelect = document.getElementById('recipientSelect');
    if (recipientSelect) {
        // Look for sender by name in existing options
        const options = recipientSelect.querySelectorAll('option');
        let foundSender = false;
        
        for (let option of options) {
            if (option.textContent.includes(senderName)) {
                option.selected = true;
                foundSender = true;
                console.log(`✅ Found and selected sender by name: ${senderName}`);
                break;
            }
        }
        
        if (!foundSender) {
            // Add sender as new option (fallback)
            const newOption = document.createElement('option');
            newOption.value = 'unknown';
            newOption.textContent = `${senderName} (Manual Selection Required)`;
            newOption.selected = true;
            recipientSelect.appendChild(newOption);
            console.log(`⚠️ Added fallback option for: ${senderName}`);
            showToast(`⚠️ Mohon pilih ${senderName} dari dropdown penerima`, 'warning');
        }
    }
    
    // Set subject with "Re: " prefix
    const subjectField = document.getElementById('messageSubject');
    if (subjectField) {
        const replySubject = originalSubject.startsWith('Re: ') ? originalSubject : `Re: ${originalSubject}`;
        subjectField.value = replySubject;
    }
    
    // Set basic content
    const contentField = document.getElementById('messageContent');
    if (contentField) {
        const basicReply = `



--- Membalas pesan dari ${senderName} ---
Subjek: ${originalSubject}

`;
        contentField.value = basicReply;
        contentField.focus();
        contentField.setSelectionRange(0, 0);
    }
    
    // Add reply indicator
    addReplyIndicator(senderName, originalSubject);
    
    showToast(`💬 Membalas pesan dari ${senderName}`, 'info');
}

function addReplyIndicator(senderName, originalSubject) {
    // Remove existing indicator
    const existingIndicator = document.getElementById('reply-indicator');
    if (existingIndicator) {
        existingIndicator.remove();
    }
    
    // Create reply indicator
    const composeTab = document.getElementById('compose');
    if (composeTab) {
        const indicator = document.createElement('div');
        indicator.id = 'reply-indicator';
        indicator.className = 'alert alert-info alert-dismissible fade show mb-3';
        indicator.innerHTML = `
            <i class="material-icons align-middle me-2">reply</i>
            <strong>Mode Balas:</strong> Membalas pesan dari <strong>${senderName}</strong>
            <br><small>Subjek: ${originalSubject}</small>
            <button type="button" class="btn-close" onclick="clearReplyMode()"></button>
        `;
        
        composeTab.insertBefore(indicator, composeTab.firstChild);
    }
}

function clearReplyMode() {
    // Remove reply styling
    const composeContainer = document.getElementById('compose');
    if (composeContainer) {
        composeContainer.classList.remove('compose-reply-mode');
    }
    
    // Remove indicator
    const indicator = document.getElementById('reply-indicator');
    if (indicator) {
        indicator.remove();
    }
    
    // Clear form
    const form = document.getElementById('composeMessageForm');
    if (form) {
        form.reset();
    }
}

function sendMessage() {
    const recipient = document.getElementById('recipientSelect').value;
    const subject = document.getElementById('messageSubject').value;
    const content = document.getElementById('messageContent').value;
    
    if (!recipient || !subject || !content) {
        showToast('Mohon lengkapi semua field', 'warning');
        return;
    }
    
    // Show loading state
    const submitBtn = document.querySelector('#composeMessageForm button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="material-icons align-middle me-1">hourglass_empty</i>Mengirim...';
    submitBtn.disabled = true;
    
    const formData = new FormData();
    formData.append('action', 'send_message');
    formData.append('recipient_id', recipient);
    formData.append('subject', subject);
    formData.append('content', content);
    
    fetch('/simfoni/lib/messaging_api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('✅ Pesan berhasil dikirim', 'success');
            
            // Reset form and clear reply mode
            clearReplyMode();
            
            // Switch to inbox tab
            document.getElementById('inbox-tab').click();
            
            // Reload messages
            loadMessages();
            loadFullMessages();
            updateCounts();
        } else {
            showToast('❌ Gagal mengirim pesan: ' + (data.error || 'Unknown error'), 'danger');
        }
    })
    .catch(error => {
        console.error('Error sending message:', error);
        showToast('❌ Terjadi kesalahan saat mengirim pesan', 'danger');
    })
    .finally(() => {
        // Restore button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

// Simple toast notification
function showToast(message, type = 'info') {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show`;
    toast.style.position = 'fixed';
    toast.style.top = '20px';
    toast.style.right = '20px';
    toast.style.zIndex = '9999';
    toast.style.minWidth = '300px';
    
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(toast);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (toast.parentNode) {
            toast.remove();
        }
    }, 5000);
}

document.addEventListener('DOMContentLoaded', function() {
    updateTanggalJamIndo();
    setInterval(updateTanggalJamIndo, 1000);
    
    <?php if ($is_authenticated && $auth): ?>
    // Setup messaging system
    setupMessageForm();
    
    // Session timeout management
    let sessionTimeRemaining = <?= $auth->getSessionTimeRemaining() ?>;
    let warningShown = false;
    
    function updateSessionCountdown() {
        if (sessionTimeRemaining <= 0) {
            // Session expired, redirect to login
            alert('Sesi Anda telah berakhir. Silakan login kembali.');
            window.location.href = '?page=amavcyil&error=session_expired';
            return;
        }
        
        // Show warning when 5 minutes left
        if (sessionTimeRemaining <= 300 && !warningShown) {
            warningShown = true;
            if (confirm('Sesi Anda akan berakhir dalam 5 menit. Klik OK untuk memperpanjang sesi.')) {
                // Refresh page to extend session
                window.location.reload();
            }
        }
        
        // Update countdown display
        const minutes = Math.floor(sessionTimeRemaining / 60);
        const seconds = sessionTimeRemaining % 60;
        const countdownElement = document.getElementById('session-countdown');
        
        if (countdownElement) {
            if (sessionTimeRemaining <= 300) {
                // Red color when expiring soon
                countdownElement.innerHTML = `<span class="text-warning">${minutes}:${seconds.toString().padStart(2, '0')}</span>`;
            } else {
                // Normal color
                countdownElement.innerHTML = `${minutes}:${seconds.toString().padStart(2, '0')}`;
            }
        }
        
        sessionTimeRemaining--;
    }
    
    // Update session countdown every second
    updateSessionCountdown();
    setInterval(updateSessionCountdown, 1000);
    
    // Initialize messaging system
    loadNotifications();
    loadMessages();
    updateCounts();
    
    // Real-time updates every 30 seconds
    setInterval(function() {
        loadNotifications();
        loadMessages();
        updateCounts();
    }, 30000);
    
    // Update counts every 15 seconds for faster badge updates
    setInterval(updateCounts, 15000);
    <?php endif; ?>
});
</script>

    <!-- Main Content Container -->
    <div class="container-fluid">
