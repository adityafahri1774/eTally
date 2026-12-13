@extends('layouts.app')
@section('title', $guru->exists ? 'Edit Guru' : 'Tambah Guru')

@section('content')
<form action="{{ $guru->exists ? route('guru.update', $guru) : route('guru.store') }}" method="POST"
      class="bg-white rounded-xl shadow-sm p-6 max-w-xl space-y-4">
    @csrf
    @if ($guru->exists) @method('PUT') @endif

    <div>
        <label class="text-sm font-medium">Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name', $guru->name) }}" required class="mt-1 w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="text-sm font-medium">Email</label>
        <input type="email" name="email" value="{{ old('email', $guru->email) }}" required class="mt-1 w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="text-sm font-medium">Telepon</label>
        <input type="text" name="telepon" value="{{ old('telepon', $guru->telepon) }}" class="mt-1 w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="text-sm font-medium">Password {{ $guru->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
        <input type="password" name="password" {{ $guru->exists ? '' : 'required' }} class="mt-1 w-full border rounded-lg px-3 py-2">
    </div>
    <div class="flex gap-2">
        <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg">Simpan</button>
        <a href="{{ route('guru.index') }}" class="px-5 py-2 rounded-lg border">Batal</a>
    </div>
</form>
@endsection
