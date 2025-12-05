<div>
    <div class="mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-800">Принтеры и расходники</h2>
            <button
                wire:click="openAddProductModal"
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded flex items-center"
            >
                + Добавить товар
            </button>
        </div>

        <div class="bg-white p-4 rounded shadow mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-gray-700 mb-1">Поиск по названию</label>
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Введите название..."
                        class="w-full border rounded px-3 py-2"
                    >
                </div>

                <div>
                    <label class="block text-gray-700 mb-1">Категория</label>
                    <select
                        wire:model.live="categoryFilter"
                        class="w-full border rounded px-3 py-2"
                    >
                        <option value="">Все категории</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 mb-1">Сортировка</label>
                    <div class="flex space-x-2">
                        <button
                            wire:click="sortBy('price')"
                            class="flex-1 border rounded px-3 py-2 {{ $sortField === 'price' ? 'bg-blue-100 border-blue-300' : 'hover:bg-gray-50' }}"
                        >
                            Цена @if($sortField === 'price'){{ $sortDirection === 'asc' ? '↑' : '↓' }}@endif
                        </button>

                        <button
                            wire:click="sortBy('name')"
                            class="flex-1 border rounded px-3 py-2 {{ $sortField === 'name' ? 'bg-blue-100 border-blue-300' : 'hover:bg-gray-50' }}"
                        >
                            Название @if($sortField === 'name'){{ $sortDirection === 'asc' ? '↑' : '↓' }}@endif
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Название</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Цена</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Категория</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Описание</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Действия</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50">
                        @if($editingId === $product->id)
                            <td class="px-6 py-4">
                                <input
                                    type="text"
                                    wire:model="editingName"
                                    class="w-full border rounded px-3 py-1"
                                >
                                @error('editingName')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </td>
                            <td class="px-6 py-4">
                                <input
                                    type="number"
                                    step="0.01"
                                    wire:model="editingPrice"
                                    class="w-full border rounded px-3 py-1"
                                >
                                @error('editingPrice')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </td>
                            <td class="px-6 py-4">
                                <select
                                    wire:model="editingCategoryId"
                                    class="w-full border rounded px-3 py-1"
                                >
                                    <option value="">Выберите категорию</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('editingCategoryId')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </td>
                            <td class="px-6 py-4">
                                <textarea
                                    wire:model="editingDescription"
                                    class="w-full border rounded px-3 py-1"
                                    rows="2"
                                ></textarea>
                                @error('editingDescription')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex space-x-2">
                                    <button
                                        wire:click="save"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded"
                                    >
                                        Сохранить
                                    </button>
                                    <button
                                        wire:click="cancelEdit"
                                        class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded"
                                    >
                                        Отмена
                                    </button>
                                </div>
                            </td>
                        @else
                            <td class="px-6 py-4 font-medium">{{ $product->name }}</td>
                            <td class="px-6 py-4">{{ number_format($product->price, 0, '', ' ') }} ₽</td>
                            <td class="px-6 py-4">
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">
                                    {{ $product->category_name }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $product->description }}</td>
                            <td class="px-6 py-4">
                                <div class="flex space-x-2">
                                    <button
                                        wire:click="edit({{ $product->id }})"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded"
                                    >
                                        Редактировать
                                    </button>
                                    <button
                                        wire:click="deleteProduct({{ $product->id }})"
                                        onclick="return confirm('Удалить товар?')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded"
                                    >
                                        Удалить
                                    </button>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            Товары не найдены
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-6 py-4 border-t">
            {{ $products->links() }}
        </div>
    </div>

    @if($showAddProductModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold">Добавить новый товар</h3>
                </div>

                <form wire:submit.prevent="addProduct">
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-gray-700 mb-1">Название товара *</label>
                            <input
                                type="text"
                                wire:model="newProductName"
                                class="w-full border rounded px-3 py-2"
                                placeholder="Введите название..."
                            >
                            @error('newProductName')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 mb-1">Цена *</label>
                            <input
                                type="number"
                                wire:model="newProductPrice"
                                class="w-full border rounded px-3 py-2"
                                placeholder="0.00"
                            >
                            @error('newProductPrice')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 mb-1">Категория *</label>
                            <select
                                wire:model="newProductCategoryId"
                                class="w-full border rounded px-3 py-2"
                            >
                                <option value="">Выберите категорию</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('newProductCategoryId')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 mb-1">Описание</label>
                            <textarea
                                wire:model="newProductDescription"
                                class="w-full border rounded px-3 py-2"
                                rows="3"
                                placeholder="Описание товара..."
                            ></textarea>
                            @error('newProductDescription')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t flex justify-end space-x-3">
                        <button
                            type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded"
                        >
                            Создать товар
                        </button>
                        <button
                            type="button"
                            wire:click="closeAddProductModal"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded"
                        >
                            Отмена
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
