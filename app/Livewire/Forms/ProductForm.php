<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\Product;
// use Illuminate\Validation\Rule;




class ProductForm extends Form
{
    public ?Product $product = null;
    public ?int $category_id = null;
    public ?int $subcategory_id = null;
    public string $name = '';

    protected function rules()
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'required|exists:subcategories,id',
            'name' => 'required|string|max:255',
        ];
    }

    public function setProduct(Product $product)
    {
        $this->product = $product;
        $this->category_id = $product->subcategory->category_id;
        $this->subcategory_id = $product->subcategory_id;
        $this->name= $product->name;
    }

    public function store()
    {
        $this->validate();

        Product::create($this->only([
            'category_id',
            'subcategory_id',
            'name',
        ]));

        $this->reset();
    }
    public function update()
    {
        $this->validate();

        $this->product->update($this->only([
            'category_id',
            'subcategory_id',
            'name',
        ]));
        $this->reset();
        $this->product = null;
    }

}
