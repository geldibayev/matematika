@extends('layouts.user')

@section('content')

    <div class="video pb-2 pt-5">
        <div class="container">
            <div class="section-heading text-center">
                <h2 class="text-dark" style="text-transform: uppercase">
                    «{{ $category['category_name'] }}» kategoriya
                </h2>
            </div>
        </div>
    </div>

    <div class="container pt-4">
        @foreach($terms as $term)
            <a class="column mt-1 mb-1 px-4" href="{{ url('/term/' . $term->id) }}">
                <div class="fw-bold">{{ $term->term_qq }}</div>
                <div class="small">{{ $term->term_en }}</div>
                <div class="small">{{ $term->term_ru }}</div>
            </a>
        @endforeach
    </div>

@endsection
