@extends('layouts.app')
@section('title', $siswa->exists ? 'Edit Siswa' : 'Tambah Siswa')

@section('content')
<form action="{{ $siswa->exists ? route('siswa.update', $siswa) : route('siswa.store') }}" method="POST" enctype="multipart/form-data"
      class="bg-white rounded-xl shadow-sm p-6 max-w-xl space-y-4">
    @csrf
    @if ($siswa->exists) @method('PUT') @endif

    <div>
        <label class="text-sm font-medium">NIS</label>
        <input type="text" name="nis" value="{{ old('nis', $siswa->nis) }}" required class="mt-1 w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="text-sm font-medium">Nama Lengkap</label>
        <input type="text" name="nama" value="{{ old('nama', $siswa->nama) }}" required class="mt-1 w-full border rounded-lg px-3 py-2">
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="text-sm font-medium">Kelas</label>
            <select name="kelas_id" required class="mt-1 w-full border rounded-lg px-3 py-2">
                <option value="">- Pilih -</option>
                @foreach ($kelasList as $k)
                    <option value="{{ $k->id }}" @selected(old('kelas_id', $siswa->kelas_id) == $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-sm font-medium">Jenis Kelamin</label>
            <select name="jenis_kelamin" required class="mt-1 w-full border rounded-lg px-3 py-2">
                <option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'L')>Laki-laki</option>
                <option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'P')>Perempuan</option>
            </select>
        </div>
    </div>
    <div>
        <label class="text-sm font-medium">Telepon Wali (WhatsApp)</label>
        <input type="text" name="telepon_wali" value="{{ old('telepon_wali', $siswa->telepon_wali) }}" placeholder="08xxxxxxxxxx" class="mt-1 w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="text-sm font-medium">Foto (jpg/png, maks 2 MB)</label>
        @if ($siswa->foto_url)
            <img src="{{ $siswa->foto_url }}" class="w-20 h-20 rounded-lg object-cover my-2" alt="">
        @endif
        <input type="file" name="foto" accept="image/png,image/jpeg" class="mt-1 w-full border rounded-lg px-3 py-2">
    </div>
    <div class="flex gap-2">
        <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg">Simpan</button>
        <a href="{{ route('siswa.index') }}" class="px-5 py-2 rounded-lg border">Batal</a>
    </div>
</form>
@endsection
