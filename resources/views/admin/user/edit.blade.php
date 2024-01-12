@extends('adminlte::page')
@section('title', 'Paydalanıwshı maǵlıwmatların ózgertiw')
@section('content')
    <div class="py-2">
        <x-adminlte-card title="Paydalanıwshı maǵlıwmatların ózgertiw" maximizable theme="primary" icon="fas fa-fw fa-square-root-alt">
            <form action="{{ route('users.update', $user->id) }}" method="post">
                @csrf
                @method('put')
                <div class="row">
                    <x-adminlte-input name="name" label="Paydalanıwshı atı:" placeholder="Mısalı: Ruslan"
                                      value="{{ $user->name }}"
                                      fgroup-class="col-md-4 offset-md-2"
                                      class="{{ $errors->has('name') ? 'is-invalid' : '' }}"/>
                    <x-adminlte-input name="email" label="email adres:" placeholder="Mısalı: test@gmail.com"
                                      value="{{ $user->email }}"
                                      fgroup-class="col-md-4"
                                      class="{{ $errors->has('email') ? 'is-invalid' : '' }}"/>
                </div>
                <div class="row">
                    <x-adminlte-input name="password" type="password" label="Parol:" placeholder="Parol"
                                      value="{{ old('password') }}"
                                      fgroup-class="col-md-4 offset-md-2"
                                      class="{{ $errors->has('password') ? 'is-invalid' : '' }}"/>
                    <x-adminlte-input name="password_confirmation" type="password" label="Paroldi qayta kiritiń:" placeholder="Parol"
                                      value="{{ old('password_confirmation') }}"
                                      fgroup-class="col-md-4"
                                      class="{{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}"/>
                </div>
                <div class="row">
                    <x-adminlte-select name="role_id" label="Roldi saylań:"
                                        fgroup-class="col-md-4 offset-md-2">
                        <option disabled selected>Saylań ...</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ $role->id === $user_role_id ? 'selected' : '' }}>{{ $role->name }}</option>
                        @endforeach
                    </x-adminlte-select>
                </div>
                <div class="row">
                    <div class="col-md-4 offset-md-4">
                        <x-adminlte-button class="btn w-100" type="submit" label="Saqlaw" theme="primary"
                                           icon="fas fa-lg fa-save"/>
                    </div>
                </div>

            </form>
        </x-adminlte-card>
    </div>
@endsection
