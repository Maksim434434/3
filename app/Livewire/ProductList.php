<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductList extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryFilter = '';
    public $sortField = 'name';
    public $sortDirection = 'asc';

    // Редактирование продукта
    public $editingId = null;
    public $editingName = '';
    public $editingPrice = '';
    public $editingCategoryId = '';
    public $editingDescription = '';

    // Добавление нового товара
    public $showAddProductModal = false;
    public $newProductName = '';
    public $newProductPrice = '';
    public $newProductCategoryId = '';
    public $newProductDescription = '';

    // Добавление новой категории
    public $showAddCategoryModal = false;
    public $newCategoryName = '';
    public $newCategoryDescription = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'categoryFilter' => ['except' => ''],
        'sortField' => ['except' => 'name'],
        'sortDirection' => ['except' => 'asc'],
    ];

    protected $rules = [
        'editingName' => 'required|min:3|max:255',
        'editingPrice' => 'required|numeric|min:0.01',
        'editingCategoryId' => 'required|exists:categories,id',
        'editingDescription' => 'nullable|max:1000',

        'newProductName' => 'required|min:3|max:255',
        'newProductPrice' => 'required|numeric|min:0.01',
        'newProductCategoryId' => 'required|exists:categories,id',
        'newProductDescription' => 'nullable|max:1000',

        'newCategoryName' => 'required|min:2|max:255|unique:categories,name',
        'newCategoryDescription' => 'nullable|max:1000',
    ];

    public function render()
    {
        $query = Product::with('category');

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->categoryFilter) {
            $query->where('category_id', $this->categoryFilter);
        }

        if ($this->sortField === 'category') {
            $query->join('categories', 'products.category_id', '=', 'categories.id')
                  ->orderBy('categories.name', $this->sortDirection)
                  ->select('products.*');
        } else {
            $query->orderBy($this->sortField, $this->sortDirection);
        }

        $products = $query->paginate(10);
        $categories = Category::orderBy('name')->get();

        return view('livewire.product-list', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function edit($productId)
    {
        $product = Product::findOrFail($productId);

        $this->editingId = $productId;
        $this->editingName = $product->name;
        $this->editingPrice = $product->price;
        $this->editingCategoryId = $product->category_id;
        $this->editingDescription = $product->description;
    }

    public function cancelEdit()
    {
        $this->editingId = null;
        $this->editingName = '';
        $this->editingPrice = '';
        $this->editingCategoryId = '';
        $this->editingDescription = '';
    }

    public function save()
    {
        $this->validate([
            'editingName' => 'required|min:3|max:255',
            'editingPrice' => 'required|numeric|min:0.01',
            'editingCategoryId' => 'required|exists:categories,id',
            'editingDescription' => 'nullable|max:1000',
        ]);

        $product = Product::findOrFail($this->editingId);
        $product->update([
            'name' => $this->editingName,
            'price' => $this->editingPrice,
            'category_id' => $this->editingCategoryId,
            'description' => $this->editingDescription,
        ]);

        $this->cancelEdit();
        session()->flash('success', 'Товар успешно обновлен!');
    }

    public function deleteProduct($productId)
    {
        $product = Product::findOrFail($productId);
        $product->delete();

        session()->flash('success', 'Товар успешно удален!');

        if ($this->editingId === $productId) {
            $this->cancelEdit();
        }
    }

    public function openAddProductModal()
    {
        $this->showAddProductModal = true;
        $this->newProductName = '';
        $this->newProductPrice = '';
        $this->newProductCategoryId = '';
        $this->newProductDescription = '';
    }

    public function closeAddProductModal()
    {
        $this->showAddProductModal = false;
    }

    public function addProduct()
    {
        $this->validate([
            'newProductName' => 'required|min:3|max:255',
            'newProductPrice' => 'required|numeric|min:0.01',
            'newProductCategoryId' => 'required|exists:categories,id',
            'newProductDescription' => 'nullable|max:1000',
        ]);

        Product::create([
            'name' => $this->newProductName,
            'price' => $this->newProductPrice,
            'category_id' => $this->newProductCategoryId,
            'description' => $this->newProductDescription,
        ]);

        $this->closeAddProductModal();
        session()->flash('success', 'Товар успешно добавлен!');
    }

    public function openAddCategoryModal()
    {
        $this->showAddCategoryModal = true;
        $this->newCategoryName = '';
        $this->newCategoryDescription = '';
    }

    public function closeAddCategoryModal()
    {
        $this->showAddCategoryModal = false;
    }

    public function addCategory()
    {
        $this->validate([
            'newCategoryName' => 'required|min:2|max:255|unique:categories,name',
            'newCategoryDescription' => 'nullable|max:1000',
        ]);

        Category::create([
            'name' => $this->newCategoryName,
            'slug' => Str::slug($this->newCategoryName),
            'description' => $this->newCategoryDescription,
        ]);

        $this->closeAddCategoryModal();
        session()->flash('success', 'Категория успешно создана!');
    }

    public function updated($property)
    {
        if (in_array($property, ['search', 'categoryFilter', 'sortField', 'sortDirection'])) {
            $this->resetPage();
        }
    }
}
