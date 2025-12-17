@extends('layouts.main_layout')
@section('content')

{{-- checks if variable exists on session --}}
@session('name')
    <h3>Session has value: {{ session('name')}}</h3>
@endsession

@endsection