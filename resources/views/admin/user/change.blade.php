@extends('adminlte::page')
@section('title', 'Paroldı ózgertiw')
@section('content')
    <div class="py-2">
        <x-adminlte-card title="Paroldı ózgertiw" maximizable theme="primary" icon="fas fa-fw fa-square-root-alt">
            <form action="{{ route('password.save') }}" method="post">
                @csrf
                <x-adminlte-input name="password" type="password" label="Jańa parol kiritiń:" placeholder="Parol"
                                  value="{{ old('password') }}"
                                  fgroup-class="col-md-4"
                                  class="{{ $errors->has('password') ? 'is-invalid' : '' }}"/>
                <x-adminlte-input name="password_confirmation" type="password" label="Paroldi qayta kiritiń:" placeholder="Parol"
                                  value="{{ old('password_confirmation') }}"
                                  fgroup-class="col-md-4"
                                  class="{{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}"/>
                <div class="col-md-4">
                    <x-adminlte-button class="btn w-100" type="submit" label="Saqlaw" theme="primary"
                                       icon="fas fa-lg fa-save"/>
                </div>
            </form>
        </x-adminlte-card>
    </div>
@endsection
