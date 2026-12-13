<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::with('wali')->withCount('siswa')
            ->when($request->q, fn ($q, $v) => $q->where('nama', 'like', "%{$v}%"))
            ->orderBy('nama')->paginate(10)->withQueryString();

        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        return view('kelas.form', ['kelas' => new Kelas(), 'guruList' => $this->guruList()]);
    }

    public function store(Request $request)
    {
        Kelas::create($this->validated($request));

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kelas)
    {
        return view('kelas.form', ['kelas' => $kelas, 'guruList' => $this->guruList()]);
    }

    public function update(Request $request, Kelas $kelas)
    {
        $data = $this->validated($request);
        if ($data['kuota'] < $kelas->siswa()->count()) {
            return back()->withInput()->withErrors(['kuota' => 'Kuota tidak boleh lebih kecil dari jumlah siswa saat ini (' . $kelas->siswa()->count() . ').']);
        }
        $kelas->update($data);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }

    private function guruList()
    {
        return User::where('role', 'guru')->orderBy('name')->get();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama'         => 'required|string|max:50',
            'tahun_ajaran' => 'required|string|max:20',
            'wali_id'      => 'nullable|exists:users,id',
            'kuota'        => 'required|integer|min:1|max:200',
        ]);
    }
}