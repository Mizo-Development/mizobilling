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

                        <!-- Coupon Code -->
                        <div class="mb-4">
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300 mb-1">Coupon Code</label>
                            <div class="flex gap-2">
                                <input type="text" name="coupon_code" id="coupon_code" placeholder="Enter code" class="flex-1 rounded border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm focus:ring-cyan-500 focus:border-cyan-500 py-2 uppercase">
                                <button type="button" id="apply_coupon" class="px-3 py-2 bg-gray-600 text-white rounded hover:bg-gray-500 text-sm font-medium">Apply</button>
                            </div>
                            <div id="coupon_message" class="mt-1 text-sm hidden"></div>
                        </div>

                        <div class="border-t border-gray-100 dark:border-transparent pt-3 space-y-2 text-sm">
                            <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-300">Price</span><span class="font-medium">${{ number_format($product->price, 2) }}</span></div>
                            @if($product->setup_fee > 0)
                                <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-300">Setup</span><span class="font-medium">${{ number_format($product->setup_fee, 2) }}</span></div>
                            @endif
                            <div id="discount_row" class="flex justify-between text-green-500 hidden">
                                <span>Discount</span>
                                <span id="discount_amount">-$0.00</span>
                            </div>
                            <div class="flex justify-between border-t border-gray-100 dark:border-transparent pt-2 font-semibold">
                                <span>Total</span>
                                <span id="order_total">${{ number_format($product->price + $product->setup_fee, 2) }}</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full mt-4 px-4 py-2 bg-cyan-600 text-white rounded hover:bg-cyan-500 font-semibold text-sm">
                            Place Order
                        </button>
                    </form>

                    <script>
                    document.getElementById('apply_coupon').addEventListener('click', function() {
                        const code = document.getElementById('coupon_code').value.trim();
                        const msg = document.getElementById('coupon_message');
                        const discountRow = document.getElementById('discount_row');

                        if (!code) { msg.textContent = 'Please enter a coupon code.'; msg.className = 'mt-1 text-sm text-red-400'; return; }

                        fetch('{{ route("coupon.validate") }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                            body: JSON.stringify({ code: code, product_id: {{ $product->id }} })
                        })
                        .then(r => r.json())
                        .then(data => {
                            msg.classList.remove('hidden');
                            if (data.valid) {
                                msg.className = 'mt-1 text-sm text-green-400';
                                msg.textContent = data.message;
                                discountRow.classList.remove('hidden');
                                document.getElementById('discount_amount').textContent = '-$' + data.discount;
                                document.getElementById('order_total').textContent = '$' + data.new_total;
                            } else {
                                msg.className = 'mt-1 text-sm text-red-400';
                                msg.textContent = data.message;
                                discountRow.classList.add('hidden');
                                document.getElementById('order_total').textContent = '${{ number_format($product->price + $product->setup_fee, 2) }}';
                            }
                        })
                        .catch(() => { msg.className = 'mt-1 text-sm text-red-400'; msg.textContent = 'Failed to validate coupon.'; msg.classList.remove('hidden'); });
                    });
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
