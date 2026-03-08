<?php

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Pegawai;
use App\Livewire\Forms\PegawaiForm;

new class extends Component {

    public PegawaiForm $form;

    #[On('edit-pegawai')]
    public function load($id)
    {
        $this->form->setPegawai(Pegawai::findOrFail($id));
        Flux::modal('edit-pegawai')->show();
    }

    public function update()
    {
        $this->form->update();

        Flux::modal('edit-pegawai')->close();
        session()->flash('warning','Data pegawai berhasil diupdate');
        $this->dispatch('$refresh')->to('pages.pegawai.index');
    }
};
?>

<div>
    <flux:modal name="edit-pegawai" class="md:w-150">
        <form wire:submit.prevent="update" class="space-y-6">

            <div class="space-y-2">
                <flux:heading size="lg">Edit Pegawai</flux:heading>
                <flux:text>Perbarui data pegawai</flux:text>
                <flux:separator variant="light"/>
            </div>

            <div class="space-y-4">
                <flux:input wire:model="form.nama_pegawai" label="Nama Pegawai"/>
                <flux:input wire:model="form.alamat" label="Alamat"/>
                <flux:input wire:model="form.umur" type="number" label="Umur"/>
                <flux:input wire:model="form.tanggal_lahir" type="date" label="Tanggal Lahir"/>

                <flux:select wire:model="form.jenis_kelamin" label="Jenis Kelamin">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </flux:select>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <flux:modal.close>
                    <flux:button variant="ghost">Batal</flux:button>
                </flux:modal.close>

                <flux:button type="submit" variant="primary" color="amber">
                    Update
                </flux:button>
            </div>

        </form>
    </flux:modal>
</div>
