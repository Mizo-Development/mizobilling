<x-app-layout pageTitle="Dashboard">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Dashboard</h2>
        <p class="text-sm text-gray-500 dark:text-gray-300 mt-1">Welcome back, {{ auth()->user()->name }}.</p>
    </div>

    {{-- Announcements --}}
    @if($announcements->count())
    <div class="mb-6">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">📢 Announcements</h3>
            <a href="{{ route('announcements') }}" class="text-xs text-cyan-600 dark:text-cyan-400 hover:underline">View all</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            @foreach($announcements as $ann)
                <div class="bg-cyan-50 dark:bg-cyan-900/20 border border-cyan-200 dark:border-cyan-800 rounded p-4">
                    <h4 class="text-sm font-semibold text-cyan-900 dark:text-cyan-200">{{ $ann->title }}</h4>
                    <p class="text-xs text-gray-600 dark:text-gray-400 mt-1 line-clamp-2">{{ Str::limit(strip_tags($ann->content), 120) }}</p>
                    <p class="text-[11px] text-gray-400 dark:text-gray-500 mt-2">{{ $ann->published_at->format('M d, Y') }}</p>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-700 rounded shadow-md p-4">
            <p class="text-xs text-gray-500 dark:text-gray-300 uppercase tracking-wide">Active Services</p>
            <p class="text-2xl font-bold mt-1">{{ $activeServices }}</p>
        </div>
        <div class="bg-white dark:bg-gray-700 rounded shadow-md p-4">
            <p class="text-xs text-gray-500 dark:text-gray-300 uppercase tracking-wide">Balance</p>
            <p class="text-2xl font-bold mt-1">${{ number_format($user->balance ?? 0, 2) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-700 rounded shadow-md p-4">
            <p class="text-xs text-gray-500 dark:text-gray-300 uppercase tracking-wide">Amount Due</p>
            <p class="text-2xl font-bold mt-1">${{ number_format($amountDue, 2) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-700 rounded shadow-md p-4">
            <p class="text-xs text-gray-500 dark:text-gray-300 uppercase tracking-wide">Invoices</p>
            <p class="text-2xl font-bold mt-1">{{ $totalInvoices }}</p>
            @if($overdueCount > 0)
                <p class="text-xs text-red-400 mt-0.5">{{ $overdueCount }} overdue</p>
            @endif
        </div>
    </div>

    {{-- Services + Invoices --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        {{-- Services --}}
        <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden">
            <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 border-b border-gray-200 dark:border-gray-950 flex items-center justify-between">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-200">Services</h3>
                <a href="{{ route('services.index') }}" class="text-xs text-cyan-600 dark:text-cyan-400 hover:underline">View all</a>
            </div>
            @forelse($recentServices as $svc)
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100 dark:border-transparent hover:border-gray-300 dark:hover:border-gray-500 transition-colors duration-150">
                    <div>
                        <p class="text-sm font-medium">{{ $svc->product->name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $svc->product->category->name }}{{ $svc->ip_address ? ' · '.$svc->ip_address : '' }}</p>
                    </div>
                    <span class="text-xs font-semibold {{ $svc->status === 'active' ? 'text-green-500' : ($svc->status === 'suspended' ? 'text-red-500' : 'text-gray-400') }}">
                        {{ ucfirst($svc->status) }}
                    </span>
                </div>
            @empty
                <div class="px-4 py-8 text-center text-sm text-gray-400 dark:text-gray-500">No services yet — <a href="{{ route('store') }}" class="text-cyan-600 dark:text-cyan-400 hover:underline">browse store</a></div>
            @endforelse
        </div>

        {{-- Recent Invoices --}}
        <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden">
            <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 border-b border-gray-200 dark:border-gray-950 flex items-center justify-between">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-200">Recent Invoices</h3>
                <a href="{{ route('invoices.index') }}" class="text-xs text-cyan-600 dark:text-cyan-400 hover:underline">View all</a>
            </div>
            @forelse($recentInvoices as $inv)
                <a href="{{ route('invoices.show', $inv) }}" class="flex items-center justify-between px-4 py-3 border-b border-gray-100 dark:border-transparent hover:border-gray-300 dark:hover:border-gray-500 transition-colors duration-150">
                    <div>
                        <p class="text-sm font-medium">{{ $inv->invoice_number }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $inv->due_date->format('M d, Y') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium">${{ number_format($inv->total, 2) }}</p>
                        <span class="text-xs font-semibold {{ $inv->status === 'paid' ? 'text-green-500' : ($inv->status === 'overdue' ? 'text-red-500' : 'text-cyan-500') }}">
                            {{ ucfirst($inv->status) }}
                        </span>
                    </div>
                </a>
            @empty
                <div class="px-4 py-8 text-center text-sm text-gray-400 dark:text-gray-500">No invoices yet</div>
            @endforelse
        </div>
    </div>
</x-app-layout>
