<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran - Ans Wedding</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body-md text-body-md antialiased min-h-screen bg-surface-variant/30 flex flex-col">

    <!-- Custom Header (Secure Checkout) -->
    <header class="bg-surface-white border-b border-border-subtle sticky top-0 z-50">
        <div class="flex justify-between items-center w-full px-4 md:px-gutter max-w-container-max mx-auto h-20">
            <a href="{{ url('/') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors flex items-center gap-1 w-32">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span> Kembali
            </a>
            
            <div class="font-headline-lg text-headline-lg text-primary text-center flex-1">Ans Wedding</div>
            
            <div class="flex items-center gap-2 text-on-surface-variant justify-end w-32">
                <span class="material-symbols-outlined text-[20px] text-secondary">lock</span>
                <span class="font-label-sm text-label-sm hidden md:inline-block">Secure Checkout</span>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="grow py-8 md:py-12">
        <div class="max-w-container-max mx-auto px-4 md:px-gutter">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                
                <!-- Left Column (Payment Methods) -->
                <div class="lg:col-span-7 xl:col-span-8 flex flex-col">
                    
                    <div class="mb-8">
                        <h1 class="font-display-lg text-display-lg text-on-surface mb-2 text-4xl md:text-5xl">Pembayaran</h1>
                        <p class="font-body-lg text-body-lg text-on-surface-variant">Selesaikan pembayaran untuk mengamankan tanggal pernikahan Anda.</p>
                    </div>

                    <h2 class="font-headline-lg text-headline-lg text-on-surface mb-6">Pilih Metode Pembayaran</h2>

                    <!-- Payment Options -->
                    <div class="flex flex-col gap-4 mb-8">
                        
                        <!-- Option 1: Virtual Account (Active) -->
                        <label class="relative bg-surface-white border-2 border-primary rounded-xl p-4 md:p-6 flex items-center gap-4 cursor-pointer hover:bg-surface-variant/20 transition-colors">
                            <input type="radio" name="payment_method" value="va" class="w-5 h-5 text-primary focus:ring-primary border-outline-variant" checked>
                            <div class="flex-1">
                                <h3 class="font-label-md text-label-md text-on-surface mb-1">Virtual Account (BCA, Mandiri, BNI)</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Verifikasi otomatis, instan.</p>
                            </div>
                            <span class="material-symbols-outlined text-[28px] text-on-surface-variant">account_balance</span>
                        </label>

                        <!-- Option 2: Transfer Bank Manual -->
                        <label class="relative bg-surface-white border border-border-subtle rounded-xl p-4 md:p-6 flex items-center gap-4 cursor-pointer hover:border-primary/50 transition-colors">
                            <input type="radio" name="payment_method" value="manual" class="w-5 h-5 text-primary focus:ring-primary border-outline-variant">
                            <div class="flex-1">
                                <h3 class="font-label-md text-label-md text-on-surface mb-1">Transfer Bank Manual</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Perlu unggah bukti transfer manual.</p>
                            </div>
                            <span class="material-symbols-outlined text-[28px] text-on-surface-variant">sync_alt</span>
                        </label>

                        <!-- Option 3: QRIS -->
                        <label class="relative bg-surface-white border border-border-subtle rounded-xl p-4 md:p-6 flex items-center gap-4 cursor-pointer hover:border-primary/50 transition-colors">
                            <input type="radio" name="payment_method" value="qris" class="w-5 h-5 text-primary focus:ring-primary border-outline-variant">
                            <div class="flex-1">
                                <h3 class="font-label-md text-label-md text-on-surface mb-1">QRIS</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Scan dengan aplikasi e-wallet atau m-banking.</p>
                            </div>
                            <span class="material-symbols-outlined text-[28px] text-on-surface-variant">qr_code_scanner</span>
                        </label>

                        <!-- Option 4: E-Wallet -->
                        <label class="relative bg-surface-white border border-border-subtle rounded-xl p-4 md:p-6 flex items-center gap-4 cursor-pointer hover:border-primary/50 transition-colors">
                            <input type="radio" name="payment_method" value="ewallet" class="w-5 h-5 text-primary focus:ring-primary border-outline-variant">
                            <div class="flex-1">
                                <h3 class="font-label-md text-label-md text-on-surface mb-1">E-Wallet (OVO, GoPay, Dana)</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Bayar langsung dari aplikasi smartphone.</p>
                            </div>
                            <span class="material-symbols-outlined text-[28px] text-on-surface-variant">account_balance_wallet</span>
                        </label>

                    </div>

                    <!-- Info Box -->
                    <div class="bg-primary/5 border border-primary/20 rounded-xl p-6 flex items-start gap-4 mb-8">
                        <span class="material-symbols-outlined text-primary mt-0.5">info</span>
                        <div class="font-body-sm text-body-sm text-on-surface-variant">
                            <p class="mb-2">Anda akan dialihkan ke halaman mitra pembayaran kami yang aman (Payment Gateway) untuk menyelesaikan transaksi ini.</p>
                            <p>Batas waktu pembayaran adalah 24 jam setelah pesanan dibuat. Jika melewati batas waktu, pesanan akan otomatis dibatalkan.</p>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <a href="{{ url('/checkout/success') }}" class="w-full bg-primary text-on-primary py-4 rounded-lg font-label-lg text-label-lg hover:bg-primary-container transition-colors flex items-center justify-center gap-2 mb-8 shadow-sm">
                        Selesaikan Pembayaran <span class="material-symbols-outlined">arrow_forward</span>
                    </a>

                    <!-- Trust Badges -->
                    <div class="flex flex-wrap items-center justify-center gap-6 font-label-sm text-label-sm text-on-surface-variant pb-8 md:pb-0">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">verified_user</span> Pembayaran Aman & Terenkripsi
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-secondary icon-fill">verified</span> Verified Vendor Partner
                        </div>
                    </div>

                </div>

                <!-- Right Column (Order Summary) -->
                <div class="lg:col-span-5 xl:col-span-4">
                    <div class="bg-surface-white border border-border-subtle rounded-2xl p-6 lg:p-8 sticky top-28 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                        
                        <h2 class="font-headline-lg text-headline-lg text-on-surface border-b border-border-subtle pb-4 mb-6">Ringkasan Pesanan</h2>
                        
                        <!-- Product Details -->
                        <div class="flex gap-4 border-b border-border-subtle pb-6 mb-6">
                            <div class="w-20 h-20 rounded-xl overflow-hidden shrink-0">
                                <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Elegant Garden Wedding" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <span class="inline-block bg-secondary-fixed/30 text-on-secondary-fixed-variant text-[10px] font-bold px-2 py-0.5 rounded mb-1">Paket Premium</span>
                                <h3 class="font-label-md text-label-md text-on-surface mb-1">Elegant Garden Wedding</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">storefront</span> The Royal Blooms
                                </p>
                            </div>
                        </div>

                        <!-- Price Breakdown -->
                        <div class="space-y-4 font-body-md text-body-md text-on-surface-variant mb-6 pb-6 border-b border-border-subtle">
                            <div class="flex justify-between items-center">
                                <span>Harga Paket Dasar</span>
                                <span>Rp 150.000.000</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span>Biaya Layanan & Pajak (11%)</span>
                                <span>Rp 16.500.000</span>
                            </div>
                        </div>

                        <!-- Total -->
                        <div class="flex justify-between items-end mb-6">
                            <div>
                                <h3 class="font-label-md text-label-md text-on-surface">Total Estimasi</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Termasuk pajak & layanan</p>
                            </div>
                            <div class="font-headline-lg text-headline-lg text-primary text-2xl">
                                Rp 166.500.000
                            </div>
                        </div>

                        <!-- DP Box -->
                        <div class="bg-primary/10 rounded-xl p-4 flex justify-between items-center">
                            <div>
                                <h4 class="font-label-md text-label-md text-on-surface">DP yang harus dibayar</h4>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">30% dari Total Estimasi</p>
                            </div>
                            <div class="font-headline-md text-headline-md text-primary text-xl">
                                Rp 49.950.000
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </main>

</body>
</html>
