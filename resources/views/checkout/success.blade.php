<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran Berhasil - Ans Wedding</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body-md text-body-md antialiased min-h-screen relative flex items-center justify-center p-4">

    <!-- Background Blurred Image -->
    <div class="fixed inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Wedding Background" class="w-full h-full object-cover">
        <!-- Overlay to ensure card pops out and the image is softened -->
        <div class="absolute inset-0 bg-surface-white/70 backdrop-blur-md"></div>
    </div>

    <!-- Main Success Card -->
    <main class="relative z-10 w-full max-w-2xl bg-surface-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.12)] p-8 md:p-16 flex flex-col items-center text-center">
        
        <!-- Icon -->
        <div class="w-16 h-16 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center mb-8">
            <span class="material-symbols-outlined text-[28px]">favorite</span>
        </div>

        <!-- Title -->
        <h1 class="font-display-lg text-display-lg text-primary text-4xl md:text-5xl leading-tight mb-8">Hari Bahagiamu Resmi Terjadwal!</h1>
        
        <!-- Divider -->
        <div class="w-16 h-px bg-border-subtle mb-8"></div>

        <!-- Order Details -->
        <div class="mb-4">
            <h2 class="font-headline-lg text-headline-lg text-on-surface mb-2">Aulia & Rizky</h2>
            <p class="font-body-md text-body-md text-on-surface flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[18px]">calendar_today</span> 20 Desember 2026
            </p>
        </div>

        <!-- Order ID Badge -->
        <div class="bg-surface-variant/50 text-on-surface-variant font-label-sm text-label-sm px-4 py-2 rounded-full flex items-center justify-center gap-2 mb-8 uppercase tracking-wider">
            <span class="material-symbols-outlined text-[16px]">receipt_long</span> ID PESANAN: #AW-20261220-AR
        </div>

        <!-- Thank you text -->
        <p class="font-body-md text-body-md text-on-surface-variant w-full max-w-lg mx-auto mb-12 leading-relaxed text-center">
            Terima kasih telah mempercayakan momen tak terlupakan Anda bersama Ans Wedding. Silakan kunjungi dashboard untuk mengelola detail acara, berkolaborasi dengan vendor, dan memulai perjalanan perencanaan Anda.
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
            <a href="{{ url('/dashboard') }}" class="bg-primary text-on-primary font-label-md text-label-md px-8 py-4 rounded-lg hover:bg-primary-container transition-colors w-full sm:w-auto text-center shadow-sm">
                Buka Dashboard Perencanaan
            </a>
            <a href="{{ url('/') }}" class="bg-surface-white border border-outline-variant text-on-surface font-label-md text-label-md px-8 py-4 rounded-lg hover:border-primary hover:text-primary transition-colors w-full sm:w-auto text-center">
                Kembali ke Beranda
            </a>
        </div>

    </main>

</body>
</html>
