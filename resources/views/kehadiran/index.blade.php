@extends('layouts.app')
@section('title', 'Riwayat Kehadiran')

@section('content')
<div class="mb-4">
    <form action="{{ route('kehadiran.index') }}" method="GET" class="flex flex-wrap items-end gap-2">
        {{-- Kiri: pencarian langsung saat diketik --}}
        <input type="search" id="search" name="q" value="{{ request('q') }}" placeholder="Cari nama / NIS..."
               aria-label="Cari nama atau NIS" autocomplete="off" class="border rounded-lg px-3 py-2 w-48">

        {{-- Kanan: filter hanya diterapkan saat tombol Tampilkan ditekan --}}
        <div class="ml-auto flex flex-wrap items-end justify-end gap-2">
            <select name="kelas_id" aria-label="Filter kelas" class="border rounded-lg px-3 py-2">
                <option value="">Semua kelas</option>
                @foreach ($kelasList as $kelas)
                    <option value="{{ $kelas->id }}" @selected(request('kelas_id') == $kelas->id)>{{ $kelas->nama }}</option>
                @endforeach
            </select>
            <select name="status" aria-label="Filter status" class="border rounded-lg px-3 py-2">
                <option value="">Semua status</option>
                @foreach (\App\Models\Kehadiran::STATUS as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === (string) $key)>{{ $label }}</option>
                @endforeach
            </select>
            <div>
                <label for="dari" class="block text-xs text-slate-500 mb-0.5">Dari tanggal</label>
                <input type="date" id="dari" name="dari" value="{{ $dari }}" class="border rounded-lg px-3 py-2">
            </div>
            <div>
                <label for="sampai" class="block text-xs text-slate-500 mb-0.5">Sampai tanggal</label>
                <input type="date" id="sampai" name="sampai" value="{{ request('sampai') }}" class="border rounded-lg px-3 py-2">
            </div>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg">Tampilkan</button>
        </div>
    </form>
</div>

<div id="data-table" class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-slate-600">
            <tr>
                <th class="p-3">Tanggal</th>
                <th class="p-3">NIS</th>
                <th class="p-3">Nama</th>
                <th class="p-3">Kelas</th>
                <th class="p-3">Status</th>
                <th class="p-3">Keterangan</th>
                <th class="p-3">Bukti</th>
                <th class="p-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($kehadiran as $k)
            <tr class="border-t">
                <td class="p-3 whitespace-nowrap">{{ $k->tanggal?->translatedFormat('d M Y') ?? '-' }}</td>
                <td class="p-3">{{ $k->siswa?->nis ?? '-' }}</td>
                <td class="p-3 font-medium">{{ $k->siswa?->nama ?? '-' }}</td>
                <td class="p-3">{{ $k->siswa?->kelas?->nama ?? '-' }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 rounded-full text-xs {{ \App\Models\Kehadiran::BADGE[$k->status] ?? '' }}">
                        {{ \App\Models\Kehadiran::STATUS[$k->status] ?? '-' }}
                    </span>
                </td>
                <td class="p-3">{{ $k->keterangan ?: '-' }}</td>
                <td class="p-3">
                    @if ($k->bukti_url)
                        <a href="{{ $k->bukti_url }}" target="_blank" rel="noopener" class="text-indigo-600 hover:underline">Lihat</a>
                    @else
                        -
                    @endif
                </td>
                <td class="p-3 text-right whitespace-nowrap">
                    <a href="{{ route('kehadiran.edit', $k) }}" class="text-indigo-600 hover:underline mr-3">Edit</a>
                    <form action="{{ route('kehadiran.destroy', $k) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data kehadiran ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="p-6 text-center text-slate-500">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="p-3">{{ $kehadiran->links() }}</div>
</div>

<script>
// langsung dijalankan, karena DOMContentLoaded tidak terulang saat pindah halaman tanpa reload
(() => {
    const input = document.getElementById('search');
    let timer, controller;

    async function cari() {
        if (!input.isConnected) return; // sudah pindah halaman
        clearTimeout(timer);
        controller?.abort(); // batalkan request lama
        controller = new AbortController();

        // Pakai filter yang sudah diterapkan (dari URL), bukan yang baru dipilih di dropdown
        const url = new URL(window.location.href);
        const q = input.value.trim();
        q ? url.searchParams.set('q', q) : url.searchParams.delete('q');
        url.searchParams.delete('page'); // kembali ke halaman 1

        try {
            const res = await fetch(url, { signal: controller.signal });
            if (res.redirected) return window.location.reload(); // misalnya sesi login habis
            if (!res.ok) return;

            const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
            const tabelBaru = doc.getElementById('data-table');
            if (!tabelBaru || !input.isConnected) return;

            document.getElementById('data-table').innerHTML = tabelBaru.innerHTML;
            history.replaceState(null, '', url);
        } catch (e) {
            if (e.name !== 'AbortError') console.error(e);
        }
    }

    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(cari, 300); // tunggu berhenti mengetik 0,3 detik
    });

    // Enter hanya mencari, tidak ikut menerapkan dropdown
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            cari();
        }
    });
})();
</script>
@endsection