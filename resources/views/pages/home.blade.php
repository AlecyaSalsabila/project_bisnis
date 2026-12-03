@extends('layouts.app')

@section('title', 'Home - ALECYA')

@section('content')

<style>
    .home-hero {
        position: relative;
        overflow: hidden;
        padding: 100px 7%;
        background: linear-gradient(125deg, #dff8ff 0%, #91dcf7 48%, #ffffff 100%);
        display: grid;
        grid-template-columns: 1.1fr .9fr;
        align-items: center;
        gap: 55px;
        min-height: 570px;
    }

    .home-hero::before,
    .home-hero::after {
        content: "";
        position: absolute;
        pointer-events: none;
        background: rgba(255,255,255,.28);
        transform: rotate(-28deg);
    }

    .home-hero::before {
        width: 430px;
        height: 650px;
        right: 30%;
        top: -250px;
    }

    .home-hero::after {
        width: 300px;
        height: 500px;
        right: -80px;
        bottom: -280px;
    }

    .hero-content,
    .hero-image {
        position: relative;
        z-index: 1;
    }

    .hero-content {
        max-width: 620px;
    }

    .home-hero .eyebrow,
    .home-section .eyebrow {
        color: #287fa8;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 3px;
        margin-bottom: 20px;
    }

    .home-hero h1 {
        font-size: clamp(40px, 5.2vw, 68px);
        line-height: 1.08;
        letter-spacing: -2.5px;
        color: #173b50;
        margin: 0 0 24px;
        font-weight: 800;
    }

    .home-hero h1 span {
        display: block;
        color: #248dbd;
    }

    .home-hero .hero-description {
        color: #456477;
        font-size: 16px;
        line-height: 1.9;
        max-width: 510px;
        margin-bottom: 30px;
    }

    .home-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 14px 25px;
        border-radius: 8px;
        background: #258fbd;
        color: white;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        transition: .25s;
    }

    .home-button:hover {
        background: #176f99;
        color: white;
        transform: translateY(-3px);
    }

    .hero-image img {
        width: 100%;
        max-height: 390px;
        object-fit: cover;
        border-radius: 18px;
        box-shadow: 0 25px 60px rgba(33, 110, 145, .18);
    }

    .home-section {
        padding: 90px 7%;
        background: #fff;
    }

    .home-section-heading {
        margin-bottom: 35px;
    }

    .home-section-heading h2 {
        font-size: clamp(28px, 4vw, 42px);
        color: #173b50;
        letter-spacing: -1px;
        margin: 0 0 12px;
    }

    .home-section-heading p {
        color: #69808e;
        line-height: 1.8;
        margin: 0;
    }

    .home-service-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .home-service-card {
        padding: 32px;
        border: 1px solid #dceff6;
        border-radius: 14px;
        background: linear-gradient(145deg, #fff, #f0fbff);
        transition: .3s;
    }

    .home-service-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(43, 132, 169, .10);
    }

    .home-service-number {
        color: #55afd4;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 2px;
        margin-bottom: 22px;
    }

    .home-service-card h3 {
        color: #173b50;
        font-size: 21px;
        margin-bottom: 12px;
    }

    .home-service-card p {
        color: #6a7e89;
        line-height: 1.8;
        margin: 0;
    }

    .home-works {
        background: linear-gradient(135deg, #e8faff 0%, #b4e9fa 50%, #fff 100%);
        padding: 90px 7%;
        overflow: hidden;
    }

    .works-heading {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 20px;
        margin-bottom: 32px;
    }

    .works-heading h2 {
        color: #173b50;
        font-size: clamp(28px, 4vw, 42px);
        margin: 0 0 10px;
    }

    .works-heading p {
        color: #587687;
        margin: 0;
    }

    .works-controls {
        display: flex;
        gap: 10px;
        flex-shrink: 0;
    }

    .works-arrow {
        width: 44px;
        height: 44px;
        border: 1px solid #b7dfef;
        border-radius: 50%;
        background: white;
        color: #247fa7;
        font-size: 20px;
        cursor: pointer;
        transition: .2s;
    }

    .works-arrow:hover {
        background: #258fbd;
        color: white;
    }

    .works-slider {
        display: flex;
        gap: 22px;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        padding: 5px 2px 22px;
        scrollbar-width: thin;
        scrollbar-color: #70c3e2 transparent;
    }

    .works-slider::-webkit-scrollbar {
        height: 6px;
    }

    .works-slider::-webkit-scrollbar-thumb {
        background: #70c3e2;
        border-radius: 10px;
    }

    .home-work-card {
        flex: 0 0 calc(25% - 17px);
        min-width: 230px;
        overflow: hidden;
        border-radius: 14px;
        background: white;
        scroll-snap-align: start;
        box-shadow: 0 10px 30px rgba(35, 112, 146, .10);
    }

    .home-work-card img {
        width: 100%;
        height: 220px;
        display: block;
        object-fit: cover;
        transition: transform .4s;
    }

    .home-work-card:hover img {
        transform: scale(1.04);
    }

    .home-work-card .work-info {
        padding: 19px;
    }

    .home-work-card h3 {
        color: #173b50;
        font-size: 17px;
        margin: 0 0 8px;
    }

    .home-work-card p {
        color: #718692;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
    }

    .home-work-placeholder {
        height: 220px;
        display: grid;
        place-items: center;
        background: #dff5fc;
        color: #287fa8;
        font-weight: 700;
    }

    .view-all-card {
        flex: 0 0 calc(25% - 17px);
        min-width: 230px;
        min-height: 300px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 25px;
        border: 1px solid rgba(255,255,255,.9);
        border-radius: 14px;
        background: rgba(255,255,255,.72);
        color: #247fa7;
        text-decoration: none;
        scroll-snap-align: start;
        transition: .3s;
    }

    .view-all-card:hover {
        background: white;
        color: #176f99;
        transform: translateY(-5px);
    }

    .view-all-icon {
        width: 58px;
        height: 58px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #dff5fc;
        font-size: 27px;
        margin-bottom: 20px;
    }

    .view-all-card h3 {
        font-size: 21px;
        margin: 0 0 9px;
    }

    .view-all-card p {
        font-size: 13px;
        color: #69808e;
        line-height: 1.7;
        margin: 0;
    }

    .home-cta {
        padding: 85px 7%;
        text-align: center;
        background: linear-gradient(120deg, #dff8ff, #a7e3f8, #fff);
    }

    .home-cta h2 {
        color: #173b50;
        font-size: clamp(27px, 4vw, 40px);
        margin: 0 0 15px;
    }

    .home-cta p {
        color: #587687;
        line-height: 1.8;
        max-width: 600px;
        margin: 0 auto 25px;
    }

    @media(max-width: 900px) {
        .home-hero {
            grid-template-columns: 1fr;
            padding: 75px 6%;
        }

        .hero-image img {
            max-height: 350px;
        }

        .home-service-grid {
            grid-template-columns: 1fr 1fr;
        }

        .home-work-card,
        .view-all-card {
            flex-basis: 42%;
        }
    }

    @media(max-width: 600px) {
        .home-hero {
            padding: 65px 22px;
            gap: 35px;
            min-height: auto;
        }

        .home-hero h1 {
            font-size: 42px;
        }

        .home-section,
        .home-works {
            padding: 65px 22px;
        }

        .home-service-grid {
            grid-template-columns: 1fr;
        }

        .works-heading {
            align-items: flex-start;
        }

        .works-controls {
            display: none;
        }

        .home-work-card,
        .view-all-card {
            flex-basis: 82%;
            min-width: 0;
        }

        .home-cta {
            padding: 65px 22px;
        }
    }
</style>

<section class="home-hero">
    <div class="hero-content">
        <p class="eyebrow">STUDIO DESAIN ALECYA CREATIVE</p>

        <h1>
            Jadikan Merek Anda
            <span>Sulit Untuk Diabaikan.</span>
        </h1>

        <p class="hero-description">
            Kami menyediakan jasa desain grafis kreatif
            untuk membantu bisnis dan merek tampil lebih
            menarik, profesional, dan memiliki karakter.
        </p>

        <a href="{{ route('order.create') }}" class="home-button">
            Pesan Sekarang ↗
        </a>
    </div>

    <div class="hero-image">
        <img
            src="{{ asset('images/hero-banner.jpg') }}"
            alt="Studio Desain ALECYA"
        >
    </div>
</section>

<section class="home-section">
    <div class="home-section-heading">
        <p class="eyebrow">LAYANAN KAMI</p>
        <h2>Apa yang Bisa Kami Kerjakan?</h2>
        <p>Solusi visual kreatif untuk membantu merek tampil lebih berkarakter.</p>
    </div>

    <div class="home-service-grid">
        <article class="home-service-card">
            <div class="home-service-number">01 / BRANDING</div>
            <h3>Desain Logo</h3>
            <p>
                Membuat identitas visual yang unik dan
                berkarakter untuk memperkuat citra merek Anda.
            </p>
        </article>

        <article class="home-service-card">
            <div class="home-service-number">02 / PROMOTION</div>
            <h3>Desain Poster</h3>
            <p>
                Membuat desain poster kreatif untuk kebutuhan
                promosi, acara, maupun informasi.
            </p>
        </article>

        <article class="home-service-card">
            <div class="home-service-number">03 / DIGITAL</div>
            <h3>Desain Media Sosial</h3>
            <p>
                Membuat konten visual menarik untuk membantu
                bisnis Anda tampil lebih profesional di media sosial.
            </p>
        </article>
    </div>
</section>

<section class="home-works">
    <div class="works-heading">
        <div>
            <p class="eyebrow">HASIL KARYA KAMI</p>
            <h2>Beberapa Karya Pilihan</h2>
            <p>Jelajahi beberapa karya desain pilihan ALECYA.</p>
        </div>

        <div class="works-controls">
            <button type="button" class="works-arrow"
                onclick="document.getElementById('worksSlider').scrollBy({left:-320,behavior:'smooth'})"
                aria-label="Geser ke kiri">‹</button>

            <button type="button" class="works-arrow"
                onclick="document.getElementById('worksSlider').scrollBy({left:320,behavior:'smooth'})"
                aria-label="Geser ke kanan">›</button>
        </div>
    </div>

    <div class="works-slider" id="worksSlider">
        @forelse($featured as $item)
            <article class="home-work-card">
                @if($item->image)
                    <img src="{{ asset('images/'.basename($item->image)) }}"
                         alt="{{ $item->title }}">
                @else
                    <div class="home-work-placeholder">
                        {{ $item->category }}
                    </div>
                @endif

                <div class="work-info">
                    <h3>{{ $item->title }}</h3>
                    <p>{{ $item->description }}</p>
                </div>
            </article>
        @empty
            <p>Belum ada hasil karya yang tersedia.</p>
        @endforelse

        <a href="{{ route('portfolio') }}" class="view-all-card">
            <div class="view-all-icon">↗</div>
            <h3>View All Projects</h3>
            <p>Lihat seluruh hasil karya dan eksplorasi desain ALECYA.</p>
        </a>
    </div>
</section>

<section class="home-cta">
    <h2>Siap Mewujudkan Ide Kreatif Anda?</h2>
    <p>
        Mari ciptakan desain yang menarik dan sesuai
        dengan karakter bisnis Anda bersama kami.
    </p>

    <a href="{{ route('order.create') }}" class="home-button">
        Mulai Pemesanan ↗
    </a>
</section>

@endsection
