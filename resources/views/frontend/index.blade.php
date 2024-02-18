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
                <a class="column" href="{{ url('/category/' . $item['id']) }}">{{ $item['category_name'] }}</a>
            @endforeach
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
