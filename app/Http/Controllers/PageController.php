<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Kontak;
use App\Models\Staf;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function tentang()
    {
        $tahunBerdiri = 2020;

        return view('pages.tentang', [
            'tim' => Staf::orderBy('id_staf')->get(),
            'usia' => now()->year - $tahunBerdiri,
            'tahunBerdiri' => $tahunBerdiri,
            'totalDestinasi' => Destinasi::count(),
            'totalPengguna' => User::count(),
            'misi' => [
                'Memperkenalkan keindahan alam Indonesia kepada wisatawan domestik dan mancanegara',
                'Mendukung pengelolaan wisata yang berkelanjutan dan ramah lingkungan',
                'Memberdayakan komunitas lokal melalui ekowisata yang bertanggung jawab',
                'Menyediakan informasi destinasi yang akurat, lengkap, dan terpercaya',
            ],
        ]);
    }

    public function staf()
    {
        return view('pages.staf', ['staf' => Staf::orderBy('id_staf')->get()]);
    }

    public function kontak()
    {
        return view('pages.kontak');
    }

    public function kirimKontak(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'no_hp' => ['required', 'string', 'min:10', 'max:20'],
            'subjek' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(Kontak::KATEGORI)],
            'pesan' => ['required', 'string', 'min:20', 'max:3000'],
        ], [
            'nama.min' => 'Nama minimal 2 karakter.',
            'email.email' => 'Format email tidak valid.',
            'no_hp.min' => 'Nomor HP minimal 10 digit.',
            'subjek.required' => 'Subjek harus diisi.',
            'pesan.min' => 'Pesan minimal 20 karakter.',
            'kategori.required' => 'Pilih kategori pesan.',
        ]);

        Kontak::create($data);

        return redirect()->route('kontak')
            ->with('sukses', 'Pesan berhasil dikirim. Kami akan segera menghubungi Anda.');
    }
}
