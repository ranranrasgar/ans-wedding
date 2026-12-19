@extends('layouts.main')

@section('content')
<div class="bg-surface pb-xl">

    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter pt-12 md:pt-16 pb-10 text-center">
        <h1 class="font-display-lg text-display-lg md:text-[56px] text-primary mb-4">Daftar Periksa Pernikahan</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
            Lacak setiap detail persiapan pernikahan Anda. Tenggat dihitung dari tanggal pernikahan.
        </p>
    </section>

    @if(session('status'))
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter mb-6">
        <p class="bg-[#E8F5EC] text-[#1E5B2D] rounded-lg px-4 py-3 font-body-sm text-body-sm">{{ session('status') }}</p>
    </div>
    @endif

    <!-- Progres -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter mb-12">
        <div class="bg-surface-white rounded-[16px] shadow-sm border border-border-subtle p-6 md:p-8">
            <div class="flex justify-between items-end mb-4">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface mb-1">Progres Perencanaan</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $percent }}% Selesai &bull; {{ $total - $done }} Tugas Tersisa</p>
                </div>
                <div class="font-display-lg text-display-lg text-primary text-4xl md:text-5xl">{{ $percent }}<span class="text-2xl">%</span></div>
            </div>
            <div class="w-full bg-surface-variant rounded-full h-3">
                <div class="bg-primary h-3 rounded-full" style="width: {{ $percent }}%"></div>
            </div>
        </div>
    </section>

    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter mb-16">
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">

            <!-- Tugas -->
            <div class="w-full lg:w-2/3 flex flex-col gap-10">
                @foreach($groups as $phase => $tasks)
                <div>
                    <div class="flex items-center justify-between border-b border-border-subtle pb-3 mb-4">
                        <h3 class="font-headline-lg text-headline-lg text-on-surface">{{ $phases[$phase] ?? $phase }}</h3>
                        <span class="bg-secondary-fixed/50 text-on-surface-variant font-label-sm text-label-sm px-3 py-1 rounded-full">{{ $tasks->where('status', 'completed')->count() }}/{{ $tasks->count() }} Selesai</span>
                    </div>
                    <div class="flex flex-col gap-3">
                        @foreach($tasks as $task)
                        @php $late = ! $task->isDone() && $task->due_date?->isPast(); @endphp
                        <div class="bg-surface-white border {{ $late ? 'border-error/40' : 'border-border-subtle' }} rounded-lg p-4 flex items-start gap-4">
                            <form method="POST" action="{{ url('/checklist/' . $task->id) }}" class="mt-0.5">
                                @csrf @method('PATCH')
                                <button type="submit" aria-label="{{ $task->isDone() ? 'Tandai belum selesai' : 'Tandai selesai' }}: {{ $task->title }}"
                                        class="w-5 h-5 rounded flex items-center justify-center {{ $task->isDone() ? 'bg-primary text-on-primary' : 'border-2 border-outline hover:border-primary' }}">
                                    @if($task->isDone())<span class="material-symbols-outlined text-[16px]">check</span>@endif
                                </button>
                            </form>
                            <div class="flex-1">
                                <p class="font-body-md text-body-md mb-1 {{ $task->isDone() ? 'text-on-surface-variant line-through' : 'text-on-surface font-medium' }}">{{ $task->title }}</p>
                                @if($task->due_date)
                                <p class="font-body-sm text-body-sm flex items-center gap-1 {{ $late ? 'text-error' : 'text-on-surface-variant opacity-80' }}">
                                    <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                                    {{ $task->due_date->translatedFormat('d M Y') }}{{ $late ? ' · Lewat tenggat' : '' }}
                                </p>
                                @endif
                            </div>
                            <form method="POST" action="{{ url('/checklist/' . $task->id) }}" onsubmit="return confirm('Hapus tugas ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-on-surface-variant hover:text-error" aria-label="Hapus {{ $task->title }}">
                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                </button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach

                <!-- Tambah tugas -->
                <form method="POST" action="{{ url('/checklist') }}" class="border-2 border-dashed border-border-subtle rounded-lg p-4 flex flex-col sm:flex-row gap-3">
                    @csrf
                    <input type="text" name="title" required maxlength="200" placeholder="Tambah tugas baru…" value="{{ old('title') }}" aria-label="Judul tugas"
                           class="flex-1 bg-surface-white border border-border-subtle rounded-lg px-3 py-2 font-body-md text-body-md focus:outline-none focus:border-secondary">
                    <input type="date" name="due_date" value="{{ old('due_date') }}" aria-label="Tenggat"
                           class="bg-surface-white border border-border-subtle rounded-lg px-3 py-2 font-body-sm text-body-sm focus:outline-none focus:border-secondary">
                    <button type="submit" class="bg-primary text-on-primary rounded-lg px-5 py-2 font-label-md text-label-md flex items-center justify-center gap-1">
                        <span class="material-symbols-outlined text-[18px]">add</span> Tambah
                    </button>
                </form>
                @error('title')<p class="text-error font-body-sm text-body-sm -mt-8">{{ $message }}</p>@enderror
            </div>

            <!-- Sidebar -->
            <div class="w-full lg:w-1/3 flex flex-col gap-6">
                <div class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-6">
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-4">Tanggal Pernikahan</h3>
                    @if($profile->wedding_date)
                    <p class="font-body-md text-body-md text-on-surface mb-4">{{ $profile->wedding_date->translatedFormat('l, d F Y') }}</p>
                    @else
                    <p class="font-body-sm text-body-sm text-on-surface-variant mb-4">Tanggal pernikahan belum diatur. Isi agar tenggat tiap tugas terhitung otomatis.</p>
                    @endif
                    <form method="POST" action="{{ url('/checklist/tanggal') }}" class="flex flex-wrap gap-2">
                        @csrf @method('PATCH')
                        <input type="date" name="wedding_date" required min="{{ now()->addDay()->toDateString() }}" value="{{ $profile->wedding_date?->toDateString() }}" aria-label="Tanggal pernikahan"
                               class="min-w-0 flex-1 bg-surface-white border border-border-subtle rounded-lg px-3 py-2 font-body-sm text-body-sm focus:outline-none focus:border-secondary">
                        <button type="submit" class="border border-border-subtle rounded-lg px-4 py-2 shrink-0 font-label-md text-label-md hover:border-secondary">Simpan</button>
                    </form>
                    @error('wedding_date')<p class="text-error font-body-sm text-body-sm mt-2">{{ $message }}</p>@enderror
                </div>

                <div class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-6">
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-4">Ringkasan</h3>
                    <div class="flex flex-col gap-3 font-body-sm text-body-sm text-on-surface">
                        <div class="flex justify-between items-center pb-2 border-b border-border-subtle"><span class="text-on-surface-variant">Total Tugas</span><span class="font-medium">{{ $total }}</span></div>
                        <div class="flex justify-between items-center pb-2 border-b border-border-subtle"><span class="text-on-surface-variant">Selesai</span><span class="font-medium">{{ $done }}</span></div>
                        <div class="flex justify-between items-center"><span class="text-on-surface-variant">Lewat Tenggat</span><span class="font-medium {{ $overdue ? 'text-error' : '' }}">{{ $overdue }}</span></div>
                    </div>
                    @if($upcoming)
                    <p class="mt-4 pt-4 border-t border-border-subtle font-body-sm text-body-sm text-on-surface-variant">Berikutnya: <span class="text-on-surface font-medium">{{ $upcoming->title }}</span> ({{ $upcoming->due_date->translatedFormat('d M Y') }})</p>
                    @endif
                </div>

                <a href="{{ url('/vendor') }}" class="block bg-secondary-fixed/20 rounded-[16px] border border-secondary/20 p-6 group">
                    <h4 class="font-headline-md text-headline-md text-on-surface mb-1">Cari vendor untuk tugas Anda</h4>
                    <span class="font-label-sm text-label-sm text-primary flex items-center gap-1 group-hover:translate-x-1 transition-transform">Lihat direktori vendor <span class="material-symbols-outlined text-[14px]">arrow_forward</span></span>
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
