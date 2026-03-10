<x-admin-layout pageTitle="Announcements">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Announcements</h3>
            <div class="card-tools"><a href="{{ route('admin.announcements.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> New Announcement</a></div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead><tr><th>Title</th><th>Status</th><th>Published</th><th>Created</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($announcements as $ann)
                        <tr>
                            <td>{{ $ann->title }}</td>
                            <td>
                                @if($ann->is_active && $ann->published_at && $ann->published_at->lte(now()))
                                    <span class="badge badge-success">Published</span>
                                @elseif($ann->is_active && $ann->published_at && $ann->published_at->gt(now()))
                                    <span class="badge badge-info">Scheduled</span>
                                @else
                                    <span class="badge badge-secondary">Draft</span>
                                @endif
                            </td>
                            <td>{{ $ann->published_at ? $ann->published_at->format('M d, Y H:i') : '—' }}</td>
                            <td>{{ $ann->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('admin.announcements.edit', $ann) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                <form method="POST" action="{{ route('admin.announcements.destroy', $ann) }}" class="d-inline" onsubmit="return confirm('Delete this announcement?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">No announcements yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
