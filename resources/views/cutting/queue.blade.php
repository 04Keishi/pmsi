<x-app-layout>
    <div class="mx-auto flex w-full gap-6 px-5 pb-12 sm:px-7">
        <aside aria-label="Pintasan Menu" class="sticky top-6 hidden min-h-[540px] w-14 shrink-0 flex-col items-center justify-between self-start rounded-full border border-[#CFD6E0]/70 bg-white py-3 shadow-sm lg:flex">
            <div class="flex flex-col items-center gap-3">
                <a href="{{ route('dashboard') }}" aria-label="Dashboard" class="flex h-10 w-10 items-center justify-center rounded-full text-[#6B747D] transition hover:bg-[#EBEEF4] hover:text-[#181C20]">
                    <span class="material-symbols-outlined text-xl" aria-hidden="true">grid_view</span>
                </a>
                <a href="{{ route('pesanan.create') }}" aria-label="Input Order" class="flex h-10 w-10 items-center justify-center rounded-full text-[#6B747D] transition hover:bg-[#EBEEF4] hover:text-[#181C20]">
                    <span class="material-symbols-outlined text-xl" aria-hidden="true">add_box</span>
                </a>
                <a href="{{ route('cutting.queue') }}" aria-label="Antrean Produksi" aria-current="page" class="flex h-10 w-10 items-center justify-center rounded-full bg-[#007BB9] text-white shadow-sm">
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
                <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <header class="flex flex-wrap items-end justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <h1 class="font-['Alatsi'] text-2xl leading-8 text-[#181C20] sm:text-[32px] sm:leading-10">
                        Papan Antrean Meja Cutting (2 Operator)
                    </h1>
                    <p class="text-sm text-[#6B747D]">
                        Atur prioritas pemotongan dan cetak lembar kerja SPK ber-QR untuk operator.
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E7F2FF] px-3.5 py-1.5 text-xs font-semibold text-[#003351]">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">check_circle</span>
                    {{ $siapPotong->count() }} SPK Siap Potong
                </span>
            </header>

            @if($batching->count() > 0)
                <section class="flex flex-col gap-3 rounded-2xl border border-[#007BB9]/20 bg-[#E7F2FF] p-5">
                    <header class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-[#006193]">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">splitscreen</span>
                        </span>
                        <div>
                            <h2 class="text-sm font-bold text-[#003351]">Rekomendasi Smart Batching</h2>
                            <p class="text-xs text-[#3F4850]">Gabungkan order dengan jenis kain sama untuk menghemat waktu gelar kain.</p>
                        </div>
                    </header>
                    <ul class="flex flex-col gap-2">
                        @foreach($batching as $batch)
                            <li class="rounded-xl border border-[#CFD6E0]/60 bg-white/80 px-4 py-3 text-sm text-[#181C20]">
                                Kain <strong>{{ $batch->jenis_kain }}</strong> memiliki <strong>{{ $batch->total_order }} SPK aktif</strong>
                                ({{ $batch->total_pcs }} pcs / {{ round($batch->total_jam, 2) }} jam). Pertimbangkan pemotongan sekaligus.
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <section class="flex flex-col gap-5 rounded-2xl border border-[#CFD6E0]/70 bg-white p-5 shadow-sm sm:p-6">
                <header class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#E7F2FF] text-[#003351]">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">play_arrow</span>
                    </span>
                    <div>
                        <h2 class="text-lg font-bold text-[#006193]">1. Antrean Siap Potong (Buffer Ready)</h2>
                        <p class="text-xs text-[#6B747D]">{{ $siapPotong->count() }} pesanan siap diproses operator cutting</p>
                    </div>
                </header>

                <div class="flex flex-col gap-4">
                    @forelse($siapPotong as $order)
                        <article class="flex flex-wrap items-center justify-between gap-4 rounded-xl border p-4 sm:p-5 {{ $order->is_rush_order ? 'border-[#D6007B]/40 bg-[#FFECF0]' : 'border-[#CFD6E0]/70 bg-[#F1F4FA]' }}">
                            <div class="flex min-w-0 flex-1 flex-col gap-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center rounded-full bg-[#D6007B] px-3 py-1 text-[11px] font-semibold text-white">Prioritas #{{ $order->urutan_prioritas }}</span>
                                    <a href="{{ route('pesanan.show', $order) }}" class="font-mono text-sm font-semibold text-[#006193] hover:underline">{{ $order->kode_spk }}</a>
                                    @if($order->is_rush_order)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-[#FFDAD6] px-2.5 py-1 text-[10px] font-bold text-[#93000A]">
                                            <span class="material-symbols-outlined text-sm" aria-hidden="true">priority_high</span>
                                            RUSH ORDER
                                        </span>
                                    @endif
                                    @if($order->status_produksi === 'proses_cutting')
                                        <span class="inline-flex rounded-full bg-[#FEF3C7] px-2.5 py-1 text-[10px] font-semibold text-[#78350F]">SEDANG DIPROSES</span>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="text-base font-semibold text-[#181C20]">{{ $order->nama_pelanggan }} — {{ $order->model_pakaian }}</h3>
                                    <p class="mt-1 text-xs leading-5 text-[#6B747D]">
                                        Kain: <strong class="text-[#181C20]">{{ $order->jenis_kain }}</strong>
                                        <span class="px-1">·</span>
                                        Qty: <strong class="text-[#181C20]">{{ $order->jumlah_pcs }} pcs</strong>
                                        <span class="px-1">·</span>
                                        Est. Cutting: <strong class="text-[#181C20]">{{ $order->estimasi_jam_cutting }} jam</strong>
                                        <span class="px-1">·</span>
                                        Deadline: <strong class="text-[#181C20]">{{ \Carbon\Carbon::parse($order->tanggal_deadline)->format('d M Y') }}</strong>
                                    </p>
                                </div>
                            </div>

                            <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                                <form method="POST" action="{{ route('cutting.prioritas', $order) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label class="sr-only" for="priority-{{ $order->id }}">Nomor prioritas {{ $order->kode_spk }}</label>
                                    <input id="priority-{{ $order->id }}" type="number" name="urutan_prioritas" value="{{ $order->urutan_prioritas }}" min="1" required class="w-20 rounded-full border border-[#CFD6E0] bg-white px-3 py-2 text-center font-mono text-sm tabular-nums text-[#181C20] focus:border-[#007BB9] focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                                    <button type="submit" class="inline-flex items-center justify-center rounded-full border border-[#CFD6E0] bg-white px-4 py-2 text-xs font-semibold text-[#181C20] transition hover:bg-[#EBEEF4]">
                                        Ubah Urutan
                                    </button>
                                </form>
                                <a href="{{ route('cutting.cetak-spk', $order) }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-1.5 rounded-full bg-[#007BB9] px-4 py-2 text-xs font-semibold text-white transition hover:brightness-95">
                                    <span class="material-symbols-outlined text-base" aria-hidden="true">qr_code_2</span>
                                    Cetak SPK (QR)
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-xl bg-[#F1F4FA] px-4 py-8 text-center">
                            <span class="material-symbols-outlined text-3xl text-[#6B747D]" aria-hidden="true">inventory_2</span>
                            <p class="mt-2 text-sm text-[#6B747D]">Belum ada pesanan siap potong di antrean.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <section class="flex flex-col gap-5 rounded-2xl border border-[#CFD6E0]/70 bg-white p-5 shadow-sm sm:p-6">
                <header class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#FFEFCD] text-[#3D2F00]">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">hourglass_empty</span>
                    </span>
                    <div>
                        <h2 class="text-lg font-bold text-[#3D2F00]">2. Ditahan di Buffer (Menunggu Kelengkapan Bahan/Pola)</h2>
                        <p class="text-xs text-[#6B747D]">{{ $menungguBahan->count() }} pesanan menunggu bahan atau pola</p>
                    </div>
                </header>

                <div class="flex flex-col gap-3">
                    @forelse($menungguBahan as $order)
                        <article class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-[#CFD6E0]/60 bg-[#EBEEF4]/60 p-4">
                            <div class="flex min-w-0 flex-1 flex-col gap-1">
                                <a href="{{ route('pesanan.show', $order) }}" class="font-mono text-sm font-semibold text-[#006193] hover:underline">{{ $order->kode_spk }}</a>
                                <h3 class="text-sm font-semibold text-[#181C20]">{{ $order->nama_pelanggan }} — {{ $order->model_pakaian }}</h3>
                                <p class="text-xs text-[#6B747D]">
                                    {{ $order->jenis_kain }} · {{ $order->jumlah_pcs }} pcs · Deadline:
                                    <strong class="text-[#181C20]">{{ \Carbon\Carbon::parse($order->tanggal_deadline)->format('d M Y') }}</strong>
                                </p>
                            </div>
                            <form method="POST" action="{{ route('pesanan.siap-potong', $order) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-full bg-[#15803D] px-4 py-2 text-xs font-semibold text-white transition hover:brightness-95">
                                    <span class="material-symbols-outlined text-base" aria-hidden="true">check</span>
                                    Bahan Lengkap — Masukkan Antrean
                                </button>
                            </form>
                        </article>
                    @empty
                        <div class="rounded-xl bg-[#EBEEF4]/60 px-4 py-8 text-center">
                            <span class="material-symbols-outlined text-3xl text-[#6B747D]" aria-hidden="true">task_alt</span>
                            <p class="mt-2 text-sm text-[#6B747D]">Tidak ada pesanan yang tertahan di buffer.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </main>
    </div>
</x-app-layout>
