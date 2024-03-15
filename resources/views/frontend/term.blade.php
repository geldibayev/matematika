@extends('layouts.user')

@section('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/KaTeX/0.16.9/katex.min.css"
          integrity="sha512-fHwaWebuwA7NSF5Qg/af4UeDx9XqUpYpOGgubo3yWu+b2IQR4UeQwbb42Ti7gVAjNtVoI/I9TEoYeu9omwcC6g=="
          crossOrigin="anonymous"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/KaTeX/0.16.9/katex.min.js"
            integrity="sha512-LQNxIMR5rXv7o+b1l8+N1EZMfhG7iFZ9HhnbJkTp4zjNr5Wvst75AqUeFDxeRUa7l5vEDyUiAip//r+EFLLCyA=="
            crossOrigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/KaTeX/0.16.9/contrib/auto-render.min.js"
            integrity="sha512-iWiuBS5nt6r60fCz26Nd0Zqe0nbk1ZTIQbl3Kv7kYsX+yKMUFHzjaH2+AnM6vp2Xs+gNmaBAVWJjSmuPw76Efg=="
            crossOrigin="anonymous"></script>
    @if(count($data->images))
        <link rel="stylesheet" type="text/css" href="https://tikzjax.com/v1/fonts.css"/>
        <script src="https://tikzjax.com/v1/tikzjax.js"></script>
    @endif
@endsection

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb" class="my-3 mx-5">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ url('/') }}">
                        <i class="fa fa-home me-1"></i>
                        Bas menyu
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ url('/category/' . $data->category->id) }}">
                        &laquo;{{ $data->category->category_name }}&raquo; kategoriya
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    {{ $data->term_qq }}
                </li>
            </ol>
        </nav>

        <div class="card mb-4">
            <div class="card-body shadow p-4">
                <div class="d-flex border-bottom mb-3">
                    <div class="mb-3 flex-grow-1">
                        <div class="h4">
                            <b>{{ $data->term_qq }}</b>
                        </div>
                        <div class="code small">
                            <div class="me-3 d-inline-block">
                                <i class="far fa-eye me-1"></i> {{ $data->views }}
                            </div>
                            <div class="d-inline-block">
                                <i class="far fa-clock me-2"></i>
                                {{ date('d.m.Y H:i', strtotime($data->created_at)) }}
                            </div>
                        </div>
                    </div>
                    @if(auth()->check())
                        <div class="p-2" style="cursor: pointer" onclick="bookmark()">
                            <i class="{{ $bookmark }} fa-star fa-2x text-success" id="bookmark_icon"></i>
                        </div>
                    @endif
                </div>

                <div class="mb-3 text-black-50">
                    <div class="d-flex flex-row mb-1">
                        <img
                            src="{{ asset('/frontend/assets/flag/en.png') }}"
                            width="24"
                            height="24"
                            alt="English"
                            class="me-2"
                            style="width: 24px; object-fit: contain; object-position: left"
                        />
                        {{ $data->term_en }}
                    </div>
                    <div class="d-flex flex-row">
                        <img
                            src="{{ asset('/frontend/assets/flag/ru.png') }}"
                            width="24"
                            height="24"
                            alt="Русский"
                            class="me-2"
                            style="width: 24px; object-fit: contain; object-position: left"
                        />
                        {{ $data->term_ru }}
                    </div>
                </div>
                <div class="text-black-50 mb-3" id="formula">
                    {{ $data->katex }}
                </div>
                <script type="module" src="{{ asset('/frontend/assets/js/katex.js') }}"></script>
                @if(count($data->images))
                    <div class="row">
                        @foreach($data->images as $image)
                            <div class="col-md-6 mb-2">
                                <div class="card border-0">
                                    <div class="card-body d-flex justify-content-center">
                                        <script type="text/tikz">{{ $image->content }}</script>
                                    </div>
                                    <div class="text-center small fw-bold text-black-50">
                                        {{ $image->name }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        @if(count($data->comments))
            @if(auth()->check() && $user_role != 'user')
                <div class="card mb-3">
                    <div class="card-body">
                        <form action="{{ url('/term/'.$data->id.'/comment') }}" method="POST">
                            @csrf
                            <div class="form-floating mb-3">
                                <textarea class="form-control" placeholder="Pikirińizdi jazıp qaldırıń?"
                                          id="comment_user" name="message"
                                          style="height: 100px"></textarea>
                                <label for="comment_user">Pikirińizdi jazıp qaldırıń?</label>
                            </div>
                            <div style="text-align: right">
                                <button type="submit" class="btn btn-primary">
                                    Pikir qaldırıw
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
            <table class="card mb-2">
                <tr class="card-header">
                    <th colspan="3" class="p-3">
                        Pikirler
                    </th>
                </tr>
                @foreach($data->comments as $comment)
                    <tr class="card-body border-bottom">
                        <td class="p-3">
                            <img
                                src="{{ asset('frontend/assets/images/user.png') }}"
                                width="56"
                                height="56"
                                alt="{{ $comment }}"
                                class="mx-2"
                                style="width:56px; height: auto; object-fit: contain"
                            />
                        </td>
                        <td>
                            <div class="fw-bold">
                                @php
                                    $user_data = \Illuminate\Support\Facades\DB::table('users')
                                    ->where('id', $comment->user_id)->first();
                                @endphp
                                {{ $user_data->name }}

                            </div>
                            <div class="small text-black-50">
                                {{ date('d.m.Y H:i', strtotime($comment->created_at)) }}
                            </div>
                            <div class="text-black-50" style="text-align: justify">
                                {{ $comment->content }}
                            </div>
                        </td>
                        <td class="align-middle text-center" style="min-width: 50px">

                        </td>
                    </tr>
                @endforeach
            </table>
        @endif
    </div>
@endsection
@section('script')
    <script>
        function bookmark() {
            $.get('{{ url('/term/' . $data->id . '/bookmark') }}').done(function (data) {
                //alert(data.status)
                if (data.status)
                    $("#bookmark_icon").removeClass('far').addClass('fa');
                else
                    $("#bookmark_icon").removeClass('fa').addClass('far');
            })
        }
    </script>
@endsection
