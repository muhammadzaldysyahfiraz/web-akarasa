@extends('layouts.app', ['title' => 'Tanaman TOGA'])

@section('content')
<main class="mx-auto max-w-[1400px] px-5 py-7 sm:px-8 lg:px-10 lg:py-8">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#64866C]">
                Katalog Tanaman
            </p>

            <h1 class="mt-1.5 text-2xl font-bold tracking-tight text-[#25463B] sm:text-3xl">
                Tanaman Obat Keluarga
            </h1>

            <p class="mt-2 text-sm text-[#849187]">
                Kenali berbagai tanaman TOGA beserta manfaat dan cara perawatannya.
            </p>
        </div>

        {{-- TAMBAH TANAMAN KE KEBUN WARGA --}}
        @if ((auth()->user()?->role !== 'admin') && Route::has('tanaman-ditanam.create'))
            <div>
                <a
                    href="{{ route('tanaman-ditanam.create') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#17483B] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#10372D]"
                >
                    <span class="text-base leading-none">+</span>
                    Tanam di Kebun Saya
                </a>
            </div>
        @endif
    </div>

    <section>
        <livewire:tanaman-katalog />
    </section>
</main>
@endsection