@extends('layouts.user')

@section('content')

    <div class="video pb-2 pt-5">
        <div class="container">
            <div class="section-heading text-center">
                <h2 class="text-dark" style="text-transform: uppercase">
                    Terminler
                </h2>
            </div>
        </div>
    </div>

    <div class="container pt-4">
        @include('frontend.book_tabs')
        @foreach($categories as $category)
            <div class="card border-0 h4 fw-bold">
                {{ $category->category_name }}
            </div>
            <div class="card mb-3"
                 style="border: 0; border-left: 2px solid #ddd; border-radius: 0; padding-left: .8em">
                <ul style="margin-right: 2em">
                    @foreach($category->terms->sortBy(fn ($term) => $term->sortKey(), SORT_STRING) as $term)
                        <li style="list-style: disc;" class="mb-2">
                            <a href="{{ url('/term/' . $term->id) }}">
                                <div class="d-inline-block fw-bold">
                                    {{ $term->term_qq }}
                                </div>
                                <div class="fst-italic d-inline-block small">
                                    [{{ $term->term_en }}, {{ $term->term_ru }}]
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>

@endsection
