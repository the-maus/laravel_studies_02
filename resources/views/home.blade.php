@extends('layouts.main_layout')
@section('content')
    {{-- simple IF instruction --}}
    @if ($value == 100)
        <h1>First code part</h1>
    @endif

    {{-- IF ELSE instruction --}}
    @if ($value != 100)
        <h1>First code part</h1>
    @else
        <h1>Second code part</h1>
    @endif
    
    {{-- IF ELSEIF ELSE --}}
    @if ($value < 10)
        <p>First</p>
    @elseif ($value < 20)
        <p>Second</p>
    @elseif ($value > 50)
        <p>Third</p>
    @elseif ($value == 100)
        <p>Fourth</p>
    @else
        <p>Other case</p>
    @endif

@endsection