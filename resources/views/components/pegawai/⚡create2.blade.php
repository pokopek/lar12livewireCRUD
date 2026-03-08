<?php

use Livewire\Component;
use App\Livewire\Forms\PegawaiForm;

new class extends Component {

    public PegawaiForm $form;

    public function save()
    {
        $this->form->store();

        Flux::modal('create-pegawai')->close();
        session()->flash('success','Data berhasil ditambahkan');
        $this->dispatch('$refresh')->to('pages.pegawai.index');
    }

};
?>

<div>
{{-- ini adalah halaman create pegawai --}}

    <flux:modal name="create-pegawai" class="md:w-150"
    {{-- agar tidak validasinya tampil terus --}}
    x-on:close="$el.querySelector('form').reset();
    $el.querySelectorAll('[data-flux-error]').forEach(el => el.textContent = '');
    $el.querySelectorAll('[data-invalid]').forEach(el => el.removeAttribute('data-invalid'));
    $el.querySelectorAll('[aria-invalid]').forEach(el => el.removeAttribute('aria-invalid','false'));"
    >

        <form class="space-y-8" wire:submit.prevent="save">
            <div class="space-y-2">
                <flux:heading size="lg" class="text-gray-900 dark:text-white">Create Pegawai</flux:heading>
                <flux:text class="mt-2">masukan data pegawai di sini </flux:text>
            </div>
            <div class="space-y-2">
                <flux:separator variant="light" class="my-4" />
                <flux:input label="Nama Pegawai" placeholder="Your name" wire:model="form.nama_pegawai"
                    class="dark:bg-zinc-800" />
                <flux:input label="Alamat" placeholder="Your position" wire:model="form.alamat"
                    class="dark:bg-zinc-800" />
                <flux:input label="Umur" placeholder="Your age" wire:model="form.umur"
                    class="dark:bg-zinc-800" />
                <flux:input label="Tanggal Lahir" type="date" wire:model="form.tanggal_lahir"
                    class="dark:bg-zinc-800" />
                <flux:radio.group label="Jenis Kelamin" wire:model="form.jenis_kelamin">
                    <flux:radio label="Laki-laki" value="Laki-laki" />
                    <flux:radio label="Perempuan" value="Perempuan" />
                </flux:radio.group>
            </div>

            <div class="flex items-center justify-end gap-x-6">
                <flux:modal.close>
                    <flux:button variant="primary" color="lime">
                        Batal
                    </flux:button>
                </flux:modal.close>

                <flux:button type="submit" variant="primary" color="green">Simpan</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
