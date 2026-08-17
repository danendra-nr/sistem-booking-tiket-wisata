<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Booking Tiket Wisata')</title>
    <!-- Vite CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Tambahan Google Font Baloo 2 secara langsung untuk fallback yang optimal -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Baloo 2', 'Instrument Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50/50 text-slate-800 min-h-screen flex flex-col">

    <!-- Header / Navbar (Clean, Dominan Putih) -->
    <header class="bg-white border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 border border-blue-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                    </svg>
                </div>
                <span class="text-2xl font-extrabold tracking-tight text-blue-600">{{ $site_name ?? 'Tiket Wisata' }}</span>
            </a>
            <div class="flex items-center gap-4 text-sm font-semibold">
                <a href="{{ route('home') }}" class="text-slate-600 hover:text-blue-600 transition-colors">Daftar Tiket</a>
                <a href="{{ route('booking.search') }}" class="text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-xl transition-colors shadow-sm">Cari Bukti Booking</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="text-blue-600 bg-blue-50 border border-blue-100 hover:bg-blue-100 px-4 py-2 rounded-xl transition-colors">Panel Admin</a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-rose-600 hover:text-rose-700 transition-colors text-sm font-bold ml-2">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('admin.login') }}" class="text-slate-400 hover:text-slate-600 transition-colors text-xs">Admin Panel</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @if(session('success'))
            <div class="max-w-4xl mx-auto px-4 mt-6">
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-800 p-4 rounded-xl shadow-sm" role="alert">
                    <p class="font-bold">Berhasil</p>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-4xl mx-auto px-4 mt-6">
                <div class="bg-rose-50 border border-rose-100 text-rose-800 p-4 rounded-xl shadow-sm" role="alert">
                    <p class="font-bold">Gagal</p>
                    <p class="text-sm">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer (Clean, Minimalis Dominan Putih) -->
    <footer class="bg-white mt-16 py-12 border-t border-slate-100">
        <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h3 class="text-xl font-extrabold text-blue-600 mb-3">{{ $site_name ?? 'Tiket Wisata' }}</h3>
                <p class="text-slate-500 text-sm leading-relaxed max-w-md">
                    {{ $site_desc ?? 'Sistem booking tiket wisata cepat, mudah, dan aman tanpa harus melakukan registrasi/login terlebih dahulu.' }}
                </p>
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-3">Hubungi Kami</h4>
                <ul class="text-slate-600 text-sm space-y-2">
                    <li class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ $site_address ?? 'Alamat Tempat Wisata' }}</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>{{ $site_phone ?? 'Telepon' }}</span>
                    </li>
                    @if(!empty($site_whatsapp))
                    <li class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.717-1.456L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.97C16.579 2.019 14.1 1.002 11.99 1.002c-5.441 0-9.87 4.372-9.874 9.802-.002 2.009.525 3.966 1.53 5.7l-.95 3.47 3.561-.926zm12.515-7.533c-.329-.164-1.94-.954-2.24-1.063-.3-.11-.52-.164-.737.163-.217.327-.844 1.063-1.036 1.282-.191.217-.383.245-.71.082-.328-.164-1.385-.508-2.637-1.622-.975-.867-1.633-1.939-1.824-2.265-.191-.328-.02-.505.143-.668.147-.146.329-.382.493-.573.164-.191.218-.328.328-.546.11-.218.055-.41-.027-.573-.082-.164-.737-1.774-1.01-2.428-.266-.641-.532-.553-.737-.564-.19-.01-.41-.01-.628-.01-.218 0-.573.082-.873.409-.3.327-1.144 1.117-1.144 2.723 0 1.605 1.171 3.153 1.334 3.372.164.218 2.304 3.499 5.578 4.908.778.335 1.385.535 1.859.686.782.249 1.493.214 2.055.13.627-.094 1.94-.79 2.213-1.517.272-.727.272-1.35.19-1.48-.081-.13-.3-.218-.628-.382z"/>
                        </svg>
                        <a href="https://wa.me/{{ $site_whatsapp }}" target="_blank" class="text-blue-600 hover:underline">WhatsApp Hubungi Kami</a>
                    </li>
                    @endif
                    <li class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>{{ $site_email ?? 'Email' }}</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="max-w-6xl mx-auto px-4 mt-8 pt-8 border-t border-slate-100 text-center text-xs text-slate-400 font-medium">
            &copy; {{ date('Y') }} {{ $site_name ?? 'Tiket Wisata' }}. Hak Cipta Dilindungi.
        </div>
    </footer>

</body>
</html>
