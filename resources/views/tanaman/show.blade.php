@extends('layouts.app', ['title' => ucwords($tanaman->nama)])

@section('content')
@php
    $isAdmin = auth()->check()
        && strtolower(trim((string) auth()->user()?->role)) === 'admin';

    $manfaat = collect(preg_split('/[,;\n]+/', $tanaman->manfaat ?? ''))
        ->map(fn ($item) => trim($item))
        ->filter();

    $gambarTanaman = [
        'jahe merah'   => 'jahe merah.jpg',
        'jahe putih'   => 'jahe putih.webp',
        'kucai'        => 'kucai.jpg',
        'Kunyit-putih' => 'Kunyit-putih.jpg',
        'Lengkuas'     => 'Lengkuas.webp',
        'temukunci'    => 'temukunci.jpg',
        'temulawak'    => 'temulawak.jpg',
    ];

    $fotoUrl = null;

    // 1. Cek dari pemetaan folder public/images/tanaman atau public/tanaman
    $namaFile = $gambarTanaman[$tanaman->nama] ?? null;
    if ($namaFile && file_exists(public_path('images/tanaman/' . $namaFile))) {
        $fotoUrl = asset('images/tanaman/' . rawurlencode($namaFile));
    } elseif ($namaFile && file_exists(public_path('tanaman/' . $namaFile))) {
        $fotoUrl = asset('tanaman/' . rawurlencode($namaFile));
    }
    // 2. Fallback cek dari foto_path di database (jika ada upload baru dari admin)
    elseif ($tanaman->foto_path) {
        $cleanPath = ltrim($tanaman->foto_path, '/');
        if (str_starts_with($cleanPath, 'http')) {
            $fotoUrl = $cleanPath;
        } elseif (file_exists(public_path($cleanPath))) {
            $fotoUrl = asset($cleanPath);
        } elseif (file_exists(public_path('storage/' . $cleanPath))) {
            $fotoUrl = asset('storage/' . $cleanPath);
        }
    }
@endphp

