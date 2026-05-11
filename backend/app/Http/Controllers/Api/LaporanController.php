<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function laporanHarian(Request $request)
    {
        return response()->json(['success' => false, 'message' => 'Fitur laporan belum tersedia'], 501);
    }

    public function laporanPendapatan(Request $request)
    {
        return response()->json(['success' => false, 'message' => 'Fitur laporan belum tersedia'], 501);
    }
}