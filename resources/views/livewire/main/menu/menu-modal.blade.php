<div>
    <div wire:ignore.self class="modal fade" id="foto" tabindex="-1" role="dialog" aria-labelledby="modal-block-normal"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block block-rounded block-themed block-transparent mb-0">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title">Foto</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" wire:click.prevent="close()"
                                data-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="block-content font-size-sm scroll">
                        <p>
                            @if (!empty($gambar))
                                <img src="{{ asset('storage/' . $gambar) }}" class="w-100">
                            @endif
                        </p>
                    </div>
                    <div class="block-content block-content-full text-right border-top">
                        <button class="btn btn-dark" wire:click.prevent="close()" data-dismiss="modal"><i
                                class="fa fa-times-circle mr-1"></i> Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
