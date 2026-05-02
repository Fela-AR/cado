@extends('backend.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0"><i class="fas fa-photo-video me-2"></i> {{ translate('Stories Management') }}</h4>
                        <p class="mb-0 text-light opacity-75">{{ translate('Manage your ecommerce stories') }}</p>
                    </div>
                    <div>
                        <a href="{{ route('stories.create') }}" class="btn btn-light me-2">
                            <i class="fas fa-plus me-1"></i> {{ translate('Add New') }}
                        </a>
                        <button id="bulk-delete-btn" class="btn btn-danger" onclick="bulkDelete()" disabled>
                            <i class="fas fa-trash me-1"></i> {{ translate('Delete Selected') }}
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <form method="GET" class="row g-3">
                                        <div class="col-md-2">
                                            <label for="type" class="form-label">{{ translate('Type') }}</label>
                                            <select name="type" id="type" class="form-select">
                                                <option value="">{{ translate('All Types') }}</option>
                                                <option value="image" {{ request('type') == 'image' ? 'selected' : '' }}>{{ translate('Image') }}</option>
                                                <option value="video" {{ request('type') == 'video' ? 'selected' : '' }}>{{ translate('Video') }}</option>
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-2">
                                            <label for="is_active" class="form-label">{{ translate('Status') }}</label>
                                            <select name="is_active" id="is_active" class="form-select">
                                                <option value="">{{ translate('All Status') }}</option>
                                                <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>{{ translate('Active') }}</option>
                                                <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>{{ translate('Inactive') }}</option>
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-2">
                                            <label for="expired" class="form-label">{{ translate('Expiry') }}</label>
                                            <select name="expired" id="expired" class="form-select">
                                                <option value="">{{ translate('All') }}</option>
                                                <option value="no" {{ request('expired') == 'no' ? 'selected' : '' }}>{{ translate('Active/Unexpired') }}</option>
                                                <option value="yes" {{ request('expired') == 'yes' ? 'selected' : '' }}>{{ translate('Expired') }}</option>
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-3">
                                            <label for="search" class="form-label">{{ translate('Search') }}</label>
                                            <div class="input-group">
                                                <input type="text" name="search" id="search" class="form-control" 
                                                       placeholder="{{ translate('Search title, description...') }}" value="{{ request('search') }}">
                                                <button class="btn btn-primary" type="submit">
                                                    <i class="fas fa-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-12">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fas fa-filter me-1"></i> {{ translate('Apply Filters') }}
                                                    </button>
                                                    <a href="{{ route('stories.index') }}" class="btn btn-secondary">
                                                        <i class="fas fa-redo me-1"></i> {{ translate('Reset') }}
                                                    </a>
                                                </div>
                                                
                                                <div class="text-end">
                                                    <span class="text-muted">
                                                        {{ translate('Showing') }} {{ $stories->firstItem() ?? 0 }}-{{ $stories->lastItem() ?? 0 }} {{ translate('of') }} {{ $stories->total() }} {{ translate('stories') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Stories Table -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="50">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="select-all" onchange="selectAllCheckboxes(this)">
                                        </div>
                                    </th>
                                    <th width="80">{{ translate('Preview') }}</th>
                                    <!--<th>{{ translate('Story Details') }}</th>-->
                                    <th>{{ translate('User') }}</th>
                                
                                    <th>{{ translate('Status') }}</th>
                                 
                                    <th>{{ translate('Created') }}</th>
                                    <th class="text-end">{{ translate('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stories as $story)
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input story-checkbox" type="checkbox" value="{{ $story->id }}" onchange="updateBulkActionButton()">
                                        </div>
                                    </td>
                                    <!--<td>-->
                                    <!--    @if($story->type == 'image' && $story->image)-->
                                    <!--       <img src="{{ asset('public/stories/' . $story->image) }}" -->
                                    <!--             alt="{{ $story->title }}" -->
                                    <!--             class="story-image"-->
                                    <!--             data-bs-toggle="modal" data-bs-target="#imageModal{{ $story->id }}"-->
                                    <!--             style="cursor: pointer;">-->
                                    <!--    @elseif($story->type == 'video')-->
                                    <!--        <div class="video-thumbnail" -->
                                    <!--             data-bs-toggle="modal" data-bs-target="#videoModal{{ $story->id }}"-->
                                    <!--             style="cursor: pointer;">-->
                                    <!--            <i class="fas fa-play"></i>-->
                                    <!--        </div>-->
                                    <!--    @else-->
                                    <!--        <div class="story-image bg-light d-flex align-items-center justify-content-center">-->
                                    <!--            <i class="fas fa-image text-muted"></i>-->
                                    <!--        </div>-->
                                    <!--    @endif-->
                                    <!--</td>-->
                                    <td>
                                        <h6 class="mb-1">{{ $story->title }}</h6>
                                        @if($story->description)
                                            <p class="text-muted mb-1" style="font-size: 0.875rem;">
                                                {{ Str::limit($story->description, 100) }}
                                            </p>
                                        @endif
                                       
                                    </td>
                                    <td>
                                        @if($story->user)
                                            <div class="d-flex align-items-center">
                                                @if($story->user->avatar)
                                                    <img src="{{ uploaded_asset($story->user->avatar) }}" 
                                                         alt="{{ $story->user->name }}" 
                                                         class="rounded-circle me-2" 
                                                         style="width: 32px; height: 32px; object-fit: cover;">
                                                @else
                                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" 
                                                         style="width: 32px; height: 32px;">
                                                        {{ substr($story->user->name, 0, 1) }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-medium">{{ $story->user->name }}</div>
                                                    <small class="text-muted">{{ $story->user->email }}</small>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">{{ translate('N/A') }}</span>
                                        @endif
                                    </td>
                                   
                                    <td>
                                        <form action="{{ route('stories.toggle-status', $story) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm status-badge {{ $story->is_active ? 'active' : 'inactive' }}" style="border: none;">
                                                {{ $story->is_active ? translate('Active') : translate('Inactive') }}
                                            </button>
                                        </form>
                                    </td>
                                   
                                   
                                    <td>
                                        <small class="text-muted">
                                            {{ $story->created_at->format('d M Y') }}<br>
                                            {{ $story->created_at->format('h:i A') }}
                                        </small>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group action-buttons" role="group">
                                            
                                            <a href="{{ route('stories.edit', $story) }}" 
                                               class="btn btn-sm btn-primary" 
                                               title="{{ translate('Edit') }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                           
                                            <form action="{{ route('stories.destroy', $story) }}" 
                                                  method="POST" 
                                                  class="delete-form d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-danger" 
                                                        title="{{ translate('Delete') }}"
                                                        onclick="return confirm('{{ translate('Are you sure?') }}')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Image Modal -->
                                @if($story->type == 'image' && $story->image)
                                <div class="modal fade" id="imageModal{{ $story->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">{{ $story->title }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="{{ uploaded_asset($story->image) }}" 
                                                     alt="{{ $story->title }}" 
                                                     class="img-fluid rounded">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                
                                <!-- Video Modal -->
                                @if($story->type == 'video' && $story->video_url)
                                <div class="modal fade" id="videoModal{{ $story->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">{{ $story->title }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <div class="ratio ratio-16x9">
                                                    <iframe src="{{ asset('public/stories/videos/' . $story->image) }}" 
                                                            frameborder="0" 
                                                            allowfullscreen></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                
                                <!-- Extend Expiry Modal -->
                                <div class="modal fade" id="extendModal{{ $story->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">{{ translate('Extend Story Expiry') }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('stories.extend-expiry', $story) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <p>{{ translate('Extend expiry for:') }} <strong>{{ $story->title }}</strong></p>
                                                    <div class="mb-3">
                                                        <label for="hours{{ $story->id }}" class="form-label">{{ translate('Hours to add:') }}</label>
                                                        <input type="number" 
                                                               id="hours{{ $story->id }}" 
                                                               name="hours" 
                                                               class="form-control" 
                                                               min="1" 
                                                               max="168" 
                                                               value="24" 
                                                               required>
                                                        <small class="text-muted">{{ translate('Max 168 hours (7 days)') }}</small>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="days{{ $story->id }}" class="form-label">{{ translate('Days to add (optional):') }}</label>
                                                        <input type="number" 
                                                               id="days{{ $story->id }}" 
                                                               name="days" 
                                                               class="form-control" 
                                                               min="0" 
                                                               max="7" 
                                                               value="0">
                                                    </div>
                                                    <p class="text-muted">
                                                        {{ translate('Current expiry:') }} 
                                                        @if($story->expires_at)
                                                            {{ $story->expires_at->format('d M Y, h:i A') }}
                                                        @else
                                                            {{ translate('Not set') }}
                                                        @endif
                                                    </p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ translate('Cancel') }}</button>
                                                    <button type="submit" class="btn btn-primary">{{ translate('Extend Expiry') }}</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-photo-video fa-3x mb-3"></i>
                                            <h5>{{ translate('No stories found') }}</h5>
                                            <p>{{ translate('Create your first story to get started') }}</p>
                                            <a href="{{ route('stories.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus me-1"></i> {{ translate('Create Story') }}
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($stories->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div>
                            <p class="text-muted mb-0">
                                {{ translate('Showing') }} {{ $stories->firstItem() }} {{ translate('to') }} {{ $stories->lastItem() }} {{ translate('of') }} {{ $stories->total() }} {{ translate('entries') }}
                            </p>
                        </div>
                        <div>
                            {{ $stories->withQueryString()->links() }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Bulk actions
    function selectAllCheckboxes(source) {
        const checkboxes = document.querySelectorAll('.story-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = source.checked;
        });
        updateBulkActionButton();
    }
    
    function updateBulkActionButton() {
        const checkedCount = document.querySelectorAll('.story-checkbox:checked').length;
        const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
        if (checkedCount > 0) {
            bulkDeleteBtn.disabled = false;
            bulkDeleteBtn.textContent = `{{ translate('Delete Selected') }} (${checkedCount})`;
        } else {
            bulkDeleteBtn.disabled = true;
            bulkDeleteBtn.textContent = '{{ translate('Delete Selected') }}';
        }
    }
    
    function bulkDelete() {
        const checkedBoxes = document.querySelectorAll('.story-checkbox:checked');
        const ids = Array.from(checkedBoxes).map(cb => cb.value);
        
        if (ids.length === 0) {
            alert('{{ translate('Please select stories to delete.') }}');
            return;
        }
        
        if (confirm(`{{ translate('Are you sure you want to delete') }} ${ids.length} {{ translate('selected stories?') }}`)) {
            fetch('{{ route("stories.bulk-delete") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ ids: ids })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('{{ translate('Error deleting stories.') }}');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('{{ translate('Error deleting stories.') }}');
            });
        }
    }
</script>
@endsection