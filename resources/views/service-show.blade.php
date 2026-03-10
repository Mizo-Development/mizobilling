<x-app-layout pageTitle="Service — {{ $service->product->name }}">
    <div class="mb-4">
        <a href="{{ route('services.index') }}" class="text-sm text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">← Back to Services</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden">
                <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 border-b border-gray-200 dark:border-gray-950 flex items-center justify-between">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-200">{{ $service->product->name }}</h3>
                    <span class="text-xs font-semibold
                        {{ $service->status === 'active' ? 'text-green-500' : '' }}
                        {{ $service->status === 'provisioning' ? 'text-cyan-500' : '' }}
                        {{ $service->status === 'suspended' ? 'text-red-500' : '' }}
                        {{ $service->status === 'pending' ? 'text-yellow-500' : '' }}
                        {{ $service->status === 'error' ? 'text-red-500' : '' }}
                        {{ in_array($service->status, ['terminated','cancelled']) ? 'text-gray-400' : '' }}">
                        {{ $service->status === 'provisioning' ? 'Setting up…' : ucfirst($service->status) }}
                    </span>
                </div>
                <div class="p-4">
                    @if($service->status === 'provisioning')
                        <div class="border-l-4 border-cyan-500 bg-cyan-50 dark:bg-cyan-500/15 rounded px-4 py-3 text-sm text-cyan-500 mb-4">
                            Server is being provisioned. Auto-refreshing…
                        </div>
                        <script>setTimeout(function(){ location.reload(); }, 8000);</script>
                    @endif

                    @if($service->status === 'error')
                        <div class="border-l-4 border-red-500 bg-red-50 dark:bg-red-500/15 rounded px-4 py-3 text-sm text-red-500 mb-4">
                            Provisioning failed. Contact support.
                        </div>
                    @endif

                    <dl class="grid grid-cols-2 gap-3 text-sm">
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Category</dt><dd class="font-medium mt-0.5">{{ $service->product->category->name }}</dd></div>
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Billing</dt><dd class="font-medium mt-0.5">${{ number_format($service->amount, 2) }}/{{ str_replace('_', ' ', $service->billing_cycle) }}</dd></div>
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Next Due</dt><dd class="font-medium mt-0.5">{{ $service->next_due_date?->format('M d, Y') ?? '-' }}</dd></div>
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Created</dt><dd class="font-medium mt-0.5">{{ $service->created_at->format('M d, Y') }}</dd></div>
                        @if($service->ip_address)
                            <div><dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">IP Address</dt><dd class="font-mono font-medium mt-0.5">{{ $service->ip_address }}</dd></div>
                        @endif
                        @if($service->hostname)
                            <div><dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Hostname</dt><dd class="font-mono font-medium mt-0.5">{{ $service->hostname }}</dd></div>
                        @endif
                    </dl>

                    @if($service->suspend_reason)
                        <div class="border-l-4 border-red-500 bg-red-50 dark:bg-red-500/15 rounded px-4 py-3 text-sm text-red-500 mt-4">
                            <span class="font-semibold">Suspended:</span> {{ $service->suspend_reason }}
                        </div>
                    @endif
                </div>
            </div>

            @if($ext && $service->external_id && $serverInfo)
                <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 border-b border-gray-200 dark:border-gray-950">
                        <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-200">{{ $ext->getName() }} Server</h3>
                    </div>
                    <div class="p-4">
                        @if(isset($serverInfo['error']))
                            <p class="text-sm text-red-500">{{ $serverInfo['error'] }}</p>
                        @else
                            <dl class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-sm">
                                @if(isset($serverInfo['identifier']))
                                    <div><dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Identifier</dt><dd class="font-mono font-medium mt-0.5">{{ $serverInfo['identifier'] }}</dd></div>
                                @endif
                                @if(isset($serverInfo['name']))
                                    <div><dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Name</dt><dd class="font-medium mt-0.5">{{ $serverInfo['name'] }}</dd></div>
                                @endif
                                <div><dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Status</dt><dd class="mt-0.5">
                                    <span class="text-xs font-semibold {{ ($serverInfo['suspended'] ?? false) ? 'text-red-500' : 'text-green-500' }}">
                                        {{ ($serverInfo['suspended'] ?? false) ? 'Suspended' : 'Running' }}
                                    </span>
                                </dd></div>
                                @if(!empty($serverInfo['limits']))
                                    <div><dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">CPU</dt><dd class="font-medium mt-0.5">{{ $serverInfo['limits']['cpu'] ?? 0 }}%</dd></div>
                                    <div><dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Memory</dt><dd class="font-medium mt-0.5">{{ $serverInfo['limits']['memory'] ?? 0 }} MB</dd></div>
                                    <div><dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300">Disk</dt><dd class="font-medium mt-0.5">{{ $serverInfo['limits']['disk'] ?? 0 }} MB</dd></div>
                                @endif
                            </dl>

                            @php $panelUrl = $ext->getSetting('url'); @endphp
                            @if($panelUrl && isset($serverInfo['identifier']))
                                <a href="{{ $panelUrl }}/server/{{ $serverInfo['identifier'] }}" target="_blank"
                                   class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 bg-cyan-600 text-white rounded hover:bg-cyan-500 font-semibold text-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    Open Panel
                                </a>
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-4">
            <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden">
                <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 border-b border-gray-200 dark:border-gray-950">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-200">Specs</h3>
                </div>
                <div class="p-4 space-y-2 text-sm">
                    @if($service->product->cpu)
                        <div class="flex justify-between"><span class="text-xs text-gray-500 dark:text-gray-300">CPU</span><span class="font-medium">{{ $service->product->cpu }}</span></div>
                    @endif
                    @if($service->product->ram)
                        <div class="flex justify-between"><span class="text-xs text-gray-500 dark:text-gray-300">RAM</span><span class="font-medium">{{ $service->product->ram }}</span></div>
                    @endif
                    @if($service->product->disk)
                        <div class="flex justify-between"><span class="text-xs text-gray-500 dark:text-gray-300">Disk</span><span class="font-medium">{{ $service->product->disk }}</span></div>
                    @endif
                    @if($service->product->bandwidth)
                        <div class="flex justify-between"><span class="text-xs text-gray-500 dark:text-gray-300">Bandwidth</span><span class="font-medium">{{ $service->product->bandwidth }}</span></div>
                    @endif
                    @if(!$service->product->cpu && !$service->product->ram && !$service->product->disk && !$service->product->bandwidth)
                        <p class="text-sm text-gray-400">No specs listed</p>
                    @endif
                </div>
            </div>

            @if($service->status === 'active' && $ext && $service->external_id)
                @php $panelUrl = $ext->getSetting('url'); @endphp
                @if($panelUrl && isset($serverInfo['identifier']))
                <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 border-b border-gray-200 dark:border-gray-950">
                        <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-200">Quick Actions</h3>
                    </div>
                    <div class="p-3 space-y-1">
                        <a href="{{ $panelUrl }}/server/{{ $serverInfo['identifier'] }}" target="_blank" class="w-full flex items-center gap-2 px-4 py-3 border-b border-gray-100 dark:border-transparent hover:border-gray-300 dark:hover:border-gray-500 transition-colors duration-150 text-sm font-medium text-gray-600 dark:text-gray-200">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Console
                        </a>
                        <a href="{{ $panelUrl }}/server/{{ $serverInfo['identifier'] }}/files" target="_blank" class="w-full flex items-center gap-2 px-4 py-3 border-b border-gray-100 dark:border-transparent hover:border-gray-300 dark:hover:border-gray-500 transition-colors duration-150 text-sm font-medium text-gray-600 dark:text-gray-200">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                            Files
                        </a>
                        <a href="{{ $panelUrl }}/server/{{ $serverInfo['identifier'] }}/databases" target="_blank" class="w-full flex items-center gap-2 px-4 py-3 border-b border-gray-100 dark:border-transparent hover:border-gray-300 dark:hover:border-gray-500 transition-colors duration-150 text-sm font-medium text-gray-600 dark:text-gray-200">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>
                            Databases
                        </a>
                    </div>
                </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
