<?php

namespace App\Http\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $warung_id;
    public $password;

    protected $messages = [
        'warung_id.required' => 'Harap isi ID Warung Anda !',
        'password.required' => 'Harap isi Password !',
    ];

    public function mount()
    {
        if (auth()->user()) {
            return redirect('/');
        }
    }

    public function render()
    {
        return view('livewire.auth.login')
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function login()
    {
        $this->validate([
            'warung_id'     => 'required',
            'password'  => 'required'
        ]);

        if (Auth::attempt(['warung_id' => $this->warung_id, 'password'=> $this->password])) {

            return redirect('/');

        } else {

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'error', 'message' => "Alamat warung_id atau Password Anda salah!"
            ]);
        }
    }
}
