{{-- Cek tanggal ke endpoint JSON ketersediaan vendor. Param: $endpoint --}}
<div x-data="{
        open: false, date: '', loading: false, result: null,
        async check() {
            if (!this.date) return;
            this.loading = true; this.result = null;
            try {
                const res = await fetch('{{ $endpoint }}?tanggal=' + encodeURIComponent(this.date), { headers: { Accept: 'application/json' } });
                const body = await res.json();
                this.result = res.ok ? body : { available: false, message: body.errors?.tanggal?.[0] ?? 'Tanggal tidak valid.' };
            } catch (e) {
                this.result = { available: false, message: 'Gagal memeriksa ketersediaan. Periksa koneksi Anda dan coba lagi.' };
            } finally {
                this.loading = false;
            }
        }
    }">
    <button type="button" @click="open = !open" class="w-full bg-transparent border border-outline-variant text-text-variant py-3 rounded-lg font-label-md text-label-md hover:border-secondary hover:text-secondary transition-colors flex justify-center items-center gap-2">
        <span class="material-symbols-outlined text-[20px]">calendar_today</span> Tanya Ketersediaan
    </button>
    <div x-show="open" x-cloak class="mt-3 space-y-2">
        <div class="flex flex-wrap gap-2">
            <input type="date" x-model="date" min="{{ now()->addDay()->toDateString() }}" aria-label="Tanggal pernikahan"
                   class="min-w-0 flex-1 bg-surface-white border border-border-subtle rounded-lg px-3 py-2 font-body-sm text-body-sm focus:outline-none focus:border-secondary">
            <button type="button" @click="check()" :disabled="!date || loading" class="px-4 py-2 shrink-0 rounded-lg bg-primary text-on-primary font-label-md text-label-md disabled:opacity-50">
                <span x-text="loading ? 'Cek…' : 'Cek'"></span>
            </button>
        </div>
        <p x-show="result" x-text="result?.message" :class="result?.available ? 'text-[#1E5B2D]' : 'text-error'" class="font-body-sm text-body-sm"></p>
    </div>
</div>
