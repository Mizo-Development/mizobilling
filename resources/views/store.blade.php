<x-app-layout pageTitle="Store">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Store</h2>
        <p class="text-sm text-gray-500 dark:text-gray-300 mt-1">Browse available products</p>
    </div>

    <div class="flex flex-wrap gap-2 mb-6">
        <a href="{{ route('store') }}" class="px-4 py-2 text-sm font-semibold rounded {{ !$categorySlug ? 'bg-cyan-600 text-white' : 'text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">All</a>
        @foreach($categories as $cat)
            <a href="{{ route('store', ['category' => $cat->slug]) }}" class="px-4 py-2 text-sm font-semibold rounded {{ $categorySlug === $cat->slug ? 'bg-cyan-600 text-white' : 'text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">{{ $cat->name }}</a>
        @endforeach
    </div>

    @if($products->isEmpty())
        <div class="bg-white dark:bg-gray-700 rounded shadow-md p-10 text-center">
            <p class="text-sm text-gray-400">No products available.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($products as $product)
                <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 border-b border-gray-200 dark:border-gray-950">
                        <span class="text-xs font-semibold uppercase tracking-wide text-cyan-600 dark:text-cyan-400">{{ $product->category->name }}</span>
                        <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-200 mt-1">{{ $product->name }}</h3>
                    </div>
                    <div class="px-4 py-3">
                        @if($product->description)
                            <p class="text-sm text-gray-500 dark:text-gray-300 mb-3">{{ Str::limit($product->description, 100) }}</p>
                        @endif
                        <div class="space-y-1 text-sm">
                            @if($product->cpu)<div class="flex justify-between"><span class="text-xs text-gray-500 dark:text-gray-300">CPU</span><span class="font-medium">{{ $product->cpu }}</span></div>@endif
                            @if($product->ram)<div class="flex justify-between"><span class="text-xs text-gray-500 dark:text-gray-300">RAM</span><span class="font-medium">{{ $product->ram }}</span></div>@endif
                            @if($product->disk)<div class="flex justify-between"><span class="text-xs text-gray-500 dark:text-gray-300">Disk</span><span class="font-medium">{{ $product->disk }}</span></div>@endif
                            @if($product->bandwidth)<div class="flex justify-between"><span class="text-xs text-gray-500 dark:text-gray-300">Bandwidth</span><span class="font-medium">{{ $product->bandwidth }}</span></div>@endif
                        </div>
                    </div>
                    <div class="px-4 py-3 border-t border-gray-100 dark:border-transparent flex items-center justify-between">
                        <div>
                            <span class="text-2xl font-bold">${{ number_format($product->price, 2) }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-300">/{{ str_replace('_', ' ', $product->billing_cycle) }}</span>
                            @if($product->setup_fee > 0)
                                <div class="text-xs text-gray-400">+ ${{ number_format($product->setup_fee, 2) }} setup</div>
                            @endif
                        </div>
                        @if($product->inStock())
                            <a href="{{ route('order.create', ['product' => $product->id]) }}" class="px-4 py-2 bg-cyan-600 text-white rounded hover:bg-cyan-500 font-semibold text-sm">Order</a>
                        @else
                            <span class="px-4 py-2 bg-gray-500 text-gray-50 rounded font-semibold text-sm">Out of Stock</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
