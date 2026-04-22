<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
          $transaksis = Transaksi::with(['customer', 'service'])
            ->latest()
            ->paginate(10);

    return view('transaksi.index', compact('transaksis'));
    }

    /**
     * Show the form for creating a new resource.
     */

public function create()
{
    $customers = Customer::all();
    $services = Service::all();

    return view('transaksi.create', compact('customers', 'services'));
}

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $data = $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'service_id' => 'required|exists:services,id',
        'berat' => 'required|numeric',
        'status' => 'required|string',
    ]);

    $service = Service::findOrFail($request->service_id);

    $data['total'] = $service->harga * $request->berat;

    Transaksi::create($data);

    return redirect()->route('transaksi.index')->with('success', 'Data transaksi berhasil ditambahkan.');
}
    /**
     * Display the specified resource.
     */
    public function show(Transaksi $transaksi)
{
    $transaksi->load(['customer', 'service']);

    return view('transaksi.show', compact('transaksi'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $transaksi = Transaksi::with(['customer', 'service'])->findOrFail($id);
    $customers = Customer::all();
    $services = Service::all();

    return view('transaksi.edit', compact('transaksi', 'customers', 'services'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $transaksi = Transaksi::findOrFail($id);

    $service = Service::findOrFail($request->service_id);

    $data = $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'service_id' => 'required|exists:services,id',
        'berat' => 'required|numeric',
        'status' => 'required|string',
    ]);

    $data['total'] = $service->harga * $request->berat;

    $transaksi->update($data);

    return redirect()->route('transaksi.index')
        ->with('success', 'Data transaksi berhasil diperbarui.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Data transaksi berhasil dihapus.');
    }

     public function cetakPdf()
    {

        $transaksis = Transaksi::all();

        $pdf = Pdf::loadView('transaksi.pdf', compact('transaksis'))
                   ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-data-transaksi.pdf');
    }
}
