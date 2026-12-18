<?php

namespace App\Http\Livewire\Main\Menu;

use App\Category;
use App\Menu as AppMenu;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use File;
use Illuminate\Support\Facades\Auth;

class Menu extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    public $perPage = 10, $type, $nama, $harga, $search, $gambar, $preview, $foto, $category = [];

    protected $messages = [
        'harga.required' => 'Isi Kolom Harga !',
        'nama.required' => 'Isi Kolom Judul !',
        'gambar.required' => 'Gambar Harus diupload',
        'gambar.max' => 'Max Upload Gambar 10mb',
        'category.required' => 'Kategori Harus Diisi',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = AppMenu::find($this->type);
            $this->preview  = $data['gambar'];
            $this->nama     = $data['nama'];
            $this->harga    = $data['harga'];
            $this->category = $data['category'];
        } else {

            return abort(404);
        }
    }

    public function view($id)
    {
        $this->view = $id;

        $data = AppMenu::findOrFail($id);
        $this->nama        = $data['nama'];
        $this->harga       = $data['harga'];
        $this->category    = $data['category'];

        // json_encode($this->category);
    }

    public function foto($id)
    {
        $this->foto = $id;

        $data = AppMenu::findOrFail($id);
        $this->gambar = $data['gambar'];
    }

    public function resetInputFields()
    {
        $this->nama = '';
        $this->harga = '';
        $this->gambar = '';
        $this->category = '';
    }

    public function close()
    {
        $this->resetInputFields();
    }

    public function type($get)
    {
        $this->type = $get;
    }

    public function store()
    {
        $this->validate([
            'gambar' => 'required|max:10240',
            'nama'   => 'required',
            'harga'  => 'required',
            'category'  => 'required',
        ]);

        $filepath = $this->gambar->store('upload');

        AppMenu::create([
            'nama' => $this->nama,
            'harga' => $this->harga,
            'gambar' => $filepath,
            'category' => $this->category,
            'warung_id' => Auth::user()->warung_id,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Menu Telah Ditambahkan !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'gambar' => 'max:10240',
            'nama' => 'required',
            'harga' => 'required',
        ]);

        $update = AppMenu::find($this->type);

        if ($this->gambar) {
            File::delete(public_path('storage/' . $update->gambar));
            $filepath = $this->gambar->store('upload');
            $update->gambar = $filepath;
        }

        $update->nama        = $this->nama;
        $update->harga       = $this->harga;
        $update->category    = $this->category;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Menu Telah Diedit !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = AppMenu::find($id);
            File::delete(public_path('storage/' . $data->gambar));
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Menu Telah Dihapus !"]);
        }
    }

    public function render()
    {
        return view( 'livewire.main.menu.menu',
            [
                'categories' => Category::Where('warung_id', Auth::user()->warung_id)->orderBy('id', 'asc')
                    ->get(),
                'menu' => AppMenu::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
