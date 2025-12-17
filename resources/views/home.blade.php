@extends('layouts.main_layout')
@section('content')
    
{{-- for --}}
@for($index = 0; $index < 5; $index++)
    <h1>{{ $index }}</h1>
@endfor

{{-- foreach --}}
@foreach ($cities as $city)
    <h1>{{ $city }}</h1>
@endforeach

{{-- forelse --}}
@forelse ($names as $name)
    <p>{{ $name }}</p>
@empty
    <p>Names are empty!</p>
@endforelse

{{-- while --}}
@while ($count < 20)
    <p>Index: {{ $count }}</p>
    @php
        $count++;
    @endphp
@endwhile

@endsection