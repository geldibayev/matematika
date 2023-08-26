@extends('adminlte::page')

@section('title', 'Terminni o‘zgartirish')
@section('plugins.Datatables', true)

@section('content')
    <x-adminlte-card class="mt-3" title="Terminni o‘zgartirish" theme="primary" icon="fas fa-fw fa-paste">
        <form action="{{ route('term.update', $term->id) }}" method="post">
            @method('put')
            @csrf
            <div class="row">
                <x-adminlte-input name="term" label="Tabiiy tildagi termin:" placeholder="davomat, o'quvchi, ..." value="{!! $term->term !!}"
                                  fgroup-class="col-md-5" class="{{ $errors->has('term') ? 'is-invalid' : '' }}"/>
            </div>
            <div class="row">
                <div class="col-5">
                    <x-adminlte-button class="btn w-100" type="submit" label="Submit" theme="primary" icon="fas fa-lg fa-save"/>
                </div>
            </div>
        </form>
    </x-adminlte-card>
@endsection

