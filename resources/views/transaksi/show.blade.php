@extends('adminlte::page')

@section('title', 'Detail Transaksi')

@section('content_header')
    <h1>Detail Transaksi</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">

        <div class="col-md-8">
            <table class="table table-striped table-bordered">

                <tr>
                    <th style="width: 200px">Nama Customer</th>
                    <td>{{ $transaksi->customer->nama_customer ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Service</th>
                    <td>{{ $transaksi->service->nama_layanan ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Berat</th>
                    <td>{{ $transaksi->berat }}</td>
                </tr>

                <tr>
                    <th>Total</th>
                    <td>Rp {{ number_format($transaksi->total ?? 0, 0, ',', '.') }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>{{ $transaksi->status }}</td>
                </tr>

            </table>

            <div class="mt-4">
                <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>

                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

    </div>
</div>
@stop
