<x-app-layout pageTitle="Announcements">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Announcements</h2>
        <p class="text-sm text-gray-500 dark:text-gray-300 mt-1">Latest news and updates.</p>
    </div>

    @forelse($announcements as $ann)
        <div class="bg-white dark:bg-gray-700 rounded shadow-md mb-4 overflow-hidden">
            <div class="px-5 py-4">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-semibold">{{ $ann->title }}</h3>
                    <span class="text-xs text-gray-400 dark:text-gray-500">{{ $ann->published_at->format('M d, Y') }}</span>
                </div>
                <div class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed prose dark:prose-invert max-w-none">
                    {!! nl2br(e($ann->content)) !!}
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white dark:bg-gray-700 rounded shadow-md p-8 text-center">
            <p class="text-gray-400 dark:text-gray-500">No announcements at this time.</p>
        </div>
    @endforelse

    @if($announcements->hasPages())
        <div class="mt-6">
            {{ $announcements->links() }}
        </div>
    @endif
</x-app-layout>
