@extends('layouts.app')

@section('content')

<section class="about-hero">
    <div class="about-hero-content">
        <p class="about-label">TENTANG ALECYA CREATIVE</p>
        <h1>Mengubah Ide Menjadi Karya Visual yang Bermakna.</h1>
        <p>
            ALECYA CREATIVE adalah studio desain kreatif yang membantu
            mewujudkan ide melalui desain visual yang menarik,
            kreatif, dan memiliki karakter.
        </p>
        <a href="#kontak" class="about-button">Hubungi Kami</a>
    </div>
</section>

<section class="about-profile">
    <div class="about-profile-text">
        <p class="about-label">SIAPA KAMI?</p>
        <h2>Mengenal Lebih Dekat ALECYA CREATIVE</h2>
        <p>
            Kami percaya bahwa setiap ide memiliki cerita.
            Melalui desain yang tepat, sebuah ide dapat
            disampaikan dengan lebih menarik dan mudah diingat.
        </p>
        <p>
            ALECYA CREATIVE hadir untuk menyediakan solusi desain
            kreatif, mulai dari identitas merek hingga
            kebutuhan desain digital.
        </p>
    </div>

    <div class="about-profile-card">
        <span>CREATIVE DESIGN STUDIO</span>
        <h3>ALECYA CREATIVE</h3>
        <p>Kreativitas dalam Setiap Karya.</p>
    </div>
</section>

<section class="about-values">
    <div class="about-heading">
        <p class="about-label">NILAI KAMI</p>
        <h2>Apa yang Menjadi Prioritas Kami?</h2>
    </div>

    <div class="about-values-grid">
        <div class="about-value-card">
            <h3>01. Kreativitas</h3>
            <p>Menghadirkan ide dan konsep desain yang unik.</p>
        </div>

        <div class="about-value-card">
            <h3>02. Kualitas</h3>
            <p>Memperhatikan setiap detail dalam proses desain.</p>
        </div>

        <div class="about-value-card">
            <h3>03. Komunikasi</h3>
            <p>Memahami kebutuhan klien melalui komunikasi yang baik.</p>
        </div>
    </div>
</section>

<section class="about-contact" id="kontak">
    <div>
        <p class="about-label">MARI TERHUBUNG</p>
        <h2>Punya Ide yang Ingin Diwujudkan?</h2>
        <p>
            Ceritakan kebutuhan desain Anda kepada kami.
            Kami siap membantu mewujudkan ide kreatif Anda.
        </p>
    </div>

    <div class="about-contact-info">
        <p><strong>Email</strong></p>
        <p>alecyasalsabila163@gmail.com</p>

        <p><strong>WhatsApp</strong></p>
        <p>08128338977</p>

        <a href="{{ route('order.create') }}" class="about-button">
            Mulai Pemesanan
        </a>
    </div>
</section>

@endsection
