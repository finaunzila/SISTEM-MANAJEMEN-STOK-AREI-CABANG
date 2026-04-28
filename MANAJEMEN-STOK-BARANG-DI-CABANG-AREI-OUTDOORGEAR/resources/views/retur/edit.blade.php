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

    .input-readonly {
        background: #f1f1f1;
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
        <h4>Edit Retur Barang</h4>

        <form action="{{ route('retur.update', $retur->id_retur) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="layout" style="margin-top:10px;gap:20px">

                <div class="card" style="width:60%">
                    <p>Informasi Retur</p>

                    <div style="margin-top:15px">
                        <p style="font-size:14px">SKU (Kode Retur)</p>
                        <input type="text"
                               class="form-input input-readonly"
                               value="{{ $retur->sku }}"
                               readonly>
                        <small style="font-size:12px;color:#777">* SKU tidak dapat diubah</small>
                    </div>

                    <div style="margin-top:10px">
                        <p style="font-size:14px">Satuan</p>
                        <select name="satuan" class="form-input">
                            <option value="PCS" {{ $retur->satuan == 'PCS' ? 'selected' : '' }}>PCS</option>
                            <option value="Lusin" {{ $retur->satuan == 'Lusin' ? 'selected' : '' }}>Lusin</option>
                            <option value="Box" {{ $retur->satuan == 'Box' ? 'selected' : '' }}>Box</option>
                        </select>
                    </div>
                </div>

                <div class="card" style="width:100%">
                    <p>Detail Barang</p>

                    <div style="margin-top:15px">
                        <p style="font-size:14px">Nama Barang</p>
                        <input type="text"
                               name="nama_barang"
                               class="form-input"
                               value="{{ $retur->nama_barang }}">
                    </div>

                    <div style="margin-top:10px">
                        <p style="font-size:14px">Alasan Retur</p>
                        <textarea name="alasan_retur"
                                  class="form-input"
                                  rows="3"
                                  required>{{ $retur->alasan_retur }}</textarea>
                    </div>

                    <div style="margin-top:10px">
                        <p style="font-size:14px">Jumlah Retur</p>
                        <input type="number"
                               name="jumlah_retur"
                               class="form-input"
                               value="{{ $retur->jumlah_retur }}"
                               required>
                    </div>
                </div>
            </div>

            <div style="margin-top:20px;display:flex;justify-content:end;gap:20px">
                <a href="{{ route('retur.index') }}" class="btn-cancel">Batal</a>

                <button type="submit" class="btn-primary-red">
                    <img src="{{ asset('images/btn-simpan.png') }}" width="20">
                    <span>Simpan Perubahan</span>
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
