<x-app-layout>
<div class="mx-auto flex w-full gap-6 px-5 pb-12 sm:px-7">
    <aside aria-label="Pintasan Menu" class="sticky top-6 hidden min-h-[540px] w-14 shrink-0 flex-col items-center justify-between self-start rounded-full border border-[#CFD6E0]/70 bg-white py-3 shadow-sm lg:flex">
        <div class="flex flex-col items-center gap-3">
            <a href="{{ route('dashboard') }}" aria-label="Dashboard" class="flex h-10 w-10 items-center justify-center rounded-full text-[#6B747D] transition hover:bg-[#EBEEF4] hover:text-[#181C20]">
                <span class="material-symbols-outlined text-xl" aria-hidden="true">grid_view</span>
            </a>
            <a href="{{ route('pesanan.create') }}" aria-label="Input Order" aria-current="page" class="flex h-10 w-10 items-center justify-center rounded-full bg-[#007BB9] text-white shadow-sm">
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
        <header class="flex flex-col gap-1">
            <h1 class="font-['Alatsi'] text-2xl leading-8 text-[#181C20] sm:text-[32px] sm:leading-10">
                Input Pesanan Baru &amp; Kalkulasi Detail Ukuran
            </h1>
            <p class="text-sm text-[#6B747D]">
                Hitung otomatis estimasi jam cutting berdasarkan kompleksitas pola dan rincian ukuran.
            </p>
        </header>

        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('pesanan.store') }}" class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            @csrf

            <section class="flex flex-col gap-6 rounded-2xl border border-[#CFD6E0]/70 bg-white p-5 shadow-sm sm:p-6 lg:col-span-8">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <label class="flex w-full flex-col gap-1.5">
                        <span class="text-xs font-semibold text-[#181C20]">Nama Pelanggan / Instansi</span>
                        <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required placeholder="Misal: PT Maju Jaya" class="w-full rounded-xl border border-[#CFD6E0] bg-[#F1F4FA] px-3.5 py-2.5 text-sm text-[#181C20] placeholder:text-[#6B747D]/70 focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                    </label>

                    <label class="flex w-full flex-col gap-1.5">
                        <span class="text-xs font-semibold text-[#181C20]">Model Pakaian</span>
                        <input type="text" name="model_pakaian" value="{{ old('model_pakaian') }}" required placeholder="Misal: Kemeja Seragam" class="w-full rounded-xl border border-[#CFD6E0] bg-[#F1F4FA] px-3.5 py-2.5 text-sm text-[#181C20] placeholder:text-[#6B747D]/70 focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                    </label>

                    <label class="flex w-full flex-col gap-1.5">
                        <span class="text-xs font-semibold text-[#181C20]">Jenis &amp; Warna Kain (Batching)</span>
                        <input type="text" name="jenis_kain" value="{{ old('jenis_kain') }}" required placeholder="Misal: American Drill Navy" class="w-full rounded-xl border border-[#CFD6E0] bg-[#F1F4FA] px-3.5 py-2.5 text-sm text-[#181C20] placeholder:text-[#6B747D]/70 focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                    </label>

                    <label class="flex w-full flex-col gap-1.5">
                        <span class="text-xs font-semibold text-[#181C20]">Tingkat Kompleksitas Pola</span>
                        <select id="id_kompleksitas" name="id_kompleksitas" required class="w-full rounded-xl border border-[#CFD6E0] bg-[#F1F4FA] px-3.5 py-2.5 text-sm text-[#181C20] focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                            @foreach($kompleksitas as $k)
                                <option value="{{ $k->id }}" data-menit="{{ $k->estimasi_menit_per_pcs }}" @selected(old('id_kompleksitas', $kompleksitas->first()?->id) == $k->id)>
                                    {{ $k->nama_level }} ({{ $k->estimasi_menit_per_pcs }} mnt/pcs)
                                </option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <section class="flex flex-col gap-4 rounded-xl border border-[#CFD6E0]/60 bg-[#F1F4FA] p-4 sm:p-5">
                    <header class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-sm font-bold text-[#181C20]">Rincian Jumlah per Ukuran (Size Breakdown)</h2>
                        <span class="inline-flex items-center rounded-full bg-[#FFEFCD] px-3 py-1 text-[11px] font-semibold text-[#3D2F00]">Setiap varian ukuran +0.25 jam setup pola</span>
                    </header>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[560px] border-collapse text-left">
                            <thead>
                                <tr class="bg-[#EBEEF4] text-xs text-[#6B747D]">
                                    <th class="rounded-l-lg px-3 py-2.5 font-semibold">Ukuran</th>
                                    <th class="px-3 py-2.5 font-semibold">Faktor Waktu</th>
                                    <th class="px-3 py-2.5 font-semibold">Jumlah (Pcs)</th>
                                    <th class="rounded-r-lg px-3 py-2.5 text-right font-semibold">Estimasi Waktu</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#CFD6E0]/60">
                                @foreach($faktorUkuran as $size => $pengali)
                                    <tr>
                                        <td class="px-3 py-2.5 text-sm font-bold">{{ $size }}</td>
                                        <td class="px-3 py-2.5 text-xs tabular-nums text-[#6B747D]">{{ $pengali }}x standar</td>
                                        <td class="px-3 py-2">
                                            <input type="number" name="qty_ukuran[{{ $size }}]" value="{{ old('qty_ukuran.'.$size, 0) }}" min="0" data-size="{{ $size }}" data-pengali="{{ $pengali }}" aria-label="Jumlah ukuran {{ $size }}" class="input-size w-24 rounded-lg border border-[#CFD6E0] bg-white px-3 py-1.5 text-center font-mono text-sm font-semibold tabular-nums focus:border-[#007BB9] focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                                        </td>
                                        <td class="px-3 py-2.5 text-right font-mono text-sm font-semibold tabular-nums text-[#006193]" id="waktu-{{ $size }}">0.00 jam</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="border-t-2 border-[#CFD6E0]">
                                    <td colspan="2" class="px-3 pt-3 text-sm font-bold">Total Keseluruhan</td>
                                    <td class="px-3 pt-3 text-center text-sm font-bold tabular-nums" id="total-pcs-display">0 Pcs</td>
                                    <td class="px-3 pt-3 text-right font-mono text-sm font-semibold tabular-nums text-[#006193]" id="total-jam-murni-display">0.00 jam</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </section>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <label class="flex w-full flex-col gap-1.5">
                        <span class="text-xs font-semibold text-[#181C20]">Target Deadline Pelanggan</span>
                        <input type="date" id="tanggal_deadline" name="tanggal_deadline" value="{{ old('tanggal_deadline') }}" required class="w-full rounded-xl border border-[#CFD6E0] bg-[#F1F4FA] px-3.5 py-2.5 text-sm text-[#181C20] focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                    </label>

                    <label class="flex w-full flex-col gap-1.5">
                        <span class="text-xs font-semibold text-[#181C20]">Status Kesiapan Kain (Buffer)</span>
                        <select name="status_bahan" required class="w-full rounded-xl border border-[#CFD6E0] bg-[#F1F4FA] px-3.5 py-2.5 text-sm text-[#181C20] focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                            <option value="siap_potong" @selected(old('status_bahan', 'siap_potong') === 'siap_potong')>Siap Potong (Langsung Antrean Cutting)</option>
                            <option value="belum_siap" @selected(old('status_bahan') === 'belum_siap')>Menunggu Bahan (Tahan di Buffer)</option>
                        </select>
                    </label>
                </div>

                <label class="inline-flex cursor-pointer select-none items-center gap-2.5">
                    <input type="checkbox" name="pakai_bordir" value="1" @checked(old('pakai_bordir')) class="rounded border-[#CFD6E0] text-[#007BB9] focus:ring-[#007BB9]">
                    <span class="text-sm text-[#181C20]">Pesanan ini memerlukan proses Vendor Bordir eksternal</span>
                </label>
            </section>

            <aside class="flex flex-col gap-5 rounded-2xl border border-[#CFD6E0]/70 bg-white p-5 shadow-sm sm:p-6 lg:sticky lg:top-6 lg:col-span-4">
                <header>
                    <h2 class="text-lg font-bold text-[#181C20]">Ringkasan Waktu Cutting</h2>
                    <p class="text-xs text-[#6B747D]">Kalkulasi otomatis beban meja cutting</p>
                </header>

                <div class="flex flex-col gap-2 rounded-xl bg-[#EBEEF4] p-4 text-xs">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[#6B747D]">Varian Ukuran Aktif</span>
                        <strong id="varian-aktif-display" class="tabular-nums">0 ukuran</strong>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[#6B747D]">Tambahan Setup Ganti Pola</span>
                        <strong id="setup-pola-display" class="tabular-nums">0.00 jam</strong>
                    </div>
                </div>

                <input type="hidden" id="waktu_setup_pola" name="waktu_setup_pola" value="{{ old('waktu_setup_pola', 0) }}">

                <label class="flex flex-col gap-1.5">
                    <span class="text-xs font-semibold text-[#181C20]">Total Estimasi Jam Cutting</span>
                    <span class="flex items-center gap-3 rounded-xl border border-[#007BB9]/30 bg-[#E7F2FF] px-4 py-3">
                        <input type="number" step="0.01" min="0.1" id="estimasi_jam_cutting" name="estimasi_jam_cutting" value="{{ old('estimasi_jam_cutting') }}" required class="min-w-0 flex-1 border-0 bg-transparent p-0 font-['Alatsi'] text-2xl tabular-nums text-[#003351] focus:outline-none focus:ring-0">
                        <span class="text-xs font-semibold text-[#003351]">Jam</span>
                    </span>
                    <span class="text-xs leading-5 text-[#6B747D]">Termasuk waktu potong tiap ukuran dan setup pola. Nilai dapat disesuaikan manual.</span>
                </label>

                <label class="flex w-full flex-col gap-1.5">
                    <span class="text-xs font-semibold text-[#181C20]">Catatan Khusus Cutting (Opsional)</span>
                    <input type="text" name="catatan_estimasi" value="{{ old('catatan_estimasi') }}" placeholder="Misal: Motif garis harus ketemu" class="w-full rounded-xl border border-[#CFD6E0] bg-[#F1F4FA] px-3.5 py-2.5 text-sm text-[#181C20] placeholder:text-[#6B747D]/70 focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                </label>

                <div id="box-kapasitas" class="hidden rounded-xl p-4 text-sm">
                    <p id="status-judul" class="font-bold"></p>
                    <p id="status-detail" class="mt-1 text-xs"></p>
                </div>

                <div id="box-rush" class="hidden rounded-xl border border-[#BA1A1A]/30 bg-[#FFDAD6] p-3">
                    <label class="inline-flex cursor-pointer items-start gap-2">
                        <input type="checkbox" name="is_rush_order" value="1" @checked(old('is_rush_order')) class="mt-0.5 rounded border-[#BA1A1A]/40 text-[#BA1A1A] focus:ring-[#BA1A1A]">
                        <span class="text-xs font-semibold text-[#93000A]">Ajukan sebagai Rush Order (Butuh persetujuan Manajer)</span>
                    </label>
                </div>

                <footer>
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#007BB9] px-5 py-3 text-sm font-semibold text-white transition hover:brightness-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#181C20] focus-visible:ring-offset-2 active:scale-[0.99]">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
                        <span>Simpan Pesanan &amp; Buat SPK</span>
                    </button>
                </footer>
            </aside>
        </form>
    </main>
</div>

<script>
    const sizeInputs = document.querySelectorAll('.input-size');
    const kompSelect = document.getElementById('id_kompleksitas');
    const jamInput = document.getElementById('estimasi_jam_cutting');
    const setupInput = document.getElementById('waktu_setup_pola');
    const deadlineInput = document.getElementById('tanggal_deadline');

    function hitungSemuaUkuran(updateEstimate = true) {
        const menitDasar = parseFloat(kompSelect.options[kompSelect.selectedIndex]?.dataset.menit) || 0;
        let totalPcs = 0;
        let totalJamPotong = 0;
        let varianAktif = 0;

        sizeInputs.forEach(input => {
            const qty = parseInt(input.value) || 0;
            const size = input.dataset.size;
            const pengali = parseFloat(input.dataset.pengali) || 1;

            const jamSize = (qty * menitDasar * pengali) / 60;
            document.getElementById(`waktu-${size}`).textContent = jamSize.toFixed(2) + ' jam';

            if (qty > 0) {
                varianAktif++;
                totalPcs += qty;
                totalJamPotong += jamSize;
            }
        });

        const waktuSetup = varianAktif > 0 ? (varianAktif * 0.25) : 0;
        const grandTotalJam = (totalJamPotong + waktuSetup).toFixed(2);

        document.getElementById('total-pcs-display').textContent = totalPcs + ' Pcs';
        document.getElementById('total-jam-murni-display').textContent = totalJamPotong.toFixed(2) + ' jam';
        document.getElementById('varian-aktif-display').textContent = varianAktif + ' ukuran';
        document.getElementById('setup-pola-display').textContent = waktuSetup.toFixed(2) + ' jam';

        setupInput.value = waktuSetup.toFixed(2);
        if (updateEstimate) {
            jamInput.value = grandTotalJam;
        }

        cekKapasitasServer();
    }

    async function cekKapasitasServer() {
        const deadline = deadlineInput.value;
        const jam = parseFloat(jamInput.value) || 0;
        if (!deadline || jam <= 0) return;

        const res = await fetch("{{ route('pesanan.cek-kapasitas') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ tanggal_deadline: deadline, estimasi_jam: jam })
        });
        const data = await res.json();

        const box = document.getElementById('box-kapasitas');
        const judul = document.getElementById('status-judul');
        const detail = document.getElementById('status-detail');
        const rushBox = document.getElementById('box-rush');

        box.classList.remove('hidden', 'bg-[#DCFCE7]', 'text-[#14532D]', 'bg-[#FFDAD6]', 'text-[#93000A]');
        if (data.layak) {
            box.classList.add('bg-[#DCFCE7]', 'text-[#14532D]');
            judul.textContent = 'Kapasitas Cutting Tersedia';
            detail.textContent = `Sisa kapasitas s/d deadline: ${data.sisa_kapasitas} jam (Kebutuhan: ${jam} jam).`;
            rushBox.classList.add('hidden');
        } else {
            box.classList.add('bg-[#FFDAD6]', 'text-[#93000A]');
            judul.textContent = 'Peringatan: Kapasitas Penuh!';
            detail.textContent = `Sisa kapasitas hanya ${data.sisa_kapasitas} jam, kurang ${Math.abs(data.selisih)} jam.`;
            rushBox.classList.remove('hidden');
        }
    }

    sizeInputs.forEach(input => input.addEventListener('input', hitungSemuaUkuran));
    kompSelect.addEventListener('change', hitungSemuaUkuran);
    jamInput.addEventListener('input', cekKapasitasServer);
    deadlineInput.addEventListener('change', cekKapasitasServer);
    hitungSemuaUkuran({{ old('estimasi_jam_cutting') !== null ? 'false' : 'true' }});
</script>
</x-app-layout>
