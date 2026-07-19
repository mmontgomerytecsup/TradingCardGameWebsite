@extends('tgc.layout')

@section('title', 'Cards - Realm Clash TCG')

@section('content')
<div class="hero" style="min-height: 50vh; padding-top: 8rem;">
    <div class="hero-content">
        <h1>🎴 Card Collection</h1>
        <p>Discover powerful creatures, spells, and artifacts</p>
    </div>
</div>

<section>
    <h2 class="section-title">All Cards</h2>
    <div class="cards-grid">
        @foreach($allCards as $card)
            <div class="card">
                <div style="background: linear-gradient(135deg, var(--secondary), var(--dark)); height: 350px; display: flex; align-items: center; justify-content: center;">
                    <span style="font-size: 4rem;">🎴</span>
                </div>
                <div class="card-info">
                    <h3 class="card-name">{{ $card['name'] }}</h3>
                    <p class="card-type">{{ $card['type'] }}</p>
                    <span class="rarity {{ strtolower($card['rarity']) }}">{{ $card['rarity'] }}</span>
                    <p style="margin-top: 1rem; color: var(--accent);">{{ $card['set'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section>
    <h2 class="section-title">Card Database Features</h2>
    <div class="how-to-play">
        <div class="steps">
            <div class="step">
                <div class="step-number">🔍</div>
                <h3>Search</h3>
                <p>Find cards by name, type, or set</p>
            </div>
            <div class="step">
                <div class="step-number">📊</div>
                <h3>Filter</h3>
                <p>Sort by rarity, cost, or stats</p>
            </div>
            <div class="step">
                <div class="step-number">⭐</div>
                <h3>Favorites</h3>
                <p>Save your favorite cards to collections</p>
            </div>
            <div class="step">
                <div class="step-number">📈</div>
                <h3>Meta Analysis</h3>
                <p>Track card popularity and win rates</p>
            </div>
        </div>
    </div>
</section>
@endsection
