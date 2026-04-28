<?php

namespace App\Http\Controllers;

use App\Models\Setoran;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class SetoranController extends Controller
{
    public function __construct()
    {
        // Konfigurasi Midtrans terpusat
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function index()
    {
        $setorans = Setoran::latest()->get();
        return view('setoran.index', compact('setorans'));
    }

    public function create()
    {
        return view('setoran.create');
    }

    public function store(Request $request)
    {
        $setoran = Setoran::create([
            'invoice_number'    => 'INV-' . time(),
            'total_tagihan'     => 20000000, 
            'total_bayar'       => $request->nominal,
            'sisa_hutang'       => 20000000 - $request->nominal, 
            'status_pembayaran' => 'pending',
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => $setoran->invoice_number,
                'gross_amount' => (int) $setoran->total_bayar,
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email' => auth()->user()->email,
            ],
        ];

        try {
        $snapToken = \Midtrans\Snap::getSnapToken($params);
        return view('setoran.show', compact('setoran', 'snapToken'));
    } catch (\Exception $e) {
        
        return "Gagal ambil Snap Token: " . $e->getMessage();
    }
}

    public function show($id)
    {
        $setoran = Setoran::findOrFail($id);
        $snapToken = $setoran->snap_token;

        if (!$snapToken) {
            $params = [
                'transaction_details' => [
                    'order_id' => $setoran->invoice_number,
                    'gross_amount' => (int) $setoran->total_bayar,
                ],
                'customer_details' => [
                    'first_name' => auth()->user()->name, 
                ],
            ];

            try {
                $snapToken = Snap::getSnapToken($params);
                $setoran->update(['snap_token' => $snapToken]);
            } catch (\Exception $e) {
                return back()->with('error', $e->getMessage());
            }
        }

        return view('setoran.show', compact('setoran', 'snapToken'));
    }

    public function success(Request $request, $id)
    {
        $setoran = Setoran::findOrFail($id);
        $setoran->update(['status_pembayaran' => 'success']);
        
        return redirect()->route('setoran.index')->with('success', 'Setoran berhasil dibayar!');
    }

    public function callback(Request $request)
    {
        $serverKey = env('MIDTRANS_SERVER_KEY');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed == $request->signature_key) {
            if ($request->transaction_status == 'settlement' || $request->transaction_status == 'capture') {
                $setoran = Setoran::where('invoice_number', $request->order_id)->first();
                if ($setoran) {
                    $setoran->update(['status_pembayaran' => 'success']);
                }
            }
        }

        return response()->json(['status' => 'OK']);
    }
}