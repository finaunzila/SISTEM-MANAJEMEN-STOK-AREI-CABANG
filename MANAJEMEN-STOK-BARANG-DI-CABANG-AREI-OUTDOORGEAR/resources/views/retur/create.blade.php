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
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        padding: 16px;
    }

    .form-input {
        width: 100%;
        border: 1px solid #000;
        padding: 6px;
        border-radius: 5px;
        font-size: 14px;
    }

    .btn-primary-red {
        background: #E6091A;
        color: #fff;
        padding: 10px 20px;
        border-radius: 15px;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 8px rgba(0,0,0,.2);
    }

    .btn-cancel {
        background: #ccc;
        padding: 10px 20px;
        border-radius: 15px;
        border: none;
        cursor: pointer;
    }
</style>

<x-navbar />

<div class="layout">
    <x-sidebar />

    <div class="content">
        <h4>Tambah Retur Barang</h4>

        <form action="{{ route('retur.store') }}" method="POST">
            @csrf

            <div class="layout" style="margin-top:10px;gap:20px">

                <!-- KIRI -->
                <div class="card" style="width:60%">
                    <p>Informasi Retur</p>

                    <div style="margin-top:15px">
                        <p style="font-size:14px">Kategori Barang</p>
                        <select name="kategori" class="form-input" required>
                            <option value="">Pilih Kategori</option>
                            <option>Botol</option>
                            <option>Tenda</option>
                            <option>Jaket</option>
                            <option>Matras</option>
                        </select>
                    </div>

                    <div style="margin-top:10px">
                        <p style="font-size:14px">Kode Retur</p>
                        <input type="text" class="form-input" value="Otomatis" readonly>
                    </div>

                    <div style="margin-top:10px">
                        <p style="font-size:14px">Tanggal Retur</p>
                        <input type="date" name="tanggal_retur" class="form-input" required>
                    </div>
                </div>

                <!-- KANAN -->
                <div class="card" style="width:100%">
                    <p>Detail Barang Retur</p>

                    <div style="margin-top:15px">
                        <p style="font-size:14px">Nama Barang</p>
                        <input name="nama_barang" type="text" class="form-input" placeholder="Tuliskan nama barang">
                    </div>

                    <div style="margin-top:10px;display:flex;gap:20px">
                        <div style="width:100%">
                            <p style="font-size:14px">Jumlah</p>
                            <input name="jumlah_retur" type="number" class="form-input" required>
                        </div>

                        <div style="width:100%">
                            <p style="font-size:14px">Satuan</p>
                            <input name="satuan" type="text" class="form-input" placeholder="PCS / Unit">
                        </div>
                    </div>

                    <div style="margin-top:10px">
                        <p style="font-size:14px">Alasan Retur</p>
                        <input name="alasan_retur" type="text" class="form-input" required>
                    </div>
                </div>
            </div>

            <!-- BUTTON -->
            <div style="margin-top:20px;display:flex;justify-content:end;gap:20px">
                <a href="{{ route('retur.index') }}" class="btn-cancel">Batal</a>

                <button type="submit" class="btn-primary-red">
                    <img src="{{ asset('images/btn-simpan.png') }}" width="20">
                    <span>Simpan Retur</span>
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
