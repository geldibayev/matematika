@extends('layouts.user')

@section('content')

    <div class="video pb-2 pt-5">
        <div class="container">
            <div class="section-heading text-center">
                <h2 class="text-dark" style="text-transform: uppercase">
                    Sózler dizimi
                </h2>
            </div>
        </div>
    </div>

    <div class="container pt-4">
        @foreach($categories as $category)
            <div class="card border-0 h4 fw-bold">
                {{ $category->category_name }}
            </div>
            <div class="card mb-3" style="border: 0; border-left: 2px solid #ddd; border-radius: 0; padding-left: .8em">
                <ul style="margin-right: 2em">
                    @foreach($category->terms as $term)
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
        {{--@foreach($data as $cat=>$item)
            <div class="card mb-2">
                <div class="card-header fw-bold h4">
                    {{ $cat }} kategoriya
                </div>
                <div class="card-body">
                    <ul class="row p-0 m-0">
                        @foreach($item as $val)
                            <li class="col-md-4">
                                <a class="border rounded px-2 py-1 d-block mb-1"
                                   href="{{ url('/term/' . $val['id']) }}">
                                    <div class="fw-bold">
                                        {{ $val['term_qq'] }}
                                    </div>
                                    <div class="small">
                                        <div>
                                            <img
                                                src="{{ asset('/frontend/assets/flag/en.png') }}"
                                                width="18"
                                                height="18"
                                                alt="English"
                                                class="me-1"
                                                style="width: 24px; object-fit: contain; object-position: left"
                                            />
                                            {{ $val['term_en'] }}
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
                                            {{ $val['term_ru'] }}
                                        </div>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach--}}
    </div>

@endsection
