@extends('layouts.app')

@section('title', 'Edit Produk | Kal-Chi')

@section('content')

    <section aria-labelledby="ep">
        <header class="page-head">
            <p class="eyebrow">ADMIN PANEL</p>
            <h1 id="ep"><span class="cut r1">Edit Produk</span></h1>
            <p class="lead">Ubah data produk "{{ $product->name }}".</p>
        </header>

        <form class="form-card" action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Nama Produk</label>
                <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}">
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id">
                    <option value="">-- Pilih kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="price">Harga (Rp)</label>
                <input id="price" type="text" name="price" value="{{ old('price', $product->price) }}">
                @error('price')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="tagline">Tagline (opsional)</label>
                <input id="tagline" type="text" name="tagline" value="{{ old('tagline', $product->tagline) }}">
                @error('tagline')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="4">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="image">Gambar (opsional)</label>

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
