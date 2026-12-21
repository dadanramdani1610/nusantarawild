<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KontakController extends Controller
{
    public function index()
    {
        return view('admin.kontak.index', ['items' => Kontak::latest('tanggal')->paginate(10)]);
    }

    public function create()
    {
        return view('admin.kontak.form', ['item' => new Kontak()]);
    }

    public function store(Request $request)
    {
        Kontak::create($this->validated($request));

        return redirect()->route('admin.kontak.index')->with('sukses', 'Pesan berhasil ditambahkan.');
    }

    public function edit(Kontak $kontak)
    {
        return view('admin.kontak.form', ['item' => $kontak]);
    }

    public function update(Request $request, Kontak $kontak)
    {
        $kontak->update($this->validated($request));

        return redirect()->route('admin.kontak.index')->with('sukses', 'Pesan berhasil diperbarui.');
    }

    public function destroy(Kontak $kontak)
    {
        $kontak->delete();

        return back()->with('sukses', 'Pesan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'subjek' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(Kontak::KATEGORI)],
            'pesan' => ['required', 'string', 'max:3000'],
        ]);
    }
}
