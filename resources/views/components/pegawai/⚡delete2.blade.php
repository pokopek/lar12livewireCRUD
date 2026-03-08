<?php

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Pegawai;

new class extends Component {

    public ?Pegawai $pegawai = null;

    #[On('delete-pegawai')]
    public function confirm($id)
    {
        $this->pegawai = Pegawai::findOrFail($id);
        Flux::modal('delete-pegawai')->show();
    }

    public function delete()
    {
        $this->pegawai?->delete();

        Flux::modal('delete-pegawai')->close();
        session()->flash('danger','Data pegawai berhasil dihapus');
        $this->dispatch('$refresh')->to('pages.pegawai.index');
    }
};
?>

<div>
    <flux:modal name="delete-pegawai" class="md:w-120">

        <div class="space-y-4">
            <flux:heading size="lg">Hapus Pegawai</flux:heading>
            <flux:text>
                Yakin ingin menghapus
                <strong>{{ $pegawai->nama_pegawai ?? '' }}</strong> ?
            </flux:text>
            <flux:separator variant="light"/>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t">
            <flux:modal.close>
                <flux:button variant="ghost">Batal</flux:button>
            </flux:modal.close>

            <flux:button variant="danger" wire:click="delete">
                Ya, Hapus
            </flux:button>
        </div>

    </flux:modal>
</div>
