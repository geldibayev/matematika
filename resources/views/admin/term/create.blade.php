@extends('adminlte::page')
@section('title', 'Termin jaratıw')
@section('plugins.Datatables', true)
@section('content')
    <x-adminlte-card class="mt-3" title="Termin jaratıw" theme="primary" icon="fas fa-fw fa-paste">
        <form action="{{ route('term.store') }}" method="post">
            @csrf
            <div class="row">
                <x-adminlte-input name="term" label="Termin:" placeholder="davomat, o'quvchi, o'qituvchi ..." value="{{ old('term') }}"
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

