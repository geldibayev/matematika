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
        @foreach($data as $cat=>$item)
            <div class="card mb-2">
                <div class="card-header">
                    {{ $cat }}
                </div>
                <div class="card-body">
                    <ul class="row">
                        @foreach($item as $val)
                            <li class="col-4">
                                <a class="border rounded px-2 py-1 d-inline-block mb-1" href="{{ url('/term/' . $val['id']) }}">
                                    {{ $val['term_qq'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </div>

@endsection
