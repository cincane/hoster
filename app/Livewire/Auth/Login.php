<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    
    public $username, $password;

    protected $rules = [
        'username' => 'required',
        'password' => 'required',
    ];

    public function submit()
    {
        $this->validate();

        // attempt using username
        $credentials = ['username' => $this->username, 'password' => $this->password];

        if (Auth::attempt($credentials)) {
            // regenerate session (security)
            session()->regenerate();

            $user = Auth::user();

            // if not verified, redirect to email verification notice
            // if (is_null($user->email_verified_at)) {
            //     Auth::logout();
            //     session()->flash('error', 'Please verify your email first. We have sent the verification link.');
            //     return;
            // }

            // role redirect
            if ($user->username === 'admin' || $user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('product');
        }

        session()->flash('error', 'Username or password is incorrect.');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
