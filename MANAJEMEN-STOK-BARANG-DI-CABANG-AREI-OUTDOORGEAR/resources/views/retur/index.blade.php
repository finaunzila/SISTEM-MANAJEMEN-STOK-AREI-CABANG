@extends('layouts.app')

@section('content')
<style>
    .layout {
        display: flex;
        flex-direction: row;
    }

    .content {
        flex: 1;
        padding: 16px;
    }

    .card {
        width: 100%;
        background-color: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .action-buttons {
        display: flex;
        gap: 16px;
        padding: 20px;
    }

    .btn-action {
        padding: 12px 22px;
        background-color: #e30613;
        color: #fff;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(0,0,0,.15);
    }

    .btn-action:hover {
        opacity: .9;
    }

    .search-wrapper {
        margin-top: 16px;
    }

    .search-wrapper input {
        width: 50%;
        padding: 12px 16px 12px 30px;
        border-radius: 12px;
        border: 1px solid #000;
        opacity: .5;
        outline: none;
    }

    .table-wrapper {
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .table-header table,
    .table-body table {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
    }

    .table-body {
        max-height: 260px;
        overflow-y: auto;
    }

    .table-header th {
        padding: 10px;
        text-align: center;
        font-size: .85rem;
        font-weight: 600;
        color: #fff;
        background-color: #E6091A;
    }

    .table-body td {
        padding: 14px 12px;
        border-bottom: 1px solid #e9ecef;
        text-align: center;
        font-size: .9rem;
    }

    .table-body tr:nth-child(even) {
        background: #DCDCDC;
    }

    .badge-success {
        background: #97EF94;
        color: #000;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 13px;
    }
</style>

<x-navbar />

<div class="layout">
    <x-sidebar />

    <div class="content">
        <h4>Retur</h4>

        <div class="layout" style="margin-top:10px">
            <div class="card">
                <div class="action-buttons">
                    <a href="{{ route('retur.create') }}" class="btn-action">+ Tambah Retur</a>
                </div>
            </div>
        </div>

        <div class="search-wrapper">
            <input type="text" placeholder="Cari Kode Retur atau Nama Barang">
        </div>

        <div class="card" style="margin-top:20px;padding:20px;height:345px">
            <div class="table-wrapper">

                <div class="table-header">
                    <table>
                        <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Nama Barang</th>
                                <th>Alasan</th>
                                <th>Satuan</th>
                                <th>Unit</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>

                <div class="table-body">
                    <table>
                        <tbody>
                            @forelse($retur as $r)
                            <tr>
                                <td>{{ $r->sku ?? '-' }}</td>
                                <td>{{ $r->nama_barang ?? '-' }}</td>
                                <td>{{ $r->alasan_retur }}</td>
                                <td>{{ $r->satuan ?? 'PCS' }}</td>
                                <td>{{ $r->jumlah_retur }}</td>
                                <td>
                                    <span class="badge-success">Sukses</span>
                                </td>
                                <td>
                                    <div style="display:flex;gap:10px;justify-content:center">
                                        <a href="{{ route('retur.edit',$r->id_retur) }}">
                                            <img src="{{ asset('images/pencil-icon.png') }}" width="20">
                                        </a>
                                        <form method="POST"
                                              action="{{ route('retur.destroy',$r->id_retur) }}"
                                              onsubmit="return confirm('Hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button style="background:none;border:none">
                                                <img src="{{ asset('images/trash-icon.png') }}" width="20">
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" style="height:260px;color:#999">
                                    Data retur masih kosong
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
