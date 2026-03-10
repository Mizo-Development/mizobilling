<x-admin-layout pageTitle="{{ isset($announcement) ? 'Edit Announcement' : 'New Announcement' }}">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ isset($announcement) ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}">
                @csrf
                @if(isset($announcement)) @method('PUT') @endif

                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $announcement->title ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label>Content <small class="text-muted">(supports Markdown)</small></label>
                    <textarea name="content" class="form-control" rows="8" required>{{ old('content', $announcement->content ?? '') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Publish Date</label>
                    <input type="datetime-local" name="published_at" class="form-control"
                           value="{{ old('published_at', isset($announcement) && $announcement->published_at ? $announcement->published_at->format('Y-m-d\TH:i') : '') }}">
                    <small class="form-text text-muted">Leave empty to publish immediately on save. Set a future date to schedule.</small>
                </div>

                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                               {{ old('is_active', $announcement->is_active ?? true) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="is_active">Active</label>
                    </div>
                    <small class="form-text text-muted">Inactive announcements are hidden from the public.</small>
                </div>

                <button type="submit" class="btn btn-primary">{{ isset($announcement) ? 'Update' : 'Create' }}</button>
                <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</x-admin-layout>
