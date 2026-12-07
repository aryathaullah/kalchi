@extends('layouts.app')

@section('title', 'Tambah Produk | Kal-Chi')

@section('content')

    <section aria-labelledby="tp">
        <header class="page-head">
            <p class="eyebrow">ADMIN PANEL</p>
            <h1 id="tp"><span class="cut r3">Tambah Produk</span></h1>
            <p class="lead">Isi data produk baru.</p>
        </header>

        {{-- enctype wajib supaya form bisa mengirim file --}}
        <form class="form-card" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="field">
                <label for="name">Nama Produk</label>
                <input id="name" type="text" name="name" required>
            </div>

            <div class="field">
                <label for="category">Kategori</label>
                <input id="category" type="text" name="category" required>
            </div>

            <div class="field">
                <label for="tagline">Tagline</label>
                <input id="tagline" type="text" name="tagline">
            </div>

            <div class="field">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="4" required></textarea>
            </div>

            <div class="field">
                <label for="image">Gambar</label>
                <input id="image" type="file" name="image" accept="image/*">
                @error('image')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button class="pill shop" type="submit">Simpan</button>
            <a class="pill" href="{{ route('admin.products.index') }}">Batal</a>
        </form>
    </section>

@endsection
