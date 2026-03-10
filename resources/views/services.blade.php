<x-app-layout pageTitle="Services">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Services</h2>
        <p class="text-sm text-gray-500 dark:text-gray-300 mt-1">{{ $services->count() }} service{{ $services->count() !== 1 ? 's' : '' }}{{ $orders->where('status', 'pending')->count() ? ', ' . $orders->where('status', 'pending')->count() . ' pending' : '' }}</p>
    </div>

    @if($orders->where('status', 'pending')->count())
    <div class="border-l-4 border-yellow-500 bg-yellow-50 dark:bg-yellow-500/15 rounded px-4 py-3 mb-6">
        <h3 class="text-sm font-semibold text-yellow-500 mb-2">Pending Orders</h3>
        <div class="space-y-2">
            @foreach($orders->where('status', 'pending') as $order)
                <div class="flex items-center justify-between text-sm">
                    <div>
                        <span class="font-semibold">#{{ $order->order_number }}</span>
                        <span class="text-gray-500 dark:text-gray-300 ml-2">{{ $order->product->name }}</span>
                    </div>
                    <div class="text-right">
                        <span class="font-semibold">${{ number_format($order->amount, 2) }}/{{ str_replace('_', ' ', $order->billing_cycle) }}</span>
                        <span class="text-xs text-gray-500 dark:text-gray-300 ml-2">{{ $order->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($services->isEmpty() && $orders->where('status', 'pending')->isEmpty())
        <div class="bg-white dark:bg-gray-700 rounded shadow-md p-10 text-center">
            <p class="text-sm text-gray-400 mb-4">No services yet.</p>
            <a href="{{ route('store') }}" class="px-4 py-2 bg-cyan-600 text-white rounded hover:bg-cyan-500 font-semibold text-sm">Browse Store</a>
        </div>
    @elseif($services->count())
        <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-900 border-b border-gray-200 dark:border-gray-950">
                        <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Product</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">IP / Host</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Status</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Price</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Due</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $svc)
                        <tr class="px-4 py-3 border-b border-gray-100 dark:border-transparent hover:border-gray-300 dark:hover:border-gray-500 transition-colors duration-150">
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium">{{ $svc->product->name }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-300">{{ $svc->product->category->name }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-300 font-mono">
                                {{ $svc->ip_address ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-xs font-semibold
                                    {{ $svc->status === 'active' ? 'text-green-500' : '' }}
                                    {{ $svc->status === 'provisioning' ? 'text-cyan-500' : '' }}
                                    {{ $svc->status === 'suspended' ? 'text-red-500' : '' }}
                                    {{ $svc->status === 'pending' ? 'text-yellow-500' : '' }}
                                    {{ $svc->status === 'error' ? 'text-red-500' : '' }}
                                    {{ in_array($svc->status, ['terminated','cancelled']) ? 'text-gray-400' : '' }}">
                                    {{ $svc->status === 'provisioning' ? 'Setting up…' : ucfirst($svc->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-right font-medium">${{ number_format($svc->amount, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-right text-gray-500 dark:text-gray-300">{{ $svc->next_due_date ? $svc->next_due_date->format('M d') : '-' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('services.show', $svc) }}" class="px-4 py-2 bg-gray-500 text-gray-50 rounded hover:bg-gray-400 font-semibold text-xs">Manage</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-app-layout>
