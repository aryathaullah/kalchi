@extends('layouts.app')

@section('title', 'Kelola Produk | Kal-Chi')

@section('content')

    <section aria-labelledby="kp">
        <header class="page-head">
            <p class="eyebrow">ADMIN PANEL</p>
            <h1 id="kp"><span class="cut r2">Kelola Produk</span></h1>
            <p class="lead">Welcome, {{ auth()->user()->name }}! Ini daftar semua produk Kal-Chi.</p>
        </header>

        {{-- Pesan sukses (dari ->with('success', ...) di controller) --}}
        @if (session('success'))
            <p class="alert">{{ session('success') }}</p>
        @endif

        <div class="admin-bar">
            {{-- Form search: method GET → kata kunci masuk ke URL (?search=...) --}}
            <form class="search-form" action="{{ route('admin.products.index') }}" method="GET">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk...">
                <button class="pill" type="submit">Cari</button>

                @if (request('search'))
                    <a class="pill" href="{{ route('admin.products.index') }}">Reset</a>
                @endif
            </form>

            <a class="pill shop" href="{{ route('admin.products.create') }}">+ Tambah Produk</a>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Tagline</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            {{-- firstItem() = nomor urut pertama di halaman ini (halaman 2 mulai dari 6) --}}
                            <td>{{ $products->firstItem() + $loop->index }}</td>
                            <td>
                                @if ($product->image)
                                    {{-- asset('storage/...') = public/storage (hasil storage:link) --}}
                                    <img class="thumb" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $product->name }}</td>
                            {{-- $product->category = relasi belongsTo, ambil kolom name dari tabel categories --}}
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td class="nowrap">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->tagline }}</td>
                            <td>
                                <div class="actions">
                                    <a class="pill" href="{{ route('admin.products.edit', $product) }}">Edit</a>

                                    {{-- Form hapus: HTML hanya kenal GET/POST, jadi DELETE dikirim lewat @method --}}
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                          onsubmit="return confirm('Yakin hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="pill" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                @if (request('search'))
                                    Produk "{{ request('search') }}" tidak ditemukan.
                                @else
                                    Belum ada produk.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tombol halaman: ‹ 1 2 3 › --}}
        <div class="pagination-wrap">
            {{ $products->links() }}
        </div>
    </section>

@endsection
