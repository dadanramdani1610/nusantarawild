<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staf;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class StafController extends Controller
{
    public function index()
    {
        return view('admin.staf.index', ['items' => Staf::orderBy('id_staf')->get()]);
    }

    public function create()
    {
        return view('admin.staf.form', ['item' => new Staf()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('foto')) $data['foto'] = $this->simpanFoto($request->file('foto'), $data['nama_staf']);
        Staf::create($data);

        return redirect()->route('admin.staf.index')->with('sukses', 'Staf berhasil ditambahkan.');
    }

    public function edit(Staf $staf)
    {
        return view('admin.staf.form', ['item' => $staf]);
    }

    public function update(Request $request, Staf $staf)
    {
        $data = $this->validated($request);
        if ($request->hasFile('foto')) {
            $this->hapusFoto($staf);
            $data['foto'] = $this->simpanFoto($request->file('foto'), $data['nama_staf']);
        }
        $staf->update($data);

        return redirect()->route('admin.staf.index')->with('sukses', 'Staf berhasil diperbarui.');
    }

    public function destroy(Staf $staf)
    {
        $this->hapusFoto($staf);
        $staf->delete();

        return back()->with('sukses', 'Staf berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_staf' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);
    }

    private function simpanFoto(UploadedFile $file, string $nama): string
    {
        $namaFile = Str::slug($nama) . '-' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/staf'), $namaFile);

        return $namaFile;
    }

    private function hapusFoto(Staf $staf): void
    {
        $path = $staf->foto ? public_path('images/staf/' . $staf->foto) : null;
        if ($path && is_file($path)) @unlink($path);
    }
}
