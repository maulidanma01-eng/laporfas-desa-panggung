# PROJECT_RULES.md
- Judul TA: Rancang Bangun Sistem Informasi Pengaduan dan Monitoring Kerusakan Fasilitas Desa Panggung Berbasis Web Terintegrasi Pemetaan Digital
- Lokasi Studi Kasus: Desa Panggung (lokasi kerja aktif: Panggung, Kalimantan Selatan)
- Stack: Laravel (sudah terpasang di branch `dev`), MySQL/MariaDB database `laporfas_desa_panggung` (tabel bawaan sudah termigrasi), Leaflet.js + OpenStreetMap
- Ruang Lingkup Fasilitas: PJU, Jalan, Jembatan, Lapangan Sepak Bola, Lapangan Voli, Jaringan Pipa Air Umum
- Batasan Teknis: Tanpa modul pengelolaan anggaran, pengadaan, atau pencairan dana
- Alur Verifikasi Berjenjang: RT -> Kepala Dusun -> Kepala Desa
- Status Laporan: laporan diterima, proses verifikasi, laporan terverifikasi, proses penanganan, selesai ditangani (ditambah dukung penolakan + catatan/log histori)
- Antarmuka (UI): 1 layout sidebar tunggal modern, bersih, responsif, dan ramah warga desa; dashboard terpisah sesuai role (`warga`, `rt`, `kadus`, `kades`, `admin`)
- Aturan Eksekusi: Kerjakan HANYA modul/tahap yang diminta pada tiap prompt, jangan ubah modul di luar cakupan, verifikasi hasil, lalu commit di branch `dev`.
