<x-app-layout pageTitle="Dashboard">
    <div class="mb-8">
        <h2 class="text-2xl font-bold">Welcome back, {{ auth()->user()->name }}</h2>
        <p class="text-sm text-gray-500 mt-1">Here's what's happening with your account</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="text-sm font-medium text-gray-500">Active Services</div>
            <div class="text-2xl font-bold mt-1">{{ $activeServices }}</div>
            <a href="{{ route('services.index') }}" class="text-xs text-blue-600 mt-1 inline-block">View all →</a>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="text-sm font-medium text-gray-500">Credits</div>
            <div class="text-2xl font-bold text-green-600 mt-1">${{ number_format($user->balance ?? 0, 2) }}</div>
            <div class="text-xs text-gray-400 mt-1">account balance</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="text-sm font-medium text-gray-500">Amount Due</div>
            <div class="text-2xl font-bold text-amber-600 mt-1">${{ number_format($amountDue, 2) }}</div>
            <div class="text-xs text-gray-400 mt-1">awaiting payment</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="text-sm font-medium text-gray-500">Invoices</div>
            <div class="text-2xl font-bold mt-1">{{ $totalInvoices }}</div>
            <div class="text-xs {{ $overdueCount > 0 ? 'text-red-500' : 'text-gray-400' }} mt-1">{{ $overdueCount }} overdue</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <a href="{{ route('store') }}">
                <div class="text-sm font-medium text-gray-500">Need more?</div>
                <div class="text-lg font-bold text-blue-600 mt-1">Browse Store →</div>
                <div class="text-xs text-gray-400 mt-1">order new services</div>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-semibold">My Services</h3>
                <a href="{{ route('services.index') }}" class="text-sm text-blue-600">View all</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentServices as $svc)
                    <div class="flex items-center justify-between px-6 py-3">
                        <div>
                            <div class="text-sm font-medium">{{ $svc->product->name }}</div>
                            <div class="text-xs text-gray-500">{{ $svc->product->category->name }}{{ $svc->ip_address ? ' · '.$svc->ip_address : '' }}</div>
                        </div>
                        <span class="px-2 py-0.5 text-xs rounded-full {{ $svc->status === 'active' ? 'bg-green-50 text-green-700' : ($svc->status === 'suspended' ? 'bg-red-50 text-red-700' : 'bg-gray-100 text-gray-600') }}">
                            {{ ucfirst($svc->status) }}
                        </span>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-gray-400">No services yet — <a href="{{ route('store') }}" class="text-blue-600">browse store</a></div>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-semibold">Recent Invoices</h3>
                <a href="{{ route('invoices.index') }}" class="text-sm text-blue-600">View all</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentInvoices as $inv)
                    <a href="{{ route('invoices.show', $inv) }}" class="flex items-center justify-between px-6 py-3 hover:bg-gray-50">
                        <div>
                            <div class="text-sm font-medium">{{ $inv->invoice_number }}</div>
                            <div class="text-xs text-gray-500">{{ $inv->due_date->format('M d, Y') }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-medium">${{ number_format($inv->total, 2) }}</div>
                            <span class="px-2 py-0.5 text-xs rounded-full {{ $inv->status === 'paid' ? 'bg-green-50 text-green-700' : ($inv->status === 'overdue' ? 'bg-red-50 text-red-700' : 'bg-blue-50 text-blue-700') }}">
                                {{ ucfirst($inv->status) }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-gray-400">No invoices yet</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
