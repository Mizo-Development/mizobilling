<x-app-layout pageTitle="Service — {{ $service->product->name }}">
    <div class="mb-4">
        <a href="{{ route('services.index') }}" class="text-[13px] text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">← Back to Services</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 overflow-hidden">
                <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700/50 flex items-center justify-between">
                    <h3 class="text-[15px] font-semibold">{{ $service->product->name }}</h3>
                    <span class="text-[12px] font-medium
                        {{ $service->status === 'active' ? 'text-green-600 dark:text-green-400' : '' }}
                        {{ $service->status === 'provisioning' ? 'text-blue-600 dark:text-blue-400' : '' }}
                        {{ $service->status === 'suspended' ? 'text-red-600 dark:text-red-400' : '' }}
                        {{ $service->status === 'pending' ? 'text-yellow-600 dark:text-yellow-400' : '' }}
                        {{ $service->status === 'error' ? 'text-red-600 dark:text-red-400' : '' }}
                        {{ in_array($service->status, ['terminated','cancelled']) ? 'text-gray-500 dark:text-gray-400' : '' }}">
                        {{ $service->status === 'provisioning' ? 'Setting up…' : ucfirst($service->status) }}
                    </span>
                </div>
                <div class="p-4">
                    @if($service->status === 'provisioning')
                        <div class="flex items-center gap-2 px-3 py-2 bg-blue-50 dark:bg-blue-500/10 border border-blue-200 dark:border-blue-500/20 rounded-md text-[13px] text-blue-700 dark:text-blue-400 mb-4">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                            Server is being provisioned. Auto-refreshing…
                        </div>
                        <script>setTimeout(function(){ location.reload(); }, 8000);</script>
                    @endif

                    @if($service->status === 'error')
                        <div class="px-3 py-2 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-md text-[13px] text-red-700 dark:text-red-400 mb-4">
                            Provisioning failed. Contact support.
                        </div>
                    @endif

                    <dl class="grid grid-cols-2 gap-3 text-[13px]">
                        <div><dt class="text-gray-500 dark:text-gray-400 text-[11px] uppercase tracking-wider">Category</dt><dd class="font-medium mt-0.5">{{ $service->product->category->name }}</dd></div>
                        <div><dt class="text-gray-500 dark:text-gray-400 text-[11px] uppercase tracking-wider">Billing</dt><dd class="font-medium mt-0.5">${{ number_format($service->amount, 2) }}/{{ str_replace('_', ' ', $service->billing_cycle) }}</dd></div>
                        <div><dt class="text-gray-500 dark:text-gray-400 text-[11px] uppercase tracking-wider">Next Due</dt><dd class="font-medium mt-0.5">{{ $service->next_due_date?->format('M d, Y') ?? '-' }}</dd></div>
                        <div><dt class="text-gray-500 dark:text-gray-400 text-[11px] uppercase tracking-wider">Created</dt><dd class="font-medium mt-0.5">{{ $service->created_at->format('M d, Y') }}</dd></div>
                        @if($service->ip_address)
                            <div><dt class="text-gray-500 dark:text-gray-400 text-[11px] uppercase tracking-wider">IP Address</dt><dd class="font-mono font-medium mt-0.5">{{ $service->ip_address }}</dd></div>
                        @endif
                        @if($service->hostname)
                            <div><dt class="text-gray-500 dark:text-gray-400 text-[11px] uppercase tracking-wider">Hostname</dt><dd class="font-mono font-medium mt-0.5">{{ $service->hostname }}</dd></div>
                        @endif
                    </dl>

                    @if($service->suspend_reason)
                        <div class="mt-3 px-3 py-2 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-md text-[13px] text-red-700 dark:text-red-400">
                            <span class="font-medium">Suspended:</span> {{ $service->suspend_reason }}
                        </div>
                    @endif
                </div>
            </div>

            @if($ext && $service->external_id && $serverInfo)
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 overflow-hidden">
                    <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700/50">
                        <h3 class="text-[13px] font-medium">{{ $ext->getName() }} Server</h3>
                    </div>
                    <div class="p-4">
                        @if(isset($serverInfo['error']))
                            <p class="text-[13px] text-red-600 dark:text-red-400">{{ $serverInfo['error'] }}</p>
                        @else
                            <dl class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-[13px]">
                                @if(isset($serverInfo['identifier']))
                                    <div><dt class="text-gray-500 dark:text-gray-400 text-[11px] uppercase tracking-wider">Identifier</dt><dd class="font-mono font-medium mt-0.5">{{ $serverInfo['identifier'] }}</dd></div>
                                @endif
                                @if(isset($serverInfo['name']))
                                    <div><dt class="text-gray-500 dark:text-gray-400 text-[11px] uppercase tracking-wider">Name</dt><dd class="font-medium mt-0.5">{{ $serverInfo['name'] }}</dd></div>
                                @endif
                                <div><dt class="text-gray-500 dark:text-gray-400 text-[11px] uppercase tracking-wider">Status</dt><dd class="mt-0.5">
                                    <span class="text-[12px] font-medium {{ ($serverInfo['suspended'] ?? false) ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400' }}">
                                        {{ ($serverInfo['suspended'] ?? false) ? 'Suspended' : 'Running' }}
                                    </span>
                                </dd></div>
                                @if(!empty($serverInfo['limits']))
                                    <div><dt class="text-gray-500 dark:text-gray-400 text-[11px] uppercase tracking-wider">CPU</dt><dd class="font-medium mt-0.5">{{ $serverInfo['limits']['cpu'] ?? 0 }}%</dd></div>
                                    <div><dt class="text-gray-500 dark:text-gray-400 text-[11px] uppercase tracking-wider">Memory</dt><dd class="font-medium mt-0.5">{{ $serverInfo['limits']['memory'] ?? 0 }} MB</dd></div>
                                    <div><dt class="text-gray-500 dark:text-gray-400 text-[11px] uppercase tracking-wider">Disk</dt><dd class="font-medium mt-0.5">{{ $serverInfo['limits']['disk'] ?? 0 }} MB</dd></div>
                                @endif
                            </dl>

                            @php $panelUrl = $ext->getSetting('url'); @endphp
                            @if($panelUrl && isset($serverInfo['identifier']))
                                <a href="{{ $panelUrl }}/server/{{ $serverInfo['identifier'] }}" target="_blank"
                                   class="mt-3 inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 text-white text-[13px] font-medium rounded-md hover:bg-blue-700">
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
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 overflow-hidden">
                <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700/50">
                    <h3 class="text-[13px] font-medium">Specs</h3>
                </div>
                <div class="p-4 space-y-2 text-[13px]">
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

            @if($service->status === 'active' && $ext && $service->external_id)
                @php $panelUrl = $ext->getSetting('url'); @endphp
                @if($panelUrl && isset($serverInfo['identifier']))
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200/80 dark:border-gray-700/50 overflow-hidden">
                    <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700/50">
                        <h3 class="text-[13px] font-medium">Quick Actions</h3>
                    </div>
                    <div class="p-3 space-y-1">
                        <a href="{{ $panelUrl }}/server/{{ $serverInfo['identifier'] }}" target="_blank" class="w-full flex items-center gap-2 px-3 py-2 rounded-md text-[13px] font-medium hover:bg-gray-50 dark:hover:bg-gray-700/50 text-gray-600 dark:text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Console
                        </a>
                        <a href="{{ $panelUrl }}/server/{{ $serverInfo['identifier'] }}/files" target="_blank" class="w-full flex items-center gap-2 px-3 py-2 rounded-md text-[13px] font-medium hover:bg-gray-50 dark:hover:bg-gray-700/50 text-gray-600 dark:text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                            Files
                        </a>
                        <a href="{{ $panelUrl }}/server/{{ $serverInfo['identifier'] }}/databases" target="_blank" class="w-full flex items-center gap-2 px-3 py-2 rounded-md text-[13px] font-medium hover:bg-gray-50 dark:hover:bg-gray-700/50 text-gray-600 dark:text-gray-400">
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