<section class="mx-auto max-w-4xl px-4 py-7 sm:px-8">
    <a href="{{ route('tanaman.index') }}"
       class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#17483B] transition hover:text-[#10372D]">
        <span>&larr;</span>
        <span>Kembali ke katalog</span>
    </a>

    <article class="mt-5 overflow-hidden rounded-2xl border border-[#e2e8df] bg-white p-6 shadow-sm sm:p-8">
        {{-- HEADER & GAMBAR UTAMA --}}
        <div class="grid gap-6 {{ $fotoUrl ? 'md:grid-cols-12 md:items-center' : '' }}">
            <div class="{{ $fotoUrl ? 'md:col-span-7' : '' }}">
                <span class="inline-block rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold uppercase tracking-wide text-emerald-800">
                    {{ $tanaman->kategori }}
                </span>

                <h1 class="mt-3 text-3xl font-bold capitalize tracking-tight text-[#193b32] sm:text-4xl">
                    {{ $tanaman->nama }}
                </h1>

                @if ($tanaman->nama_ilmiah)
                    <p class="mt-1.5 text-base italic text-stone-500">
                        {{ $tanaman->nama_ilmiah }}
                    </p>
                @endif

                {{-- DESKRIPSI SINGKAT DI BAWAH JUDUL --}}
                <div class="mt-5 rounded-xl border border-[#e2e8df] bg-[#fafbf9] p-4">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#64866C]">Deskripsi Tanaman</h2>
                    @if ($tanaman->deskripsi)
                        <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-stone-700">{{ $tanaman->deskripsi }}</p>
                    @else
                        <p class="mt-1.5 text-sm italic text-stone-500">Deskripsi tanaman belum ditambahkan.</p>
                    @endif
                </div>
            </div>

            @if ($fotoUrl)
                <div class="md:col-span-5">
                    <img src="{{ $fotoUrl }}"
                         alt="{{ $tanaman->nama }}"
                         class="aspect-[4/3] w-full rounded-xl border border-[#e2e8df] object-cover shadow-xs">
                </div>
            @endif
        </div>

        {{-- RINGKASAN KEBUTUHAN & PANEN (3 KOLOM) --}}
        <section class="mt-7 grid gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 p-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-800">Kebutuhan Cahaya</h2>
                <p class="mt-1.5 text-sm font-medium text-emerald-950">{{ $tanaman->kebutuhan_cahaya ?: 'Belum ditentukan' }}</p>
            </div>

            <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 p-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-800">Kebutuhan Air</h2>
                <p class="mt-1.5 text-sm font-medium text-emerald-950">{{ $tanaman->kebutuhan_air ?: 'Belum ditentukan' }}</p>
            </div>

            <div class="rounded-xl border border-amber-200/80 bg-amber-50/80 p-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-amber-800">Perkiraan Panen</h2>
                @if ($tanaman->min_hari_panen !== null && $tanaman->max_hari_panen !== null)
                    <p class="mt-1.5 text-sm font-semibold text-amber-950">{{ $tanaman->min_hari_panen }}–{{ $tanaman->max_hari_panen }} hari</p>
                @else
                    <p class="mt-1.5 text-sm font-medium text-amber-950">Belum tersedia</p>
                @endif
                <p class="mt-0.5 text-[11px] text-amber-800/80">*Estimasi setelah tanam</p>
            </div>
        </section>

        <hr class="my-7 border-[#e2e8df]">

        {{-- MANFAAT DAN KEGUNAAN --}}
        @if ($manfaat->isNotEmpty())
            <section>
                <h2 class="text-lg font-bold text-[#193b32]">Manfaat dan Kegunaan</h2>
                <ul class="mt-3 grid gap-2 sm:grid-cols-2">
                    @foreach ($manfaat as $item)
                        <li class="flex items-start gap-2.5 rounded-lg bg-[#fafbf9] px-3.5 py-2.5 text-sm text-stone-700">
                            <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-600"></span>
                            <span>{{ ucfirst($item) }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        {{-- PANDUAN MENANAM & PERAWATAN --}}
        @if ($tanaman->panduan_penanaman || $tanaman->panduan_perawatan)
            <div class="mt-7 grid gap-6 md:grid-cols-2">
                @if ($tanaman->panduan_penanaman)
                    <section class="rounded-xl border border-[#e2e8df] p-5">
                        <h2 class="text-lg font-bold text-[#193b32]">Panduan Menanam</h2>
                        <p class="mt-2.5 whitespace-pre-line text-sm leading-relaxed text-stone-700">{{ $tanaman->panduan_penanaman }}</p>
                    </section>
                @endif

                @if ($tanaman->panduan_perawatan)
                    <section class="rounded-xl border border-[#e2e8df] p-5">
                        <h2 class="text-lg font-bold text-[#193b32]">Panduan Perawatan</h2>
                        <p class="mt-2.5 whitespace-pre-line text-sm leading-relaxed text-stone-700">{{ $tanaman->panduan_perawatan }}</p>
                    </section>
                @endif
            </div>
        @endif

        {{-- PANDUAN AKTIVITAS PERAWATAN --}}
        @if ($tanaman->aturanPerawatan->isNotEmpty())
            <section class="mt-7">
                <h2 class="text-lg font-bold text-[#193b32]">Jadwal & Aktivitas Perawatan</h2>
                <ul class="mt-3 space-y-2.5">
                    @foreach ($tanaman->aturanPerawatan as $aturan)
                        <li class="rounded-xl border border-stone-200/80 bg-[#fafbf9] p-4">
                            <p class="text-sm font-bold text-stone-800">{{ $aturan->nama }}</p>
                            @if ($aturan->instruksi)
                                <p class="mt-1 text-sm leading-relaxed text-stone-600">{{ $aturan->instruksi }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        {{-- TOMBOL AKSI WARGA --}}
        @if (! $isAdmin && Route::has('tanaman-ditanam.create'))
            <div class="mt-8 pt-2">
                <a href="{{ route('tanaman-ditanam.create', ['tanaman_id' => $tanaman->id]) }}"
                   class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#17483B] px-5 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#10372D]">
                    <span class="text-lg leading-none">+</span>
                    <span>Tambahkan Tanaman Ini ke Kebunku</span>
                </a>
            </div>
        @endif
    </article>
</section>
@endsection