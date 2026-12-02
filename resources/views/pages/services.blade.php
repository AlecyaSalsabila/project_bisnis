@extends('layouts.app')

@section('content')

<section class="services-heading">

    <p class="eyebrow">LAYANAN ALECYA CREATIVE DESIGN STUDIO</p>

    <h1>
        Desain Kreatif untuk
        <span>Merek yang Lebih Berarti.</span>
    </h1>

    <p>
        Kami menghadirkan berbagai layanan desain grafis
        untuk membantu bisnis dan merek membangun identitas
        visual yang menarik, profesional, dan berkarakter.
    </p>

    <a href="#paket" class="button">
        Lihat Pilihan Paket ↓
    </a>

</section>

<section class="service-overview">

    <div class="service-overview-title">
        <p class="eyebrow">APA YANG KAMI TAWARKAN</p>
        <h2>Layanan Desain Kami</h2>
    </div>

    <div class="service-overview-grid">

        <article>
            <span>01</span>
            <h3>Desain Identitas Merek</h3>
            <p>
                Pembuatan logo dan identitas visual
                yang mencerminkan karakter bisnis.
            </p>
        </article>

        <article>
            <span>02</span>
            <h3>Desain Promosi</h3>
            <p>
                Poster, banner, dan flyer untuk
                kebutuhan promosi maupun acara.
            </p>
        </article>

        <article>
            <span>03</span>
            <h3>Desain Media Sosial</h3>
            <p>
                Konten visual menarik untuk
                memperkuat tampilan media sosial.
            </p>
        </article>

    </div>

</section>

<section class="pricing-section" id="paket">

    <div class="pricing-heading">

        <p class="eyebrow">PILIHAN PAKET</p>

        <h2>Temukan Paket yang Tepat</h2>

        <p>
            Pilih layanan sesuai kebutuhan dan anggaran
            bisnis Anda.
        </p>

    </div>


    <div class="pricing-grid">

        @forelse($packages as $package)

            <article class="pricing-card
                {{ $package->is_popular ? 'featured-package' : '' }}">

                @if($package->is_popular)
                    <div class="popular-label">
                        PALING DIMINATI
                    </div>
                @endif

                <div class="pricing-card-content">

                    <p class="package-label">PAKET DESAIN</p>

                    <h3>{{ $package->name }}</h3>

                    <p class="package-description">
                        {{ $package->description }}
                    </p>

                    <div class="package-price">
                        <span>Mulai dari</span>

                        <h2>
                            Rp{{ number_format($package->price, 0, ',', '.') }}
                        </h2>
                    </div>

                    <div class="package-divider"></div>

                    <p class="feature-heading">
                        Fasilitas yang Didapatkan
                    </p>

                    <ul class="package-features">

                        @foreach($package->features ?? [] as $feature)

                            <li>
                                <span>✓</span>
                                {{ $feature }}
                            </li>

                        @endforeach

                    </ul>

                    <div class="package-duration">
                        <span>Estimasi pengerjaan</span>
                        <strong>{{ $package->duration ?? 'Menyesuaikan' }}</strong>
                    </div>

                    <a
                        href="{{ route('order.create', ['package' => $package->name]) }}"
                        class="package-button"
                    >
                        Pilih Paket ↗
                    </a>

                </div>

            </article>

        @empty

            <div class="pricing-empty">
                <h3>Paket Belum Tersedia</h3>
                <p>
                    Informasi paket layanan akan segera ditampilkan.
                </p>
            </div>

        @endforelse

    </div>

</section>


<section class="service-note">

    <div>
        <p class="eyebrow">PESANAN KHUSUS</p>

        <h2>Punya Kebutuhan Desain yang Berbeda?</h2>

        <p>
            Tidak menemukan paket yang sesuai?
            Anda dapat mengajukan permintaan desain khusus
                sesuai kebutuhan dan konsep yang diinginkan.
        </p>
    </div>

    <a href="{{ route('order.create') }}" class="button">
        Konsultasi dan Pesan ↗
    </a>

</section>


@endsection