@extends('layouts.main_layout')
@section('content')

{{-- set at .env (APP_ENV) --}}
@production
    <p>Production Environment</p>
@else
    <p>{{ $value }}</p>
@endproduction

@env(['local', 'development'])
    <p>Local environment {{ env('APP_ENV') }}</p>
@endenv

{{-- form --}}
<form action="{{ route('submit') }}" method="post">
    @csrf

    <div>
        <input type="text" name="name">
        @error('name')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <input type="text" name="country">
        @error('country')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit">Send</button>

</form>

@endsection