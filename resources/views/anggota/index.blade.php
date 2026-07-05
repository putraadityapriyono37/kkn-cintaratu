@extends('layouts.app')

@section('title', 'Tim KKN 126 Cintaratu')

@section('content')
<section class="py-16 md:py-24 bg-[#f8fafc]">
    <div class="container max-w-6xl mx-auto px-4 md:px-6">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-label">Tim Kami</span>
            <h1 class="section-title mt-2">15 Mahasiswa <span class="highlight">Pengabdi</span></h1>
            <p class="text-slate-500 mt-3">Mereka adalah garda terdepan pengabdian di Desa Cintaratu.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($anggotas as $a)
            <a href="{{ route('anggota.show', $a->id) }}" class="group">
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-sky-100 card-hover">
                    <div class="aspect-square bg-sky-50 overflow-hidden">
                        @if($a->foto)
                            <img src="{{ asset('storage/' . $a->foto) }}" alt="{{ $a->nama_lengkap }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-sky-200 to-emerald-200 flex items-center justify-center text-sky-600 text-4xl font-bold">
                                {{ substr($a->nama_lengkap, 0, 2) }}
                            </div>
                        @endif
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="font-bold text-slate-800">{{ $a->nama_lengkap }}</h3>
                        <p class="text-sm text-sky-600">{{ $a->jabatan ?? 'Anggota' }}</p>
                    </div>
                </div>
            </a>
            @empty
            <p class="col-span-full text-center text-slate-500 py-12">Belum ada data anggota.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection