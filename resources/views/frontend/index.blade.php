@extends('layouts.user')

@section('heading', 'MATHLEXICON')

@section('content')

    <div class="container">
        <div class="column-container">
            @foreach($categories as $item)
                <a class="column text-black fw-bold border"
                   href="{{ url('/category/' . $item['id']) }}">{{ $item['category_name'] }}</a>
            @endforeach
        </div>

        <div class="my-5 h3 text-center fw-bold">
            EŃ KÓP OQÍLǴANLAR
        </div>
        @foreach($more as $item)
            <a class="card mb-2" style="border: 1px solid #eee" href="{{ url('/term/' . $item->id) }}">
                <div class="card-body">
                    <div class="fw-bold text-black">
                        {{ $item->term_qq }}
                        <small>[{{ $item->term_en }}, {{ $item->term_ru }}]</small>
                    </div>
                    <div class="small text-secondary">
                        oqıldı: {{ $item->views }}
                    </div>
                </div>
            </a>
        @endforeach

        <div class="fun-facts">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="wrapper">
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="counter">
                                        <h2 class="timer count-title count-number" data-to="{{ $counter['users'] }}"
                                            data-speed="1000"></h2>
                                        <p class="count-text mt-2">Paydalanıwshılar</p>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="counter">
                                        <h2 class="timer count-title count-number" data-to="{{ $counter['terms'] }}"
                                            data-speed="1000"></h2>
                                        <p class="count-text mt-2">Terminler</p>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="counter">
                                        <h2 class="timer count-title count-number" data-to="{{ $counter['comments'] }}"
                                            data-speed="1000"></h2>
                                        <p class="count-text mt-2">Pikirler</p>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="counter">
                                        <h2 class="timer count-title count-number" data-to="{{ $counter['views'] }}"
                                            data-speed="1000">
                                            {{ $counter['views'] }}</h2>
                                        <p class="count-text mt-2">Jámi kórildi</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
