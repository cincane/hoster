<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Sidebar extends Component
{
    public function isAdmin()
    {
        $user = Auth::user();
        return $user && ($user->role === 'admin' || $user->username === 'admin');
    }

    public function render()
    {
        return view('livewire.sidebar');
    }
}