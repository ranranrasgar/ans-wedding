import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

/**
 * Kompres & resize gambar resolusi tinggi di browser sebelum form dikirim,
 * sehingga foto kamera DSLR / HP (5–15 MB) menyusut ke ~150–350 KB dengan ketajaman tetap terjaga (max 1600px).
 */
document.addEventListener('DOMContentLoaded', () => {
    const formatSize = (bytes) => {
        if (bytes < 1024 * 1024) return Math.round(bytes / 1024) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    };

    const setStatusNote = (input, text, isError = false) => {
        let note = input.parentElement?.querySelector('.js-img-opt-note');
        if (!note) {
            note = document.createElement('p');
            note.className = 'js-img-opt-note text-[11px] mt-1';
            input.insertAdjacentElement('afterend', note);
        }
        note.textContent = text;
        note.className = 'js-img-opt-note text-[11px] mt-1 ' + (isError ? 'text-red-600 font-semibold' : 'text-emerald-700');
    };

    const resizeImageFile = (file, maxDim, quality = 0.88) => new Promise((resolve) => {
        if (!file.type.startsWith('image/') || file.type === 'image/svg+xml' || file.type === 'image/gif') {
            return resolve({ file, width: 0, height: 0, optimized: false });
        }

        const readerUrl = URL.createObjectURL(file);
        const img = new Image();
        img.onload = () => {
            URL.revokeObjectURL(readerUrl);
            const origW = img.naturalWidth || img.width;
            const origH = img.naturalHeight || img.height;

            // Tidak perlu resize bila dimensi dan ukuran sudah ringan (< 350 KB)
            if (origW <= maxDim && origH <= maxDim && file.size <= 350 * 1024) {
                return resolve({ file, width: origW, height: origH, optimized: false });
            }

            const scale = Math.min(1, maxDim / Math.max(origW, origH));
            const targetW = Math.max(1, Math.round(origW * scale));
            const targetH = Math.max(1, Math.round(origH * scale));

            const canvas = document.createElement('canvas');
            canvas.width = targetW;
            canvas.height = targetH;
            const ctx = canvas.getContext('2d');
            if (!ctx) {
                return resolve({ file, width: origW, height: origH, optimized: false });
            }

            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';

            const keepPng = file.type === 'image/png';
            if (!keepPng) {
                ctx.fillStyle = '#FFFFFF';
                ctx.fillRect(0, 0, targetW, targetH);
            }
            ctx.drawImage(img, 0, 0, targetW, targetH);

            const outMime = keepPng ? 'image/png' : 'image/jpeg';
            canvas.toBlob((blob) => {
                if (!blob || (blob.size >= file.size && origW <= maxDim && origH <= maxDim)) {
                    return resolve({ file, width: origW, height: origH, optimized: false });
                }

                // Bila PNG tetap > 1.2 MB (mis. foto di-rename .png), konversi ke JPEG q=0.88 agar ringan namun tajam
                if (keepPng && blob.size > 1200 * 1024) {
                    const jpgCanvas = document.createElement('canvas');
                    jpgCanvas.width = targetW;
                    jpgCanvas.height = targetH;
                    const jCtx = jpgCanvas.getContext('2d');
                    jCtx.fillStyle = '#FFFFFF';
                    jCtx.fillRect(0, 0, targetW, targetH);
                    jCtx.drawImage(img, 0, 0, targetW, targetH);
                    jpgCanvas.toBlob((jBlob) => {
                        const finalBlob = jBlob && jBlob.size < blob.size ? jBlob : blob;
                        const ext = finalBlob.type === 'image/jpeg' ? '.jpg' : '.png';
                        const base = file.name.replace(/\.[^/.]+$/, '');
                        const outFile = new File([finalBlob], base + ext, { type: finalBlob.type, lastModified: Date.now() });
                        resolve({ file: outFile, width: targetW, height: targetH, optimized: true });
                    }, 'image/jpeg', quality);
                    return;
                }

                const ext = outMime === 'image/png' ? '.png' : '.jpg';
                const base = file.name.replace(/\.[^/.]+$/, '');
                const outFile = new File([blob], base + ext, { type: outMime, lastModified: Date.now() });
                resolve({ file: outFile, width: targetW, height: targetH, optimized: true });
            }, outMime, quality);
        };
        img.onerror = () => {
            URL.revokeObjectURL(readerUrl);
            resolve({ file, width: 0, height: 0, optimized: false });
        };
        img.src = readerUrl;
    });

    document.querySelectorAll('input[type="file"][accept*="image"]').forEach((input) => {
        input.addEventListener('change', async () => {
            const files = Array.from(input.files || []);
            if (!files.length) return;

            const isLogo = input.name === 'logo' || input.id === 'logo';
            const maxDim = Number(input.dataset.maxDim || (isLogo ? 800 : 1600));
            const maxMb = Number(input.dataset.maxMb || (isLogo ? 2 : 3));
            const videoMaxMb = Number(input.dataset.videoMaxMb || 40);

            setStatusNote(input, 'Memproses file media agar optimal & siap diunggah...');

            const form = input.closest('form');
            const submitBtns = form ? Array.from(form.querySelectorAll('button[type="submit"], button:not([type])')) : [];
            submitBtns.forEach((b) => { b.disabled = true; });

            try {
                const dt = new DataTransfer();
                let origTotal = 0;
                let newTotal = 0;
                let lastDim = '';
                let errorMsg = '';

                for (const rawFile of files) {
                    origTotal += rawFile.size;
                    if (rawFile.type.startsWith('video/')) {
                        if (rawFile.size > videoMaxMb * 1024 * 1024) {
                            errorMsg = `Ukuran video melebihi batas maksimal ${videoMaxMb} MB.`;
                            break;
                        }
                        newTotal += rawFile.size;
                        dt.items.add(rawFile);
                        continue;
                    }

                    const res = await resizeImageFile(rawFile, maxDim, 0.88);
                    if (res.file.size > maxMb * 1024 * 1024) {
                        errorMsg = `Ukuran gambar melebihi batas maksimal ${maxMb} MB.`;
                        break;
                    }
                    newTotal += res.file.size;
                    if (res.width && res.height) {
                        lastDim = `${res.width}×${res.height} px`;
                    }
                    dt.items.add(res.file);
                }

                if (errorMsg) {
                    input.value = '';
                    setStatusNote(input, errorMsg, true);
                    return;
                }

                input.files = dt.files;
                if (newTotal < origTotal) {
                    setStatusNote(input, `Siap & tajam (${lastDim}): ${formatSize(origTotal)} → ${formatSize(newTotal)}`);
                } else {
                    setStatusNote(input, `Siap upload (${lastDim ? lastDim + ', ' : ''}${formatSize(newTotal)})`);
                }
            } finally {
                submitBtns.forEach((b) => { b.disabled = false; });
            }
        });
    });

    // Tampilkan indikator progres saat mengirim form agar tidak diklik ganda
    document.querySelectorAll('form[enctype="multipart/form-data"]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]:not([disabled])');
            if (btn) {
                btn.dataset.origText = btn.textContent;
                btn.textContent = 'Menyimpan...';
                btn.classList.add('opacity-70', 'cursor-wait');
                setTimeout(() => { btn.disabled = true; }, 10);
            }
        });
    });
});

// PWA: daftarkan service worker hanya di halaman aplikasi (yang memuat manifest), bukan di undangan tamu.
if ('serviceWorker' in navigator && document.querySelector('link[rel="manifest"]')) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}
