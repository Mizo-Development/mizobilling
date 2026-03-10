<x-app-layout pageTitle="Order - {{ $product->name }}">
    <div class="mb-8">
        <a href="{{ route('store') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300">← Back to Store</a>
        <h2 class="text-2xl font-bold mt-2">Order: {{ $product->name }}</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
                <h3 class="font-semibold mb-4">Product Details</h3>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    @if($product->cpu)<div class="text-sm"><span class="text-gray-500 dark:text-gray-400">CPU:</span> <span class="font-medium">{{ $product->cpu }}</span></div>@endif
                    @if($product->ram)<div class="text-sm"><span class="text-gray-500 dark:text-gray-400">RAM:</span> <span class="font-medium">{{ $product->ram }}</span></div>@endif
                    @if($product->disk)<div class="text-sm"><span class="text-gray-500 dark:text-gray-400">Storage:</span> <span class="font-medium">{{ $product->disk }}</span></div>@endif
                    @if($product->bandwidth)<div class="text-sm"><span class="text-gray-500 dark:text-gray-400">Bandwidth:</span> <span class="font-medium">{{ $product->bandwidth }}</span></div>@endif
                </div>
                @if($product->description)
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $product->description }}</p>
                @endif
            </div>
        </div>

        <div>
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
                <h3 class="font-semibold mb-4">Order Summary</h3>
                <form method="POST" action="{{ route('order.store') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Billing Cycle</label>
                        <select name="billing_cycle" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 text-sm focus:ring-blue-500 focus:border-blue-500">
                            @foreach($cycles as $val => $label)
                                <option value="{{ $val }}" {{ $product->billing_cycle === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="border-t border-gray-100 dark:border-gray-800 pt-4 space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Price</span><span class="font-medium">${{ number_format($product->price, 2) }}</span></div>
                        @if($product->setup_fee > 0)
                            <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Setup Fee</span><span class="font-medium">${{ number_format($product->setup_fee, 2) }}</span></div>
                        @endif
                        <div class="flex justify-between border-t border-gray-100 dark:border-gray-800 pt-2 text-base font-bold">
                            <span>Total Due</span>
                            <span>${{ number_format($product->price + $product->setup_fee, 2) }}</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full mt-6 px-4 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700">
                        Place Order
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
