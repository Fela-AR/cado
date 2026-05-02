@extends('backend.layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{ translate('Edit Event') }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Title') }} *</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" name="title" value="{{ $event->title }}" required>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Short Description') }}</label>
                        <div class="col-md-9">
                            <textarea class="form-control" name="short_description" rows="3">{{ $event->short_description }}</textarea>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Description') }}</label>
                        <div class="col-md-9">
                            <textarea class="form-control" name="description" rows="5">{{ $event->description }}</textarea>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Event Image') }}</label>
                        <div class="col-md-9">

                                <input type="file" name="image" value="{{ $event->image }}" class="selected-files">

                            <div class="file-preview box sm">
                                @if($event->image)
                                <span class="badge badge-light">
                                    {{ $event->image }}
                                    <a href="#" class="remove-file" data-file-name="{{ $event->image }}">
                                        <i class="fa fa-times text-danger"></i>
                                    </a>
                                </span>
                                @endif
                            </div>
                            @if($event->image)
                            <div class="mt-2">
                                <img src="{{ asset('public/uploads/events/' . $event->image) }}" alt="{{ $event->title }}" style="max-width: 200px;">
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Event Type') }}</label>
                        <div class="col-md-9">
                            <select class="form-control" name="event_type">
                                <option value="sale" {{ $event->event_type == 'sale' ? 'selected' : '' }}>
                                    {{ translate('Sale') }}
                                </option>
                                <option value="webinar" {{ $event->event_type == 'webinar' ? 'selected' : '' }}>
                                    {{ translate('Webinar') }}
                                </option>
                                <option value="promotion" {{ $event->event_type == 'promotion' ? 'selected' : '' }}>
                                    {{ translate('Promotion') }}
                                </option>
                                <option value="launch" {{ $event->event_type == 'launch' ? 'selected' : '' }}>
                                    {{ translate('Product Launch') }}
                                </option>
                                <option value="workshop" {{ $event->event_type == 'workshop' ? 'selected' : '' }}>
                                    {{ translate('Workshop') }}
                                </option>
                                <option value="other" {{ $event->event_type == 'other' ? 'selected' : '' }}>
                                    {{ translate('Other') }}
                                </option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Start Date') }} *</label>
                        <div class="col-md-9">
                            <input type="date" class="form-control" name="start_date" value="{{ $event->start_date->format('Y-m-d') }}" required>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('End Date') }} *</label>
                        <div class="col-md-9">
                            <input type="date" class="form-control" name="end_date" value="{{ $event->end_date->format('Y-m-d') }}" required>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Location') }}</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" name="location" value="{{ $event->location }}">
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Active') }}</label>
                        <div class="col-md-9">
                            <label class="aiz-switch aiz-switch-success mb-0">
                                <input type="checkbox" name="is_active" {{ $event->is_active ? 'checked' : '' }}>
                                <span></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Featured') }}</label>
                        <div class="col-md-9">
                            <label class="aiz-switch aiz-switch-success mb-0">
                                <input type="checkbox" name="featured" {{ $event->featured ? 'checked' : '' }}>
                                <span></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group mb-0 text-right">
                        <button type="submit" class="btn btn-primary">
                            {{ translate('Update Event') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
