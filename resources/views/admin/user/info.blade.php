@extends('adminlte::page')
@section('title', 'Paroldı ózgertiw')
@section('content')
    <div class="py-2">
        <div class="row">
            <div class="col-md-6">
                <x-adminlte-profile-widget name="{{ $user->name }}" desc="Sistemadaǵı roli - {{ $user->roles[0]->name }}" theme="info"
                                           img="{{ asset('img/user.png') }}">
                    <x-adminlte-profile-col-item title="Jámi kiritilgen terminler sanı" text="{{ $user->terms->count() }}" size="12"/>
                </x-adminlte-profile-widget>
            </div>
        </div>
    </div>
@endsection
