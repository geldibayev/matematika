@extends('layouts.user')

@section('content')

    <div class="video pb-2 pt-5">
        <div class="container">
            <div class="section-heading text-center">
                <h2 class="text-dark">
                    MATHLEXICON
                </h2>
                <div class="row">
                    <div class="col-md-3"></div>
                    <div class="col-md-6">
                        Platforma 2023-jıldıń 1-aprel sánesinde Berdaq atındaǵı Qaraqalpaq mámleketlik
                        universiteti Matematika fakulteti, Funkcionallıq analiz, algebra hám geometriya
                        kafedrası baslıǵı, docent Tuwelbay Kurbanbaev baslaması menen «IZ-2020082938 –
                        Matematika fanidan Qoraqalpoq tilidagi izohli lug‘at va uning onlayn-paltformasini
                        yaratish» atamasındaǵı innovaciyalıq
                        joybarǵa tiykar salınıwı menen qát kóterip kelmekte.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-3">
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="searchInput" placeholder="Qanday termin izleymiz?">
            <label for="searchInput">Qanday termin izleymiz?</label>
        </div>
        <ul style="position: absolute;" class="card w-75" id="searchResults"></ul>
    </div>

    <div class="container">
        <div class="column-container">
            @foreach($categories as $item)
                <a class="column text-black fw-bold" href="{{ url('/category/' . $item['id']) }}">{{ $item['category_name'] }}</a>
            @endforeach
        </div>

        <div class="my-5 h4 text-center">
            EŃ KÓP OQÍLǴANLAR
        </div>
        {{--@foreach($more as $item)
            <a class="card mb-2 shadow-sm" href="{{ url('/term/' . $item->id) }}">
                <div class="card-body">
                    <div class="fw-bold">
                        {{ $item->term_qq }}
                    </div>
                    <div class="mx-3 small">
                        <div>
                            <img
                                src="{{ asset('/frontend/assets/flag/ru.png') }}"
                                width="18"
                                height="18"
                                alt="Русский"
                                class="me-1"
                                style="width: 24px; object-fit: contain; object-position: left"
                            />
                            {{ $item->term_ru }}
                        </div>
                        <div>
                            <img
                                src="{{ asset('/frontend/assets/flag/en.png') }}"
                                width="18"
                                height="18"
                                alt="English"
                                class="me-1"
                                style="width: 24px; object-fit: contain; object-position: left"
                            />
                            {{ $item->term_en }}
                        </div>
                    </div>
                    <div class="small">
                        <i class="far fa-eye me-1"></i>
                        oqıldı: {{ $item->views }}
                    </div>
                </div>
            </a>
        @endforeach--}}

        <div class="fun-facts">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="wrapper">
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="counter">
                                        <h2 class="timer count-title count-number" data-to="{{ $counter['users'] }}"
                                            data-speed="1000">{{ $counter['users'] }}</h2>
                                        <p class="count-text ">Paydalanıwshılar</p>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="counter">
                                        <h2 class="timer count-title count-number" data-to="{{ $counter['terms'] }}"
                                            data-speed="1000">
                                            {{ $counter['terms'] }}</h2>
                                        <p class="count-text ">Terminler</p>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="counter">
                                        <h2 class="timer count-title count-number" data-to="{{ $counter['comments'] }}"
                                            data-speed="1000">
                                            {{ $counter['comments'] }}</h2>
                                        <p class="count-text ">Pikirler</p>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="counter">
                                        <h2 class="timer count-title count-number" data-to="{{ $counter['views'] }}"
                                            data-speed="1000">
                                            {{ $counter['views'] }}</h2>
                                        <p class="count-text ">Jámi kórildi</p>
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

@section('script')
    <script>
        $(document).ready(function () {
            let data = {!! $term_array !!};
            $("#searchResults").hide();

            function performSearch(query) {
                if (query.length >= 3) {
                    var results = data.filter(function (item) {
                        return item.karakalpak.toLowerCase().includes(query.toLowerCase());
                    });
                    $("#searchResults").show();
                    displayResults(results);
                } else {
                    var searchResultsContainer = $("#searchResults");
                    searchResultsContainer.empty().hide();
                }
            }

            function displayResults(results) {
                var searchResultsContainer = $("#searchResults");
                searchResultsContainer.empty();
                results.forEach(function (result) {
                    searchResultsContainer
                        .append('<li class="py-2"><a href="{{ url('/term') }}/' + result.id + '">' + result.karakalpak + '</a></li>');
                });
            }

            $("#searchInput").on("keyup", function () {
                var query = $(this).val();
                performSearch(query);
            });
        });
    </script>
@endsection
