<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk; 
use App\Models\PermintaanStok; 

class DashboardController extends Controller
{
    public function index()
    {
        // Contoh data sederhana untuk dashboard
        $data = [
            'title' => 'Dashboard',
            'totalProduk' => Produk::count(),
            'totalPermintaan' => PermintaanStok::count(),
        ];

        return view('dashboard', $data);
    }
}
