<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destinasi;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DestinasiController extends Controller
{
    public function index(Request $request)
    {
        $items = Destinasi::filter($request->query('cari'), $request->query('kategori'))
            ->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.destinasi.index', ['items' => $items]);
    }

    public function create()
    {
        return view('admin.destinasi.form', ['item' => new Destinasi()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('foto')) {
            $data['foto'] = $this->simpanFoto($request->file('foto'), $data['nama']);
        }
        Destinasi::create($data);

        return redirect()->route('admin.destinasi.index')->with('sukses', 'Destinasi berhasil ditambahkan.');
    }

    public function edit(Destinasi $destinasi)
    {
        return view('admin.destinasi.form', ['item' => $destinasi]);
    }

    public function update(Request $request, Destinasi $destinasi)
    {
        $data = $this->validated($request);
        if ($request->hasFile('foto')) {
            $this->hapusFoto($destinasi);
            $data['foto'] = $this->simpanFoto($request->file('foto'), $data['nama']);
        }
        $destinasi->update($data);

        return redirect()->route('admin.destinasi.index')->with('sukses', 'Destinasi berhasil diperbarui.');
    }

    public function destroy(Destinasi $destinasi)
    {
        try {
            $destinasi->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Destinasi tidak bisa dihapus karena sudah memiliki data booking.');
        }
        $this->hapusFoto($destinasi);

        return back()->with('sukses', 'Destinasi berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'lokasi' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(Destinasi::KATEGORI)],
            'harga' => ['required', 'integer', 'min:0'],
            'rating' => ['required', 'numeric', 'between:0,5'],
            'terbaik_dikunjungi' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }

    private function simpanFoto(UploadedFile $file, string $nama): string
    {
        $namaFile = Str::slug($nama) . '-' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/destinasi'), $namaFile);

        return $namaFile;
    }

    private function hapusFoto(Destinasi $destinasi): void
    {
        if (! $destinasi->foto) return;
        // jangan hapus kalau file yang sama dipakai destinasi lain
        $dipakaiLain = Destinasi::where('foto', $destinasi->foto)->where('id', '!=', $destinasi->id)->exists();
        $path = public_path('images/destinasi/' . $destinasi->foto);
        if (! $dipakaiLain && is_file($path)) @unlink($path);
    }
}
