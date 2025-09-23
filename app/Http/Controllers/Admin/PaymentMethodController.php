<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $methods = PaymentMethod::orderBy('id')->get();
        return view('admin.payment_methods.index', compact('methods'));
    }

    public function create()
    {
        return view('admin.payment_methods.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'display_name' => 'required|string',
            'status' => 'required|string',
            'rekening' => 'nullable|string',
            'qris_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf',
        ]);
        $methodName = strtoupper($data['name']);

        // Handle file QRIS
        if ($methodName === 'QRIS' && $request->hasFile('qris_file')) {
            $file = $request->file('qris_file');
            $filename = uniqid('qris_').'.'.$file->getClientOriginalExtension();
            $file->storeAs('public/qris', $filename);
            $data['qris_file'] = $filename;
        } else {
            $data['qris_file'] = null; // Pastikan null jika bukan QRIS
        }
        // Handle rekening hanya jika VA atau Bank Transfer
        if ($methodName !== 'VIRTUAL ACCOUNT' && $methodName !== 'BANK TRANSFER') {
            $data['rekening'] = null; // Pastikan null jika bukan VA/Bank Transfer
        }
        PaymentMethod::create($data);
        return redirect()->route('admin.payment_methods.index')->with('success', 'Metode pembayaran berhasil ditambahkan');
    }

    public function edit($id)
    {
        $method = PaymentMethod::findOrFail($id);
        return view('admin.payment_methods.edit', compact('method'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'display_name' => 'required|string',
            'status' => 'required|string',
            'rekening' => 'nullable|string',
            'qris_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf',
        ]);
        $method = PaymentMethod::findOrFail($id);
        $methodName = strtoupper($data['name']);

        // Handle file QRIS
        if ($methodName === 'QRIS') {
            if ($request->hasFile('qris_file')) {
            $file = $request->file('qris_file');
            $filename = uniqid('qris_').'.'.$file->getClientOriginalExtension();
            $file->storeAs('public/qris', $filename);
            $data['qris_file'] = $filename;
            } else {
                // Jika tidak upload baru, tetap gunakan file lama
                $data['qris_file'] = $method->qris_file;
            }
        } else {
            $data['qris_file'] = null; // Hapus file jika metode diubah dari QRIS
        }
        // Handle rekening hanya jika VA atau Bank Transfer
        if ($methodName !== 'VIRTUAL ACCOUNT' && $methodName !== 'BANK TRANSFER') {
            $data['rekening'] = null; // Hapus rekening jika metode diubah
        }
        $method->update($data);
        return redirect()->route('admin.payment_methods.index')->with('success', 'Metode pembayaran berhasil diupdate');
    }

    public function destroy($id)
    {
        $method = PaymentMethod::findOrFail($id);
        $method->delete();
        return redirect()->route('admin.payment_methods.index')->with('success', 'Metode pembayaran berhasil dihapus');
    }

    public function toggleStatus($id)
    {
        $method = PaymentMethod::findOrFail($id);
        $method->status = $method->status === 'active' ? 'coming_soon' : 'active';
        $method->save();
        return redirect()->route('admin.payment_methods.index')->with('success', 'Status metode pembayaran berhasil diubah');
    }
}
