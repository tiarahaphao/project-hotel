<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function store(Request $request)
    {
        return response()->json(['message' => 'Pembayaran controller not implemented yet'], 501);
    }
    
    public function uploadBukti(Request $request, $id)
    {
        return response()->json(['message' => 'Upload bukti not implemented yet'], 501);
    }
    
    public function show($id)
    {
        return response()->json(['message' => 'Show pembayaran not implemented yet'], 501);
    }
}