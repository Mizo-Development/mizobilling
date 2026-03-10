<x-app-layout pageTitle="Services">
    <div class="mb-5">
        <h2 class="text-xl font-semibold">Services</h2>
        <p class="text-[13px] text-gray-500 dark:text-gray-400 mt-0.5">{{ $services->count() }} service{{ $services->count() !== 1 ? 's' : '' }}{{ $orders->where('status', 'pending')->count() ? ', ' . $orders->where('status', 'pending')->count() . ' pending' : '' }}</p>
    </div>

    @if($orders->where('status', 'pending')->count())
    <div class="bg-yellow-50 dark:bg-yellow-500/10 border border-yellow-200 dark:border-yellow-500/20 rounded-lg overflow-hidden mb-4">
        <div class="px-4 py-2.5 border-b border-yellow-200/60 dark:border-yellow-500/20">
            <h3 class="text-[13px] font-medium text-yellow-800 dark:text-yellow-400">Pending Orders</h3>
        </div>
        <table class="w-full">
            <thead>
                <tr class="border-b border-yellow-100 dark:border-yellow-500/10">
                    <th class="text-left px-4 py-2 text-[11px] font-medium text-yellow-700 dark:text-yellow-400 uppercase tracking-wider">Order</th>
                    <th class="text-left px-4 py-2 text-[11px] font-medium text-yellow-700 dark:text-yellow-400 uppercase tracking-wider">Product</th>
                    <th class="text-right px-4 py-2 text-[11px] font-medium text-yellow-700 dark:text-yellow-400 uppercase tracking-wider">Price</th>
                    <th class="text-right px-4 py-2 text-[11px] font-medium text-yellow-700 dark:text-yellow-400 uppercase tracking-wider">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-yellow-100 dark:divide-yellow-500/10">
                @foreach($orders->where('status', 'pending') as $order)
                    <tr>
                        <td class="px-4 py-2.5 text-[13px] font-medium text-yellow-900 dark:text-yellow-300">#{{ $order->order_number }}</td>
                        <td class="px-4 py-2.5 text-[13px] text-yellow-800 dark:text-yellow-400">{{ $order->product->name }}</td>
                        <td class="px-4 py-2.5 text-[13px] text-right font-medium text-yellow-900 dark:text-yellow-300">${{ number_format($order->amount, 2) }}/{{ str_replace('_', ' ', $order->billing_cycle) }}</td>
                        <td class="px-4 py-2.5 text-[13px] text-right text-yellow-700 dark:text-yellow-400">{{ $order->created_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($services->isEmpty() && $orders->where('status', 'pending')->isEmpty())
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 p-10 text-center">
            <p class="text-[13px] text-gray-400 dark:text-gray-500 mb-3">No services yet.</p>
            <a href="{{ route('store') }}" class="px-3 py-1.5 bg-blue-600 text-white text-[13px] font-medium rounded-md hover:bg-blue-700">Browse Store</a>
        </div>
    @elseif($services->count())
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-700/50">
                        <th class="text-left px-4 py-2.5 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Product</th>
                        <th class="text-left px-4 py-2.5 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">IP / Host</th>
                        <th class="text-left px-4 py-2.5 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="text-right px-4 py-2.5 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Price</th>
                        <th class="text-right px-4 py-2.5 text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Due</th>
                        <th class="px-4 py-2.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                    @foreach($services as $svc)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                            <td class="px-4 py-3">
                                <div class="text-[13px] font-medium">{{ $svc->product->name }}</div>
                                <div class="text-[11px] text-gray-500 dark:text-gray-400">{{ $svc->product->category->name }}</div>
                            </td>
                            <td class="px-4 py-3 text-[13px] text-gray-500 dark:text-gray-400 font-mono">
                                {{ $svc->ip_address ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-[12px] font-medium
                                    {{ $svc->status === 'active' ? 'text-green-600 dark:text-green-400' : '' }}
                                    {{ $svc->status === 'provisioning' ? 'text-blue-600 dark:text-blue-400' : '' }}
                                    {{ $svc->status === 'suspended' ? 'text-red-600 dark:text-red-400' : '' }}
                                    {{ $svc->status === 'pending' ? 'text-yellow-600 dark:text-yellow-400' : '' }}
                                    {{ $svc->status === 'error' ? 'text-red-600 dark:text-red-400' : '' }}
                                    {{ in_array($svc->status, ['terminated','cancelled']) ? 'text-gray-500 dark:text-gray-400' : '' }}">
                                    {{ $svc->status === 'provisioning' ? 'Setting up…' : ucfirst($svc->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-[13px] text-right font-medium">${{ number_format($svc->amount, 2) }}</td>
                            <td class="px-4 py-3 text-[13px] text-right text-gray-500 dark:text-gray-400">{{ $svc->next_due_date ? $svc->next_due_date->format('M d') : '-' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('services.show', $svc) }}" class="px-2.5 py-1 text-[12px] font-medium rounded-md bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600">Manage</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-app-layout>
