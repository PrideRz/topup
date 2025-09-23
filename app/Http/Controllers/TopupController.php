<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nominal;
use App\Models\PaymentMethod;
use App\Models\Order;


class TopupController extends Controller
{
    public function index()
    {
        $nominals = Nominal::orderBy('amount')->get();
        $methods = PaymentMethod::orderBy('id')->get();

        return view('topup', compact('nominals', 'methods'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'game_id' => 'required|string',
            'nominal_id' => 'required|exists:nominals,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
        ]);

        $nominal = Nominal::findOrFail($data['nominal_id']);
        $order = Order::create([
            'game_id' => $data['game_id'],
            'nominal_id' => $nominal->id,
            'payment_method_id' => $data['payment_method_id'],
            'amount' => $nominal->amount,
            'price' => $nominal->price,
            'status' => 'pending',
        ]);

        return redirect()->route('topup.show', $order->id);
    }

    public function show($id)
    {
        $order = Order::with(['nominal', 'paymentMethod'])->findOrFail($id);
        return view('topup_show', compact('order'));
    }
}
