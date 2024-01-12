@extends('adminlte::page')
@section('title', 'Dashboard')
@section('content_header')
    <h1>Matematika so'zlik</h1>
@stop
@section('content')
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-small-box title="{{ $terms->count() }}" text="Jámi terminler sanı" icon="fas fa-square-root-alt text-white"
                                  theme="info" url="{{ route('terms.index') }}" url-text="Kóriw"/>
        </div>
        @can('crud users')
            <div class="col-md-4">
                <x-adminlte-small-box title="{{ $users->count() }}" text="Jámi adminler sanı" icon="fas fa-users text-white"
                                      theme="success" url="{{ route('users.index') }}" url-text="Kóriw"/>
            </div>
        @endcan
    </div>
@stop
