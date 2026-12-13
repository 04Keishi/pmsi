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
                <a href="{{ route('wip.scan') }}" aria-label="Scan QR / WIP" aria-current="page" class="flex h-10 w-10 items-center justify-center rounded-full bg-[#007BB9] text-white shadow-sm">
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

            <header class="flex flex-col gap-1">
                <h1 class="font-['Alatsi'] text-2xl leading-8 text-[#181C20] sm:text-[32px] sm:leading-10">
                    Scan QR SPK &amp; Update Perpindahan Divisi
                </h1>
                <p class="text-sm text-[#6B747D]">
                    Pindai QR pada lembar SPK atau masukkan kode secara manual untuk memperbarui posisi stasiun WIP.
                </p>
            </header>

            <div class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-2">
                <section class="flex h-full flex-col justify-between gap-5 rounded-2xl border border-[#CFD6E0]/70 bg-white p-5 shadow-sm sm:p-6">
                    <header class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold text-[#181C20]">1. Arahkan Kamera ke QR Lembar SPK</h2>
                            <p class="mt-1 text-xs text-[#6B747D]">Pastikan kode QR terlihat jelas di dalam bingkai.</p>
                        </div>
                        <span class="material-symbols-outlined text-xl text-[#6B747D]" aria-hidden="true">info</span>
                    </header>

                    <div class="flex min-h-[260px] flex-col items-center justify-center gap-4 rounded-xl border-2 border-dashed border-[#CFD6E0] bg-[#F1F4FA] p-4 text-center">
                        <div id="scanner-placeholder" class="flex flex-col items-center gap-3">
                            <span class="flex h-14 w-14 items-center justify-center rounded-full bg-[#E7F2FF] text-[#003351]">
                                <span class="material-symbols-outlined text-[28px]" aria-hidden="true">qr_code_scanner</span>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-[#181C20]">Siapkan kamera untuk memindai</p>
                                <p class="mt-1 text-xs text-[#6B747D]">Izinkan akses kamera pada browser saat diminta.</p>
                            </div>
                        </div>
                        <div id="reader" class="w-full overflow-hidden rounded-lg"></div>
                    </div>

                    <div id="lookup-feedback" class="hidden rounded-xl border px-4 py-3 text-sm" role="status"></div>

                    <div class="flex flex-col gap-2 border-t border-[#CFD6E0]/60 pt-4">
                        <label for="input-kode-spk" class="text-xs font-semibold text-[#181C20]">Atau ketik manual kode SPK</label>
                        <div class="flex items-center gap-2">
                            <input type="text" id="input-kode-spk" placeholder="CONTOH: SPK-202611-001" autocomplete="off" class="min-w-0 flex-1 rounded-full border border-[#CFD6E0] bg-[#F1F4FA] px-4 py-2.5 font-mono text-sm text-[#181C20] placeholder:text-[#6B747D]/70 focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                            <button id="lookup-button" type="button" class="inline-flex items-center justify-center gap-1.5 rounded-full bg-[#181C20] px-5 py-2.5 text-xs font-semibold text-white transition hover:opacity-90">
                                <span class="material-symbols-outlined text-base" aria-hidden="true">search</span>
                                Cari
                            </button>
                        </div>
                    </div>
                </section>

                <section class="flex h-full flex-col gap-5 rounded-2xl border border-[#CFD6E0]/70 bg-white p-5 shadow-sm sm:p-6">
                    <header>
                        <h2 class="text-lg font-bold text-[#181C20]">2. Konfirmasi Stasiun Tujuan</h2>
                        <p class="mt-1 text-xs text-[#6B747D]">Catat perpindahan stasiun kerja dan jumlah hasil QC.</p>
                    </header>

                    <div id="info-spk" class="hidden rounded-xl border border-[#007BB9]/20 bg-[#E7F2FF] p-4 text-sm text-[#003351]" aria-live="polite"></div>

                    <form id="wip-update-form" method="POST" action="{{ route('wip.update') }}" class="flex flex-1 flex-col gap-4">
                        @csrf
                        <input type="hidden" id="form_kode_spk" name="kode_spk" required>

                        <label class="flex flex-col gap-1.5">
                            <span class="text-xs font-semibold text-[#181C20]">Pindahkan ke Stasiun / Proses</span>
                            <select id="stasiun_tujuan" name="stasiun_tujuan" required class="w-full rounded-xl border border-[#CFD6E0] bg-[#F1F4FA] px-3.5 py-2.5 text-sm text-[#181C20] focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                                <option value="cutting">Sedang Proses Cutting</option>
                                <option value="vendor_bordir">Kirim ke Vendor Bordir (Eksternal)</option>
                                <option value="sewing">Masuk Sewing (Jahit)</option>
                                <option value="qc">Masuk Quality Control (QC)</option>
                                <option value="finishing_packing">Finishing &amp; Packing</option>
                                <option value="selesai">Selesai &amp; Siap Kirim Klien</option>
                            </select>
                        </label>

                        <div id="field-vendor" class="hidden flex-col gap-3 rounded-xl border border-[#D6007B]/20 bg-[#FFECF0] p-4">
                            <label class="flex flex-col gap-1.5">
                                <span class="text-xs font-semibold text-[#640037]">Nama Vendor Bordir</span>
                                <input type="text" name="nama_vendor" placeholder="Misal: Bordir Jaya Abadi" class="w-full rounded-xl border border-[#CFD6E0] bg-white px-3.5 py-2.5 text-sm text-[#181C20] placeholder:text-[#6B747D]/70 focus:border-[#D6007B] focus:outline-none focus:ring-1 focus:ring-[#D6007B]">
                            </label>
                            <label class="flex flex-col gap-1.5">
                                <span class="text-xs font-semibold text-[#640037]">Tanggal Estimasi Kembali</span>
                                <input type="date" name="tanggal_estimasi_kembali" class="w-full rounded-xl border border-[#CFD6E0] bg-white px-3.5 py-2.5 text-sm text-[#181C20] focus:border-[#D6007B] focus:outline-none focus:ring-1 focus:ring-[#D6007B]">
                            </label>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <label class="flex flex-col gap-1.5">
                                <span class="text-xs font-semibold text-[#181C20]">Jumlah Pcs Diproses</span>
                                <input type="number" id="jumlah_pcs_diproses" name="jumlah_pcs_diproses" required min="1" class="w-full rounded-xl border border-[#CFD6E0] bg-[#F1F4FA] px-3.5 py-2.5 font-mono text-sm tabular-nums text-[#181C20] focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                            </label>
                            <label class="flex flex-col gap-1.5">
                                <span class="text-xs font-semibold text-[#181C20]">Jumlah Reject (Saat QC)</span>
                                <input type="number" name="jumlah_pcs_reject" value="0" min="0" class="w-full rounded-xl border border-[#CFD6E0] bg-[#F1F4FA] px-3.5 py-2.5 font-mono text-sm tabular-nums text-[#181C20] focus:border-[#007BB9] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#007BB9]">
                            </label>
                        </div>

                        <footer class="mt-auto pt-2">
                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#007BB9] px-5 py-3 text-sm font-semibold text-white transition hover:brightness-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#181C20] focus-visible:ring-offset-2 active:scale-[0.99]">
                                <span class="material-symbols-outlined text-lg" aria-hidden="true">task_alt</span>
                                Simpan Update Status
                            </button>
                        </footer>
                    </form>
                </section>
            </div>
        </main>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
    <script>
        let currentSpkData = null;

        const scannerPlaceholder = document.getElementById('scanner-placeholder');
        const feedbackBox = document.getElementById('lookup-feedback');
        const infoBox = document.getElementById('info-spk');
        const kodeSpkInput = document.getElementById('input-kode-spk');
        const kodeSpkFormInput = document.getElementById('form_kode_spk');
        const stationSelect = document.getElementById('stasiun_tujuan');
        const vendorFields = document.getElementById('field-vendor');

        function tampilkanFeedback(message, isError = false) {
            feedbackBox.textContent = message;
            feedbackBox.classList.remove('hidden', 'border-red-200', 'bg-red-50', 'text-red-800', 'border-green-200', 'bg-green-50', 'text-green-800');
            feedbackBox.classList.add(
                ...(isError
                    ? ['border-red-200', 'bg-red-50', 'text-red-800']
                    : ['border-green-200', 'bg-green-50', 'text-green-800'])
            );
        }

        function sesuaikanJumlahInput() {
            if (!currentSpkData) {
                return;
            }

            const tujuan = stationSelect.value;
            const vendorDipilih = tujuan === 'vendor_bordir';
            vendorFields.classList.toggle('hidden', !vendorDipilih);
            vendorFields.classList.toggle('flex', vendorDipilih);
            vendorFields.querySelector('[name="nama_vendor"]').required = vendorDipilih;
            vendorFields.querySelector('[name="tanggal_estimasi_kembali"]').required = vendorDipilih;

            document.getElementById('jumlah_pcs_diproses').value = currentSpkData.total_reject > 0
                ? currentSpkData.total_reject
                : currentSpkData.pcs_lolos;
        }

        function tampilkanInfoSpk(data) {
            infoBox.replaceChildren();
            infoBox.classList.remove('hidden');

            const header = document.createElement('p');
            header.className = 'font-semibold';
            header.textContent = `${data.pesanan.kode_spk} — ${data.pesanan.nama_pelanggan}`;

            const model = document.createElement('p');
            model.className = 'mt-1 text-xs';
            model.textContent = `Model: ${data.pesanan.model_pakaian} (Order: ${data.pesanan.jumlah_pcs} pcs)`;

            const status = document.createElement('p');
            status.className = 'mt-1 text-xs';
            status.textContent = `Status Saat Ini: ${data.pesanan.status_produksi.replaceAll('_', ' ')}`;

            infoBox.append(header, model, status);

            if (data.total_reject > 0) {
                const reject = document.createElement('p');
                reject.className = 'mt-2 text-xs font-bold text-[#93000A]';
                reject.textContent = `Catatan QC: ${data.pcs_lolos} pcs Lolos | ${data.total_reject} pcs Reject/Rework`;
                infoBox.append(reject);
            }
        }

        async function cariDataSpk(kode) {
            const kodeBersih = kode.trim();
            if (!kodeBersih) {
                tampilkanFeedback('Masukkan kode SPK terlebih dahulu.', true);
                kodeSpkInput.focus();
                return;
            }

            const lookupButton = document.getElementById('lookup-button');
            lookupButton.disabled = true;

            try {
                const response = await fetch(`/scan-wip/cari/${encodeURIComponent(kodeBersih)}`);
                const data = await response.json();

                if (!response.ok || !data.found) {
                    currentSpkData = null;
                    kodeSpkFormInput.value = '';
                    infoBox.classList.add('hidden');
                    tampilkanFeedback(data.message || 'Kode SPK tidak ditemukan.', true);
                    return;
                }

                currentSpkData = data;
                kodeSpkFormInput.value = data.pesanan.kode_spk;
                kodeSpkInput.value = data.pesanan.kode_spk;
                tampilkanInfoSpk(data);
                feedbackBox.classList.add('hidden');
                sesuaikanJumlahInput();
            } catch (error) {
                tampilkanFeedback('Pencarian SPK gagal. Periksa koneksi lalu coba lagi.', true);
                console.error('Gagal mencari kode SPK:', error);
            } finally {
                lookupButton.disabled = false;
            }
        }

        document.getElementById('lookup-button').addEventListener('click', () => cariDataSpk(kodeSpkInput.value));
        kodeSpkInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                cariDataSpk(kodeSpkInput.value);
            }
        });
        stationSelect.addEventListener('change', sesuaikanJumlahInput);
        document.getElementById('wip-update-form').addEventListener('submit', (event) => {
            if (!kodeSpkFormInput.value) {
                event.preventDefault();
                tampilkanFeedback('Cari atau pindai kode SPK sebelum menyimpan pembaruan.', true);
                kodeSpkInput.focus();
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            if (typeof Html5QrcodeScanner === 'undefined') {
                scannerPlaceholder.querySelector('p').textContent = 'Pemindai QR tidak tersedia';
                scannerPlaceholder.querySelectorAll('p')[1].textContent = 'Gunakan input manual kode SPK di bawah.';
                return;
            }

            const html5QrcodeScanner = new Html5QrcodeScanner('reader', { fps: 10, qrbox: 220 });
            html5QrcodeScanner.render((decodedText) => {
                scannerPlaceholder.classList.add('hidden');
                cariDataSpk(decodedText);
            });
        });
    </script>
</x-app-layout>
