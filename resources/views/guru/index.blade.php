@extends('layouts.app')
@section('title', 'Data Guru')

@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<style>
    #guru-wrap .edit-only { display: none; }
    #guru-wrap.editing .edit-only { display: inline-flex; }
</style>
<div id="guru-wrap">
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <form data-live action="{{ route('guru.index') }}" method="GET">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / email..." class="border rounded-lg px-3 py-2 w-64">
    </form>
    @if ($admin)
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('guru.create') }}" class="edit-only items-center bg-white border px-4 py-2 rounded-lg">+ Tambah Guru</a>
        <button type="button" id="toggleEdit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Edit Data Guru</button>
    </div>
    @endif
</div>

<div id="data-table" class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-slate-600">
            <tr><th class="p-3">Nama</th><th class="p-3">Email</th><th class="p-3">Telepon</th><th class="p-3">Kelas Diampu</th><th class="p-3 text-right">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse ($guru as $g)
            <tr class="border-t">
                <td class="p-3 font-medium">{{ $g->name }}</td>
                <td class="p-3">{{ $g->email }}</td>
                <td class="p-3">{{ $g->telepon ?: '-' }}</td>
                <td class="p-3">{{ $g->kelas_count }}</td>
                <td class="p-3 text-right whitespace-nowrap">
                    @if ($admin)
<span class="edit-only items-center gap-3">
                        <a href="{{ route('guru.edit', $g) }}" class="text-indigo-600 hover:underline">Edit</a>
                        <form action="{{ route('guru.destroy', $g) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun guru ini?')">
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
    <div class="p-3">{{ $guru->links() }}</div>
</div>
</div>

@if ($admin)
<script>
    document.getElementById('toggleEdit').addEventListener('click', function () {
        var on = document.getElementById('guru-wrap').classList.toggle('editing');
        this.textContent = on ? 'Selesai Edit' : 'Edit Data Guru';
    });
</script>
@endif
@endsection