@extends('layouts.user')

@section('title', 'Terminler')

@section('heading', 'TERMINLER')

@section('content')

    <div class="container pt-4">
        @include('frontend.book_tabs')
        <nav class="letter-bar mb-3" aria-label="Háripler">
            @foreach($categories as $category)
                <a href="#letter-{{ $category->id }}">{{ $category->category_name }}</a>
            @endforeach
        </nav>
        @foreach($categories as $category)
            <div class="card border-0 h4 fw-bold letter-heading" id="letter-{{ $category->id }}">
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
