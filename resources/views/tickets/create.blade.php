<x-app-layout pageTitle="New Ticket">
    <div class="mb-4">
        <a href="{{ route('tickets.index') }}" class="text-sm text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">← Back to Tickets</a>
    </div>

    <div class="bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden max-w-2xl">
        <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 border-b border-gray-200 dark:border-gray-950">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-200">Open a Support Ticket</h2>
        </div>

        <form method="POST" action="{{ route('tickets.store') }}" class="p-4 space-y-4">
            @csrf

            <div>
                <label for="subject" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Subject</label>
                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                    class="w-full rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm px-3 py-2 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent"
                    placeholder="Brief summary of your issue">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="department" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Department</label>
                    <select name="department" id="department"
                        class="w-full rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm px-3 py-2 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                        <option value="general" {{ old('department') === 'general' ? 'selected' : '' }}>General</option>
                        <option value="billing" {{ old('department') === 'billing' ? 'selected' : '' }}>Billing</option>
                        <option value="technical" {{ old('department') === 'technical' ? 'selected' : '' }}>Technical</option>
                    </select>
                </div>
                <div>
                    <label for="priority" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Priority</label>
                    <select name="priority" id="priority"
                        class="w-full rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm px-3 py-2 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                        <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>
            </div>

            @if($services->isNotEmpty())
            <div>
                <label for="service_id" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Related Service <span class="text-gray-400 font-normal">(optional)</span></label>
                <select name="service_id" id="service_id"
                    class="w-full rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm px-3 py-2 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                    <option value="">— None —</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                            {{ $service->hostname ?? $service->product->name ?? 'Service #'.$service->id }} — {{ ucfirst($service->status) }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif

            <div>
                <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Message</label>
                <textarea name="message" id="message" rows="6" required
                    class="w-full rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm px-3 py-2 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent"
                    placeholder="Describe your issue in detail...">{{ old('message') }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2 rounded text-sm font-semibold bg-cyan-600 text-white hover:bg-cyan-500 transition">Submit Ticket</button>
            </div>
        </form>
    </div>
</x-app-layout>
