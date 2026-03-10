<x-app-layout pageTitle="My Services">
    <div class="mb-8">
        <h2 class="text-2xl font-bold">My Services</h2>
        <p class="text-sm text-gray-500 mt-1">{{ $services->count() }} services</p>
    </div>

    @if($services->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
            <p class="text-gray-400 mb-4">You don't have any services yet.</p>
            <a href="{{ route('store') }}" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">Browse Store</a>
        </div>
    @else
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
                                    {{ $svc->status === 'suspended' ? 'bg-red-50 text-red-700' : '' }}
                                    {{ $svc->status === 'pending' ? 'bg-yellow-50 text-yellow-700' : '' }}
                                    {{ in_array($svc->status, ['terminated','cancelled']) ? 'bg-gray-100 text-gray-500' : '' }}">
                                    {{ ucfirst($svc->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-right font-medium">${{ number_format($svc->amount, 2) }}</td>
                            <td class="px-6 py-4 text-sm text-right text-gray-600">{{ $svc->next_due_date ? $svc->next_due_date->format('M d, Y') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-app-layout>
