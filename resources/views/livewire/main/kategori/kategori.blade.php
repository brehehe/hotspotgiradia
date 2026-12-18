<main id="main-container">
    @include('livewire.main.kategori.kategori-modal')
    <div class="bg-body-light border-bottom">
        <div class="content content-full">
            <div class="row">
                <div class="col-lg-10 col-6">
                    <h3 class="my-2">
                        Kategori
                    </h3>
                    <h2 class="h6 font-w500 text-muted mb-0">
                        Item Panel
                    </h2>
                </div>
                <div class="col-lg-2 col-6 float-right text-right">
                    <button type="button" class="btn btn-rounded btn-outline-success" data-toggle="modal" data-target="#create"><i class="fa fa-fw fa-plus mr-1"></i> Tambah</button>
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default mb-4">
                <h3 class="block-title">Table Kategori</h3>
            </div>
            @include('layouts.admin.page-search')
            <div class="block-content">
                <div class="table-responsive">
                    <table class="table table-borderless table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th class="text-center">NO</th>
                                <th>Kategori</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories ?? '' as $data)
                            <tr>
                                <td class="text-center font-size-sm">
                                    <strong>{{ (($categories->currentPage() * $perPage) - $perPage) + $loop->iteration }}</strong>
                                </td>
                                <td class="font-size-sm">
                                    {{ $data->name }}
                                </td>
                                <td class="text-center font-size-sm">
                                    <button  data-toggle="modal" data-target="#edit" class="btn btn-sm btn-warning" title="Edit" wire:click="edit({{ $data->id }})">
                                        <i class="fa fa-fw fa-pencil-alt"></i>
                                    </button>
                                    <button onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete({{ $data->id }})" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Hapus">
                                        <i class="fa fa-fw fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col">
                        {{ $categories->links() }}
                    </div>
                    <div class="col text-right text-muted mt-2 mb-4">
                        Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} out of {{ $categories->total() }} results
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
