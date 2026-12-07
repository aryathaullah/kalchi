@extends('layouts.app')

@section('title', 'Login | Kal-Chi')

@section('content')

    <section aria-labelledby="lg">
        <header class="page-head">
            <p class="eyebrow">WELCOME BACK</p>
            <h1 id="lg"><span class="cut r1">Login</span></h1>
            <p class="lead">Masuk ke akun Kal-Chi kamu.</p>
        </header>

        <form class="form-card" action="/login" method="POST">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}">
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password">
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button class="pill shop" type="submit">Login</button>
        </form>
    </section>

@endsection
