@extends('layouts.user')

@section('title', '«'.$category['category_name'].'» kategoriya')

@section('heading', '«'.$category['category_name'].'» KATEGORIYA')

@section('content')

    <div class="container pt-4">
        @include('frontend.book_tabs')
        @forelse($terms as $term)
            <a class="column mt-1 mb-1 px-4" href="{{ url('/term/' . $term->id) }}">
                <div class="text-black">
                    <div class="fw-bold d-inline-block">
                        {{ $term->term_qq }}
                    </div>
                    <i>
                        [{{ $term->term_en }}, {{ $term->term_ru }}]
                    </i>
                </div>
                <div class="small text-secondary">
                    {{ $term->views }} márte oqılǵan
                </div>
            </a>
        @empty
            <p class="text-center text-secondary">Maǵlıwmat tabılmadı</p>
        @endforelse
        {{ $terms->links('frontend.pagination') }}
    </div>

@endsection
