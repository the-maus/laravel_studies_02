@extends('layouts.main_layout')
@section('content')
    {{-- switch --}}
    @switch($value)
        @case(100)
            <p>Value 100</p>
            @break
        @case(200)
            <p>Value 200</p>
            @break
        @case(300)
            <p>Value 300</p>
            @break
        @default
            <p>Other</p>
    @endswitch
@endsection