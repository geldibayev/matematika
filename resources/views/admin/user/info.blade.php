@extends('adminlte::page')
@section('title', 'Paroldı ózgertiw')
@section('content')
    <div class="py-2">
        <x-adminlte-profile-widget name="{{ $user->name }}" desc="Sistemadaǵı roli - {{ $user->roles[0]->name }}" theme="teal"
                                   img="{{ asset('img/user.png') }}">
            <x-adminlte-profile-col-item title="Jámi kiritilgen terminler sanı" text="{{ $user->terms->count() }}" url="#"/>
            <x-adminlte-profile-col-item title="Following" text="243" url="#"/>
            <x-adminlte-profile-col-item title="Posts" text="37" url="#"/>
        </x-adminlte-profile-widget>
    </div>
@endsection
