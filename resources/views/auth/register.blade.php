@extends('layouts.auth')

@section('content')
<div class= "shadow-md rounded-lg p-6">
    <h2 class="text-2xl font-bold text-center mb-6">Register</h2>
    
    @livewire('auth.register')
</div>
@endsection