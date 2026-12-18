<?php

namespace App\Http\Livewire\Main\Kategori;

use App\Category;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Kategori extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    public $perPage = 10, $search, $name, $data_id;

    protected $messages = [
        'name.required' => 'Beri Nama Kategori',
        'name.unique' => 'Ada Kategori Dengan Nama Yang Sama',
    ];

    public function render()
    {
        return view(
            'livewire.main.kategori.kategori',
            [
                'categories' => Category::search($this->search)
                    ->Where('warung_id', Auth::user()->warung_id)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }

    public function resetInputFields()
    {
        $this->data_id = '';
        $this->name = '';
    }

    public function close()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|unique:categories',
        ]);

        Category::create([
            'name' => $this->name,
            'warung_id' => Auth::user()->warung_id
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Kategori Telah Ditambahkan !"]);

        $this->resetInputFields();
        $this->emit('Popup');
    }

    public function edit($id)
    {
        $data = Category::findOrFail($id);
        $this->data_id = $data['id'];
        $this->name = $data['name'];
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|unique:categories,id|unique:categories',
        ]);

        Category::find($this->data_id)->update([
            'name' => $this->name,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Kategori Telah Ditambahkan !"]);

        $this->resetInputFields();
        $this->emit('Popup');
    }

    public function delete($id)
    {
        if ($id) {
            $data = Category::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Kategori Telah Ditambahkan !"]);
        }
    }
}
