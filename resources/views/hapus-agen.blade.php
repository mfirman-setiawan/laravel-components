@extends('layouts.app')

@section('content')
<div class="hapus-agen-container">
    <h2 class="hapus-agen-title">Manajemen Penghapusan Agen</h2>

    <table class="agent-table">
        <thead>
            <tr>
                <th>ID Agen</th>
                <th>Nama Agen</th>
                <th>Status</th>
                <th>Tanggal Registrasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($agents as $agent)
                <tr>
                    <td>{{ $agent['id'] }}</td>
                    <td>{{ $agent['name'] }}</td>
                    <td>
                        <span class="status-badge {{ $agent['status'] === 'Aktif' ? 'active' : 'inactive' }}">
                            {{ $agent['status'] }}
                        </span>
                    </td>
                    <td>{{ $agent['date'] }}</td>
                    <td><button class="btn-delete">Hapus</button></td>
                </tr>
            @endforeach
@endsection
