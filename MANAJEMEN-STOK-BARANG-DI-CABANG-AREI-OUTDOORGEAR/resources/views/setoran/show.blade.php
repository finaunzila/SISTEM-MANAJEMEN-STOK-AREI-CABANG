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
        padding: 24px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 200px 1fr;
        gap: 15px;
        margin-top: 20px;
        font-size: 15px;
    }

    .detail-label {
        font-weight: 600;
        color: #555;
    }

    .badge-status {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    .bg-pending { background: #FFEeba; color: #856404; }
    .bg-success { background: #D4EDDA; color: #155724; }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #E6091A;
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 15px;
    }
</style>

<x-navbar />

<div class="layout">
    <x-sidebar />

    <div class="content">
        <a href="{{ route('setoran.index') }}" class="btn-back">
            <i class="fa fa-arrow-left"></i> Kembali ke Riwayat
        </a>

        <div class="card">
            <h4 style="color: #E6091A; border-bottom: 2px solid #f4f4f4; padding-bottom: 10px;">
                Detail Setoran Cabang
            </h4>

            <div class="detail-grid">
                <div class="detail-label">No. Invoice</div>
                <div>: {{ $setoran->invoice_number }}</div>

                <div class="detail-label">Tanggal Pengajuan</div>
                <div>: {{ $setoran->created_at->format('d M Y, H:i') }}</div>

                <div class="detail-label">Target Pusat</div>
                <div>: <strong>Rp {{ number_format($setoran->total_tagihan, 0, ',', '.') }}</strong></div>

                <div class="detail-label">Nominal Disetor</div>
                <div style="color: #28a745; font-weight: 700;">
                    : Rp {{ number_format($setoran->total_bayar, 0, ',', '.') }}
                </div>

                <div class="detail-label">Sisa Hutang</div>
                <div style="color: #E6091A; font-weight: 700;">
                    : Rp {{ number_format($setoran->sisa_hutang, 0, ',', '.') }}
                </div>

                <div class="detail-label">Status Pembayaran</div>
                <div>: 
                    <span class="badge-status {{ $setoran->status_pembayaran == 'success' ? 'bg-success' : 'bg-pending' }}">
                        {{ strtoupper($setoran->status_pembayaran) }}
                    </span>
                </div>
            </div>

            @if($setoran->status_pembayaran == 'pending')
    <div style="margin-top: 30px; padding: 15px; background: #fdf2f2; border-radius: 8px; border-left: 4px solid #E6091A;">
        <p style="margin: 0; font-size: 14px; color: #333;">
            <strong>Instruksi Pembayaran:</strong><br>
            Silakan lakukan transfer ke rekening pusat senilai nominal disetor. 
            Sisa hutang akan otomatis diakumulasi ke periode berikutnya.
        </p>
        
        <button id="pay-button" class="btn-action" style="margin-top: 15px; background: #E6091A; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer;">
            Konfirmasi Pembayaran
        </button>
    </div>
@endif
        </div>
    </div>
</div>
<script type="text/javascript"
  src="https://app.sandbox.midtrans.com/snap/snap.js"
  data-client-key="{{ config('midtrans.client_key') }}"></script>

<script type="text/javascript">
  // Pakai window.onload supaya aman
  window.onload = function() {
    var payButton = document.getElementById('pay-button');
    if (payButton) {
        payButton.addEventListener('click', function () {
            window.snap.pay('{{ $snapToken }}', {
                onSuccess: function(result){ window.location.href = "{{ route('setoran.success', $setoran->id) }}"; },
                onPending: function(result){ alert("Menunggu pembayaran!"); },
                onError: function(result){ alert("Pembayaran gagal!"); }
            });
        });
    }
  };
</script>
@endsection