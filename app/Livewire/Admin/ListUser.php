<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use Livewire\WithPagination;

class ListUser extends Component
{
    use WithPagination;

    public function render()
    {
        return view('livewire.admin.list-user', [
            'users' => User::orderBy('created_at','desc')->paginate(10)
        ]);
    }
}

// <?php

// namespace App\Livewire\Admin;

// use Livewire\Component;

// class Dashboard extends Component
// {
//     public function render()
//     {
//         return view('livewire.admin.dashboard');
//     }
// }
