@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Gambar Query --}}
    <div class="card p-3 mb-3" style="width: 285px;">
        <h6 class="mb-2">Gambar query:</h6>

        <img
            src="{{ $queryPreview }}"
            alt="Gambar query"
            style="width: 100%; height: 175px; object-fit: cover; border-radius: 6px;"
        >
    </div>

    {{-- Tombol Cari Lagi --}}
    <div class="mb-3">
        <a href="{{ route('images.search.form') }}"
           class="btn btn-success btn-sm">
            Cari Lagi
        </a>
    </div>

    {{-- Judul Hasil --}}
    <h5 class="mb-3">Gambar Paling Mirip</h5>

    @if (count($results) > 0)

        <div class="row">

            @foreach ($results as $index => $result)

                <div class="col-12 col-sm-6 col-md-3 mb-3">

                    <div class="card h-100">

                        {{-- Gambar Hasil --}}
                        <img
                            src="{{ asset('storage/' . $result['image']->image_path) }}"
                            alt="{{ $result['image']->name }}"
                            style="width: 100%; height: 130px; object-fit: cover;"
                        >

                        <div class="card-body p-2">

                            {{-- Nomor dan Nama Gambar --}}
                            <h6 class="mb-2">
                                #{{ $index + 1 }}
                                {{ $result['image']->name }}
                            </h6>

                            {{-- Skor Kemiripan --}}
                            <p class="mb-1" style="font-size: 13px;">
                                Skor:
                                <strong>
                                    {{ number_format($result['score'] * 100, 2) }}%
                                </strong>
                            </p>

                            {{-- Label Kemiripan --}}
                            <span class="badge bg-primary">
                                {{ $result['label'] }}
                            </span>

                        </div>
                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="alert alert-warning">
            Tidak ditemukan gambar yang memiliki fitur.
        </div>

    @endif

    {{-- Tombol Kembali --}}
    <a href="{{ route('images.index') }}"
       class="btn btn-secondary btn-sm mt-2">
        Kembali ke Daftar Gambar
    </a>

</div>
@endsection
