@extends('layouts.app')

@section('content')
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
            <input type="text" class="status-check-input" placeholder="Masukkan Nomor HP/Nama">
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
                        <input type="text" class="status-input" placeholder="Masukkan Nomor HP atau Nama Agen">
                        <button type="button" class="status-submit" data-dismiss="modal">Cari</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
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
@endpush
@endsection
