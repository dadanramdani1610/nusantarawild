<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Destinasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function create(Request $request, ?Destinasi $destinasi = null)
    {
        $semua = Destinasi::orderBy('nama')->get();

        return view('booking.create', [
            'dest' => $destinasi,
            'semuaDestinasi' => $semua,
            // dipakai JS untuk ringkasan & total harga real-time
            'dataHarga' => $semua->mapWithKeys(fn ($d) => [$d->id => [
                'nama' => $d->nama,
                'lokasi' => $d->lokasi,
                'harga' => $d->harga,
                'foto' => $d->foto_url,
            ]]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_destinasi' => ['required', 'exists:destinasi,id'],
            'nama_pemesan' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today'],
            'jumlah_orang' => ['required', 'integer', 'between:1,50'],
            'metode_pembayaran' => ['required', Rule::in(Booking::METODE)],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'id_destinasi.required' => 'Pilih destinasi terlebih dahulu.',
            'nama_pemesan.min' => 'Nama pemesan minimal 3 karakter.',
            'email.email' => 'Format email tidak valid.',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan harus hari ini atau setelahnya.',
            'jumlah_orang.between' => 'Jumlah orang harus antara 1 - 50.',
            'metode_pembayaran.required' => 'Pilih metode pembayaran.',
        ]);

        $dest = Destinasi::findOrFail($data['id_destinasi']);

        $booking = Booking::create($data + [
            'kode_booking' => Booking::buatKode(),
            'id_user' => $request->user()?->id,
            'lokasi' => $dest->lokasi,
            // Total selalu dihitung di server, bukan dari input form
            'total_harga' => $dest->harga * (int) $data['jumlah_orang'],
            'status' => 'Menunggu',
        ]);

        // Simpan kode di session agar tamu (belum login) bisa membuka struk miliknya
        $request->session()->push('booking_saya', $booking->kode_booking);

        return redirect()->route('booking.sukses', $booking->kode_booking);
    }

    public function sukses(Request $request, string $kode)
    {
        $booking = Booking::with('destinasi')->where('kode_booking', $kode)->firstOrFail();
        $this->pastikanMilik($request, $booking);

        return view('booking.sukses', ['booking' => $booking]);
    }

    public function riwayat(Request $request)
    {
        $bookings = Booking::with('destinasi')
            ->where('id_user', $request->user()->id)
            ->latest('id_booking')
            ->get();

        return view('booking.riwayat', ['bookings' => $bookings]);
    }

    public function tiket(Request $request, Booking $booking)
    {
        abort_unless($booking->id_user === $request->user()->id, 403, 'Anda tidak memiliki akses ke tiket ini.');
        $booking->load('destinasi');

        return view('booking.tiket', ['booking' => $booking]);
    }

    private function pastikanMilik(Request $request, Booking $booking): void
    {
        $milikUser = $request->user() && $booking->id_user === $request->user()->id;
        $milikSession = in_array($booking->kode_booking, $request->session()->get('booking_saya', []), true);

        abort_unless($milikUser || $milikSession, 403);
    }
}
