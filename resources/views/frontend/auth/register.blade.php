@extends('layouts.user')

@section('title', 'Dizimnen ótiw')
@section('style')
    <style>
        @media only screen and (max-width: 768px) {
            .login-class {
                min-width: 100%;
            }
        }

        @media only screen and (min-width: 769px) {
            .login-class {
                min-width: 60%;
            }
        }
    </style>
@endsection
@section('content')
    <div class="container pt-4">
        <div class="d-flex justify-content-center">
            <div class="login-class">
                <div class="card">
                    <div class="card-body p-4 p-lg-5">
                        <form action="?" method="POST">
                            @csrf
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="userName" name="name"
                                       placeholder="Paydalanıwshı atı" autofocus>
                                <label for="userName">Paydalanıwshı atı</label>
                                @error('name')
                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="userEmail" name="email"
                                       placeholder="Elektron pochta" autofocus>
                                <label for="userEmail">Elektron pochta</label>
                                @error('email')
                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control @error('email') is-invalid @enderror"
                                       id="userPassword" name="password" placeholder="Parol">
                                <label for="userPassword">Parol</label>
                                @error('password')
                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-success py-3 w-100" style="background-color: #f35525">
                                    DIZIMNEN ÓTIW
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
