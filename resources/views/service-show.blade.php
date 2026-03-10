<x-app-layout pageTitle="Service — {{ $service->product->name }}">
    <div class="mb-6">
        <a href="{{ route('services.index') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">&larr; Back to Services</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 stagger">
        {{-- Main info --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <h3 class="text-lg font-semibold">{{ $service->product->name }}</h3>
                    <span class="px-3 py-1 text-xs rounded-full font-medium
                        {{ $service->status === 'active' ? 'bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400' : '' }}
                        {{ $service->status === 'provisioning' ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400' : '' }}
                        {{ $service->status === 'suspended' ? 'bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400' : '' }}
                        {{ $service->status === 'pending' ? 'bg-yellow-50 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400' : '' }}
                        {{ $service->status === 'error' ? 'bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400' : '' }}
                        {{ in_array($service->status, ['terminated','cancelled']) ? 'bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400' : '' }}">
                        {{ $service->status === 'provisioning' ? 'Setting up...' : ucfirst($service->status) }}
                    </span>
                </div>
                <div class="p-6">
                    @if($service->status === 'provisioning')
                        <div class="flex items-center gap-3 px-4 py-3 bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 rounded-lg text-sm text-blue-700 dark:text-blue-400 mb-4">
                            <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            Your server is being provisioned. This page will auto-refresh.
                        </div>
                        <script>setTimeout(function(){ location.reload(); }, 8000);</script>
                    @endif

                    @if($service->status === 'error')
                        <div class="px-4 py-3 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg text-sm text-red-700 dark:text-red-400 mb-4">
                            Server provisioning failed. Please contact support.
                        </div>
                    @endif

                    <dl class="grid grid-cols-2 gap-4 text-sm">
                        <div><dt class="text-gray-500 dark:text-gray-400">Category</dt><dd class="font-medium mt-0.5">{{ $service->product->category->name }}</dd></div>
                        <div><dt class="text-gray-500 dark:text-gray-400">Billing</dt><dd class="font-medium mt-0.5">${{ number_format($service->amount, 2) }}/{{ str_replace('_', ' ', $service->billing_cycle) }}</dd></div>
                        <div><dt class="text-gray-500 dark:text-gray-400">Next Due</dt><dd class="font-medium mt-0.5">{{ $service->next_due_date?->format('M d, Y') ?? '-' }}</dd></div>
                        <div><dt class="text-gray-500 dark:text-gray-400">Created</dt><dd class="font-medium mt-0.5">{{ $service->created_at->format('M d, Y') }}</dd></div>
                        @if($service->ip_address)
                            <div><dt class="text-gray-500 dark:text-gray-400">IP Address</dt><dd class="font-mono font-medium mt-0.5">{{ $service->ip_address }}</dd></div>
                        @endif
                        @if($service->hostname)
                            <div><dt class="text-gray-500 dark:text-gray-400">Hostname</dt><dd class="font-mono font-medium mt-0.5">{{ $service->hostname }}</dd></div>
                        @endif
                    </dl>

                    @if($service->suspend_reason)
                        <div class="mt-4 px-4 py-3 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg text-sm text-red-700 dark:text-red-400">
                            <span class="font-medium">Suspended:</span> {{ $service->suspend_reason }}
                        </div>
                    @endif
                </div>
            </div>

            {{-- Server info from extension --}}
            @if($ext && $service->external_id && $serverInfo)
                <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
                        <h3 class="text-lg font-semibold flex items-center gap-2">
                            <i class="{{ $ext->getIcon() }} text-gray-400 dark:text-gray-500"></i> {{ $ext->getName() }} Server
                        </h3>
                    </div>
                    <div class="p-6">
                        @if(isset($serverInfo['error']))
                            <p class="text-sm text-red-600 dark:text-red-400">{{ $serverInfo['error'] }}</p>
                        @else
                            <dl class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                                @if(isset($serverInfo['identifier']))
                                    <div><dt class="text-gray-500 dark:text-gray-400">Identifier</dt><dd class="font-mono font-medium mt-0.5">{{ $serverInfo['identifier'] }}</dd></div>
                                @endif
                                @if(isset($serverInfo['name']))
                                    <div><dt class="text-gray-500 dark:text-gray-400">Server Name</dt><dd class="font-medium mt-0.5">{{ $serverInfo['name'] }}</dd></div>
                                @endif
                                <div><dt class="text-gray-500 dark:text-gray-400">Status</dt><dd class="mt-0.5">
                                    @if($serverInfo['suspended'] ?? false)
                                        <span class="px-2 py-0.5 text-xs rounded-full bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 font-medium">Suspended</span>
                                    @else
                                        <span class="px-2 py-0.5 text-xs rounded-full bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400 font-medium">Running</span>
                                    @endif
                                </dd></div>
                                @if(!empty($serverInfo['limits']))
                                    <div><dt class="text-gray-500 dark:text-gray-400">CPU</dt><dd class="font-medium mt-0.5">{{ $serverInfo['limits']['cpu'] ?? 0 }}%</dd></div>
                                    <div><dt class="text-gray-500 dark:text-gray-400">Memory</dt><dd class="font-medium mt-0.5">{{ $serverInfo['limits']['memory'] ?? 0 }} MB</dd></div>
                                    <div><dt class="text-gray-500 dark:text-gray-400">Disk</dt><dd class="font-medium mt-0.5">{{ $serverInfo['limits']['disk'] ?? 0 }} MB</dd></div>
                                @endif
                            </dl>

                            @php $panelUrl = $ext->getSetting('url'); @endphp
                            @if($panelUrl && isset($serverInfo['identifier']))
                                <a href="{{ $panelUrl }}/server/{{ $serverInfo['identifier'] }}" target="_blank"
                                   class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 btn-animated">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    Open Server Panel
                                </a>
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Product specs --}}
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="text-sm font-semibold">Product Specs</h3>
                </div>
                <div class="p-6 space-y-3 text-sm">
                    @if($service->product->cpu)
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">CPU</span><span class="font-medium">{{ $service->product->cpu }}</span></div>
                    @endif
                    @if($service->product->ram)
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">RAM</span><span class="font-medium">{{ $service->product->ram }}</span></div>
                    @endif
                    @if($service->product->disk)
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Disk</span><span class="font-medium">{{ $service->product->disk }}</span></div>
                    @endif
                    @if($service->product->bandwidth)
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Bandwidth</span><span class="font-medium">{{ $service->product->bandwidth }}</span></div>
                    @endif
                    @if(!$service->product->cpu && !$service->product->ram && !$service->product->disk && !$service->product->bandwidth)
                        <p class="text-gray-400 dark:text-gray-500">No specs listed</p>
                    @endif
                </div>
            </div>

            {{-- Quick actions --}}
            @if($service->status === 'active' && $ext && $service->external_id)
                @php $panelUrl = $ext->getSetting('url'); @endphp
                @if($panelUrl && isset($serverInfo['identifier']))
                <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
                        <h3 class="text-sm font-semibold">Quick Actions</h3>
                    </div>
                    <div class="p-6 space-y-2">
                        <a href="{{ $panelUrl }}/server/{{ $serverInfo['identifier'] }}" target="_blank" class="w-full flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Console
                        </a>
                        <a href="{{ $panelUrl }}/server/{{ $serverInfo['identifier'] }}/files" target="_blank" class="w-full flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                            File Manager
                        </a>
                        <a href="{{ $panelUrl }}/server/{{ $serverInfo['identifier'] }}/databases" target="_blank" class="w-full flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>
                            Databases
                        </a>
                    </div>
                </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
