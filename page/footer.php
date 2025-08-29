<?php
/**
 * SIMFONI - footer.php
 * 
 * Footer component untuk aplikasi SIMFONI ARSIP.
 * Contains closing HTML tags, JavaScript includes, dan footer content.
 * 
 * @filename    footer.php
 * @description Footer component untuk SIMFONI application
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Get active pengumuman from database
$announcementText = 'Selamat datang di SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan Online';

try {
    if (isset($db) && $db instanceof PDO) {
        $stmt = $db->prepare("
            SELECT judul, konten 
            FROM pengumuman 
            WHERE status = 'aktif' 
            AND tampil_marquee = 1
            AND tanggal_mulai <= NOW() 
            AND (tanggal_selesai IS NULL OR tanggal_selesai >= NOW())
            ORDER BY prioritas DESC, created_at DESC 
            LIMIT 3
        ");
        $stmt->execute();
        $pengumuman = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (!empty($pengumuman)) {
            $announcements = [];
            foreach ($pengumuman as $item) {
                // Format: "Judul: Konten (max 100 chars)"
                $content = strlen($item['konten']) > 100 ? substr($item['konten'], 0, 100) . '...' : $item['konten'];
                $announcements[] = $item['judul'] . ': ' . $content;
            }
            $announcementText = implode(' • ', $announcements);
        }
    }
} catch (Exception $e) {
    // Fallback to default message if database error
    error_log("Pengumuman fetch error: " . $e->getMessage());
}
?>
        </div> <!-- Close container-fluid from header -->

         <!-- Modern Marquee Container -->
        <div class="marquee-container">
            <div class="marquee-wrapper">
                <div class="marquee-content">
                    <i class="material-icons marquee-icon">campaign</i>
                        <span class="marquee-text"><?= htmlspecialchars($announcementText) ?></span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-dark text-white text-center py-1">
            <div class="container-fluid">
                <p class="mb-0">
                    <strong>SIMFONI ARSIP</strong>  © <?= date('Y') ?> - Dispersip HSS, Sistem Informasi Pembinaan, Pelaporan dan Evaluasi Kearsipan
                </p>
            </div>
        </footer>

        <style>
        /* Modern Minimalist Marquee Styling */
        .marquee-container {
            background: #fff9c4;
            border-radius: 4px;
            padding: 0px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: relative;
            margin: 0;
            margin-bottom: 0 !important;
        }

        .marquee-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .marquee-wrapper {
            background: #fef3cdff;
            border-radius: 3px;
            padding: 2px 12px;
            overflow: hidden;
            white-space: nowrap;
            position: relative;
            min-height: 12px;
        }

        .marquee-content {
            display: inline-flex;
            align-items: center;
            animation: scroll 20s linear infinite;
            color: #1a1a1a;
            font-weight: 400;
            font-size: 13px;
            gap: 6px;
            line-height: 1.0;
        }

        @keyframes scroll {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }

        .marquee-icon {
            font-size: 14px !important;
            animation: pulse 2s infinite;
            color: #333333;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.9; transform: scale(1.02); }
        }

        .marquee-text {
            letter-spacing: 0.3px;
            color: #1a1a1a;
        }

        /* Hover effect */
        .marquee-container:hover {
            transform: translateY(-0.5px);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }

        .marquee-container:hover .marquee-content {
            animation-play-state: paused;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .marquee-content {
                font-size: 12px;
                animation-duration: 15s;
            }
            
            .marquee-wrapper {
                padding: 1px 10px;
                min-height: 14px;
            }
        }

        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            .marquee-container {
                background: #fcd34d;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
            }
            
            .marquee-wrapper {
                background: #fbbf24;
            }
            
            .marquee-content,
            .marquee-text {
                color: #1a1a1a;
            }
            
            .marquee-icon {
                color: #333333;
            }
        }

        /* Remove spacing between marquee and footer */
        footer {
            margin-top: 0 !important;
        }
        </style>
    </div> <!-- Close wrapper -->
    
    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</body>
</html>
