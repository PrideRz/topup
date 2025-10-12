<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Game;
use App\Models\Nominal;
use App\Models\Order;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class TopupController extends Controller
{
    /**
     * Display the top-up page for a specific game.
     */
    public function index(Request $request)
    {
        $gameId = $request->query('game');
        if (!$gameId) {
            // Optionally, redirect or show a list of games if no game is selected
            return redirect()->route('dashboard')->with('error', 'Pilih game terlebih dahulu.');
        }
        $game = Game::with(['nominals' => function($q) {
            $q->where('is_active', true);
        }])->where('id', $gameId)->where('is_active', true)->firstOrFail();
        $methods = PaymentMethod::where('status', 'active')->orderBy('display_name')->get();
        $banner = Banner::where('is_active', true)->first();

        return view('topup', compact('game', 'methods', 'banner'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Logic for storing top-up will be added here later.
    }

    /**
     * Handle the order form submission from topup page.
     */
    public function order(Request $request, Game $game)
    {
        // Validasi dan proses data order di sini
        // Contoh validasi sederhana:
        $validated = $request->validate([
            'user_id' => 'required|string',
            'server_id' => $game->has_server ? 'required|string' : 'nullable',
        ]);

        // Lakukan proses order, misal redirect ke halaman checkout atau tampilkan pesan sukses
        return redirect()->back()->with('success', 'Data berhasil diterima.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $game = Game::with(['nominals' => function($q) {
            $q->where('is_active', true);
        }])->where('id', $id)->where('is_active', true)->firstOrFail();
        $methods = PaymentMethod::where('status', 'active')->orderBy('display_name')->get();
        $banner = Banner::where('is_active', true)->first();

        return view('topup', compact('game', 'methods', 'banner'));
    }
     public function checkout(Request $request, Game $game, Nominal $nominal)
    {
        // Validasi dan proses data checkout di sini
        $validated = $request->validate([
            'user_id' => 'required|string',
            'server_id' => $game->has_server ? 'required|string' : 'nullable',
        ]);

        // Lakukan proses checkout, misal redirect ke halaman pembayaran atau tampilkan pesan sukses
        return redirect()->back()->with('success', 'Checkout berhasil.');
    }
}
