{{-- resources/views/backend/events/index.blade.php --}}
@extends('backend.layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0 h6">{{ translate('Events') }}</h5>
        <div class="text-right">
            <a href="{{ route('events.create') }}" class="btn btn-primary">
                <i class="las la-plus"></i> {{ translate('Add New Event') }}
            </a>
        </div>
    </div>
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ translate('Image') }}</th>
                    <th>{{ translate('Title') }}</th>
                    <th>{{ translate('Type') }}</th>
                    <th>{{ translate('Start Date') }}</th>
                    <th>{{ translate('End Date') }}</th>
                    <th>{{ translate('Status') }}</th>
                    <th>{{ translate('Featured') }}</th>
                    <th class="text-right">{{ translate('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $key => $event)
                <tr>
                    <td>{{ ($key+1) + ($events->currentPage() - 1) * $events->perPage() }}</td>
                    <td>
                       @if($event->image)
    <img src="{{ asset('public/uploads/events/' . $event->image) }}" 
         alt="{{ $event->title }}" 
         style="width: 60px; height: 60px; object-fit: cover;">
@else
    <img src="{{ asset('assets/img/placeholder.jpg') }}" 
         alt="" 
         style="width: 60px; height: 60px; object-fit: cover;">
@endif

                    </td>
                    <td>{{ $event->title }}</td>
                    <td>
                        <span class="badge badge-info">
                            {{ translate(ucfirst($event->event_type)) }}
                        </span>
                    </td>
                    <td>{{ date('d M, Y', strtotime($event->start_date)) }}</td>
                    <td>{{ date('d M, Y', strtotime($event->end_date)) }}</td>
                    <td>
                        <label class="aiz-switch aiz-switch-success mb-0">
                            <input type="checkbox"
                                   class="status-toggle"
                                   onchange="updateStatus(this)"
                                   value="{{ $event->id }}"
                                   {{ $event->is_active ? 'checked' : '' }}>
                            <span class="slider round"></span>
                        </label>
                    </td>
                    <td>
                        @if($event->featured)
                        <span class="badge badge-success">{{ translate('Yes') }}</span>
                        @else
                        <span class="badge badge-secondary">{{ translate('No') }}</span>
                        @endif
                    </td>
                    <td class="text-right">
                        <a class="btn btn-soft-primary btn-icon btn-circle btn-sm"
                           href="{{ route('events.show', $event->slug) }}"
                           target="_blank"
                           title="{{ translate('View') }}">
                            <i class="las la-eye"></i>
                        </a>
                        <a class="btn btn-soft-primary btn-icon btn-circle btn-sm"
                           href="{{ route('events.edit', $event->id) }}"
                           title="{{ translate('Edit') }}">
                            <i class="las la-edit"></i>
                        </a>
                      <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="d-inline delete-form">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-soft-danger btn-icon btn-circle btn-sm">
        <i class="las la-trash"></i>
    </button>
</form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="aiz-pagination">
            {{ $events->links() }}
        </div>
    </div>
</div>
@endsection


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).on('click', '.confirm-delete', function (e) {
        e.preventDefault();

        var url = $(this).data('href');

        if (confirm("Are you sure you want to delete this?")) {
            window.location.href = url;
        }
    });
</script>

<script type="text/javascript">
    
$(document).ready(function() {

    window.updateStatus = function(el) {
        var status = el.checked ? 1 : 0;
        var id = el.value;

        $.ajax({
            url: "{{ route('events.update-status') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                status: status
            },
            success: function(data) {
                if(data.success){
                    alert("{{ translate('Status updated successfully') }}");
                } else {
                    alert("{{ translate('Something went wrong') }}");
                }
            },
            error: function(xhr, status, error) {
                alert("{{ translate('Ajax request failed') }}: " + error);
                console.error(error);
            }
        });
    };

});
</script>
