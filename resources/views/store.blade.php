<x-app-layout pageTitle="Store">
    <div class="mb-8">
        <h2 class="text-2xl font-bold">Store</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Browse our hosting products</p>
    </div>

    {{-- Category tabs --}}
    <div class="flex flex-wrap gap-2 mb-8">
        <a href="{{ route('store') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ !$categorySlug ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800' }}">All</a>
        @foreach($categories as $cat)
            <a href="{{ route('store', ['category' => $cat->slug]) }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ $categorySlug === $cat->slug ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800' }}">{{ $cat->name }}</a>
        @endforeach
    </div>

    @if($products->isEmpty())
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-12 text-center">
            <p class="text-gray-400 dark:text-gray-500">No products available in this category.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $product)
                <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <span class="text-xs font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 px-2 py-1 rounded-full">{{ $product->category->name }}</span>
                                <h3 class="text-lg font-bold mt-2">{{ $product->name }}</h3>
                            </div>
                        </div>
                        @if($product->description)
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">{{ Str::limit($product->description, 100) }}</p>
                        @endif
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            @if($product->cpu)
                                <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                    <svg class="w-4 h-4 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                                    {{ $product->cpu }}
                                </div>
                            @endif
                            @if($product->ram)
                                <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                    <svg class="w-4 h-4 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                    {{ $product->ram }}
                                </div>
                            @endif
                            @if($product->disk)
                                <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                    <svg class="w-4 h-4 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>
                                    {{ $product->disk }}
                                </div>
                            @endif
                            @if($product->bandwidth)
                                <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                    <svg class="w-4 h-4 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    {{ $product->bandwidth }}
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between">
                        <div>
                            <span class="text-2xl font-bold">${{ number_format($product->price, 2) }}</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">/{{ str_replace('_', ' ', $product->billing_cycle) }}</span>
                            @if($product->setup_fee > 0)
                                <div class="text-xs text-gray-400 dark:text-gray-500">+ ${{ number_format($product->setup_fee, 2) }} setup</div>
                            @endif
                        </div>
                        @if($product->inStock())
                            <a href="{{ route('order.create', ['product' => $product->id]) }}" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">Order Now</a>
                        @else
                            <span class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400 text-sm font-medium rounded-lg">Out of Stock</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
