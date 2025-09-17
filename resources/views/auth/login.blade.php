@extends('guest')
@section('title', 'Produtos')
@section('authentication')
<div id="authentication_form" class="d-flex flex-column align-items-center bg-white">
    <!-- Session Status -->
    {{-- <x-auth-session-status class="mb-4" :status="session('status')" /> --}}

    <div>
        @if(session()->has('failed'))
            <div class="alert alert-danger" id="failedMessage">
                {{ session('failed') }}
            </div>
        @endif
    </div>

    @include('auth.includes.login')

</div>
@endsection
