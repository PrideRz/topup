<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nominal;
use App\Models\PaymentMethod;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi input
        $validated = $request->validate([
            'game_id' => 'required|string',
            'nominal_id' => 'required|integer|exists:nominals,id',
            'payment_method_id' => 'required|integer|exists:payment_methods,id',
        ]);

        // 2. Ambil data dari database
        $nominal = Nominal::find($validated['nominal_id']);
        $paymentMethod = PaymentMethod::find($validated['payment_method_id']);

        // 3. Di sini Anda akan menambahkan logika untuk berinteraksi
        //    dengan payment gateway (misalnya Midtrans, Xendit, dll.)
        //    Untuk sekarang, kita akan buat data dummy.

        // Contoh data yang akan dikembalikan (sesuaikan dengan payment gateway Anda)
        $amount = $nominal->price; // Nanti bisa ditambahkan biaya admin
        $displayName = $paymentMethod->name;
        $instruction = "Selesaikan pembayaran Anda melalui {$paymentMethod->name}.";
        
        // Menggunakan kolom 'type' dari database
        $type = $paymentMethod->type;

        $dataForFrontend = [];

        if ($type === 'QRIS') {
            // GANTI dengan URL gambar QRIS dari payment gateway
            $dataForFrontend = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=ContohDataQRIS';
        } else if ($type === 'Virtual Account') {
            // GANTI dengan nomor VA dari payment gateway
            $dataForFrontend = '1234567890123456';
        } else {
            // Fallback untuk tipe lain
            $dataForFrontend = 'Informasi pembayaran tidak tersedia.';
        }


        // 4. Kembalikan response JSON yang diharapkan frontend
        return response()->json([
            'error' => null,
            'display_name' => $displayName,
            'amount' => $amount,
            'instruction' => $instruction,
            'type' => $type,
            'data' => $dataForFrontend,
        ]);
    }
}