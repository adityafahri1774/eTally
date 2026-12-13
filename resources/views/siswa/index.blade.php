@extends('layouts.app')
@section('title', 'Data Siswa')

@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<style>
    #siswa-wrap .edit-only { display: none; }
    #siswa-wrap.editing .edit-only { display: inline-flex; }
</style>
<div id="siswa-wrap">
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <form data-live action="{{ route('siswa.index') }}" method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / NIS..." class="border rounded-lg px-3 py-2 w-56">
        <select name="kelas_id" class="border rounded-lg px-3 py-2">
            <option value="">Semua kelas</option>
            @foreach ($kelasList as $k)
                <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </form>
    @if ($admin)
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('siswa.create') }}" class="edit-only items-center bg-white border px-4 py-2 rounded-lg">+ Tambah Siswa</a>
        <button type="button" id="toggleEdit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Edit Data Siswa</button>
    </div>
    @endif
</div>

<div id="data-table" class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-slate-600">
            <tr><th class="p-3">Foto</th><th class="p-3">NIS</th><th class="p-3">Nama</th><th class="p-3">L/P</th><th class="p-3">Kelas</th><th class="p-3">Telp. Wali</th><th class="p-3 text-right">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse ($siswa as $s)
            <tr class="border-t">
                <td class="p-3">
                    @if ($s->foto_url)
                        <img src="{{ $s->foto_url }}" class="w-10 h-10 rounded-full object-cover" alt="">
                    @else
                        <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-semibold">{{ strtoupper(substr($s->nama, 0, 1)) }}</div>
                    @endif
                </td>
                <td class="p-3">{{ $s->nis }}</td>
                <td class="p-3 font-medium">{{ $s->nama }}</td>
                <td class="p-3">{{ $s->jenis_kelamin }}</td>
                <td class="p-3">{{ $s->kelas->nama }}</td>
                <td class="p-3">{{ $s->telepon_wali ?: '-' }}</td>
                <td class="p-3 text-right whitespace-nowrap">
                    @if ($admin)
                    <span class="edit-only items-center gap-3">
                        <a href="{{ route('siswa.edit', $s) }}" class="text-indigo-600 hover:underline">Edit</a>
                        <form action="{{ route('siswa.destroy', $s) }}" method="POST" class="inline" onsubmit="return confirm('Hapus siswa ini beserta riwayat kehadirannya?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="p-6 text-center text-slate-500">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="p-3">{{ $siswa->links() }}</div>
</div>
</div>

@if ($admin)
<script>
    document.getElementById('toggleEdit').addEventListener('click', function () {
        var on = document.getElementById('siswa-wrap').classList.toggle('editing');
        this.textContent = on ? 'Selesai Edit' : 'Edit Data Siswa';
    });
</script>
@endif
@endsection