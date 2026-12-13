<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PT Arga Kreasi Widyatama</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-cyan': '#007BB9',
                        'brand-magenta': '#D6007B',
                        'brand-yellow': '#F5C400',
                        'ink': '#181C20',
                        'canvas': '#F5F7FA',
                        'surface-low': '#F1F4FA',
                        'outline': '#CFD6E0',
                    },
                    fontFamily: {
                        display: ['Alatsi', 'sans-serif'],
                        body: ['Instrument Sans', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&family=Instrument+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
        }
        .cmyk-glow {
            background:
                radial-gradient(circle at 10% 8%, rgba(0, 123, 185, 0.16) 0%, rgba(214, 0, 123, 0.06) 24%, rgba(245, 247, 250, 0) 48%),
                #F5F7FA;
        }
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined';
            font-weight: normal;
            font-style: normal;
            line-height: 1;
            letter-spacing: normal;
            text-transform: none;
            white-space: nowrap;
            word-wrap: normal;
            direction: ltr;
            -webkit-font-feature-settings: 'liga';
            -webkit-font-smoothing: antialiased;
        }
    </style>
</head>
<body class="min-h-screen bg-canvas text-[#181C20] antialiased">
    <div class="cmyk-glow flex min-h-screen items-center justify-center px-5 py-10 sm:px-7">
        <main class="flex w-full max-w-md flex-col gap-5">
            <div class="flex flex-col items-center gap-2">
                <img src="{{ asset('images/arga-kreasi-widyatama.webp') }}" alt="Logo Arga Kreasi Widyatama" class="h-16 w-24 object-contain">
                <span class="font-display text-lg font-semibold">ArgaKreasi PPC</span>
            </div>

            <section class="flex flex-col gap-6 rounded-2xl border border-[#CFD6E0] bg-white p-7 shadow-[0_8px_24px_rgba(24,28,32,0.08)] sm:p-8">
                <header class="flex flex-col items-center gap-2 text-center">
                    <h1 class="text-balance font-display text-2xl leading-8 text-[#181C20]">
                        PT Arga Kreasi Widyatama
                    </h1>
                    <p class="text-pretty text-sm leading-5 text-[#4B5563]">
                        Production Planning &amp; Cutting Control System
                    </p>
                </header>

                @if($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" class="flex flex-col gap-4">
                    @csrf

                    <label class="flex w-full flex-col gap-1.5">
                        <span class="text-xs font-semibold leading-4 text-[#181C20]">Email</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3.5 text-[18px] text-[#6B747D]" aria-hidden="true">mail</span>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                inputmode="email"
                                autocomplete="email"
                                placeholder="manajer@agrakreasi.com"
                                class="w-full rounded-xl border border-outline bg-surface-low py-2.5 pl-10 pr-3.5 text-sm text-[#181C20] placeholder:text-[#6B747D] transition-colors focus:border-brand-cyan focus:bg-white focus:outline-none focus:ring-1 focus:ring-brand-cyan"
                            >
                        </div>
                    </label>

                    <label class="flex w-full flex-col gap-1.5">
                        <span class="text-xs font-semibold leading-4 text-[#181C20]">Password</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3.5 text-[18px] text-[#6B747D]" aria-hidden="true">lock</span>
                            <input
                                id="password-input"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="password"
                                class="w-full rounded-xl border border-outline bg-surface-low py-2.5 pl-10 pr-10 text-sm text-[#181C20] placeholder:text-[#6B747D] transition-colors focus:border-brand-cyan focus:bg-white focus:outline-none focus:ring-1 focus:ring-brand-cyan"
                            >
                            <button
                                id="password-toggle"
                                type="button"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                                class="absolute right-3 flex items-center justify-center text-[#6B747D] transition-colors hover:text-[#181C20]"
                            >
                                <span id="password-toggle-icon" class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                    </label>

                    <button
                        type="submit"
                        class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-full bg-brand-cyan px-5 py-3 text-sm font-semibold text-white transition-all duration-150 hover:brightness-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#181C20] focus-visible:ring-offset-2 active:scale-[0.99]"
                    >
                        <span>Masuk ke Sistem</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </button>
                </form>
            </section>

            <p class="text-center text-xs leading-[18px] text-[#6B747D]">
                Akses internal manajemen produksi &amp; meja cutting
            </p>
        </main>
    </div>

    <script>
        const passwordInput = document.getElementById('password-input');
        const passwordToggle = document.getElementById('password-toggle');
        const passwordToggleIcon = document.getElementById('password-toggle-icon');

        passwordToggle.addEventListener('click', function () {
            const showPassword = passwordInput.type === 'password';
            passwordInput.type = showPassword ? 'text' : 'password';
            passwordToggle.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
            passwordToggle.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
            passwordToggleIcon.textContent = showPassword ? 'visibility_off' : 'visibility';
            passwordInput.focus();
        });
    </script>
</body>
</html>