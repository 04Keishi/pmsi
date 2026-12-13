<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArgaKreasi PPC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&family=Instrument+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
        .material-symbols-outlined {
            display: inline-block; line-height: 1; direction: ltr; font-family: 'Material Symbols Outlined';
            -webkit-font-feature-settings: 'liga'; -webkit-font-smoothing: antialiased;
        }
        .cmyk-glow {
            background-image: radial-gradient(circle at 8% 5%, rgba(0,123,185,.14) 0%, rgba(214,0,123,.05) 22%, rgba(245,247,250,0) 42%);
        }
    </style>
</head>
<body class="min-h-screen bg-[#F5F7FA] text-[#181C20] antialiased">
    <div class="cmyk-glow min-h-screen">
        <header class="mx-auto grid w-full grid-cols-[1fr_auto] items-center gap-x-4 gap-y-3 px-5 py-4 sm:px-7 xl:grid-cols-[auto_1fr_auto]">
            <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3 xl:col-start-1 xl:row-start-1">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#CFD6E0]/80 bg-white p-1 shadow-sm">
                    <img src="{{ asset('images/arga-kreasi-widyatama.webp') }}" alt="Logo Arga Kreasi Widyatama" class="h-full w-full object-contain">
                </div>
                <span class="font-['Alatsi'] text-lg">ArgaKreasi PPC</span>
            </a>

            <nav aria-label="Navigasi Utama" class="col-span-2 flex min-w-0 items-center gap-1 overflow-x-auto rounded-full bg-[#EBEEF4] p-1 xl:col-span-1 xl:col-start-2 xl:row-start-1 xl:justify-self-center">
                <a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif class="shrink-0 whitespace-nowrap rounded-full px-3 py-2 text-xs font-semibold {{ request()->routeIs('dashboard') ? 'bg-white text-[#181C20] shadow-sm' : 'text-[#6B747D] hover:text-[#181C20]' }}">Dashboard</a>
                <a href="{{ route('pesanan.create') }}" @if(request()->routeIs('pesanan.create')) aria-current="page" @endif class="shrink-0 whitespace-nowrap rounded-full px-3 py-2 text-xs font-semibold {{ request()->routeIs('pesanan.create') ? 'bg-white text-[#181C20] shadow-sm' : 'text-[#6B747D] hover:text-[#181C20]' }}">Input Order</a>
                <a href="{{ route('cutting.queue') }}" @if(request()->routeIs('cutting.*')) aria-current="page" @endif class="shrink-0 whitespace-nowrap rounded-full px-3 py-2 text-xs font-semibold {{ request()->routeIs('cutting.*') ? 'bg-white text-[#181C20] shadow-sm' : 'text-[#6B747D] hover:text-[#181C20]' }}">Antrean Produksi</a>
                <a href="{{ route('wip.scan') }}" @if(request()->routeIs('wip.*')) aria-current="page" @endif class="shrink-0 whitespace-nowrap rounded-full px-3 py-2 text-xs font-semibold {{ request()->routeIs('wip.*') ? 'bg-white text-[#181C20] shadow-sm' : 'text-[#6B747D] hover:text-[#181C20]' }}">Scan QR / WIP</a>
                @if(auth()->user()->role === 'manajer')
                    <a href="{{ route('kapasitas.index') }}" @if(request()->routeIs('kapasitas.*')) aria-current="page" @endif class="shrink-0 whitespace-nowrap rounded-full px-3 py-2 text-xs font-semibold {{ request()->routeIs('kapasitas.*') ? 'bg-white text-[#181C20] shadow-sm' : 'text-[#6B747D] hover:text-[#181C20]' }}">Atur Jam Cutting</a>
                @endif
            </nav>

            <div class="col-start-2 row-start-1 flex items-center gap-2 xl:col-start-3">
                <span class="hidden rounded-full bg-[#E7F2FF] px-3 py-1.5 text-[11px] font-bold uppercase text-[#003351] sm:inline">ROLE: {{ auth()->user()->role }}</span>
                <div class="hidden items-center gap-2 rounded-full border border-[#CFD6E0]/70 bg-white py-1 pl-1.5 pr-3 sm:flex">
                    @php
                        $initials = collect(explode(' ', auth()->user()->name))->filter()->take(2)->map(fn($name) => strtoupper(substr($name, 0, 1)))->join('');
                    @endphp
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#181C20] text-[11px] font-bold text-[#F5C400]">{{ $initials }}</span>
                    <span class="text-xs font-medium">{{ auth()->user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full bg-[#FFDAD6] px-3.5 py-2 text-xs font-semibold text-[#93000A] transition hover:brightness-95">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">logout</span>
                        <span class="hidden sm:inline">Logout</span>
                    </button>
                </form>
            </div>
        </header>

        <div class="pb-10">
            {{ $slot }}
        </div>
    </div>
</body>
</html>