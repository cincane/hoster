@extends('layouts.auth')

@section('content')
<div class="bg-white shadow-md rounded-lg p-6">
    <h2 class="text-2xl font-bold text-center mb-6">Login</h2>
    
    @livewire('auth.login')
</div>
@endsection