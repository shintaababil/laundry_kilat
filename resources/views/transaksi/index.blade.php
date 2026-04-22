@extends('adminlte::page')

@section('title', 'Data Transaksi')

@section('content_header')
    <h1>Data Transaksi</h1>
@stop

@section('content')
<div class="card">

    {{-- HEADER --}}
    <div class="card-header">
        <h3 class="card-title">Daftar Transaksi</h3>

        <div class="card-tools">
            <a href="{{ route('transaksi.cetak-pdf') }}" class="btn btn-danger btn-sm" target="_blank">
                    <i class="fas fa-file-pdf"></i> Cetak PDF
                </a>
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Transaksi
            </a>
        </div>
    </div>

    {{-- ALERT --}}
    <div class="card-body pb-0">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
        @endif
    </div>

    {{-- TABLE --}}
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Customer</th>
                    <th>Layanan</th>
                    <th>Berat</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($transaksis as $key => $trx)
                <tr>
                    <td>{{ $transaksis->firstItem() + $key }}</td>
                    <td>{{ $trx->customer->nama_customer }}</td>
                    <td>{{ $trx->service->nama_layanan }}</td>
                    <td>{{ $trx->berat }}</td>
                    <td>Rp {{ number_format($trx->berat * $trx->service->harga, 0, ',', '.') }}</td>

                    {{-- STATUS --}}
                    <td>
                        @if($trx->status == 'proses')
                            <span class="badge badge-primary">Diproses</span>

                        @elseif($trx->status == 'selesai')
                            <span class="badge badge-success">Selesai</span>

                        @elseif($trx->status == 'diambil')
                            <span class="badge badge-dark">Diambil</span>

                        @else
                            <span class="badge badge-danger">
                                {{ $trx->status }}
                            </span>
                        @endif
                    </td>

                    {{-- AKSI --}}
                    <td>
                         <a class="btn btn-info btn-sm" href="{{ route('transaksi.show', $trx->id) }}" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                        <a href="{{ route('transaksi.edit', $trx->id) }}"
                            class="btn btn-warning btn-sm" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('transaksi.destroy', $trx->id) }}"
                            method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus transaksi?')"
                                title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center">
                        Data tidak ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="card-footer clearfix">
        {!! $transaksis->links('pagination::bootstrap-4') !!}
    </div>

</div>
@stop
