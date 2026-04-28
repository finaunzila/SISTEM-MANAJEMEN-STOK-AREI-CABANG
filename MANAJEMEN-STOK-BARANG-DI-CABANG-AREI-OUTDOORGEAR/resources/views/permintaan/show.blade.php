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

    .table-wrapper {
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
    }

    .table-header table,
    .table-body table {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
    }

    .table-body {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .table-header th {
        padding: 10px;
        text-align: center;
        font-weight: 600;
        font-size: 0.85rem;
        color: #fff;
        background-color: #E6091A;
    }

    .table-body td {
        padding: 14px 12px;
        border-bottom: 1px solid #e9ecef;
        text-align: center;
        font-size: 0.9rem;
    }

    .table-body tbody tr:nth-child(even) {
        background-color: #DCDCDC;
    }

    .col-no { width: 5%; }
    .col-nama { width: 40%; }
    .col-jumlah { width: 20%; }
</style>

<x-navbar />

<div class="layout">
    <x-sidebar />

    <div class="content">

        {{-- CARD INFORMASI --}}
        <div class="layout" style="margin-top:10px; gap:20px;">
            <div class="card" style="padding:20px">
                <h4>Detail Permintaan Stok</h4>

                <div style="
                    display: grid;
                    grid-template-columns: auto 1fr;
                    gap: 12px 20px;
                    font-size: 14px;
                    margin-top: 16px;
                ">
                    <span>ID Permintaan</span>
                    <span>: &nbsp PMT-{{ $permintaan->id }}</span>

                    <span>Cabang</span>
                    <span>: &nbsp {{ $permintaan->cabang }}</span>

                    <span>Admin Pengaju</span>
                    <span>: &nbsp {{ $permintaan->admin->name ?? '-' }}</span>

                    <span>Tanggal Permintaan</span>
                    <span>: &nbsp {{ \Carbon\Carbon::parse($permintaan->tanggal_permintaan)->format('d/m/Y') }}</span>

                    <span>Status</span>
                    <span>:
                        @if($permintaan->status === 'pending')
                            <span style="color:#856404;font-weight:600">Pending</span>
                        @elseif($permintaan->status === 'disetujui')
                            <span style="color:#155724;font-weight:600">Disetujui</span>
                        @else
                            <span style="color:#721c24;font-weight:600">Ditolak</span>
                        @endif
                    </span>

                    @if($permintaan->alasan)
                    <span>Alasan</span>
                    <span>: &nbsp {{ $permintaan->alasan }}</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- TABEL DETAIL --}}
        <h4 style="margin-top:24px;margin-bottom:8px">
            Daftar Barang Diminta
        </h4>

        <div class="card" style="height:345px; margin-top:20px; padding:20px">
            <div class="table-wrapper">

                <div class="table-header">
                    <table>
                        <thead>
                            <tr>
                                <th class="col-no">No</th>
                                <th class="col-nama">Nama Produk</th>
                                <th class="col-jumlah">Jumlah</th>
                            </tr>
                        </thead>
                    </table>
                </div>

                <div class="table-body">
                    <table>
                        <tbody>
                            @forelse($permintaan->details as $i => $d)
                            <tr>
                                <td class="col-no">{{ $i + 1 }}</td>
                                <td class="col-nama">{{ $d->produk->nama_produk ?? '-' }}</td>
                                <td class="col-jumlah">{{ $d->qty }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3">Tidak ada barang diminta</td>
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