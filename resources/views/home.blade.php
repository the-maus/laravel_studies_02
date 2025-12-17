@extends('layouts.main_layout')
@section('content')

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-6">
            <form action="{{ route('submit') }}" method="post">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="mb-3">
                    <button class="btn btn-primary">Login</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- run php inside view --}}
@php
    $value = 1000;
    $value1 = '<span class="text-warning">'. $value .'</span>';
    $name = 'Matheus';
@endphp

<h3>{{ $value }}</h3>

{{-- "{!! !!}" renders value content as HTML --}}
<h3>{!! $value1 !!}</h3> 

<h3>{{ $value * 1000 }}</h3>

<h3>$name ("{{ $name }}") variable has <span class="text-info">{{ strlen($name) }} characters</span></h3>

@endsection