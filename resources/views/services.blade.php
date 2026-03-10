<x-app-layout pageTitle="My Services">
    <div class="mb-8">
        <h2 class="text-2xl font-bold">My Services</h2>
        <p class="text-sm text-gray-500 mt-1">{{ $services->count() }} service{{ $services->count() !== 1 ? 's' : '' }}{{ $orders->where('status', 'pending')->count() ? ', ' . $orders->where('status', 'pending')->count() . ' pending' : '' }}</p>
    </div>

    {{-- Pending Orders --}}
    @if($orders->where('status', 'pending')->count())
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl overflow-hidden mb-6">
        <div class="px-6 py-3 border-b border-yellow-200">
            <h3 class="text-sm font-semibold text-yellow-800"><i class="fas fa-clock mr-1"></i> Pending Orders</h3>
        </div>
        <table class="w-full">
            <thead>
                <tr class="border-b border-yellow-100">
                    <th class="text-left px-6 py-3 text-xs font-medium text-yellow-700 uppercase">Order #</th>
                    <th class="text-left px-6 py-3 text-xs font-medium text-yellow-700 uppercase">Product</th>
                    <th class="text-left px-6 py-3 text-xs font-medium text-yellow-700 uppercase">Status</th>
                    <th class="text-right px-6 py-3 text-xs font-medium text-yellow-700 uppercase">Price</th>
                    <th class="text-right px-6 py-3 text-xs font-medium text-yellow-700 uppercase">Ordered</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-yellow-100">
                @foreach($orders->where('status', 'pending') as $order)
                    <tr>
                        <td class="px-6 py-4 text-sm font-medium text-yellow-900">#{{ $order->order_number }}</td>
                        <td class="px-6 py-4 text-sm text-yellow-800">{{ $order->product->name }}</td>
                        <td class="px-6 py-4"><span class="px-2 py-0.5 text-xs rounded-full font-medium bg-yellow-100 text-yellow-800">Awaiting Provisioning</span></td>
                        <td class="px-6 py-4 text-sm text-right font-medium text-yellow-900">${{ number_format($order->amount, 2) }}/{{ str_replace('_', ' ', $order->billing_cycle) }}</td>
                        <td class="px-6 py-4 text-sm text-right text-yellow-700">{{ $order->created_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    {{-- Active Services --}}
    @if($services->isEmpty() && $orders->where('status', 'pending')->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
            <p class="text-gray-400 mb-4">You don't have any services yet.</p>
            <a href="{{ route('store') }}" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">Browse Store</a>
        </div>
    @elseif($services->count())
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Category</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">IP / Hostname</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="text-right px-6 py-3 text-xs font-medium text-gray-500 uppercase">Price</th>
                        <th class="text-right px-6 py-3 text-xs font-medium text-gray-500 uppercase">Next Due</th>
                        <th class="text-right px-6 py-3 text-xs font-medium text-gray-500 uppercase"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($services as $svc)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium">{{ $svc->product->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $svc->product->category->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $svc->ip_address ?? '-' }}
                                @if($svc->hostname)<div class="text-xs text-gray-400">{{ $svc->hostname }}</div>@endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 text-xs rounded-full font-medium
                                    {{ $svc->status === 'active' ? 'bg-green-50 text-green-700' : '' }}
                                    {{ $svc->status === 'provisioning' ? 'bg-blue-50 text-blue-700' : '' }}
                                    {{ $svc->status === 'suspended' ? 'bg-red-50 text-red-700' : '' }}
                                    {{ $svc->status === 'pending' ? 'bg-yellow-50 text-yellow-700' : '' }}
                                    {{ $svc->status === 'error' ? 'bg-red-50 text-red-700' : '' }}
                                    {{ in_array($svc->status, ['terminated','cancelled']) ? 'bg-gray-100 text-gray-500' : '' }}">
                                    {{ $svc->status === 'provisioning' ? 'Setting up...' : ucfirst($svc->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-right font-medium">${{ number_format($svc->amount, 2) }}</td>
                            <td class="px-6 py-4 text-sm text-right text-gray-600">{{ $svc->next_due_date ? $svc->next_due_date->format('M d, Y') : '-' }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('services.show', $svc) }}" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 btn-animated">Manage</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-app-layout>
