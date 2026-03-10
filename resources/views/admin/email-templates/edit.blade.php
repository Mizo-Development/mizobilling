<x-admin-layout pageTitle="Edit: {{ $template->name }}">

    <div class="row">
        {{-- Main Form --}}
        <div class="col-lg-8">
            <form action="{{ route('admin.email-templates.update', $template) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Edit Template</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Template Name</label>
                            <input type="text" class="form-control" value="{{ $template->name }}" disabled>
                        </div>

                        <div class="form-group">
                            <label>Slug</label>
                            <input type="text" class="form-control" value="{{ $template->slug }}" disabled>
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject <span class="text-danger">*</span></label>
                            <input type="text" name="subject" id="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject', $template->subject) }}" required>
                            @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="body">Body (HTML) <span class="text-danger">*</span></label>
                            <textarea name="body" id="body" rows="20" class="form-control @error('body') is-invalid @enderror" style="font-family:'SFMono-Regular',Menlo,Monaco,Consolas,'Liberation Mono','Courier New',monospace;font-size:13px;line-height:1.5;tab-size:4;" required>{{ old('body', $template->body) }}</textarea>
                            @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $template->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">Active</label>
                            </div>
                            <small class="text-muted">Disabled templates will not send emails.</small>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Changes</button>
                        <a href="{{ route('admin.email-templates.index') }}" class="btn btn-default ml-2">Cancel</a>
                        <a href="{{ route('admin.email-templates.preview', $template) }}" class="btn btn-outline-info float-right" target="_blank"><i class="fas fa-eye mr-1"></i> Preview</a>
                    </div>
                </div>
            </form>
        </div>

        {{-- Variables Sidebar --}}
        <div class="col-lg-4">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-code mr-1"></i> Available Variables</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <tbody>
                            @forelse($variables as $var)
                                <tr>
                                    <td>
                                        <code class="text-primary" style="cursor:pointer;" onclick="copyVariable('{{{{ '{{' }}{{ $var }}{{ '}}' }}')" title="Click to copy">@{{ '{{' . $var . '}}' }}</code>
                                    </td>
                                </tr>
                            @empty
                                <tr><td class="text-muted">No variables defined for this template.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-muted" style="font-size:12px;">
                    <i class="fas fa-info-circle mr-1"></i> Use <code>@{{ '{{variable_name}}' }}</code> syntax in subject and body.
                </div>
            </div>

            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-lightbulb mr-1"></i> Tips</h3>
                </div>
                <div class="card-body" style="font-size:13px;">
                    <ul class="pl-3 mb-0">
                        <li class="mb-2">Use inline CSS for email compatibility</li>
                        <li class="mb-2">Test with the Preview button after saving</li>
                        <li class="mb-2"><code>@{{ '{{company_name}}' }}</code> is always available</li>
                        <li>Disable a template to stop sending that email type</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
    function copyVariable(text) {
        navigator.clipboard.writeText(text).then(function() {
            // Optional: show a brief tooltip
        });
    }
    </script>
</x-admin-layout>
