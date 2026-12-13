@extends('layouts.app')
@section('title', 'Edit Kehadiran')

@section('content')
<form action="{{ route('kehadiran.update', $kehadiran) }}" method="POST" enctype="multipart/form-data"
      class="bg-white rounded-xl shadow-sm p-6 max-w-xl space-y-4">
    @csrf @method('PUT')

    <div>
        <div class="font-semibold">{{ $kehadiran->siswa->nama }}</div>
        <div class="text-sm text-slate-500">{{ $kehadiran->siswa->kelas->nama }} · {{ $kehadiran->tanggal->translatedFormat('d F Y') }}</div>
    </div>
    <div>
        <label class="text-sm font-medium">Status</label>
        <select name="status" class="mt-1 w-full border rounded-lg px-3 py-2">
            @foreach (\App\Models\Kehadiran::STATUS as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $kehadiran->status) === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-sm font-medium">Keterangan</label>
        <input type="text" name="keterangan" value="{{ old('keterangan', $kehadiran->keterangan) }}" class="mt-1 w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="text-sm font-medium">Bukti / surat (jpg, png, pdf, maks 2 MB)</label>
        @if ($kehadiran->bukti_url)
            <div class="my-2 text-sm">
                <a href="{{ $kehadiran->bukti_url }}" target="_blank" class="text-indigo-600 underline">Lihat file saat ini</a>
                <label class="ml-4"><input type="checkbox" name="hapus_bukti" value="1"> hapus file</label>
            </div>
        @endif
        <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full border rounded-lg px-3 py-2">
    </div>
    <div class="flex gap-2">
        <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg">Simpan</button>
        <a href="{{ route('kehadiran.index') }}" class="px-5 py-2 rounded-lg border">Batal</a>
    </div>
</form>
@endsection
