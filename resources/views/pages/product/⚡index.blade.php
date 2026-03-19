<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use Livewire\Attributes\Computed;
use Livewire\Attribute\Title;

new #[Title('Product')] class extends Component
{
    use WithPagination;

    public string $search = '';
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function getProductsProperty()
    {
        return Product::query()->when($this->search, function ($query) {
            $query->where('name', 'like', '%' . $this->search . '%');
        })
        ->latest()
        ->paginate(10);
    }
    public function edit($id)
    {
        // dd($id);
        $this->dispatch('edit-product', id: $id);

    }
};
    ?>


<div class="max-w-7xl mx-auto space-y-7">
    <flux:heading size="xl" class="text-white">Drop Down Kategori</flux:heading>
    <flux:subheading class="text-white">ini adalah contoh drop down kategori</flux:subheading>
    <flux:separator variant="light" />
    <flux:modal.trigger name="create-product">
        <flux:button variant="primary" color="blue">Tambah Product</flux:button>
    </flux:modal.trigger>
    <livewire:product.create />
    <livewire:product.edit />
    {{-- <livewire:product.delete /> --}}
        <x-flash-message />


    <div class="flex  items-center">
      <flux:heading size="sm">Data Product</flux:heading>

      <flux:input
        wire:model.live.debounce.500ms="search"
        type="search"
        placeholder="Cari produk..."
        class="ml-auto max-w-xs"
      />
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr>
                    <th class="px-4 py-2">NO</th>
                    <th class="px-4 py-2">Nama Produk</th>
                    <th class="px-4 py-2">Kategori</th>
                    <th class="px-4 py-2">Subkategori</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($this->products as $product)
                <tr class="border-t">
                    <td class="px-4 py-2">{{$this->products->firstItem() + $loop->index}}</td>
                    <td class="px-4 py-2">{{ $product->name }}</td>
                    <td class="px-4 py-2">{{ $product->subcategory->category->name }}</td>
                    <td class="px-4 py-2">{{ $product->subcategory->name }}</td>
                    <td class="px-4 py-2">
                        <flux:button
                            wire:click="$dispatch('edit-product', { id: {{ $product->id }} })"
                            variant="primary"
                            color="blue"
                        >
                            Edit
                        </flux:button>
                        <flux:button
                            variant="danger"
                            color="red"
                            wire:click="$dispatch('confirm-delete-product', { id: {{ $product->id }} })"
                        >
                            Hapus
                        </flux:button>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" class="px-4 py-2">
                        {{ $this->products->links() }}
                    </td>
                </tr>
            </tfoot>

        </table>
    </div>
</div>
