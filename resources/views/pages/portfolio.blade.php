@extends('layouts.app')

@section('title', 'Portfolio - ALECYA')

@section('content')

<section class="portfolio-page">

    <div class="portfolio-heading">
        <p class="eyebrow">PORTOFOLIO ALECYA</p>
        <h1>Kumpulan <span>Hasil Karya</span></h1>
        <p>
            Jelajahi berbagai hasil karya desain kreatif ALECYA.
        </p>
    </div>

    @forelse($items->groupBy('title') as $title => $works)

        <section class="portfolio-group">

            <h2 class="portfolio-group-title">
                {{ $title }}
            </h2>

            <div class="portfolio-frame">

                <div class="portfolio-photos">

                    @foreach($works as $item)

                        @if($item->image)
                            <div class="portfolio-photo">
                                <img
                                    src="{{ asset('storage/'.$item->image) }}"
                                    alt="{{ $item->title }}"
                                >
                            </div>
                        @endif

                    @endforeach

                </div>

            </div>

        </section>

    @empty

        <p class="portfolio-empty">
            Belum ada hasil karya yang tersedia.
        </p>

    @endforelse

</section>

@endsection
