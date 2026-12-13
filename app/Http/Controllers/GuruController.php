<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $guru = User::where('role', 'guru')->withCount('kelas')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%{$v}%")->orWhere('email', 'like', "%{$v}%")))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('guru.index', compact('guru'));
    }

    public function create()
    {
        return view('guru.form', ['guru' => new User()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'telepon'  => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['role']     = 'guru';
        User::create($data);

        return redirect()->route('guru.index')->with('success', 'Akun guru berhasil ditambahkan.');
    }

    public function edit(User $guru)
    {
        abort_if($guru->isAdmin(), 403);

        return view('guru.form', compact('guru'));
    }

    public function update(Request $request, User $guru)
    {
        abort_if($guru->isAdmin(), 403);

        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($guru->id)],
            'telepon'  => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
        ]);
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $guru->update($data);

        return redirect()->route('guru.index')->with('success', 'Akun guru berhasil diperbarui.');
    }

    public function destroy(User $guru)
    {
        abort_if($guru->isAdmin(), 403);
        $guru->delete();

        return redirect()->route('guru.index')->with('success', 'Akun guru berhasil dihapus.');
    }
}
