<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Game;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $games = Game::where('is_active', true)->orderBy('name')->get();
        $banners = Banner::where('is_active', true)->get();
        return view('dashboard', compact('games', 'banners'));
    }
}
