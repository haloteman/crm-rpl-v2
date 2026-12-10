<?php

namespace App\Http\Controllers;

use App\Models\CustomerRfmScore;

class SegmentasiController extends Controller
{
    // Owner dan Admin hanya melihat skor dan segmen, nominal belanja tidak dikirim ke halaman
    public function index()
    {
        $pelanggan = CustomerRfmScore::with('customer')
            ->select('customer_id', 'last_order_at', 'frequency', 'r_score', 'f_score', 'm_score', 'segment', 'calculated_at')
            ->orderBy('segment')
            ->get();

        return view('marketing.segmentasi', compact('pelanggan'));
    }
}
