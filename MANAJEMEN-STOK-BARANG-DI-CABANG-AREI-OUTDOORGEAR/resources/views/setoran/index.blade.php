@extends('layouts.app')

@section('content')
<style>
    .layout { display: flex; flex-direction: row; }
    .content { flex: 1; padding: 16px; }
    .card { background: #fff; border-radius: 16px; box-shadow: 0 2px 4px rgba(0,0,0,.1); padding: 20px; }
    .btn-action { 
        padding: 10px 20px; background-color: #e30613; color: #fff; 
        border-radius: 12px; text-decoration: none; font-weight: 600; display: inline-flex; 
        margin-bottom: 20px;
    }
</style>

<x-navbar />

<div class="layout">
    <x-sidebar />

    <div class="content">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-0">Manajemen Setoran Cabang</h4>
            <a href="{{ route('setoran.create') }}" class="btn-action">
                + Buat Setoran Baru
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3" style="background:none; border-bottom: 1px solid #eee">
                <h6 class="m-0 font-weight-bold" style="color: #e30613">Riwayat Setoran ke Pusat</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead style="background: #E6091A; color: #fff;">
                            <tr>
                                <th>No. Invoice</th>
                                <th>Target Pusat</th>
                                <th>Akan Dibayar</th>
                                <th>Sisa Hutang</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($setorans as $s)
                            <tr>
                                <td>{{ $s->invoice_number }}</td>
                                <td>Rp {{ number_format($s->total_tagihan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($s->total_bayar, 0, ',', '.') }}</td>
                                <td><span class="text-danger">Rp {{ number_format($s->sisa_hutang, 0, ',', '.') }}</span></td>
                                <td>
                                    <span class="badge {{ $s->status_pembayaran == 'success' ? 'bg-success' : 'bg-warning' }}" style="color: #000">
                                        {{ $s->status_pembayaran }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('setoran.show', $s->id) }}" class="btn btn-sm {{ $s->status_pembayaran == 'pending' ? 'btn-success' : 'btn-secondary' }}">
                                        {{ $s->status_pembayaran == 'pending' ? 'Bayar' : 'Detail' }}
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center">Belum ada data setoran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection