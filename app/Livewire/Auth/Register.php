<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;

class Register extends Component
{
    protected $layout = 'layouts.auth';
    public $name, $city, $phone, $email, $username, $password, $password_confirmation;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|unique:users,username|max:50',
            'password' => 'required|string|min:6|confirmed',
        ];
    }

    public function register()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'city' => $this->city,
            'phone' => $this->phone,
            'email' => $this->email,
            'username' => $this->username,
            'password' => $this->password, // akan di-hash oleh mutator
            'role' => $this->username === 'admin' ? 'admin' : 'user',
        ]);

        event(new Registered($user));
        // kirim email verifikasi otomatis (built-in)
        // $user->sendEmailVerificationNotification();

        // Redirect ke login dengan pesan sukses
        session()->flash('success', 'Registration successful! Please login to continue.');
        
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}