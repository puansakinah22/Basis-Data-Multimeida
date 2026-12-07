@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Pencarian Gambar CBIR</h2>

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card p-4">
        <form action="{{ route('images.search') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="query_image" class="form-label">
                    Pilih gambar yang ingin dicari kemiripannya
                </label>

                <input
                    type="file"
                    name="query_image"
                    id="query_image"
                    class="form-control"
                    accept="image/jpeg,image/png"
                    required
                >

                @error('query_image')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Cari Gambar
            </button>
        </form>
    </div>

    <div class="mt-3">
        <a href="{{ route('images.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>
</div>
@endsection
