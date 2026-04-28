@extends('layouts.app')

@section('content')
<style>
    .layout { display:flex; }
    .content { flex:1; padding:16px; }

    .card {
        background:#fff;
        border-radius:8px;
        box-shadow:0 2px 4px rgba(0,0,0,.1);
        padding:16px;
    }

    .form-input {
        width:100%;
        border:1px solid #000;
        padding:6px;
        border-radius:5px;
        font-size:14px;
    }

    .btn-primary-red {
        background:#E6091A;
        color:#fff;
        padding:12px 22px;
        border-radius:15px;
        border:none;
        cursor:pointer;
        display:flex;
        align-items:center;
        gap:8px;
        box-shadow:0 4px 8px rgba(0,0,0,.2);
    }

    .btn-add {
        background:#E6091A;
        color:#fff;
        border:none;
        padding:8px 16px;
        border-radius:8px;
        cursor:pointer;
    }

    table {
        width:100%;
        border-collapse:collapse;
    }

    thead th {
        background:#E6091A;
        color:#fff;
        font-size:13px;
        padding:10px;
        text-align:center;
    }

    tbody td {
        padding:10px;
        border-bottom:1px solid #ddd;
        text-align:center;
        font-size:14px;
    }

    tbody tr:nth-child(even) {
        background:#DCDCDC;
    }
</style>

<x-navbar />

<div class="layout">
<x-sidebar />

<div class="content">
<h4>Edit Permintaan Stok</h4>

<form method="POST" action="{{ route('permintaan.update', $permintaan) }}">
@csrf
@method('PUT')

<div class="layout" style="margin-top:10px;gap:20px">

<!-- KIRI -->
<div class="card" style="width:60%">
<p>Informasi Permintaan</p>

<div style="margin-top:15px">
<p>No. Permintaan</p>
<input class="form-input" value="PMT-{{ $permintaan->id }}" readonly>
</div>

<div style="margin-top:10px">
<p>Tanggal Permintaan</p>
<input type="date"
       name="tanggal_permintaan"
       value="{{ $permintaan->tanggal_permintaan }}"
       class="form-input"
       required>
</div>

<div style="margin-top:10px">
<p>Nama Admin</p>
<input class="form-input"
       value="{{ $permintaan->admin->name ?? 'Admin' }}"
       readonly>
</div>

<div style="margin-top:10px">
<p>Nama Cabang</p>
<select name="cabang" class="form-input" required>
@foreach($daftar_cabang as $c)
<option value="{{ $c }}" {{ $permintaan->cabang==$c?'selected':'' }}>
{{ $c }}
</option>
@endforeach
</select>
</div>

<div style="margin-top:10px">
<p>Alasan Permintaan</p>
<textarea name="alasan" rows="2" class="form-input">{{ $permintaan->alasan }}</textarea>
</div>
</div>

<!-- KANAN -->
<div class="card" style="width:100%">
<p>Input Produk Diminta</p>

<div style="display:flex;gap:15px;margin-top:10px">
<div style="width:100%">
<p>Produk</p>
<select id="input-produk-id" class="form-input">
@foreach($produks as $p)
<option value="{{ $p->id_produk }}"
        data-sku="{{ $p->sku }}"
        data-nama="{{ $p->nama_produk }}">
{{ $p->nama_produk }} ({{ $p->sku }})
</option>
@endforeach
</select>
</div>

<div style="width:30%">
<p>Jumlah</p>
<input type="number" id="input-qty" min="1" value="1" class="form-input">
</div>

<div style="display:flex;align-items:end">
<button type="button" onclick="addProduct()" class="btn-add">
+ Tambah
</button>
</div>
</div>

<div style="margin-top:15px">
<table id="detail-table">
<thead>
<tr>
<th>Nama Produk</th>
<th>SKU</th>
<th>Jumlah</th>
<th width="80">Aksi</th>
</tr>
</thead>
<tbody>

@foreach($permintaan->details as $d)
<tr>
<td>{{ $d->produk->nama_produk }}</td>
<td>{{ $d->produk->sku }}</td>
<td>{{ $d->qty }}</td>
<td>
<button type="button"
        style="background:none;border:none;color:red;cursor:pointer"
        onclick="this.closest('tr').remove()">
Hapus
</button>
</td>
<input type="hidden" name="produk[]" value="{{ $d->id_produk }}">
<input type="hidden" name="qty[]" value="{{ $d->qty }}">
</tr>
@endforeach

</tbody>
</table>
</div>
</div>
</div>

<div style="margin-top:20px;display:flex;justify-content:end">
<button type="submit" class="btn-primary-red">
<i class="fa fa-save"></i>
<span>Update Permintaan</span>
</button>
</div>

</form>
</div>
</div>

<script>
function addProduct(){
    const s=document.getElementById('input-produk-id');
    const o=s.options[s.selectedIndex];
    const qty=document.getElementById('input-qty').value;

    if(!qty||qty<1){alert('Jumlah minimal 1');return;}

    document.querySelector('#detail-table tbody')
    .insertAdjacentHTML('beforeend',`
    <tr>
        <td>${o.dataset.nama}</td>
        <td>${o.dataset.sku}</td>
        <td>${qty}</td>
        <td>
            <button type="button"
            style="background:none;border:none;color:red;cursor:pointer"
            onclick="this.closest('tr').remove()">Hapus</button>
        </td>
        <input type="hidden" name="produk[]" value="${s.value}">
        <input type="hidden" name="qty[]" value="${qty}">
    </tr>
    `);

    document.getElementById('input-qty').value=1;
}
</script>
@endsection