@extends('layouts.app')

@section('title', 'Kegiatan KKN 126 Cintaratu')

@section('content')
<section class="py-16 md:py-24 bg-[#f8fafc]">
    <div class="container max-w-6xl mx-auto px-4 md:px-6">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-label">Dokumentasi</span>
            <h1 class="section-title mt-2">Seluruh <span class="highlight">Kegiatan</span></h1>
            <p class="text-slate-500 mt-3">Setiap langkah pengabdian kami abadikan dalam setiap kegiatan.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($kegiatans as $k)
            <div class="bg-white rounded-2xl overflow-hidden border border-sky-100 shadow-sm card-hover">
                <div class="aspect-video bg-sky-50 overflow-hidden">
                    @if($k->gambar)
                        <img src="{{ asset('storage/' . $k->gambar) }}" alt="{{ $k->judul }}" class="w-full h-full object-cover" />
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-sky-100 to-emerald-100 flex items-center justify-center text-3xl text-sky-300">📸</div>
                    @endif
                </div>
                <div class="p-5">
                    <span class="text-xs text-sky-600 font-medium">{{ \Carbon\Carbon::parse($k->tanggal)->format('d F Y') }}</span>
                    <h3 class="font-bold text-xl text-slate-800 mt-1">{{ $k->judul }}</h3>
                    <p class="text-slate-500 text-sm mt-2 leading-relaxed">{{ $k->deskripsi }}</p>
                </div>
            </div>
            @empty
            <p class="col-span-full text-center text-slate-500 py-12">Belum ada kegiatan yang diposting.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection