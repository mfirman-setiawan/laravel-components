@extends('layouts.app')

@section('content')
<div class="table-card">
    <div class="table-wrap">
        <table id="onboarding-table" class="table">
            <thead>
                <tr>
                    <th><span class="sort-mark">Tanggal Pengajuan</span></th>
                    <th>Nama Agen</th>
                    <th>ID Agen</th>
                    <th>Email</th>
                    <th>No. Telepon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($onboarding_submissions as $submission)
                    <tr>
                        <td>{{ $submission['date'] }}</td>
                        <td>{{ $submission['agent_name'] }}</td>
                        <td>{{ $submission['agent_id'] }}</td>
                        <td>{{ $submission['email'] }}</td>
                        <td>{{ $submission['phone'] }}</td>
                        <td>
                            <span class="status-pill {{ $submission['status'] === 'Disetujui' ? 'approved' : ($submission['status'] === 'Pending' ? 'pending' : 'rejected') }}">
                                {{ $submission['status'] }}
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn-detail detail-button" data-toggle="modal" data-target="#agentDetailModal"
                                data-agent-name="{{ $submission['agent_name'] }}"
                                data-agent-id="{{ $submission['agent_id'] }}"
                                data-email="{{ $submission['email'] }}"
                                data-phone="{{ $submission['phone'] }}"
                                data-nik="{{ $submission['nik'] }}"
                                data-business-name="{{ $submission['business_name'] }}"
                                data-business-type="{{ $submission['business_type'] }}"
                                data-onboarding-date="{{ $submission['onboarding_date'] }}"
                                data-onboarding-category="{{ $submission['onboarding_category'] }}"
                                data-onboarding-status="{{ $submission['onboarding_status'] }}"
                                data-kantor-wilayah="{{ $submission['kantor_wilayah'] }}"
                                data-address="{{ $submission['address'] }}"
                                data-district="{{ $submission['district'] }}"
                                data-city="{{ $submission['city'] }}"
                                data-province="{{ $submission['province'] }}"
                                data-validation-dukcapil="{{ $submission['validation_dukcapil'] }}"
                                data-validation-liveness="{{ $submission['validation_liveness'] }}"
                                data-scoring-location="{{ $submission['scoring_location'] }}"
                                data-skor-simpanan="{{ $submission['skor_simpanan'] }}"
                                data-skor-pinjaman="{{ $submission['skor_pinjaman'] }}"
                                data-skor-nasabah-rekomendasi="{{ $submission['skor_nasabah_rekomendasi'] }}"
                                data-store-photo="{{ $submission['store_photo'] }}"
                                data-document-photo="{{ $submission['document_photo'] }}"
                                data-map-url="{{ $submission['map_url'] }}">Detail</button>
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
            <span class="total-badge" id="total-data">{{ count($onboarding_submissions) }}</span>
        </div>
    </div>
</div>

