<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Profile Photo Integration - SIMFONI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="inc/css/simfoni.css">
</head>
<body>

<?php
require_once __DIR__ . '/lib/config.php';
require_once __DIR__ . '/lib/user_photo_helper.php';

// Test data
$test_users = [
    ['photo_profile' => 'user1.jpg', 'nama_lengkap' => 'Syamsuddin, S.Pd, MM. GCIO'],
    ['photo_profile' => null, 'nama_lengkap' => 'John Doe'],
    ['photo_profile' => 'admin.png', 'nama_lengkap' => 'Administrator'],
    ['photo_profile' => '', 'nama_lengkap' => 'Jane Smith']
];
?>

<div class="container py-5">
    <h1 class="text-center mb-5">Test Profile Photo Integration</h1>
    
    <!-- Test Avatar Sizes -->
    <div class="row mb-5">
        <div class="col-12">
            <h3>Avatar Size Variants</h3>
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <?php foreach (['tiny', 'small', 'medium', 'large', 'xlarge'] as $size): ?>
                    <div class="text-center">
                        <?= getUserProfilePhoto('test.jpg', 'Test User', $size) ?>
                        <small class="d-block mt-1"><?= ucfirst($size) ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Test Table Avatars -->
    <div class="row mb-5">
        <div class="col-12">
            <h3>Table Integration Example</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Message Avatar</th>
                        <th>Assignment Avatar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($test_users as $user): ?>
                    <tr>
                        <td><?= getTableAvatar($user['photo_profile'], $user['nama_lengkap']) ?></td>
                        <td><?= htmlspecialchars($user['nama_lengkap']) ?></td>
                        <td><?= getMessageAvatar($user['photo_profile'], $user['nama_lengkap']) ?></td>
                        <td><?= getAssignmentAvatar($user['photo_profile'], $user['nama_lengkap']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Test Message Display -->
    <div class="row mb-5">
        <div class="col-12">
            <h3>Message Display Example</h3>
            <div class="card">
                <div class="card-body">
                    <div class="d-flex mb-3">
                        <?= getMessageAvatar('admin.jpg', 'Administrator') ?>
                        <div class="ms-3">
                            <div class="d-flex align-items-center">
                                <strong>Administrator</strong>
                                <small class="text-muted ms-2">2 menit yang lalu</small>
                            </div>
                            <p class="mb-0">Selamat datang di sistem SIMFONI! Pastikan untuk melengkapi profil Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Test Group Avatars -->
    <div class="row mb-5">
        <div class="col-12">
            <h3>Group Avatar Example</h3>
            <?php
            $group_photos = ['user1.jpg', 'admin.png', null];
            $group_names = ['User 1', 'Admin', 'User 3'];
            echo getGroupAvatars($group_photos, $group_names, 3);
            ?>
        </div>
    </div>

    <!-- Test Activity Log -->
    <div class="row mb-5">
        <div class="col-12">
            <h3>Activity Log Example</h3>
            <div class="list-group">
                <?php foreach ($test_users as $index => $user): ?>
                <div class="list-group-item">
                    <div class="d-flex align-items-center">
                        <?= getActivityAvatar($user['photo_profile'], $user['nama_lengkap']) ?>
                        <div class="ms-3">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1"><?= htmlspecialchars($user['nama_lengkap']) ?></h6>
                                <small><?= (5 + $index) ?> menit yang lalu</small>
                            </div>
                            <p class="mb-1">Melakukan perubahan pada evaluasi mandiri UK</p>
                            <small>Login dari IP: 192.168.1.<?= (100 + $index) ?></small>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- CSS Status -->
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info">
                <h5><i class="bi bi-info-circle"></i> Implementation Status</h5>
                <ul class="mb-0">
                    <li>✅ User photo helper functions created</li>
                    <li>✅ CSS avatar framework implemented</li>
                    <li>✅ Size variants (tiny, small, medium, large, xlarge)</li>
                    <li>✅ Context-specific helpers (table, message, assignment, activity, group)</li>
                    <li>✅ Fallback placeholder system</li>
                    <li>✅ Responsive design</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
