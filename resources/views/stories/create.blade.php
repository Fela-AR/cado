@extends('backend.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i> {{ translate('Create New Story') }}</h4>
                </div>

                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                    
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('stories.store') }}" method="POST" enctype="multipart/form-data" id="storyForm">
                        @csrf
                        
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- Story Type -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">{{ translate('Story Type') }} *</label>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-check card p-3 h-100">
                                                <input class="form-check-input" type="radio" name="type" id="type_image" value="image" checked>
                                                <label class="form-check-label" for="type_image">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-image fa-2x text-primary me-3"></i>
                                                        <div>
                                                            <h6 class="mb-1">{{ translate('Image Story') }}</h6>
                                                            <p class="text-muted mb-0">{{ translate('Upload multiple images') }}</p>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-check card p-3 h-100">
                                                <input class="form-check-input" type="radio" name="type" id="type_video" value="video">
                                                <label class="form-check-label" for="type_video">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-video fa-2x text-success me-3"></i>
                                                        <div>
                                                            <h6 class="mb-1">{{ translate('Video Story') }}</h6>
                                                            <p class="text-muted mb-0">{{ translate('Upload single video') }}</p>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Multiple Images Field -->
                                <div class="mb-4" id="images-field">
                                    <label class="form-label fw-bold">{{ translate('Images') }} *</label>
                                    <div class="input-group mb-3">
                                        <input type="file" class="form-control @error('images') is-invalid @enderror" 
                                               id="images" name="images[]" accept="image/*" multiple>
                                        <button type="button" class="btn btn-outline-secondary" onclick="addMoreImages()">
                                            <i class="fas fa-plus"></i> {{ translate('Add More') }}
                                        </button>
                                    </div>
                                    
                                    <!-- Real-time error messages for images -->
                                    <div id="images-error" class="text-danger small mb-2" style="display: none;"></div>
                                    <div id="images-success" class="text-success small mb-2" style="display: none;"></div>
                                    <div id="images-size-info" class="text-info small mb-2"></div>
                                    <div id="images-count-info" class="text-muted small"></div>
                                    
                                    @error('images')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    @error('images.*')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">{{ translate('Max 10 images, 500KB each. Formats: JPEG, PNG, JPG, GIF, WEBP') }}</small>
                                    
                                    <!-- Dynamic Image Inputs -->
                                    <div id="additional-images"></div>
                                    
                                    <!-- Image Previews -->
                                    <div class="mt-3" id="images-preview">
                                        <div class="row g-2" id="preview-container"></div>
                                    </div>
                                </div>
                                
                                <!-- Single Video Field -->
                                <div class="mb-4" id="video-field" style="display: none;">
                                    <label for="video" class="form-label fw-bold">{{ translate('Video') }} *</label>
                                    <div class="input-group">
                                        <input type="file" class="form-control @error('video') is-invalid @enderror" 
                                               id="video" name="video" accept="video/*">
                                        <div class="input-group-text">
                                            <i class="fas fa-video"></i>
                                        </div>
                                    </div>
                                    
                                    <!-- Real-time error messages for video -->
                                    <div id="video-error" class="text-danger small mb-2" style="display: none;"></div>
                                    <div id="video-success" class="text-success small mb-2" style="display: none;"></div>
                                    <div id="video-size-info" class="text-info small mb-2"></div>
                                    
                                    @error('video')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">{{ translate('Max size: 2MB. Formats: MP4, AVI, MOV, MPEG') }}</small>
                                    
                                    <!-- Video Preview -->
                                    <div class="mt-3 text-center" id="video-preview">
                                        <div class="story-video bg-light d-flex align-items-center justify-content-center mx-auto" style="width: 200px; height: 200px;">
                                            <i class="fas fa-video text-muted fa-2x"></i>
                                        </div>
                                        <p class="text-muted mt-2">{{ translate('No video selected') }}</p>
                                    </div>
                                </div>
                                
                                <!-- Hidden Duration Field -->
                                <div class="mb-4 st" style="display:none;">
                                    <input type="number" class="form-control @error('duration') is-invalid @enderror" 
                                           id="duration" name="duration" min="3" max="60" 
                                           value="{{ old('duration', 5) }}">
                                    @error('duration')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Title -->
                                <div class="mb-4">
                                    <label for="title" class="form-label fw-bold">{{ translate('Story Title') }} *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-heading"></i>
                                        </span>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                               id="title" name="title" 
                                               placeholder="{{ translate('Enter story title') }}" 
                                               value="{{ old('title') }}" 
                                               required>
                                    </div>
                                    <div id="title-error" class="text-danger small" style="display: none;"></div>
                                    @error('title')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Description -->
                                <div class="mb-4">
                                    <label for="description" class="form-label fw-bold">{{ translate('Description') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-align-left"></i>
                                        </span>
                                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                                  id="description" name="description" 
                                                  rows="4" 
                                                  placeholder="{{ translate('Enter story description (optional)') }}">{{ old('description') }}</textarea>
                                    </div>
                                    <div id="description-counter" class="text-muted small text-end">0/1000</div>
                                    @error('description')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">{{ translate('Maximum 1000 characters') }}</small>
                                </div>
                                
                                <!-- Expiry Date -->
                                <div class="mb-4">
                                    <label for="expires_at" class="form-label fw-bold">{{ translate('Expiry Date & Time') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-calendar-alt"></i>
                                        </span>
                                        <input type="datetime-local" class="form-control @error('expires_at') is-invalid @enderror" 
                                               id="expires_at" name="expires_at" 
                                               value="{{ old('expires_at') }}">
                                    </div>
                                    @error('expires_at')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">{{ translate('Leave empty for default 24 hours expiry') }}</small>
                                </div>
                                
                                <!-- Active Status -->
                                <div class="mb-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" 
                                               id="is_active" name="is_active" value="1" checked>
                                        <label class="form-check-label fw-bold" for="is_active">{{ translate('Active Story') }}</label>
                                    </div>
                                    <small class="text-muted">{{ translate('Inactive stories won\'t be visible to users') }}</small>
                                </div>
                                
                                <!-- Upload Summary -->
                                <div class="alert alert-info">
                                    <h6 class="alert-heading"><i class="fas fa-info-circle me-2"></i> Upload Limits</h6>
                                    <hr>
                                    <div class="mb-2">
                                        <i class="fas fa-images text-primary me-2"></i>
                                        <strong>Images:</strong> Max 10 files, 500KB each
                                    </div>
                                    <div>
                                        <i class="fas fa-video text-success me-2"></i>
                                        <strong>Video:</strong> Single file, 2MB max
                                    </div>
                                </div>
                                
                                <!-- Form Status -->
                                <div class="alert alert-light border">
                                    <h6 class="alert-heading"><i class="fas fa-clipboard-check me-2"></i> Form Status</h6>
                                    <hr>
                                    <div class="mb-1">
                                        <span id="form-type-status">Type: <strong>Image Story</strong></span>
                                    </div>
                                    <div class="mb-1">
                                        <span id="form-files-status">Files: <strong>0 selected</strong></span>
                                    </div>
                                    <div class="mb-1">
                                        <span id="form-size-status">Total size: <strong>0 KB</strong></span>
                                    </div>
                                    <div>
                                        <span id="form-validation-status" class="text-success">✓ Ready to submit</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between mt-4 pt-4 border-top">
                            <a href="{{ route('stories.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> {{ translate('Back to List') }}
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save me-1"></i> {{ translate('Create Story') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>

<script>
$(document).ready(function() {
    let imageCount = 1;
    const maxImages = 10;
    const maxImageSize = 500 * 1024; // 500KB in bytes
    const maxVideoSize = 2 * 1024 * 1024; // 2MB in bytes
    let totalImagesSize = 0;
    let currentVideoSize = 0;
    
    // Update form status
    function updateFormStatus() {
        const type = $('input[name="type"]:checked').val();
        $('#form-type-status').html(`Type: <strong>${type === 'image' ? 'Image Story' : 'Video Story'}</strong>`);
        
        if (type === 'image') {
            const fileInputs = $('input[name="images[]"]');
            let selectedCount = 0;
            
            fileInputs.each(function() {
                if (this.files.length > 0) {
                    selectedCount++;
                }
            });
            
            $('#form-files-status').html(`Files: <strong>${selectedCount} image${selectedCount !== 1 ? 's' : ''} selected</strong>`);
            $('#form-size-status').html(`Total size: <strong>${formatFileSize(totalImagesSize)}</strong>`);
            
            if (selectedCount === 0) {
                $('#form-validation-status').html('<span class="text-danger">✗ Please select at least one image</span>');
                $('#submitBtn').prop('disabled', true).addClass('disabled');
            } else if (totalImagesSize > 10 * 1024 * 1024) {
                $('#form-validation-status').html('<span class="text-danger">✗ Total size exceeds 10MB limit</span>');
                $('#submitBtn').prop('disabled', true).addClass('disabled');
            } else {
                $('#form-validation-status').html('<span class="text-success">✓ Ready to submit</span>');
                $('#submitBtn').prop('disabled', false).removeClass('disabled');
            }
        } else {
            const videoInput = $('#video')[0];
            if (videoInput.files.length > 0) {
                $('#form-files-status').html('Files: <strong>1 video selected</strong>');
                $('#form-size-status').html(`Total size: <strong>${formatFileSize(currentVideoSize)}</strong>`);
                
                if (currentVideoSize > maxVideoSize) {
                    $('#form-validation-status').html('<span class="text-danger">✗ Video exceeds 2MB limit</span>');
                    $('#submitBtn').prop('disabled', true).addClass('disabled');
                } else {
                    $('#form-validation-status').html('<span class="text-success">✓ Ready to submit</span>');
                    $('#submitBtn').prop('disabled', false).removeClass('disabled');
                }
            } else {
                $('#form-files-status').html('Files: <strong>0 selected</strong>');
                $('#form-size-status').html('Total size: <strong>0 KB</strong>');
                $('#form-validation-status').html('<span class="text-danger">✗ Please select a video</span>');
                $('#submitBtn').prop('disabled', true).addClass('disabled');
            }
        }
    }
    
    // Toggle between image and video fields
    $('input[name="type"]').on('change', function() {
        const type = $(this).val();
        if (type === 'image') {
            $('#images-field').show();
            $('#video-field').hide();
            $('#video').val('');
            currentVideoSize = 0;
            $('#video-preview').html(`
                <div class="story-video bg-light d-flex align-items-center justify-content-center mx-auto" style="width: 200px; height: 200px;">
                    <i class="fas fa-video text-muted fa-2x"></i>
                </div>
                <p class="text-muted mt-2">{{ translate('No video selected') }}</p>
            `);
            $('#video-error').hide().empty();
            $('#video-success').hide().empty();
            $('#video-size-info').empty();
        } else {
            $('#images-field').hide();
            $('#video-field').show();
            $('#images').val('');
            $('#additional-images').empty();
            $('#preview-container').empty();
            totalImagesSize = 0;
            imageCount = 1;
            $('#images-error').hide().empty();
            $('#images-success').hide().empty();
            $('#images-size-info').empty();
            $('#images-count-info').empty();
        }
        updateFormStatus();
    });
    
    // Real-time title validation
    $('#title').on('input', function() {
        const title = $(this).val().trim();
        const titleError = $('#title-error');
        
        if (title.length === 0) {
            titleError.text('Title is required').show();
            $(this).addClass('is-invalid');
        } else if (title.length > 255) {
            titleError.text('Title must be less than 255 characters').show();
            $(this).addClass('is-invalid');
        } else {
            titleError.hide();
            $(this).removeClass('is-invalid');
        }
    });
    
    // Description character counter
    $('#description').on('input', function() {
        const length = $(this).val().length;
        $('#description-counter').text(`${length}/1000`);
        
        if (length > 1000) {
            $(this).addClass('is-invalid');
            $('#description-counter').addClass('text-danger');
        } else {
            $(this).removeClass('is-invalid');
            $('#description-counter').removeClass('text-danger');
        }
    });
    
    // Function to add more image inputs
    window.addMoreImages = function() {
        if (imageCount >= maxImages) {
            $('#images-error').text('Maximum 10 images allowed').show();
            return;
        }
        
        const newInputGroup = `
            <div class="input-group mb-2" id="image-group-${imageCount}">
                <input type="file" class="form-control image-input" name="images[]" accept="image/*">
                <button type="button" class="btn btn-outline-danger" onclick="removeImageInput(${imageCount})">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        $('#additional-images').append(newInputGroup);
        imageCount++;
        
        // Attach event listener to new input
        $(`#image-group-${imageCount-1} input`).on('change', function() {
            validateImageFile(this);
        });
        
        $('#images-count-info').text(`${imageCount - 1} additional input field${imageCount > 2 ? 's' : ''} added`);
    };
    
    // Function to remove image input
    window.removeImageInput = function(id) {
        const input = $(`#image-group-${id} input`)[0];
        if (input && input.files.length > 0) {
            totalImagesSize -= input.files[0].size;
        }
        $(`#image-group-${id}`).remove();
        imageCount--;
        updateImageInfo();
        updateFormStatus();
    };
    
    // Validate individual image file
    function validateImageFile(input) {
        const file = input.files[0];
        if (!file) return;
        
        const errorDiv = $('#images-error');
        const successDiv = $('#images-success');
        const sizeInfoDiv = $('#images-size-info');
        
        // Check file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
            errorDiv.text(`Invalid file type: ${file.name}. Allowed: JPEG, JPG, PNG, GIF, WEBP`).show();
            successDiv.hide();
            input.value = '';
            return;
        }
        
        // Check file size
        if (file.size > maxImageSize) {
            errorDiv.text(`"${file.name}" exceeds 500KB limit (${formatFileSize(file.size)})`).show();
            successDiv.hide();
            input.value = '';
            return;
        }
        
        // Update total size
        const prevInput = $(input).data('prev-file');
        if (prevInput && prevInput.files.length > 0) {
            totalImagesSize -= prevInput.files[0].size;
        }
        totalImagesSize += file.size;
        $(input).data('prev-file', input);
        
        // Show success message
        errorDiv.hide();
        successDiv.text(`"${file.name}" added successfully (${formatFileSize(file.size)})`).show().delay(2000).fadeOut();
        
        updateImageInfo();
        updateFormStatus();
    }
    
    // Update image information display
    function updateImageInfo() {
        const sizeInfoDiv = $('#images-size-info');
        const countInfoDiv = $('#images-count-info');
        
        const fileInputs = $('input[name="images[]"]');
        let selectedCount = 0;
        let validCount = 0;
        
        fileInputs.each(function() {
            if (this.files.length > 0) {
                selectedCount++;
                const file = this.files[0];
                if (file.size <= maxImageSize) {
                    validCount++;
                }
            }
        });
        
        sizeInfoDiv.text(`Total size: ${formatFileSize(totalImagesSize)}`);
        countInfoDiv.text(`Selected: ${selectedCount} image${selectedCount !== 1 ? 's' : ''} (${validCount} valid)`);
        
        if (totalImagesSize > 10 * 1024 * 1024) {
            sizeInfoDiv.addClass('text-danger');
        } else {
            sizeInfoDiv.removeClass('text-danger');
        }
    }
    
    // Preview multiple images with real-time validation
    $('#images').on('change', function() {
        const files = this.files;
        const previewContainer = $('#preview-container');
        const errorDiv = $('#images-error');
        const successDiv = $('#images-success');
        
        previewContainer.empty();
        totalImagesSize = 0;
        
        if (files.length === 0) {
            errorDiv.text('Please select at least one image').show();
            updateImageInfo();
            updateFormStatus();
            return;
        }
        
        if (files.length > maxImages) {
            errorDiv.text(`Maximum ${maxImages} images allowed. Only first ${maxImages} will be processed.`).show();
        } else {
            errorDiv.hide();
        }
        
        let validFiles = 0;
        let hasErrors = false;
        
        Array.from(files).slice(0, maxImages).forEach((file, index) => {
            if (!file.type.startsWith('image/')) {
                errorDiv.text(`"${file.name}" is not a valid image file`).show();
                hasErrors = true;
                return;
            }
            
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                errorDiv.text(`"${file.name}" has invalid format. Allowed: JPEG, JPG, PNG, GIF, WEBP`).show();
                hasErrors = true;
                return;
            }
            
            if (file.size > maxImageSize) {
                errorDiv.text(`"${file.name}" exceeds 500KB limit (${formatFileSize(file.size)})`).show();
                hasErrors = true;
                return;
            }
            
            // Valid file
            totalImagesSize += file.size;
            validFiles++;
            
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewCol = `
                    <div class="col-4 col-md-3">
                        <div class="position-relative">
                            <img src="${e.target.result}" class="img-thumbnail mb-2" style="width: 100px; height: 100px; object-fit: cover;">
                            <span class="badge bg-${file.size > maxImageSize ? 'danger' : 'success'} position-absolute top-0 start-0">${index + 1}</span>
                            <div class="small ${file.size > maxImageSize ? 'text-danger' : 'text-muted'}">
                                ${formatFileSize(file.size)}
                                ${file.size > maxImageSize ? ' (Too large!)' : ''}
                            </div>
                        </div>
                    </div>
                `;
                previewContainer.append(previewCol);
            };
            reader.readAsDataURL(file);
        });
        
        if (validFiles > 0 && !hasErrors) {
            successDiv.text(`${validFiles} image${validFiles !== 1 ? 's' : ''} selected successfully`).show();
        }
        
        updateImageInfo();
        updateFormStatus();
    });
    
    // Real-time video validation
    $('#video').on('change', function() {
        const file = this.files[0];
        const errorDiv = $('#video-error');
        const successDiv = $('#video-success');
        const sizeInfoDiv = $('#video-size-info');
        
        errorDiv.hide();
        successDiv.hide();
        sizeInfoDiv.empty();
        
        if (!file) {
            currentVideoSize = 0;
            updateFormStatus();
            return;
        }
        
        if (!file.type.startsWith('video/')) {
            errorDiv.text('Selected file is not a video').show();
            currentVideoSize = 0;
            updateFormStatus();
            return;
        }
        
        const allowedTypes = ['video/mp4', 'video/avi', 'video/quicktime', 'video/mpeg', 'video/x-msvideo'];
        if (!allowedTypes.includes(file.type)) {
            errorDiv.text(`Invalid video format. Allowed: MP4, AVI, MOV, MPEG`).show();
            currentVideoSize = 0;
            updateFormStatus();
            return;
        }
        
        currentVideoSize = file.size;
        sizeInfoDiv.text(`Size: ${formatFileSize(file.size)}`);
        
        if (file.size > maxVideoSize) {
            errorDiv.text(`Video exceeds 2MB limit (${formatFileSize(file.size)})`).show();
            sizeInfoDiv.addClass('text-danger');
        } else {
            successDiv.text(`Video selected successfully (${formatFileSize(file.size)})`).show();
            sizeInfoDiv.removeClass('text-danger');
        }
        
        // Preview video
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#video-preview').html(`
                <div class="story-video bg-dark d-flex align-items-center justify-content-center mx-auto" style="width: 200px; height: 150px;">
                    <video controls style="max-width: 100%; max-height: 100%;">
                        <source src="${e.target.result}" type="${file.type}">
                    </video>
                </div>
                <p class="text-muted mt-2">${file.name} (${formatFileSize(file.size)})</p>
            `);
        };
        reader.readAsDataURL(file);
        
        updateFormStatus();
    });
    
    // Form validation before submission
    $('#storyForm').on('submit', function(e) {
        const type = $('input[name="type"]:checked').val();
        let isValid = true;
        
        // Validate title
        const title = $('#title').val().trim();
        if (title.length === 0) {
            $('#title-error').text('Title is required').show();
            $('#title').addClass('is-invalid');
            isValid = false;
        }
        
        if (type === 'image') {
            const imageInputs = $('input[name="images[]"]');
            let hasFile = false;
            
            imageInputs.each(function() {
                if (this.files.length > 0) {
                    hasFile = true;
                }
            });
            
            if (!hasFile) {
                $('#images-error').text('Please select at least one image').show();
                isValid = false;
            }
            
            // Validate individual image sizes
            imageInputs.each(function() {
                if (this.files.length > 0) {
                    const file = this.files[0];
                    if (file.size > maxImageSize) {
                        $('#images-error').text(`"${file.name}" exceeds 500KB limit`).show();
                        isValid = false;
                    }
                }
            });
            
            if (totalImagesSize > 10 * 1024 * 1024) {
                $('#images-error').text('Total images size exceeds 10MB limit').show();
                isValid = false;
            }
            
        } else if (type === 'video') {
            const videoInput = $('#video')[0];
            if (!videoInput.files.length) {
                $('#video-error').text('Please select a video').show();
                isValid = false;
            } else {
                const file = videoInput.files[0];
                if (file.size > maxVideoSize) {
                    $('#video-error').text(`Video exceeds 2MB limit`).show();
                    isValid = false;
                }
            }
        }
        
        if (!isValid) {
            e.preventDefault();
            // Scroll to first error
            $('html, body').animate({
                scrollTop: $('.text-danger:visible').first().offset().top - 100
            }, 500);
            return false;
        }
    });
    
    // Helper function to format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    // Initialize form status
    updateFormStatus();
    
    // Initialize description counter
    $('#description').trigger('input');
});
</script>

@endsection


