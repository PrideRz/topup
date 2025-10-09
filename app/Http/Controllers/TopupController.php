<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Nominal;
use App\Models\Order;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class TopupController extends Controller
{
    /**
     * Display the top-up page.
     */
    public function index()
    {
        $nominals = Nominal::orderBy('amount')->get();
        $methods = PaymentMethod::where('status', 'active')->orderBy('display_name')->get();
        $banner = Banner::where('is_active', true)->first();

        return view('topup', compact('nominals', 'methods', 'banner'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Logic for storing top-up will be added here later.
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Logic for showing a specific top-up/transaction will be added here later.
    }
}
