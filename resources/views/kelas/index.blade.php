@extends('layouts.app')
@section('title', 'Data Kelas')

@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<style>
    #kelas-wrap .edit-only { display: none; }
    #kelas-wrap.editing .edit-only { display: inline-flex; }
</style>
<div id="kelas-wrap">
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <form data-live action="{{ route('kelas.index') }}" method="GET">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama kelas..."
               class="border rounded-lg px-3 py-2 w-64">
    </form>
    @if ($admin)
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('kelas.create') }}" class="edit-only items-center bg-white border px-4 py-2 rounded-lg">+ Tambah Kelas</a>
        <button type="button" id="toggleEdit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Edit Data Kelas</button>
    </div>
    @endif
</div>

<div id="data-table" class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-slate-600">
            <tr><th class="p-3">Kelas</th><th class="p-3">Tahun Ajaran</th><th class="p-3">Wali Kelas</th><th class="p-3">Siswa / Kuota</th><th class="p-3 text-right">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse ($kelas as $k)
            <tr class="border-t">
                <td class="p-3 font-medium">{{ $k->nama }}</td>
                <td class="p-3">{{ $k->tahun_ajaran }}</td>
                <td class="p-3">{{ $k->wali->name ?? '-' }}</td>
                <td class="p-3 {{ $k->siswa_count >= $k->kuota ? 'text-red-600 font-medium' : '' }}">{{ $k->siswa_count }} / {{ $k->kuota }}</td>
                <td class="p-3 text-right whitespace-nowrap">
                    @if ($admin)
<span class="edit-only items-center gap-3">
                    <a href="{{ route('kelas.edit', $k) }}" class="text-indigo-600 hover:underline">Edit</a>
                    <form action="{{ route('kelas.destroy', $k) }}" method="POST" class="inline"
                          onsubmit="return confirm('Hapus kelas ini? Semua siswa & data kehadirannya ikut terhapus.')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                    </span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="p-6 text-center text-slate-500">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="p-3">{{ $kelas->links() }}</div>
</div>
</div>

@if ($admin)
<script>
    document.getElementById('toggleEdit').addEventListener('click', function () {
        var on = document.getElementById('kelas-wrap').classList.toggle('editing');
        this.textContent = on ? 'Selesai Edit' : 'Edit Data Kelas';
    });
</script>
@endif
@endsection