@extends('layouts.user')

@section('title', $data->term_qq)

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
    <style>
        .breadcrumb, .breadcrumb .breadcrumb-item, .breadcrumb li.breadcrumb-item a {
            color: #f35525;
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb" class="my-3 mx-5 m-lg-0">
            <ol class="breadcrumb fw-bold">
                <li class="breadcrumb-item">
                    <a href="{{ url('/') }}">
                        <i class="fa fa-home me-1"></i>
                        Bas menyu
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ url('/category/' . $data->category->id) }}?book={{ $data->book_id }}">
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
                        <div>
                            <div class="h3 fw-bold d-inline-block">{{ $data->term_qq }}</div>
                            <span class="text-secondary fst-italic">
                                [eng: {{ $data->term_en }}, рус: {{ $data->term_ru }}]
                            </span>
                        </div>
                        <div class="code small text-black-50">
                            <span class="badge text-bg-light me-3">{{ \App\Models\Term::BOOKS[$data->book_id] }}</span>
                            <div class="me-3 d-inline-block">
                                <i class="far fa-eye me-1"></i> {{ $data->views }}
                            </div>
                            <div class="d-inline-block">
                                <i class="far fa-clock me-2"></i>
                                {{ date('d.m.Y H:i', strtotime($data->created_at)) }}
                            </div>
                        </div>
                    </div>
                    <div class="p-2">
                        <button type="button" class="btn btn-link link-secondary p-0" id="copyTerm" title="Kóshirip alıw"
                                aria-label="Kóshirip alıw"
                                data-text="{{ "$data->term_qq [en: $data->term_en, ru: $data->term_ru] – $data->katex" }}"
                                hidden>
                            <i class="far fa-copy fa-2x"></i>
                        </button>
                    </div>
                    @if(auth()->check())
                        <div class="p-2" style="cursor: pointer" onclick="bookmark()">
                            <i class="{{ $bookmark }} fa-star fa-2x text-success" id="bookmark_icon"></i>
                        </div>
                    @endif
                </div>
                <div style="text-align: justify;" id="formula">
                    <div class="fw-bold d-inline-block">
                        {{ $data->term_qq }}
                        <i>
                            [en: {{ $data->term_en }}, ru: {{ $data->term_ru }}]
                        </i>
                    </div>
                    –
                    {!! $definition !!}
                </div>
                <script type="module" src="{{ asset('/frontend/assets/js/katex.js') }}"></script>
                @if(count($data->images))
                    <div class="row">
                        @php
                            $i = 1;
                        @endphp
                        @foreach($data->images as $image)
                            <div class="col-md-6 mb-2">
                                <div class="card border-0">
                                    <div class="card-body d-flex justify-content-center">
                                        <img src="{{ asset('/storage/' . $image->url) }}" alt="" class="w-50">
                                    </div>
                                    <div class="text-center small fw-bold text-black-50">
                                        {{ $i++ }}-súwret.
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        <nav class="d-flex justify-content-between gap-3 mb-4" aria-label="Terminler">
            <div>
                @if($previous)
                    <a href="{{ url('/term/' . $previous->id) }}" rel="prev">
                        <i class="fa fa-arrow-left me-1"></i> {{ $previous->term_qq }}
                    </a>
                @endif
            </div>
            <div class="text-end">
                @if($next)
                    <a href="{{ url('/term/' . $next->id) }}" rel="next">
                        {{ $next->term_qq }} <i class="fa fa-arrow-right ms-1"></i>
                    </a>
                @endif
            </div>
        </nav>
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
        @if(count($data->comments))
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
        // The clipboard API exists only on HTTPS pages.
        if (navigator.clipboard) {
            $('#copyTerm').prop('hidden', false).on('click', function () {
                navigator.clipboard.writeText(this.dataset.text).then(() => {
                    $(this).find('i').removeClass('far fa-copy').addClass('fas fa-check');
                });
            });
        }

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
