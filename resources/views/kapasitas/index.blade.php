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
                <a href="{{ route('cutting.queue') }}" aria-label="Antrean Produksi" class="flex h-10 w-10 items-center justify-center rounded-full text-[#6B747D] transition hover:bg-[#EBEEF4] hover:text-[#181C20]">
                    <span class="material-symbols-outlined text-xl" aria-hidden="true">view_agenda</span>
                </a>
                <a href="{{ route('wip.scan') }}" aria-label="Scan QR / WIP" class="flex h-10 w-10 items-center justify-center rounded-full text-[#6B747D] transition hover:bg-[#EBEEF4] hover:text-[#181C20]">
                    <span class="material-symbols-outlined text-xl" aria-hidden="true">qr_code_scanner</span>
                </a>
                <a href="{{ route('kapasitas.index') }}" aria-label="Atur Jam Cutting" aria-current="page" class="flex h-10 w-10 items-center justify-center rounded-full bg-[#007BB9] text-white shadow-sm">
                    <span class="material-symbols-outlined text-xl" aria-hidden="true">schedule</span>
                </a>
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
            @if(session('error'))
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <header class="flex flex-col gap-1">
                <h1 class="font-['Alatsi'] text-2xl leading-8 text-[#181C20] sm:text-[32px] sm:leading-10">
                    Pengaturan Kapasitas Cutting &amp; Kalender Lembur
                </h1>
                <p class="text-sm text-[#6B747D]">
                    Sesuaikan jumlah operator aktif, pengecualian lembur harian, dan standar menit per pola.
                </p>
            </header>

            <div class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-2">
                <section class="flex h-full flex-col justify-between gap-5 rounded-2xl border border-[#CFD6E0]/70 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex flex-col gap-4">
                        <header class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#E7F2FF] text-[#003351]">
                                <span class="material-symbols-outlined text-lg" aria-hidden="true">groups</span>
                            </span>
                            <h2 class="text-lg font-bold text-[#181C20]">1. Kapasitas Standar Harian Cutting</h2>
                        </header>

                        <form id="kapasitas-standar-form" method="POST" action="{{ route('kapasitas.update-standar') }}" class="flex flex-col gap-4">
                            @csrf
                            <label class="flex flex-col gap-1.5">
                                <span class="text-xs font-semibold text-[#181C20]">Jumlah Operator Cutting Aktif</span>
                                <input type="number" name="jumlah_operator_cutting" value="{{ old('jumlah_operator_cutting', $setting->jumlah_operator_cutting ?? 2) }}" min="1" required class="w-full rounded-xl border border-[#CFD6E0] bg-[#F1F4FA] px-3.5 py-2.5 font-mono text-sm tabular-nums text-[#181C20] focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                            </label>

                            <label class="flex flex-col gap-1.5">
                                <span class="text-xs font-semibold text-[#181C20]">Jam Kerja Standar per Orang / Hari</span>
                                <input type="number" step="0.5" name="jam_kerja_per_hari" value="{{ old('jam_kerja_per_hari', $setting->jam_kerja_per_hari ?? 8) }}" min="1" max="24" required class="w-full rounded-xl border border-[#CFD6E0] bg-[#F1F4FA] px-3.5 py-2.5 font-mono text-sm tabular-nums text-[#181C20] focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                            </label>
                        </form>
                    </div>

                    <footer>
                        <button type="submit" form="kapasitas-standar-form" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#007BB9] px-6 py-2.5 text-sm font-semibold text-white transition hover:brightness-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#181C20] focus-visible:ring-offset-2">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">save</span>
                            Simpan Standar
                        </button>
                    </footer>
                </section>

                <section class="flex h-full flex-col gap-5 rounded-2xl border border-[#CFD6E0]/70 bg-white p-5 shadow-sm sm:p-6">
                    <header class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#FFEFCD] text-[#3D2F00]">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">event_available</span>
                        </span>
                        <div>
                            <h2 class="text-lg font-bold text-[#181C20]">2. Pengecualian Harian</h2>
                            <p class="text-xs text-[#6B747D]">Lembur atau operator izin</p>
                        </div>
                    </header>

                    <form method="POST" action="{{ route('kapasitas.store-penyesuaian') }}" class="flex flex-col gap-4">
                        @csrf
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <label class="flex flex-col gap-1.5">
                                <span class="text-xs font-semibold text-[#181C20]">Tanggal</span>
                                <input type="date" name="tanggal" value="{{ old('tanggal') }}" required class="w-full rounded-xl border border-[#CFD6E0] bg-[#F1F4FA] px-3.5 py-2.5 text-sm text-[#181C20] focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                            </label>
                            <label class="flex flex-col gap-1.5">
                                <span class="text-xs font-semibold text-[#181C20]">Total Jam Kerja Tim Hari Itu</span>
                                <input type="number" step="0.5" name="kapasitas_jam_khusus" value="{{ old('kapasitas_jam_khusus') }}" placeholder="Misal: 8 atau 24" min="0" max="48" required class="w-full rounded-xl border border-[#CFD6E0] bg-[#F1F4FA] px-3.5 py-2.5 text-sm tabular-nums text-[#181C20] placeholder:text-[#6B747D]/70 focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                            </label>
                        </div>
                        <label class="flex flex-col gap-1.5">
                            <span class="text-xs font-semibold text-[#181C20]">Alasan Penyesuaian</span>
                            <input type="text" name="keterangan" value="{{ old('keterangan') }}" placeholder="Misal: 1 operator sakit / Lembur 4 jam" required class="w-full rounded-xl border border-[#CFD6E0] bg-[#F1F4FA] px-3.5 py-2.5 text-sm text-[#181C20] placeholder:text-[#6B747D]/70 focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                        </label>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 self-start rounded-full bg-[#F5C400] px-6 py-2.5 text-sm font-semibold text-[#181C20] transition hover:brightness-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#181C20] focus-visible:ring-offset-2">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">save</span>
                            Simpan Penyesuaian Tanggal
                        </button>
                    </form>

                    <div class="flex max-h-52 flex-col gap-2 overflow-y-auto border-t border-[#CFD6E0]/60 pt-4">
                        <h3 class="text-xs font-semibold text-[#6B747D]">Jadwal Penyesuaian Tersimpan</h3>
                        @forelse($penyesuaian as $item)
                            <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-[#F1F4FA] px-3 py-2.5 text-xs">
                                <span>
                                    <strong class="text-[#181C20]">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</strong>
                                    <span class="text-[#6B747D]"> — {{ $item->keterangan }}</span>
                                </span>
                                <strong class="rounded-full bg-[#E7F2FF] px-2.5 py-1 text-[#003351]">{{ $item->kapasitas_jam_khusus }} jam</strong>
                            </div>
                        @empty
                            <p class="rounded-xl bg-[#F1F4FA] px-3 py-4 text-center text-xs text-[#6B747D]">Belum ada penyesuaian kapasitas.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <section class="flex flex-col gap-5 rounded-2xl border border-[#CFD6E0]/70 bg-white p-5 shadow-sm sm:p-6">
                <header class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#FFECF0] text-[#640037]">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">tune</span>
                    </span>
                    <div>
                        <h2 class="text-lg font-bold text-[#181C20]">3. Standar Waktu Kompleksitas Pola</h2>
                        <p class="text-xs text-[#6B747D]">Atur estimasi waktu potong per pcs berdasarkan kompleksitas pola.</p>
                    </div>
                </header>

                <form method="POST" action="{{ route('kapasitas.store-kompleksitas') }}" class="grid grid-cols-1 items-center gap-3 rounded-xl border border-[#CFD6E0]/60 bg-[#F1F4FA] p-4 md:grid-cols-12">
                    @csrf
                    <input type="text" name="nama_level" value="{{ old('nama_level') }}" placeholder="Nama Level (Misal: Level 4 - Jas)" aria-label="Nama Level" required class="rounded-xl border border-[#CFD6E0] bg-white px-3.5 py-2.5 text-sm text-[#181C20] placeholder:text-[#6B747D]/70 focus:border-[#007BB9] focus:outline-none focus:ring-1 focus:ring-[#007BB9] md:col-span-4">
                    <input type="number" name="estimasi_menit_per_pcs" value="{{ old('estimasi_menit_per_pcs') }}" placeholder="Menit per Pcs" aria-label="Menit per Pcs" min="1" required class="rounded-xl border border-[#CFD6E0] bg-white px-3.5 py-2.5 text-sm tabular-nums text-[#181C20] placeholder:text-[#6B747D]/70 focus:border-[#007BB9] focus:outline-none focus:ring-1 focus:ring-[#007BB9] md:col-span-2">
                    <input type="text" name="deskripsi" value="{{ old('deskripsi') }}" placeholder="Deskripsi kriteria pola" aria-label="Deskripsi kriteria pola" class="rounded-xl border border-[#CFD6E0] bg-white px-3.5 py-2.5 text-sm text-[#181C20] placeholder:text-[#6B747D]/70 focus:border-[#007BB9] focus:outline-none focus:ring-1 focus:ring-[#007BB9] md:col-span-4">
                    <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-full bg-[#181C20] px-4 py-2.5 text-xs font-semibold text-white transition hover:opacity-90 md:col-span-2">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
                        Tambah Level
                    </button>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] border-collapse text-left">
                        <thead>
                            <tr class="bg-[#EBEEF4] text-xs text-[#6B747D]">
                                <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">Level</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Estimasi (Menit/Pcs)</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Deskripsi</th>
                                <th scope="col" class="rounded-r-lg px-4 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#CFD6E0]/60">
                            @forelse($kompleksitas as $level)
                                <tr class="transition hover:bg-[#F1F4FA]">
                                    <td class="px-4 py-3.5">
                                        <input form="update-kompleksitas-{{ $level->id }}" type="text" name="nama_level" value="{{ $level->nama_level }}" required aria-label="Nama {{ $level->nama_level }}" class="w-full rounded-lg border border-[#CFD6E0] bg-[#F1F4FA] px-3 py-2 text-sm font-semibold text-[#181C20] focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <label class="inline-flex items-center gap-2">
                                            <input form="update-kompleksitas-{{ $level->id }}" type="number" name="estimasi_menit_per_pcs" value="{{ $level->estimasi_menit_per_pcs }}" required min="1" aria-label="Estimasi menit {{ $level->nama_level }}" class="w-24 rounded-lg border border-[#CFD6E0] bg-[#F1F4FA] px-2.5 py-2 text-center font-mono text-sm tabular-nums text-[#181C20] focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                                            <span class="text-xs text-[#6B747D]">mnt</span>
                                        </label>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <input form="update-kompleksitas-{{ $level->id }}" type="text" name="deskripsi" value="{{ $level->deskripsi }}" aria-label="Deskripsi {{ $level->nama_level }}" class="w-full rounded-lg border border-[#CFD6E0] bg-[#F1F4FA] px-3 py-2 text-sm text-[#181C20] focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                                    </td>
                                    <td class="px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <form id="update-kompleksitas-{{ $level->id }}" method="POST" action="{{ route('kapasitas.update-kompleksitas', $level) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-full bg-[#007BB9] px-4 py-1.5 text-xs font-semibold text-white transition hover:brightness-95">Simpan</button>
                                            </form>
                                            <form method="POST" action="{{ route('kapasitas.destroy-kompleksitas', $level) }}" onsubmit="return confirm('Yakin ingin menghapus level kompleksitas ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-full bg-[#FFDAD6] px-4 py-1.5 text-xs font-semibold text-[#93000A] transition hover:brightness-95">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-sm text-[#6B747D]">Belum ada standar kompleksitas pola.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</x-app-layout>
