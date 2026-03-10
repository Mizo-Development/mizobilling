<x-admin-layout pageTitle="Email Templates">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Email Templates</h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th style="width:160px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($templates as $template)
                        <tr>
                            <td class="font-weight-bold">{{ $template->name }}</td>
                            <td><code>{{ $template->slug }}</code></td>
                            <td class="text-muted">{{ Str::limit($template->subject, 50) }}</td>
                            <td>
                                @if($template->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Disabled</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.email-templates.edit', $template) }}" class="btn btn-sm btn-primary" title="Edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="{{ route('admin.email-templates.preview', $template) }}" class="btn btn-sm btn-outline-info" title="Preview" target="_blank">
                                    <i class="fas fa-eye"></i> Preview
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No email templates found. Run the seeder to create defaults.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
