<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'unggulan' => Destinasi::orderByDesc('rating')->orderByDesc('id')->limit(6)->get(),
            'kategori' => $this->kategoriList(),
            'totalDestinasi' => Destinasi::count(),
            'totalPengguna' => User::count(),
        ]);
    }

    private function kategoriList(): array
    {
        return [
            ['Pantai', 'bi-water', '#0ea5e9'],
            ['Gunung', 'bi-triangle', '#10b981'],
            ['Hutan', 'bi-tree', '#22c55e'],
            ['Bahari', 'bi-tsunami', '#3b82f6'],
            ['Danau', 'bi-droplet-half', '#8b5cf6'],
            ['Taman Nasional', 'bi-flower1', '#f59e0b'],
        ];
    }
}
