<?php

namespace App\Http\Controllers;

use App\Models\Nominal;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'game_id' => 'required|string|max:255',
            'nominal_id' => 'required|exists:nominals,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
        ]);

        $nominal = Nominal::findOrFail($data['nominal_id']);
        $paymentMethod = PaymentMethod::findOrFail($data['payment_method_id']);

        // Di sini Anda bisa menambahkan logika untuk menyimpan transaksi ke database
        // Contoh:
        // Transaction::create([...]);

        $responseData = [
            'type' => $paymentMethod->name,
            'display_name' => $paymentMethod->display_name,
            'amount' => $nominal->price,
        ];

        if ($paymentMethod->name === 'QRIS' && $paymentMethod->qris_file) {
            $responseData['data'] = asset('storage/qris/' . $paymentMethod->qris_file);
            $responseData['instruction'] = 'Silakan pindai kode QRIS di bawah ini.';
        } elseif (in_array($paymentMethod->name, ['Virtual Account', 'Bank Transfer']) && $paymentMethod->rekening) {
            $responseData['data'] = $paymentMethod->rekening;
            $responseData['instruction'] = 'Silakan transfer ke nomor rekening di bawah ini.';
        } else {
            // Fallback jika metode tidak memiliki data yang diperlukan
            return response()->json([
                'error' => 'Metode pembayaran tidak dikonfigurasi dengan benar.'
            ], 400);
        }

        return response()->json($responseData);
    }
}