<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Pegawai;

new class extends Component {
    use WithPagination;

    public function getPegawaiProperty()
    {
        return Pegawai::latest()->paginate(10);
    }
};
?>

<div class="max-w-7xl mx-auto space-y-7">

    <flux:heading size="xl">Data Pegawai</flux:heading>
    <flux:subheading>Kelola data pegawai dengan mudah</flux:subheading>
    <flux:separator variant="light" />

    <flux:modal.trigger name="create-pegawai">
        <flux:button variant="primary" color="fuchsia">
            Tambah Pegawai
        </flux:button>
    </flux:modal.trigger>

    <livewire:pegawai.create />
    <livewire:pegawai.edit />
    <livewire:pegawai.delete />
    <x-flash-message />

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Alamat</th>
                    <th class="px-6 py-3">Umur</th>
                    <th class="px-6 py-3">Lahir</th>
                    <th class="px-6 py-3">JK</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($this->pegawai as $p)
                <tr wire:key="{{ $p->id }}" class="border-b">
                    <td class="px-6 py-4">
                        {{ $this->pegawai->firstItem() + $loop->index }}
                    </td>
                    <td class="px-6 py-4">{{ $p->nama_pegawai }}</td>
                    <td class="px-6 py-4">{{ Str::limit($p->alamat,20) }}</td>
                    <td class="px-6 py-4">{{ $p->umur }}</td>
                    <td class="px-6 py-4">
                        {{ \Carbon\Carbon::parse($p->tanggal_lahir)->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4">{{ $p->jenis_kelamin }}</td>
                    <td class="px-6 py-4 space-x-2">
                        <flux:button size="sm"
                            wire:click="$dispatch('edit-pegawai',{id:{{ $p->id }}})">
                            Edit
                        </flux:button>

                        <flux:button variant="danger" size="sm"
                            wire:click="$dispatch('delete-pegawai',{id:{{ $p->id }}})">
                            Hapus
                        </flux:button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $this->pegawai->links() }}
</div>