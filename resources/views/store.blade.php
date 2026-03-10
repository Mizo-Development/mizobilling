<x-app-layout pageTitle="Store">
    <div class="mb-5">
        <h2 class="text-xl font-semibold">Store</h2>
        <p class="text-[13px] text-gray-500 dark:text-gray-400 mt-0.5">Browse available products</p>
    </div>

    <div class="flex flex-wrap gap-1.5 mb-5">
        <a href="{{ route('store') }}" class="px-3 py-1.5 rounded-md text-[13px] font-medium {{ !$categorySlug ? 'bg-blue-600 text-white' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200/60 dark:hover:bg-gray-700/50' }}">All</a>
        @foreach($categories as $cat)
            <a href="{{ route('store', ['category' => $cat->slug]) }}" class="px-3 py-1.5 rounded-md text-[13px] font-medium {{ $categorySlug === $cat->slug ? 'bg-blue-600 text-white' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200/60 dark:hover:bg-gray-700/50' }}">{{ $cat->name }}</a>
        @endforeach
    </div>

    @if($products->isEmpty())
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 p-10 text-center">
            <p class="text-[13px] text-gray-400 dark:text-gray-500">No products available.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach($products as $product)
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 overflow-hidden">
                    <div class="p-4">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <span class="text-[11px] font-medium text-blue-600 dark:text-blue-400 uppercase tracking-wider">{{ $product->category->name }}</span>
                                <h3 class="text-[15px] font-semibold mt-0.5">{{ $product->name }}</h3>
                            </div>
                        </div>
                        @if($product->description)
                            <p class="text-[13px] text-gray-500 dark:text-gray-400 mb-3 leading-relaxed">{{ Str::limit($product->description, 100) }}</p>
                        @endif
                        <div class="grid grid-cols-2 gap-2 text-[12px] text-gray-500 dark:text-gray-400">
                            @if($product->cpu)<div>CPU: <span class="text-gray-800 dark:text-gray-200 font-medium">{{ $product->cpu }}</span></div>@endif
                            @if($product->ram)<div>RAM: <span class="text-gray-800 dark:text-gray-200 font-medium">{{ $product->ram }}</span></div>@endif
                            @if($product->disk)<div>Disk: <span class="text-gray-800 dark:text-gray-200 font-medium">{{ $product->disk }}</span></div>@endif
                            @if($product->bandwidth)<div>BW: <span class="text-gray-800 dark:text-gray-200 font-medium">{{ $product->bandwidth }}</span></div>@endif
                        </div>
                    </div>
                    <div class="px-4 py-3 bg-gray-50 dark:bg-gray-750 border-t border-gray-100 dark:border-gray-700/50 flex items-center justify-between">
                        <div>
                            <span class="text-lg font-semibold">${{ number_format($product->price, 2) }}</span>
                            <span class="text-[12px] text-gray-500 dark:text-gray-400">/{{ str_replace('_', ' ', $product->billing_cycle) }}</span>
                            @if($product->setup_fee > 0)
                                <div class="text-[11px] text-gray-400 dark:text-gray-500">+ ${{ number_format($product->setup_fee, 2) }} setup</div>
                            @endif
                        </div>
                        @if($product->inStock())
                            <a href="{{ route('order.create', ['product' => $product->id]) }}" class="px-3 py-1.5 bg-blue-600 text-white text-[13px] font-medium rounded-md hover:bg-blue-700">Order</a>
                        @else
                            <span class="px-3 py-1.5 bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400 text-[13px] font-medium rounded-md">Out of Stock</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
