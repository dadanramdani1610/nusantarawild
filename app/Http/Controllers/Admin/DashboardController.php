<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Destinasi;
use App\Models\Kontak;
use App\Models\Staf;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $perStatus = Booking::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.dashboard', [
            'stat' => [
                ['Pengguna', User::count(), 'bi-people', 'admin.users.index'],
                ['Destinasi', Destinasi::count(), 'bi-geo-alt', 'admin.destinasi.index'],
                ['Booking', Booking::count(), 'bi-receipt', 'admin.booking.index'],
                ['Staf', Staf::count(), 'bi-person-badge', 'admin.staf.index'],
                ['Pesan Masuk', Kontak::count(), 'bi-envelope', 'admin.kontak.index'],
            ],
            'perStatus' => collect(Booking::STATUS)->mapWithKeys(fn ($s) => [$s => (int) ($perStatus[$s] ?? 0)]),
            'pendapatan' => Booking::whereIn('status', ['Dikonfirmasi', 'Selesai'])->sum('total_harga'),
            'bookingTerbaru' => Booking::with('destinasi')->latest('id_booking')->limit(5)->get(),
            'pesanTerbaru' => Kontak::latest('tanggal')->limit(5)->get(),
        ]);
    }
}