<!-- Agent Detail Modal -->
<div class="modal fade" id="agentDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-left" role="document">
        <div class="modal-content ">
            <div class="modal-header" style="border-bottom: 1px solid #e3e8ef; padding: 20px;">
                <h5 class="modal-title" style="font-weight: 800; font-size: 18px; color: #1f2937;">Detail Agen</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="agent-detail-section">
                    <div class="section-title">Informasi Pengajuan</div>
                    <div class="detail-grid" id="applicationInfo" style="grid-template-columns: 1fr 1fr 1fr;">
                        <div class="detail-item">
                            <span class="detail-label">Tanggal Onboarding</span>
                            <span class="detail-value">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Cabang Pendaftaran</span>
                            <span class="detail-value">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Status</span>
                            <span class="detail-value" id="statusValue" style="display: inline-block;">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Kantor Wilayah</span>
                            <span class="detail-value">-</span>
                        </div>
                    </div>
                </div>

                <div class="agent-detail-section">
                    <div class="section-title">Identitas Agen & Info Usaha</div>
                    <div class="detail-grid" id="identityInfo">
                        <div class="detail-item">
                            <span class="detail-label">Nama Agen</span>
                            <span class="detail-value">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Nama Usaha</span>
                            <span class="detail-value">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">NIK</span>
                            <span class="detail-value">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Jenis Usaha</span>
                            <span class="detail-value">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">No. Handphone</span>
                            <span class="detail-value">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Email</span>
                            <span class="detail-value">-</span>
                        </div>
                    </div>
                </div>

                <div class="agent-detail-section">
                    <div class="section-title">Lokasi Agen</div>
                    <div class="location-grid">
                        <div class="detail-grid" id="locationInfo">
                            <div class="detail-item full-width">
                                <span class="detail-label">Alamat Usaha</span>
                                <span class="detail-value">-</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Kelurahan / Desa</span>
                                <span class="detail-value">-</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Kecamatan</span>
                                <span class="detail-value">-</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Kota / Kabupaten</span>
                                <span class="detail-value">-</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Provinsi</span>
                                <span class="detail-value">-</span>
                            </div>
                        </div>
                        <div class="map-container">
                            <div class="map-label">Lokasi</div>
                            <iframe id="locationMap" class="location-map" src="" frameborder="0" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>

                <div class="agent-detail-section">
                    <div class="section-title">Data Validasi & Scoring</div>
                    <div class="detail-grid" id="validationInfo" style="grid-template-columns: 1fr 1fr;">
                        <div class="detail-item">
                            <span class="detail-label">Pengecekan Dukcapil</span>
                            <span class="detail-value" id="validationDukcapil">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Skor Simpanan</span>
                            <span class="detail-value" id="skorSimpanan">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Pengecekan Liveness</span>
                            <span class="detail-value" id="validationLiveness">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Skor Pinjaman</span>
                            <span class="detail-value" id="skorPinjaman">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Skor Lokasi</span>
                            <span class="detail-value" id="scoringLocation">-</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Skor Nasabah Rekomendasi</span>
                            <span class="detail-value" id="skorNasabah">-</span>
                        </div>
                    </div>
                </div>

                <div class="agent-detail-section">
                    <div class="section-title">Dokumen & Lampiran</div>
                    <div class="document-section">
                        <div class="doc-group">
                            <div class="doc-label">Foto Usaha (Tampak Depan)</div>
                            <img id="storePhoto" src="assets/images/Brilink1.png" alt="Foto Usaha" class="doc-image">
                        </div>
                        <div class="doc-group">
                            <div class="doc-label">Foto Usaha (Tampak Dalam)</div>
                            <img id="documentPhoto" src="assets/images/Brilink1.png" alt="Foto Dokumen" class="doc-image">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e3e8ef; padding: 16px 20px; background: #f9fafb;">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border: 1px solid #d0d8e0; background: white; color: #3f4754; font-weight: 600; border-radius: 8px;">Kembali</button>
                <button type="button" class="btn btn-primary" style="background: #1d63b2; border: none; font-weight: 600; border-radius: 8px;">Simpan</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Debug: Check if modal element exists
    $(document).ready(function() {
        console.log('Modal element exists:', $('#agentDetailModal').length > 0);
        console.log('Detail buttons exist:', $('.detail-button').length);
    });

    $(document).on('click', '.detail-button', function() {
        console.log('Detail button clicked');
    });

    $(document).on('show.bs.modal', '#agentDetailModal', function(event) {
        console.log('Modal show event triggered');
        var button = $(event.relatedTarget);
        var modal = $(this);

        // Get data from button attributes
        var agentName = button.data('agent-name');
        var agentId = button.data('agent-id');
        var email = button.data('email');
        var phone = button.data('phone');
        var nik = button.data('nik');
        var businessName = button.data('business-name');
        var businessType = button.data('business-type');
        var onboardingDate = button.data('onboarding-date');
        var onboardingCategory = button.data('onboarding-category');
        var onboardingStatus = button.data('onboarding-status');
        var kantorWilayah = button.data('kantor-wilayah');
        var address = button.data('address');
        var district = button.data('district');
        var city = button.data('city');
        var province = button.data('province');
        var validationDukcapil = button.data('validation-dukcapil');
        var validationLiveness = button.data('validation-liveness');
        var scoringLocation = button.data('scoring-location');
        var skorSimpanan = button.data('skor-simpanan');
        var skorPinjaman = button.data('skor-pinjaman');
        var skorNasabah = button.data('skor-nasabah-rekomendasi');
        var storePhoto = button.data('store-photo');
        var documentPhoto = button.data('document-photo');
        var mapUrl = button.data('map-url');

        console.log('Agent data:', agentName, agentId);

        // Populate Informasi Pengajuan
        modal.find('#applicationInfo .detail-value').eq(0).text(onboardingDate);
        modal.find('#applicationInfo .detail-value').eq(1).text(onboardingCategory);
        var statusElement = modal.find('#statusValue');
        statusElement.text(onboardingStatus);
        var statusClass = onboardingStatus === 'Disetujui' ? 'badge-success' : (onboardingStatus === 'Pending' ? 'badge-warning' : (onboardingStatus === 'Belum Dikunjungi' ? 'badge-warning' : 'badge-danger'));
        statusElement.removeClass().addClass('detail-value ' + statusClass);
        modal.find('#applicationInfo .detail-value').eq(3).text(kantorWilayah);

        // Populate Identitas Agen & Info Usaha
        modal.find('#identityInfo .detail-value').eq(0).text(agentName);
        modal.find('#identityInfo .detail-value').eq(1).text(businessName);
        modal.find('#identityInfo .detail-value').eq(2).text(nik);
        modal.find('#identityInfo .detail-value').eq(3).text(businessType);
        modal.find('#identityInfo .detail-value').eq(4).text(phone);
        modal.find('#identityInfo .detail-value').eq(5).text(email);

        // Populate Lokasi Agen
        modal.find('#locationInfo .detail-value').eq(0).text(address);
        modal.find('#locationInfo .detail-value').eq(1).text(district);
        modal.find('#locationInfo .detail-value').eq(2).text(city);
        modal.find('#locationInfo .detail-value').eq(3).text(province);

        // Set Map URL
        modal.find('#locationMap').attr('src', 'https://www.google.com/maps?q=' + encodeURIComponent(address) + '&output=embed');

        // Populate Validasi & Scoring
        var validationDukcapilElement = modal.find('#validationDukcapil');
        validationDukcapilElement.text(validationDukcapil);
        validationDukcapilElement.removeClass().addClass('detail-value badge-' + (validationDukcapil === 'Valid' ? 'success' : 'danger'));

        var skorSimpananElement = modal.find('#skorSimpanan');
        skorSimpananElement.text(skorSimpanan);
        var simpananClass = skorSimpanan === 'High' ? 'success' : (skorSimpanan === 'Medium' ? 'warning' : 'danger');
        skorSimpananElement.removeClass().addClass('detail-value badge-' + simpananClass);

        var validationLivenessElement = modal.find('#validationLiveness');
        validationLivenessElement.text(validationLiveness);
        var livenessClass = validationLiveness === 'Valid' ? 'success' : (validationLiveness === 'Pending' ? 'warning' : 'danger');
        validationLivenessElement.removeClass().addClass('detail-value badge-' + livenessClass);

        var skorPinjamanElement = modal.find('#skorPinjaman');
        skorPinjamanElement.text(skorPinjaman);
        var pinjamanClass = skorPinjaman === 'High' ? 'success' : (skorPinjaman === 'Medium' ? 'warning' : 'danger');
        skorPinjamanElement.removeClass().addClass('detail-value badge-' + pinjamanClass);

        var scoringLocationElement = modal.find('#scoringLocation');
        scoringLocationElement.text(scoringLocation);
        var locationClass = scoringLocation === 'High' ? 'success' : (scoringLocation === 'Medium' ? 'warning' : 'danger');
        scoringLocationElement.removeClass().addClass('detail-value badge-' + locationClass);

        var skorNasabahElement = modal.find('#skorNasabah');
        skorNasabahElement.text(skorNasabah);
        var nasabahClass = skorNasabah === 'High' ? 'success' : (skorNasabah === 'Medium' ? 'warning' : 'danger');
        skorNasabahElement.removeClass().addClass('detail-value badge-' + nasabahClass);

        // Populate Documents
        modal.find('#storePhoto').attr('src', '{{ asset('') }}' + storePhoto);
        modal.find('#documentPhoto').attr('src', '{{ asset('') }}' + documentPhoto);
    });

    $(function () {
        const table = $('#onboarding-table').DataTable({
            paging: true,
            searching: false,
            info: false,
            lengthChange: false,
            pageLength: 10,
            ordering: true,
            order: [[0, 'desc']],
            columnDefs: [
                { orderable: false, targets: [6] }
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
