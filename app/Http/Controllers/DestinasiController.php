<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use Illuminate\Http\Request;

class DestinasiController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $kategori = (string) $request->query('kategori', '');

        // Riwayat pencarian disimpan di session (maks. 5)
        if ($cari !== '') {
            $riwayat = collect($request->session()->get('riwayat_cari', []))
                ->reject(fn ($r) => $r === $cari)
                ->prepend($cari)
                ->take(5)
                ->values()
                ->all();
            $request->session()->put('riwayat_cari', $riwayat);
        }

        $destinasi = Destinasi::filter($cari, $kategori)
            ->orderByDesc('rating')->orderBy('nama')
            ->paginate(9)
            ->withQueryString();

        return view('destinasi.index', [
            'destinasi' => $destinasi,
            'cari' => $cari,
            'kategori' => $kategori,
            'riwayat' => $request->session()->get('riwayat_cari', []),
        ]);
    }

    public function show(Destinasi $destinasi)
    {
        return view('destinasi.show', ['dest' => $destinasi]);
    }
}
