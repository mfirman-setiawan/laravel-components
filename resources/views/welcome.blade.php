@extends('layouts.app')

@section('content')
<style>
    .top-actions {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
    }

    .open-agent-choice-button {
        border: 0;
        border-radius: 14px;
        background: #0b5cab;
        color: #ffffff;
        font-size: 15px;
        font-weight: 700;
        padding: 14px 22px;
        cursor: pointer;
        transition: all 0.18s ease;
        box-shadow: 0 12px 28px rgba(11, 92, 171, 0.2);
    }

    .open-agent-choice-button:hover {
        background: #0c4e90;
        transform: translateY(-1px);
    }

    .open-form-page-button {
        border: 2px solid #0b5cab;
        border-radius: 14px;
        background: #ffffff;
        color: #0b5cab;
        font-size: 15px;
        font-weight: 700;
        padding: 12px 20px;
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .open-form-page-button:hover {
        background: #f2f7fd;
        color: #0b5cab;
        text-decoration: none;
    }

    .hero-grid {
        display: grid;
        grid-template-columns: 3fr 2fr;
        gap: 28px;
        margin-bottom: 28px;
        align-items: stretch;
    }

    .hero-card {
        background: #ffffff;
        border-radius: 26px;
        padding: 42px 0 42px 46px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0;
        box-shadow: 0 20px 45px rgba(29, 63, 110, 0.09);
        overflow: hidden;
        min-height: 280px;
    }

    .hero-content {
        max-width: 560px;
    }

    .hero-title {
        font-size: 28px;
        font-weight: 800;
        color: #111418;
        margin-bottom: 20px;
    }

    .hero-text {
        font-size: 16px;
        line-height: 1.5;
        color: #4b4f57;
        margin-bottom: 20px;
    }

    .hero-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 200px;
        height: 54px;
        border-radius: 16px;
        background: #005aaa;
        color: #ffffff;
        font-size: 16px;
        font-weight: 700;
        text-decoration: none;
        border: 0;
        cursor: pointer;
        box-shadow: 0 18px 30px rgba(0, 90, 170, 0.18);
        transition: background 0.18s ease, transform 0.18s ease;
    }

    .hero-button:hover {
        background: #0c4e90;
        transform: translateY(-1px);
        color: #ffffff;
    }

    .hero-art {
        flex-shrink: 0;
        align-self: stretch;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        min-width: 280px;
        margin-right: 0;
        position: relative;
    }

    .hero-art img {
        width: 100%;
        max-width: 280px;
        height: auto;
        position: absolute;
        right: -40px;
    }

    .status-check-card {
        min-height: 280px;
        border-radius: 26px;
        padding: 42px 38px;
        background-color: #255585;
        background-image: url('{{ asset('assets/images/frame-card.png') }}');
        background-size: cover;
        background-position: center;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .status-check-title {
        font-size: 24px;
        font-weight: 800;
        color: #ffffff;
        margin: 0;
    }

    .status-check-text {
        font-size: 14px;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.86);
        margin-top: 6px;
    }

    .status-check-form {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 20px;
    }

    .status-check-input {
        flex: 1;
        height: 50px;
        border: 0;
        border-radius: 14px;
        padding: 0 16px;
        font-size: 14px;
    }

    .status-check-button {
        height: 50px;
        border: 0;
        border-radius: 14px;
        background: #ffffff;
        color: #255585;
        font-size: 14px;
        font-weight: 700;
        padding: 0 28px;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .status-check-button:hover {
        background: #f2f7fd;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px;
        margin-bottom: 28px;
    }

    .summary-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        box-shadow: 0 18px 44px rgba(15, 23, 42, 0.06);
    }

    .summary-value {
        font-size: 44px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .summary-label {
        font-size: 13px;
        color: #7c8798;
        font-weight: 600;
    }

    .summary-icon-wrap {
        min-width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .summary-icon-wrap img {
        max-width: 100%;
        max-height: 100%;
    }

    .summary-card.review .summary-value {
        color: #005aaa;
    }

    .summary-card.approved .summary-value {
        color: #31b38c;
    }

    .summary-card.rejected .summary-value {
        color: #eb3a34;
    }

    .stats-section {
        background: #ffffff;
        border-radius: 20px;
        padding: 28px;
        margin-bottom: 28px;
        box-shadow: 0 18px 44px rgba(15, 23, 42, 0.06);
    }

    .stats-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 28px;
    }

    .stats-title {
        font-size: 18px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }

    .stats-chart {
        display: flex;
        gap: 20px;
        height: 280px;
    }

    .stats-y-axis {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-width: 40px;
        padding-right: 16px;
    }

    .stats-y-label {
        font-size: 12px;
        color: #7c8798;
        font-weight: 600;
    }

    .stats-plot {
        flex: 1;
        display: flex;
        align-items: flex-end;
        gap: 16px;
        border-left: 2px solid #e3e8ef;
        padding-left: 20px;
    }

    .stats-bar-group {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }

    .stats-bar {
        width: 100%;
        height: calc(var(--value) * 7px);
        border-radius: 6px 6px 0 0;
        background: linear-gradient(180deg, #1d63b2 0%, #0b5cab 100%);
    }

    .stats-x-label {
        font-size: 12px;
        color: #7c8798;
        font-weight: 600;
        text-align: center;
    }

    .table-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 18px 44px rgba(15, 23, 42, 0.06);
    }

    .table-wrap {
        overflow-x: auto;
        margin-bottom: 20px;
    }

    .table {
        width: 100%;
        margin: 0;
        font-size: 14px;
    }

    .table tbody tr {
        border-bottom: 1px solid #e3e8ef;
    }

    .table tbody tr:hover {
        background: #fbfcfe;
    }

    .table th {
        padding: 16px 14px;
        background: #f4f7fb;
        border-bottom: 2px solid #e3e8ef;
        font-weight: 700;
        color: #4b5563;
        text-align: left;
        font-size: 13px;
    }

    .table td {
        padding: 16px 14px;
        color: #3f4754;
    }

    .sort-mark {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .sort-mark::after {
        content: "↑↓";
        font-size: 16px;
        font-weight: 700;
        letter-spacing: -1px;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 120px;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    .status-pill.approved {
        color: #31b38c;
        background: #e4f6f1;
    }

    .status-pill.rejected {
        color: #eb3a34;
        background: #fde9e7;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 120px;
        height: 40px;
        border: 2px solid #1d63b2;
        border-radius: 12px;
        color: #1d63b2;
        background: #ffffff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .btn-detail:hover {
        color: #ffffff;
        background: #1d63b2;
        text-decoration: none;
    }

    .table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 20px 0 8px;
        flex-wrap: wrap;
    }

    .footer-length,
    .footer-total {
        display: flex;
        align-items: center;
        gap: 14px;
        color: #20242c;
        font-size: 14px;
        font-weight: 600;
    }

    .footer-total {
        color: #7c8798;
    }

    .length-options {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .length-btn {
        border: 0;
        background: transparent;
        color: #303845;
        font-size: 14px;
        font-weight: 600;
        padding: 8px 12px;
        border-radius: 8px;
        min-width: 40px;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .length-btn.active {
        background: #1d63b2;
        color: #ffffff;
    }

    .length-btn:hover {
        background: #f4f7fb;
    }

    .footer-pagination {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .page-nav {
        border: 2px solid #e3e8ef;
        background: #ffffff;
        color: #3f4754;
        width: 40px;
        height: 40px;
        border-radius: 8px;
        font-size: 18px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .page-nav:hover:not(:disabled) {
        background: #f4f7fb;
        border-color: #1d63b2;
        color: #1d63b2;
    }

    .page-nav:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .page-box {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #3f4754;
    }

    .page-current {
        font-weight: 700;
        color: #1f2937;
    }

    .total-badge {
        font-weight: 700;
        color: #1d63b2;
        background: #e7f0fb;
        padding: 2px 8px;
        border-radius: 6px;
        display: inline-block;
    }

    /* Modal Styles */
    .modal-content {
        border-radius: 20px !important;
        border: 0 !important;
    }

    .modal-body {
        padding: 40px !important;
    }

    .agent-choice-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 28px;
    }

    .agent-choice-title {
        font-size: 22px;
        font-weight: 800;
        color: #1b1f24;
        margin: 0;
    }

    .agent-choice-close {
        border: 0;
        background: transparent;
        color: #c7ccd4;
        font-size: 36px;
        line-height: 1;
        padding: 0;
        cursor: pointer;
    }

    .agent-choice-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 30px;
    }

    .agent-choice-card {
        border: 3px solid #e3e3e3;
        border-radius: 20px;
        background: #ffffff;
        padding: 28px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
        transition: all 0.18s ease;
        text-align: center;
    }

    .agent-choice-card:hover {
        border-color: #1d63b2;
        box-shadow: 0 16px 36px rgba(29, 99, 178, 0.12);
    }

    .agent-choice-image {
        width: 100%;
        max-width: 280px;
        height: 200px;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .agent-choice-image img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .agent-choice-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #1b1f24;
        margin-bottom: 8px;
    }

    .agent-choice-card-text {
        font-size: 13px;
        color: #6c727d;
        margin-bottom: 20px;
        line-height: 1.5;
    }

    .agent-choice-card-button {
        width: 100%;
        border: 0;
        border-radius: 12px;
        background: #1d63b2;
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        padding: 12px 20px;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .agent-choice-card-button:hover {
        background: #0b5cab;
        transform: translateY(-1px);
    }

    .agent-modal-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 24px;
        display: block;
    }

    .agent-modal-content {
        text-align: center;
    }

    .agent-modal-title {
        font-size: 18px;
        font-weight: 800;
        color: #1b1f24;
        margin: 0 0 16px;
    }

    .agent-modal-text {
        font-size: 14px;
        color: #6c727d;
        margin-bottom: 24px;
        line-height: 1.6;
    }

    .agent-modal-buttons {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }

    .agent-modal-button {
        border: 0;
        border-radius: 12px;
        padding: 12px 20px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .agent-modal-button.primary {
        background: #1d63b2;
        color: #ffffff;
    }

    .agent-modal-button.primary:hover {
        background: #0b5cab;
    }

    .agent-modal-button.secondary {
        border: 2px solid #e3e3e3;
        background: #ffffff;
        color: #1b1f24;
    }

    .agent-modal-button.secondary:hover {
        background: #f4f7fb;
        border-color: #1d63b2;
    }

    .submission-status-form {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 16px;
    }

    .status-input {
        width: 100%;
        max-width: 340px;
        height: 48px;
        border: 2px solid #e3e3e3;
        border-radius: 12px;
        padding: 0 16px;
        font-size: 14px;
    }

    .status-submit {
        border: 0;
        border-radius: 12px;
        background: #1d63b2;
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        padding: 12px 40px;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .status-submit:hover {
        background: #0b5cab;
        transform: translateY(-1px);
    }

    @media (max-width: 768px) {
        .hero-grid {
            grid-template-columns: 1fr;
        }

        .hero-art {
            display: none;
        }

        .stats-chart {
            flex-direction: column;
            height: auto;
        }

        .agent-choice-grid {
            grid-template-columns: 1fr;
        }

        .agent-modal-buttons {
            grid-template-columns: 1fr;
        }
    }
</style>

@php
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
@endphp

<div class="top-actions">
    <button type="button" class="open-agent-choice-button" data-toggle="modal" data-target="#agentChoiceModal">
        Buka Modal Daftar Agen
    </button>
    <a href="#" class="open-form-page-button" data-toggle="modal" data-target="#submissionStatusModal">Cek Status</a>
</div>

<div class="hero-grid">
    <div class="hero-card">
        <div class="hero-content">
            <div class="hero-title">BRILink Mobile</div>
            <div class="hero-text">
                Lakukan pendaftaran agen sekarang juga hanya dengan menekan tombol di bawah ini
            </div>
            <button type="button" class="hero-button" data-toggle="modal" data-target="#agentRegistrationModal">Daftarkan Agen</button>
        </div>
        <div class="hero-art">
            <img src="{{ asset('assets/icons/hand.png') }}" alt="BRILink Mobile">
        </div>
    </div>

    <div class="status-check-card">
        <div>
            <div class="status-check-title">Cek Status Pengajuan</div>
            <div class="status-check-text">
                Cek status pengajuan yang sudah Anda ajukan sebelumnya.
            </div>
        </div>
        <form class="status-check-form">
            <input
                type="text"
                class="status-check-input"
                placeholder="Masukkan Nomor HP/Nama"
            >
            <button type="button" class="status-check-button" data-toggle="modal" data-target="#submissionStatusModal">Cek</button>
        </form>
    </div>
</div>

<div class="summary-grid">
    @foreach ($summaryCards as $card)
        <div class="summary-card {{ $card['class'] }}">
            <div>
                <div class="summary-value">{{ $card['value'] }}</div>
                <div class="summary-label">{{ $card['label'] }}</div>
            </div>
            <div class="summary-icon-wrap">
                <img src="{{ asset($card['icon']) }}" alt="{{ $card['label'] }}">
            </div>
        </div>
    @endforeach
</div>

<div class="stats-section">
    <div class="stats-header">
        <div class="stats-title">Statistik Pendaftaran Agen</div>
    </div>

    <div class="stats-chart">
        <div class="stats-y-axis">
            <div class="stats-y-label">40</div>
            <div class="stats-y-label">30</div>
            <div class="stats-y-label">20</div>
            <div class="stats-y-label">10</div>
            <div class="stats-y-label">0</div>
        </div>
        <div class="stats-plot">
            @foreach ($statistics as $stat)
                <div class="stats-bar-group">
                    <div class="stats-bar" style="--value: {{ $stat['value'] }};"></div>
                    <div class="stats-x-label">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="table-card">
    <div class="table-wrap">
        <table id="submission-table" class="table">
            <thead>
                <tr>
                    <th><span class="sort-mark">Tanggal Pengajuan</span></th>
                    <th>Pemeriksa</th>
                    <th>Pemutus</th>
                    <th>Jumlah Agen</th>
                    <th>Status Pengajuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($submissions as $submission)
                    <tr>
                        <td>{{ $submission['date'] }}</td>
                        <td>{{ $submission['reviewer'] }}</td>
                        <td>{{ $submission['decision'] }}</td>
                        <td>{{ $submission['agents'] }}</td>
                        <td>
                            <span class="status-pill {{ $submission['status'] === 'Disetujui' ? 'approved' : 'rejected' }}">
                                {{ $submission['status'] }}
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn-detail" data-toggle="modal" data-target="#submissionStatusModal">Detail</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <div class="footer-length">
            <span>Jumlah list per halaman</span>
            <div class="length-options" id="length-options">
                <button type="button" class="length-btn active" data-length="10">10</button>
                <button type="button" class="length-btn" data-length="15">15</button>
                <button type="button" class="length-btn" data-length="25">25</button>
            </div>
        </div>

        <div class="footer-pagination">
            <button type="button" class="page-nav" id="page-prev" aria-label="Sebelumnya">&lsaquo;</button>
            <div class="page-box">
                <span class="page-current" id="page-current">1</span>
                <span class="page-total" id="page-total">of 1</span>
            </div>
            <button type="button" class="page-nav" id="page-next" aria-label="Berikutnya">&rsaquo;</button>
        </div>

        <div class="footer-total">
            <span>Total Data</span>
            <span class="total-badge" id="total-data">{{ count($submissions) }}</span>
        </div>
    </div>
</div>

<!-- Agent Choice Modal -->
<div class="modal fade" id="agentChoiceModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="agent-choice-header">
                    <h5 class="agent-choice-title">Daftar Agen BRILink Mobile</h5>
                    <button type="button" class="agent-choice-close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="agent-choice-grid">
                    <div class="agent-choice-card">
                        <div class="agent-choice-image">
                            <img src="{{ asset('assets/images/Brilink1.png') }}" alt="Agen BRILink Umum">
                        </div>
                        <div class="agent-choice-card-title">Agen BRILink Umum</div>
                        <div class="agent-choice-card-text">
                            Nasabah Bank BRI dan belum menjadi nasabah PNM
                        </div>
                        <button type="button" class="agent-choice-card-button" data-dismiss="modal">
                            Daftar Agen BRILink Umum
                        </button>
                    </div>

                    <div class="agent-choice-card">
                        <div class="agent-choice-image">
                            <img src="{{ asset('assets/images/Brilink2.png') }}" alt="Agen BRILink PNM">
                        </div>
                        <div class="agent-choice-card-title">Agen BRILink PNM</div>
                        <div class="agent-choice-card-text">
                            Nasabah PNM Mekaar yang diajukan dari PNM
                        </div>
                        <button type="button" class="agent-choice-card-button" data-dismiss="modal">
                            Daftar Agen BRILink PNM
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Agent Registration Modal -->
<div class="modal fade" id="agentRegistrationModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="agent-modal-content">
                    <img src="{{ asset('assets/icons/informasi.png') }}" alt="Informasi" class="agent-modal-icon">
                    <h5 class="agent-modal-title">Pendaftaran Agen Berhasil</h5>
                    <p class="agent-modal-text">
                        Agen telah berhasil didaftarkan. Tim kami akan segera melakukan verifikasi data yang Anda kirimkan. Terima kasih telah mempercayai kami.
                    </p>
                    <div class="agent-modal-buttons">
                        <button type="button" class="agent-modal-button secondary" data-dismiss="modal">Kembali</button>
                        <button type="button" class="agent-modal-button primary" data-dismiss="modal">Selesai</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Submission Status Modal -->
<div class="modal fade" id="submissionStatusModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="agent-modal-content">
                    <h5 class="agent-modal-title">Cek Status Pengajuan</h5>
                    <form class="submission-status-form">
                        <input
                            type="text"
                            class="status-input"
                            placeholder="Masukkan Nomor HP atau Nama Agen"
                        >
                        <button type="button" class="status-submit" data-dismiss="modal">Cari</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(function () {
        const table = $('#submission-table').DataTable({
            paging: true,
            searching: false,
            info: false,
            lengthChange: false,
            pageLength: 10,
            ordering: true,
            order: [[0, 'desc']],
            columnDefs: [
                { orderable: false, targets: [5] }
            ],
            dom: 't'
        });

        function syncPagination() {
            const info = table.page.info();
            $('#page-current').text(info.page + 1);
            $('#page-total').text('of ' + info.pages);
            $('#total-data').text(info.recordsTotal);
            $('#page-prev').prop('disabled', info.page === 0);
            $('#page-next').prop('disabled', info.page >= info.pages - 1);
        }

        $('#length-options').on('click', '.length-btn', function () {
            const length = Number($(this).data('length'));
            $('.length-btn').removeClass('active');
            $(this).addClass('active');
            table.page.len(length).draw();
        });

        $('#page-prev').on('click', function () {
            table.page('previous').draw('page');
        });

        $('#page-next').on('click', function () {
            table.page('next').draw('page');
        });

        table.on('draw', syncPagination);
        syncPagination();
    });
</script>
@endsection
