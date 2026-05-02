@extends('backend.layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{ translate('Create New Event') }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Title') }} *</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" name="title" placeholder="{{ translate('Event Title') }}" required>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Short Description') }}</label>
                        <div class="col-md-9">
                            <textarea class="form-control" name="short_description" rows="3" placeholder="{{ translate('Short description for event listing') }}"></textarea>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Description') }}</label>
                        <div class="col-md-9">
                            <textarea class="form-control" name="description" rows="5" placeholder="{{ translate('Full event description') }}"></textarea>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Event Image') }}</label>
                        <div class="col-md-9">
                            <div class="input-group"  data-type="image">
                                <input type="file" name="image" class="selected-files">
                            </div>
                            <div class="file-preview box sm"></div>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Event Type') }}</label>
                        <div class="col-md-9">
                            <select class="form-control" name="event_type">
                                <option value="sale">{{ translate('Sale') }}</option>
                                <option value="webinar">{{ translate('Webinar') }}</option>
                                <option value="promotion">{{ translate('Promotion') }}</option>
                                <option value="launch">{{ translate('Product Launch') }}</option>
                                <option value="workshop">{{ translate('Workshop') }}</option>
                                <option value="other">{{ translate('Other') }}</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Start Date') }} *</label>
                        <div class="col-md-9">
                            <input type="date" class="form-control" name="start_date" required>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('End Date') }} *</label>
                        <div class="col-md-9">
                            <input type="date" class="form-control" name="end_date" required>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Location') }}</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" name="location" placeholder="{{ translate('Event location') }}">
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Active') }}</label>
                        <div class="col-md-9">
                            <label class="aiz-switch aiz-switch-success mb-0">
                                <input type="checkbox" name="is_active" checked>
                                <span></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{ translate('Featured') }}</label>
                        <div class="col-md-9">
                            <label class="aiz-switch aiz-switch-success mb-0">
                                <input type="checkbox" name="featured">
                                <span></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group mb-0 text-right">
                        <button type="submit" class="btn btn-primary">
                            {{ translate('Save Event') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
