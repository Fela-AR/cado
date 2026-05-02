{{-- resources/views/frontend/events/index.blade.php --}}
@extends('frontend.layouts.app')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">Events</h1>
            </div>
        </div>
        
        <!-- Featured Events -->
        @if($featured_events->count() > 0)
        <div class="row mb-5">
            <div class="col-12">
                <h3 class="mb-3">Featured Events</h3>
            </div>
            @foreach($featured_events as $event)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($event->image)
                    <img src="{{ asset('public/uploads/events/' . $event->image) }}" class="card-img-top" alt="{{ $event->title }}" style="height: 200px; object-fit: cover;">
                    @else
                    <img src="{{ asset('assets/img/placeholder.jpg') }}" class="card-img-top" alt="No Image" style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">{{ ucfirst($event->event_type) }}</span>
                        <h5 class="card-title">{{ $event->title }}</h5>
                        <p class="card-text text-muted">{{ $event->short_description }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fa fa-calendar"></i> 
                                {{ date('M d', strtotime($event->start_date)) }} - {{ date('M d, Y', strtotime($event->end_date)) }}
                            </small>
                            @if($event->location)
                            <small class="text-muted">
                                <i class="fa fa-map-marker"></i> {{ $event->location }}
                            </small>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="{{ route('events.show', $event->slug) }}" class="btn btn-primary btn-sm">View Details</a>
                        <span class="badge bg-success float-end mt-1">{{ $event->status }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
        
        <!-- All Events -->
        <div class="row">
            <div class="col-12 mb-4">
                <h3>All Events</h3>
            </div>
            
            @foreach($events as $event)
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($event->image)
                    <img src="{{ asset('uploads/events/' . $event->image) }}" class="card-img-top" alt="{{ $event->title }}" style="height: 180px; object-fit: cover;">
                    @else
                    <img src="{{ asset('assets/img/placeholder.jpg') }}" class="card-img-top" alt="No Image" style="height: 180px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <span class="badge bg-info mb-2">{{ ucfirst($event->event_type) }}</span>
                        <h6 class="card-title">{{ Str::limit($event->title, 40) }}</h6>
                        <p class="card-text small text-muted">{{ Str::limit($event->short_description, 60) }}</p>
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fa fa-calendar"></i> {{ date('d M, Y', strtotime($event->start_date)) }}
                            </small>
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="{{ route('events.show', $event->slug) }}" class="btn btn-outline-primary btn-sm">View Event</a>
                        @if($event->featured)
                        <span class="badge bg-warning float-end mt-1">Featured</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        @if($events->hasPages())
        <div class="row">
            <div class="col-12">
                <nav>
                    {{ $events->links() }}
                </nav>
            </div>
        </div>
        @endif
        
        @if($events->count() == 0)
        <div class="row">
            <div class="col-12 text-center py-5">
                <img src="{{ asset('assets/img/nothing.svg') }}" alt="No events" class="img-fluid" style="max-height: 200px;">
                <h4 class="mt-4">No Events Found</h4>
                <p class="text-muted">Check back later for upcoming events.</p>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection