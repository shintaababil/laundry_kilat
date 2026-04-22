@extends('adminlte::page')

@section('title', 'Tambah Transaksi')

@section('content_header')
    <h1>Tambah Transaksi</h1>
@stop

@section('content')
<div class="row">
<div class="col-md-8 offset-md-2">

<div class="card shadow">
<div class="card-header bg-primary">
    <h3 class="card-title text-white">
        <i class="fas fa-cash-register"></i> Form Transaksi
    </h3>
</div>

<div class="card-body">

<form action="{{ route('transaksi.store') }}" method="POST">
@csrf

{{-- ERROR --}}
@if($errors->any())
<div class="alert alert-danger">
<ul>
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

{{-- ================= CUSTOMER ================= --}}
<div class="mb-3">
<label><b>Pilih Customer</b></label>
<select name="customer_id" class="form-control">
    <option value="">-- Customer --</option>
    @foreach($customers as $c)
        <option value="{{ $c->id }}">{{ $c->nama_customer }}</option>
    @endforeach
</select>
</div>

<div class="row">
    <div class="col-md-6">
        <label><b>Service</b></label>
        <select name="service_id" id="service" class="form-control">
            @foreach($services as $s)
                <option value="{{ $s->id }}" data-harga="{{ $s->harga }}">
                    {{ $s->nama_layanan }} (Rp {{ number_format($s->harga) }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label><b>Berat (Kg)</b></label>
        <input type="number" name="berat" id="berat" class="form-control" placeholder="Contoh: 2">
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <label><b>Total Bayar</b></label>
        <input type="text" name="total" id="total" class="form-control font-weight-bold" readonly>
    </div>
</div>

{{-- ================= STATUS ================= --}}
<div class="form-group mt-3">
<label><b>Status</b></label>
<select name="status" class="form-control">
    <option value="proses">Diproses</option>
</select>
</div>

{{-- ================= BUTTON ================= --}}
<div class="mt-4 text-right">
<button type="submit" class="btn btn-success">
    <i class="fas fa-save"></i> Simpan
</button>

<a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
    Batal
</a>
</div>

</form>

</div>
</div>

</div>
</div>

{{-- ================= SCRIPT ================= --}}
<script>
let service = document.getElementById('service');
let berat = document.getElementById('berat');
let total = document.getElementById('total');

function formatRupiah(angka) {
    return new Intl.NumberFormat('id-ID').format(angka);
}

function hitung() {
    let h = parseFloat(service.options[service.selectedIndex].dataset.harga) || 0;
    let q = parseFloat(berat.value) || 0;

    let subtotal = h * q;

    total.value = subtotal; // kirim angka asli (lebih aman untuk Laravel)
}

service.addEventListener('change', hitung);
berat.addEventListener('input', hitung);

hitung();
</script>

@stop
