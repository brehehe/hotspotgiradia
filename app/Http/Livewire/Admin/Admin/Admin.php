<?php

namespace App\Http\Livewire\Admin\Admin;

use Livewire\Component;

class Admin extends Component
{
    public function render()
    {
        return view('livewire.admin.admin.admin')
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
