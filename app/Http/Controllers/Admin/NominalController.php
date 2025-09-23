<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Nominal;

class NominalController extends Controller
{
    public function index()
    {
        $nominals = Nominal::orderBy('amount')->get();
        return view('admin.nominals.index', compact('nominals'));
    }

    public function create()
    {
        return view('admin.nominals.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'label' => 'required|string',
            'amount' => 'required|integer',
            'price' => 'required|integer',
            'badge' => 'nullable|string',
        ]);
        Nominal::create($data);
        return redirect()->route('admin.nominals.index')->with('success', 'Nominal berhasil ditambahkan');
    }

    public function edit($id)
    {
        $nominal = Nominal::findOrFail($id);
        return view('admin.nominals.edit', compact('nominal'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'label' => 'required|string',
            'amount' => 'required|integer',
            'price' => 'required|integer',
            'badge' => 'nullable|string',
        ]);
        $nominal = Nominal::findOrFail($id);
        $nominal->update($data);
        return redirect()->route('admin.nominals.index')->with('success', 'Nominal berhasil diupdate');
    }

    public function destroy($id)
    {
        $nominal = Nominal::findOrFail($id);
        $nominal->delete();
        return redirect()->route('admin.nominals.index')->with('success', 'Nominal berhasil dihapus');
    }
}
