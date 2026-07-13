<!-- resources/views/tanuki.blade.php -->
@extends('layouts.app')

@section('content')
    <section class="carousel">
        <div class="carousel-container">
            <div class="carousel-slide">
                <img src="{{ asset('images/promo1.jpg') }}" alt="Promo 1">
            </div>
            <div class="carousel-slide">
                <img src="{{ asset('images/promo2.jpg') }}" alt="Promo 2">
            </div>
            <div class="carousel-slide">
                <img src="{{ asset('images/promo3.jpg') }}" alt="Promo 3">
            </div>
            <div class="carousel-slide">
                <img src="{{ asset('images/promo3.jpg') }}" alt="Promo 4">
            </div>
        </div>
    </section>

    <section class="popular-games">
        <div class="header-container">
            <h2>GAME POPULER</h2>
        </div>
        <div class="games-container">
            <a href="{{ route('ml_topup') }}" class="game-card-link">
                <div class="game-card">
                    <img src="{{ asset('images/emel.jpeg') }}" alt="Mobile Legends">
                    <p class="game-text">Moonton<br><span>Mobile Legends: Bang Bang</span></p>
                </div>
            </a>
            <a href="{{ route('hsr_topup') }}" class="game-card-link">
            <div class="game-card">
                <img src="{{ asset('images/hsr.jpeg') }}" alt="Honkai Star Rail">
                <p class="game-text">Hoyoverse<br><span>Honkai Star Rail</span></p>
            </div>
            </a>
            <a href="{{ route('genshin_topup') }}" class="game-card-link">
            <div class="game-card">
                <img src="{{ asset('images/genshin.jpeg') }}" alt="Genshin Impact">
                <p class="game-text">Hoyoverse<br><span>Genshin Impact</span></p>
            </div>
            </a>
            <a href="{{ route('freefire_topup') }}" class="game-card-link">
            <div class="game-card">
                <img src="{{ asset('images/ff.jpeg') }}" alt="Free Fire">
                <p class="game-text">Garena<br><span>Free Fire</span></p>
            </div>
        </div>
    </section>
@endsection
