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
                <div class="text-black">
                    <div class="fw-bold d-inline-block">
                        {{ $term->term_qq }}
                    </div>
                    <i>
                        [{{ $term->term_en }}, {{ $term->term_ru }}]
                    </i>
                </div>
                <div class="small" style="text-align: justify">
                    {{ date('d.m.Y H:i', strtotime($term->created_at)) }},
                    {{ $term->views }} márte oqılǵan
                </div>
            </a>
        @endforeach
        {{ $terms->links('frontend.pagination') }}
    </div>

@endsection
