{{-- Tag PWA untuk setiap <head>: manifest, warna tema, ikon iOS --}}
<link rel="manifest" href="{{ url('/manifest.webmanifest') }}">
<meta name="theme-color" content="#470519">
<link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="{{ \App\Models\Setting::value('site_name') }}">
{{-- Kunci zoom agar terasa seperti aplikasi native (Safari iOS mengabaikan user-scalable=no) --}}
<style>html{touch-action:manipulation}</style>
<script>
document.addEventListener('gesturestart', function (e) { e.preventDefault(); }, { passive: false });
document.addEventListener('touchmove', function (e) { if (e.touches.length > 1) e.preventDefault(); }, { passive: false });
</script>
