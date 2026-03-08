<?php
namespace App\Livewire\Pages\Pegawai;
use Livewire\Component;
use Livewire\WithPagination;
use livewire\Attributes\Title;
use App\Models\Pegawai;
use Livewire\Attribute\Computed;


class Index extends Component
{
    public function render()
    {
        $pegawai = Pegawai::all();
        return view('pages.pegawai.index', compact('pegawai'));

        use WithPagination;

        #[Title('Daftar Pegawai')]
    public function pegawai()
    {

        return Pegawai::latest()->paginate();
    }
};

?>

<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <flux:heading size="xl" class="text-red-500 dark:text-white">Daftar Pegawai</flux:heading>
    <flux:subheading>Berikut adalah daftar pegawai yang terdaftar dalam sistem.</flux:subheading>
    <flux:separator variant="light" class="my-4" />
    <!--modal button-->
    <flux:modal.trigger name="create-pegawai">
        <flux:button variant="primary" color="blue">Create Pegawai</flux:button>
    </flux:modal.trigger>
    <livewire:pegawai.create />
    <x-flash-message />

    <div class="overflow-x-auto mt-4">
        <table class="table-auto w-full">
        <thead class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
            <tr class="text-center">
                <th class="px-4 py-2">Nama</th>
                <th class="px-4 py-2">Alamat</th>
                <th class="px-4 py-2">Umur</th>
                <th class="px-4 py-2">Tanggal Lahir</th>
                <th class="px-4 py-2">Jenis Kelamin</th>
                <th class="px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700 bg-white dark:bg-zinc-800">
        @forelse ($pegawai as $item)
            <tr wire:key="{{ $item->id }}"
                 class="border-b border-gray-200 text-wrap">
                <td class="border px-4 py-2"> {{ $item->nama_pegawai }} </td>
                <td class="border px-4 py-2">{{ $item->alamat }}</td>
                <td class="border px-4 py-2">{{ $item->umur }}</td>
                <td class="border px-4 py-2">{{ $item->tanggal_lahir }}</td>
                <td class="border px-4 py-2">{{ $item->jenis_kelamin }}</td>
                <td class="border px-4 py-2">
                    <flux:button variant="outline" color="blue" size="sm">Edit</flux:button>
                    <flux:button variant="outline" color="red" size="sm">Delete</flux:button>
                </td>
            {{-- <tr wire:key="{{ $item->id }}"
                 class="border-b border-gray-200 text-wrap">
                <td class="border px-4 py-2"> {{ $item->nama_pegawai }} </td>
                <td class="border px-4 py-2">{{ $item->alamat }}</td>
                <td class="border px-4 py-2">{{ $item->umur }}</td>
                <td class="border px-4 py-2">{{ $item->tanggal_lahir }}</td>
                <td class="border px-4 py-2">{{ $item->jenis_kelamin }}</td>
                <td class="border px-4 py-2">
                    <flux:button variant="outline" color="blue" size="sm">Edit</flux:button>
                    <flux:button variant="outline" color="red" size="sm">Delete</flux:button>
                </td>
            </tr> --}}
         @empty
            <tr>
                <td colspan="6" class="text-center py-4">Tidak ada data pegawai.</td>
            </tr>
        @endforelse
        </tbody>
        </table>
    </div>
</div>
