<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Fmt;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $items = User::when($cari !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('nama', 'like', "%{$cari}%")->orWhere('email', 'like', "%{$cari}%")))
            ->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.users.index', ['items' => $items]);
    }

    public function create()
    {
        return view('admin.users.form', ['item' => new User(['role' => 'user']), 'provinsi' => Fmt::provinsi()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules() + [
            'password' => ['required', 'string', 'min:6'],
        ]);
        User::create($data);

        return redirect()->route('admin.users.index')->with('sukses', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', ['item' => $user, 'provinsi' => Fmt::provinsi()]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate($this->rules($user) + [
            'password' => ['nullable', 'string', 'min:6'],
        ]);
        if (empty($data['password'])) unset($data['password']);

        // Cegah admin menurunkan role dirinya sendiri sampai terkunci
        if ($user->id === $request->user()->id) $data['role'] = 'admin';

        $user->update($data);

        return redirect()->route('admin.users.index')->with('sukses', 'User berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun yang sedang dipakai.');
        }
        $user->delete();

        return back()->with('sukses', 'User berhasil dihapus.');
    }

    private function rules(?User $user = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user?->id)],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'provinsi' => ['nullable', Rule::in(Fmt::provinsi())],
            'role' => ['required', Rule::in(['user', 'admin'])],
        ];
    }
}
