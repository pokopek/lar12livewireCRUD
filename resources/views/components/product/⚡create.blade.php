<?php

use Livewire\Component;
use App\Livewire\Forms\ProductForm;
use App\Models\Category;
use App\Models\Subcategory;
// use App\Models\Product;
// use Illuminate\Validation\Rule;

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

    public function save()
    {
        $this->form->store();


        Flux::modal('create-product')->close();
        //    dd($this->form);
        session()->flash('success','Data product berhasil ditambahkan');
        $this->redirectRoute('product',navigate: true);
    }
    //  public function render()
    // {
    //     $categories = \App\Models\Category::all();    //     return view('components.product.create',compact('categories'));
    // }
    // // public ProductForm $form;
    // public function save()
    // {
    //     $this->form->store();
    //     Flux::modal('create-product')->close();
    //     session()->flash('success','Data product berhasil ditambahkan');
    //     $this->redirectRoute('product',navigate: true);

    // }
};
?>

<div>
    <flux:modal name="create-product" class="md:w-150">
        <form wire:submit.prevent="save" class="space-y-6">

            <div class="space-y-2">
                <flux:heading size="lg">Tambah Product</flux:heading>
                <flux:text>Isi data product baru</flux:text>
                <flux:separator variant="light" />
            </div>

                 <flux:input wire:model.live="form.name" label="Nama Product" placeholder="Masukkan nama product" />

                 <flux:select wire:model.live="form.category_id" label="Kategori">
                    <flux:select.option value="">pilih kategori</flux:select.option>
                    @foreach ($this->categories as $category)
                        <flux:select.option value="{{ $category->id }}">{{ $category->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model.live="form.subcategory_id" label="Subkategori">
                    <flux:select.option value="">pilih subkategori</flux:select.option>
                    @foreach ($this->subcategories as $subcategory)
                        <flux:select.option value="{{ $subcategory->id }}">{{ $subcategory->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <div class="flex justify-end gap-3 pt-4 border-t">

                <flux:modal.close>
                       <flux:button variant="ghost">Batal</flux:button>
                </flux:modal.close>
                <flux:button type ="submit" variant="primary">Simpan</flux:button>
                </div>



</form>
</flux:modal>
</div>
