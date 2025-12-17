@extends('layouts.main_layout')
@section('content')
    {{-- empty --}}
    @empty($values)
        <p>DOESNT EXIST</p>
    @else
        <p>EXISTS</p>
    @endempty

    {{-- isset --}}
    @isset($value)
        <p>VARIABLE EXISTS</p>
    @else
        <p>VARIABLE DOESNT EXIST</p>
    @endisset

    {{-- unless --}}
    @unless ($value != 100)
        <p>OK!</p>
    @endunless

@endsection