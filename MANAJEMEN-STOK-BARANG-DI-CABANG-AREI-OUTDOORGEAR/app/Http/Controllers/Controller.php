<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request; 
use App\Models\Setoran; 
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function callback(Request $request) 
    {
        $serverKey = config('midtrans.server_key');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed == $request->signature_key) {
            if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
               
                $setoran = Setoran::where('invoice_number', $request->order_id)->first();
                if ($setoran) {
                    $setoran->update(['status_pembayaran' => 'success']);
                }
            }
        }
    }
}
