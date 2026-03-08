<?php

use Livewire\Component;
use App\Livewire\Forms\PegawaiForm;

new class extends Component {

    public PegawaiForm $form;

    public function save()
    {
        $this->form->store();

        Flux::modal('create-pegawai')->close();
        session()->flash('success','Data pegawai berhasil ditambahkan');
        $this->redirectRoute('pegawai',navigate: true);
    }
};
?>

<div>
    <flux:modal name="create-pegawai" class="md:w-150">
        <form wire:submit.prevent="save" class="space-y-6">

            <div class="space-y-2">
                <flux:heading size="lg">Tambah Pegawai</flux:heading>
                <flux:text>Isi data pegawai baru</flux:text>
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

                <flux:button type="submit" variant="primary" color="fuchsia">
                    Simpan
                </flux:button>
            </div>

        </form>
    </flux:modal>
</div>
