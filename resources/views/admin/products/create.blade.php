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

            {{-- Ringkasan semua error validasi --}}
            @if ($errors->any())
                <div class="error-box">
                    <p>Data belum valid, cek lagi:</p>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- old('name') = isi sebelumnya tetap muncul kalau validasi gagal --}}
            <div class="field">
                <label for="name">Nama Produk</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}">
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="category_id">Kategori</label>
                {{-- Dropdown dari tabel categories. Yang dikirim = id kategori --}}
                <select id="category_id" name="category_id">
                    <option value="">-- Pilih kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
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
                <input id="price" type="text" name="price" value="{{ old('price') }}">
                @error('price')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="tagline">Tagline (opsional)</label>
                <input id="tagline" type="text" name="tagline" value="{{ old('tagline') }}">
                @error('tagline')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="image">Gambar (opsional)</label>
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
