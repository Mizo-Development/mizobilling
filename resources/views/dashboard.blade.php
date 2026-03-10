<x-app-layout pageTitle="Dashboard">
    <div class="mb-8">
        <h2 class="text-2xl font-bold">Welcome back, {{ auth()->user()->name }}</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Here's what's happening with your account</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Active Services</div>
            <div class="text-2xl font-bold mt-1">{{ $activeServices }}</div>
            <a href="{{ route('services.index') }}" class="text-xs text-blue-600 dark:text-blue-400 mt-1 inline-block">View all →</a>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Credits</div>
            <div class="text-2xl font-bold text-green-600 dark:text-green-400 mt-1">${{ number_format($user->balance ?? 0, 2) }}</div>
            <div class="text-xs text-gray-400 dark:text-gray-500 mt-1">account balance</div>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Amount Due</div>
            <div class="text-2xl font-bold text-amber-600 mt-1">${{ number_format($amountDue, 2) }}</div>
            <div class="text-xs text-gray-400 dark:text-gray-500 mt-1">awaiting payment</div>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Invoices</div>
            <div class="text-2xl font-bold mt-1">{{ $totalInvoices }}</div>
            <div class="text-xs {{ $overdueCount > 0 ? 'text-red-500' : 'text-gray-400 dark:text-gray-500' }} mt-1">{{ $overdueCount }} overdue</div>
        </div>
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
            <a href="{{ route('store') }}">
                <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Need more?</div>
                <div class="text-lg font-bold text-blue-600 dark:text-blue-400 mt-1">Browse Store →</div>
                <div class="text-xs text-gray-400 dark:text-gray-500 mt-1">order new services</div>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                <h3 class="font-semibold">My Services</h3>
                <a href="{{ route('services.index') }}" class="text-sm text-blue-600 dark:text-blue-400">View all</a>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-gray-800">
                @forelse($recentServices as $svc)
                    <div class="flex items-center justify-between px-6 py-3">
                        <div>
                            <div class="text-sm font-medium">{{ $svc->product->name }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $svc->product->category->name }}{{ $svc->ip_address ? ' · '.$svc->ip_address : '' }}</div>
                        </div>
                        <span class="px-2 py-0.5 text-xs rounded-full {{ $svc->status === 'active' ? 'bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400' : ($svc->status === 'suspended' ? 'bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400') }}">
                            {{ ucfirst($svc->status) }}
                        </span>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-gray-400 dark:text-gray-500">No services yet — <a href="{{ route('store') }}" class="text-blue-600 dark:text-blue-400">browse store</a></div>
                @endforelse
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                <h3 class="font-semibold">Recent Invoices</h3>
                <a href="{{ route('invoices.index') }}" class="text-sm text-blue-600 dark:text-blue-400">View all</a>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-gray-800">
                @forelse($recentInvoices as $inv)
                    <a href="{{ route('invoices.show', $inv) }}" class="flex items-center justify-between px-6 py-3 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                        <div>
                            <div class="text-sm font-medium">{{ $inv->invoice_number }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $inv->due_date->format('M d, Y') }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-medium">${{ number_format($inv->total, 2) }}</div>
                            <span class="px-2 py-0.5 text-xs rounded-full {{ $inv->status === 'paid' ? 'bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400' : ($inv->status === 'overdue' ? 'bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400' : 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400') }}">
                                {{ ucfirst($inv->status) }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-gray-400 dark:text-gray-500">No invoices yet</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
