@extends('layouts.app')

@section('title', 'Edit Produk | Kal-Chi')

@section('content')

    <section aria-labelledby="ep">
        <header class="page-head">
            <p class="eyebrow">ADMIN PANEL</p>
            <h1 id="ep"><span class="cut r1">Edit Produk</span></h1>
            <p class="lead">Ubah data produk "{{ $product->name }}".</p>
        </header>

        {{-- Form HTML hanya kenal GET/POST, jadi PUT dikirim lewat @method --}}
        <form class="form-card" action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Nama Produk</label>
                <input id="name" type="text" name="name" value="{{ $product->name }}" required>
            </div>

            <div class="field">
                <label for="category">Kategori</label>
                <input id="category" type="text" name="category" value="{{ $product->category }}" required>
            </div>

            <div class="field">
                <label for="tagline">Tagline</label>
                <input id="tagline" type="text" name="tagline" value="{{ $product->tagline }}">
            </div>

            <div class="field">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="4" required>{{ $product->description }}</textarea>
            </div>

            <div class="field">
                <label for="image">Gambar</label>

                {{-- Tampilkan gambar yang sekarang --}}
                @if ($product->image)
                    <img class="thumb" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @endif

                <input id="image" type="file" name="image" accept="image/*">
                <small>Kosongkan kalau tidak ingin mengganti gambar.</small>
                @error('image')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button class="pill shop" type="submit">Simpan Perubahan</button>
            <a class="pill" href="{{ route('admin.products.index') }}">Batal</a>
        </form>
    </section>

@endsection
