# 16 — Debugging Guide

Diturunkan dari stack (`docs/09`), error handling (`docs/14`), observability (`docs/15`). Perintah: `docs/11`.

| Gejala | Langkah diagnosa |
|---|---|
| Nilai/predikat salah | Jalankan `ScoringServiceTest` (`docs/11`); cek bobot instrumen di DB (Σ=1?); cek apakah N/A ikut terhitung; bandingkan dengan kaskade `docs/06`. |
| RHAS/PDF kosong/rusak | Cek data `hasil_evaluasi`; cek template `resources/views/pdf/`; cek log render DomPDF. |
| Tahap tak bisa maju | Lihat log guard (`docs/15`) — syarat mana belum terpenuhi (`docs/06`). |
| Operator tak lihat unitnya | Cek `users.opd_id` & Policy kepemilikan (`docs/21`). |
| Auditor tak bisa menilai | Cek `penugasan_auditor` untuk periode aktif + tahap = `PENILAIAN_*`. |
| Upload ditolak | Cek mime/size vs aturan `docs/21`; cek izin folder `storage/app/private/bukti`. |
