<x-app-layout pageTitle="Order — {{ $product->name }}">
    <div class="mb-5">
        <a href="{{ route('store') }}" class="text-[13px] text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">← Back to Store</a>
        <h2 class="text-xl font-semibold mt-1">{{ $product->name }}</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 p-4">
                <h3 class="text-[13px] font-medium mb-3">Product Details</h3>
                <div class="grid grid-cols-2 gap-3 text-[13px]">
                    @if($product->cpu)<div><span class="text-gray-500 dark:text-gray-400">CPU:</span> <span class="font-medium">{{ $product->cpu }}</span></div>@endif
                    @if($product->ram)<div><span class="text-gray-500 dark:text-gray-400">RAM:</span> <span class="font-medium">{{ $product->ram }}</span></div>@endif
                    @if($product->disk)<div><span class="text-gray-500 dark:text-gray-400">Storage:</span> <span class="font-medium">{{ $product->disk }}</span></div>@endif
                    @if($product->bandwidth)<div><span class="text-gray-500 dark:text-gray-400">Bandwidth:</span> <span class="font-medium">{{ $product->bandwidth }}</span></div>@endif
                </div>
                @if($product->description)
                    <p class="text-[13px] text-gray-500 dark:text-gray-400 mt-3">{{ $product->description }}</p>
                @endif
            </div>
        </div>

        <div>
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 p-4">
                <h3 class="text-[13px] font-medium mb-3">Summary</h3>
                <form method="POST" action="{{ route('order.store') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="mb-3">
                        <label class="block text-[12px] font-medium text-gray-500 dark:text-gray-400 mb-1">Billing Cycle</label>
                        <select name="billing_cycle" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 text-[13px] focus:ring-blue-500 focus:border-blue-500 py-1.5">
                            @foreach($cycles as $val => $label)
                                <option value="{{ $val }}" {{ $product->billing_cycle === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="border-t border-gray-100 dark:border-gray-700/50 pt-3 space-y-1.5 text-[13px]">
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Price</span><span class="font-medium">${{ number_format($product->price, 2) }}</span></div>
                        @if($product->setup_fee > 0)
                            <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Setup</span><span class="font-medium">${{ number_format($product->setup_fee, 2) }}</span></div>
                        @endif
                        <div class="flex justify-between border-t border-gray-100 dark:border-gray-700/50 pt-2 font-semibold">
                            <span>Total</span>
                            <span>${{ number_format($product->price + $product->setup_fee, 2) }}</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full mt-4 px-3 py-2 bg-blue-600 text-white text-[13px] font-medium rounded-md hover:bg-blue-700">
                        Place Order
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
