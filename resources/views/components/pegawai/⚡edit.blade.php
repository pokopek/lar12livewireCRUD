<?php

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Pegawai;
use App\Livewire\Forms\PegawaiForm;

new class extends Component {

    public PegawaiForm $form;

    #[On('edit-pegawai')]
    public function editPegawai($id)
    {
        // dd($id);
        $pegawai = Pegawai::findOrFail($id);
        $this->form->setPegawai($pegawai);

        Flux::modal('edit-pegawai')->show();
    }

    public function updatePegawai()
    {
        $this->form->update();
        Flux::modal('edit-pegawai')->close();
        session()->flash('warning', 'Data berhasil diupdate');
        $this->redirectRoute('pegawai', navigate: true);
    }

    #[On('confirm-delete')]
    public function confirmDelete($id)
    {
        // dd($id);
        $pegawai = Pegawai::findOrFail($id);
        $this->form->setPegawai($pegawai);

        Flux::modal('delete-pegawai')->show();
    }
    public function deletePegawai()
    {
        $this->form->pegawai->delete();

        Flux::modal('delete-pegawai')->close();
        session()->flash('success', 'Data berhasil dihapus');
        $this->redirectRoute('pegawai', navigate: true);
    }
};
?>

<div>
    <flux:modal name="edit-pegawai" class="md:w-150">

        <form class="space-y-8" wire:submit.prevent="updatePegawai">
            <div class="space-y-4">
               <flux:heading size="lg" class="text-zinc-90 dark:text-white">Update Data Pegawai</flux:heading>
               <flux:text class="text-zinc-90 dark:text-white">merubah data pegawai </flux:text>
               <flux:separator variant="light" />
            </div>
            {{-- form Field --}}
            <div class="space-y-6">
                <flux:input wire:model="form.nama_pegawai" label="Nama Pegawai" placeholder="Masukkan Nama Pegawai" wire:dirty.class="ring-1 ring-yellow-400" class="dark:bg-zinc-900"/>
                <flux:input wire:model="form.alamat" label="Alamat" placeholder="Masukkan Alamat" wire:dirty.class="ring-1 ring-yellow-400" class="dark:bg-zinc-900"/>
                <flux:input wire:model="form.umur" label="Umur" placeholder="Masukkan Umur" wire:dirty.class="ring-1 ring-yellow-400" class="dark:bg-zinc-900"/>
                <flux:input wire:model="form.tanggal_lahir" type="date" label="Tanggal Lahir" placeholder="Masukkan Tanggal Lahir" wire:dirty.class="ring-1 ring-yellow-400" class="dark:bg-zinc-900"/>
                <flux:select wire:model="form.jenis_kelamin" label="Jenis Kelamin">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </flux:select>
                <div wire:show="$dirty" class="text-sm text-yellow-500">Data belum di rubah</div>

                 <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-600">
                 <flux:modal.close>                       <flux:button variant="primary" color="amber" size="sm">cancel</flux:button>
                    </flux:modal.close>
                <flux:button variant="primary" color="fuchsia" size="sm" type="submit">Update</flux:button>


    </flux:modal>
    {{-- delete pegawai---}}
    <flux:modal name="delete-pegawai" class="md:w-150">
        <div class="space-y-4">
            <flux:heading size="lg" class="text-zinc-90 dark:text-white">Hapus Data Pegawai?</flux:heading>
            <flux:text class="text-zinc-90 dark:text-white">Apakah Anda yakin ingin menghapus data pegawai ini?</flux:text>

{{--footer--}}
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-600">
            <flux:modal.close>
                <flux:button variant="primary" >Batal</flux:button>
            </flux:modal.close>
            <flux:button variant="danger"  wire:click="deletePegawai">Hapus</flux:button>
        </div>
    </flux:modal> 
</div>
