@extends('layouts.app')
@section('title', 'Rekap & Laporan Kehadiran')

@section('content')
<form action="{{ route('rekap.index') }}" method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-4 flex flex-wrap items-end gap-3">
    <div>
        <label class="text-sm font-medium block">Kelas</label>
        <select name="kelas_id" class="border rounded-lg px-3 py-2">
            @foreach ($kelasList as $k)
                <option value="{{ $k->id }}" @selected($kelas && $kelas->id === $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-sm font-medium block">Bulan</label>
        <input type="month" name="bulan" value="{{ $bulan }}" class="border rounded-lg px-3 py-2">
    </div>
    <button class="bg-slate-800 text-white px-4 py-2 rounded-lg">Tampilkan</button>
    @if ($kelas)
        <a href="{{ route('rekap.pdf', ['kelas_id' => $kelas->id, 'bulan' => $bulan]) }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">Unduh PDF</a>
    @endif
</form>

@if ($kelas)
    <div class="mb-3 text-sm text-slate-600">
        {{ $kelas->nama }} · {{ $label }} · {{ $hariAktif }} hari tercatat
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="p-3">No</th><th class="p-3">NIS</th><th class="p-3">Nama</th>
                    <th class="p-3 text-center">H</th><th class="p-3 text-center">S</th><th class="p-3 text-center">I</th><th class="p-3 text-center">A</th>
                    <th class="p-3">Kehadiran</th><th class="p-3">Catatan</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($rows as $i => $r)
                <tr class="border-t {{ $r->perhatian ? 'bg-red-50' : '' }}">
                    <td class="p-3">{{ $i + 1 }}</td>
                    <td class="p-3">{{ $r->nis }}</td>
                    <td class="p-3 font-medium">{{ $r->nama }}</td>
                    <td class="p-3 text-center">{{ $r->hadir_count }}</td>
                    <td class="p-3 text-center">{{ $r->sakit_count }}</td>
                    <td class="p-3 text-center">{{ $r->izin_count }}</td>
                    <td class="p-3 text-center">{{ $r->alpa_count }}</td>
                    <td class="p-3 w-48">
                        <div class="flex items-center gap-2">
                            <div class="flex-1 bg-slate-200 rounded-full h-2">
                                <div class="h-2 rounded-full {{ $r->persen >= 75 ? 'bg-green-500' : 'bg-red-500' }}" style="width: {{ $r->persen }}%"></div>
                            </div>
                            <span class="text-xs w-10">{{ $r->persen }}%</span>
                        </div>
                    </td>
                    <td class="p-3 whitespace-nowrap">
                        @if ($r->perhatian)
                            <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded-full mr-1">Perlu perhatian</span>
                            @if ($r->wa)
                                <a href="{{ $r->wa }}" target="_blank" class="text-xs bg-green-600 text-white px-2 py-1 rounded-full">Kirim WA</a>
                            @endif
                        @else
                            <span class="text-slate-400 text-xs">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="p-6 text-center text-slate-500">Belum ada siswa.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <p class="text-xs text-slate-500 mt-2">H = Hadir, S = Sakit, I = Izin, A = Alpha. "Perlu perhatian": alpa 3x atau lebih, atau kehadiran di bawah 75%.</p>
@else
    <p class="text-slate-500">Belum ada kelas yang dapat diakses.</p>
@endif
@endsection
