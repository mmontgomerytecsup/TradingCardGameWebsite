@extends('tgc.layout')

@section('title', 'About - Realm Clash TCG')

@section('content')
<div class="hero" style="min-height: 50vh; padding-top: 8rem;">
    <div class="hero-content">
        <h1>About Realm Clash</h1>
        <p>The ultimate trading card game experience</p>
    </div>
</div>

<section>
    <h2 class="section-title">🎮 Our Story</h2>
    <div class="how-to-play">
        <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 2rem;">
            Realm Clash TCG is a strategic trading card game where players battle across multiple dimensions, 
            summoning legendary creatures and casting powerful spells to dominate the battlefield. 
            Built on years of game design expertise, Realm Clash combines deep strategy with accessible gameplay.
        </p>
        <p style="font-size: 1.1rem; line-height: 1.8;">
            Our mission is to create an engaging competitive experience that rewards skill, creativity, and 
            strategic thinking. Whether you're a casual player or a tournament competitor, Realm Clash offers 
            endless possibilities for deck building and tactical gameplay.
        </p>
    </div>
</section>

<section>
    <h2 class="section-title">✨ Game Features</h2>
    <div class="card-types">
        <div class="card-type-item">
            <div class="card-type-icon">🏆</div>
            <h3>Competitive Play</h3>
            <p>Ranked ladder system and official tournaments</p>
        </div>
        <div class="card-type-item">
            <div class="card-type-icon">🎨</div>
            <h3>Stunning Artwork</h3>
            <p>Beautiful cards illustrated by world-class artists</p>
        </div>
        <div class="card-type-item">
            <div class="card-type-icon">🔄</div>
            <h3>Regular Updates</h3>
            <p>New expansions and balance patches every season</p>
        </div>
        <div class="card-type-item">
            <div class="card-type-icon">🌍</div>
            <h3>Global Community</h3>
            <p>Players from around the world competing together</p>
        </div>
    </div>
</section>

<section>
    <h2 class="section-title">📊 Game Statistics</h2>
    <div class="how-to-play">
        <div class="steps">
            <div class="step">
                <div class="step-number" style="background: var(--accent);">500+</div>
                <h3>Total Cards</h3>
                <p>Unique cards across all sets</p>
            </div>
            <div class="step">
                <div class="step-number" style="background: var(--accent);">12</div>
                <h3>Expansions</h3>
                <p>Major releases since launch</p>
            </div>
            <div class="step">
                <div class="step-number" style="background: var(--accent);">1M+</div>
                <h3>Active Players</h3>
                <p>Worldwide community</p>
            </div>
            <div class="step">
                <div class="step-number" style="background: var(--accent);">50K+</div>
                <h3>Tournaments</h3>
                <p>Events held annually</p>
            </div>
        </div>
    </div>
</section>

<section>
    <h2 class="section-title">👥 Meet the Team</h2>
    <div class="cards-grid">
        <div class="card">
            <div style="background: linear-gradient(135deg, var(--secondary), var(--dark)); height: 200px; display: flex; align-items: center; justify-content: center;">
                <span style="font-size: 4rem;">👨‍💼</span>
            </div>
            <div class="card-info">
                <h3 class="card-name">Game Design Lead</h3>
                <p class="card-type">10+ years experience</p>
                <p>Former designer at major TCG studios</p>
            </div>
        </div>
        <div class="card">
            <div style="background: linear-gradient(135deg, var(--secondary), var(--dark)); height: 200px; display: flex; align-items: center; justify-content: center;">
                <span style="font-size: 4rem;">🎨</span>
            </div>
            <div class="card-info">
                <h3 class="card-name">Art Director</h3>
                <p class="card-type">Award-winning artist</p>
                <p>Created iconic fantasy artwork</p>
            </div>
        </div>
        <div class="card">
            <div style="background: linear-gradient(135deg, var(--secondary), var(--dark)); height: 200px; display: flex; align-items: center; justify-content: center;">
                <span style="font-size: 4rem;">⚙️</span>
            </div>
            <div class="card-info">
                <h3 class="card-name">Lead Developer</h3>
                <p class="card-type">Full-stack expert</p>
                <p>Building the future of digital TCGs</p>
            </div>
        </div>
    </div>
</section>

<section>
    <h2 class="section-title">📬 Contact Us</h2>
    <div class="how-to-play">
        <p style="text-align: center; font-size: 1.2rem; margin-bottom: 2rem;">
            Have questions or feedback? We'd love to hear from you!
        </p>
        <div style="text-align: center;">
            <a href="#" class="btn">Send Message</a>
            <a href="#" class="btn btn-secondary">Join Discord</a>
        </div>
    </div>
</section>
@endsection
