<x-app-layout>
    @php
        $persenBeban = $kapasitasMingguIni['total_kapasitas'] > 0
            ? min(100, round(($kapasitasMingguIni['beban_terpakai'] / $kapasitasMingguIni['total_kapasitas']) * 100))
            : 0;
    @endphp

    <div class="mx-auto flex w-full gap-6 px-5 pb-12 sm:px-7">
        <aside aria-label="Pintasan Menu" class="sticky top-6 hidden min-h-[540px] w-14 shrink-0 flex-col items-center justify-between self-start rounded-full border border-[#CFD6E0]/70 bg-white py-3 shadow-sm lg:flex">
            <div class="flex flex-col items-center gap-3">
                <a href="{{ route('dashboard') }}" aria-label="Dashboard" class="flex h-10 w-10 items-center justify-center rounded-full bg-[#007BB9] text-white shadow-sm">
                    <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">grid_view</span>
                </a>
                <a href="{{ route('pesanan.create') }}" aria-label="Input Order" class="flex h-10 w-10 items-center justify-center rounded-full text-[#6B747D] transition hover:bg-[#EBEEF4] hover:text-[#181C20]">
                    <span class="material-symbols-outlined text-xl" aria-hidden="true">add_box</span>
                </a>
                <a href="{{ route('cutting.queue') }}" aria-label="Antrean Produksi" class="flex h-10 w-10 items-center justify-center rounded-full text-[#6B747D] transition hover:bg-[#EBEEF4] hover:text-[#181C20]">
                    <span class="material-symbols-outlined text-xl" aria-hidden="true">view_agenda</span>
                </a>
                <a href="{{ route('wip.scan') }}" aria-label="Scan QR / WIP" class="flex h-10 w-10 items-center justify-center rounded-full text-[#6B747D] transition hover:bg-[#EBEEF4] hover:text-[#181C20]">
                    <span class="material-symbols-outlined text-xl" aria-hidden="true">qr_code_scanner</span>
                </a>
                @if(auth()->user()->role === 'manajer')
                    <a href="{{ route('kapasitas.index') }}" aria-label="Atur Jam Cutting" class="flex h-10 w-10 items-center justify-center rounded-full text-[#6B747D] transition hover:bg-[#EBEEF4] hover:text-[#181C20]">
                        <span class="material-symbols-outlined text-xl" aria-hidden="true">schedule</span>
                    </a>
                @endif
            </div>
            <div class="flex flex-col items-center gap-2 border-t border-[#CFD6E0]/60 pt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" aria-label="Keluar" class="flex h-10 w-10 items-center justify-center rounded-full text-[#6B747D] transition hover:bg-[#FFDAD6] hover:text-[#93000A]">
                        <span class="material-symbols-outlined text-xl" aria-hidden="true">logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex min-w-0 flex-1 flex-col gap-6">
            @if(session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <h1 class="font-['Alatsi'] text-2xl leading-8 text-[#181C20] sm:text-[32px] sm:leading-10">
                        Dashboard Produksi - PT Arga Kreasi Widyatama
                    </h1>
                    <p class="text-sm text-[#6B747D]">
                        Pantau kapasitas meja cutting, posisi WIP aktif, dan risiko deadline SPK.
                    </p>
                </div>
                <div class="flex w-full items-center gap-2 sm:w-auto">
                    <div class="relative flex flex-1 items-center sm:flex-none">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3.5 text-[18px] text-[#6B747D]" aria-hidden="true">search</span>
                        <input id="dashboard-search" type="search" placeholder="Cari kode SPK atau pelanggan..." class="w-full rounded-full border border-[#CFD6E0]/80 bg-white py-2 pl-10 pr-4 text-xs text-[#181C20] placeholder:text-[#6B747D]/70 focus:border-[#007BB9] focus:outline-none focus:ring-1 focus:ring-[#007BB9] sm:w-64">
                    </div>
                    <a href="{{ route('pesanan.create') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-[#007BB9] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:brightness-95">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                        <span class="hidden sm:inline">Input Order</span>
                    </a>
                </div>
            </div>

            <section aria-label="Ringkasan Kapasitas dan Antrean" class="grid grid-cols-1 items-stretch gap-5 sm:grid-cols-2 xl:grid-cols-4">
                <article class="flex h-full flex-col justify-between gap-3 rounded-2xl border border-[#CFD6E0]/70 bg-white p-6 shadow-sm">
                    <header class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#E7F2FF] text-[#003351]">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">content_cut</span>
                            </span>
                            <h2 class="text-xs font-semibold text-[#6B747D]">Beban Cutting (7 Hari)</h2>
                        </div>
                    </header>
                    <div class="flex items-center gap-3">
                        <span class="font-['Alatsi'] text-[32px] leading-10 tabular-nums">{{ $persenBeban }}%</span>
                        <span class="rounded-full bg-[#E7F2FF] px-2.5 py-1 text-xs tabular-nums text-[#003351]">{{ $kapasitasMingguIni['beban_terpakai'] }}/{{ $kapasitasMingguIni['total_kapasitas'] }} Jam</span>
                    </div>
                    <p class="text-xs text-[#6B747D]">Sisa slot: <strong class="text-[#181C20]">{{ $kapasitasMingguIni['sisa_kapasitas'] }} jam</strong></p>
                </article>

                <article class="flex h-full flex-col justify-between gap-3 rounded-2xl border border-[#CFD6E0]/70 bg-white p-6 shadow-sm">
                    <header class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#FFEFCD] text-[#3D2F00]">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">layers</span>
                        </span>
                        <h2 class="text-xs font-semibold text-[#6B747D]">Antrean Meja Cutting</h2>
                    </header>
                    <div class="flex items-center gap-2">
                        <span class="font-['Alatsi'] text-[32px] leading-10 tabular-nums">{{ $stats['antrean_cutting'] }}</span>
                        <span class="text-sm font-semibold text-[#6B747D]">SPK</span>
                    </div>
                    <p class="text-xs text-[#6B747D]">Menunggu atau sedang diproses</p>
                </article>

                <article class="flex h-full flex-col justify-between gap-3 rounded-2xl border border-[#CFD6E0]/70 bg-white p-6 shadow-sm">
                    <header class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#FFECF0] text-[#640037]">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">local_shipping</span>
                        </span>
                        <h2 class="text-xs font-semibold text-[#6B747D]">Di Vendor Bordir</h2>
                    </header>
                    <div class="flex items-center gap-2">
                        <span class="font-['Alatsi'] text-[32px] leading-10 tabular-nums">{{ $stats['di_vendor'] }}</span>
                        <span class="text-sm font-semibold text-[#6B747D]">SPK</span>
                    </div>
                    <p class="text-xs text-[#6B747D]">Proses bordir eksternal</p>
                </article>

                <article class="flex h-full flex-col justify-between gap-3 rounded-2xl border border-[#CFD6E0]/70 bg-white p-6 shadow-sm">
                    <header class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#FFDAD6] text-[#93000A]">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">warning</span>
                        </span>
                        <h2 class="text-xs font-semibold text-[#6B747D]">Mendekati Deadline</h2>
                    </header>
                    <div class="flex items-center gap-2">
                        <span class="font-['Alatsi'] text-[32px] leading-10 text-[#BA1A1A] tabular-nums">{{ $stats['berisiko_telat'] }}</span>
                        <span class="rounded-full bg-[#FFDAD6] px-2.5 py-1 text-[11px] font-semibold text-[#93000A]">Perlu Prioritas</span>
                    </div>
                    <p class="text-xs text-[#6B747D]">Prediksi melewati deadline</p>
                </article>
            </section>

            @if(auth()->user()->role === 'manajer' && $rushOrdersMenunggu->count() > 0)
                <section class="flex flex-col gap-3 rounded-2xl border border-[#F5C400]/50 bg-[#FFEFCD] p-5">
                    <header>
                        <h2 class="text-base font-bold text-[#3D2F00]">Persetujuan Rush Order</h2>
                        <p class="text-xs text-[#745B00]">Permintaan yang menunggu keputusan manajer.</p>
                    </header>
                    <div class="flex flex-col gap-2">
                        @foreach($rushOrdersMenunggu as $rush)
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#CFD6E0]/60 bg-white p-3">
                                <div class="text-sm">
                                    <span class="font-mono font-bold text-[#006193]">{{ $rush->kode_spk }}</span>
                                    <span class="text-[#181C20]"> — {{ $rush->nama_pelanggan }}</span>
                                    <span class="text-xs text-[#6B747D]"> ({{ $rush->model_pakaian }}, {{ $rush->jumlah_pcs }} pcs / {{ $rush->estimasi_jam_cutting }} jam)</span>
                                </div>
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('pesanan.rush-decision', $rush) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="keputusan" value="disetujui">
                                        <button class="rounded-full bg-green-600 px-3 py-1.5 text-xs font-semibold text-white">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('pesanan.rush-decision', $rush) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="keputusan" value="ditolak">
                                        <button class="rounded-full bg-red-600 px-3 py-1.5 text-xs font-semibold text-white">Tolak</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="flex flex-col gap-5 rounded-2xl border border-[#CFD6E0]/70 bg-white p-5 shadow-sm sm:p-6">
                <header class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-[#181C20]">Monitoring Timeline &amp; Posisi WIP Aktif</h2>
                        <p class="text-xs text-[#6B747D]">{{ $pesananAktif->count() }} SPK aktif sedang berjalan di lantai produksi</p>
                    </div>
                    <div class="flex items-center gap-1 rounded-full bg-[#EBEEF4] p-1 text-[11px] font-semibold">
                        <button type="button" data-wip-filter="semua" class="wip-filter rounded-full bg-white px-3 py-1.5 text-[#181C20] shadow-sm">Semua ({{ $pesananAktif->count() }})</button>
                        <button type="button" data-wip-filter="cutting" class="wip-filter rounded-full px-3 py-1.5 text-[#6B747D]">Cutting ({{ $pesananAktif->whereIn('status_produksi', ['antrean_cutting', 'proses_cutting'])->count() }})</button>
                        <button type="button" data-wip-filter="sewing" class="wip-filter rounded-full px-3 py-1.5 text-[#6B747D]">Sewing ({{ $pesananAktif->where('status_produksi', 'sewing')->count() }})</button>
                    </div>
                </header>

                <div class="overflow-x-auto">
                    <table id="active-wip-table" class="w-full min-w-[1050px] border-collapse text-left">
                        <thead>
                            <tr class="rounded-lg bg-[#EBEEF4] text-xs text-[#6B747D]">
                                <th class="rounded-l-lg px-4 py-3 font-semibold">Kode SPK</th>
                                <th class="px-4 py-3 font-semibold">Pelanggan &amp; Model</th>
                                <th class="px-4 py-3 font-semibold">Kain &amp; Qty</th>
                                <th class="px-4 py-3 font-semibold">Beban Cutting</th>
                                <th class="px-4 py-3 font-semibold">Posisi Stasiun</th>
                                <th class="px-4 py-3 font-semibold">Info Vendor Bordir</th>
                                <th class="px-4 py-3 font-semibold">Deadline</th>
                                <th class="rounded-r-lg px-4 py-3 font-semibold">Prediksi Selesai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#CFD6E0]/60">
                            @forelse($pesananAktif as $item)
                                @php
                                    $tanggalDeadline = \Carbon\Carbon::parse($item->tanggal_deadline)->startOfDay();
                                    $sisaHari = (int) \Carbon\Carbon::today()->diffInDays($tanggalDeadline, false);
                                    $badgeDeadline = $sisaHari < 0
                                        ? 'bg-[#FFDAD6] text-[#93000A]'
                                        : ($sisaHari <= 2 ? 'bg-[#FEF3C7] text-[#78350F]' : 'bg-[#DCFCE7] text-[#14532D]');
                                    $filterStatus = in_array($item->status_produksi, ['antrean_cutting', 'proses_cutting']) ? 'cutting' : ($item->status_produksi === 'sewing' ? 'sewing' : 'lainnya');
                                @endphp
                                <tr data-wip-status="{{ $filterStatus }}" data-search-row="{{ strtolower($item->kode_spk.' '.$item->nama_pelanggan.' '.$item->model_pakaian) }}" onclick="window.location='{{ route('pesanan.show', $item) }}'" class="cursor-pointer transition hover:bg-[#F1F4FA]">
                                    <td class="px-4 py-4 align-top">
                                        <a href="{{ route('pesanan.show', $item) }}" class="font-mono text-xs font-bold text-[#006193] hover:underline">{{ $item->kode_spk }}</a>
                                    </td>
                                    <td class="px-4 py-4 align-top">
                                        <div class="text-sm font-semibold">{{ $item->nama_pelanggan }}</div>
                                        <div class="text-xs text-[#6B747D]">{{ $item->model_pakaian }}</div>
                                    </td>
                                    <td class="px-4 py-4 align-top">
                                        <div class="text-xs">{{ $item->jenis_kain }}</div>
                                        <div class="text-xs font-bold tabular-nums">{{ $item->jumlah_pcs }} pcs</div>
                                    </td>
                                    <td class="px-4 py-4 align-top text-sm tabular-nums">{{ $item->estimasi_jam_cutting }} jam</td>
                                    <td class="px-4 py-4 align-top">
                                        <span class="inline-flex rounded-full bg-[#E7F2FF] px-2.5 py-1 text-[11px] font-semibold text-[#003351]">{{ str_replace('_', ' ', $item->status_produksi) }}</span>
                                    </td>
                                    <td class="px-4 py-4 align-top text-xs">
                                        @if($item->status_produksi === 'vendor_bordir' && $item->vendorTerakhir)
                                            <strong>{{ $item->vendorTerakhir->nama_vendor }}</strong><br>
                                            Est. kembali: {{ $item->vendorTerakhir->tanggal_estimasi_kembali }}
                                        @else
                                            {{ $item->pakai_bordir ? 'Ya (Belum/Sudah Bordir)' : '-' }}
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 align-top">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold tabular-nums {{ $badgeDeadline }}">{{ $tanggalDeadline->format('d M Y') }} ({{ $sisaHari }} hari)</span>
                                    </td>
                                    <td class="px-4 py-4 align-top">
                                        <div class="flex flex-col items-start gap-1">
                                            <span class="text-xs font-bold tabular-nums">{{ $item->prediksi['tgl_prediksi_selesai'] }}</span>
                                            <span class="text-[11px] text-[#6B747D]">
                                                Est. Potong: {{ $item->prediksi['tgl_selesai_cutting'] }}
                                                @if($item->prediksi['tgl_selesai_bordir'])
                                                    | Bordir: {{ $item->prediksi['tgl_selesai_bordir'] }}
                                                @endif
                                            </span>
                                            <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-bold {{ $item->prediksi['selisih_hari'] >= 0 ? 'bg-[#DCFCE7] text-[#14532D]' : 'bg-[#FFDAD6] text-[#93000A]' }}">
                                                {{ $item->prediksi['status_prediksi'] }}
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-sm text-[#6B747D]">Tidak ada pesanan aktif.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="flex flex-col gap-5 rounded-2xl border border-[#CFD6E0]/70 bg-white p-5 shadow-sm sm:p-6">
                <header class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-lg font-bold text-[#181C20]">Riwayat Produksi Selesai</h2>
                    <span class="rounded-full bg-[#DCFCE7] px-3 py-1 text-[11px] font-semibold text-[#14532D]">Total Selesai: {{ $pesananSelesai->count() }} SPK</span>
                </header>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] border-collapse text-left">
                        <thead>
                            <tr class="rounded-lg bg-[#EBEEF4] text-xs text-[#6B747D]">
                                <th class="rounded-l-lg px-4 py-3 font-semibold">Kode SPK</th>
                                <th class="px-4 py-3 font-semibold">Pelanggan &amp; Model</th>
                                <th class="px-4 py-3 font-semibold">Kain &amp; Qty Akhir</th>
                                <th class="px-4 py-3 font-semibold">Total Jam Cutting</th>
                                <th class="px-4 py-3 font-semibold">Target Deadline</th>
                                <th class="px-4 py-3 font-semibold">Tanggal Selesai Aktual</th>
                                <th class="rounded-r-lg px-4 py-3 font-semibold">Ketepatan Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#CFD6E0]/60">
                            @forelse($pesananSelesai as $done)
                                @php
                                    $tglSelesai = \Carbon\Carbon::parse($done->updated_at)->startOfDay();
                                    $tglDeadline = \Carbon\Carbon::parse($done->tanggal_deadline)->startOfDay();
                                    $tepatWaktu = $tglSelesai->lte($tglDeadline);
                                    $selisih = $tglSelesai->diffInDays($tglDeadline, false);
                                @endphp
                                <tr onclick="window.location='{{ route('pesanan.show', $done) }}'" class="cursor-pointer transition hover:bg-[#F1F4FA]">
                                    <td class="px-4 py-4"><a href="{{ route('pesanan.show', $done) }}" class="font-mono text-xs font-bold text-[#006193] hover:underline">{{ $done->kode_spk }}</a></td>
                                    <td class="px-4 py-4"><div class="text-sm font-semibold">{{ $done->nama_pelanggan }}</div><div class="text-xs text-[#6B747D]">{{ $done->model_pakaian }}</div></td>
                                    <td class="px-4 py-4"><div class="text-xs">{{ $done->jenis_kain }}</div><div class="text-xs font-bold">{{ $done->jumlah_pcs }} pcs</div></td>
                                    <td class="px-4 py-4 text-sm tabular-nums">{{ $done->estimasi_jam_cutting }} jam</td>
                                    <td class="px-4 py-4 text-sm">{{ $tglDeadline->format('d M Y') }}</td>
                                    <td class="px-4 py-4 text-sm font-semibold">{{ \Carbon\Carbon::parse($done->updated_at)->format('d M Y, H:i') }}</td>
                                    <td class="px-4 py-4">
                                        @if($tepatWaktu)
                                            <span class="inline-flex rounded-full bg-[#DCFCE7] px-2.5 py-1 text-[11px] font-semibold text-[#14532D]">TEPAT WAKTU {{ $selisih > 0 ? "(+$selisih hari)" : '' }}</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-[#FFDAD6] px-2.5 py-1 text-[11px] font-semibold text-[#93000A]">TERLAMBAT {{ abs($selisih) }} HARI</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-8 text-center text-sm text-[#6B747D]">Belum ada pesanan yang berstatus selesai.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script>
        const searchInput = document.getElementById('dashboard-search');
        const wipFilters = document.querySelectorAll('.wip-filter');
        let activeWipFilter = 'semua';

        function applyWipFilters() {
            const query = searchInput.value.trim().toLowerCase();
            document.querySelectorAll('#active-wip-table tbody tr[data-wip-status]').forEach((row) => {
                const matchesFilter = activeWipFilter === 'semua' || row.dataset.wipStatus === activeWipFilter;
                const matchesSearch = !query || row.dataset.searchRow.includes(query);
                row.classList.toggle('hidden', !(matchesFilter && matchesSearch));
            });
        }

        searchInput.addEventListener('input', applyWipFilters);
        wipFilters.forEach((button) => {
            button.addEventListener('click', function () {
                activeWipFilter = this.dataset.wipFilter;
                wipFilters.forEach((item) => {
                    item.classList.remove('bg-white', 'text-[#181C20]', 'shadow-sm');
                    item.classList.add('text-[#6B747D]');
                });
                this.classList.add('bg-white', 'text-[#181C20]', 'shadow-sm');
                this.classList.remove('text-[#6B747D]');
                applyWipFilters();
            });
        });
    </script>
</x-app-layout>
