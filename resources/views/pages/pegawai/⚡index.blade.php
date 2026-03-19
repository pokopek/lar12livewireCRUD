<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Computed;
use App\Models\Pegawai;




new #[Title('Pegawai')] class extends Component
{
    use WithPagination;
 #[Computed]
    public function pegawai(){
        return Pegawai::latest()->paginate(10);
    }
    public function edit($id)
    {
        // dd($id);
        $this->dispatch('edit-pegawai', id: $id);
//     }
//     public function confirmDelete($id)
//     {
//         $this->dispatch('confirm-delete-pegawai', id: $id);
    }

};
?>


<div class="max-w-7xl mx-auto space-y-7">
    <flux:heading size="xl" class="text-white">Data Pegawai</flux:heading>
    <flux:subheading class="text-white">Kelola data pegawai dengan mudah dan efisien.</flux:subheading>
    <flux:separator variant="light" />
    <flux:modal.trigger name="create-pegawai">
        <flux:button variant="primary" color="fuchsia">Tambah Pegawai</flux:button>
    </flux:modal.trigger>
    <livewire:pegawai.create />
    <livewire:pegawai.edit />
    {{-- <livewire:pegawai.delete /> --}}
    <x-flash-message />

<<<<<<< HEAD
=======
    <div class="flex  items-center">
      <flux:heading size="sm">Data Pegawai</flux:heading>

      <flux:input
        wire:model.live.debounce.500ms="search"
        placeholder="Cari nama / alamat..."
        class="ml-auto max-w-xs" />

    </div>


>>>>>>> 9ae5d85 ( menambahkan dropdown)


    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-white">
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">Nama Pegawai</th>
                    <th scope="col" class="px-6 py-3">Alamat</th>
                    <th scope="col" class="px-6 py-3">Umur</th>
                    <th scope="col" class="px-6 py-3">Tanggal Lahir</th>
                    <th scope="col" class="px-6 py-3">Jenis Kelamin</th>
                    <th scope="col" class="px-6 py-3">Tanggal Dibuat</th>
                    <th scope="col" class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700 bg-white dark:bg-zinc-950">
                {{-- @dd ($this->pegawai()) --}}
                @foreach ($this->pegawai() as $p)
                    <tr wire:key="{{ $p->id }}" class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-6 py-4">{{ $this->pegawai()->firstItem() + $loop->index }}</td>
                        <td class="px-6 py-4">{{ $p->nama_pegawai }}</td>
                        <td class="px-6 py-4">{{ Str::limit($p->alamat, 20,'...') }}</td>
                        <td class="px-6 py-4">{{ $p->umur }}</td>
                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($p->tanggal_lahir)->format('d-M-Y') }}</td>
                        <td class="px-6 py-4">{{ $p->jenis_kelamin }}</td>
                        <td class="px-6 py-4">{{ $p->created_at->diffForHumans() }}</td>
                        <td class="px-6 py-4">
                            <flux:button variant="primary" color ="amber" wire:click="$dispatch('edit-pegawai', { id: {{ $p->id }} })">Edit</flux:button>
                            <flux:button variant="danger"   wire:click="$dispatch('confirm-delete', { id: {{ $p->id }} })">Hapus</flux:button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
</div>
<div>
    {{ $this->pegawai()->links() }}
</div>

