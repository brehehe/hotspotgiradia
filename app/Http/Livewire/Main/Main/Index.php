<?php

namespace App\Http\Livewire\Main\Main;

use App\Category;
use Livewire\Component;

class Index extends Component
{


    public function render()
    {
        return view(
            'livewire.main.main.index',
            [
                'categories' => Category::orderBy('id', 'asc')
                    ->get(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
