@extends('adminlte::page')
@section('title', 'Súwret qosıw')
@section('css')
    <link rel="stylesheet" type="text/css" href="https://tikzjax.com/v1/fonts.css">
    <script src="https://tikzjax.com/v1/tikzjax.js"></script>
@endsection
@section('content')
    <div class="py-2">
        <x-adminlte-card title="Súwret qosıw" maximizable theme="primary" icon="fas fa-fw fa-image">
            <form action="{{ route('terms.image.save', $term) }}" method="post">
                @csrf
                <div class="row">
                    <x-adminlte-input label="Termin:" placeholder=""
                                      fgroup-class="col-md-6"
                                      name="term_id"
                                      value="{{ $term->term_qq }}"
                                      disabled/>
                    <x-adminlte-input name="name" label="Súwret atı:" placeholder="Mısalı: 1-súwret"
                                      value="{{ old('name') }}"
                                      fgroup-class="col-md-6"
                                      class="{{ $errors->has('name') ? 'is-invalid' : '' }}"/>
                </div>
                <div class="row">
                    <x-adminlte-textarea name="content" rows=10 label="Tiykarǵı tekstti kiritiń:"
                                         fgroup-class="col-md-12"
                                         placeholder="Súwret kodin kiritiń">{{ old('content') }}</x-adminlte-textarea>
                </div>

                <div class="row">
                    <div class="col-4 offset-4">
                        <x-adminlte-button class="btn w-100" type="submit" label="Saqlaw" theme="primary"
                                           icon="fas fa-lg fa-save"/>
                    </div>
                </div>
            </form>
        </x-adminlte-card>
        <x-adminlte-card title="Súwretler" maximizable theme="primary" icon="fas fa-fw fa-image">
            @if(!$term->images->isEmpty())
                @foreach($term->images as $image)
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div>
                                    <script type="text/tikz">
                                        {{ $image->content }}
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="row">
                    <div class="col-12 text-center">Kiritilmegen</div>
                </div>
            @endif
        </x-adminlte-card>
    </div>
@endsection
