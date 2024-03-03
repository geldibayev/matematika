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
                <div class="small" style="margin-left: .7em">
                    <div>
                        <img
                            src="{{ asset('/frontend/assets/flag/en.png') }}"
                            width="18"
                            height="18"
                            alt="English"
                            class="me-1"
                            style="width: 24px; object-fit: contain; object-position: left"
                        />
                        {{ $term->term_en }}
                    </div>
                    <div>
                        <img
                            src="{{ asset('/frontend/assets/flag/ru.png') }}"
                            width="18"
                            height="18"
                            alt="Русский"
                            class="me-1"
                            style="width: 24px; object-fit: contain; object-position: left"
                        />
                        {{ $term->term_ru }}
                    </div>
                </div>
            </a>
        @endforeach
        {{ $terms->links() }}
    </div>

@endsection
