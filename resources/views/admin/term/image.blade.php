@extends('adminlte::page')
@section('title', 'Súwret qosıw')
@section('plugins.BsCustomFileInput', true)
@section('css')
    <link rel="stylesheet" href="{{ asset('css/image.css') }}">
@endsection
@section('content')
    <div class="py-2">
        <x-adminlte-card title="Súwret qosıw" maximizable theme="primary" icon="fas fa-fw fa-image">
            <form action="{{ route('terms.image.save', $term) }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <x-adminlte-input label="Termin:" placeholder=""
                                      fgroup-class="col-md-6"
                                      name="term_id"
                                      value="{{ $term->term_qq }}"
                                      disabled/>

                    <x-adminlte-input-file name="files[]"
                                           multiple
                                           accept=".jpg, .png"
                                           fgroup-class="col-md-6"
                                           label="Súwret qosıw"
                                           class="{{ $errors->has('files') ? 'is-invalid' : '' }}"
                                           placeholder="Súwretti saylań">
                        <x-slot name="file-input">
                            <div class="input-group-text bg-primary">
                                <i class="fas fa-image"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input-file>
                </div>
                <div class="row">
                    <div class="col-4 offset-4 mt-3">
                        <x-adminlte-button class="btn w-100" type="submit" label="Saqlaw" theme="primary"
                                           icon="fas fa-lg fa-save"/>
                    </div>
                </div>
            </form>
            <div class="row">
                <div class="col-12">
                    @if(!$term->images->isEmpty())
                        @foreach($term->images as $img)
                            <div class="mt-5 mb-5 d-flex justify-content-center image-box">
                                <form action="{{ route('terms.image.delete', ['term' => $term, 'img' => $img]) }}" method="post" class="delete-form"
                                      onsubmit="return confirm('Ma‘lumotni o‘chirishni xohlaysizmi?')">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="btn btn-xs btn-danger text-white mx-1 p-1 btn-remove">
                                        <i class="fa fa-lg pt-1 fa-trash" title="Óshiriw"></i>
                                    </button>
                                </form>
                                <img class="img-fluid img-bordered" src="{{ asset('storage/' . $img->url) }}" alt="{{ $term->name }}">
                            </div>
                        @endforeach
                    @else
                        <h4 class="text-center text-danger mt-5 mb-5">Súwret kiritilmegen</h4>
                    @endif
                </div>
            </div>
        </x-adminlte-card>
    </div>
@endsection
