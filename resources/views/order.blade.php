<x-app-layout pageTitle="Order — {{ $product->name }}">
    <div class="mb-6">
        <a href="{{ route('store') }}" class="text-sm text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">← Back to Store</a>
        <h2 class="text-2xl font-bold mt-1">{{ $product->name }}</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden">
                <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 border-b border-gray-200 dark:border-gray-950">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-200">Product Details</h3>
                </div>
                <div class="p-4">
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        @if($product->cpu)<div><span class="text-xs text-gray-500 dark:text-gray-300">CPU:</span> <span class="font-medium">{{ $product->cpu }}</span></div>@endif
                        @if($product->ram)<div><span class="text-xs text-gray-500 dark:text-gray-300">RAM:</span> <span class="font-medium">{{ $product->ram }}</span></div>@endif
                        @if($product->disk)<div><span class="text-xs text-gray-500 dark:text-gray-300">Storage:</span> <span class="font-medium">{{ $product->disk }}</span></div>@endif
                        @if($product->bandwidth)<div><span class="text-xs text-gray-500 dark:text-gray-300">Bandwidth:</span> <span class="font-medium">{{ $product->bandwidth }}</span></div>@endif
                    </div>
                    @if($product->description)
                        <p class="text-sm text-gray-500 dark:text-gray-300 mt-3">{{ $product->description }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div>
            <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden">
                <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 border-b border-gray-200 dark:border-gray-950">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-200">Summary</h3>
                </div>
                <div class="p-4">
                    <form method="POST" action="{{ route('order.store') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="mb-4">
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300 mb-1">Billing Cycle</label>
                            <select name="billing_cycle" class="w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm focus:ring-cyan-500 focus:border-cyan-500 py-2">
                                @foreach($cycles as $val => $label)
                                    <option value="{{ $val }}" {{ $product->billing_cycle === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="border-t border-gray-100 dark:border-transparent pt-3 space-y-2 text-sm">
                            <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-300">Price</span><span class="font-medium">${{ number_format($product->price, 2) }}</span></div>
                            @if($product->setup_fee > 0)
                                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-300">Setup</span><span class="font-medium">${{ number_format($product->setup_fee, 2) }}</span></div>
                            @endif
                            <div class="flex justify-between border-t border-gray-100 dark:border-transparent pt-2 font-semibold">
                                <span>Total</span>
                                <span>${{ number_format($product->price + $product->setup_fee, 2) }}</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full mt-4 px-4 py-2 bg-cyan-600 text-white rounded hover:bg-cyan-500 font-semibold text-sm">
                            Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
