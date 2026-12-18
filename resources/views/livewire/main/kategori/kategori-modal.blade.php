<div>
    <div wire:ignore.self class="modal fade" id="create" tabindex="-1" role="dialog" aria-labelledby="modal-block-normal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block block-rounded block-themed block-transparent mb-0">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title">Tambah</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" wire:click.prevent="close()" data-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <form wire:submit.prevent="store()">
                        <div class="block-content font-size-sm scroll">
                            <div class="form-group">
                                <label>Kategori <code>*</code></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.lazy="name" placeholder="Nama Kategori...">
                                @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="block-content block-content-full text-right border-top">
                            <button type="submit" class="btn btn-success"><i class="fa fa-plus mr-1"></i> Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="modal-block-normal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block block-rounded block-themed block-transparent mb-0">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title">Edit</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" wire:click.prevent="close()" data-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <form wire:submit.prevent="update()">
                        <div class="block-content font-size-sm scroll">
                            <div class="form-group">
                                <label>Kategori <code>*</code></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.lazy="name" placeholder="Nama Kategori...">
                                @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="block-content block-content-full text-right border-top">
                            <button type="submit" class="btn btn-warning"><i class="fa fa-pencil-alt mr-1"></i> Perbarui</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
