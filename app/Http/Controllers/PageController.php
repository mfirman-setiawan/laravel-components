<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function dashboard()
    {
        $summaryCards = [
            ['value' => 30, 'label' => 'Agen In Review', 'icon' => 'assets/icons/ics_waiting.png', 'class' => 'review'],
            ['value' => 1465, 'label' => 'Agen Approved', 'icon' => 'assets/icons/ics_waiting-1.png', 'class' => 'approved'],
            ['value' => 7, 'label' => 'Agen Ditolak', 'icon' => 'assets/icons/ics_rejected.png', 'class' => 'rejected'],
        ];

        $statistics = [
            ['label' => '18 Agus', 'value' => 24],
            ['label' => '19 Agus', 'value' => 18],
            ['label' => '20 Agus', 'value' => 3],
            ['label' => '21 Agus', 'value' => 2.5],
            ['label' => '22 Agus', 'value' => 29.5],
            ['label' => '23 Agus', 'value' => 23],
            ['label' => '24 Agus', 'value' => 20.5],
            ['label' => '25 Agus', 'value' => 2],
        ];

        $submissions = [
            ['date' => '16 Agu 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 120, 'status' => 'Ditolak'],
            ['date' => '08 Agu 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 100, 'status' => 'Disetujui'],
            ['date' => '30 Jul 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 80, 'status' => 'Disetujui'],
            ['date' => '28 Jul 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 40, 'status' => 'Ditolak'],
            ['date' => '16 Jul 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 50, 'status' => 'Disetujui'],
            ['date' => '13 Jul 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 200, 'status' => 'Disetujui'],
            ['date' => '09 Jul 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 110, 'status' => 'Disetujui'],
            ['date' => '01 Jul 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 120, 'status' => 'Ditolak'],
            ['date' => '29 Jun 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 150, 'status' => 'Disetujui'],
            ['date' => '21 Jun 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 30, 'status' => 'Disetujui'],
        ];

        return view('dashboard', [
            'summaryCards' => $summaryCards,
            'statistics' => $statistics,
            'submissions' => $submissions,
        ]);
    }

    public function hapusAgen()
    {
        $agents = [
            ['id' => 'A-001', 'name' => 'Bambang Rusdijanto', 'status' => 'Aktif', 'date' => '15 Januari 2025'],
            ['id' => 'A-002', 'name' => 'Aina Maulina Esa', 'status' => 'Aktif', 'date' => '20 Januari 2025'],
            ['id' => 'A-003', 'name' => 'Jose Darmono', 'status' => 'Nonaktif', 'date' => '10 Januari 2025'],
            ['id' => 'A-004', 'name' => 'Harudin Bukhori', 'status' => 'Aktif', 'date' => '22 Januari 2025'],
            ['id' => 'A-005', 'name' => 'Mawar Janu', 'status' => 'Aktif', 'date' => '25 Januari 2025'],
        ];

        return view('hapus-agen', ['agents' => $agents]);
    }

    public function onboarding()
    {
        $steps = [
            ['number' => 1, 'title' => 'Data Pribadi', 'description' => 'Lengkapi informasi pribadi agen termasuk nama, nomor identitas, dan kontak.'],
            ['number' => 2, 'title' => 'Upload Dokumen', 'description' => 'Upload dokumen pendukung seperti KTP, NPWP, dan bukti alamat.'],
            ['number' => 3, 'title' => 'Verifikasi Data', 'description' => 'Sistem akan memverifikasi data dan dokumen yang telah diunggah.'],
        ];

        $checklist = [
            ['text' => 'Data pribadi sudah dilengkapi dengan benar', 'checked' => true],
            ['text' => 'KTP sudah diunggah dan terverifikasi', 'checked' => false],
            ['text' => 'NPWP sudah diunggah dan terverifikasi', 'checked' => false],
            ['text' => 'Bukti alamat sudah diunggah dan terverifikasi', 'checked' => false],
            ['text' => 'Verifikasi manual oleh admin selesai', 'checked' => false],
        ];

        $onboarding_submissions = [
            [
                'date' => '18 Agu 2025', 'agent_name' => 'Bambang Sugeni', 'agent_id' => 'A-001',
                'email' => 'bambangs@gmail.com', 'phone' => '081356748985', 'status' => 'Disetujui',
                'onboarding_date' => '16 Agu 2025', 'onboarding_category' => 'BRI Cibinong', 'onboarding_status' => 'Belum Dikunjungi', 'kantor_wilayah' => 'Jakarta 3',
                'nik' => '3174032008750001', 'business_name' => 'Bambang Shop', 'business_type' => 'Toko Kelontong',
                'handphone' => '081356748985', 'business_address' => 'Jl. Kebenaran Jaya 145, Jonggol, Jonggol, Kab. Bogor',
                'address' => 'Jl. Kebenaran Jaya 145, Jonggol, Jonggol, Kab. Bogor', 'district' => 'Jonggol', 'city' => 'Kab. Bogor', 'province' => 'Jawa Barat',
                'validation_dukcapil' => 'Valid', 'validation_liveness' => 'Valid', 'scoring_location' => 'Medium', 'skor_simpanan' => 'Medium', 'skor_pinjaman' => 'High', 'skor_nasabah_rekomendasi' => 'Low',
                'store_photo' => 'assets/images/Brilink1.png', 'document_photo' => 'assets/images/Brilink1.png', 'map_url' => 'https://maps.google.com/maps?q=-6.3891,106.8202',
                'business_address_document' => 'assets/images/doc_surat_izin.png', 'pks_document' => 'assets/files/pks_document.pdf',
                'visit_photo' => 'assets/images/visit_photo_001.png', 'visit_notes' => 'Kunjungan dilakukan pada pukul 10:00 WIB. Lokasi usaha sesuai dengan dokumen. Kondisi toko rapi dan terorganisir dengan baik.'
            ],
            [
                'date' => '16 Agu 2025', 'agent_name' => 'Aina Maulina Esa', 'agent_id' => 'A-002',
                'email' => 'aina@email.com', 'phone' => '08234567890', 'status' => 'Pending',
                'onboarding_date' => '14 Agu 2025', 'onboarding_category' => 'BRI Cirebon', 'onboarding_status' => 'Belum Dikunjungi', 'kantor_wilayah' => 'Jakarta 2',
                'nik' => '3257019005870002', 'business_name' => 'Aina Boutique', 'business_type' => 'Toko Pakaian',
                'handphone' => '08234567890', 'business_address' => 'Jl. Ahmad Yani 52, Jongol',
                'address' => 'Jl. Ahmad Yani 52, Jongol, Cirebon', 'district' => 'Jongol', 'city' => 'Cirebon', 'province' => 'Jawa Barat',
                'validation_dukcapil' => 'Valid', 'validation_liveness' => 'Pending', 'scoring_location' => 'High', 'skor_simpanan' => 'High', 'skor_pinjaman' => 'Medium', 'skor_nasabah_rekomendasi' => 'High',
                'store_photo' => 'assets/images/Brilink2.png', 'document_photo' => 'assets/images/Brilink2.png', 'map_url' => 'https://maps.google.com/maps?q=-6.2750,106.8200',
                'business_address_document' => 'assets/images/doc_surat_izin_002.png', 'pks_document' => 'assets/files/pks_document_002.pdf',
                'visit_photo' => 'assets/images/visit_photo_002.png', 'visit_notes' => 'Kunjungan belum dilakukan. Sedang menunggu jadwal komitmen pemilik usaha.'
            ],
            [
                'date' => '15 Agu 2025', 'agent_name' => 'Jose Darmono', 'agent_id' => 'A-003',
                'email' => 'jose@email.com', 'phone' => '08345678901', 'status' => 'Ditolak',
                'onboarding_date' => '13 Agu 2025', 'onboarding_category' => 'BRI Cirebon', 'onboarding_status' => 'Ditolak', 'kantor_wilayah' => 'Jakarta 1',
                'nik' => '3301012005800003', 'business_name' => 'Toko Jose', 'business_type' => 'Warung Makan',
                'handphone' => '08345678901', 'business_address' => 'Jl. Diponegoro 78, Harking',
                'address' => 'Jl. Diponegoro 78, Harking, Cirebon', 'district' => 'Harking', 'city' => 'Cirebon', 'province' => 'Jawa Barat',
                'validation_dukcapil' => 'Tidak Valid', 'validation_liveness' => 'Valid', 'scoring_location' => 'Low', 'skor_simpanan' => 'Low', 'skor_pinjaman' => 'Low', 'skor_nasabah_rekomendasi' => 'Low',
                'store_photo' => 'assets/images/Brilink1.png', 'document_photo' => 'assets/images/Brilink2.png', 'map_url' => 'https://maps.google.com/maps?q=-6.3050,106.8300',
                'business_address_document' => 'assets/images/doc_surat_izin_003.png', 'pks_document' => 'assets/files/pks_document_003.pdf',
                'visit_photo' => 'assets/images/visit_photo_003.png', 'visit_notes' => 'Data validasi tidak sesuai. Dokumen tidak lengkap.'
            ],
            [
                'date' => '14 Agu 2025', 'agent_name' => 'Harudin Bukhori', 'agent_id' => 'A-004',
                'email' => 'harudin@email.com', 'phone' => '08456789012', 'status' => 'Disetujui',
                'onboarding_date' => '12 Agu 2025', 'onboarding_category' => 'BRI Cirebon', 'onboarding_status' => 'Sudah Dikunjungi', 'kantor_wilayah' => 'Cirebon 1',
                'nik' => '3401012004850004', 'business_name' => 'Harudin Trading', 'business_type' => 'Toko Elektronik',
                'handphone' => '08456789012', 'business_address' => 'Jl. Sudirman 99, Jongol',
                'address' => 'Jl. Sudirman 99, Jongol, Cirebon', 'district' => 'Jongol', 'city' => 'Cirebon', 'province' => 'Jawa Barat',
                'validation_dukcapil' => 'Valid', 'validation_liveness' => 'Valid', 'scoring_location' => 'Medium', 'skor_simpanan' => 'Medium', 'skor_pinjaman' => 'High', 'skor_nasabah_rekomendasi' => 'Medium',
                'store_photo' => 'assets/images/Brilink1.png', 'document_photo' => 'assets/images/Brilink2.png', 'map_url' => 'https://maps.google.com/maps?q=-6.2900,106.8100',
                'business_address_document' => 'assets/images/doc_surat_izin_004.png', 'pks_document' => 'assets/files/pks_document_004.pdf',
                'visit_photo' => 'assets/images/visit_photo_004.png', 'visit_notes' => 'Kunjungan dilakukan pada pukul 14:30 WIB. Pemilik usaha responsif dan menyetujui program BRI Linking.'
            ],
            [
                'date' => '12 Agu 2025', 'agent_name' => 'Mawar Janu', 'agent_id' => 'A-005',
                'email' => 'mawar@email.com', 'phone' => '08567890123', 'status' => 'Pending',
                'onboarding_date' => '10 Agu 2025', 'onboarding_category' => 'BRI Cirebon', 'onboarding_status' => 'Belum Dikunjungi', 'kantor_wilayah' => 'Cirebon 1',
                'nik' => '3501012003900005', 'business_name' => 'Mawar Florist', 'business_type' => 'Toko Bunga',
                'handphone' => '08567890123', 'business_address' => 'Jl. Gajah Mada 34, Jongol',
                'address' => 'Jl. Gajah Mada 34, Jongol, Cirebon', 'district' => 'Jongol', 'city' => 'Cirebon', 'province' => 'Jawa Barat',
                'validation_dukcapil' => 'Valid', 'validation_liveness' => 'Pending', 'scoring_location' => 'High', 'skor_simpanan' => 'High', 'skor_pinjaman' => 'High', 'skor_nasabah_rekomendasi' => 'High',
                'store_photo' => 'assets/images/Brilink2.png', 'document_photo' => 'assets/images/Brilink1.png', 'map_url' => 'https://maps.google.com/maps?q=-6.3150,106.8050',
                'business_address_document' => 'assets/images/doc_surat_izin_005.png', 'pks_document' => 'assets/files/pks_document_005.pdf',
                'visit_photo' => 'assets/images/visit_photo_005.png', 'visit_notes' => 'Jadwal kunjungan masih menunggu konfirmasi pemilik.'
            ],
            [
                'date' => '10 Agu 2025', 'agent_name' => 'Rudi Hermawan', 'agent_id' => 'A-006',
                'email' => 'rudi@email.com', 'phone' => '08678901234', 'status' => 'Disetujui',
                'onboarding_date' => '08 Agu 2025', 'onboarding_category' => 'BRI Cirebon', 'onboarding_status' => 'Sudah Dikunjungi', 'kantor_wilayah' => 'Cirebon 2',
                'nik' => '3601012002800006', 'business_name' => 'Rudi Motor', 'business_type' => 'Bengkel Motor',
                'handphone' => '08678901234', 'business_address' => 'Jl. Hasanuddin 67, Jongol',
                'address' => 'Jl. Hasanuddin 67, Jongol, Cirebon', 'district' => 'Jongol', 'city' => 'Cirebon', 'province' => 'Jawa Barat',
                'validation_dukcapil' => 'Valid', 'validation_liveness' => 'Valid', 'scoring_location' => 'Medium', 'skor_simpanan' => 'Medium', 'skor_pinjaman' => 'Medium', 'skor_nasabah_rekomendasi' => 'Medium',
                'store_photo' => 'assets/images/Brilink1.png', 'document_photo' => 'assets/images/Brilink2.png', 'map_url' => 'https://maps.google.com/maps?q=-6.2850,106.8250',
                'business_address_document' => 'assets/images/doc_surat_izin_006.png', 'pks_document' => 'assets/files/pks_document_006.pdf',
                'visit_photo' => 'assets/images/visit_photo_006.png', 'visit_notes' => 'Kunjungan berhasil. Pemilik sudah menandatangani MOU.'
            ],
            [
                'date' => '08 Agu 2025', 'agent_name' => 'Siti Nurhaliza', 'agent_id' => 'A-007',
                'email' => 'siti@email.com', 'phone' => '08789012345', 'status' => 'Ditolak',
                'onboarding_date' => '06 Agu 2025', 'onboarding_category' => 'BRI Cirebon', 'onboarding_status' => 'Ditolak', 'kantor_wilayah' => 'Jakarta 1',
                'nik' => '3701012001750007', 'business_name' => 'Siti Salon', 'business_type' => 'Salon Kecantikan',
                'handphone' => '08789012345', 'business_address' => 'Jl. Kartini 45, Harking',
                'address' => 'Jl. Kartini 45, Harking, Cirebon', 'district' => 'Harking', 'city' => 'Cirebon', 'province' => 'Jawa Barat',
                'validation_dukcapil' => 'Tidak Valid', 'validation_liveness' => 'Tidak Valid', 'scoring_location' => 'Low', 'skor_simpanan' => 'Low', 'skor_pinjaman' => 'Low', 'skor_nasabah_rekomendasi' => 'Low',
                'store_photo' => 'assets/images/Brilink2.png', 'document_photo' => 'assets/images/Brilink1.png', 'map_url' => 'https://maps.google.com/maps?q=-6.3200,106.8150',
                'business_address_document' => 'assets/images/doc_surat_izin_007.png', 'pks_document' => 'assets/files/pks_document_007.pdf',
                'visit_photo' => 'assets/images/visit_photo_007.png', 'visit_notes' => 'Penolakan karena data tidak valid.'
            ],
            [
                'date' => '05 Agu 2025', 'agent_name' => 'Ahmad Wijaya', 'agent_id' => 'A-008',
                'email' => 'ahmad@email.com', 'phone' => '08890123456', 'status' => 'Pending',
                'onboarding_date' => '03 Agu 2025', 'onboarding_category' => 'BRI Cirebon', 'onboarding_status' => 'Belum Dikunjungi', 'kantor_wilayah' => 'Cirebon 2',
                'nik' => '3801012000650008', 'business_name' => 'Ahmad Cafe', 'business_type' => 'Kafe',
                'handphone' => '08890123456', 'business_address' => 'Jl. Merdeka 12, Jongol',
                'address' => 'Jl. Merdeka 12, Jongol, Cirebon', 'district' => 'Jongol', 'city' => 'Cirebon', 'province' => 'Jawa Barat',
                'validation_dukcapil' => 'Valid', 'validation_liveness' => 'Pending', 'scoring_location' => 'Medium', 'skor_simpanan' => 'Medium', 'skor_pinjaman' => 'Medium', 'skor_nasabah_rekomendasi' => 'High',
                'store_photo' => 'assets/images/Brilink1.png', 'document_photo' => 'assets/images/Brilink2.png', 'map_url' => 'https://maps.google.com/maps?q=-6.3000,106.8350',
                'business_address_document' => 'assets/images/doc_surat_izin_008.png', 'pks_document' => 'assets/files/pks_document_008.pdf',
                'visit_photo' => 'assets/images/visit_photo_008.png', 'visit_notes' => 'Menunggu jadwal kunjungan selanjutnya.'
            ],
            [
                'date' => '03 Agu 2025', 'agent_name' => 'Dewi Santoso', 'agent_id' => 'A-009',
                'email' => 'dewi@email.com', 'phone' => '08901234567', 'status' => 'Disetujui',
                'onboarding_date' => '01 Agu 2025', 'onboarding_category' => 'BRI Cirebon', 'onboarding_status' => 'Sudah Dikunjungi', 'kantor_wilayah' => 'Jakarta 2',
                'nik' => '3901012012700009', 'business_name' => 'Dewi Fashion', 'business_type' => 'Toko Pakaian',
                'handphone' => '08901234567', 'business_address' => 'Jl. Pemuda 56, Jongol',
                'address' => 'Jl. Pemuda 56, Jongol, Cirebon', 'district' => 'Jongol', 'city' => 'Cirebon', 'province' => 'Jawa Barat',
                'validation_dukcapil' => 'Valid', 'validation_liveness' => 'Valid', 'scoring_location' => 'High', 'skor_simpanan' => 'High', 'skor_pinjaman' => 'High', 'skor_nasabah_rekomendasi' => 'High',
                'store_photo' => 'assets/images/Brilink2.png', 'document_photo' => 'assets/images/Brilink1.png', 'map_url' => 'https://maps.google.com/maps?q=-6.2750,106.8400',
                'business_address_document' => 'assets/images/doc_surat_izin_009.png', 'pks_document' => 'assets/files/pks_document_009.pdf',
                'visit_photo' => 'assets/images/visit_photo_009.png', 'visit_notes' => 'Kunjungan sukses. Semua dokumentasi lengkap dan sesuai.'
            ],
            [
                'date' => '01 Agu 2025', 'agent_name' => 'Budi Santoso', 'agent_id' => 'A-010',
                'email' => 'budi@email.com', 'phone' => '08012345678', 'status' => 'Disetujui',
                'onboarding_date' => '30 Jul 2025', 'onboarding_category' => 'BRI Cirebon', 'onboarding_status' => 'Sudah Dikunjungi', 'kantor_wilayah' => 'Jakarta 3',
                'nik' => '4001012011650010', 'business_name' => 'Budi Mart', 'business_type' => 'Minimart',
                'handphone' => '08012345678', 'business_address' => 'Jl. Ahmad Yani 23, Jongol',
                'address' => 'Jl. Ahmad Yani 23, Jongol, Cirebon', 'district' => 'Jongol', 'city' => 'Cirebon', 'province' => 'Jawa Barat',
                'validation_dukcapil' => 'Valid', 'validation_liveness' => 'Valid', 'scoring_location' => 'High', 'skor_simpanan' => 'High', 'skor_pinjaman' => 'High', 'skor_nasabah_rekomendasi' => 'High',
                'store_photo' => 'assets/images/Brilink1.png', 'document_photo' => 'assets/images/Brilink2.png', 'map_url' => 'https://maps.google.com/maps?q=-6.2900,106.8450',
                'business_address_document' => 'assets/images/doc_surat_izin_010.png', 'pks_document' => 'assets/files/pks_document_010.pdf',
                'visit_photo' => 'assets/images/visit_photo_010.png', 'visit_notes' => 'Kunjungan berhasil dilakukan. Status aktif dan siap beroperasi.'
            ],
        ];

        return view('onboarding', [
            'steps' => $steps,
            'checklist' => $checklist,
            'onboarding_submissions' => $onboarding_submissions,
        ]);
    }
}
