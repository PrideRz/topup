<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    public function index()
    {
        $games = Game::orderBy('name')->get();
        return view('admin.games.index', compact('games'));
    }


    // Halaman khusus manajemen nominal per game
    public function manageNominals(Game $game)
    {
        $game->load('nominals');
        return view('admin.nominals.index', compact('game'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.games.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:games,name',
            'icon' => 'required|image|mimes:png,jpg,webp,jpeg|max:2048',
            'is_active' => 'required|boolean',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $imagePath = $request->file('icon')->store('games', 'public');

        Game::create([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'image' => Storage::url($imagePath),
            'is_active' => $data['is_active'],
        ]);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Game $game)
    {
        // Not typically used for admin panels, redirect to edit.
        return redirect()->route('admin.games.edit', $game->id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Game $game)
    {
        $nominals = $game->nominals()->orderBy('price')->get();
        return view('admin.games.edit', compact('game', 'nominals'));
    }
    // Tambah nominal untuk game
    public function addNominalForm(Game $game)
    {
        return view('admin.nominal_form', compact('game'));
    }

    public function storeNominal(Request $request, Game $game)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);
        $game->nominals()->create($data);
        return redirect()->route('admin.games.edit', $game)->with('success', 'Nominal berhasil ditambahkan.');
    }

    public function editNominal(Game $game, $nominalId)
    {
        $nominal = $game->nominals()->findOrFail($nominalId);
        return view('admin.nominal_form', compact('game', 'nominal'));
    }

    public function updateNominal(Request $request, Game $game, $nominalId)
    {
        $nominal = $game->nominals()->findOrFail($nominalId);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);
        $nominal->update($data);
        return redirect()->route('admin.games.edit', $game)->with('success', 'Nominal berhasil diperbarui.');
    }

    public function deleteNominal(Game $game, $nominalId)
    {
        $nominal = $game->nominals()->findOrFail($nominalId);
        $nominal->delete();
        return redirect()->route('admin.games.edit', $game)->with('success', 'Nominal berhasil dihapus.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Game $game)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:games,name,' . $game->id,
            'icon' => 'nullable|image|mimes:png,jpg,webp,jpeg|max:2048',
            'is_active' => 'required|boolean',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $imagePath = $game->image;

        if ($request->hasFile('icon')) {
            // Delete old image
            if ($game->image) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $game->image));
            }
            $newPath = $request->file('icon')->store('games', 'public');
            $imagePath = Storage::url($newPath);
        }

        $game->update([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'image' => $imagePath,
            'is_active' => $data['is_active'],
        ]);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Game $game)
    {
        // Delete image from storage
        if ($game->image) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $game->image));
        }
        
        $game->delete();

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil dihapus.');
    }
}
