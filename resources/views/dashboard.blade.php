<x-app-layout pageTitle="Dashboard">
    <div class="mb-6">
        <h2 class="text-xl font-semibold">Dashboard</h2>
        <p class="text-[13px] text-gray-500 dark:text-gray-400 mt-0.5">Welcome back, {{ auth()->user()->name }}</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 p-4">
            <div class="text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Services</div>
            <div class="text-2xl font-semibold mt-1">{{ $activeServices }}</div>
            <a href="{{ route('services.index') }}" class="text-[11px] text-blue-600 dark:text-blue-400 mt-1 inline-block">View all →</a>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 p-4">
            <div class="text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Balance</div>
            <div class="text-2xl font-semibold mt-1">${{ number_format($user->balance ?? 0, 2) }}</div>
            <div class="text-[11px] text-gray-400 dark:text-gray-500 mt-1">credits</div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 p-4">
            <div class="text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Due</div>
            <div class="text-2xl font-semibold mt-1">${{ number_format($amountDue, 2) }}</div>
            <div class="text-[11px] {{ $overdueCount > 0 ? 'text-red-500' : 'text-gray-400 dark:text-gray-500' }} mt-1">{{ $overdueCount }} overdue</div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 p-4">
            <div class="text-[11px] font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Invoices</div>
            <div class="text-2xl font-semibold mt-1">{{ $totalInvoices }}</div>
            <a href="{{ route('invoices.index') }}" class="text-[11px] text-blue-600 dark:text-blue-400 mt-1 inline-block">View all →</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50">
            <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700/50 flex items-center justify-between">
                <h3 class="text-[13px] font-medium">Services</h3>
                <a href="{{ route('services.index') }}" class="text-[12px] text-blue-600 dark:text-blue-400">View all</a>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @forelse($recentServices as $svc)
                    <div class="flex items-center justify-between px-4 py-2.5">
                        <div>
                            <div class="text-[13px] font-medium">{{ $svc->product->name }}</div>
                            <div class="text-[11px] text-gray-500 dark:text-gray-400">{{ $svc->product->category->name }}{{ $svc->ip_address ? ' · '.$svc->ip_address : '' }}</div>
                        </div>
                        <span class="text-[11px] font-medium {{ $svc->status === 'active' ? 'text-green-600 dark:text-green-400' : ($svc->status === 'suspended' ? 'text-red-600 dark:text-red-400' : 'text-gray-500 dark:text-gray-400') }}">
                            {{ ucfirst($svc->status) }}
                        </span>
                    </div>
                @empty
                    <div class="px-4 py-6 text-center text-[13px] text-gray-400 dark:text-gray-500">No services — <a href="{{ route('store') }}" class="text-blue-600 dark:text-blue-400">browse store</a></div>
                @endforelse
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50">
            <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700/50 flex items-center justify-between">
                <h3 class="text-[13px] font-medium">Recent Invoices</h3>
                <a href="{{ route('invoices.index') }}" class="text-[12px] text-blue-600 dark:text-blue-400">View all</a>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @forelse($recentInvoices as $inv)
                    <a href="{{ route('invoices.show', $inv) }}" class="flex items-center justify-between px-4 py-2.5 hover:bg-gray-50 dark:hover:bg-gray-700/30">
                        <div>
                            <div class="text-[13px] font-medium">{{ $inv->invoice_number }}</div>
                            <div class="text-[11px] text-gray-500 dark:text-gray-400">{{ $inv->due_date->format('M d, Y') }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-[13px] font-medium">${{ number_format($inv->total, 2) }}</div>
                            <span class="text-[11px] font-medium {{ $inv->status === 'paid' ? 'text-green-600 dark:text-green-400' : ($inv->status === 'overdue' ? 'text-red-600 dark:text-red-400' : 'text-blue-600 dark:text-blue-400') }}">
                                {{ ucfirst($inv->status) }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="px-4 py-6 text-center text-[13px] text-gray-400 dark:text-gray-500">No invoices yet</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
