/**
 * SIMFONI - beranda_chart.js
 * 
 * Chart.js implementation untuk dashboard beranda SIMFONI.
 * Renders bar chart dan pie chart untuk archive evaluation summary.
 * 
 * @filename    beranda_chart.js
 * @description Chart.js example for SIMFONI Beranda dengan tren evaluasi arsip
 * @author      Syams
 * @created     August 11, 2025
 * @license     SIMFONI Dual License (GPL v3 / Commercial)
 * @version     2.2
 * @project     SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan
 */

// Chart.js example for SIMFONI Beranda
// This script renders a bar chart and a pie chart for archive evaluation summary

document.addEventListener('DOMContentLoaded', function() {
    // Line Chart: Tren Skor Evaluasi Arsip per Tahun
    const ctxLine = document.getElementById('chartTrenEvaluasi');
    if (ctxLine) {
        ctxLine.height = 220;
        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: ['2019', '2020', '2021', '2022', '2023', '2024'],
                datasets: [{
                    label: 'Skor Rata-rata',
                    data: [68, 74, 80, 85, 88, 91],
                    fill: true,
                    backgroundColor: 'rgba(52,145,250,0.12)',
                    borderColor: '#3491fa',
                    tension: 0.4,
                    pointBackgroundColor: '#3491fa',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    title: {
                        display: true,
                        text: 'Tren Skor Evaluasi Arsip (Rata-rata per Tahun)',
                        font: { size: 16 }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Skor: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: { color: '#e9ecef' }
                    },
                    x: {
                        grid: { color: '#e9ecef' }
                    }
                }
            }
        });
    }

    // Radar Chart: Dimensi Penilaian Kearsipan
    const ctxRadar = document.getElementById('chartRadarDimensi');
    if (ctxRadar) {
        ctxRadar.height = 220;
        new Chart(ctxRadar, {
            type: 'radar',
            data: {
                labels: ['Kebijakan', 'SDM', 'Sarana', 'Pengelolaan', 'Pemanfaatan', 'Pengawasan'],
                datasets: [{
                    label: 'Skor Dimensi',
                    data: [85, 78, 90, 88, 80, 75],
                    backgroundColor: 'rgba(48,185,154,0.15)',
                    borderColor: '#30b99a',
                    pointBackgroundColor: '#30b99a',
                    borderWidth: 2,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    title: {
                        display: true,
                        text: 'Dimensi Penilaian Kearsipan',
                        font: { size: 16 }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.parsed.r;
                            }
                        }
                    }
                },
                scales: {
                    r: {
                        angleLines: { color: '#e9ecef' },
                        grid: { color: '#e9ecef' },
                        min: 0,
                        max: 100,
                        pointLabels: { font: { size: 13 } }
                    }
                }
            }
        });
    }
});
