<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Destinasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $items = $this->query($request)->paginate(10)->withQueryString();

        return view('admin.booking.index', [
            'items' => $items,
            'status' => (string) $request->query('status', ''),
        ]);
    }

    public function create()
    {
        return view('admin.booking.form', $this->formData(new Booking(['jumlah_orang' => 1, 'status' => 'Menunggu'])));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $dest = Destinasi::findOrFail($data['id_destinasi']);

        Booking::create($data + [
            'kode_booking' => Booking::buatKode(),
            'lokasi' => $dest->lokasi,
            'total_harga' => $dest->harga * $data['jumlah_orang'],
        ]);

        return redirect()->route('admin.booking.index')->with('sukses', 'Booking berhasil ditambahkan.');
    }

    public function edit(Booking $booking)
    {
        return view('admin.booking.form', $this->formData($booking));
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $this->validated($request, false);
        $dest = Destinasi::findOrFail($data['id_destinasi']);

        $booking->update($data + [
            'lokasi' => $dest->lokasi,
            'total_harga' => $dest->harga * $data['jumlah_orang'],
        ]);

        return redirect()->route('admin.booking.index')->with('sukses', 'Booking berhasil diperbarui.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return back()->with('sukses', 'Booking berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $rows = $this->query($request)->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, ['Kode', 'Pemesan', 'Email', 'Destinasi', 'Lokasi', 'Tanggal Kunjungan', 'Jumlah Orang', 'Metode', 'Total', 'Status']);
            foreach ($rows as $b) {
                fputcsv($out, [
                    $b->kode_booking, $b->nama_pemesan, $b->email, $b->destinasi?->nama, $b->lokasi,
                    $b->tanggal_kunjungan->format('Y-m-d'), $b->jumlah_orang, $b->metode_pembayaran,
                    $b->total_harga, $b->status,
                ]);
            }
            fclose($out);
        }, 'booking-nusantarawild-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function query(Request $request)
    {
        $status = (string) $request->query('status', '');
        $cari = trim((string) $request->query('cari', ''));

        return Booking::with('destinasi')
            ->when(in_array($status, Booking::STATUS, true), fn ($q) => $q->where('status', $status))
            ->when($cari !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('kode_booking', 'like', "%{$cari}%")
                ->orWhere('nama_pemesan', 'like', "%{$cari}%")
                ->orWhere('email', 'like', "%{$cari}%")))
            ->latest('id_booking');
    }

    private function formData(Booking $item): array
    {
        return [
            'item' => $item,
            'destinasi' => Destinasi::orderBy('nama')->get(['id', 'nama', 'harga']),
            'users' => User::orderBy('nama')->get(['id', 'nama', 'email']),
        ];
    }

    private function validated(Request $request, bool $statusOpsional = true): array
    {
        $data = $request->validate([
            'id_user' => ['nullable', 'exists:users,id'],
            'id_destinasi' => ['required', 'exists:destinasi,id'],
            'nama_pemesan' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'tanggal_kunjungan' => ['required', 'date'],
            'jumlah_orang' => ['required', 'integer', 'between:1,50'],
            'metode_pembayaran' => ['required', Rule::in(Booking::METODE)],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(Booking::STATUS)],
        ]);
        $data['id_user'] = $data['id_user'] ?: null;

        return $data;
    }
}
