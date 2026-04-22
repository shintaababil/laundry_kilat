@extends('adminlte::page')

@section('title', 'Edit Service')

@section('content_header')
    <h1>Edit Transaksi</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
    <label>Nama Customer</label>
    <select name="customer_id" class="form-control">
        @foreach($customers as $customer)
            <option value="{{ $customer->id }}"
                {{ $transaksi->customer_id == $customer->id ? 'selected' : '' }}>
                {{ $customer->nama_customer }}
            </option>
        @endforeach
    </select>
</div>

               <div class="form-group">
    <label>Service</label>
    <select name="service_id" class="form-control">
        @foreach($services as $service)
            <option value="{{ $service->id }}"
                {{ $transaksi->service_id == $service->id ? 'selected' : '' }}>
                {{ $service->nama_layanan }}
            </option>
        @endforeach
    </select>
</div>

                <div class="form-group">
                    <label for="berat">Berat</label>
                    <input type="text" name="berat" class="form-control" id="berat" value="{{ $transaksi->berat }}" required>
                </div>

                 <div class="form-group">
                    <label for="total">Total</label>
                    <input type="text" name="total" class="form-control" id="total" value="{{ $transaksi->total }}" required>
                </div>

                 <div class="form-group">
    <label>Status</label>
    <select name="status" class="form-control">
        <option value="proses" {{ $transaksi->status == 'proses' ? 'selected' : '' }}>
            Proses
        </option>
        <option value="selesai" {{ $transaksi->status == 'selesai' ? 'selected' : '' }}>
            Selesai
        </option>
        <option value="diambil" {{ $transaksi->status == 'diambil' ? 'selected' : '' }}>
            Diambil
        </option>
    </select>
</div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@stop
