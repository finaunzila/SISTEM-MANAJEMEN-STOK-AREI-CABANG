@extends('layouts.app')

@section('content')
<style>
    .layout {
        display: flex;
        flex-direction: row;
    }

    .content {
        flex: 1;
        padding: 24px;
        background-color: #f8f9fa;
    }

    .card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 30px;
        max-width: 600px; /* Supaya form tidak terlalu lebar */
    }

    .form-group {
        margin-bottom: 20px; /* Ini yang bikin tidak dempet */
    }

    .form-label {
        display: block;
        font-weight: 700;
        margin-bottom: 10px;
        color: #333;
        font-size: 14px;
    }

    .input-group {
        display: flex;
        align-items: center;
        border: 1px solid #ced4da;
        border-radius: 8px;
        overflow: hidden;
    }

    .input-addon {
        background-color: #e9ecef;
        padding: 10px 15px;
        color: #495057;
        font-weight: 600;
        border-right: 1px solid #ced4da;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: none;
        outline: none;
        font-size: 15px;
    }

    .form-control:focus {
        background-color: #fff;
    }

    .footer-actions {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-top: 30px;
    }

    .btn-submit {
        background-color: #e30613; /* Merah Arei */
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        border: none;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-submit:hover {
        background-color: #b3050f;
    }

    .btn-back {
        color: #6c757d;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }
</style>

<x-navbar />

<div class="layout">
    <x-sidebar />

    <div class="content">
        <div class="card">
            <h3 style="color: #e30613; margin-bottom: 25px; font-weight: 800;">
                Form Setoran Bulanan
            </h3>

            <form action="{{ route('setoran.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Target Setoran Bulan Ini</label>
                    <div class="input-group">
                        <span class="input-addon">Rp</span>
                        <input type="text" class="form-control" value="20.000.000" readonly style="background-color: #f1f3f5;">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nominal yang Akan Disetor</label>
                    <div class="input-group">
                        <span class="input-addon">Rp</span>
                        <input type="number" name="nominal" class="form-control" placeholder="Masukkan angka saja, misal: 15000000" required>
                    </div>
                </div>

                <div class="footer-actions">
                    <a href="{{ route('setoran.index') }}" class="btn-back">Kembali</a>
                    <button type="submit" class="btn-submit">
                        Lanjutkan ke Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection