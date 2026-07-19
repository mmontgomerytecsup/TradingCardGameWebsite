@extends('tgc.layout')

@section('title', 'Realm Clash TCG - Home')

@section('content')
<!-- Hero Section -->
<div class="hero">
    <div class="hero-content">
        <h1>{{ $gameInfo['title'] }}</h1>
        <p>{{ $gameInfo['tagline'] }}</p>
        <a href="#new-release" class="btn">View New Release</a>
        <a href="/cards" class="btn btn-secondary">Explore Cards</a>
    </div>
</div>

<!-- New Release Section -->
<section id="new-release">
    <h2 class="section-title">🎉 Latest Expansion</h2>
    <div class="release-banner">
        <div class="release-info">
            <h2>{{ $newRelease['name'] }}</h2>
            <p class="release-date">📅 {{ $newRelease['releaseDate'] }}</p>
            <p>{{ $newRelease['description'] }}</p>
            <ul class="features-list">
                @foreach($newRelease['features'] as $feature)
                    <li>{{ $feature }}</li>
                @endforeach
            </ul>
            <a href="/cards" class="btn" style="margin-top: 2rem;">Learn More</a>
        </div>
        <img src="{{ $newRelease['image'] }}" alt="{{ $newRelease['name'] }}">
    </div>
</section>

<!-- Featured Cards Section -->
<section>
    <h2 class="section-title">⚔️ Featured Cards</h2>
    <div class="cards-grid">
        @foreach($featuredCards as $card)
            <div class="card">
                <img src="{{ $card['image'] }}" alt="{{ $card['name'] }}">
                <div class="card-info">
                    <h3 class="card-name">{{ $card['name'] }}</h3>
                    <p class="card-type">{{ $card['type'] }}</p>
                    <span class="rarity {{ strtolower($card['rarity']) }}">{{ $card['rarity'] }}</span>
                    <div class="card-stats">
                        <span class="stat">💰 {{ $card['cost'] }}</span>
                        <span class="stat">⚔️ {{ $card['attack'] }}</span>
                        <span class="stat">❤️ {{ $card['health'] }}</span>
                    </div>
                    <p>{{ $card['description'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- How to Play Section -->
<section>
    <h2 class="section-title">📖 How to Play</h2>
    <div class="how-to-play">
        <div class="steps">
            @foreach($gameInfo['howToPlay'] as $index => $step)
                <div class="step">
                    <div class="step-number">{{ $index + 1 }}</div>
                    <p>{{ $step }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Card Types Section -->
<section>
    <h2 class="section-title">🎴 Card Types</h2>
    <div class="card-types">
        @foreach($gameInfo['cardTypes'] as $type)
            <div class="card-type-item">
                <div class="card-type-icon">{{ $type['icon'] }}</div>
                <h3>{{ $type['name'] }}</h3>
                <p>{{ $type['description'] }}</p>
            </div>
        @endforeach
    </div>
</section>
@endsection
