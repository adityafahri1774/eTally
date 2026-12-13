@extends('layouts.app')
@section('title', $kelas->exists ? 'Edit Kelas' : 'Tambah Kelas')

@section('content')
<form action="{{ $kelas->exists ? route('kelas.update', $kelas) : route('kelas.store') }}" method="POST"
      class="bg-white rounded-xl shadow-sm p-6 max-w-xl space-y-4">
    @csrf
    @if ($kelas->exists) @method('PUT') @endif

    <div>
        <label class="text-sm font-medium">Nama Kelas</label>
        <input type="text" name="nama" value="{{ old('nama', $kelas->nama) }}" required class="mt-1 w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="text-sm font-medium">Tahun Ajaran</label>
        <input type="text" name="tahun_ajaran" value="{{ old('tahun_ajaran', $kelas->tahun_ajaran ?: '2026/2027') }}" required class="mt-1 w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="text-sm font-medium">Kuota Siswa</label>
        <input type="number" name="kuota" min="1" max="200" value="{{ old('kuota', $kelas->kuota ?: 36) }}" required class="mt-1 w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="text-sm font-medium">Wali Kelas</label>
        <select name="wali_id" class="mt-1 w-full border rounded-lg px-3 py-2">
            <option value="">- Belum ada -</option>
            @foreach ($guruList as $g)
                <option value="{{ $g->id }}" @selected(old('wali_id', $kelas->wali_id) == $g->id)>{{ $g->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex gap-2">
        <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg">Simpan</button>
        <a href="{{ route('kelas.index') }}" class="px-5 py-2 rounded-lg border">Batal</a>
    </div>
</form>
@endsection