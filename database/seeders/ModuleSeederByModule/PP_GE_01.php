<?php

use App\Models\Systems\Module as Module;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

 // ++++++++++ (PP-GE-01-A) GANTI ENJIN SAMPAN ++++++++++
       //  Module::seed('Ganti Enjin - Sampan', 'Ganti Enjin - Sampan', 'PP-GE-01-A', '/PP-GE-01-A', 'fas fa-cogs', 1100, true);
       //  Module::seedChild('Permohonan', 'Permohonan', 'Permohonan', '/PP-GE-01-A/Permohonan', 1, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Semakan Dokumen', 'Semakan Dokumen', 'SemakanDokumen', '/PP-GE-01-A/SemakanDokumen', 2, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai', 'Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai', 'PindaTarikhJemputan', '/PP-GE-01-A/PindaTarikhJemputan', 3, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Pemeriksaan LPI', 'Pemeriksaan LPI', 'PemeriksaanLPI', '/PP-GE-01-A/PemeriksaanLPI', 4, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Keputusan', 'Keputusan', 'Keputusan', '/PP-GE-01-A/Keputusan', 5, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Serah Lesen & Geran Lama', 'Serah Lesen & Geran Lama', 'SerahLesenGeran', '/PP-GE-01-A/SerahLesenGeran', 6, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Resit Pembayaran', 'Resit Pembayaran', 'ResitPembayaran', '/PP-GE-01-A/ResitPembayaran', 7, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Pengesahan Bayaran', 'Pengesahan Bayaran', 'PengesahanBayaran', '/PP-GE-01-A/PengesahanBayaran', 8, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Cetak Lesen', 'Cetak Lesen', 'CetakLesen', '/PP-GE-01-A/CetakLesen', 9, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Semakan Ulasan', 'Semakan Ulasan', 'SemakanUlasan', '/PP-GE-01-A/SemakanUlasan', 10, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Semakan Ulasan - KCSPT(N)', 'Semakan Ulasan - KCSPT(N)', 'SemakanUlasanKCSPTN', '/PP-GE-01-A/SemakanUlasanKCSPTN', 11, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Pemeriksaan LPI - 2', 'Pemeriksaan LPI - 2', 'PemeriksaanLPI-2', '/PP-GE-01-A/PemeriksaanLPI-2', 12, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Sokongan Ulasan - KCSPT(N)', 'Sokongan Ulasan - KCSPT(N)', 'SokonganUlasanKCSPTN', '/PP-GE-01-A/SokonganUlasanKCSPTN', 13, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Keputusan Rayuan - PPN', 'Keputusan Rayuan - PPN', 'KeputusanRayuanPPN', '/PP-GE-01-A/KeputusanRayuanPPN', 14, 'Ganti Enjin - Sampan');
       //  Module::seedChild('Semakan Ulasaan', 'Semakan Ulasan', 'SemakanUlasan', '/PP-GE-01-A/SemakanUlasan', 15, 'Ganti Enjin - Sampan');

        // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


       //  ++++++++++ (PP-GE-01-B) GANTI ENJIN VESEL ZON A ++++++++++
       //  Module::seed('Ganti Enjin - Vesel Zon A', 'Ganti Enjin - Vesel Zon A', 'PP-GE-01-B', '/PP-GE-01-B', 'fas fa-cogs', 1101, true);
       //  Module::seedChild('Permohonan', 'Permohonan', 'Permohonan', '/PP-GE-01-B/Permohonan', 1, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Semakan Dokumen', 'Semakan Dokumen', 'SemakanDokumen', '/PP-GE-01-B/SemakanDokumen', 2, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai', 'Pengesahan/Pindaan Tarikh Pemeriksaan Vesel & Penetapan Pegawai', 'PindaTarikhJemputan', '/PP-GE-01-B/PindaTarikhJemputan', 3, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Pemeriksaan LPI', 'Pemeriksaan LPI', 'PemeriksaanLPI', '/PP-GE-01-B/PemeriksaanLPI', 4, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Keputusan', 'Keputusan', 'Keputusan', '/PP-GE-01-B/Keputusan', 5, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Semakan Ulasan', 'Semakan Ulasan', 'SemakanUlasan', '/PP-GE-01-B/SemakanUlasan', 7, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Serah Lesen & Geran Lama', 'Serah Lesen & Geran Lama', 'SerahLesenGeran', '/PP-GE-01-B/SerahLesenGeran', 9, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Pinda Tarikh Pemeriksaan 100%', 'Pinda Tarikh Pemeriksaan 100%', 'PindaTarikhJemputan-2', '/PP-GE-01-B/PindaTarikhJemputan-2', 10, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Laporan Pemeriksaan 100%', 'Laporan Pemeriksaan 100%', 'LaporanPemeriksaan100', '/PP-GE-01-B/LaporanPemeriksaan100', 11, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Pemeriksaan LPI - 2', 'Pemeriksaan LPI - 2', 'PemeriksaanLPI-2', '/PP-GE-01-B/PemeriksaanLPI-2', 12, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Semakan & Pengesahan 100%', 'Semakan & Pengesahan 100%', 'SemakanPengesahan100', '/PP-GE-01-B/SemakanPengesahan100', 13, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Pematuhan Pelesenan', 'Pematuhan Pelesenan', 'PengesahanPematuhanPelesenan', '/PP-GE-01-B/PengesahanPematuhanPelesenan', 14, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Resit Pembayaran', 'Resit Pembayaran', 'ResitPembayaran', '/PP-GE-01-B/ResitPembayaran', 15, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Pengesahan Bayaran', 'Pengesahan Bayaran', 'PengesahanBayaran', '/PP-GE-01-B/PengesahanBayaran', 16, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Cetak Lesen', 'Cetak Lesen', 'CetakLesen', '/PP-GE-01-B/CetakLesen', 17, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Semakan Dokumen - 2', 'Semakan Dokumen - 2', 'SemakanDokumen-2', '/PP-GE-01-B/SemakanDokumen-2', 18, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Sokongan Ulasan', 'Sokongan Ulasan', 'SokonganUlasan', '/PP-GE-01-B/SokonganUlasan', 19, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Semakan Ulasan - PPW', 'Semakan Ulasan - PPW', 'SemakanUlasanPPW', '/PP-GE-01-B/SemakanUlasanPPW', 20, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Semakan Ulasan - FA(N)',  'Semakan Ulasan - FA(N)', 'SemakanUlasanFAN', '/PP-GE-01-B/SemakanUlasanFAN', 21, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Semakan Ulasan - KCSPT(N)', 'Semakan Ulasan - KCSPT(N)', 'SemakanUlasanKCSPTN', '/PP-GE-01-B/SemakanUlasanKCSPTN', 22, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Pemeriksaan LPI - 3', 'Pemeriksaan LPI - 3', 'LaporanLPI-3', '/PP-GE-01-B/LaporanLPI-3', 23, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Sokongan Ulasan - KCSPT(N)', 'Sokongan Ulasan - KCSPT(N)', 'SokonganUlasanKCSPTN', '/PP-GE-01-B/SokonganUlasanKCSPTN', 24, 'Ganti Enjin - Vesel Zon A');
       //  Module::seedChild('Keputusan Rayuan - PPN', 'Keputusan Rayuan - PPN', 'KeputusanRayuanPPN', '/PP-GE-01-B/KeputusanRayuanPPN', 25, 'Ganti Enjin - Vesel Zon A');
        // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

