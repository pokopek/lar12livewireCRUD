<?php

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Product;
use App\Livewire\Forms\ProductForm;
use App\Models\Category;
use App\Models\Subcategory;

new class extends Component {

    public ProductForm $form;

    public function getCategoriesProperty()
    {
        return Category::all();
    }

     public function getSubcategoriesProperty()
    {
        return Subcategory::where('category_id', $this->form->category_id)->get();
    }

    public function updateFormCategory($categoryId)
    {
        // $this->form->category_id = $categoryId;
        $this->form->subcategory_id = null; // Reset subcategory when category changes
    }


    #[On('edit-product')]
    public function editProduct($id)
    {
        // dd($id);
        $product = Product::findOrFail($id);
        $this->form->setProduct($product);

        Flux::modal('edit-product')->show();
    }

    public function updateProduct()
    {
        $this->form->update();
        Flux::modal('edit-product')->close();
        session()->flash('warning', 'Data berhasil diupdate');
        $this->redirectRoute('product', navigate: true);
    }

    #[On('confirm-delete-product')]
    public function confirmDelete($id)
    {
        // dd($id);
        $product = product::findOrFail($id);
        $this->form->setProduct($product);

        Flux::modal('delete-product')->show();
    }
    public function deleteProduct()
    {
        $this->form->product->delete();

        Flux::modal('delete-product')->close();
        session()->flash('success', 'Data berhasil dihapus');
        $this->redirectRoute('product', navigate: true);
    }
};
?>

<div>
    <flux:modal name="edit-product" class="md:w-150">

        <form class="space-y-8" wire:submit.prevent="updateProduct">
            <div class="space-y-4">
               <flux:heading size="lg" class="text-zinc-90 dark:text-white">Update Data product</flux:heading>
               <flux:text class="text-zinc-90 dark:text-white">merubah data product </flux:text>
               <flux:separator variant="light" />
            </div>
            {{-- form Field --}}
            <div class="space-y-6">
                <flux:input wire:model="form.name" label="Nama product" placeholder="Masukkan Nama product" wire:dirty.class="ring-1 ring-yellow-400" class="dark:bg-zinc-900"/>
                <flux:select wire:model="form.category_id" wire:change="updateFormCategory($event.target.value)" label="Kategori" wire:dirty.class="ring-1 ring-yellow-400" class="dark:bg-zinc-900">
                    <flux:select.option value="">Pilih Kategori</flux:select.option>
                    @foreach ($this->categories as $category)
                        <flux:select.option value="{{ $category->id }}">{{ $category->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:select wire:model="form.subcategory_id" label="Subkategori" wire:dirty.class="ring-1 ring-yellow-400" class="dark:bg-zinc-900">
                    <flux:select.option value="">Pilih Subkategori</flux:select.option>
                    @foreach ($this->subcategories as $subcategory)
                        <flux:select.option value="{{ $subcategory->id }}">{{ $subcategory->name }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>
            {{-- end form field --}}
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-600">
                <flux:modal.close>
                    <flux:button variant="primary" color="amber" size="sm">Batal</flux:button>
                </flux:modal.close>
                <flux:button variant="primary" color="fuchsia" size="sm" type="submit">Update</flux:button>
            </div>
        </form>
    </flux:modal>
                {{-- <div wire:show="$dirty" class="text-sm text-yellow-500">Data belum di rubah</div>

                 <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-600">
                 <flux:modal.close>                       <flux:button variant="primary" color="amber" size="sm">cancel</flux:button>
                    </flux:modal.close>
                <flux:button variant="primary" color="fuchsia" size="sm" type="submit">Update</flux:button>


    </flux:modal> --}}
    {{-- delete product---}}
    <flux:modal name="delete-product" class="md:w-150">
        <div class="space-y-4">
            <flux:heading size="lg" class="text-zinc-90 dark:text-white">Hapus Data product?</flux:heading>
            <flux:text class="text-zinc-90 dark:text-white">Apakah Anda yakin ingin menghapus data product ini?</flux:text>

{{--footer--}}
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-600">
            <flux:modal.close>
                <flux:button variant="primary" >Batal</flux:button>
            </flux:modal.close>
            <flux:button variant="danger"  wire:click="deleteProduct">Hapus</flux:button>
        </div>
    </flux:modal>
</div>
