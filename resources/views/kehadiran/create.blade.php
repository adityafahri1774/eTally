@extends('layouts.app')
@section('title', 'Input Presensi')

@section('content')
<form action="{{ route('kehadiran.create') }}" method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-4 flex flex-wrap items-end gap-3">
    <div>
        <label class="text-sm font-medium block">Kelas</label>
        <select name="kelas_id" required class="border rounded-lg px-3 py-2">
            <option value="">- Pilih kelas -</option>
            @foreach ($kelasList as $k)
                <option value="{{ $k->id }}" @selected($kelas && $kelas->id === $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-sm font-medium block">Tanggal</label>
        <input type="date" name="tanggal" value="{{ $tanggal }}" max="{{ now()->toDateString() }}" class="border rounded-lg px-3 py-2">
    </div>
    <button class="bg-slate-800 text-white px-4 py-2 rounded-lg">Tampilkan Siswa</button>
</form>

@if ($kelas)
<form action="{{ route('kehadiran.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">
    <input type="hidden" name="tanggal" value="{{ $tanggal }}">

    <div class="flex items-center justify-between mb-3">
        <div class="font-semibold">{{ $kelas->nama }} · {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</div>
        <button type="button" onclick="document.querySelectorAll('input[value=hadir]').forEach(r => r.checked = true)"
                class="text-sm border bg-white px-3 py-1.5 rounded-lg">Tandai semua Hadir</button>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr><th class="p-3">#</th><th class="p-3">Nama</th><th class="p-3">Status</th><th class="p-3">Keterangan</th><th class="p-3">Bukti (surat)</th></tr>
            </thead>
            <tbody>
            @foreach ($siswa as $i => $s)
                @php $cur = $existing[$s->id]->status ?? 'hadir'; @endphp
                <tr class="border-t">
                    <td class="p-3">{{ $i + 1 }}</td>
                    <td class="p-3"><div class="font-medium">{{ $s->nama }}</div><div class="text-xs text-slate-500">{{ $s->nis }}</div></td>
                    <td class="p-3 whitespace-nowrap">
                        @foreach (\App\Models\Kehadiran::STATUS as $key => $label)
                            <label class="mr-3 inline-flex items-center gap-1">
                                <input type="radio" name="status[{{ $s->id }}]" value="{{ $key }}" @checked($cur === $key)> {{ $label }}
                            </label>
                        @endforeach
                    </td>
                    <td class="p-3"><input type="text" name="keterangan[{{ $s->id }}]" value="{{ $existing[$s->id]->keterangan ?? '' }}" class="border rounded-lg px-2 py-1 w-full min-w-[140px]"></td>
                    <td class="p-3">
                        <input type="file" name="bukti[{{ $s->id }}]" accept=".jpg,.jpeg,.png,.pdf" class="text-xs">
                        @if (! empty($existing[$s->id]->bukti_url))
                            <a href="{{ $existing[$s->id]->bukti_url }}" target="_blank" class="text-xs text-indigo-600 underline">file saat ini</a>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    @if ($siswa->isEmpty())
        <p class="mt-3 text-slate-500">Kelas ini belum memiliki siswa.</p>
    @else
        <button class="mt-4 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg">Simpan Presensi</button>
    @endif
</form>
@endif
@endsection
