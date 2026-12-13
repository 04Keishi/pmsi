<x-app-layout>
    @php
        $logFinishing = $pesanan->logs->whereIn('stasiun_tujuan', ['finishing_packing', 'selesai'])->first();
        $pcsAktif = $logFinishing ? $logFinishing->jumlah_pcs_diproses : $pesanan->jumlah_pcs;
        $sisaKurang = max(0, $pesanan->jumlah_pcs - $pcsAktif);
        $statusProduksi = str_replace('_', ' ', $pesanan->status_produksi);
        $statusBadge = $prediksi['selisih_hari'] >= 0
            ? 'bg-[#DCFCE7] text-[#14532D]'
            : 'bg-[#FFDAD6] text-[#93000A]';
    @endphp

    <div class="mx-auto flex w-full gap-6 px-5 pb-12 sm:px-7">
        <aside aria-label="Pintasan Menu" class="sticky top-6 hidden min-h-[540px] w-14 shrink-0 flex-col items-center justify-between self-start rounded-full border border-[#CFD6E0]/70 bg-white py-3 shadow-sm lg:flex">
            <div class="flex flex-col items-center gap-3">
                <a href="{{ route('dashboard') }}" aria-label="Dashboard" class="flex h-10 w-10 items-center justify-center rounded-full text-[#6B747D] transition hover:bg-[#EBEEF4] hover:text-[#181C20]">
                    <span class="material-symbols-outlined text-xl" aria-hidden="true">grid_view</span>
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
            <header class="flex flex-wrap items-end justify-between gap-4">
                <div class="flex flex-col gap-2">
                    <a href="{{ route('dashboard') }}" class="inline-flex w-fit items-center gap-1.5 text-xs font-semibold text-[#006193] hover:underline">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
                        Kembali ke Dashboard
                    </a>
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="font-['Alatsi'] text-2xl leading-8 text-[#181C20] sm:text-[32px] sm:leading-10">Detail Pesanan &amp; SPK</h1>
                        <span class="rounded-full bg-[#E7F2FF] px-3 py-1 font-mono text-sm font-semibold text-[#003351]">{{ $pesanan->kode_spk }}</span>
                    </div>
                </div>
                <a href="{{ route('cutting.cetak-spk', $pesanan) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-full bg-[#007BB9] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:brightness-95">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">qr_code_2</span>
                    Cetak SPK (QR)
                </a>
            </header>

            <div class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-2">
                <section class="flex h-full flex-col gap-4 rounded-2xl border border-[#CFD6E0]/70 bg-white p-5 shadow-sm sm:p-6">
                    <header class="flex items-center gap-3 border-b border-[#CFD6E0]/60 pb-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#E7F2FF] text-[#003351]">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">receipt_long</span>
                        </span>
                        <h2 class="text-lg font-bold text-[#181C20]">Informasi Pesanan</h2>
                    </header>

                    <dl class="flex flex-col gap-3">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#6B747D]">Pelanggan</dt>
                            <dd class="text-right text-sm font-semibold text-[#181C20]">{{ $pesanan->nama_pelanggan }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#6B747D]">Model Pakaian</dt>
                            <dd class="text-right text-sm font-semibold text-[#181C20]">{{ $pesanan->model_pakaian }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#6B747D]">Jenis Kain</dt>
                            <dd class="text-right text-sm font-semibold text-[#181C20]">{{ $pesanan->jenis_kain }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#6B747D]">Kompleksitas Pola</dt>
                            <dd class="text-right text-sm font-semibold text-[#181C20]">{{ $pesanan->kompleksitas->nama_level }} ({{ $pesanan->kompleksitas->estimasi_menit_per_pcs }} mnt/pcs)</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#6B747D]">Vendor Bordir</dt>
                            <dd class="text-right text-sm font-semibold text-[#181C20]">{{ $pesanan->pakai_bordir ? 'Ya (Eksternal)' : 'Tidak' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-[#6B747D]">Deadline Klien</dt>
                            <dd class="text-right text-sm font-semibold tabular-nums text-[#BA1A1A]">{{ \Carbon\Carbon::parse($pesanan->tanggal_deadline)->format('d M Y') }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="flex h-full flex-col justify-between gap-5 rounded-2xl border border-[#CFD6E0]/70 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex flex-col gap-4">
                        <header class="flex items-center justify-between gap-3 border-b border-[#CFD6E0]/60 pb-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#FFECF0] text-[#640037]">
                                    <span class="material-symbols-outlined text-lg" aria-hidden="true">timeline</span>
                                </span>
                                <h2 class="text-lg font-bold text-[#181C20]">Prediksi Timeline Sistem</h2>
                            </div>
                            <span class="inline-flex rounded-full bg-[#E7F2FF] px-3 py-1 text-[11px] font-semibold uppercase text-[#003351]">{{ $statusProduksi }}</span>
                        </header>

                        <dl class="flex flex-col gap-3">
                            <div class="flex items-start justify-between gap-4">
                                <dt class="text-sm text-[#6B747D]">1. Prediksi Selesai Cutting</dt>
                                <dd class="text-right text-sm font-semibold {{ $prediksi['tgl_selesai_cutting'] === 'Sudah Selesai' ? 'text-[#15803D]' : 'text-[#181C20]' }}">{{ $prediksi['tgl_selesai_cutting'] }}</dd>
                            </div>
                            @if($prediksi['tgl_selesai_bordir'])
                                <div class="flex items-start justify-between gap-4">
                                    <dt class="text-sm text-[#6B747D]">2. Prediksi Kembali Bordir</dt>
                                    <dd class="text-right text-sm font-semibold {{ $prediksi['tgl_selesai_bordir'] === 'Sudah Selesai' ? 'text-[#15803D]' : 'text-[#181C20]' }}">{{ $prediksi['tgl_selesai_bordir'] }}</dd>
                                </div>
                            @endif
                            <div class="flex items-start justify-between gap-4">
                                <dt class="text-sm text-[#6B747D]">{{ $prediksi['tgl_selesai_bordir'] ? '3.' : '2.' }} Prediksi Selesai Sewing</dt>
                                <dd class="text-right text-sm font-semibold {{ $prediksi['tgl_selesai_sewing'] === 'Sudah Selesai' ? 'text-[#15803D]' : 'text-[#181C20]' }}">{{ $prediksi['tgl_selesai_sewing'] }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <dt class="text-sm text-[#6B747D]">{{ $prediksi['tgl_selesai_bordir'] ? '4.' : '3.' }} Prediksi Selesai QC</dt>
                                <dd class="text-right text-sm font-semibold {{ $prediksi['tgl_selesai_qc'] === 'Sudah Selesai' ? 'text-[#15803D]' : 'text-[#181C20]' }}">{{ $prediksi['tgl_selesai_qc'] }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#CFD6E0]/60 pt-4">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs text-[#6B747D]">{{ $prediksi['tgl_selesai_bordir'] ? '5.' : '4.' }} Packaging / Final Selesai</span>
                            <span class="font-['Alatsi'] text-2xl tabular-nums text-[#006193]">{{ $prediksi['tgl_prediksi_selesai'] }}</span>
                        </div>
                        <span class="inline-flex rounded-full px-3.5 py-1.5 text-[11px] font-semibold {{ $statusBadge }}">{{ $prediksi['status_prediksi'] }}</span>
                    </div>
                </section>
            </div>

            <section class="flex flex-col gap-6 rounded-2xl border border-[#CFD6E0]/70 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-4">
                    <header class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#FFEFCD] text-[#3D2F00]">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">straighten</span>
                        </span>
                        <h2 class="text-lg font-bold text-[#181C20]">Rincian Ukuran &amp; Kalkulasi Waktu Cutting</h2>
                    </header>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[720px] border-collapse text-left">
                            <thead>
                                <tr class="bg-[#EBEEF4] text-xs text-[#6B747D]">
                                    <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">Ukuran</th>
                                    <th scope="col" class="px-4 py-3 font-semibold">Jumlah (Pcs)</th>
                                    <th scope="col" class="px-4 py-3 font-semibold">Standar Kompleksitas</th>
                                    <th scope="col" class="px-4 py-3 font-semibold">Pengali Ukuran</th>
                                    <th scope="col" class="rounded-r-lg px-4 py-3 text-right font-semibold">Estimasi Waktu Potong</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#CFD6E0]/60">
                                @forelse($pesanan->detailUkuran as $detail)
                                    <tr class="transition hover:bg-[#F1F4FA]">
                                        <td class="px-4 py-3.5 text-sm font-bold text-[#181C20]">{{ $detail->ukuran }}</td>
                                        <td class="px-4 py-3.5 text-sm tabular-nums">{{ $detail->jumlah_pcs }} pcs</td>
                                        <td class="px-4 py-3.5 text-sm text-[#6B747D]">{{ $pesanan->kompleksitas->estimasi_menit_per_pcs }} menit/pcs</td>
                                        <td class="px-4 py-3.5 text-sm tabular-nums">{{ $detail->faktor_pengali }}x</td>
                                        <td class="px-4 py-3.5 text-right font-mono text-sm tabular-nums text-[#006193]">{{ number_format($detail->estimasi_jam_ukuran, 2) }} jam</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-sm text-[#6B747D]">Belum ada rincian ukuran untuk SPK ini.</td>
                                    </tr>
                                @endforelse
                                <tr>
                                    <td colspan="4" class="px-4 py-3.5 text-right text-sm text-[#6B747D]">
                                        Tambahan Waktu Setup Ganti Pola ({{ $pesanan->detailUkuran->count() }} varian × 0.25 jam)
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-mono text-sm font-semibold tabular-nums">{{ number_format($pesanan->waktu_setup_pola, 2) }} jam</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr class="bg-[#E7F2FF]/70">
                                    <td class="rounded-l-lg px-4 py-3.5 text-sm font-bold">TOTAL</td>
                                    <td class="px-4 py-3.5 text-sm font-bold tabular-nums">{{ $pesanan->jumlah_pcs }} pcs</td>
                                    <td colspan="2" class="px-4 py-3.5 text-right text-sm font-bold">Total Waktu Cutting Keseluruhan</td>
                                    <td class="rounded-r-lg px-4 py-3.5 text-right font-mono text-sm font-bold tabular-nums text-[#006193]">{{ number_format($pesanan->estimasi_jam_cutting, 2) }} jam</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="flex flex-col gap-4 border-t border-[#CFD6E0]/60 pt-5">
                    <header class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-lg font-bold text-[#181C20]">Riwayat Perpindahan Divisi &amp; Kontrol Kualitas (QC)</h2>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex rounded-full bg-[#EBEEF4] px-3 py-1 text-[11px] font-semibold tabular-nums text-[#181C20]">Target Order: {{ $pesanan->jumlah_pcs }} pcs</span>
                            <span class="inline-flex rounded-full bg-[#DCFCE7] px-3 py-1 text-[11px] font-semibold tabular-nums text-[#14532D]">Lolos Proses: {{ $pcsAktif }} pcs</span>
                            @if($sisaKurang > 0)
                                <span class="inline-flex rounded-full bg-[#FFDAD6] px-3 py-1 text-[11px] font-semibold tabular-nums text-[#93000A]">Reject / Kurang: {{ $sisaKurang }} pcs</span>
                            @endif
                        </div>
                    </header>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[720px] border-collapse text-left">
                            <thead>
                                <tr class="bg-[#EBEEF4] text-xs text-[#6B747D]">
                                    <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">Waktu Scan</th>
                                    <th scope="col" class="px-4 py-3 font-semibold">Stasiun Tujuan</th>
                                    <th scope="col" class="px-4 py-3 font-semibold">Lolos / Diproses</th>
                                    <th scope="col" class="px-4 py-3 font-semibold">Reject (QC)</th>
                                    <th scope="col" class="rounded-r-lg px-4 py-3 font-semibold">Keterangan Vendor</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#CFD6E0]/60">
                                @forelse($pesanan->logs as $log)
                                    <tr class="transition hover:bg-[#F1F4FA]">
                                        <td class="px-4 py-3.5 text-xs tabular-nums text-[#6B747D]">{{ \Carbon\Carbon::parse($log->waktu_scan)->format('d M Y H:i') }}</td>
                                        <td class="px-4 py-3.5">
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase {{ $log->stasiun_tujuan === 'vendor_bordir' ? 'bg-[#FFECF0] text-[#640037]' : 'bg-[#E7F2FF] text-[#003351]' }}">{{ str_replace('_', ' ', $log->stasiun_tujuan) }}</span>
                                        </td>
                                        <td class="px-4 py-3.5 text-sm font-semibold tabular-nums text-[#15803D]">{{ $log->jumlah_pcs_diproses }} pcs</td>
                                        <td class="px-4 py-3.5 text-sm font-semibold tabular-nums {{ $log->jumlah_pcs_reject > 0 ? 'text-[#BA1A1A]' : 'text-[#6B747D]' }}">{{ $log->jumlah_pcs_reject }} pcs</td>
                                        <td class="px-4 py-3.5 text-xs text-[#6B747D]">
                                            {{ $log->nama_vendor ? $log->nama_vendor.' (Est: '.\Carbon\Carbon::parse($log->tanggal_estimasi_kembali)->format('d M Y').')' : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-sm text-[#6B747D]">Belum ada riwayat scan perpindahan divisi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>
</x-app-layout>
